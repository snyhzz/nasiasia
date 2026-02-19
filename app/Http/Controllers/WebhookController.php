<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Payment;
use App\Models\OrderTracking;
use Midtrans\Config;
use Midtrans\Notification;

class WebhookController extends Controller
{
    public function midtrans(Request $request)
    {
        // Set Midtrans configuration
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');

        try {
            $notification = new Notification();

            $transactionStatus = $notification->transaction_status;
            $fraudStatus = $notification->fraud_status;
            $orderNumber = $notification->order_id;

            // Find order
            $order = Order::where('order_number', $orderNumber)->firstOrFail();
            $payment = Payment::where('order_id', $order->id)->firstOrFail();

            // Handle payment status
            if ($transactionStatus == 'capture') {
                if ($fraudStatus == 'accept') {
                    $this->handleSuccessPayment($order, $payment, $notification);
                }
            } elseif ($transactionStatus == 'settlement') {
                $this->handleSuccessPayment($order, $payment, $notification);
            } elseif ($transactionStatus == 'pending') {
                $payment->update([
                    'status' => 'pending',
                    'payment_type' => $notification->payment_type,
                ]);
            } elseif ($transactionStatus == 'deny') {
                $payment->update([
                    'status' => 'failed',
                    'failure_reason' => 'Payment denied',
                ]);
            } elseif ($transactionStatus == 'expire') {
                $payment->update([
                    'status' => 'expired',
                ]);
                $order->update(['status' => 'cancelled']);
            } elseif ($transactionStatus == 'cancel') {
                $payment->update([
                    'status' => 'cancelled',
                ]);
                $order->update(['status' => 'cancelled']);
            }

            // Save Midtrans response
            $payment->update([
                'midtrans_response' => json_encode($notification),
            ]);

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            \Log::error('Midtrans webhook error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    private function handleSuccessPayment($order, $payment, $notification)
    {
        $payment->update([
            'status' => 'success',
            'payment_type' => $notification->payment_type,
            'payment_method' => $notification->payment_type,
            'paid_at' => now(),
        ]);

        // Check if payment type is VA
        if (isset($notification->va_numbers)) {
            $vaNumber = $notification->va_numbers[0];
            $payment->update([
                'bank' => $vaNumber->bank,
                'va_number' => $vaNumber->va_number,
            ]);
        }

        // Update order status
        $order->update(['status' => 'confirmed']);

        // Create tracking
        OrderTracking::create([
            'order_id' => $order->id,
            'status' => 'confirmed',
            'description' => 'Pembayaran berhasil, pesanan dikonfirmasi',
            'notes' => 'Metode pembayaran: ' . $notification->payment_type,
        ]);
    }
}
