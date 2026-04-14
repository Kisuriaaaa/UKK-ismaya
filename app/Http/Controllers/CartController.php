<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return view('cart.index', compact('cart', 'total'));
    }

    public function store(Request $request, $id)
    {
        $product = \App\Models\Product::findOrFail($id);
        $cart = session()->get('cart', []);
        $quantity = $request->input('quantity', 1);

        // Validate requested quantity against stock
        $currentInCart = isset($cart[$id]) ? $cart[$id]['quantity'] : 0;
        if (($currentInCart + $quantity) > $product->stock) {
            return redirect()->back()->with('error', 'Stok produk tidak mencukupi. Stok tersedia: ' . $product->stock);
        }

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += $quantity;
        } else {
            $cart[$id] = [
                "name"           => $product->name,
                "quantity"       => $quantity,
                "price"          => $product->discounted_price,  // harga setelah diskon
                "original_price" => $product->price,             // harga asli untuk tampilan coret
                "discount"       => $product->discount,
                "image"          => $product->image
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Product added to cart successfully!');
    }

    public function destroy($id)
    {
        $cart = session()->get('cart');
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return redirect()->back()->with('success', 'Product removed successfully');
    }

    public function checkoutPage()
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong.');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('checkout.index', compact('cart', 'total'));
    }

    public function processCheckout()
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong.');
        }

        // Validate stock availability for all items before processing
        foreach ($cart as $productId => $item) {
            $product = \App\Models\Product::find($productId);
            if (!$product || $product->stock < $item['quantity']) {
                $productName = $product ? $product->name : 'Unknown';
                return redirect()->route('cart.index')->with('error', 'Stok produk "' . $productName . '" tidak mencukupi. Silakan perbarui keranjang Anda.');
            }
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        // Create order
        $order = \App\Models\Order::create([
            'user_id' => auth()->id(),
            'order_number' => 'ORD-' . strtoupper(uniqid()),
            'total_price' => $total,
            'status' => 'pending',
        ]);

        // Create order items and decrement stock
        foreach ($cart as $productId => $item) {
            $order->items()->create([
                'product_id' => $productId,
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);

            // Decrement product stock
            \App\Models\Product::where('id', $productId)->decrement('stock', $item['quantity']);
        }

        // Clear cart
        session()->forget('cart');

        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil dibuat!');
    }

    public function buyNow(Request $request, $id)
    {
        $product = \App\Models\Product::findOrFail($id);
        $cart = session()->get('cart', []);
        $quantity = $request->input('quantity', 1);

        // Validate requested quantity against stock
        $currentInCart = isset($cart[$id]) ? $cart[$id]['quantity'] : 0;
        if (($currentInCart + $quantity) > $product->stock) {
            return redirect()->back()->with('error', 'Stok produk tidak mencukupi. Stok tersedia: ' . $product->stock);
        }

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += $quantity;
        } else {
            $cart[$id] = [
                "name"           => $product->name,
                "quantity"       => $quantity,
                "price"          => $product->discounted_price,  // harga setelah diskon
                "original_price" => $product->price,             // harga asli untuk tampilan coret
                "discount"       => $product->discount,
                "image"          => $product->image
            ];
        }

        session()->put('cart', $cart);
        
        return redirect()->route('checkout.index');
    }
}
