<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        // Typing the admin name in Email (other fields can stay empty) opens the login page.
        if ($request->input('email') === config('admin.user')) {
            return redirect('/admin/login');
        }

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'phone' => 'required|string|max:30',
            'city' => 'required|string|max:100',
            'favorite_doll' => 'required|in:Teddy Bear,Bunny,Panda,Custom Doll',
            'message' => 'nullable|string|max:1000',
        ]);

        Subscriber::create($data);

        return redirect('/thank-you')->with('name', $data['name']);
    }
}
