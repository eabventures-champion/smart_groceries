<?php

namespace Tests\Feature;

use App\Models\DeliveryCity;
use App\Models\DeliveryDistrict;
use App\Models\DeliveryRegion;
use App\Models\Order;
use App\Models\User;
use App\Notifications\OrderDeliveringNotification;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AdminOrderStatusTransitionTest extends TestCase
{
    use RefreshDatabase;

    public function createApplication()
    {
        $app = require __DIR__.'/../../bootstrap/app.php';
        $app->make(Kernel::class)->bootstrap();
        return $app;
    }

    private function createOrderWithStatus(string $status): array
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
        ]);

        $customer = User::factory()->create([
            'role' => 'user',
            'status' => 'active',
        ]);

        $region = DeliveryRegion::create(['region_name' => 'Greater Accra']);
        $district = DeliveryDistrict::create([
            'region_id' => $region->id,
            'district_name' => 'University of Ghana',
        ]);
        $city = DeliveryCity::create([
            'region_id' => $region->id,
            'district_id' => $district->id,
            'city' => 'Volta Hall',
            'residence_type' => 'resident',
        ]);

        $order = Order::create([
            'user_id' => $customer->id,
            'region_id' => $region->id,
            'district_id' => $district->id,
            'city_id' => $city->id,
            'name' => 'Jasmine Jackson',
            'email' => 'jasmine@example.com',
            'phone' => '0597038753',
            'adress' => 'N/A',
            'currency' => 'GHS',
            'amount' => 180.40,
            'invoice_no' => 'SMART99154978',
            'order_date' => '04 December 2026',
            'order_month' => 'December',
            'order_year' => '2026',
            'status' => $status,
        ]);

        return [$admin, $customer, $order];
    }

    public function test_processing_order_details_renders_post_form_for_initiate_delivery(): void
    {
        [$admin, , $order] = $this->createOrderWithStatus('processing');

        $response = $this->actingAs($admin)
            ->withSession(['admin_2fa_verified' => true])
            ->get(route('admin.order.details', $order->id));

        $response->assertOk();
        $response->assertSee('action="' . route('processing-delivered', $order->id) . '"', false);
        $response->assertSee('method="POST"', false);
        $response->assertSee('Initiate Delivery');
        $response->assertDontSee('<a href="' . route('processing-delivered', $order->id) . '"', false);
    }

    public function test_admin_can_initiate_delivery_via_post_and_notify_customer(): void
    {
        Notification::fake();

        [$admin, $customer, $order] = $this->createOrderWithStatus('processing');

        $response = $this->actingAs($admin)
            ->withSession(['admin_2fa_verified' => true])
            ->post(route('processing-delivered', $order->id));

        $response->assertRedirect(route('admin.delivering.order'));
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'delivering',
        ]);
        Notification::assertSentTo($customer, OrderDeliveringNotification::class);
    }

    public function test_queued_pending_and_confirmed_order_details_render_post_forms_and_transition(): void
    {
        [$admin, , $queuedOrder] = $this->createOrderWithStatus('queued');

        $detailsResponse = $this->actingAs($admin)
            ->withSession(['admin_2fa_verified' => true])
            ->get(route('admin.order.details', $queuedOrder->id));
        $detailsResponse->assertOk();
        $detailsResponse->assertSee('action="' . route('admin.queued-confirm', $queuedOrder->id) . '"', false);

        $queuedPost = $this->actingAs($admin)
            ->withSession(['admin_2fa_verified' => true])
            ->post(route('admin.queued-confirm', $queuedOrder->id));
        $queuedPost->assertRedirect(route('admin.confirmed.order'));
        $this->assertDatabaseHas('orders', ['id' => $queuedOrder->id, 'status' => 'confirmed']);

        [, , $pendingOrder] = $this->createOrderWithStatus('pending');
        $pendingPost = $this->actingAs($admin)
            ->withSession(['admin_2fa_verified' => true])
            ->post(route('pending-confirm', $pendingOrder->id));
        $pendingPost->assertRedirect(route('admin.confirmed.order'));
        $this->assertDatabaseHas('orders', ['id' => $pendingOrder->id, 'status' => 'confirmed']);

        $confirmedPost = $this->actingAs($admin)
            ->withSession(['admin_2fa_verified' => true])
            ->post(route('confirm-processing', $pendingOrder->id));
        $confirmedPost->assertRedirect(route('admin.processing.order'));
        $this->assertDatabaseHas('orders', ['id' => $pendingOrder->id, 'status' => 'processing']);
    }
}
