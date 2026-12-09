@extends('layouts.app')

@section('title', 'Admin Login')

@section('content')
    <div class="mx-auto max-w-sm border-t-4 border-red-700 bg-neutral-900 p-8">
        <h1 class="text-2xl font-bold text-white">Admin Login</h1>
        @if ($errors->any())
            <p class="mt-4 bg-red-100 p-3 text-red-800">{{ $errors->first() }}</p>
        @endif

        <form method="POST" action="/admin/login" class="mt-6 space-y-4">
            @csrf
            <label class="block font-medium">Password
                <input type="password" name="password" required autofocus class="mt-1 w-full border border-neutral-700 bg-black px-4 py-2 focus:border-red-600 focus:ring-2 focus:ring-red-700 focus:outline-none">
            </label>
            <button type="submit" class="w-full bg-red-700 py-3 font-semibold text-white hover:bg-red-600 focus:ring-4 focus:ring-red-700 focus:outline-none">Log In</button>
        </form>
    </div>
@endsection
