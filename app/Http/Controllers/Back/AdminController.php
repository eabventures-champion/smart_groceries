<?php

namespace App\Http\Controllers\Back;

use App\Models\DeliveryLocation;
use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class AdminController extends Controller
{
    public function dashboard(){
        return view('back.admin.index');
    }

    public function login(){
        return view('back.admin.login');
    }

    public function mark_as_read(Request $request, $notificationId){

        $user = Auth::user();
        $notification = $user->notifications()->where('id', $notificationId)->first();

        if ($notification) {
            $notification->markAsRead();
        }
        return response()->json(['count' => $user->unreadNotifications()->count()]);
    }

    public function mark_all_as_read(Request $request){

        $user = Auth::user();
        $notification = $user->unreadNotifications->markAsRead();;

        if ($notification) {
            $notification->markAsRead();
        }
        return response()->json(['count' => $user->unreadNotifications()->count()]);
    }

    public function delete_all_notifications(){
        $user = Auth::user();
        $user->notifications()->delete();

        $notification = array(
            'message' => 'All notifications cleared successfully',
            'alert-type' => 'success'
        );
        return back()->with($notification);
    }

    public function logout(Request $request){
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }

    public function admin_profile(){
        $id = Auth::user()->id;
        $profile = User::find($id);

        return view('back.admin.profile', compact('profile'));
    }

    public function admin_profile_update(Request $request){
        $id = Auth::id();
        $data = User::findOrFail($id);

        $request->validate([
            'username' => ['nullable', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($id)],
            'address' => ['nullable', 'string', 'max:500'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $data->username = $request->username;
        $data->name = $request->name;
        $data->email = $request->email;
        if ($request->has('phone') && !empty($request->phone)) {
            $phoneClean = trim($request->phone);
            if (!preg_match('/^[0-9]{10}$/', $phoneClean)) {
                $notification = array(
                    'message' => 'The phone number must be exactly 10 digits (e.g. 0243036092).',
                    'alert-type' => 'error'
                );
                return redirect()->back()->with($notification)->withInput();
            }
            $data->phone = $phoneClean;
        } else {
            $data->phone = $request->phone;
        }
        $data->address = $request->address;

        if($request->hasFile('photo')){
            $file = $request->file('photo');
            if (!empty($data->photo)) {
                $oldPath = public_path('back/assets/images/admin/' . basename($data->photo));
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }
            $filename = Str::uuid() . '.' . $file->extension();
            $file->move(public_path('back/assets/images/admin'), $filename);
            $data->photo = $filename;
        }

        $data->save();

        $notification = array(
            'message' => 'Admin Profile Updated Successfully',
            'alert-type' => 'success'
        );
        return redirect()->back()->with($notification);
    }

    public function admin_change_password(){
        $id = Auth::user()->id;
        $profile = User::find($id);

        return view('back.admin.change_password', compact('profile'));
    }

    public function admin_update_password(Request $request){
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

    

    public function all_admin(){
        $alladminuser = User::whereIn('role', ['admin', 'expert'])->latest()->get();
        return view('back.admin.admin.all_admin', compact('alladminuser'));
    }

    public function add_admin(){
        $roles = Role::all();
        return view('back.admin.admin.add_admin', compact('roles'));
    }

    public function admin_user_store(Request $request){
        $user = new User;
        $user->username = $request->username;
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->password = Hash::make($request->password);
        if ($request->roles === 'expert') {
            $user->role = 'expert';
        } else {
            $user->role = 'admin';
        }
        $user->status = 'active';
        $user->save();

        if ($request->roles) {
            $user->assignRole($request->roles);
        }

         $notification = array(
            'message' => 'New Admin User Inserted Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('all.admin')->with($notification);
    }

    public function edit_admin_role($id){

        $user = User::findOrFail($id);
        $roles = Role::all();
        return view('back.admin.admin.edit_admin', compact('user', 'roles'));
    }


    public function admin_user_update(Request $request, $id){
        $user = User::findOrFail($id);
        $user->username = $request->username;
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address; 
        if ($request->roles === 'expert') {
            $user->role = 'expert';
        } else {
            $user->role = 'admin';
        }
        $user->status = 'active';
        $user->save();

        $user->roles()->detach();
        if ($request->roles) {
            $user->assignRole($request->roles);
        }

         $notification = array(
            'message' => 'New Admin User Updated Successfully',
            'alert-type' => 'success'
        );
        return redirect()->route('all.admin')->with($notification);

    }

    public function delete_admin_role($id){

        $user = User::findOrFail($id);
        if (!is_null($user)) {
            $user->delete();
        }

         $notification = array(
            'message' => 'Admin User Deleted Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);

    }

    public function getYearSalesRecords(Request $request, $year)
    {
        $months = [
            'January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'
        ];
        $currentYear = date('Y');
        $currentMonth = date('F');

        $orders = Order::where('order_year', $year)->orderBy('id', 'desc')->get();
        $totalSales = (float) $orders->sum('amount');
        $totalOrders = $orders->count();

        $monthlyData = [];
        foreach ($months as $m) {
            $mOrders = $orders->where('order_month', $m);
            $mSales = (float) $mOrders->sum('amount');
            $mCount = $mOrders->count();

            $orderRecords = [];
            foreach ($mOrders as $order) {
                $orderRecords[] = [
                    'id' => $order->id,
                    'invoice_no' => $order->invoice_no,
                    'order_date' => $order->order_date,
                    'customer_name' => $order->name ?? 'N/A',
                    'customer_phone' => $order->phone ?? 'N/A',
                    'amount' => number_format((float)$order->amount, 2),
                    'amount_raw' => (float)$order->amount,
                    'status' => $order->status,
                    'details_url' => route('admin.order.details', $order->id),
                    'invoice_url' => route('admin.invoice.download', $order->id),
                ];
            }

            $monthlyData[] = [
                'month' => $m,
                'short_month' => substr($m, 0, 3),
                'sales' => number_format($mSales, 2),
                'sales_raw' => $mSales,
                'orders_count' => $mCount,
                'is_current_month' => ($year == $currentYear && $m == $currentMonth),
                'orders' => $orderRecords,
                'report_url' => route('search-by-month', ['month' => $m, 'year_name' => $year]),
            ];
        }

        return response()->json([
            'status' => 'success',
            'year' => (string)$year,
            'is_current_year' => ($year == $currentYear),
            'total_sales' => number_format($totalSales, 2),
            'total_sales_raw' => $totalSales,
            'total_orders' => $totalOrders,
            'months' => $monthlyData,
            'full_report_url' => route('search-by-year', ['year' => $year]),
        ]);
    }

    public function getDeliveredOrdersSummary(Request $request)
    {
        $orders = Order::whereIn('status', ['delivered', 'deliverd'])
            ->with([
                'user:id,name,email,phone,status_identity,institution,hall,location',
                'region:id,region_name',
                'district:id,district_name',
                'city:id,city',
                'orderItems.product:id,product_name,product_thumbnail',
            ])
            ->orderByDesc('id')
            ->get();

        $nonStudentCityIds = $orders
            ->filter(fn (Order $order) => $order->user && $order->user->status_identity === 'non-student' && !empty($order->city_id))
            ->pluck('city_id')
            ->unique()
            ->values();

        $deliveryLocations = $nonStudentCityIds->isNotEmpty()
            ? DeliveryLocation::whereIn('id', $nonStudentCityIds)->pluck('location_name', 'id')
            : collect();

        $parseTimestamp = static function ($value): ?Carbon {
            if ($value === null) {
                return null;
            }
            $raw = trim((string) $value);
            if ($raw === '') {
                return null;
            }
            try {
                return Carbon::parse($raw);
            } catch (\Throwable $e) {
                return null;
            }
        };

        $totalRevenue = 0.0;
        $totalItemsQty = 0;

        $formattedOrders = $orders->map(function (Order $order) use ($deliveryLocations, $parseTimestamp, &$totalRevenue, &$totalItemsQty) {
            $totalRevenue += (float) $order->amount;

            $orderedCarbon = $order->created_at
                ? Carbon::parse($order->created_at)
                : $parseTimestamp($order->order_date);

            $deliveredCarbon = $parseTimestamp($order->delivered_date);
            $deliveredTimeSource = 'recorded';
            if (!$deliveredCarbon && $order->updated_at) {
                $deliveredCarbon = Carbon::parse($order->updated_at);
                $deliveredTimeSource = 'fallback';
            }

            $shippedCarbon = $parseTimestamp($order->shipped_date);

            $duration = null;
            if ($orderedCarbon && $deliveredCarbon && $deliveredCarbon->greaterThanOrEqualTo($orderedCarbon)) {
                $duration = $orderedCarbon->diffForHumans($deliveredCarbon, [
                    'parts' => 2,
                    'short' => true,
                    'syntax' => CarbonInterface::DIFF_ABSOLUTE,
                ]);
            }

            $isNonStudent = $order->user && $order->user->status_identity === 'non-student';
            $placeType = $isNonStudent ? 'Location' : 'Hall';
            if ($isNonStudent) {
                $placeName = ($order->city_id && isset($deliveryLocations[$order->city_id]))
                    ? $deliveryLocations[$order->city_id]
                    : ($order->user?->location ?: ($order->user?->hall ?: 'N/A'));
            } else {
                $placeName = $order->city?->city
                    ?: ($order->user?->hall ?: ($order->user?->location ?: 'N/A'));
            }

            $items = $order->orderItems->map(function ($item) use (&$totalItemsQty) {
                $qty = (int) $item->qty;
                $unitPrice = (float) $item->price;
                $totalItemsQty += $qty;

                $thumbnail = $item->product?->product_thumbnail;
                $thumbnailUrl = $thumbnail ? asset($thumbnail) : null;

                return [
                    'product_name' => $item->product?->product_name ?: ('Product #' . $item->product_id),
                    'thumbnail_url' => $thumbnailUrl,
                    'qty' => $qty,
                    'size' => $item->size ?: null,
                    'color' => $item->color ?: null,
                    'unit_price' => number_format($unitPrice, 2),
                    'line_total' => number_format($unitPrice * $qty, 2),
                ];
            })->values();

            $customerName = $order->name ?: ($order->user?->name ?: 'N/A');
            $customerEmail = $order->email ?: ($order->user?->email ?: 'N/A');
            $customerPhone = $order->phone ?: ($order->user?->phone ?: 'N/A');

            return [
                'id' => $order->id,
                'invoice_no' => $order->invoice_no,
                'customer_name' => $customerName,
                'customer_email' => $customerEmail,
                'customer_phone' => $customerPhone,
                'account_type' => $order->user?->status_identity ? ucfirst((string) $order->user->status_identity) : 'Customer',
                'profile_url' => $order->user ? route('admin.client.detail', $order->user->id) : null,
                'region_name' => $order->region?->region_name,
                'institution' => $order->district?->district_name ?: ($order->user?->institution ?: 'Direct / Other'),
                'delivery_place_type' => $placeType,
                'delivery_place_name' => $placeName,
                'address' => $order->adress ?: null,
                'notes' => $order->notes ?: null,
                'payment_method' => $order->payment_method ?: ($order->payment_type ?: 'N/A'),
                'amount' => number_format((float) $order->amount, 2),
                'items_count' => $items->sum('qty'),
                'items' => $items,
                'ordered_at' => $orderedCarbon ? $orderedCarbon->format('M d, Y · h:i A') : ($order->order_date ?: 'N/A'),
                'ordered_relative' => $orderedCarbon ? $orderedCarbon->diffForHumans() : null,
                'shipped_at' => $shippedCarbon ? $shippedCarbon->format('M d, Y · h:i A') : null,
                'delivered_at' => $deliveredCarbon ? $deliveredCarbon->format('M d, Y · h:i A') : 'N/A',
                'delivered_relative' => $deliveredCarbon ? $deliveredCarbon->diffForHumans() : null,
                'delivered_time_source' => $deliveredCarbon ? $deliveredTimeSource : null,
                'duration' => $duration,
                'details_url' => route('admin.order.details', $order->id),
                'invoice_url' => route('admin.invoice.download', $order->id),
            ];
        })->values();

        return response()->json([
            'status' => 'success',
            'summary' => [
                'total_delivered' => $orders->count(),
                'total_revenue' => number_format($totalRevenue, 2),
                'total_items_delivered' => $totalItemsQty,
            ],
            'all_delivered_url' => route('admin.delivered.order'),
            'orders' => $formattedOrders,
        ]);
    }
}
