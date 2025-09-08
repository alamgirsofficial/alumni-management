<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
        //return view('backend.component.auth.login');    //for custom login page
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();
        $userName = Auth::user()->name;
     
        //profile completion check
        $user = Auth::user();
        if (!$user->alumniInfo || 
        empty($user->alumniInfo->nid_birth) || 
        empty($user->alumniInfo->passing_year) ||
        empty($user->alumniInfo->batch)
        ){
            return redirect()->route('profile.complete.form')
            ->with('info', 'Please complete your profile before accessing dashboard.');
        }
        //if profile is complete, redirect to intended page or dashboard
        return redirect()->intended(route('dashboard'))
        ->with('successToast', "Welcome Back, {$userName} !");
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
