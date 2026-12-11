<?php

namespace Tests\Feature;

use App\Models\AdminSecurityLog;
use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminSecurityLogsAndAlertsTest extends TestCase
{
    use RefreshDatabase;

    public function createApplication()
    {
        $app = require __DIR__.'/../../bootstrap/app.php';
        $app->make(Kernel::class)->bootstrap();
        return $app;
    }

    public function test_every_successful_admin_login_sends_alert_email_and_records_security_log(): void
    {
        Cache::flush();

        $sentSubjects = [];
        Event::listen(MessageSending::class, function (MessageSending $event) use (&$sentSubjects) {
            $sentSubjects[] = $event->message->getSubject();
        });

        $admin = User::factory()->create([
            'name' => 'Primary Admin',
            'email' => 'primary-admin@smartgroceries.org',
            'role' => 'admin',
            'status' => 'active',
            'password' => Hash::make('SecretPass123!'),
        ]);

        // First sign-in (new IP)
        $firstResponse = $this->post(route('admin.login.submit'), [
            'email' => $admin->email,
            'password' => 'SecretPass123!',
        ]);
        $firstResponse->assertRedirect(route('admin.dashboard'));

        $this->assertCount(1, $sentSubjects);
        $this->assertSame('Security Alert: New Admin Dashboard Sign-In', $sentSubjects[0]);
        $this->assertDatabaseHas('admin_security_logs', [
            'user_id' => $admin->id,
            'email_input' => $admin->email,
            'event_type' => 'login_success',
            'status' => 'success',
            'reason' => 'new_ip',
            'alert_sent' => 1,
        ]);

        // Log out and sign in a second time from the same recognized IP
        Auth::logout();
        $this->flushSession();
        $sentSubjects = [];

        $secondResponse = $this->post(route('admin.login.submit'), [
            'email' => $admin->email,
            'password' => 'SecretPass123!',
        ]);
        $secondResponse->assertRedirect(route('admin.dashboard'));

        $this->assertCount(1, $sentSubjects);
        $this->assertSame('Security Alert: New Admin Dashboard Sign-In', $sentSubjects[0]);
        $this->assertDatabaseHas('admin_security_logs', [
            'user_id' => $admin->id,
            'email_input' => $admin->email,
            'event_type' => 'login_success',
            'status' => 'success',
            'reason' => 'recognized_ip',
            'alert_sent' => 1,
        ]);
    }

    public function test_failed_admin_login_sends_alert_email_and_records_security_log(): void
    {
        Cache::flush();

        $sentSubjects = [];
        Event::listen(MessageSending::class, function (MessageSending $event) use (&$sentSubjects) {
            $sentSubjects[] = $event->message->getSubject();
        });

        $admin = User::factory()->create([
            'name' => 'Alert Admin',
            'email' => 'alert-admin@smartgroceries.org',
            'role' => 'admin',
            'status' => 'active',
            'password' => Hash::make('CorrectPass123!'),
        ]);

        $response = $this->post(route('admin.login.submit'), [
            'email' => $admin->email,
            'password' => 'WrongPass999!',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error', 'Invalid credentials.');

        $this->assertContains('Security Alert: Failed Admin Sign-In Attempt', $sentSubjects);
        $this->assertDatabaseHas('admin_security_logs', [
            'user_id' => $admin->id,
            'email_input' => $admin->email,
            'event_type' => 'login_failed',
            'status' => 'failed',
            'reason' => 'bad_password',
            'alert_sent' => 1,
        ]);
    }

    public function test_developer_can_view_and_filter_security_logs_while_non_developer_is_forbidden(): void
    {
        $developerRole = Role::firstOrCreate(['name' => 'Developer', 'guard_name' => 'web']);
        $superAdminRole = Role::firstOrCreate(['name' => 'Super Administrator', 'guard_name' => 'web']);

        $developer = User::factory()->create([
            'name' => 'Dev User',
            'email' => 'dev-logs@smartgroceries.org',
            'role' => 'admin',
            'status' => 'active',
        ]);
        $developer->assignRole($developerRole);

        $superAdmin = User::factory()->create([
            'name' => 'Non Dev Admin',
            'email' => 'super-logs@smartgroceries.org',
            'role' => 'admin',
            'status' => 'active',
        ]);
        $superAdmin->assignRole($superAdminRole);

        AdminSecurityLog::record([
            'user_id' => $developer->id,
            'email_input' => $developer->email,
            'event_type' => 'login_success',
            'status' => 'success',
            'reason' => 'new_ip',
            'ip_address' => '10.0.0.5',
            'user_agent' => 'Mozilla/5.0 Chrome/120.0.0.0',
            'alert_sent' => true,
        ]);

        AdminSecurityLog::record([
            'user_id' => null,
            'email_input' => 'intruder@example.com',
            'event_type' => 'login_failed',
            'status' => 'failed',
            'reason' => 'not_found',
            'ip_address' => '203.0.113.42',
            'user_agent' => 'Mozilla/5.0 Firefox/121.0',
            'alert_sent' => true,
        ]);

        // Developer sees recent logs on /admin/system/two-factor
        $twoFactorRes = $this->actingAs($developer)
            ->withSession(['admin_2fa_verified' => true])
            ->get(route('admin.security.2fa.index'));
        $twoFactorRes->assertOk();
        $twoFactorRes->assertSee('Recent Security Activity');
        $twoFactorRes->assertSee('intruder@example.com');

        // Developer can view /admin/system/security-logs and filter by login_failed + search
        $logsRes = $this->actingAs($developer)
            ->withSession(['admin_2fa_verified' => true])
            ->get(route('admin.security.logs.index', [
                'filter' => 'login_failed',
                'search' => '203.0.113.42',
            ]));
        $logsRes->assertOk();
        $logsRes->assertSee('Admin Security Audit Logs');
        $logsRes->assertSee('intruder@example.com');
        $logsRes->assertDontSee('dev-logs@smartgroceries.org');

        // Non-developer admin receives 403 Forbidden
        $forbiddenRes = $this->actingAs($superAdmin)
            ->withSession(['admin_2fa_verified' => true])
            ->get(route('admin.security.logs.index'));
        $forbiddenRes->assertForbidden();
    }
}
