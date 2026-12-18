<?php

namespace Tests\Feature\Auth;

use App\Models\DeliveryDistrict;
use App\Models\Order;
use App\Models\User;
use App\Services\RegistrationGuard;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class RegistrationBotProtectionTest extends TestCase
{
    use RefreshDatabase;

    public function createApplication()
    {
        $app = require __DIR__.'/../../../bootstrap/app.php';
        $app->make(Kernel::class)->bootstrap();
        return $app;
    }

    protected function setUp(): void
    {
        parent::setUp();

        DeliveryDistrict::create([
            'region_id' => 1,
            'district_name' => 'University of Ghana',
        ]);
    }

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Kwame Mensah',
            'email' => 'kwame.mensah@example.com',
            'status_identity' => 'student',
            'institution' => 'University of Ghana',
            'resident_type' => 'resident',
            'year_of_admission' => date('Y'),
            'year_of_completion' => date('Y') + 4,
            'password' => 'StrongPass123!',
            'password_confirmation' => 'StrongPass123!',
            RegistrationGuard::timestampFieldName() => RegistrationGuard::generateTimestampToken(now()->subSeconds(10)->timestamp),
        ], $overrides);
    }

    public function test_spam_bot_names_are_rejected(): void
    {
        Mail::fake();

        $spamNames = [
            '*** ⏳ Tested server pool is filling up fast: Head to https://ebm.toomat.ru/booth/go-b.php?s1',
            '*** ⭐ Ready to put a hosted mining server to work? Visit http://kariangroup.ru/old/go-b.php?34uc5w',
            'Check out www.spam-site.com for $3000 credit',
            'Bot12345 User',
            str_repeat('Abcd ', 20),
        ];

        foreach ($spamNames as $index => $badName) {
            $response = $this->postJson('/register', $this->validPayload([
                'name' => $badName,
                'email' => "spam{$index}@example.com",
            ]));

            $response->assertStatus(422)
                ->assertJsonValidationErrors(['name']);
        }

        $this->assertDatabaseCount('users', 0);
    }

    public function test_legitimate_human_names_are_accepted(): void
    {
        Mail::fake();

        $validNames = [
            'Kwame Mensah',
            'Dr. John A. Osei-Tutu',
            "Kofi O'Brien",
        ];

        foreach ($validNames as $index => $goodName) {
            $response = $this->postJson('/register', $this->validPayload([
                'name' => $goodName,
                'email' => "legit{$index}@example.com",
            ]));

            $response->assertStatus(200)
                ->assertJson(['success' => true]);
        }

        $this->assertDatabaseCount('users', 3);
    }

    public function test_non_existent_institution_is_rejected(): void
    {
        Mail::fake();

        $response = $this->postJson('/register', $this->validPayload([
            'institution' => 'Fake Bot University',
        ]));

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['institution']);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_blocked_disposable_and_abuse_email_domains_are_rejected(): void
    {
        Mail::fake();

        foreach (['speedrun2.0@mail.ru', 'bot@mailinator.com', 'spam@sub.yopmail.com'] as $email) {
            $response = $this->postJson('/register', $this->validPayload([
                'email' => $email,
            ]));

            $response->assertStatus(422)
                ->assertJsonValidationErrors(['email']);
        }

        $this->assertDatabaseCount('users', 0);
    }

    public function test_honeypot_field_blocks_registration(): void
    {
        Mail::fake();

        $jsonResponse = $this->postJson('/register', $this->validPayload([
            RegistrationGuard::honeypotFieldName() => 'https://spam-link.example',
        ]));

        $jsonResponse->assertStatus(422)
            ->assertJsonValidationErrors(['name']);

        $htmlResponse = $this->from('/register')->post('/register', $this->validPayload([
            'email' => 'another@example.com',
            RegistrationGuard::honeypotFieldName() => 'filled-by-bot',
        ]));

        $htmlResponse->assertRedirect('/register')
            ->assertSessionHasErrors(['name']);

        $this->assertDatabaseCount('users', 0);
    }

    public function test_fast_or_invalid_timestamp_submission_is_blocked(): void
    {
        Mail::fake();

        // Missing timestamp
        $missing = $this->postJson('/register', $this->validPayload([
            RegistrationGuard::timestampFieldName() => null,
        ]));
        $missing->assertStatus(422)->assertJsonValidationErrors(['name']);

        // Tampered timestamp
        $tampered = $this->postJson('/register', $this->validPayload([
            RegistrationGuard::timestampFieldName() => 'not-a-valid-encrypted-token',
        ]));
        $tampered->assertStatus(422)->assertJsonValidationErrors(['name']);

        // Too fast (0 seconds elapsed < min 3 seconds)
        $tooFast = $this->postJson('/register', $this->validPayload([
            RegistrationGuard::timestampFieldName() => RegistrationGuard::generateTimestampToken(now()->timestamp),
        ]));
        $tooFast->assertStatus(422)->assertJsonValidationErrors(['name']);

        $this->assertDatabaseCount('users', 0);
    }

    public function test_cloudflare_turnstile_verification_enforces_token_when_enabled(): void
    {
        Mail::fake();

        config([
            'services.turnstile.enabled' => true,
            'services.turnstile.site_key' => 'test-site-key',
            'services.turnstile.secret_key' => 'test-secret-key',
        ]);

        // 1. Missing token fails
        $missingResp = $this->postJson('/register', $this->validPayload());
        $missingResp->assertStatus(422)
            ->assertJsonValidationErrors(['cf-turnstile-response']);

        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => function (\Illuminate\Http\Client\Request $request) {
                if ($request['response'] === 'bad-token') {
                    return Http::response([
                        'success' => false,
                        'error-codes' => ['invalid-input-response'],
                    ], 200);
                }

                return Http::response([
                    'success' => true,
                ], 200);
            },
        ]);

        // 2. Rejected by Cloudflare fails
        $failedResp = $this->postJson('/register', $this->validPayload([
            'cf-turnstile-response' => 'bad-token',
        ]));
        $failedResp->assertStatus(422)
            ->assertJsonValidationErrors(['cf-turnstile-response']);

        // 3. Accepted by Cloudflare succeeds (JSON & HTML)
        $okJsonResp = $this->postJson('/register', $this->validPayload([
            'email' => 'turnstile.json@example.com',
            'cf-turnstile-response' => 'valid-token-1',
        ]));
        $okJsonResp->assertStatus(200)->assertJson(['success' => true]);

        $okHtmlResp = $this->post('/register', $this->validPayload([
            'email' => 'turnstile.html@example.com',
            'cf-turnstile-response' => 'valid-token-2',
        ]));
        $okHtmlResp->assertRedirect(route('register'))
            ->assertSessionHas('show_activation_modal', true);

        $this->assertDatabaseHas('users', ['email' => 'turnstile.json@example.com']);
        $this->assertDatabaseHas('users', ['email' => 'turnstile.html@example.com']);
    }

    public function test_rate_limiting_throttles_registration_and_email_check(): void
    {
        Mail::fake();

        for ($i = 1; $i <= 5; $i++) {
            $resp = $this->postJson('/register', $this->validPayload([
                'email' => "ratelimit{$i}@example.com",
            ]));
            $resp->assertStatus(200);
        }

        $throttled = $this->postJson('/register', $this->validPayload([
            'email' => 'ratelimit6@example.com',
        ]));
        $throttled->assertStatus(429);

        for ($i = 1; $i <= 20; $i++) {
            $this->getJson('/check-email-unique?email=probe' . $i . '@example.com')
                ->assertStatus(200);
        }

        $this->getJson('/check-email-unique?email=probe21@example.com')
            ->assertStatus(429);
    }

    public function test_confirmation_email_template_does_not_echo_untrusted_name(): void
    {
        $html = view('emails.user_confirmation_link', [
            'name' => '*** Spam Ad https://evil.example ***',
            'email' => 'victim@example.com',
            'confirmationUrl' => 'https://smartgroceries.org/user/confirm/1/abc',
        ])->render();

        $this->assertStringContainsString('Hello,', $html);
        $this->assertStringNotContainsString('evil.example', $html);
        $this->assertStringNotContainsString('Spam Ad', $html);
    }

    public function test_all_affiliates_only_lists_active_users(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
        ]);

        $activeUser = new User([
            'name' => 'Active Affiliate',
            'email' => 'active.aff@example.com',
            'password' => Hash::make('password'),
            'referral_code' => 'SG-ACTIV123',
        ]);
        $activeUser->role = 'user';
        $activeUser->status = 'active';
        $activeUser->save();

        $inactiveUser = new User([
            'name' => 'Inactive Bot Affiliate',
            'email' => 'inactive.bot@example.com',
            'password' => Hash::make('password'),
            'referral_code' => 'SG-BOT999',
        ]);
        $inactiveUser->role = 'user';
        $inactiveUser->status = 'inactive';
        $inactiveUser->save();

        $response = $this->actingAs($admin)->get(route('all.affiliates'));
        $response->assertStatus(200);

        $affiliates = $response->viewData('affiliates');
        $this->assertCount(1, $affiliates);
        $this->assertSame('active.aff@example.com', $affiliates->first()->email);
    }

    public function test_prune_unverified_command_deletes_stale_and_spam_accounts_safely(): void
    {
        // Stale unverified user (older than 48h) -> should be pruned
        $staleUnverified = new User([
            'name' => 'Stale User',
            'email' => 'stale@example.com',
            'password' => Hash::make('password'),
        ]);
        $staleUnverified->role = 'user';
        $staleUnverified->status = 'inactive';
        $staleUnverified->save();
        User::where('id', $staleUnverified->id)->update(['created_at' => now()->subHours(72)]);

        // Recent legitimate unverified user -> kept in normal mode and --spam mode
        $recentValidUnverified = new User([
            'name' => 'Ama Boateng',
            'email' => 'ama@example.com',
            'password' => Hash::make('password'),
        ]);
        $recentValidUnverified->role = 'user';
        $recentValidUnverified->status = 'inactive';
        $recentValidUnverified->save();

        // Recent spam unverified user -> kept in default mode, pruned with --spam
        $recentSpamUnverified = new User([
            'name' => '*** Visit https://evil.ru/go.php ***',
            'email' => 'spam.recent@example.com',
            'password' => Hash::make('password'),
        ]);
        $recentSpamUnverified->role = 'user';
        $recentSpamUnverified->status = 'inactive';
        $recentSpamUnverified->save();

        // Active user -> always preserved
        $activeUser = new User([
            'name' => 'Active Customer',
            'email' => 'active@example.com',
            'password' => Hash::make('password'),
        ]);
        $activeUser->role = 'user';
        $activeUser->status = 'active';
        $activeUser->email_verified_at = now();
        $activeUser->save();

        // Stale unverified user with an order -> preserved
        $staleWithOrder = new User([
            'name' => 'Has Order',
            'email' => 'hasorder@example.com',
            'password' => Hash::make('password'),
        ]);
        $staleWithOrder->role = 'user';
        $staleWithOrder->status = 'inactive';
        $staleWithOrder->save();
        User::where('id', $staleWithOrder->id)->update(['created_at' => now()->subHours(72)]);
        $order = new Order([
            'user_id' => $staleWithOrder->id,
            'region_id' => 1,
            'district_id' => 1,
            'city_id' => 1,
            'name' => 'Has Order',
            'email' => 'hasorder@example.com',
            'phone' => '0240000000',
            'payment_type' => 'cash',
            'payment_method' => 'cash',
            'currency' => 'GHS',
            'amount' => 50,
            'invoice_no' => 'INV-TEST-001',
            'order_date' => now()->toDateString(),
            'order_month' => now()->format('F'),
            'order_year' => now()->format('Y'),
        ]);
        $order->status = 'pending';
        $order->save();

        // Dry run deletes nothing
        $this->artisan('users:prune-unverified --spam --dry-run')->assertExitCode(0);
        $this->assertDatabaseHas('users', ['id' => $staleUnverified->id]);
        $this->assertDatabaseHas('users', ['id' => $recentSpamUnverified->id]);

        // Default run prunes only stale unverified without orders
        $this->artisan('users:prune-unverified')->assertExitCode(0);
        $this->assertDatabaseMissing('users', ['id' => $staleUnverified->id]);
        $this->assertDatabaseHas('users', ['id' => $recentValidUnverified->id]);
        $this->assertDatabaseHas('users', ['id' => $recentSpamUnverified->id]);
        $this->assertDatabaseHas('users', ['id' => $activeUser->id]);
        $this->assertDatabaseHas('users', ['id' => $staleWithOrder->id]);

        // --spam run prunes recent spam unverified as well, preserving valid & active & ordered
        $this->artisan('users:prune-unverified --spam')->assertExitCode(0);
        $this->assertDatabaseMissing('users', ['id' => $recentSpamUnverified->id]);
        $this->assertDatabaseHas('users', ['id' => $recentValidUnverified->id]);
        $this->assertDatabaseHas('users', ['id' => $activeUser->id]);
        $this->assertDatabaseHas('users', ['id' => $staleWithOrder->id]);
    }
}
