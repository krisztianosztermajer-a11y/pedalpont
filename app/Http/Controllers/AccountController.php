<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function index(Request $request)
    {
        return view('account.index', ['orders' => $request->user()->orders()->with('items')->latest()->get()]);
    }
}
