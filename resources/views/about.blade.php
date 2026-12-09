@extends('layouts.app')

@section('title', 'About')

@section('content')
    <section class="grid items-center gap-8 md:grid-cols-2">
        <img src="/images/boneka.svg" alt="Doll House teddy bear" class="mx-auto w-full max-w-sm border-4 border-red-800">
        <div>
            <h1 class="text-3xl font-bold text-white">About Us</h1>
            <p class="mt-4">Doll House is a fictional shop that makes handmade cloth dolls.</p>
            <p class="mt-3">We believe everyone needs a friend to hug, from kids to grown-ups.</p>
        </div>
    </section>
@endsection
