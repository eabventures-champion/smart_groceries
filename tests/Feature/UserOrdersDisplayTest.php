<?php

namespace Tests\Feature;

use App\Models\DeliveryCity;
use App\Models\DeliveryDistrict;
use App\Models\DeliveryRegion;
use App\Models\Order;
use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserOrdersDisplayTest extends TestCase
{
    use RefreshDatabase;

    public function createApplication()
    {
        $app = require __DIR__.'/../../bootstrap/app.php';
        $app->make(Kernel::class)->bootstrap();
        return $app;
    }

    private function createDeliveryHierarchy(): array
    {
        $region = DeliveryRegion::create(['region_name' => 'Greater Accra']);
        $district = DeliveryDistrict::create([
            'region_id' => $region->id,
            'district_name' => 'University of Ghana',
        ]);
        $city = DeliveryCity::create([
            'region_id' => $region->id,
            'district_id' => $district->id,
            'city' => 'Legon Hall',
            'residence_type' => 'resident',
        ]);

        return [$region, $district, $city];
    }

    public function test_user_order_page_and_dashboard_show_orders_even_when_order_email_differs_from_account_email(): void
    {
        [$region, $district, $city] = $this->createDeliveryHierarchy();

        $esther = User::factory()->create([
            'name' => 'Esther Etse',
            'email' => 'sedinamestheretse@gmail.com',
            'role' => 'user',
            'status' => 'active',
        ]);

        $otherUser = User::factory()->create([
            'name' => 'Other Customer',
            'email' => 'other@example.com',
            'role' => 'user',
            'status' => 'active',
        ]);

        Order::create([
            'user_id' => $esther->id,
            'region_id' => $region->id,
            'district_id' => $district->id,
            'city_id' => $city->id,
            'name' => 'Esther Etse',
            'email' => 'old-esther@example.com',
            'phone' => '0597038753',
            'adress' => 'Legon Hall',
            'currency' => 'GHS',
            'amount' => 95.00,
            'invoice_no' => 'SMART91589703',
            'order_date' => '07 December 2026',
            'order_month' => 'December',
            'order_year' => '2026',
            'status' => 'delivered',
            'delivered_date' => '2026-12-10 13:25:00',
        ]);

        Order::create([
            'user_id' => $esther->id,
            'region_id' => $region->id,
            'district_id' => $district->id,
            'city_id' => $city->id,
            'name' => 'Esther Etse',
            'email' => 'old-esther@example.com',
            'phone' => '0597038753',
            'adress' => 'Legon Hall',
            'currency' => 'GHS',
            'amount' => 1.00,
            'invoice_no' => 'SMART74909093',
            'order_date' => '07 December 2026',
            'order_month' => 'December',
            'order_year' => '2026',
            'status' => 'pending',
        ]);

        Order::create([
            'user_id' => $otherUser->id,
            'region_id' => $region->id,
            'district_id' => $district->id,
            'city_id' => $city->id,
            'name' => 'Other Customer',
            'email' => $esther->email,
            'phone' => '0597038754',
            'adress' => 'Volta Hall',
            'currency' => 'GHS',
            'amount' => 50.00,
            'invoice_no' => 'SMART00000001',
            'order_date' => '07 December 2026',
            'order_month' => 'December',
            'order_year' => '2026',
            'status' => 'pending',
        ]);

        $ordersPageResponse = $this->actingAs($esther)->get(route('user.order.page'));
        $ordersPageResponse->assertOk();
        $ordersPageResponse->assertSee('2 orders placed');
        $ordersPageResponse->assertSee('SMART91589703');
        $ordersPageResponse->assertSee('SMART74909093');
        $ordersPageResponse->assertDontSee('No orders yet');
        $ordersPageResponse->assertDontSee('SMART00000001');

        $dashboardResponse = $this->actingAs($esther)->get(route('dashboard'));
        $dashboardResponse->assertOk();
        $dashboardResponse->assertViewHas('totalOrders', 2);
        $dashboardResponse->assertViewHas('pendingOrders', 1);
        $dashboardResponse->assertViewHas('completedOrders', 1);
    }

    public function test_admin_client_detail_counts_delivered_orders_correctly(): void
    {
        [$region, $district, $city] = $this->createDeliveryHierarchy();

        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
        ]);

        $customer = User::factory()->create([
            'role' => 'user',
            'status' => 'active',
        ]);

        foreach (['SMART10000001', 'SMART10000002'] as $invoice) {
            Order::create([
                'user_id' => $customer->id,
                'region_id' => $region->id,
                'district_id' => $district->id,
                'city_id' => $city->id,
                'name' => $customer->name,
                'email' => $customer->email,
                'phone' => '0597038753',
                'adress' => 'Legon Hall',
                'currency' => 'GHS',
                'amount' => 50.00,
                'invoice_no' => $invoice,
                'order_date' => '07 December 2026',
                'order_month' => 'December',
                'order_year' => '2026',
                'status' => 'delivered',
                'delivered_date' => '2026-12-10 13:25:00',
            ]);
        }

        Order::create([
            'user_id' => $customer->id,
            'region_id' => $region->id,
            'district_id' => $district->id,
            'city_id' => $city->id,
            'name' => $customer->name,
            'email' => $customer->email,
            'phone' => '0597038753',
            'adress' => 'Legon Hall',
            'currency' => 'GHS',
            'amount' => 25.00,
            'invoice_no' => 'SMART10000003',
            'order_date' => '07 December 2026',
            'order_month' => 'December',
            'order_year' => '2026',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin)
            ->withSession(['admin_2fa_verified' => true])
            ->get(route('admin.client.detail', $customer->id));

        $response->assertOk();
        $response->assertViewHas('totalOrders', 3);
        $response->assertViewHas('pendingOrders', 1);
        $response->assertViewHas('completedOrders', 2);
    }
}
