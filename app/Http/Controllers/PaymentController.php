<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\Payment;
use Midtrans\Config;
use Midtrans\Snap;

class PaymentController extends Controller
{
    public function __construct()
    {
        // Set Midtrans configuration
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');
    }

    public function show(Order $order)
    {
        // Check authorization
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->load(['items', 'payment']);

        // If no payment record exists, create one
        if (!$order->payment) {
            $payment = Payment::create([
                'order_id' => $order->id,
                'amount' => $order->total,
                'status' => 'pending',
            ]);
        } else {
            $payment = $order->payment;
        }

        // If payment is already success, redirect to order detail
        if ($payment->status === 'success') {
            return redirect()->route('customer.orders.show', $order->id);
        }

        // Create Midtrans transaction if not exists
        if (!$payment->transaction_id) {
            try {
                $snapToken = $this->createMidtransTransaction($order, $payment);
                $payment->update([
                    'payment_url' => $snapToken,
                    'expired_at' => now()->addHours(24),
                ]);
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Gagal membuat transaksi: ' . $e->getMessage());
            }
        }

        return view('customer.payment', compact('order', 'payment'));
    }

    private function createMidtransTransaction($order, $payment)
    {
        $params = [
            'transaction_details' => [
                'order_id' => $order->order_number,
                'gross_amount' => (int) $order->total,
            ],
            'customer_details' => [
                'first_name' => $order->delivery_name,
                'email' => $order->user->email,
                'phone' => $order->delivery_phone,
                'billing_address' => [
                    'address' => $order->delivery_address,
                    'city' => $order->delivery_city,
                    'postal_code' => $order->delivery_postal_code ?? '00000',
                ],
            ],
            'item_details' => $this->getItemDetails($order),
            'enabled_payments' => [
                'credit_card',
                'bca_va',
                'bni_va',
                'bri_va',
                'permata_va',
                'other_va',
                'gopay',
                'shopeepay',
                'qris',
            ],
            'callbacks' => [
                'finish' => route('customer.orders.show', $order->id),
            ],
        ];

        $snapToken = Snap::getSnapToken($params);

        // Save transaction ID
        $payment->update([
            'transaction_id' => $order->order_number,
        ]);

        return $snapToken;
    }

    private function getItemDetails($order)
    {
        $items = [];

        foreach ($order->items as $item) {
            $items[] = [
                'id' => $item->product_id,
                'price' => (int) $item->price,
                'quantity' => $item->quantity,
                'name' => $item->product_name,
            ];
        }

        // Add tax
        if ($order->tax > 0) {
            $items[] = [
                'id' => 'TAX',
                'price' => (int) $order->tax,
                'quantity' => 1,
                'name' => 'Pajak',
            ];
        }

        // Add delivery fee
        if ($order->delivery_fee > 0) {
            $items[] = [
                'id' => 'DELIVERY',
                'price' => (int) $order->delivery_fee,
                'quantity' => 1,
                'name' => 'Ongkos Kirim',
            ];
        }

        return $items;
    }
}
