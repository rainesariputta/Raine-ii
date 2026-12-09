@extends('layouts.app')

@section('title', 'Thank You')

@section('content')
    <div class="mx-auto max-w-md text-center">
        <h1 class="text-3xl font-bold text-white">Thank you, {{ session('name', 'friend') }}!</h1>
        <p class="mt-2">{{ session('note', 'You are registered.') }} Here is a little gift for you.</p>
        <img src="/images/thank-you.gif" alt="Waving teddy bear saying thank you" class="mx-auto mt-6 w-80 border-4 border-red-800">
        <a href="/images/thank-you.gif" download="thank-you.gif" class="mt-6 block bg-red-700 py-3 font-semibold text-white hover:bg-red-600">Download GIF</a>
        <a href="/" class="mt-3 block border border-neutral-700 py-3 font-semibold hover:border-red-600">Back to Home</a>
    </div>
@endsection
