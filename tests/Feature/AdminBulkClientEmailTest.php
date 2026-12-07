<?php

namespace Tests\Feature;

use App\Mail\AdminBulkClientMail;
use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminBulkClientEmailTest extends TestCase
{
    use RefreshDatabase;

    public function createApplication()
    {
        $app = require __DIR__.'/../../bootstrap/app.php';
        $app->make(Kernel::class)->bootstrap();
        return $app;
    }

    public function test_super_admin_and_developer_can_send_bulk_emails_by_scope(): void
    {
        Mail::fake();

        $superAdminRole = Role::firstOrCreate(['name' => 'Super Administrator', 'guard_name' => 'web']);
        $developerRole = Role::firstOrCreate(['name' => 'Developer', 'guard_name' => 'web']);

        $superAdmin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
            'email' => 'alex@smartgroceries.org',
        ]);
        $superAdmin->assignRole($superAdminRole);

        $developer = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
            'email' => 'dev@smartgroceries.org',
        ]);
        $developer->assignRole($developerRole);

        $student1 = User::factory()->create([
            'role' => 'user',
            'status' => 'active',
            'status_identity' => 'student',
            'name' => 'Ama Student',
            'email' => 'ama.student@example.com',
        ]);
        $student2 = User::factory()->create([
            'role' => 'user',
            'status' => 'active',
            'status_identity' => 'student',
            'name' => 'Kojo Student',
            'email' => 'kojo.student@example.com',
        ]);
        $partner = User::factory()->create([
            'role' => 'user',
            'status' => 'active',
            'status_identity' => 'partner',
            'name' => 'Partner Club',
            'email' => 'partner@example.com',
        ]);
        $suspendedUser = User::factory()->create([
            'role' => 'user',
            'status' => 'suspended',
            'status_identity' => 'student',
            'name' => 'Suspended User',
            'email' => 'suspended@example.com',
        ]);

        // Super Administrator sees bulk email button and modal on /admin/all/clients
        $pageResponse = $this->actingAs($superAdmin)
            ->withSession(['admin_2fa_verified' => true])
            ->get(route('all.users'));

        $pageResponse->assertOk();
        $pageResponse->assertSee('Send Bulk Email');
        $pageResponse->assertSee('id="bulkEmailModal"', false);

        // Super Administrator sends to selected clients
        $selectedResponse = $this->actingAs($superAdmin)
            ->withSession(['admin_2fa_verified' => true])
            ->from(route('all.users'))
            ->post(route('admin.clients.bulk_email'), [
                'recipient_scope' => 'selected',
                'client_ids' => [$student1->id, $partner->id],
                'subject' => 'Weekend Promo',
                'message' => "Hi {name},\nEnjoy weekend discounts on groceries!",
                'cta_text' => 'Shop Now',
                'cta_url' => 'https://smartgroceries.org/shop',
            ]);

        $selectedResponse->assertRedirect(route('all.users'));
        $selectedResponse->assertSessionHas('alert-type', 'success');

        Mail::assertSent(AdminBulkClientMail::class, 2);
        Mail::assertSent(AdminBulkClientMail::class, fn (AdminBulkClientMail $mail) => $mail->hasTo($student1->email));
        Mail::assertSent(AdminBulkClientMail::class, fn (AdminBulkClientMail $mail) => $mail->hasTo($partner->email));
        Mail::assertNotSent(AdminBulkClientMail::class, fn (AdminBulkClientMail $mail) => $mail->hasTo($student2->email));

        // Developer sends to students only (excludes partner and suspended users)
        Mail::fake();

        $studentScopeResponse = $this->actingAs($developer)
            ->withSession(['admin_2fa_verified' => true])
            ->from(route('all.users'))
            ->post(route('admin.clients.bulk_email'), [
                'recipient_scope' => 'student',
                'subject' => 'Campus Delivery Notice',
                'message' => 'Deliveries start at 12 PM.',
            ]);

        $studentScopeResponse->assertRedirect(route('all.users'));
        Mail::assertSent(AdminBulkClientMail::class, 2);
        Mail::assertSent(AdminBulkClientMail::class, fn (AdminBulkClientMail $mail) => $mail->hasTo($student1->email));
        Mail::assertSent(AdminBulkClientMail::class, fn (AdminBulkClientMail $mail) => $mail->hasTo($student2->email));
        Mail::assertNotSent(AdminBulkClientMail::class, fn (AdminBulkClientMail $mail) => $mail->hasTo($partner->email));
        Mail::assertNotSent(AdminBulkClientMail::class, fn (AdminBulkClientMail $mail) => $mail->hasTo($suspendedUser->email));

        // Developer sends to all active clients (excludes suspended)
        Mail::fake();

        $allScopeResponse = $this->actingAs($developer)
            ->withSession(['admin_2fa_verified' => true])
            ->from(route('all.users'))
            ->post(route('admin.clients.bulk_email'), [
                'recipient_scope' => 'all',
                'subject' => 'All Active Clients Update',
                'message' => 'Fresh items restocked!',
            ]);

        $allScopeResponse->assertRedirect(route('all.users'));
        Mail::assertSent(AdminBulkClientMail::class, 3);
        Mail::assertNotSent(AdminBulkClientMail::class, fn (AdminBulkClientMail $mail) => $mail->hasTo($suspendedUser->email));
    }

    public function test_other_admin_roles_are_forbidden_from_bulk_client_email(): void
    {
        Mail::fake();

        $managerRole = Role::firstOrCreate(['name' => 'Manager', 'guard_name' => 'web']);

        $managerAdmin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
            'email' => 'manager@smartgroceries.org',
        ]);
        $managerAdmin->assignRole($managerRole);

        User::factory()->create([
            'role' => 'user',
            'status' => 'active',
            'email' => 'client@example.com',
        ]);

        $pageResponse = $this->actingAs($managerAdmin)
            ->withSession(['admin_2fa_verified' => true])
            ->get(route('all.users'));

        $pageResponse->assertOk();
        $pageResponse->assertDontSee('id="bulkEmailModal"', false);
        $pageResponse->assertDontSee('id="openBulkEmailBtn"', false);

        $postResponse = $this->actingAs($managerAdmin)
            ->withSession(['admin_2fa_verified' => true])
            ->post(route('admin.clients.bulk_email'), [
                'recipient_scope' => 'all',
                'subject' => 'Unauthorized Blast',
                'message' => 'Should be rejected.',
            ]);

        $postResponse->assertForbidden();
        Mail::assertNothingSent();
    }

    public function test_bulk_client_mail_renders_personalized_content_logo_and_cta(): void
    {
        $renderedMail = (new AdminBulkClientMail(
            'Weekend Promo',
            "Hi {name},\nEnjoy weekend discounts on groceries!",
            'Ama Student',
            'Shop Now',
            'https://smartgroceries.org/shop'
        ))->render();

        $this->assertStringContainsString('Hello Ama Student', $renderedMail);
        $this->assertStringContainsString('Hi Ama Student,', $renderedMail);
        $this->assertStringContainsString('Shop Now', $renderedMail);
        $this->assertStringContainsString('https://smartgroceries.org/shop', $renderedMail);
        $this->assertStringContainsString('alt="Smart Groceries"', $renderedMail);
        $this->assertTrue(
            str_contains($renderedMail, 'smart_5.png') || str_contains($renderedMail, 'src="cid:'),
            'Expected bulk email template to embed or link Smart Groceries logo.'
        );
    }
}
