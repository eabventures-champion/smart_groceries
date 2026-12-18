<?php

namespace Tests\Feature;

use App\Models\DeliveryCity;
use App\Models\DeliveryDistrict;
use App\Models\DeliveryLocation;
use App\Models\DeliveryRegion;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminDeliveredOrdersModalTest extends TestCase
{
    use RefreshDatabase;

    public function createApplication()
    {
        $app = require __DIR__.'/../../bootstrap/app.php';
        $app->make(Kernel::class)->bootstrap();
        return $app;
    }

    private function makeAdmin(): User
    {
        return User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@smartgroceries.org',
            'role' => 'admin',
            'status' => 'active',
        ]);
    }

    private function makeCustomer(string $name, string $email, string $identity = 'student'): User
    {
        $user = new User([
            'name' => $name,
            'email' => $email,
            'phone' => '0241112233',
            'password' => Hash::make('password'),
            'status_identity' => $identity,
            'institution' => 'University of Ghana',
            'hall' => 'Commonwealth Hall',
        ]);
        $user->role = 'user';
        $user->status = 'active';
        $user->email_verified_at = now();
        $user->save();

        return $user;
    }

    private function makeProduct(string $name, float $price): Product
    {
        return Product::create([
            'brand_id' => 1,
            'category_id' => 1,
            'subcategory_id' => 1,
            'product_name' => $name,
            'product_slug' => strtolower(str_replace(' ', '-', $name)),
            'product_code' => 'PRD-' . rand(100, 999),
            'product_qty' => '50',
            'selling_price' => (string) $price,
            'short_descp' => 'Fresh item',
            'long_descp' => 'Fresh campus grocery item',
            'product_thumbnail' => 'upload/products/sample.png',
            'status' => 1,
        ]);
    }

    public function test_admin_dashboard_renders_clickable_total_delivered_card_and_modal(): void
    {
        $admin = $this->makeAdmin();

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('id="totalDeliveredCard"', false);
        $response->assertSee('data-bs-target="#deliveredOrdersModal"', false);
        $response->assertSee('id="deliveredOrdersModal"', false);
        $response->assertSee(route('admin.orders.delivered.summary'), false);
    }

    public function test_delivered_summary_endpoint_returns_only_delivered_orders_with_items_and_timestamps(): void
    {
        $admin = $this->makeAdmin();

        $region = DeliveryRegion::create(['region_name' => 'Greater Accra']);
        $district = DeliveryDistrict::create(['region_id' => $region->id, 'district_name' => 'University of Ghana']);
        $hall = DeliveryCity::create(['region_id' => $region->id, 'district_id' => $district->id, 'city' => 'Commonwealth Hall']);
        $nonStudentLoc = DeliveryLocation::create(['region_id' => $region->id, 'district_id' => $district->id, 'location_name' => 'Staff Quarters']);

        $student = $this->makeCustomer('Kwame Mensah', 'kwame@example.com', 'student');
        $nonStudent = $this->makeCustomer('Efua Staff', 'efua@example.com', 'non-student');

        $rice = $this->makeProduct('Jasmine Rice 5kg', 85.00);
        $oil = $this->makeProduct('Cooking Oil 2L', 40.00);

        $orderedTime1 = now()->subHours(4)->subMinutes(15);
        $deliveredTime1 = now()->subMinutes(50);

        $deliveredOrder1 = new Order([
            'user_id' => $student->id,
            'region_id' => $region->id,
            'district_id' => $district->id,
            'city_id' => $hall->id,
            'name' => 'Kwame Mensah',
            'email' => 'kwame@example.com',
            'phone' => '0241112233',
            'adress' => 'Room 42',
            'notes' => 'Call at main gate',
            'payment_type' => 'Paystack',
            'payment_method' => 'Paystack',
            'currency' => 'GHS',
            'amount' => 210.00,
            'invoice_no' => 'INV-DEL-001',
            'order_date' => $orderedTime1->format('d F Y'),
            'order_month' => $orderedTime1->format('F'),
            'order_year' => $orderedTime1->format('Y'),
            'shipped_date' => $orderedTime1->copy()->addHours(2)->toDateTimeString(),
            'delivered_date' => $deliveredTime1->toDateTimeString(),
        ]);
        $deliveredOrder1->status = 'delivered';
        $deliveredOrder1->created_at = $orderedTime1;
        $deliveredOrder1->save();

        OrderItem::create([
            'order_id' => $deliveredOrder1->id,
            'product_id' => $rice->id,
            'qty' => 2,
            'price' => 85.00,
            'size' => '5kg',
        ]);
        OrderItem::create([
            'order_id' => $deliveredOrder1->id,
            'product_id' => $oil->id,
            'qty' => 1,
            'price' => 40.00,
        ]);

        // Second delivered order (non-student)
        $orderedTime2 = now()->subDay();
        $deliveredTime2 = now()->subHours(20);

        $deliveredOrder2 = new Order([
            'user_id' => $nonStudent->id,
            'region_id' => $region->id,
            'district_id' => $district->id,
            'city_id' => $nonStudentLoc->id,
            'name' => 'Efua Staff',
            'email' => 'efua@example.com',
            'phone' => '0249998877',
            'payment_type' => 'Cash',
            'payment_method' => 'Cash',
            'currency' => 'GHS',
            'amount' => 40.00,
            'invoice_no' => 'INV-DEL-002',
            'order_date' => $orderedTime2->format('d F Y'),
            'order_month' => $orderedTime2->format('F'),
            'order_year' => $orderedTime2->format('Y'),
            'delivered_date' => $deliveredTime2->toDateTimeString(),
        ]);
        $deliveredOrder2->status = 'delivered';
        $deliveredOrder2->created_at = $orderedTime2;
        $deliveredOrder2->save();

        OrderItem::create([
            'order_id' => $deliveredOrder2->id,
            'product_id' => $oil->id,
            'qty' => 1,
            'price' => 40.00,
        ]);

        // Non-delivered order must NOT appear
        $pendingOrder = new Order([
            'user_id' => $student->id,
            'region_id' => $region->id,
            'district_id' => $district->id,
            'city_id' => $hall->id,
            'name' => 'Pending User',
            'email' => 'pending@example.com',
            'phone' => '0240000000',
            'payment_type' => 'Cash',
            'payment_method' => 'Cash',
            'currency' => 'GHS',
            'amount' => 99.00,
            'invoice_no' => 'INV-PEN-999',
            'order_date' => now()->format('d F Y'),
            'order_month' => now()->format('F'),
            'order_year' => now()->format('Y'),
        ]);
        $pendingOrder->status = 'pending';
        $pendingOrder->save();

        $response = $this->actingAs($admin)->getJson(route('admin.orders.delivered.summary'));

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'summary' => [
                    'total_delivered' => 2,
                    'total_revenue' => '250.00',
                    'total_items_delivered' => 4,
                ],
            ])
            ->assertJsonCount(2, 'orders');

        $orders = $response->json('orders');

        // Latest delivered order appears first (order 2, then order 1)
        $this->assertSame('INV-DEL-002', $orders[0]['invoice_no']);
        $this->assertSame('Location', $orders[0]['delivery_place_type']);
        $this->assertSame('Staff Quarters', $orders[0]['delivery_place_name']);

        $firstDelivered = $orders[1];
        $this->assertSame('INV-DEL-001', $firstDelivered['invoice_no']);
        $this->assertSame('Kwame Mensah', $firstDelivered['customer_name']);
        $this->assertSame('University of Ghana', $firstDelivered['institution']);
        $this->assertSame('Hall', $firstDelivered['delivery_place_type']);
        $this->assertSame('Commonwealth Hall', $firstDelivered['delivery_place_name']);
        $this->assertSame('Room 42', $firstDelivered['address']);
        $this->assertSame('Call at main gate', $firstDelivered['notes']);
        $this->assertSame($orderedTime1->format('M d, Y · h:i A'), $firstDelivered['ordered_at']);
        $this->assertSame($deliveredTime1->format('M d, Y · h:i A'), $firstDelivered['delivered_at']);
        $this->assertNotEmpty($firstDelivered['duration']);
        $this->assertCount(2, $firstDelivered['items']);
        $this->assertSame('Jasmine Rice 5kg', $firstDelivered['items'][0]['product_name']);
        $this->assertSame(2, $firstDelivered['items'][0]['qty']);
        $this->assertSame('170.00', $firstDelivered['items'][0]['line_total']);
    }

    public function test_non_admin_cannot_access_delivered_summary_endpoint(): void
    {
        $user = $this->makeCustomer('Regular Customer', 'customer@example.com');

        $response = $this->actingAs($user)->get(route('admin.orders.delivered.summary'));

        $response->assertRedirect('dashboard');
    }
}
