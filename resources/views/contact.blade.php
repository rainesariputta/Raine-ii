@extends('layouts.app')

@section('title', 'Contact')

@section('content')
    <div class="mx-auto max-w-lg border-t-4 border-red-700 bg-neutral-900 p-8">
        <h1 class="text-3xl font-bold text-white">Register</h1>
        <p class="mt-2 text-sm">Tell us about yourself and the dolls you love.</p>
        @if ($errors->any())
            <p class="mt-4 bg-red-100 p-3 text-red-800">{{ $errors->first() }}</p>
        @endif

        <form method="POST" action="/contact" class="mt-6 space-y-4" novalidate>
            @csrf
            <label class="block font-medium">Name
                <input type="text" name="name" value="{{ old('name') }}" class="mt-1 w-full border border-neutral-700 bg-black px-4 py-2 focus:border-red-600 focus:ring-2 focus:ring-red-700 focus:outline-none">
            </label>
            <label class="block font-medium">Email
                <input type="text" name="email" value="{{ old('email') }}" class="mt-1 w-full border border-neutral-700 bg-black px-4 py-2 focus:border-red-600 focus:ring-2 focus:ring-red-700 focus:outline-none">
            </label>
            <label class="block font-medium">Phone / WhatsApp
                <input type="tel" name="phone" value="{{ old('phone') }}" class="mt-1 w-full border border-neutral-700 bg-black px-4 py-2 focus:border-red-600 focus:ring-2 focus:ring-red-700 focus:outline-none">
            </label>
            <label class="block font-medium">City
                <input type="text" name="city" value="{{ old('city') }}" class="mt-1 w-full border border-neutral-700 bg-black px-4 py-2 focus:border-red-600 focus:ring-2 focus:ring-red-700 focus:outline-none">
            </label>
            <label class="block font-medium">Favorite doll
                <select name="favorite_doll" class="mt-1 w-full border border-neutral-700 bg-black px-4 py-2 focus:border-red-600 focus:ring-2 focus:ring-red-700 focus:outline-none">
                    <option value="">Choose one</option>
                    @foreach (['Teddy Bear', 'Bunny', 'Panda', 'Custom Doll'] as $option)
                        <option @selected(old('favorite_doll') === $option)>{{ $option }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block font-medium">Message (optional)
                <textarea name="message" rows="4" class="mt-1 w-full border border-neutral-700 bg-black px-4 py-2 focus:border-red-600 focus:ring-2 focus:ring-red-700 focus:outline-none">{{ old('message') }}</textarea>
            </label>
            <button type="submit" class="w-full bg-red-700 py-3 font-semibold text-white hover:bg-red-600 focus:ring-4 focus:ring-red-700 focus:outline-none">Register</button>
        </form>
    </div>
@endsection
