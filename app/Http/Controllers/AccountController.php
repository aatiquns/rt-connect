<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function index()
    {
        $users = \App\Models\User::all();
        return view('administrasi.account.index', compact('users'));
    }
    public function edit(\App\Models\User $account)
    {
        return view('administrasi.account.edit', compact('account'));
    }

    public function update(Request $request, \App\Models\User $account)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $account->id,
            'role' => 'required|in:ketua,wakil,sekretaris,bendahara,warga',
            'status_akun' => 'required|in:pending,approved,rejected',
        ]);

        $account->update($validated);

        return redirect()->route('administrasi.account.index')->with('success', 'Akun berhasil diperbarui.');
    }
}
