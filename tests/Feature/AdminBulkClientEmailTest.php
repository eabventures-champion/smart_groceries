<?php

namespace Tests\Feature;

use App\Mail\AdminBulkClientMail;
use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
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

        $clearForbiddenResponse = $this->actingAs($managerAdmin)
            ->withSession(['admin_2fa_verified' => true])
            ->post(route('admin.clients.bulk_email.clear_report'));

        $clearForbiddenResponse->assertForbidden();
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

    public function test_bulk_email_generates_delivery_statistics_report_window(): void
    {
        Mail::fake();

        $developerRole = Role::firstOrCreate(['name' => 'Developer', 'guard_name' => 'web']);
        $developer = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
            'name' => 'Dev Lead',
            'email' => 'dev@smartgroceries.org',
        ]);
        $developer->assignRole($developerRole);

        $clientA = User::factory()->create([
            'role' => 'user',
            'status' => 'active',
            'name' => 'Kofi Mensah',
            'email' => 'kofi@example.com',
        ]);
        $clientB = User::factory()->create([
            'role' => 'user',
            'status' => 'active',
            'name' => 'Abena Osei',
            'email' => 'abena@example.com',
        ]);

        $response = $this->actingAs($developer)
            ->withSession(['admin_2fa_verified' => true])
            ->from(route('all.users'))
            ->post(route('admin.clients.bulk_email'), [
                'recipient_scope' => 'all',
                'subject' => 'Fresh Stock Alert',
                'message' => 'Hello {name}, fresh vegetables are back in stock!',
            ]);

        $response->assertRedirect(route('all.users'));
        $response->assertSessionHas('bulk_email_report_auto_open', true);
        $response->assertSessionHas('bulk_email_last_report', function ($report) use ($clientA, $clientB) {
            return is_array($report)
                && $report['total'] === 2
                && $report['sent_count'] === 2
                && $report['failed_count'] === 0
                && $report['success_rate'] == 100.0
                && count($report['delivered']) === 2
                && collect($report['delivered'])->pluck('email')->contains($clientA->email)
                && collect($report['delivered'])->pluck('email')->contains($clientB->email);
        });

        // Verify the report modal renders both received and failed statistics when loaded on /admin/all/clients
        $reportWithFailure = [
            'subject' => 'Fresh Stock Alert',
            'scope' => 'all',
            'sent_at' => '07 December 2026, 04:05 PM',
            'sent_by' => 'Dev Lead',
            'total' => 2,
            'sent_count' => 1,
            'failed_count' => 1,
            'success_rate' => 50.0,
            'delivered' => [
                ['name' => $clientA->name, 'email' => $clientA->email, 'status' => 'sent', 'error' => null],
            ],
            'failed' => [
                ['name' => $clientB->name, 'email' => $clientB->email, 'status' => 'failed', 'error' => 'Mailbox unavailable'],
            ],
        ];

        $pageResponse = $this->actingAs($developer)
            ->withSession([
                'admin_2fa_verified' => true,
                'bulk_email_last_report' => $reportWithFailure,
                'bulk_email_report_auto_open' => true,
            ])
            ->get(route('all.users'));

        $pageResponse->assertOk();
        $pageResponse->assertSee('Last Email Report');
        $pageResponse->assertSee('id="bulkEmailReportModal"', false);
        $pageResponse->assertSee('Bulk Email Delivery Statistics Report');
        $pageResponse->assertSee('50.0%');
        $pageResponse->assertSee($clientA->email);
        $pageResponse->assertSee($clientB->email);
        $pageResponse->assertSee('Mailbox unavailable');
        $pageResponse->assertSee('Clear Report');
        $pageResponse->assertSee('bootstrap.Modal.getOrCreateInstance(reportModalEl).show()', false);

        // Clearing the report removes it from session and hides the report modal/button
        $clearResponse = $this->actingAs($developer)
            ->withSession([
                'admin_2fa_verified' => true,
                'bulk_email_last_report' => $reportWithFailure,
                'bulk_email_report_auto_open' => true,
            ])
            ->from(route('all.users'))
            ->post(route('admin.clients.bulk_email.clear_report'));

        $clearResponse->assertRedirect(route('all.users'));
        $clearResponse->assertSessionMissing('bulk_email_last_report');
        $clearResponse->assertSessionMissing('bulk_email_report_auto_open');
    }

    public function test_bulk_email_supports_optional_image_attachment_and_selective_picker(): void
    {
        $superAdminRole = Role::firstOrCreate(['name' => 'Super Administrator', 'guard_name' => 'web']);
        $superAdmin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
            'email' => 'alex@smartgroceries.org',
        ]);
        $superAdmin->assignRole($superAdminRole);

        $client1 = User::factory()->create([
            'role' => 'user',
            'status' => 'active',
            'name' => 'Kwaku Selective',
            'email' => 'kwaku.selective@example.com',
        ]);
        $client2 = User::factory()->create([
            'role' => 'user',
            'status' => 'active',
            'name' => 'Esi Unselected',
            'email' => 'esi.unselected@example.com',
        ]);

        // UI renders selective picker and optional image upload field
        $pageResponse = $this->actingAs($superAdmin)
            ->withSession(['admin_2fa_verified' => true])
            ->get(route('all.users'));

        $pageResponse->assertOk();
        $pageResponse->assertSee('id="selectiveClientPicker"', false);
        $pageResponse->assertSee('name="attachment_image"', false);
        $pageResponse->assertSee('quick-email-client-btn');

        // Render mailable with a real temporary PNG before Mail::fake()
        $tinyPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
        $tmpImage = tempnam(sys_get_temp_dir(), 'bulk_img_') . '.png';
        file_put_contents($tmpImage, $tinyPng);
        try {
            $renderedHtml = (new AdminBulkClientMail(
                'Promo Flyer',
                'Check out our promo banner!',
                $client1->name,
                null,
                null,
                $tmpImage,
                'promo.png'
            ))->render();

            $this->assertStringContainsString('alt="promo.png"', $renderedHtml);
            $this->assertStringContainsString('src="cid:', $renderedHtml);
        } finally {
            @unlink($tmpImage);
        }

        // Send selectively with an uploaded PNG image
        Mail::fake();
        $uploadedPng = UploadedFile::fake()->createWithContent('promo.png', $tinyPng);
        $capturedImagePath = null;

        $postResponse = $this->actingAs($superAdmin)
            ->withSession(['admin_2fa_verified' => true])
            ->from(route('all.users'))
            ->post(route('admin.clients.bulk_email'), [
                'recipient_scope' => 'selected',
                'client_ids' => [$client1->id],
                'subject' => 'Selective Image Promo',
                'message' => 'Hello {name}, see attached image!',
                'attachment_image' => $uploadedPng,
            ]);

        $postResponse->assertRedirect(route('all.users'));
        $postResponse->assertSessionHas('alert-type', 'success');

        Mail::assertSent(AdminBulkClientMail::class, 1);
        Mail::assertSent(AdminBulkClientMail::class, function (AdminBulkClientMail $mail) use ($client1, &$capturedImagePath) {
            $capturedImagePath = $mail->imagePath;
            return $mail->hasTo($client1->email)
                && !empty($mail->imagePath)
                && $mail->imageName === 'promo.png';
        });
        Mail::assertNotSent(AdminBulkClientMail::class, fn (AdminBulkClientMail $mail) => $mail->hasTo($client2->email));

        // Temp image must be cleaned up after sending
        $this->assertNotNull($capturedImagePath);
        $this->assertFileDoesNotExist($capturedImagePath);
    }
}
