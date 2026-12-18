<?php

namespace Tests\Feature;

use App\Models\AffiliatePayout;
use App\Models\Order;
use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAffiliateDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function createApplication()
    {
        $app = require __DIR__.'/../../bootstrap/app.php';
        $app->make(Kernel::class)->bootstrap();
        return $app;
    }

    private function makeAdmin(string $email = 'admin@smartgroceries.org'): User
    {
        return User::factory()->create([
            'name' => 'Admin User',
            'email' => $email,
            'role' => 'admin',
            'status' => 'active',
        ]);
    }

    private function makeAffiliate(string $name, string $email, string $code): User
    {
        $user = new User([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make('password'),
            'referral_code' => $code,
        ]);
        $user->role = 'user';
        $user->status = 'active';
        $user->email_verified_at = now();
        $user->save();

        return $user;
    }

    private function createOrderFor(User $user, string $invoice): Order
    {
        $order = new Order([
            'user_id' => $user->id,
            'region_id' => 1,
            'district_id' => 1,
            'city_id' => 1,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => '0240000000',
            'payment_type' => 'cash',
            'payment_method' => 'cash',
            'currency' => 'GHS',
            'amount' => 50,
            'invoice_no' => $invoice,
            'order_date' => now()->toDateString(),
            'order_month' => now()->format('F'),
            'order_year' => now()->format('Y'),
        ]);
        $order->status = 'pending';
        $order->save();

        return $order;
    }

    public function test_admin_can_delete_single_affiliate_without_orders_or_payouts(): void
    {
        $admin = $this->makeAdmin();
        $affiliate = $this->makeAffiliate('Bot Affiliate', 'bot.aff@example.com', 'SG-BOT001');

        $response = $this->actingAs($admin)
            ->from(route('all.affiliates'))
            ->delete(route('admin.affiliate.delete', $affiliate->id));

        $response->assertRedirect(route('all.affiliates'));
        $response->assertSessionHas('alert-type', 'success');
        $this->assertDatabaseMissing('users', ['id' => $affiliate->id]);
    }

    public function test_single_delete_refuses_affiliate_with_existing_orders(): void
    {
        $admin = $this->makeAdmin();
        $affiliate = $this->makeAffiliate('Order Affiliate', 'order.aff@example.com', 'SG-ORD001');
        $this->createOrderFor($affiliate, 'INV-AFF-001');

        $response = $this->actingAs($admin)
            ->from(route('all.affiliates'))
            ->delete(route('admin.affiliate.delete', $affiliate->id));

        $response->assertRedirect(route('all.affiliates'));
        $response->assertSessionHas('alert-type', 'warning');
        $this->assertDatabaseHas('users', ['id' => $affiliate->id]);
    }

    public function test_single_delete_refuses_affiliate_with_existing_payouts(): void
    {
        $admin = $this->makeAdmin();
        $affiliate = $this->makeAffiliate('Payout Affiliate', 'payout.aff@example.com', 'SG-PAY001');

        AffiliatePayout::create([
            'user_id' => $affiliate->id,
            'amount' => 25.00,
            'status' => 'pending',
            'payment_method' => 'Mobile Money',
        ]);

        $response = $this->actingAs($admin)
            ->from(route('all.affiliates'))
            ->delete(route('admin.affiliate.delete', $affiliate->id));

        $response->assertRedirect(route('all.affiliates'));
        $response->assertSessionHas('alert-type', 'warning');
        $this->assertDatabaseHas('users', ['id' => $affiliate->id]);
    }

    public function test_single_delete_forbids_deleting_admin_account(): void
    {
        $admin = $this->makeAdmin('admin1@smartgroceries.org');
        $otherAdmin = $this->makeAdmin('admin2@smartgroceries.org');

        $response = $this->actingAs($admin)
            ->delete(route('admin.affiliate.delete', $otherAdmin->id));

        $response->assertStatus(403);
        $this->assertDatabaseHas('users', ['id' => $otherAdmin->id]);
    }

    public function test_non_admin_user_cannot_access_affiliate_delete_routes(): void
    {
        $regularUser = $this->makeAffiliate('Regular User', 'regular@example.com', 'SG-REG001');
        $target = $this->makeAffiliate('Target Affiliate', 'target@example.com', 'SG-TRG001');

        $singleResp = $this->actingAs($regularUser)
            ->delete(route('admin.affiliate.delete', $target->id));
        $singleResp->assertRedirect('dashboard');

        $bulkResp = $this->actingAs($regularUser)
            ->post(route('admin.affiliate.bulk_delete'), ['ids' => [$target->id]]);
        $bulkResp->assertRedirect('dashboard');

        $this->assertDatabaseHas('users', ['id' => $target->id]);
    }

    public function test_bulk_delete_removes_multiple_clean_affiliates(): void
    {
        $admin = $this->makeAdmin();
        $aff1 = $this->makeAffiliate('Spam One', 'spam1@example.com', 'SG-SPM001');
        $aff2 = $this->makeAffiliate('Spam Two', 'spam2@example.com', 'SG-SPM002');
        $affKeep = $this->makeAffiliate('Legit Keep', 'keep@example.com', 'SG-KEEP01');

        $response = $this->actingAs($admin)
            ->from(route('all.affiliates'))
            ->post(route('admin.affiliate.bulk_delete'), [
                'ids' => [$aff1->id, $aff2->id],
            ]);

        $response->assertRedirect(route('all.affiliates'));
        $response->assertSessionHas('alert-type', 'success');
        $this->assertDatabaseMissing('users', ['id' => $aff1->id]);
        $this->assertDatabaseMissing('users', ['id' => $aff2->id]);
        $this->assertDatabaseHas('users', ['id' => $affKeep->id]);
    }

    public function test_bulk_delete_skips_protected_and_admin_accounts_while_deleting_clean_ones(): void
    {
        $admin = $this->makeAdmin('admin1@smartgroceries.org');
        $otherAdmin = $this->makeAdmin('admin2@smartgroceries.org');
        $cleanAff = $this->makeAffiliate('Clean Bot', 'clean.bot@example.com', 'SG-CLN001');
        $orderAff = $this->makeAffiliate('Has Order', 'has.order@example.com', 'SG-ORD002');
        $payoutAff = $this->makeAffiliate('Has Payout', 'has.payout@example.com', 'SG-PAY002');

        $this->createOrderFor($orderAff, 'INV-AFF-002');
        AffiliatePayout::create([
            'user_id' => $payoutAff->id,
            'amount' => 30.00,
            'status' => 'completed',
            'payment_method' => 'Mobile Money',
        ]);

        $response = $this->actingAs($admin)
            ->from(route('all.affiliates'))
            ->post(route('admin.affiliate.bulk_delete'), [
                'ids' => [$cleanAff->id, $orderAff->id, $payoutAff->id, $otherAdmin->id],
            ]);

        $response->assertRedirect(route('all.affiliates'));
        $response->assertSessionHas('alert-type', 'warning');
        $this->assertDatabaseMissing('users', ['id' => $cleanAff->id]);
        $this->assertDatabaseHas('users', ['id' => $orderAff->id]);
        $this->assertDatabaseHas('users', ['id' => $payoutAff->id]);
        $this->assertDatabaseHas('users', ['id' => $otherAdmin->id]);
    }

    public function test_all_affiliates_page_renders_delete_controls(): void
    {
        $admin = $this->makeAdmin();
        $affiliate = $this->makeAffiliate('Visible Affiliate', 'visible.aff@example.com', 'SG-VIS001');

        $response = $this->actingAs($admin)->get(route('all.affiliates'));

        $response->assertStatus(200);
        $response->assertSee('id="selectAllAffiliates"', false);
        $response->assertSee('id="btnBulkDeleteAffiliates"', false);
        $response->assertSee('id="bulkDeleteAffiliatesForm"', false);
        $response->assertSee('class="form-check-input affiliate-select-checkbox"', false);
        $response->assertSee(route('admin.affiliate.delete', $affiliate->id), false);
    }
}
