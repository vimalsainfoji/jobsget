<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Show the registration form.
     */
    public function showRegister(): View
    {
        return view('auth.register');
    }

    /**
     * Handle a new user registration request.
     */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'role' => ['required', 'in:user,hr'],
            'company_name' => ['required_if:role,hr', 'nullable', 'string', 'max:255'],
        ], [
            'company_name.required_if' => 'Company name is required for HR accounts.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => $validated['role'],
            'company_name' => $validated['role'] === 'hr' ? $validated['company_name'] : null,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        if ($user->isHr()) {
            return redirect()
                ->route('hr.dashboard')
                ->with('success', 'Welcome to JobsGet! Purchase a subscription plan to start posting jobs.');
        }

        return redirect()
            ->intended(route('home'))
            ->with('success', 'Welcome to JobsGet, ' . $user->name . '!');
    }

    /**
     * Show the login form.
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an authentication attempt.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard')->with('success', 'Signed in successfully.');
            }

            if ($user->isHr()) {
                return redirect()->route('hr.dashboard')->with('success', 'Signed in successfully.');
            }

            return redirect()->intended(route('home'))->with('success', 'Signed in successfully.');
        }

        return back()
            ->withErrors(['email' => 'The provided credentials do not match our records.'])
            ->onlyInput('email');
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'You have been signed out.');
    }
}
