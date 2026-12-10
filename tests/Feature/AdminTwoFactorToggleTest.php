<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminTwoFactorToggleTest extends TestCase
{
    use RefreshDatabase;

    public function createApplication()
    {
        $app = require __DIR__.'/../../bootstrap/app.php';
        $app->make(Kernel::class)->bootstrap();
        return $app;
    }

    public function test_admin_2fa_is_disabled_by_default_and_login_still_triggers_admin_login_alert(): void
    {
        Cache::flush();

        $sentSubjects = [];
        Event::listen(MessageSending::class, function (MessageSending $event) use (&$sentSubjects) {
            $sentSubjects[] = $event->message->getSubject();
        });

        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
            'email' => 'admin-default@smartgroceries.org',
            'password' => Hash::make('SecretPass123!'),
        ]);

        $this->assertFalse(SiteSetting::isAdminTwoFactorEnabled());

        $response = $this->post(route('admin.login.submit'), [
            'email' => $admin->email,
            'password' => 'SecretPass123!',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertTrue((bool) session('admin_2fa_verified'));
        $this->assertContains('Security Alert: New Admin Dashboard Sign-In', $sentSubjects);
        $this->assertNotContains('Smart Groceries Admin Verification Code', $sentSubjects);
    }

    public function test_developer_can_enable_and_disable_admin_2fa(): void
    {
        Cache::flush();

        $sentSubjects = [];
        Event::listen(MessageSending::class, function (MessageSending $event) use (&$sentSubjects) {
            $sentSubjects[] = $event->message->getSubject();
        });

        $developerRole = Role::firstOrCreate(['name' => 'Developer', 'guard_name' => 'web']);

        $developer = User::factory()->create([
            'name' => 'Dev Admin',
            'email' => 'dev@smartgroceries.org',
            'role' => 'admin',
            'status' => 'active',
            'password' => Hash::make('DevSecret123!'),
        ]);
        $developer->assignRole($developerRole);

        $regularAdmin = User::factory()->create([
            'name' => 'Ops Admin',
            'email' => 'ops@smartgroceries.org',
            'role' => 'admin',
            'status' => 'active',
            'password' => Hash::make('OpsSecret123!'),
        ]);

        // Developer sees 2FA disabled by default on the settings page
        $indexResponse = $this->actingAs($developer)
            ->withSession(['admin_2fa_verified' => true])
            ->get(route('admin.security.2fa.index'));

        $indexResponse->assertOk();
        $indexResponse->assertSee('2FA DISABLED');
        $indexResponse->assertSee('Admin Sign-In Alert Notifications');

        // Developer enables 2FA
        $enableResponse = $this->actingAs($developer)
            ->withSession(['admin_2fa_verified' => true])
            ->post(route('admin.security.2fa.toggle'), ['action' => 'enable']);

        $enableResponse->assertRedirect(route('admin.security.2fa.index'));
        $this->assertTrue(SiteSetting::isAdminTwoFactorEnabled());
        $this->assertDatabaseHas('site_settings', [
            'id' => 1,
            'admin_2fa_enabled' => 1,
            'admin_2fa_updated_by' => 'Dev Admin (dev@smartgroceries.org)',
        ]);

        // Log out before testing guest admin login flow
        Auth::logout();
        $this->flushSession();
        $sentSubjects = [];

        // Admin login now requires 2FA OTP verification
        $loginWith2faResponse = $this->post(route('admin.login.submit'), [
            'email' => $regularAdmin->email,
            'password' => 'OpsSecret123!',
        ]);

        $loginWith2faResponse->assertRedirect(route('admin.2fa.show'));
        $this->assertFalse((bool) session('admin_2fa_verified'));
        $this->assertContains('Smart Groceries Admin Verification Code', $sentSubjects);

        // Unverified session cannot access admin dashboard while 2FA is enabled
        $blockedDashboard = $this->get(route('admin.dashboard'));
        $blockedDashboard->assertRedirect(route('admin.2fa.show'));

        // Log out and sign back in as Developer (verified) to disable 2FA
        Auth::logout();
        $this->flushSession();

        $disableResponse = $this->actingAs($developer)
            ->withSession(['admin_2fa_verified' => true])
            ->post(route('admin.security.2fa.toggle'), ['action' => 'disable']);

        $disableResponse->assertRedirect(route('admin.security.2fa.index'));
        $this->assertFalse(SiteSetting::isAdminTwoFactorEnabled());

        // Clear rate limiter and known IP cache to verify login alert still fires after disabling 2FA
        Auth::logout();
        $this->flushSession();
        Cache::flush();
        RateLimiter::clear('admin_login:' . strtolower($regularAdmin->email) . '|127.0.0.1');
        RateLimiter::clear('admin_login_ip:127.0.0.1');
        $sentSubjects = [];

        $loginWithout2faResponse = $this->post(route('admin.login.submit'), [
            'email' => $regularAdmin->email,
            'password' => 'OpsSecret123!',
        ]);

        $loginWithout2faResponse->assertRedirect(route('admin.dashboard'));
        $this->assertTrue((bool) session('admin_2fa_verified'));
        $this->assertContains('Security Alert: New Admin Dashboard Sign-In', $sentSubjects);
        $this->assertNotContains('Smart Groceries Admin Verification Code', $sentSubjects);
    }

    public function test_non_developer_admin_cannot_access_or_toggle_admin_2fa(): void
    {
        $superAdminRole = Role::firstOrCreate(['name' => 'Super Administrator', 'guard_name' => 'web']);

        $superAdmin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
            'email' => 'superadmin@smartgroceries.org',
        ]);
        $superAdmin->assignRole($superAdminRole);

        $getResponse = $this->actingAs($superAdmin)
            ->withSession(['admin_2fa_verified' => true])
            ->get(route('admin.security.2fa.index'));

        $getResponse->assertForbidden();

        $postResponse = $this->actingAs($superAdmin)
            ->withSession(['admin_2fa_verified' => true])
            ->post(route('admin.security.2fa.toggle'), ['action' => 'enable']);

        $postResponse->assertForbidden();
        $this->assertFalse(SiteSetting::isAdminTwoFactorEnabled());
    }
}
