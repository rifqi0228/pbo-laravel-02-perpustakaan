<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    // Halaman login User
    public function create(): View
    {
        return view('auth.login', ['role' => 'user']);
    }

    // Halaman login Admin
    public function createAdmin(): View
    {
        return view('auth.login', ['role' => 'admin']);
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $this->authenticateAs($request, 'user');

        $request->session()->forget('url.intended');

        return redirect()->route('dashboard');
    }

    public function storeAdmin(LoginRequest $request): RedirectResponse
    {
        $this->authenticateAs($request, 'admin');

        return redirect()->intended(route('admin.dashboard', absolute: false));
    }

    // Cek email dan password, lalu cocokkan role akun dengan halaman login.
    private function authenticateAs(LoginRequest $request, string $role): void
    {
        $request->authenticate();

        if ($request->user()->isAdmin() !== ($role === 'admin')) {
            Auth::guard('web')->logout();

            throw ValidationException::withMessages([
                'email' => 'Akun ini tidak bisa login di halaman ' . ucfirst($role) . '.',
            ]);
        }

        $request->session()->regenerate();
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $wasAdmin = (bool) $request->user()?->isAdmin();

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect($wasAdmin ? route('admin.login', absolute: false) : '/');
    }
}
