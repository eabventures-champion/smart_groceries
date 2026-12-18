<?php

namespace Tests\Feature;

use App\Mail\AdminNewUserMail;
use App\Models\DeliveryDistrict;
use App\Models\User;
use App\Notifications\RegisterUserNotification;
use App\Services\RegistrationGuard;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class AdminNewUserEmailTest extends TestCase
{
    use RefreshDatabase;

    public function createApplication()
    {
        $app = require __DIR__.'/../../bootstrap/app.php';
        $app->make(Kernel::class)->bootstrap();
        return $app;
    }

    public function test_new_user_registration_defers_admin_notifications_until_email_confirmation(): void
    {
        Mail::fake();
        Notification::fake();

        DeliveryDistrict::create([
            'region_id' => 1,
            'district_name' => 'University of Ghana',
        ]);

        $activeAdmin1 = User::factory()->create([
            'name' => 'Admin One',
            'email' => 'admin1@smartgroceries.org',
            'role' => 'admin',
            'status' => 'active',
        ]);

        $activeAdmin2 = User::factory()->create([
            'name' => 'Admin Two',
            'email' => 'admin2@smartgroceries.org',
            'role' => 'admin',
            'status' => 'active',
        ]);

        $inactiveAdmin = User::factory()->create([
            'name' => 'Inactive Admin',
            'email' => 'inactive-admin@smartgroceries.org',
            'role' => 'admin',
            'status' => 'inactive',
        ]);

        $regularUser = User::factory()->create([
            'name' => 'Regular Customer',
            'email' => 'regular@example.com',
            'role' => 'user',
            'status' => 'active',
        ]);

        $response = $this->post('/register', [
            'name' => 'Martha Fiawoyi',
            'email' => 'marthafiawoyi@gmail.com',
            'status_identity' => 'student',
            'institution' => 'University of Ghana',
            'resident_type' => 'resident',
            'year_of_admission' => date('Y'),
            'year_of_completion' => date('Y') + 4,
            'password' => 'SecretPass123!',
            'password_confirmation' => 'SecretPass123!',
            RegistrationGuard::timestampFieldName() => RegistrationGuard::generateTimestampToken(now()->subSeconds(10)->timestamp),
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHas('show_activation_modal', true);

        $registeredUser = User::where('email', 'marthafiawoyi@gmail.com')->firstOrFail();
        $this->assertSame('inactive', $registeredUser->status);
        $this->assertNull($registeredUser->referral_code);
        $this->assertNull($registeredUser->student_id);

        // Before email confirmation, admins are NOT spammed
        Mail::assertNotSent(AdminNewUserMail::class);
        Notification::assertNothingSent();

        // Confirm account via signed verification link
        $confirmationUrl = URL::temporarySignedRoute(
            'user.confirm',
            now()->addHours(24),
            [
                'user' => $registeredUser->id,
                'hash' => sha1($registeredUser->email),
            ]
        );

        $confirmResponse = $this->get($confirmationUrl);
        $confirmResponse->assertRedirect(route('login'));

        $registeredUser->refresh();
        $this->assertSame('active', $registeredUser->status);
        $this->assertNotNull($registeredUser->email_verified_at);
        $this->assertNotNull($registeredUser->referral_code);
        $this->assertNotNull($registeredUser->student_id);

        // Active admins receive AdminNewUserMail upon confirmation
        Mail::assertSent(AdminNewUserMail::class, 2);
        Mail::assertSent(AdminNewUserMail::class, function (AdminNewUserMail $mail) use ($activeAdmin1, $registeredUser) {
            return $mail->hasTo($activeAdmin1->email)
                && $mail->registeredUser->id === $registeredUser->id;
        });
        Mail::assertSent(AdminNewUserMail::class, function (AdminNewUserMail $mail) use ($activeAdmin2, $registeredUser) {
            return $mail->hasTo($activeAdmin2->email)
                && $mail->registeredUser->id === $registeredUser->id;
        });

        // Inactive admin and regular user do NOT receive AdminNewUserMail
        Mail::assertNotSent(AdminNewUserMail::class, function (AdminNewUserMail $mail) use ($inactiveAdmin) {
            return $mail->hasTo($inactiveAdmin->email);
        });
        Mail::assertNotSent(AdminNewUserMail::class, function (AdminNewUserMail $mail) use ($regularUser) {
            return $mail->hasTo($regularUser->email);
        });

        // Rendered email body contains user details, verified status, and client detail link
        $mailable = new AdminNewUserMail($registeredUser);
        $this->assertSame('New Account Created: Martha Fiawoyi (Student)', $mailable->envelope()->subject);

        $html = view('mail.admin_new_user', [
            'registeredUser' => $registeredUser,
            'referrer' => null,
        ])->render();
        $this->assertStringContainsString('Martha Fiawoyi', $html);
        $this->assertStringContainsString('marthafiawoyi@gmail.com', $html);
        $this->assertStringContainsString('University of Ghana', $html);
        $this->assertStringContainsString('Active (Email Verified)', $html);
        $this->assertStringContainsString('View Client Profile', $html);
        $this->assertStringContainsString(route('admin.client.detail', $registeredUser->id), $html);

        // Database notification fires for admins on activation
        Notification::assertSentTo([$activeAdmin1, $activeAdmin2], RegisterUserNotification::class);
    }
}
