<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Subscriber;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function login(Request $request)
    {
        if ($request->input('password') !== config('admin.password')) {
            return back()->withErrors(['password' => 'Wrong password.']);
        }

        $request->session()->regenerate();
        $request->session()->put('admin', true);

        return redirect('/admin');
    }

    public function index(Request $request)
    {
        if (! $request->session()->get('admin')) {
            return redirect('/admin/login');
        }

        return view('admin.index', ['subscribers' => Subscriber::latest()->get(), 'orders' => Order::latest()->get()]);
    }

    public function logout(Request $request)
    {
        $request->session()->forget('admin');
        $request->session()->regenerate();

        return redirect('/');
    }
}
