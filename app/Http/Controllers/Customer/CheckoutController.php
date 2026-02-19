<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderTracking;
use App\Models\Product;
use App\Helpers\WhatsAppHelper;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = Session::get('cart', []);

        if (empty($cart)) {
            return redirect()->route('menu.index')->with('error', 'Keranjang belanja Anda kosong.');
        }

        $cartItems = [];
        $subtotal = 0;

        foreach ($cart as $id => $item) {
            $product = Product::find($id);
            if ($product && $product->is_available) {
                $cartItems[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'price' => $product->final_price,
                    'subtotal' => $product->final_price * $item['quantity'],
                ];
                $subtotal += $product->final_price * $item['quantity'];
            }
        }

        $user = Auth::user();
        $taxPercentage = config('nasiasia.tax_percentage', 10);
        $tax = $subtotal * ($taxPercentage / 100);
        $deliveryFee = $this->calculateDeliveryFee($user->city);
        $total = $subtotal + $tax + $deliveryFee;

        return view('customer.checkout', compact('cartItems', 'user', 'subtotal', 'tax', 'deliveryFee', 'total'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'delivery_name' => 'required|string|max:255',
            'delivery_phone' => 'required|string|max:20',
            'delivery_address' => 'required|string',
            'delivery_city' => 'required|string|max:100',
            'delivery_postal_code' => 'nullable|string|max:10',
            'delivery_notes' => 'nullable|string',
            'scheduled_delivery' => 'nullable|date|after:now',
        ]);

        $cart = Session::get('cart', []);

        if (empty($cart)) {
            return redirect()->route('menu.index')->with('error', 'Keranjang belanja Anda kosong.');
        }

        DB::beginTransaction();

        try {
            // Calculate totals
            $subtotal = 0;
            $orderItems = [];

            foreach ($cart as $id => $item) {
                $product = Product::findOrFail($id);
                
                if (!$product->is_available) {
                    throw new \Exception('Produk ' . $product->name . ' tidak tersedia.');
                }

                $itemSubtotal = $product->final_price * $item['quantity'];
                $subtotal += $itemSubtotal;

                $orderItems[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_description' => $product->description,
                    'product_image' => $product->image,
                    'price' => $product->final_price,
                    'quantity' => $item['quantity'],
                    'subtotal' => $itemSubtotal,
                ];
            }

            $taxPercentage = config('nasiasia.tax_percentage', 10);
            $tax = $subtotal * ($taxPercentage / 100);
            $deliveryFee = $this->calculateDeliveryFee($request->delivery_city);
            $total = $subtotal + $tax + $deliveryFee;

            // Create order
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'user_id' => Auth::id(),
                'status' => 'pending',
                'delivery_name' => $request->delivery_name,
                'delivery_phone' => $request->delivery_phone,
                'delivery_address' => $request->delivery_address,
                'delivery_city' => $request->delivery_city,
                'delivery_postal_code' => $request->delivery_postal_code,
                'delivery_notes' => $request->delivery_notes,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'delivery_fee' => $deliveryFee,
                'discount' => 0,
                'total' => $total,
                'scheduled_delivery' => $request->scheduled_delivery,
                'customer_notes' => $request->customer_notes,
            ]);

            // Create order items
            foreach ($orderItems as $item) {
                OrderItem::create(array_merge($item, ['order_id' => $order->id]));
                
                // Update product stock and sold count
                $product = Product::find($item['product_id']);
                if ($product->stock !== null) {
                    $product->decrement('stock', $item['quantity']);
                }
                $product->increment('sold_count', $item['quantity']);
            }

            // Create initial order tracking
            OrderTracking::create([
                'order_id' => $order->id,
                'status' => 'pending',
                'description' => 'Pesanan dibuat',
                'notes' => 'Menunggu pembayaran',
                'updated_by' => Auth::id(),
            ]);

            // Send WhatsApp notification
            $message = "Halo {$request->delivery_name},\n\n";
            $message .= "Terima kasih telah memesan di NASIASIA!\n\n";
            $message .= "No. Pesanan: {$order->order_number}\n";
            $message .= "Total: Rp " . number_format($total, 0, ',', '.') . "\n\n";
            $message .= "Silakan lakukan pembayaran untuk melanjutkan pesanan Anda.\n\n";
            $message .= "Terima kasih!";

            WhatsAppHelper::send($request->delivery_phone, $message, $order->id, 'order_confirmation');

            // Clear cart
            Session::forget('cart');

            DB::commit();

            return redirect()->route('payment.show', $order->id)->with('success', 'Pesanan berhasil dibuat! Silakan lakukan pembayaran.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function success(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        return view('customer.checkout-success', compact('order'));
    }

    private function calculateDeliveryFee($city)
    {
        $freeDeliveryCity = config('nasiasia.free_delivery_city', 'Bandung');
        
        if (stripos($city, $freeDeliveryCity) !== false) {
            return 0;
        }

        return 15000; // Default delivery fee for other cities
    }
}
