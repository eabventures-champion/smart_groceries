<?php

namespace Tests\Feature;

use App\Mail\AdminNewOrderMail;
use App\Mail\LowStockAlertMail;
use App\Mail\OrderMail;
use App\Models\DeliveryCity;
use App\Models\DeliveryDistrict;
use App\Models\DeliveryRegion;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PendingCheckout;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\User;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Mockery;
use Spatie\Permission\Models\Role;
use Tests\TestCase;
use Unicodeveloper\Paystack\Paystack;

class OrderPlacementEmailTest extends TestCase
{
    use RefreshDatabase;

    public function createApplication()
    {
        $app = require __DIR__.'/../../bootstrap/app.php';
        $app->make(Kernel::class)->bootstrap();
        return $app;
    }

    public function test_order_alert_admins_filters_only_super_administrator_and_developer_roles(): void
    {
        $superAdminRole = Role::firstOrCreate(['name' => 'Super Administrator', 'guard_name' => 'web']);
        $developerRole = Role::firstOrCreate(['name' => 'Developer', 'guard_name' => 'web']);
        $expertRole = Role::firstOrCreate(['name' => 'expert', 'guard_name' => 'web']);
        $managerRole = Role::firstOrCreate(['name' => 'Manager', 'guard_name' => 'web']);

        $superAdmin = User::factory()->create([
            'role' => 'admin',
            'email' => 'alex@smartgroceries.org',
        ]);
        $superAdmin->assignRole($superAdminRole);

        $developer = User::factory()->create([
            'role' => 'admin',
            'email' => 'dev@smartgroceries.org',
        ]);
        $developer->assignRole($developerRole);

        $dualRoleAdmin = User::factory()->create([
            'role' => 'admin',
            'email' => 'lead@smartgroceries.org',
        ]);
        $dualRoleAdmin->assignRole([$superAdminRole, $developerRole]);

        $expertUser = User::factory()->create([
            'role' => 'expert',
            'email' => 'expert@smartgroceries.org',
        ]);
        $expertUser->assignRole($expertRole);

        $managerAdmin = User::factory()->create([
            'role' => 'admin',
            'email' => 'manager@smartgroceries.org',
        ]);
        $managerAdmin->assignRole($managerRole);

        $regularCustomer = User::factory()->create([
            'role' => 'user',
            'email' => 'customer@smartgroceries.org',
        ]);
        $regularCustomer->assignRole($developerRole);

        $recipients = User::orderAlertAdmins();
        $recipientEmails = $recipients->pluck('email')->all();

        $this->assertCount(3, $recipients);
        $this->assertContains('alex@smartgroceries.org', $recipientEmails);
        $this->assertContains('dev@smartgroceries.org', $recipientEmails);
        $this->assertContains('lead@smartgroceries.org', $recipientEmails);
        $this->assertNotContains('expert@smartgroceries.org', $recipientEmails);
        $this->assertNotContains('manager@smartgroceries.org', $recipientEmails);
        $this->assertNotContains('customer@smartgroceries.org', $recipientEmails);
    }

    public function test_order_placement_sends_emails_to_super_admin_developer_and_customer(): void
    {
        Mail::fake();
        Notification::fake();

        $superAdminRole = Role::firstOrCreate(['name' => 'Super Administrator', 'guard_name' => 'web']);
        $developerRole = Role::firstOrCreate(['name' => 'Developer', 'guard_name' => 'web']);
        $expertRole = Role::firstOrCreate(['name' => 'expert', 'guard_name' => 'web']);

        $superAdmin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
            'name' => 'Alex',
            'email' => 'alex@smartgroceries.org',
        ]);
        $superAdmin->assignRole($superAdminRole);

        $developer = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
            'name' => 'Developer',
            'email' => 'dev@smartgroceries.org',
        ]);
        $developer->assignRole($developerRole);

        $expert = User::factory()->create([
            'role' => 'expert',
            'status' => 'active',
            'name' => 'Samuel Success',
            'email' => 'izsuccess14@gmail.com',
        ]);
        $expert->assignRole($expertRole);

        $customer = User::factory()->create([
            'role' => 'user',
            'status' => 'active',
            'name' => 'Ama Mensah',
            'email' => 'ama@example.com',
            'status_identity' => 'student',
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

        $product = Product::create([
            'brand_id' => 1,
            'category_id' => 1,
            'subcategory_id' => 1,
            'product_name' => 'Golden Palm Oil',
            'product_slug' => 'golden-palm-oil',
            'product_code' => 'OIL-001',
            'product_qty' => '50',
            'selling_price' => '45.00',
            'short_descp' => 'Pure palm oil',
            'long_descp' => 'Pure palm oil 2L bottle',
            'product_thumbnail' => 'upload/products/thumbnail/oil.jpg',
            'status' => 1,
        ]);

        ProductAttribute::create([
            'product_id' => $product->id,
            'size' => '2L',
            'price' => 45.00,
            'stock' => 50,
            'sku' => 'OIL-001-2L',
            'status' => 1,
        ]);

        Cart::destroy();
        Cart::add([
            'id' => $product->id,
            'name' => $product->product_name,
            'qty' => 2,
            'price' => 45.00,
            'weight' => 1,
            'options' => [
                'size' => '2L',
                'color' => null,
                'vendor' => null,
            ],
        ]);

        $subtotal = (float) Cart::total(2, '.', '');
        $expectedPesewas = (int) round($subtotal * 100);
        $reference = 'REF-' . uniqid();

        $paystackMock = Mockery::mock(Paystack::class);
        $paystackMock->shouldReceive('getPaymentData')
            ->once()
            ->andReturn([
                'status' => true,
                'data' => [
                    'status' => 'success',
                    'reference' => $reference,
                    'amount' => $expectedPesewas,
                    'currency' => 'GHS',
                    'receipt_number' => 'RCPT-1001',
                    'metadata' => [
                        'name' => $customer->name,
                        'email' => $customer->email,
                        'phone' => '0243036092',
                        'address' => 'Room 12',
                        'region_id' => $region->id,
                        'district_id' => $district->id,
                        'city_id' => $city->id,
                        'notes' => 'Call on arrival',
                    ],
                ],
            ]);
        $this->app->instance(Paystack::class, $paystackMock);

        $response = $this->actingAs($customer)
            ->withSession([
                'pending_payment' => [
                    'reference' => $reference,
                    'amount_pesewas' => $expectedPesewas,
                    'currency' => 'GHS',
                ],
            ])
            ->get('/payment/callback');

        $response->assertRedirect(route('user.order.page'));

        $this->assertDatabaseHas('orders', [
            'user_id' => $customer->id,
            'email' => $customer->email,
            'transaction_id' => $reference,
        ]);

        Mail::assertSent(AdminNewOrderMail::class, function (AdminNewOrderMail $mail) use ($superAdmin, $subtotal) {
            return $mail->hasTo($superAdmin->email)
                && (float) $mail->order->amount === $subtotal;
        });

        Mail::assertSent(AdminNewOrderMail::class, function (AdminNewOrderMail $mail) use ($developer, $subtotal) {
            return $mail->hasTo($developer->email)
                && (float) $mail->order->amount === $subtotal;
        });

        Mail::assertNotSent(AdminNewOrderMail::class, function (AdminNewOrderMail $mail) use ($expert) {
            return $mail->hasTo($expert->email);
        });

        Mail::assertSent(OrderMail::class, function (OrderMail $mail) use ($customer, $subtotal) {
            return $mail->hasTo($customer->email)
                && $mail->order !== null
                && (float) $mail->order->amount === $subtotal;
        });
    }

    public function test_admin_and_customer_order_emails_render_order_details_and_amount_paid(): void
    {
        $customer = User::factory()->create([
            'role' => 'user',
            'name' => 'Kwame Boateng',
            'email' => 'kwame@example.com',
        ]);

        $region = DeliveryRegion::create(['region_name' => 'Ashanti']);
        $district = DeliveryDistrict::create([
            'region_id' => $region->id,
            'district_name' => 'KNUST',
        ]);
        $city = DeliveryCity::create([
            'region_id' => $region->id,
            'district_id' => $district->id,
            'city' => 'Unity Hall',
            'residence_type' => 'resident',
        ]);

        $product = Product::create([
            'brand_id' => 1,
            'category_id' => 1,
            'subcategory_id' => 1,
            'product_name' => 'Jasmine Rice 5kg',
            'product_slug' => 'jasmine-rice-5kg',
            'product_code' => 'RICE-005',
            'product_qty' => '30',
            'selling_price' => '120.00',
            'short_descp' => 'Fragrant jasmine rice',
            'long_descp' => 'Fragrant jasmine rice 5kg bag',
            'product_thumbnail' => 'upload/products/thumbnail/rice.jpg',
            'status' => 1,
        ]);

        $order = Order::create([
            'user_id' => $customer->id,
            'region_id' => $region->id,
            'district_id' => $district->id,
            'city_id' => $city->id,
            'name' => 'Kwame Boateng',
            'email' => 'kwame@example.com',
            'phone' => '0241112233',
            'adress' => 'Block B, Room 4',
            'payment_type' => 'Mobile money',
            'payment_method' => 'Mobile money',
            'transaction_id' => 'TRX-987654',
            'currency' => 'GHS',
            'amount' => 255.00,
            'order_number' => 'ORD-987654',
            'invoice_no' => 'SMART88776655',
            'order_date' => '07 December 2026',
            'order_month' => 'December',
            'order_year' => '2026',
            'status' => 'pending',
            'estimated_delivery_date' => '2026-12-08',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'size' => '5kg',
            'qty' => 2,
            'price' => 120.00,
        ]);

        $adminMail = new AdminNewOrderMail($order, 240.00, 15.00);
        $adminHtml = $adminMail->render();

        $this->assertStringContainsString('SMART88776655', $adminHtml);
        $this->assertStringContainsString('Kwame Boateng', $adminHtml);
        $this->assertStringContainsString('Jasmine Rice 5kg', $adminHtml);
        $this->assertStringContainsString('08 December 2026', $adminHtml);
        $this->assertStringContainsString('255.00', $adminHtml);
        $this->assertStringContainsString('240.00', $adminHtml);
        $this->assertStringContainsString('15.00', $adminHtml);

        $customerMail = new OrderMail([
            'invoice_no' => $order->invoice_no,
            'amount' => $order->amount,
            'name' => $order->name,
            'email' => $order->email,
        ], $order, 240.00, 15.00);
        $customerHtml = $customerMail->render();

        $this->assertStringContainsString('SMART88776655', $customerHtml);
        $this->assertStringContainsString('Kwame Boateng', $customerHtml);
        $this->assertStringContainsString('Jasmine Rice 5kg', $customerHtml);
        $this->assertStringContainsString('08 December 2026', $customerHtml);
        $this->assertStringContainsString('255.00', $customerHtml);
    }

    public function test_all_email_templates_render_with_logo_and_brand_layout(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'name' => 'Evans Owusu',
            'email' => 'evans@example.com',
        ]);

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

        $product = Product::create([
            'brand_id' => 1,
            'category_id' => 1,
            'subcategory_id' => 1,
            'product_name' => 'Test Mackerel',
            'product_slug' => 'test-mackerel',
            'product_code' => 'FISH-001',
            'product_qty' => '5',
            'selling_price' => '25.00',
            'short_descp' => 'Canned mackerel',
            'long_descp' => 'Canned mackerel 400g',
            'product_thumbnail' => 'upload/products/thumbnail/fish.jpg',
            'status' => 1,
        ]);

        $order = Order::create([
            'user_id' => $user->id,
            'region_id' => $region->id,
            'district_id' => $district->id,
            'city_id' => $city->id,
            'name' => 'Evans Owusu',
            'email' => 'evans@example.com',
            'phone' => '0240001122',
            'adress' => 'Legon Hall',
            'currency' => 'GHS',
            'amount' => 75.00,
            'invoice_no' => 'SMART11223344',
            'order_date' => '07 December 2026',
            'order_month' => 'December',
            'order_year' => '2026',
            'status' => 'pending',
        ]);

        $renderedTemplates = [
            view('emails.user_confirmation_link', [
                'name' => 'Evans Owusu',
                'confirmationUrl' => 'http://localhost:8000/user/confirm/10/hash',
            ])->render(),
            view('emails.user_confirmed', [
                'name' => 'Evans Owusu',
                'email' => 'evans@example.com',
            ])->render(),
            view('emails.admin_2fa_code', [
                'name' => 'Admin User',
                'code' => '654321',
                'ip' => '127.0.0.1',
            ])->render(),
            view('emails.admin_login_alert', [
                'name' => 'Admin User',
                'email' => 'admin@smartgroceries.org',
                'ip' => '127.0.0.1',
                'ua' => 'Chrome',
                'time' => 'Mon, Dec 7, 2026 2:15 PM',
            ])->render(),
            (new LowStockAlertMail($product, 5))->render(),
            (new OrderMail($order))->render(),
            (new AdminNewOrderMail($order, 75.00, 0.00))->render(),
        ];

        foreach ($renderedTemplates as $html) {
            $this->assertStringContainsString('Smart Groceries', $html);
            $this->assertStringContainsString('alt="Smart Groceries"', $html);
            $this->assertTrue(
                str_contains($html, 'smart_5.png') || str_contains($html, 'src="cid:'),
                'Expected rendered email to include Smart Groceries logo.'
            );
        }
    }

    public function test_payment_callback_fulfills_order_even_when_session_and_auth_are_lost(): void
    {
        Mail::fake();
        Notification::fake();

        $customer = User::factory()->create([
            'role' => 'user',
            'status' => 'active',
            'name' => 'Ama Sessionless',
            'email' => 'ama.sessionless@example.com',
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

        $product = Product::create([
            'brand_id' => 1,
            'category_id' => 1,
            'subcategory_id' => 1,
            'product_name' => 'Milo Tin 400g',
            'product_slug' => 'milo-tin-400g',
            'product_code' => 'MILO-400',
            'product_qty' => '50',
            'selling_price' => '60.00',
            'short_descp' => 'Chocolate malt drink',
            'long_descp' => 'Chocolate malt drink 400g tin',
            'product_thumbnail' => 'upload/products/thumbnail/milo.jpg',
            'status' => 1,
        ]);

        ProductAttribute::create([
            'product_id' => $product->id,
            'size' => '400g',
            'price' => 60.00,
            'stock' => 50,
            'sku' => 'MILO-400-STD',
            'status' => 1,
        ]);

        $reference = 'REF-NOSESS-' . uniqid();
        $pending = PendingCheckout::create([
            'reference' => $reference,
            'user_id' => $customer->id,
            'email' => $customer->email,
            'subtotal' => 120.00,
            'delivery_fee' => 15.00,
            'final_amount' => 135.00,
            'amount_pesewas' => 13500,
            'currency' => 'GHS',
            'metadata' => [
                'user_id' => $customer->id,
                'name' => $customer->name,
                'email' => $customer->email,
                'phone' => '0243036092',
                'address' => 'Room 4',
                'region_id' => $region->id,
                'district_id' => $district->id,
                'city_id' => $city->id,
                'notes' => 'Leave at porter lodge',
            ],
            'cart_items' => [
                [
                    'product_id' => $product->id,
                    'vendor_id' => null,
                    'color' => null,
                    'size' => '400g',
                    'qty' => 2,
                    'price' => 60.00,
                ],
            ],
            'status' => 'pending',
        ]);

        Cart::destroy();

        $paystackMock = Mockery::mock(Paystack::class);
        $paystackMock->shouldReceive('getPaymentData')
            ->once()
            ->andReturn([
                'status' => true,
                'data' => [
                    'status' => 'success',
                    'reference' => $reference,
                    'amount' => 13500,
                    'currency' => 'GHS',
                    'receipt_number' => 'RCPT-NOSESS',
                ],
            ]);
        $this->app->instance(Paystack::class, $paystackMock);

        $response = $this->get('/payment/callback');

        $response->assertRedirect(route('user.order.page'));
        $this->assertAuthenticatedAs($customer);

        $this->assertDatabaseHas('orders', [
            'user_id' => $customer->id,
            'transaction_id' => $reference,
            'amount' => 135.00,
        ]);

        $order = Order::where('transaction_id', $reference)->firstOrFail();
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'qty' => 2,
        ]);

        $pending->refresh();
        $this->assertSame('completed', $pending->status);
        $this->assertSame($order->id, (int) $pending->order_id);

        Mail::assertSent(OrderMail::class, fn (OrderMail $mail) => $mail->hasTo($customer->email));
    }

    public function test_payment_callback_replay_does_not_reauthenticate_guest_or_duplicate_order(): void
    {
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

        $reference = 'REF-REPLAY-' . uniqid();
        Order::create([
            'user_id' => $customer->id,
            'region_id' => $region->id,
            'district_id' => $district->id,
            'city_id' => $city->id,
            'name' => $customer->name,
            'email' => $customer->email,
            'phone' => '0243036092',
            'adress' => 'Room 4',
            'transaction_id' => $reference,
            'currency' => 'GHS',
            'amount' => 100.00,
            'invoice_no' => 'SMART99887766',
            'order_date' => '07 December 2026',
            'order_month' => 'December',
            'order_year' => '2026',
            'status' => 'pending',
        ]);

        $paystackMock = Mockery::mock(Paystack::class);
        $paystackMock->shouldReceive('getPaymentData')
            ->once()
            ->andReturn([
                'status' => true,
                'data' => [
                    'status' => 'success',
                    'reference' => $reference,
                    'amount' => 10000,
                    'currency' => 'GHS',
                ],
            ]);
        $this->app->instance(Paystack::class, $paystackMock);

        $response = $this->get('/payment/callback');

        $response->assertRedirect(route('login'));
        $this->assertGuest();
        $this->assertSame(1, Order::where('transaction_id', $reference)->count());
    }

    public function test_paystack_webhook_fulfills_paid_order_with_valid_signature_and_rejects_invalid(): void
    {
        Mail::fake();
        Notification::fake();

        $secret = 'sk_test_webhook_secret_123';
        config(['paystack.secretKey' => $secret]);

        $customer = User::factory()->create([
            'role' => 'user',
            'status' => 'active',
            'name' => 'Kojo Webhook',
            'email' => 'kojo.webhook@example.com',
        ]);

        $region = DeliveryRegion::create(['region_name' => 'Greater Accra']);
        $district = DeliveryDistrict::create([
            'region_id' => $region->id,
            'district_name' => 'UPSA',
        ]);
        $city = DeliveryCity::create([
            'region_id' => $region->id,
            'district_id' => $district->id,
            'city' => 'Hostel A',
            'residence_type' => 'resident',
        ]);

        $product = Product::create([
            'brand_id' => 1,
            'category_id' => 1,
            'subcategory_id' => 1,
            'product_name' => 'Ideal Milk',
            'product_slug' => 'ideal-milk',
            'product_code' => 'MILK-001',
            'product_qty' => '50',
            'selling_price' => '30.00',
            'short_descp' => 'Evaporated milk',
            'long_descp' => 'Evaporated milk 160g',
            'product_thumbnail' => 'upload/products/thumbnail/milk.jpg',
            'status' => 1,
        ]);

        ProductAttribute::create([
            'product_id' => $product->id,
            'size' => '160g',
            'price' => 30.00,
            'stock' => 50,
            'sku' => 'MILK-001-160',
            'status' => 1,
        ]);

        $reference = 'REF-WEBHOOK-' . uniqid();
        $pending = PendingCheckout::create([
            'reference' => $reference,
            'user_id' => $customer->id,
            'email' => $customer->email,
            'subtotal' => 90.00,
            'delivery_fee' => 15.00,
            'final_amount' => 105.00,
            'amount_pesewas' => 10500,
            'currency' => 'GHS',
            'metadata' => [
                'user_id' => $customer->id,
                'name' => $customer->name,
                'email' => $customer->email,
                'phone' => '0551112233',
                'address' => 'Block C',
                'region_id' => $region->id,
                'district_id' => $district->id,
                'city_id' => $city->id,
                'notes' => null,
            ],
            'cart_items' => [
                [
                    'product_id' => $product->id,
                    'vendor_id' => null,
                    'color' => null,
                    'size' => '160g',
                    'qty' => 3,
                    'price' => 30.00,
                ],
            ],
            'status' => 'pending',
        ]);

        $rawBody = json_encode([
            'event' => 'charge.success',
            'data' => [
                'status' => 'success',
                'reference' => $reference,
                'amount' => 10500,
                'currency' => 'GHS',
                'receipt_number' => 'RCPT-WH-1',
            ],
        ]);

        $invalidResponse = $this->call('POST', '/payment/webhook', [], [], [], [
            'HTTP_X_PAYSTACK_SIGNATURE' => 'invalid-signature',
            'CONTENT_TYPE' => 'application/json',
        ], $rawBody);
        $invalidResponse->assertStatus(401);
        $this->assertDatabaseMissing('orders', ['transaction_id' => $reference]);

        $validSignature = hash_hmac('sha512', $rawBody, $secret);
        $validResponse = $this->call('POST', '/payment/webhook', [], [], [], [
            'HTTP_X_PAYSTACK_SIGNATURE' => $validSignature,
            'CONTENT_TYPE' => 'application/json',
        ], $rawBody);
        $validResponse->assertOk();

        $this->assertDatabaseHas('orders', [
            'user_id' => $customer->id,
            'transaction_id' => $reference,
            'amount' => 105.00,
        ]);

        $pending->refresh();
        $this->assertSame('completed', $pending->status);

        // Duplicate webhook call must remain idempotent.
        $duplicateResponse = $this->call('POST', '/payment/webhook', [], [], [], [
            'HTTP_X_PAYSTACK_SIGNATURE' => $validSignature,
            'CONTENT_TYPE' => 'application/json',
        ], $rawBody);
        $duplicateResponse->assertOk();
        $this->assertSame(1, Order::where('transaction_id', $reference)->count());

        Mail::assertSent(OrderMail::class, 1);
    }
}
