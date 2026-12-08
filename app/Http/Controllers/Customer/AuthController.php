<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\CustomerInquiryLinker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        if (auth()->check() && auth()->user()->isCustomer()) {
            return redirect()->route('account.dashboard');
        }

        return view('customer.auth.login', [
            'redirect' => $request->query('redirect'),
        ]);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::query()->where('email', $credentials['email'])->first();

        if ($user?->is_admin) {
            return back()->withErrors(['email' => 'Use the admin login for staff accounts.'])->onlyInput('email');
        }

        if ($user?->is_agent) {
            return back()->withErrors(['email' => 'Use the agent portal login for B2B accounts.'])->onlyInput('email');
        }

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Invalid credentials.'])->onlyInput('email');
        }

        $request->session()->regenerate();
        app(CustomerInquiryLinker::class)->linkForUser($request->user());
        $redirect = $request->input('redirect');

        return redirect()->to($redirect ?: route('account.dashboard'));
    }

    public function showRegister()
    {
        if (auth()->check() && auth()->user()->isCustomer()) {
            return redirect()->route('account.dashboard');
        }

        return view('customer.auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:120|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        if (User::query()->where('email', $validated['email'])->where('is_admin', true)->exists()) {
            return back()->withErrors(['email' => 'This email is reserved.'])->withInput();
        }

        $user = User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => $validated['password'],
            'is_admin' => false,
            'is_agent' => false,
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        app(CustomerInquiryLinker::class)->linkForUser($user);

        return redirect()->route('account.dashboard')->with('success', 'Welcome! Your past enquiries on this email are now linked to your account.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}