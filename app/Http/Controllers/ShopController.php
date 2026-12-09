<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ShopController extends Controller
{
    public function home(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $category = (string) $request->query('category');

        $products = collect(config('products'))->filter(fn ($p) =>
            ($q === '' || str_contains(strtolower($p['name']), strtolower($q)))
            && ($category === '' || $p['category'] === $category));

        return view('home', compact('products'));
    }

    public function add(int $id)
    {
        abort_unless(config("products.$id"), 404);

        $cart = session('cart', []);
        $cart[$id] = min(($cart[$id] ?? 0) + 1, 10);
        session(['cart' => $cart]);

        return back()->with('added', config("products.$id.name"));
    }

    public function remove(int $id)
    {
        session()->forget("cart.$id");

        return back();
    }

    public function cart()
    {
        return view('cart', $this->summary());
    }

    public function checkout(Request $request)
    {
        $summary = $this->summary();

        if (! $summary['lines']) {
            return redirect('/cart');
        }

        // DEMO CHECKOUT: no money moves and the card number is never saved.
        $card = preg_replace('/[\s-]+/', '', (string) $request->input('card_number'));

        $validator = Validator::make($request->except('card_number') + ['card_number' => $card], [
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'address' => 'required|string|max:500',
            'payment_method' => 'nullable|in:card,paypal',
            'card_number' => 'nullable|in:4242424242424242',
        ], [
            'card_number.in' => 'This is a demo. Use only the test card 4242 4242 4242 4242, never a real card.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput($request->except('card_number'));
        }

        $method = match (true) {
            $card !== '' => 'Test card',
            $request->input('payment_method') === 'paypal' => 'PayPal (demo)',
            default => null,
        };

        Order::create([
            ...$validator->safe()->only(['name', 'email', 'address']),
            'items' => collect($summary['lines'])->map(fn ($l) => "{$l['qty']}x {$l['name']}")->implode(', '),
            'total' => $summary['total'],
            'payment_method' => $method,
            'status' => $method ? 'Paid (demo)' : 'Unpaid',
        ]);

        session()->forget('cart');

        return redirect('/thank-you')->with([
            'name' => $request->input('name'),
            'note' => $method ? 'Your order is placed (demo payment).' : 'Your order is saved but not paid.',
        ]);
    }

    private function summary(): array
    {
        $lines = [];

        foreach (session('cart', []) as $id => $qty) {
            if ($product = config("products.$id")) {
                $lines[$id] = $product + ['qty' => $qty, 'subtotal' => $qty * $product['price']];
            }
        }

        return ['lines' => $lines, 'total' => array_sum(array_column($lines, 'subtotal'))];
    }
}
