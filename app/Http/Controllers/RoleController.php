<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        return view('role.pilih');
    }

    public function pilih(string $role)
    {
        if (!in_array($role, ['admin', 'user'])) {
            abort(404);
        }

        session(['role' => $role]);

        return $role === 'admin'
            ? redirect()->route('produk.index')
            : redirect()->route('produk.katalog');
    }
}
