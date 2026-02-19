<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Session::get('cart', []);
        $subtotal = array_sum(array_column($cartItems, 'subtotal'));
        $tax = $subtotal * 0.1;
        $total = $subtotal + $tax;

        return view('customer.cart', compact('cartItems', 'subtotal', 'tax', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $product = \App\Models\Product::findOrFail($request->product_id);
        $cartItems = Session::get('cart', []);

        if (isset($cartItems[$product->id])) {
            $cartItems[$product->id]['quantity'] += $request->quantity;
        } else {
            $cartItems[$product->id] = [
                'product' => $product,
                'quantity' => $request->quantity,
                'price' => $product->price,
                'subtotal' => $product->price * $request->quantity
            ];
        }

        Session::put('cart', $cartItems);

        return redirect()->route('customer.cart.index')->with('success', 'Produk ditambahkan ke keranjang!');
    }

    public function update(Request $request, $productId)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);
        
        $cartItems = Session::get('cart', []);
        if (isset($cartItems[$productId])) {
            $cartItems[$productId]['quantity'] = $request->quantity;
            $cartItems[$productId]['subtotal'] = $cartItems[$productId]['price'] * $request->quantity;
        }
        
        Session::put('cart', $cartItems);
        return redirect()->route('customer.cart.index')->with('success', 'Keranjang diperbarui!');
    }

    public function remove($productId)
    {
        $cartItems = Session::get('cart', []);
        unset($cartItems[$productId]);
        Session::put('cart', $cartItems);
        
        return redirect()->route('customer.cart.index')->with('success', 'Produk dihapus dari keranjang!');
    }

    public function clear()
    {
        Session::forget('cart');
        return redirect()->route('customer.cart.index')->with('success', 'Keranjang dikosongkan!');
    }
}
