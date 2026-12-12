<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Validation\Rules;
use Validator;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse|JsonResponse
    {
        $request->authenticate();

        // Block admin accounts from signing in via the public customer login form
        if (Auth::user()->role === 'admin') {
            \Illuminate\Support\Facades\Log::warning('Admin account attempted sign-in on public login form', [
                'user_id' => Auth::id(),
                'email' => Auth::user()->email,
                'ip' => $request->ip(),
            ]);

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                return response()->json(['error' => 'Invalid credentials.'], 422);
            }

            return redirect()->back()->with('error', 'Invalid credentials.');
        }

        if(Auth::user()->status == "inactive"){
            Auth::logout();

            if ($request->expectsJson()) {
                return response()->json(['error' => 'Please check your email to activate your account.'], 422);
            }

            $notification = array(
                'message' => 'Please check your email to activate your account',
                'alert-type' => 'error'
            );
            return redirect()->back()->with($notification);
        }

        if(Auth::user()->status == "suspended"){
            Auth::logout();

            if ($request->expectsJson()) {
                return response()->json(['error' => 'Your account has been suspended. Please contact support.', 'account_status' => 'suspended'], 422);
            }

            return redirect()->back()->with('account_status', 'suspended');
        }

        if(Auth::user()->status == "disabled"){
            Auth::logout();

            if ($request->expectsJson()) {
                return response()->json(['error' => 'Your account has been disabled. Please contact support.', 'account_status' => 'disabled'], 422);
            }

            return redirect()->back()->with('account_status', 'disabled');
        }

        $request->session()->regenerate();

        $notification = array(
            'message' => 'Login successfully',
            'alert-type' => 'success'
        );

        $url = '';
        if($request->user()->role === 'admin'){
            $url = '/admin/dashboard';
        }elseif($request->user()->role === 'vendor'){
            $url = '/vendor/dashboard';
        }elseif($request->user()->role === 'expert'){
            $url = '/expert/dashboard';
        }elseif($request->user()->role === 'user'){
            $url = '/dashboard';
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Login successfully',
                'role' => $request->user()->role,
                'redirect' => session()->pull('url.intended', $url),
            ]);
        }

        return redirect()->intended($url)->with($notification);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
