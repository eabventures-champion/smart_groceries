<?php

namespace App\Http\Controllers\Back;

use App\Mail\AdminBulkClientMail;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ActiveUserController extends Controller
{
    public function all_user(){
        $users = User::where(['role' => 'user', 'status' => 'active'])->latest()->get();
        return view('back.admin.user.user_all_data', compact('users'));

    } // End Mehtod 

    public function restricted_users(){
        $users = User::where('role', 'user')
            ->whereIn('status', ['suspended', 'disabled'])
            ->latest()
            ->get();
        return view('back.admin.user.user_restricted_data', compact('users'));

    } // End Method

    public function client_detail($id){
        $user = User::findOrFail($id);
        
        // Auto-refresh student ID prefix if status changed (STU ↔ ALM)
        $user->refreshStudentId();

        // Get order stats for dashboard
        $totalOrders = \App\Models\Order::where('user_id', $id)->count();
        $pendingOrders = \App\Models\Order::where('user_id', $id)->where('status', 'pending')->count();
        $completedOrders = \App\Models\Order::where('user_id', $id)->whereIn('status', ['delivered', 'deliverd'])->count();

        // Dynamically calculate and save recognition tier based on actual spent amount on all orders
        $totalSpent = (float)\App\Models\Order::where('user_id', $id)->sum('amount');
        
        if (\Illuminate\Support\Facades\Schema::hasTable('recognition_tiers')) {
            $tiers = \App\Models\RecognitionTier::orderBy('min_spent', 'desc')->get();
        } else {
            $tiers = collect([
                (object)['name' => 'VIP Platinum', 'min_spent' => 500.00, 'discount_percent' => 20.00, 'badge_style' => 'warning'],
                (object)['name' => 'Gold Tier', 'min_spent' => 300.00, 'discount_percent' => 10.00, 'badge_style' => 'secondary'],
                (object)['name' => 'Silver Tier', 'min_spent' => 100.00, 'discount_percent' => 5.00, 'badge_style' => 'light'],
            ]);
        }

        $new_tier = 'Regular Customer';
        foreach ($tiers as $t) {
            if ($totalSpent >= (float)$t->min_spent) {
                $new_tier = $t->name;
                break;
            }
        }

        if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'recognition_tier')) {
            if ($user->recognition_tier !== $new_tier) {
                $user->recognition_tier = $new_tier;
                $user->save();
            }
        }

        $orders = \App\Models\Order::with('orderItems.product')
            ->where('user_id', $id)
            ->orderBy('id', 'desc')
            ->get();

        $sentBulkQuotations = collect();
        if (\Illuminate\Support\Facades\Schema::hasTable('bulk_sent_quotations')) {
            $userEmail = strtolower(trim((string) $user->email));
            $sentBulkQuotations = \App\Models\BulkSentQuotation::with(['bulkRequest', 'sentByAdmin'])
                ->where(function ($q) use ($id, $userEmail) {
                    $q->where('user_id', $id);
                    if ($userEmail !== '') {
                        $q->orWhereRaw('LOWER(customer_email) = ?', [$userEmail]);
                    }
                })
                ->orderByDesc('sent_at')
                ->orderByDesc('id')
                ->get();
        }

        return view('back.admin.user.user_detail', compact('user', 'totalOrders', 'pendingOrders', 'completedOrders', 'orders', 'sentBulkQuotations'));
    } // End Method

    public function all_affiliates(){
        $affiliates = User::where('role', 'user')
            ->where('status', 'active')
            ->whereNotNull('referral_code')
            ->orderBy('id', 'desc')
            ->get();
        return view('back.admin.user.affiliate_all_data', compact('affiliates'));
    }

    private function hasProtectedAffiliateHistory(int $userId): bool
    {
        return \App\Models\Order::where('user_id', $userId)->exists()
            || \App\Models\AffiliatePayout::where('user_id', $userId)->exists();
    }

    private function purgeAffiliateUsers(array $userIds): int
    {
        if (empty($userIds)) {
            return 0;
        }

        return DB::transaction(function () use ($userIds) {
            if (Schema::hasTable('wishlists')) {
                DB::table('wishlists')->whereIn('user_id', $userIds)->delete();
            }

            if (Schema::hasTable('personal_access_tokens')) {
                DB::table('personal_access_tokens')
                    ->where('tokenable_type', User::class)
                    ->whereIn('tokenable_id', $userIds)
                    ->delete();
            }

            return User::where('role', 'user')
                ->whereIn('id', $userIds)
                ->delete();
        });
    }

    public function delete_affiliate($id)
    {
        $user = User::findOrFail($id);

        if ($user->role !== 'user' || $user->id === Auth::id()) {
            abort(403, 'Cannot delete this account.');
        }

        if ($this->hasProtectedAffiliateHistory($user->id)) {
            return redirect()->back()->with([
                'message' => "Cannot delete {$user->name} because they have existing orders or payout records. Suspend or disable the account instead.",
                'alert-type' => 'warning',
            ]);
        }

        $deletedEmail = $user->email;
        $deletedId = $user->id;

        $this->purgeAffiliateUsers([$deletedId]);

        Log::info('Admin deleted affiliate user', [
            'admin_id' => Auth::id(),
            'deleted_user_id' => $deletedId,
            'deleted_email' => $deletedEmail,
        ]);

        return redirect()->back()->with([
            'message' => 'Affiliate account deleted successfully.',
            'alert-type' => 'success',
        ]);
    }

    public function bulk_delete_affiliates(Request $request)
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
        ]);

        $ids = array_values(array_unique(array_filter(
            array_map('intval', $validated['ids']),
            fn (int $id) => $id > 0 && $id !== (int) Auth::id()
        )));

        if (empty($ids)) {
            return redirect()->back()->with([
                'message' => 'No eligible affiliate accounts were found to delete.',
                'alert-type' => 'warning',
            ]);
        }

        $users = User::where('role', 'user')
            ->whereIn('id', $ids)
            ->get(['id', 'name', 'email']);

        if ($users->isEmpty()) {
            return redirect()->back()->with([
                'message' => 'No eligible affiliate accounts were found to delete.',
                'alert-type' => 'warning',
            ]);
        }

        $deletableIds = [];
        $skippedCount = 0;

        foreach ($users as $user) {
            if ($this->hasProtectedAffiliateHistory($user->id)) {
                $skippedCount++;
                continue;
            }
            $deletableIds[] = $user->id;
        }

        if (empty($deletableIds)) {
            return redirect()->back()->with([
                'message' => 'Selected account(s) have existing orders or payout records and cannot be deleted. Suspend or disable them instead.',
                'alert-type' => 'error',
            ]);
        }

        $deletedCount = $this->purgeAffiliateUsers($deletableIds);

        Log::info('Admin bulk deleted affiliate users', [
            'admin_id' => Auth::id(),
            'deleted_count' => $deletedCount,
            'deleted_ids' => $deletableIds,
            'skipped_count' => $skippedCount,
        ]);

        if ($skippedCount > 0) {
            return redirect()->back()->with([
                'message' => "Deleted {$deletedCount} affiliate account(s). Skipped {$skippedCount} account(s) with existing orders or payout records.",
                'alert-type' => 'warning',
            ]);
        }

        return redirect()->back()->with([
            'message' => "Successfully deleted {$deletedCount} affiliate account(s).",
            'alert-type' => 'success',
        ]);
    }

    public function get_referral_details($id){
        $referredUsers = User::where('referred_by', $id)
            ->select('id', 'name', 'email', 'phone', 'status', 'created_at')
            ->orderBy('id', 'desc')
            ->get();
            
        $referredUsers->transform(function($user) {
            $user->date_joined = $user->created_at ? \Carbon\Carbon::parse($user->created_at)->format('M d, Y h:i A') : 'N/A';
            $user->has_ordered = \App\Models\Order::where('user_id', $user->id)
                ->whereIn('status', ['confirmed', 'processing', 'delivering', 'delivered'])
                ->exists();
            return $user;
        });

        return response()->json($referredUsers);
    }

    public function all_payouts(){
        $payoutUsers = User::whereHas('affiliatePayouts')
            ->withCount(['affiliatePayouts as total_requests'])
            ->withCount(['affiliatePayouts as pending_requests' => function($query) {
                $query->where('status', 'pending');
            }])
            ->get()
            ->map(function($user) {
                $user->total_amount = \App\Models\AffiliatePayout::where('user_id', $user->id)->sum('amount');
                $user->pending_amount = \App\Models\AffiliatePayout::where('user_id', $user->id)->where('status', 'pending')->sum('amount');
                return $user;
            });
            
        return view('back.admin.user.affiliate_payouts', compact('payoutUsers'));
    }

    public function get_user_payouts($id){
        $payouts = \App\Models\AffiliatePayout::where('user_id', $id)
            ->orderBy('id', 'desc')
            ->get();
            
        $payouts->transform(function($p) {
            $p->date_requested = $p->created_at ? \Carbon\Carbon::parse($p->created_at)->format('d M Y, h:i A') : 'N/A';
            return $p;
        });
        
        return response()->json($payouts);
    }

    public function approve_payout($id){
        $payout = \App\Models\AffiliatePayout::findOrFail($id);
        $payout->status = 'completed';
        $payout->save();

        $notification = array(
            'message' => 'Payout request approved successfully.',
            'alert-type' => 'success'
        );
        return redirect()->back()->with($notification);
    }

    public function reject_payout($id){
        $payout = \App\Models\AffiliatePayout::findOrFail($id);
        $payout->status = 'rejected';
        $payout->save();

        // Refund the user's referral balance
        $user = $payout->user;
        $user->referral_balance += $payout->amount;
        $user->save();

        $notification = array(
            'message' => 'Payout request rejected and amount refunded successfully.',
            'alert-type' => 'info'
        );
        return redirect()->back()->with($notification);
    }

    public function payout_receipt($id){
        $payout = \App\Models\AffiliatePayout::with('user')->findOrFail($id);

        if (\Illuminate\Support\Facades\Auth::user()->role !== 'admin' && $payout->user_id !== \Illuminate\Support\Facades\Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        return view('back.admin.user.payout_receipt', compact('payout'));
    }

    public function suspend_user($id){
        $user = User::findOrFail($id);

        if ($user->role !== 'user') {
            abort(403, 'Cannot modify this account.');
        }

        $user->status = 'suspended';
        $user->setRememberToken(null); // Force logout on next request
        $user->save();

        $notification = array(
            'message' => 'User account has been suspended successfully.',
            'alert-type' => 'warning'
        );
        return redirect()->back()->with($notification);
    }

    public function disable_user($id){
        $user = User::findOrFail($id);

        if ($user->role !== 'user') {
            abort(403, 'Cannot modify this account.');
        }

        $user->status = 'disabled';
        $user->setRememberToken(null);
        $user->save();

        $notification = array(
            'message' => 'User account has been disabled successfully.',
            'alert-type' => 'error'
        );
        return redirect()->back()->with($notification);
    }

    public function reactivate_user($id){
        $user = User::findOrFail($id);

        if ($user->role !== 'user') {
            abort(403, 'Cannot modify this account.');
        }

        $user->status = 'active';
        $user->save();

        $notification = array(
            'message' => 'User account has been reactivated successfully.',
            'alert-type' => 'success'
        );
        return redirect()->back()->with($notification);
    }

    public function admin_live_chat(){
        return view('back.admin.support_chat');
    }

    public function impersonate_user($id){
        $admin = Auth::user();
        if (!$admin || $admin->role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }

        $targetUser = User::findOrFail($id);

        if ($targetUser->role !== 'user') {
            $notification = array(
                'message' => 'You can only impersonate user accounts.',
                'alert-type' => 'error'
            );
            return redirect()->back()->with($notification);
        }

        // Store original admin user ID in session
        session(['impersonator_id' => $admin->id]);

        // Login as target user
        Auth::loginUsingId($targetUser->id);

        $notification = array(
            'message' => 'Now impersonating user: ' . $targetUser->name,
            'alert-type' => 'info'
        );

        return redirect()->route('dashboard')->with($notification);
    }

    public function stop_impersonate(){
        if (session()->has('impersonator_id')) {
            $adminId = session('impersonator_id');
            session()->forget('impersonator_id');

            Auth::loginUsingId($adminId);

            $notification = array(
                'message' => 'Returned to Admin session successfully.',
                'alert-type' => 'success'
            );

            return redirect()->route('all.users')->with($notification);
        }

        return redirect()->route('dashboard');
    }

    public function send_bulk_email(Request $request)
    {
        if (!$request->user() || !$request->user()->canSendBulkClientEmails()) {
            abort(403, 'Only Super Administrators and Developers can send bulk client emails.');
        }

        $validated = $request->validate([
            'recipient_scope' => ['required', 'in:all,selected,student,non-student,partner'],
            'client_ids' => ['nullable', 'array'],
            'client_ids.*' => ['integer'],
            'subject' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'max:10000'],
            'cta_text' => ['nullable', 'string', 'max:80'],
            'cta_url' => ['nullable', 'url', 'max:500'],
            'attachment_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
        ]);

        $query = User::where('role', 'user')
            ->where('status', 'active')
            ->whereNotNull('email')
            ->where('email', '!=', '');

        $scope = $validated['recipient_scope'];
        if ($scope === 'selected') {
            $clientIds = array_values(array_unique(array_filter(array_map('intval', $validated['client_ids'] ?? []))));
            if (empty($clientIds)) {
                return redirect()->back()->with([
                    'message' => 'Please select at least one client.',
                    'alert-type' => 'error',
                ])->withInput();
            }
            $query->whereIn('id', $clientIds);
        } elseif (in_array($scope, ['student', 'non-student', 'partner'], true)) {
            $query->where('status_identity', $scope);
        }

        $recipients = $query->get()
            ->unique(fn (User $client) => strtolower(trim((string) $client->email)))
            ->values();

        if ($recipients->isEmpty()) {
            return redirect()->back()->with([
                'message' => 'No eligible active clients found for this selection.',
                'alert-type' => 'error',
            ])->withInput();
        }

        $ctaText = isset($validated['cta_text']) && trim($validated['cta_text']) !== ''
            ? trim($validated['cta_text'])
            : null;
        $ctaUrl = isset($validated['cta_url']) && trim($validated['cta_url']) !== ''
            ? trim($validated['cta_url'])
            : null;

        $storedImagePath = null;
        $imageOriginalName = null;
        if ($request->hasFile('attachment_image')) {
            $uploadedImage = $request->file('attachment_image');
            $tmpDir = storage_path('app/bulk_mail_tmp');
            if (!is_dir($tmpDir)) {
                @mkdir($tmpDir, 0755, true);
            }
            $ext = $uploadedImage->getClientOriginalExtension() ?: 'png';
            $filename = Str::uuid() . '.' . $ext;
            $uploadedImage->move($tmpDir, $filename);
            $storedImagePath = $tmpDir . DIRECTORY_SEPARATOR . $filename;
            $imageOriginalName = $uploadedImage->getClientOriginalName();
        }

        $sentCount = 0;
        $failedCount = 0;
        $deliveredRecipients = [];
        $failedRecipients = [];

        try {
            foreach ($recipients as $client) {
                $clientName = $client->name ?: 'Valued Customer';
                try {
                    Mail::to($client->email)->send(new AdminBulkClientMail(
                        $validated['subject'],
                        $validated['message'],
                        $clientName,
                        $ctaText,
                        $ctaUrl,
                        $storedImagePath,
                        $imageOriginalName
                    ));
                    $sentCount++;
                    $deliveredRecipients[] = [
                        'name' => $clientName,
                        'email' => $client->email,
                        'status' => 'sent',
                        'error' => null,
                    ];
                } catch (\Throwable $e) {
                    $failedCount++;
                    $failedRecipients[] = [
                        'name' => $clientName,
                        'email' => $client->email,
                        'status' => 'failed',
                        'error' => mb_substr($e->getMessage(), 0, 220),
                    ];
                    Log::error('Failed to send bulk client email: ' . $e->getMessage(), [
                        'client_id' => $client->id,
                        'client_email' => $client->email,
                    ]);
                }
            }
        } finally {
            if ($storedImagePath && is_file($storedImagePath)) {
                @unlink($storedImagePath);
            }
        }

        $totalRecipients = $recipients->count();
        $report = [
            'subject' => $validated['subject'],
            'scope' => $scope,
            'sent_at' => now()->format('d F Y, h:i A'),
            'sent_by' => $request->user()->name,
            'total' => $totalRecipients,
            'sent_count' => $sentCount,
            'failed_count' => $failedCount,
            'success_rate' => $totalRecipients > 0 ? round(($sentCount / $totalRecipients) * 100, 1) : 0.0,
            'delivered' => $deliveredRecipients,
            'failed' => $failedRecipients,
        ];

        $request->session()->put('bulk_email_last_report', $report);

        Log::info('Admin sent bulk client email', [
            'admin_id' => $request->user()->id,
            'scope' => $scope,
            'sent_count' => $sentCount,
            'failed_count' => $failedCount,
        ]);

        if ($sentCount === 0 && $failedCount > 0) {
            return redirect()->back()->with([
                'message' => 'Failed to send emails. Please check mail configuration.',
                'alert-type' => 'error',
                'bulk_email_report_auto_open' => true,
            ]);
        }

        $notice = "Bulk email sent to {$sentCount} client(s).";
        if ($failedCount > 0) {
            $notice .= " {$failedCount} failed to send.";
        }

        return redirect()->back()->with([
            'message' => $notice,
            'alert-type' => $failedCount > 0 ? 'warning' : 'success',
            'bulk_email_report_auto_open' => true,
        ]);
    }

    public function clear_bulk_email_report(Request $request)
    {
        if (!$request->user() || !$request->user()->canSendBulkClientEmails()) {
            abort(403, 'Only Super Administrators and Developers can clear bulk email reports.');
        }

        $request->session()->forget(['bulk_email_last_report', 'bulk_email_report_auto_open']);

        return redirect()->back()->with([
            'message' => 'Bulk email report cleared.',
            'alert-type' => 'info',
        ]);
    }
}
