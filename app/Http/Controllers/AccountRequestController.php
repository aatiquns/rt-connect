<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AccountRequestController extends Controller
{
    public function index()
    {
        $pendingUsers = \App\Models\User::where('status_akun', 'pending')->get();
        return view('administrasi.requests.index', compact('pendingUsers'));
    }
}
