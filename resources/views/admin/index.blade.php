@extends('layouts.app')

@section('title', 'Subscribers')

@section('content')
    <div class="flex items-center justify-between">
        <h1 class="text-3xl font-bold text-white">Registrations ({{ $subscribers->count() }})</h1>
        <form method="POST" action="/admin/logout">
            @csrf
            <button type="submit" class="border border-red-700 px-4 py-2 hover:bg-red-700">Log Out</button>
        </form>
    </div>

    <div class="mt-6 overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-red-800 text-white">
                <tr>
                    @foreach (['Date', 'Name', 'Email', 'Phone', 'City', 'Doll', 'Status', 'Payment', 'Message'] as $heading)
                        <th class="p-2">{{ $heading }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse ($subscribers as $s)
                    <tr class="border-b border-neutral-800 align-top">
                        <td class="p-2">{{ $s->created_at->format('d M Y') }}</td>
                        <td class="p-2">{{ $s->name }}</td>
                        <td class="p-2">{{ $s->email }}</td>
                        <td class="p-2">{{ $s->phone }}</td>
                        <td class="p-2">{{ $s->city }}</td>
                        <td class="p-2">{{ $s->favorite_doll }}</td>
                        <td class="p-2 font-semibold">{{ $s->status }}</td>
                        <td class="p-2">{{ $s->payment_method ?? '-' }}</td>
                        <td class="p-2">{{ $s->message }}</td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="p-4 text-center">No registrations yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <h2 class="mt-10 text-2xl font-bold text-white">Orders ({{ $orders->count() }})</h2>
    <div class="mt-4 space-y-3">
        @forelse ($orders as $order)
            <div class="bg-neutral-900 p-4 text-sm">
                <p class="font-semibold">#{{ $order->id }} · {{ $order->name }} · {{ $order->status }}</p>
                <p>{{ $order->items }} · Rp{{ number_format($order->total, 0, ',', '.') }}</p>
                <p>{{ $order->email }} · {{ $order->address }}</p>
            </div>
        @empty
            <p>No orders yet.</p>
        @endforelse
    </div>
@endsection
