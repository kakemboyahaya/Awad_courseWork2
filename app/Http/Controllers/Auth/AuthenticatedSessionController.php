<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Doctor;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     *
     * @param  \App\Http\Requests\Auth\LoginRequest  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(LoginRequest $request)
    {
       $request->validate([
        'email' => ['required', 'string', 'email'],
        'password' => ['required', 'string'],
    ]);

    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();

        $user = Auth::user();

        if ($user->role === 'admin') {
            return redirect()->intended('/admin/dashboard');
        } elseif ($user->role === 'doctor') {
            return redirect()->intended('/doctor/dashboard');
        } else {
            return redirect()->intended('/patient/dashboard');
        }
    }

    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ]);
    }

    /**
     * Destroy an authenticated session.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
    // Admin login form
    public function createAdmin()
    {
        return view('auth.admin-login');
    }

    // Doctor login form
    public function createDoctor()
    {
        return view('auth.doctor-login');
    }
        public function storeAdmin(Request $request)
    {
            $request->validate([
                'email' => ['required', 'string', 'email'],
                'password' => ['required', 'string'],
            ]);

            $credentials = $request->only('email', 'password');

            if (Auth::attempt($credentials)) {
                $user = Auth::user();
                
                if ($user->role === 'admin') {
                    $request->session()->regenerate();
                    return redirect('/admin/dashboard');
                }
                
                // Not an admin, logout and return with error
                Auth::logout();
                return back()->withErrors(['email' => 'This login is for administrators only']);
            }

            return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function verifyDoctor(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'name' => 'required'
        ]);

        \Log::info('Doctor verification attempt', [
            'email' => $request->email,
            'name' => $request->name
        ]);

        $doctor = Doctor::whereRaw('LOWER(email) = ?', [strtolower($request->email)])
                       ->whereRaw('LOWER(name) = ?', [strtolower($request->name)])
                       ->first();

        \Log::info('Doctor found?', [
            'found' => $doctor !== null,
            'hasPassword' => $doctor ? $doctor->password !== null : null
        ]);

        return response()->json([
            'verified' => $doctor !== null && $doctor->password === null
        ]);
    }

    public function storeDoctor(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'name' => 'required',
            'password' => 'required|min:8|confirmed'
        ]);

        \Log::info('Doctor registration attempt', [
            'email' => $request->email,
            'name' => $request->name
        ]);

        $doctor = Doctor::whereRaw('LOWER(email) = ?', [strtolower($request->email)])
                       ->whereRaw('LOWER(name) = ?', [strtolower($request->name)])
                       ->first();

        \Log::info('Doctor found for registration?', [
            'found' => $doctor !== null,
            'hasPassword' => $doctor ? $doctor->password !== null : null
        ]);

        if (!$doctor || $doctor->password !== null) {
            \Log::warning('Doctor registration failed', [
                'reason' => !$doctor ? 'not found' : 'already has password'
            ]);
            throw ValidationException::withMessages([
                'email' => 'Doctor not found or already registered.'
            ]);
        }

        $doctor->password = Hash::make($request->password);
        $doctor->save();

        Auth::guard('doctor')->login($doctor);

        return redirect()->intended(route('doctor.dashboard'));
    }
}
