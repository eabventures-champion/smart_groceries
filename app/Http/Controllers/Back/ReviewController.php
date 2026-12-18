<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use App\Models\OrderTestimonial;
use App\Models\Review;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class ReviewController extends Controller
{
    public function pending_review(){
        $review = Review::where('status', 0)->orderBy('id', 'DESC')->get();
        return view('back.admin.review.pending_review', compact('review'));
    }

    public function review_approve($id){
        Review::where('id', $id)->update(['status' => 1]);

        $notification = array(
            'message' => 'Review Approved Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification); 
    }

    public function publish_review(){
        $review = Review::where('status', 1)->orderBy('id', 'DESC')->get();
        return view('back.admin.review.publish_review', compact('review'));

    }// End Method 


    public function review_delete($id){
        Review::findOrFail($id)->delete();

         $notification = array(
            'message' => 'Review Deleted Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification); 
    }

    public function student_testimonials(Request $request)
    {
        $tableReady = Schema::hasTable('order_testimonials');
        $statusFilter = trim((string) $request->query('status', 'all'));
        $testimonials = collect();
        $counts = [
            'all' => 0,
            'pending' => 0,
            'approved' => 0,
            'rejected' => 0,
        ];

        if ($tableReady) {
            $counts = [
                'all' => OrderTestimonial::count(),
                'pending' => OrderTestimonial::where('status', 'pending')->count(),
                'approved' => OrderTestimonial::where('status', 'approved')->count(),
                'rejected' => OrderTestimonial::where('status', 'rejected')->count(),
            ];

            $query = OrderTestimonial::with([
                'user:id,name,email',
                'order:id,invoice_no,amount,delivered_date',
            ])->orderByDesc('id');

            if (in_array($statusFilter, ['pending', 'approved', 'rejected'], true)) {
                $query->where('status', $statusFilter);
            }

            $testimonials = $query->paginate(20)->withQueryString();
        }

        $showSummaryPill = SiteSetting::showTestimonialSummaryPill();
        $summaryPillReady = Schema::hasTable('site_settings') && Schema::hasColumn('site_settings', 'show_testimonial_summary_pill');

        return view('back.admin.review.student_testimonials', compact('testimonials', 'counts', 'statusFilter', 'tableReady', 'showSummaryPill', 'summaryPillReady'));
    }

    public function toggle_testimonial_summary_pill(Request $request)
    {
        if (!Schema::hasTable('site_settings') || !Schema::hasColumn('site_settings', 'show_testimonial_summary_pill')) {
            return redirect()->back()->with([
                'message' => 'Database column missing. Please run php artisan migrate first.',
                'alert-type' => 'error',
            ]);
        }

        $action = $request->input('action');
        $show = $action === 'show'
            ? true
            : ($action === 'hide' ? false : !SiteSetting::showTestimonialSummaryPill());

        $setting = SiteSetting::firstOrNew(['id' => 1]);
        $setting->show_testimonial_summary_pill = $show;
        $setting->save();

        Cache::forget('site_setting_1');
        Cache::forget('home_student_testimonials');

        return redirect()->back()->with([
            'message' => $show
                ? 'Homepage rating & verified deliveries badge is now visible.'
                : 'Homepage rating & verified deliveries badge is now hidden.',
            'alert-type' => $show ? 'success' : 'info',
        ]);
    }

    public function approve_testimonial($id)
    {
        $testimonial = OrderTestimonial::findOrFail($id);
        $testimonial->update([
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => Auth::id(),
        ]);

        $this->markTestimonialNotificationsRead($testimonial->id);

        return redirect()->back()->with([
            'message' => 'Student testimonial approved and published to homepage.',
            'alert-type' => 'success',
        ]);
    }

    public function reject_testimonial($id)
    {
        $testimonial = OrderTestimonial::findOrFail($id);
        $testimonial->update([
            'status' => 'rejected',
            'approved_at' => null,
            'approved_by' => Auth::id(),
        ]);

        $this->markTestimonialNotificationsRead($testimonial->id);

        return redirect()->back()->with([
            'message' => 'Student testimonial unpublished / rejected.',
            'alert-type' => 'warning',
        ]);
    }

    public function delete_testimonial($id)
    {
        $testimonial = OrderTestimonial::findOrFail($id);
        $testimonialId = (int) $testimonial->id;
        $testimonial->delete();

        $this->markTestimonialNotificationsRead($testimonialId);

        return redirect()->back()->with([
            'message' => 'Student testimonial deleted.',
            'alert-type' => 'success',
        ]);
    }

    /**
     * Mark unread admin navbar bell notifications for this testimonial as read.
     */
    private function markTestimonialNotificationsRead(int $testimonialId): void
    {
        $user = Auth::user();
        if (!$user) {
            return;
        }

        foreach ($user->unreadNotifications as $notification) {
            if (
                isset($notification->data['testimonial_id'])
                && (int) $notification->data['testimonial_id'] === $testimonialId
            ) {
                $notification->markAsRead();
            }
        }
    }
}
