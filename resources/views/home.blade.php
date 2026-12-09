@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <section class="bg-red-800 px-6 py-16 text-left sm:px-12">
        <p class="mb-3 text-sm tracking-[0.5em] text-black">人形物語</p>
        <h1 class="text-5xl font-extrabold leading-tight text-white">Every doll<br>keeps a story.</h1>
        <p class="mt-3 text-red-100">Handmade dolls to keep you company at night.</p>
        <a href="#products" class="mt-6 inline-block bg-black px-8 py-3 font-semibold text-white hover:bg-white hover:text-black">Shop Now</a>
    </section>

    <section class="mt-10 grid gap-5 md:grid-cols-3">
        <article class="border-t-4 border-red-700 bg-neutral-900 p-6">
            <div class="text-5xl text-red-600">壱</div>
            <h2 class="mt-3 font-semibold">Neat Stitching</h2>
            <p class="mt-2 text-sm">Every doll is checked before shipping.</p>
        </article>
        <article class="border-t-4 border-red-700 bg-neutral-900 p-6">
            <div class="text-5xl text-red-600">弐</div>
            <h2 class="mt-3 font-semibold">Custom Dolls</h2>
            <p class="mt-2 text-sm">Pick any color, size, and name you like.</p>
        </article>
        <article class="border-t-4 border-red-700 bg-neutral-900 p-6">
            <div class="text-5xl text-red-600">参</div>
            <h2 class="mt-3 font-semibold">Gift Wrapping</h2>
            <p class="mt-2 text-sm">Ready to give to someone you love.</p>
        </article>
    </section>

    <section id="products" class="mt-12">
        <h2 class="text-2xl font-bold text-white">Our Dolls</h2>

        @if (session('added'))
            <p class="mt-3 bg-green-100 p-3 text-green-800">{{ session('added') }} added to your cart.</p>
        @endif

        <div class="mt-4 flex flex-wrap gap-2 text-sm">
            @foreach (['' => 'All', 'Teddy Bear' => 'Teddy Bear', 'Bunny' => 'Bunny', 'Panda' => 'Panda', 'Custom Doll' => 'Custom Doll'] as $value => $label)
                <a href="/?category={{ urlencode($value) }}#products" class="border border-neutral-700 px-3 py-1 hover:border-red-600">{{ $label }}</a>
            @endforeach
        </div>

        <div class="mt-5 grid grid-cols-2 gap-4 md:grid-cols-3">
            @forelse ($products as $id => $product)
                <article class="flex flex-col bg-neutral-900 p-3">
                    <img src="/images/products/{{ $id }}.svg" alt="{{ $product['name'] }}" class="w-full">
                    <h3 class="mt-3 font-semibold">{{ $product['name'] }}</h3>
                    <p class="text-lg text-red-400">Rp{{ number_format($product['price'], 0, ',', '.') }}</p>
                    <form method="POST" action="/cart/{{ $id }}" class="mt-auto pt-3">
                        @csrf
                        <button type="submit" class="w-full bg-amber-400 py-2 font-semibold text-black hover:bg-amber-300">Add to Cart</button>
                    </form>
                </article>
            @empty
                <p class="col-span-full">No dolls found.</p>
            @endforelse
        </div>
    </section>
@endsection
