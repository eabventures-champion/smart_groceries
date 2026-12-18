<?php

namespace Tests\Feature;

use App\Models\DeliveryCity;
use App\Models\DeliveryDistrict;
use App\Models\DeliveryRegion;
use App\Models\Order;
use App\Models\OrderTestimonial;
use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class StudentTestimonialsTest extends TestCase
{
    use RefreshDatabase;

    public function createApplication()
    {
        $app = require __DIR__.'/../../bootstrap/app.php';
        $app->make(Kernel::class)->bootstrap();
        return $app;
    }

    private function createOrderForStudent(User $student, string $status = 'delivering', string $invoice = 'SMART88001122'): Order
    {
        $region = DeliveryRegion::firstOrCreate(['region_name' => 'Greater Accra']);
        $district = DeliveryDistrict::firstOrCreate([
            'region_id' => $region->id,
            'district_name' => 'University of Ghana',
        ]);
        $city = DeliveryCity::firstOrCreate([
            'region_id' => $region->id,
            'district_id' => $district->id,
            'city' => 'Commonwealth Hall',
            'residence_type' => 'resident',
        ]);

        return Order::create([
            'user_id' => $student->id,
            'region_id' => $region->id,
            'district_id' => $district->id,
            'city_id' => $city->id,
            'name' => $student->name,
            'email' => $student->email,
            'phone' => '0597038753',
            'adress' => 'Commonwealth Hall',
            'currency' => 'GHS',
            'amount' => 120.00,
            'invoice_no' => $invoice,
            'order_date' => '11 December 2026',
            'order_month' => 'December',
            'order_year' => '2026',
            'status' => $status,
            'delivered_date' => $status === 'delivered' ? now() : null,
        ]);
    }

    public function test_confirming_delivery_flashes_testimonial_prompt_and_submission_creates_pending_testimonial(): void
    {
        $student = User::factory()->create([
            'name' => 'Kwame Mensah',
            'email' => 'kwame@student.edu.gh',
            'role' => 'user',
            'status' => 'active',
        ]);

        $otherStudent = User::factory()->create([
            'name' => 'Ama Boateng',
            'email' => 'ama@student.edu.gh',
            'role' => 'user',
            'status' => 'active',
        ]);

        $order = $this->createOrderForStudent($student, 'delivering', 'SMART55110011');
        $pendingOrder = $this->createOrderForStudent($student, 'pending', 'SMART55110099');
        $otherOrder = $this->createOrderForStudent($otherStudent, 'delivered', 'SMART55110077');

        // Confirming delivery marks order delivered and flashes prompt_testimonial_order
        $confirmRes = $this->actingAs($student)->post(route('user.confirm.delivery', $order->id));
        $confirmRes->assertRedirect(route('user.order.page'));
        $confirmRes->assertSessionHas('prompt_testimonial_order', [
            'order_id' => $order->id,
            'invoice_no' => 'SMART55110011',
        ]);
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'delivered',
        ]);

        // Unreviewed delivered order shows Leave a Review & Not Reviewed indicator on My Orders & Order Details
        $ordersPageBefore = $this->actingAs($student)->get(route('user.order.page'));
        $ordersPageBefore->assertOk();
        $ordersPageBefore->assertSee('Leave a Review');
        $ordersPageBefore->assertSee('Not Reviewed');
        $ordersPageBefore->assertSee('Rate Your Delivered Order');

        $detailsBefore = $this->actingAs($student)->get(url('user/order_details/' . $order->id));
        $detailsBefore->assertOk();
        $detailsBefore->assertSee('Share Your Delivery Experience');
        $detailsBefore->assertSee('Not Reviewed');

        // Non-delivered order and another student's order cannot be reviewed
        $this->actingAs($student)
            ->post(route('user.order.testimonial.store', $pendingOrder->id), [
                'rating' => 5,
                'comment' => 'Great delivery experience on campus!',
            ])
            ->assertNotFound();

        $this->actingAs($student)
            ->post(route('user.order.testimonial.store', $otherOrder->id), [
                'rating' => 5,
                'comment' => 'Trying to review another student order.',
            ])
            ->assertNotFound();

        // Student submits feedback for delivered order
        $submitRes = $this->actingAs($student)->post(route('user.order.testimonial.store', $order->id), [
            'rating' => 5,
            'comment' => 'Super fast delivery straight to Commonwealth Hall gate!',
        ]);
        $submitRes->assertRedirect();

        $this->assertDatabaseHas('order_testimonials', [
            'order_id' => $order->id,
            'user_id' => $student->id,
            'rating' => 5,
            'display_name' => 'Kwame M.',
            'campus_label' => 'Commonwealth Hall · University of Ghana',
            'status' => 'pending',
        ]);

        // Duplicate submission for the same order is ignored
        $dupRes = $this->actingAs($student)->post(route('user.order.testimonial.store', $order->id), [
            'rating' => 4,
            'comment' => 'Trying to submit a duplicate testimonial for same order.',
        ]);
        $dupRes->assertRedirect();
        $this->assertSame(1, OrderTestimonial::where('order_id', $order->id)->count());

        // Reviewed delivered order shows Reviewed badge on My Orders & Order Details
        $ordersPageAfter = $this->actingAs($student)->get(route('user.order.page'));
        $ordersPageAfter->assertOk();
        $ordersPageAfter->assertSee('Reviewed 5/5');
        $ordersPageAfter->assertDontSee('Not Reviewed');

        $detailsAfter = $this->actingAs($student)->get(url('user/order_details/' . $order->id));
        $detailsAfter->assertOk();
        $detailsAfter->assertSee('Your Delivery Review');
        $detailsAfter->assertSee('Pending Approval');
        $detailsAfter->assertSee('Reviewed 5/5');
    }

    public function test_only_admin_approved_testimonials_appear_on_homepage(): void
    {
        Cache::flush();

        $admin = User::factory()->create([
            'name' => 'Review Admin',
            'email' => 'review-admin@smartgroceries.org',
            'role' => 'admin',
            'status' => 'active',
        ]);

        $student = User::factory()->create([
            'name' => 'Abena Owusu',
            'email' => 'abena@student.edu.gh',
            'role' => 'user',
            'status' => 'active',
        ]);

        $order = $this->createOrderForStudent($student, 'delivered', 'SMART66002211');
        $testimonial = OrderTestimonial::create([
            'order_id' => $order->id,
            'user_id' => $student->id,
            'rating' => 5,
            'comment' => 'Everything arrived fresh and neatly packed right on schedule.',
            'display_name' => 'Abena O.',
            'campus_label' => 'Commonwealth Hall · University of Ghana',
            'status' => 'pending',
        ]);

        // Pending testimonial must NOT show on homepage
        $homeBefore = $this->get('/');
        $homeBefore->assertOk();
        $homeBefore->assertDontSee('Everything arrived fresh and neatly packed right on schedule.');

        // Admin approves testimonial
        $approveRes = $this->actingAs($admin)
            ->withSession(['admin_2fa_verified' => true])
            ->post(route('admin.testimonials.approve', $testimonial->id));
        $approveRes->assertRedirect();

        $this->assertDatabaseHas('order_testimonials', [
            'id' => $testimonial->id,
            'status' => 'approved',
            'approved_by' => $admin->id,
        ]);

        // Approved testimonial now appears on homepage
        $homeAfter = $this->get('/');
        $homeAfter->assertOk();
        $homeAfter->assertSee('Loved by Students Across Campus');
        $homeAfter->assertSee('Everything arrived fresh and neatly packed right on schedule.');
        $homeAfter->assertSee('Abena O.');
    }

    public function test_student_feedback_notifies_admin_bell_and_approval_marks_it_read(): void
    {
        $admin = User::factory()->create([
            'name' => 'Navbar Admin',
            'email' => 'navbar-admin@smartgroceries.org',
            'role' => 'admin',
            'status' => 'active',
        ]);

        $student = User::factory()->create([
            'name' => 'Kofi Asante',
            'email' => 'kofi@student.edu.gh',
            'role' => 'user',
            'status' => 'active',
        ]);

        $order = $this->createOrderForStudent($student, 'delivered', 'SMART77009911');

        $this->actingAs($student)
            ->post(route('user.order.testimonial.store', $order->id), [
                'rating' => 5,
                'comment' => 'Delivered right on time and every item was fresh.',
            ])
            ->assertRedirect();

        $testimonial = OrderTestimonial::where('order_id', $order->id)->firstOrFail();

        $unread = $admin->fresh()->unreadNotifications;
        $this->assertCount(1, $unread);
        $notif = $unread->first();
        $this->assertSame($testimonial->id, (int) ($notif->data['testimonial_id'] ?? 0));
        $this->assertSame(5, (int) ($notif->data['rating'] ?? 0));
        $this->assertSame('SMART77009911', $notif->data['invoice_no'] ?? null);
        $this->assertStringContainsString('Kofi A.', $notif->data['message'] ?? '');

        $adminPage = $this->actingAs($admin)
            ->withSession(['admin_2fa_verified' => true])
            ->get(route('admin.testimonials.index'));
        $adminPage->assertOk();
        $adminPage->assertSee('New Student Feedback');
        $adminPage->assertSee('Order #SMART77009911');
        $adminPage->assertSee(route('admin.testimonials.index', ['status' => 'pending']), false);

        $this->actingAs($admin)
            ->withSession(['admin_2fa_verified' => true])
            ->post(route('admin.testimonials.approve', $testimonial->id))
            ->assertRedirect();

        $this->assertCount(0, $admin->fresh()->unreadNotifications);

        // Short comments (no minimum character restriction) are accepted
        $shortOrder = $this->createOrderForStudent($student, 'delivered', 'SMART77009912');
        $this->actingAs($student)
            ->post(route('user.order.testimonial.store', $shortOrder->id), [
                'rating' => 5,
                'comment' => 'Thank',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('order_testimonials', [
            'order_id' => $shortOrder->id,
            'comment' => 'Thank',
        ]);
    }

    public function test_admin_can_hide_and_show_testimonial_summary_pill_from_dashboard(): void
    {
        Cache::flush();

        $admin = User::factory()->create([
            'name' => 'Testimonials Admin',
            'email' => 'testimonials-admin@smartgroceries.org',
            'role' => 'admin',
            'status' => 'active',
        ]);

        $student = User::factory()->create([
            'name' => 'Ofori Evans',
            'email' => 'ofori@student.edu.gh',
            'role' => 'user',
            'status' => 'active',
        ]);

        $order = $this->createOrderForStudent($student, 'delivered', 'SMART99001122');
        OrderTestimonial::create([
            'order_id' => $order->id,
            'user_id' => $student->id,
            'rating' => 5,
            'comment' => 'The items were fresh and delivered on time',
            'display_name' => 'Ofori E.',
            'campus_label' => 'Bani Hostel · University of Ghana',
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => $admin->id,
        ]);

        // Visible by default
        $homeDefault = $this->get('/');
        $homeDefault->assertOk();
        $homeDefault->assertSee('<div class="sg-st-summary-pill">', false);
        $homeDefault->assertSee('5.0 / 5');

        $adminPage = $this->actingAs($admin)
            ->withSession(['admin_2fa_verified' => true])
            ->get(route('admin.testimonials.index'));
        $adminPage->assertOk();
        $adminPage->assertSee('Hide Badge on Homepage');

        // Non-admin cannot toggle
        $this->actingAs($student)
            ->post(route('admin.testimonials.toggle_summary_pill'), ['action' => 'hide'])
            ->assertRedirect('dashboard');

        // Admin hides the badge
        $hideRes = $this->actingAs($admin)
            ->withSession(['admin_2fa_verified' => true])
            ->from(route('admin.testimonials.index'))
            ->post(route('admin.testimonials.toggle_summary_pill'), ['action' => 'hide']);
        $hideRes->assertRedirect(route('admin.testimonials.index'));

        $this->assertDatabaseHas('site_settings', [
            'id' => 1,
            'show_testimonial_summary_pill' => 0,
        ]);

        $homeHidden = $this->get('/');
        $homeHidden->assertOk();
        $homeHidden->assertSee('Loved by Students Across Campus');
        $homeHidden->assertSee('The items were fresh and delivered on time');
        $homeHidden->assertDontSee('<div class="sg-st-summary-pill">', false);
        $homeHidden->assertDontSee('5.0 / 5');

        $adminHiddenPage = $this->actingAs($admin)
            ->withSession(['admin_2fa_verified' => true])
            ->get(route('admin.testimonials.index'));
        $adminHiddenPage->assertOk();
        $adminHiddenPage->assertSee('Show Badge on Homepage');

        // Admin shows the badge again
        $showRes = $this->actingAs($admin)
            ->withSession(['admin_2fa_verified' => true])
            ->from(route('admin.testimonials.index'))
            ->post(route('admin.testimonials.toggle_summary_pill'), ['action' => 'show']);
        $showRes->assertRedirect(route('admin.testimonials.index'));

        $this->assertDatabaseHas('site_settings', [
            'id' => 1,
            'show_testimonial_summary_pill' => 1,
        ]);

        $homeShown = $this->get('/');
        $homeShown->assertOk();
        $homeShown->assertSee('<div class="sg-st-summary-pill">', false);
        $homeShown->assertSee('5.0 / 5');
    }
}
