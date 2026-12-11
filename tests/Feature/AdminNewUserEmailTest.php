<?php

namespace Tests\Feature;

use App\Mail\AdminNewUserMail;
use App\Models\User;
use App\Notifications\RegisterUserNotification;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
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

    public function test_new_user_registration_emails_all_active_admins_and_renders_details(): void
    {
        Mail::fake();
        Notification::fake();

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
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHas('show_activation_modal', true);

        $registeredUser = User::where('email', 'marthafiawoyi@gmail.com')->firstOrFail();

        // Active admins receive AdminNewUserMail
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

        // Rendered email body contains user details and client detail link
        $mailable = new AdminNewUserMail($registeredUser);
        $this->assertSame('New Account Created: Martha Fiawoyi (Student)', $mailable->envelope()->subject);

        $html = view('mail.admin_new_user', [
            'registeredUser' => $registeredUser,
            'referrer' => null,
        ])->render();
        $this->assertStringContainsString('Martha Fiawoyi', $html);
        $this->assertStringContainsString('marthafiawoyi@gmail.com', $html);
        $this->assertStringContainsString('University of Ghana', $html);
        $this->assertStringContainsString('View Client Profile', $html);
        $this->assertStringContainsString(route('admin.client.detail', $registeredUser->id), $html);

        // Database notification still fires for admins
        Notification::assertSentTo([$activeAdmin1, $activeAdmin2], RegisterUserNotification::class);
    }
}
