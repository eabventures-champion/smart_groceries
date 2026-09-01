<?php

namespace Tests\Feature\Auth;

use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_non_student_users_can_register(): void
    {
        Mail::fake();

        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'status_identity' => 'non-student',
            'institution' => 'University of Ghana',
            'location' => 'Staff Quarters',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertGuest();
        $response->assertRedirect(route('register'));
        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'status_identity' => 'non-student',
            'institution' => 'University of Ghana',
            'location' => 'Staff Quarters',
        ]);
    }

    public function test_students_can_register(): void
    {
        Mail::fake();

        $response = $this->post('/register', [
            'name' => 'Student User',
            'email' => 'student@example.com',
            'status_identity' => 'student',
            'institution' => 'University of Ghana',
            'resident_type' => 'resident',
            'year_of_admission' => date('Y'),
            'year_of_completion' => date('Y') + 4,
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertGuest();
        $this->assertDatabaseHas('users', [
            'email' => 'student@example.com',
            'status_identity' => 'student',
            'institution' => 'University of Ghana',
            'resident_type' => 'resident',
        ]);
    }

    public function test_partners_can_register_with_resident_type(): void
    {
        Mail::fake();

        $response = $this->post('/register', [
            'name' => 'Partner Resident',
            'email' => 'partner_resident@institution.com',
            'status_identity' => 'partner',
            'institution' => 'University of Ghana',
            'resident_type' => 'resident',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertGuest();
        $this->assertDatabaseHas('users', [
            'email' => 'partner_resident@institution.com',
            'status_identity' => 'partner',
            'institution' => 'University of Ghana',
            'resident_type' => 'resident',
        ]);
    }

    public function test_partners_can_register_with_non_resident_type(): void
    {
        Mail::fake();

        $response = $this->post('/register', [
            'name' => 'Partner Non Resident',
            'email' => 'partner_nonresident@institution.com',
            'status_identity' => 'partner',
            'institution' => 'University of Ghana',
            'resident_type' => 'non-resident',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertGuest();
        $this->assertDatabaseHas('users', [
            'email' => 'partner_nonresident@institution.com',
            'status_identity' => 'partner',
            'institution' => 'University of Ghana',
            'resident_type' => 'non-resident',
        ]);
    }

    public function test_partners_can_register_with_location_type(): void
    {
        Mail::fake();

        $response = $this->post('/register', [
            'name' => 'Partner Location',
            'email' => 'partner_location@institution.com',
            'status_identity' => 'partner',
            'institution' => 'University of Ghana',
            'resident_type' => 'location',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertGuest();
        $this->assertDatabaseHas('users', [
            'email' => 'partner_location@institution.com',
            'status_identity' => 'partner',
            'institution' => 'University of Ghana',
            'resident_type' => 'location',
        ]);
    }

    public function test_partner_can_setup_residence_or_location_after_login(): void
    {
        $user = \App\Models\User::create([
            'name' => 'Logged In Partner',
            'email' => 'partner_login@institution.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'user',
            'status' => 'active',
            'status_identity' => 'partner',
            'institution' => 'University of Ghana',
            'resident_type' => 'location',
        ]);

        $this->actingAs($user);

        $response = $this->post(route('user.setup_residence'), [
            'location' => 'Main Gate Administration',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'hall' => 'Main Gate Administration',
            'location' => 'Main Gate Administration',
        ]);
    }
}
