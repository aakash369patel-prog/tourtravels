<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (auth()->check() && auth()->user()->is_agent && auth()->user()->agent_is_active) {
            return redirect()->route('agent.dashboard');
        }

        return view('agent.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Invalid credentials.'])->onlyInput('email');
        }

        $user = $request->user();

        if ($user->is_admin) {
            Auth::logout();

            return back()->withErrors(['email' => 'Use admin login for staff.'])->onlyInput('email');
        }

        if (! $user->is_agent || ! $user->agent_is_active) {
            Auth::logout();

            return back()->withErrors(['email' => 'This account is not registered as an active B2B agent. Contact JP Tours.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->route('agent.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('agent.login');
    }
}