<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        // Support login using email or phone
        $field = filter_var($credentials['email'], FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';

        if (Auth::attempt([$field => $credentials['email'], 'password' => $credentials['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();
            return $this->redirectBasedOnRole(Auth::user());
        }

        return back()->withErrors([
            'email' => 'Email / Nomor HP atau Password yang Anda masukkan tidak sesuai.',
        ])->onlyInput('email');
    }

    /**
     * One-click demo login for reviewing each role.
     */
    public function demoLogin(string $role)
    {
        $user = User::where('role', $role)->first();

        if (!$user) {
            return redirect()->route('login')->with('error', "User dengan role {$role} tidak ditemukan.");
        }

        Auth::login($user);
        request()->session()->regenerate();

        return $this->redirectBasedOnRole($user);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar sistem.');
    }

    public function panduan()
    {
        return view('panduan');
    }

    protected function redirectBasedOnRole(User $user)
    {
        return match ($user->role) {
            'super_admin' => redirect()->route('admin.dashboard'),
            'bendahara' => redirect()->route('keuangan.dashboard'),
            'kasir' => redirect()->route('pos.index'),
            'musyrif' => redirect()->route('musyrif.tahfidz'),
            'satpam' => redirect()->route('satpam.gate'),
            'wali_santri' => redirect()->route('portal.index'),
            default => redirect()->route('login'),
        };
    }
}
