<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\City;
use App\Models\Country;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Validation\ValidationException;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create()
    {
        if (Auth::guard('admin')->check()) {
            return redirect('/admin/dashboard');
        }
        return Inertia::render('Auth/Login', [
            'canResetPassword' => Route::has('password.request'),
            'status' => session('status'),
        ]);
    }
    
    public function customerCreate()
    {
        if (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();

            if ($user->hasRole('practice')) return redirect()->route('directory');
            if ($user->hasRole('specialist')) return redirect()->route('discoverjob');

            return redirect('/');
        }
        
        $countries = Country::where('status', 1)->select('id', 'name')->get();

        return Inertia::render('LandingPage/LoginPage', [
            'countries' => $countries,
        ]);
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // 1. Find admin user
        $admin = User::where('email', $request->email)
            ->where('status', 1)
            ->whereHas('roles', function ($query) {
                $query->whereIn('name', ['super admin', 'admin']);
            })
            ->first();

        if (! $admin) {
            throw ValidationException::withMessages([
                'email' => __('Admin account not found or inactive.'),
            ]);
        }

        // 2. Attempt login using ADMIN guard
        if (! Auth::guard('admin')->attempt(
            $request->only('email', 'password'),
            $request->boolean('remember')
        )) {
            throw ValidationException::withMessages([
                'password' => __('Invalid email or password.'),
            ]);
        }

        // 3. Regenerate session
        $request->session()->regenerate();

        return redirect()->route('super_admin.dashboard');
    }

    public function customerLogin(LoginRequest $request): RedirectResponse
    {
        $user = User::where('email', $request->email)->whereHas('roles', function ($query) {
            $query->whereIn('name', ['practice', 'specialist']);
        })->first();

        if($user){
            if(!@$user->email_verified_at){
                throw ValidationException::withMessages([
                    'password' => __('Email is not verified. Please check your email. You should received an email for verfication.'),
                ]);
            }

            if(!$user->approve){
                throw ValidationException::withMessages([
                    'password' => __('Your account still under review. Please wait untill get approval from admin.'),
                ]);
            }
            if(!@$user->status){
                throw ValidationException::withMessages([
                    'password' => __('Your account temporarily disabled. Contact with support.'),
                ]);
            }
            
            $request->authenticate();
            $request->session()->regenerate();
            if($user->hasRole('practice')){
                return redirect()->route('directory');
            }
            return redirect()->route('discoverjob');
        }

        throw ValidationException::withMessages([
            'password' => __('Account not found with this email and password.'),
        ]);

    }

    /**
     * Destroy an authenticated session.
     */
    // public function destroy(Request $request): RedirectResponse
    // {
    //     Auth::guard('web')->logout();

    //     $request->session()->invalidate();

    //     $request->session()->regenerateToken();

    //     return Redirect::to('/');
    // }

    // public function adminDestroy(Request $request): RedirectResponse
    // {
    //     Auth::guard('admin')->logout();

    //     $request->session()->invalidate();
    //     $request->session()->regenerateToken();

    //     return redirect()->route('admin-login');
    // }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->regenerate();        // keep admin guard data
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function destroyAdmin(Request $request): RedirectResponse
    {
        Auth::guard('admin')->logout();

        $request->session()->regenerate();
        $request->session()->regenerateToken();

        return redirect('/admin-login');
    }
}
