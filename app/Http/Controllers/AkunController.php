<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\User;
use App\Models\Keranjang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AkunController extends Controller
{
    public function showLogin()
    {
        return view('login.login');
    }

    public function login(Request $request)
    {
        
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
            'role'     => 'required|in:user,admin',
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'role.required'     => 'Peran wajib dipilih.',
            'role.in'           => 'Peran tidak valid.',
        ]);

        $credentials = [
            'username' => trim($request->username),
            'password' => $request->password,
            'role'     => $request->role,
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()->role === 'admin') {
                return redirect()->route('produk.index');
            }

            return redirect()->route('katalog.index');
        }

        return back()->withErrors([
            'username' => 'Username, password, atau peran tidak sesuai.',
        ])->withInput($request->except('password'));
    }

    public function showRegister()
    {
        return view('login.register');
    }

    public function register(Request $request)
    {
        $request->merge([
            'username' => trim($request->input('username', '')),
        ]);

        $request->validate([
            'username' => 'required|string|min:3|max:50|unique:users,username',
            'password' => 'required|string|min:4',
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.min'      => 'Username minimal 3 karakter.',
            'username.max'      => 'Username maksimal 50 karakter.',
            'username.unique'   => 'Username sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 4 karakter.',
        ]);

        User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role'     => 'user',
        ]);

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil, silakan login.');
    }

    public function katalog(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

       $produks = Produk::with('promoAktif')
            ->where('is_aktif', true)
            ->when($search !== '', function ($query) use ($search) {
                return $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('nama_produk', 'like', "%{$search}%")
                        ->orWhere('kategori', 'like', "%{$search}%")
                        ->orWhere('ukuran', 'like', "%{$search}%")
                        ->orWhere('bahan', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama_produk')
            ->get();
       $totalKeranjang = 0;
        if (Auth::check()) {
            $totalKeranjang = (int) Keranjang::where('user_id', Auth::id())
                ->where('status', 'aktif')
                ->sum('jumlah');
        }

        return response()
            ->view('user.katalog', compact('produks', 'search', 'totalKeranjang'))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('katalog.index');
    }
}