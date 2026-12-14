<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AccountService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(private AccountService $accounts)
    {
    }

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput($request->only('email'));
        }

        $credentials = $request->only('email', 'password');

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->withInput($request->only('email'));
        }

        $user = Auth::user();

        if (! $user->is_active) {
            Auth::logout();

            return back()->withErrors(['email' => 'Akun Anda dinonaktifkan. Hubungi pemilik cafe.']);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    /**
     * Registrasi mandiri customer. Kasir & dapur tidak mendaftar sendiri:
     * mereka dibuat oleh owner cafe lewat panel Staf.
     */
    public function register(Request $request): RedirectResponse
    {
        return $this->registerAs($request, User::ROLE_CUSTOMER);
    }

    public function showRegisterOwner(): View
    {
        return view('auth.register-owner');
    }

    /**
     * Registrasi mandiri pemilik cafe. Setelah daftar, owner membuat cafenya
     * sendiri dari dashboard owner.
     */
    public function registerOwner(Request $request): RedirectResponse
    {
        return $this->registerAs($request, User::ROLE_OWNER);
    }

    private function registerAs(Request $request, string $role): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput($request->except('password', 'password_confirmation'));
        }

        $user = $this->accounts->register($validator->validated(), $role);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * Resolver universal: arahkan user ke dashboard sesuai role-nya.
     * Dipakai sebagai target redirect setelah login (RouteServiceProvider::HOME).
     */
    public function dashboard(): RedirectResponse
    {
        $user = Auth::user();

        return match ($user->role) {
            User::ROLE_KASIR => redirect()->route('kasir.dashboard'),
            User::ROLE_DAPUR => redirect()->route('dapur.dashboard'),
            User::ROLE_OWNER => redirect()->route('owner.dashboard'),
            default => redirect()->route('customer.dashboard'),
        };
    }
}
