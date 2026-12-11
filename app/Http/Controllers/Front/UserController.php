<?php

namespace App\Http\Controllers\Front;

use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderTestimonial;
use App\Models\Product;
use App\Models\ExpertBooking;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use App\Notifications\OrderReturnRequestNotification;

class UserController extends Controller
{
    public function dashboard(){
        $id = Auth::user()->id;
        $user = User::find($id);

        // Auto-refresh student ID prefix if status changed (STU ↔ ALM)
        $user->refreshStudentId();

        // Get order stats for dashboard
        $totalOrders = Order::where('user_id', $id)->count();
        $pendingOrders = Order::where('user_id', $id)->where('status', 'pending')->count();
        $completedOrders = Order::where('user_id', $id)->whereIn('status', ['delivered', 'deliverd'])->count();

        // Fetch halls, residences and locations if needed for the setup prompt
        $halls = [];
        $residences = [];
        $locations = [];
        if (in_array($user->status_identity, ['student', 'partner']) && empty($user->hall) && empty($user->location) && $user->institution) {
            $district = \App\Models\DeliveryDistrict::where('district_name', $user->institution)->first();
            if ($district) {
                $halls = \App\Models\DeliveryCity::where('district_id', $district->id)->where('residence_type', 'resident')->orderBy('city', 'ASC')->get();
                $residences = \App\Models\DeliveryCity::where('district_id', $district->id)->where('residence_type', 'non-resident')->orderBy('city', 'ASC')->get();
                $locations = \App\Models\DeliveryLocation::where('district_id', $district->id)->orderBy('location_name', 'ASC')->get();
            }
        }

        return view('index', compact('user', 'totalOrders', 'pendingOrders', 'completedOrders', 'halls', 'residences', 'locations'));
    }

    public function setup_residence(Request $request)
    {
        $id = Auth::user()->id;
        $user = User::find($id);

        $val = $request->hall ?: ($request->residence_name ?: $request->location);
        if (empty($val)) {
            $notification = [
                'message' => 'Please select your hall, residence, or location.',
                'alert-type' => 'error'
            ];
            return redirect()->back()->with($notification);
        }

        $user->hall = $val;
        if ($user->resident_type === 'location' || $user->status_identity === 'non-student' || $request->has('location')) {
            $user->location = $val;
        }
        $user->save();

        $notification = [
            'message' => 'Location details saved successfully!',
            'alert-type' => 'success'
        ];

        return redirect()->back()->with($notification);
    }

    public function user_profile_update(Request $request){
        $id = Auth::id();

        $request->validate([
            'username' => ['nullable', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($id)],
            'address' => ['nullable', 'string', 'max:500'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->has('phone') && !empty($request->phone)) {
            $phoneClean = trim($request->phone);
            if (!preg_match('/^[0-9]{10}$/', $phoneClean)) {
                $notification = array(
                    'message' => 'The phone number must be exactly 10 digits (e.g. 0243036092).',
                    'alert-type' => 'error'
                );
                return redirect()->back()->with($notification)->withInput();
            }

            $existingUser = User::where('phone', $phoneClean)->where('id', '!=', $id)->first();
            if ($existingUser) {
                $notification = array(
                    'message' => 'This phone number is already registered by another user.',
                    'alert-type' => 'error'
                );
                return redirect()->back()->with($notification)->withInput();
            }
        }

        $data = User::findOrFail($id);

        $data->username = $request->username;
        $data->name = $request->name;
        $data->email = $request->email;
        $data->phone = $request->phone;
        $data->address = $request->address;

        if ($request->has('institution')) {
            $data->institution = $request->institution;
        }
        if ($request->has('resident_type')) {
            $data->resident_type = $request->resident_type;
        }
        if ($request->has('location') && !empty($request->location)) {
            $data->location = $request->location;
            $data->hall = $request->location;
        } elseif ($request->has('hall') && !empty($request->hall)) {
            $data->hall = $request->hall;
            if ($data->resident_type !== 'location') {
                $data->location = null;
            }
        } elseif ($request->has('residence_name') && !empty($request->residence_name)) {
            $data->hall = $request->residence_name;
            if ($data->resident_type !== 'location') {
                $data->location = null;
            }
        }

        if($request->hasFile('photo')){
            $file = $request->file('photo');
            if (!empty($data->photo)) {
                $oldPath = public_path('front/assets/imgs/users/' . basename($data->photo));
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }
            $filename = Str::uuid() . '.' . $file->extension();
            $file->move(public_path('front/assets/imgs/users'), $filename);
            $data->photo = $filename;
        }

        $data->save();

        $notification = array(
            'message' => 'User Profile Updated Successfully',
            'alert-type' => 'success'
        );

        if ($request->is_modal == 1) {
            session()->flash('welcome_notice', true);
            $notification = array(
                'message' => 'Welcome to your Dashboard!',
                'alert-type' => 'success'
            );
        }

        return redirect()->back()->with($notification);
    }

    public function check_phone_unique(Request $request) {
        $phone = trim($request->phone);
        $id = Auth::check() ? Auth::user()->id : null;
        
        if (!preg_match('/^[0-9]{10}$/', $phone)) {
            return response()->json([
                'valid' => false,
                'unique' => false,
                'message' => 'Phone number must be exactly 10 digits (e.g. 0243036092).'
            ]);
        }

        $exists = User::where('phone', $phone);
        if ($id) {
            $exists->where('id', '!=', $id);
        }
        $exists = $exists->exists();
        return response()->json([
            'valid' => true,
            'unique' => !$exists,
            'message' => $exists ? 'This phone number is already registered by another user.' : ''
        ]);
    }

    public function update_chat_analytics(Request $request) {
        $type = $request->input('type');
        $sessionId = session()->getId();
        
        if ($type === 'started') {
            \Illuminate\Support\Facades\DB::table('chat_visitor_logs')
                ->where('session_id', $sessionId)
                ->orderBy('id', 'desc')
                ->limit(1)
                ->update([
                    'chat_started' => true,
                    'updated_at' => now()
                ]);
        } elseif ($type === 'answered') {
            $visitorIp = $request->input('ip');
            \Illuminate\Support\Facades\DB::table('chat_visitor_logs')
                ->where('chat_started', true)
                ->where('chat_answered', false)
                ->where(function($query) use ($visitorIp) {
                    if ($visitorIp) {
                        $query->where('ip_address', $visitorIp);
                    }
                })
                ->orderBy('id', 'desc')
                ->limit(1)
                ->update([
                    'chat_answered' => true,
                    'updated_at' => now()
                ]);
        }
        
        return response()->json(['success' => true]);
    }

    public function user_logout(Request $request){
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $notification = array(
            'message' => 'Logout successfully',
            'alert-type' => 'success'
        );

        return redirect('/login')->with($notification);
    }

    public function user_password_update(Request $request){
        $request->validate([
            'old_password' => ['required'],
            'new_password' => ['required', 'confirmed', Password::defaults()],
        ]);

        if(!Hash::check($request->old_password, Auth::user()->password)){
            $notification = array(
                'message' => 'Old Password does not match!',
                'alert-type' => 'error'
            );
            return back()->with($notification);
        }

        User::whereId(Auth::id())->update([
            'password' => Hash::make($request->new_password)
        ]);

        $notification = array(
            'message' => 'Password changed successfully',
            'alert-type' => 'success'
        );
        
        return back()->with($notification);
    }

    // Users Dashboard details

    public function user_order_page(){
        $query = Order::where('user_id', Auth::id())->orderBy('id', 'DESC');
        if (Schema::hasTable('order_testimonials')) {
            $query->with('testimonial');
        }
        $orders = $query->get();

        return view('front.user.user_order_page', compact('orders'));
    }

    public function user_bookings(){
        $email = Auth::user()->email;
        $bookings = ExpertBooking::where('user_email', $email)->orderBy('id', 'DESC')->get();

        return view('front.user.expert_bookings', compact('bookings'));
    }

    public function return_order_page(){
        $orders = Order::where('user_id', Auth::id())->where('return_reason', '!=', NULL)->orderBy('id', 'DESC')->get();        
        return view('front.user.return_order_view', compact('orders'));
    }

    public function user_track_order(){
        return view('front.user.user_track_order');
    }

    public function order_tracking(Request $request){
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50'],
        ]);

        $track = Order::where('invoice_no', $validated['code'])
            ->where('user_id', Auth::id())
            ->first();

        if($track) {
           return view('front.user.user_tracking_order', compact('track'));

        } else{

            $notification = array(
            'message' => 'Invoice Code Is Invalid',
            'alert-type' => 'error'
        );

        return redirect()->back()->with($notification); 

        }
    }

    public function user_account(){
        $id = Auth::user()->id;
        $userData = User::find($id);

        $institutions = \App\Models\DeliveryDistrict::where('district_name', '!=', '.select institution')->orderBy('district_name', 'ASC')->get();
        $halls = [];
        $residences = [];
        $locations = [];
        if ($userData->institution) {
            $district = \App\Models\DeliveryDistrict::where('district_name', $userData->institution)->first();
            if ($district) {
                $halls = \App\Models\DeliveryCity::where('district_id', $district->id)->where('residence_type', 'resident')->orderBy('city', 'ASC')->get();
                $residences = \App\Models\DeliveryCity::where('district_id', $district->id)->where('residence_type', 'non-resident')->orderBy('city', 'ASC')->get();
                $locations = \App\Models\DeliveryLocation::where('district_id', $district->id)->orderBy('location_name', 'ASC')->get();
            }
        }

        return view('front.user.account_details', compact('userData', 'institutions', 'halls', 'residences', 'locations'));
    }

    public function user_change_password(){
        return view('front.user.user_change_password' );
    }

    public function user_order_details($order_id){
        $with = ['region', 'district', 'city', 'user'];
        if (Schema::hasTable('order_testimonials')) {
            $with[] = 'testimonial';
        }
        $order = Order::with($with)
            ->where('id', $order_id)
            ->where('user_id', Auth::id())
            ->firstOrFail();
        $orderItem = OrderItem::with('product')->where('order_id', $order->id)->orderBy('id', 'DESC')->get();

        return view('front.user.order_details', compact('order', 'orderItem'));
    }

    public function user_order_invoice($order_id){
        $order = Order::with('region', 'district', 'city', 'user')
            ->where('id', $order_id)
            ->where('user_id', Auth::id())
            ->firstOrFail();
        $orderItem = OrderItem::with('product')->where('order_id', $order->id)->orderBy('id', 'DESC')->get();

        $pdf = Pdf::loadView('front.user.order_invoice', compact('order', 'orderItem'))->setPaper('a4')->setOption([
                'tempDir' => public_path(),
                'chroot' => public_path(),
        ]);
        return $pdf->download('invoice.pdf');
    }

    public function return_order(Request $request, $order_id){
        $validated = $request->validate([
            'return_reason' => ['required', 'string', 'max:1000'],
        ]);

        $order = Order::where('id', $order_id)
            ->where('user_id', Auth::id())
            ->firstOrFail();
        $order->update([
            'return_date' => Carbon::now()->format('d F Y'),
            'return_reason' => $validated['return_reason'],
            'return_order' => 1, 
        ]);

        // Notify admin about the return request
        $admin = User::where('role', 'admin')->first();
        if ($admin) {
            $order->refresh();
            $admin->notify(new OrderReturnRequestNotification($order));
        }

        $notification = array(
            'message' => 'Return Request Sent Successfully',
            'alert-type' => 'success'
        );
        return redirect()->route('user.order.page')->with($notification); 
    }

    public function confirm_order_delivery($order_id){
        $order = Order::where('id', $order_id)
            ->where('user_id', Auth::id())
            ->where('status', 'delivering')
            ->firstOrFail();

        // Decrement product inventory quantities
        $productItems = OrderItem::where('order_id', $order_id)->get();
        foreach($productItems as $item){
            $product = Product::find($item->product_id);
            if ($product) {
                $currentQty = (int) preg_replace('/[^0-9]/', '', (string)$product->product_qty);
                $itemQty = (int) preg_replace('/[^0-9]/', '', (string)$item->qty);
                $newQty = max(0, $currentQty - ($itemQty > 0 ? $itemQty : 1));
                $product->update(['product_qty' => $newQty]);
            }
        }

        // Update order status
        $order->update([
            'status' => 'delivered',
            'delivered_date' => Carbon::now()
        ]);

        // Mark database notifications as read for this order
        $user = Auth::user();
        if ($user) {
            foreach ($user->unreadNotifications as $notification) {
                if (isset($notification->data['order_id']) && $notification->data['order_id'] == $order_id) {
                    $notification->markAsRead();
                }
            }
        }

        $notification = array(
            'message' => 'Delivery Confirmed Successfully! Share a quick review below.',
            'alert-type' => 'success'
        );
        return redirect()->route('user.order.page')
            ->with($notification)
            ->with('prompt_testimonial_order', [
                'order_id' => $order->id,
                'invoice_no' => $order->invoice_no,
            ]);
    }

    public function store_order_testimonial(Request $request, $order_id){
        if (!Schema::hasTable('order_testimonials')) {
            return redirect()->back()->with([
                'message' => 'Reviews are currently unavailable. Please try again shortly.',
                'alert-type' => 'error',
            ]);
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string'],
        ]);

        $order = Order::with(['district', 'city', 'user'])
            ->where('id', $order_id)
            ->where('user_id', Auth::id())
            ->where('status', 'delivered')
            ->firstOrFail();

        if (OrderTestimonial::where('order_id', $order->id)->exists()) {
            return redirect()->back()->with([
                'message' => 'You have already submitted feedback for this order.',
                'alert-type' => 'info',
            ]);
        }

        $user = Auth::user();
        $displayName = OrderTestimonial::formatPublicName($user?->name ?: $order->name);

        $placeName = $order->delivery_place_name;
        if ($placeName === 'N/A') {
            $placeName = $user?->hall ?: ($user?->location ?: '');
        }
        $districtName = $order->district?->district_name ?: ($user?->institution ?: '');
        if ($districtName === '.select institution') {
            $districtName = '';
        }
        $campusParts = array_values(array_unique(array_filter([
            trim((string) $placeName),
            trim((string) $districtName),
        ])));
        $campusLabel = !empty($campusParts) ? implode(' · ', $campusParts) : 'Campus Delivery';

        $testimonial = OrderTestimonial::create([
            'order_id' => $order->id,
            'user_id' => Auth::id(),
            'rating' => (int) $validated['rating'],
            'comment' => trim($validated['comment']),
            'display_name' => $displayName,
            'campus_label' => mb_substr($campusLabel, 0, 180),
            'status' => 'pending',
        ]);

        try {
            $admins = User::where('role', 'admin')->get();
            foreach ($admins as $admin) {
                $admin->notify(new \App\Notifications\AdminNewTestimonialNotification($testimonial, $order->invoice_no));
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Failed to notify admins of new student testimonial', [
                'testimonial_id' => $testimonial->id,
                'error' => $e->getMessage(),
            ]);
        }

        return redirect()->back()->with([
            'message' => 'Thank you for your feedback! Your testimonial has been submitted for approval.',
            'alert-type' => 'success',
        ]);
    }

    public function markNotificationAsRead($id) {
        $notification = Auth::user()->notifications()->where('id', $id)->first();
        if ($notification) {
            $notification->markAsRead();
        }
        return response()->json(['success' => true]);
    }
}
