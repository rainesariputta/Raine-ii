@extends('layouts.app')

@section('title', 'Cart')

@section('content')
    <h1 class="text-3xl font-bold text-white">Shopping Cart</h1>

    @if (! $lines)
        <p class="mt-4">Your cart is empty. <a href="/" class="text-red-400 underline">Go shopping</a></p>
    @else
        <div class="mt-6 grid items-start gap-8 md:grid-cols-2">
            <div class="space-y-3">
                @foreach ($lines as $id => $line)
                    <div class="flex items-center gap-4 bg-neutral-900 p-3">
                        <img src="/images/products/{{ $id }}.svg" alt="{{ $line['name'] }}" class="w-20">
                        <div class="flex-1">
                            <p class="font-semibold">{{ $line['name'] }}</p>
                            <p class="text-sm">Qty {{ $line['qty'] }} · Rp{{ number_format($line['subtotal'], 0, ',', '.') }}</p>
                        </div>
                        <form method="POST" action="/cart/{{ $id }}/remove">
                            @csrf
                            <button type="submit" class="text-sm text-red-400 underline">Remove</button>
                        </form>
                    </div>
                @endforeach
                <p class="text-right text-xl font-bold">Total: Rp{{ number_format($total, 0, ',', '.') }}</p>
            </div>

            <form method="POST" action="/checkout" class="space-y-4 border-t-4 border-red-700 bg-neutral-900 p-6" novalidate>
                @csrf
                <h2 class="text-xl font-bold text-white">Checkout</h2>
                @if ($errors->any())
                    <p class="bg-red-100 p-3 text-red-800">{{ $errors->first() }}</p>
                @endif
            <label class="block font-medium">Name
                <input type="text" name="name" value="{{ old('name') }}" class="mt-1 w-full border border-neutral-700 bg-black px-4 py-2 focus:border-red-600 focus:ring-2 focus:ring-red-700 focus:outline-none">
            </label>
            <label class="block font-medium">Email
                <input type="email" name="email" value="{{ old('email') }}" class="mt-1 w-full border border-neutral-700 bg-black px-4 py-2 focus:border-red-600 focus:ring-2 focus:ring-red-700 focus:outline-none">
            </label>
            <label class="block font-medium">Shipping address
                <input type="text" name="address" value="{{ old('address') }}" class="mt-1 w-full border border-neutral-700 bg-black px-4 py-2 focus:border-red-600 focus:ring-2 focus:ring-red-700 focus:outline-none">
            </label>
            <fieldset class="border border-red-800 p-4">
                <legend class="px-2 font-semibold text-white">Payment (demo, optional)</legend>
                <p class="text-sm text-red-300">No real payment is made. Never enter a real card.</p>

                <label class="mt-3 block"><input type="radio" name="payment_method" value="" @checked(! old('payment_method'))> Pay later (order stays unpaid)</label>
                <label class="block"><input type="radio" name="payment_method" value="card" @checked(old('payment_method') === 'card')> Test card</label>
                <label class="block"><input type="radio" name="payment_method" value="paypal" @checked(old('payment_method') === 'paypal')> PayPal (demo, no login needed)</label>

                <div class="mt-3 max-w-xs rounded-2xl bg-gradient-to-br from-red-600 via-red-900 to-black p-5 text-white shadow-lg" aria-hidden="true">
                    <div class="flex items-center justify-between">
                        <span class="font-bold tracking-widest">🧸 DOLL CARD</span>
                        <span class="border border-white px-2 text-xs">DEMO</span>
                    </div>
                    <div class="mt-4 h-8 w-11 rounded-md bg-gradient-to-br from-amber-200 to-amber-500"></div>
                    <p data-card-preview class="mt-4 font-mono text-lg tracking-widest">•••• •••• •••• ••••</p>
                    <p class="mt-2 text-xs text-red-200">TEST ONLY · NOT A REAL CARD</p>
                </div>
                <label class="mt-3 block font-medium">Test card number
                    <input type="text" name="card_number" inputmode="numeric" autocomplete="off" placeholder="4242 4242 4242 4242" class="mt-1 w-full border border-neutral-700 bg-black px-4 py-2 focus:border-red-600 focus:ring-2 focus:ring-red-700 focus:outline-none">
                </label>
            </fieldset>
                <button type="submit" class="w-full bg-amber-400 py-3 font-semibold text-black hover:bg-amber-300">Place Order</button>
            </form>
        </div>
    @endif
@endsection
