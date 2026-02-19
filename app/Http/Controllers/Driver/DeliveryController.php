<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\Driver;
use App\Models\OrderTracking;
use App\Events\OrderStatusUpdated;
use App\Helpers\WhatsAppHelper;

class DeliveryController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Get all deliveries for this driver
        $deliveries = Order::where('driver_id', $user->id)
            ->with(['items', 'user'])
            ->whereIn('status', ['ready_for_pickup', 'on_delivery', 'delivered'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('driver.deliveries', compact('deliveries'));
    }

    public function show(Order $order)
    {
        // Check if this order belongs to this driver
        if ($order->driver_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $order->load(['items.product', 'user', 'tracking']);

        return view('driver.delivery-detail', compact('order'));
    }

    public function start(Order $order)
    {
        // Check if this order belongs to this driver
        if ($order->driver_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        if ($order->status !== 'ready_for_pickup') {
            return redirect()->back()->with('error', 'Pesanan tidak dapat dimulai.');
        }

        // Update order status
        $order->update([
            'status' => 'on_delivery',
            'estimated_delivery' => now()->addMinutes(30), // Default 30 minutes
        ]);

        // Create tracking record
        $tracking = OrderTracking::create([
            'order_id' => $order->id,
            'status' => 'on_delivery',
            'description' => 'Driver sedang dalam perjalanan',
            'notes' => 'Pesanan sedang diantar ke tujuan',
            'updated_by' => Auth::id(),
        ]);

        // Broadcast event
        broadcast(new OrderStatusUpdated($order, $tracking))->toOthers();

        // Send WhatsApp to customer
        $message = "Halo {$order->delivery_name},\n\n";
        $message .= "🏍️ Pesanan Anda sedang dalam perjalanan!\n\n";
        $message .= "No. Pesanan: {$order->order_number}\n";
        $message .= "Driver: " . Auth::user()->name . "\n";
        $message .= "Estimasi tiba: " . $order->estimated_delivery->format('H:i') . "\n\n";
        $message .= "Anda dapat melacak pesanan secara realtime.\n\n";
        $message .= "Terima kasih!";

        WhatsAppHelper::send($order->delivery_phone, $message, $order->id, 'delivery_started');

        return redirect()->route('driver.deliveries.show', $order->id)
            ->with('success', 'Pengiriman dimulai! Lokasi Anda akan dilacak secara realtime.');
    }

    public function complete(Request $request, Order $order)
    {
        // Check if this order belongs to this driver
        if ($order->driver_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        if ($order->status !== 'on_delivery') {
            return redirect()->back()->with('error', 'Pesanan tidak dapat diselesaikan.');
        }

        $request->validate([
            'delivery_photo' => 'nullable|image|max:2048',
            'notes' => 'nullable|string',
        ]);

        // Update order status
        $order->update([
            'status' => 'delivered',
            'actual_delivery' => now(),
        ]);

        // Create tracking record
        $tracking = OrderTracking::create([
            'order_id' => $order->id,
            'status' => 'delivered',
            'description' => 'Pesanan telah sampai',
            'notes' => $request->notes,
            'latitude' => $order->delivery_latitude,
            'longitude' => $order->delivery_longitude,
            'updated_by' => Auth::id(),
        ]);

        // Update driver status to available
        $driver = Driver::where('user_id', Auth::id())->first();
        $driver->update([
            'status' => 'available',
            'total_deliveries' => $driver->total_deliveries + 1,
        ]);

        // Broadcast event
        broadcast(new OrderStatusUpdated($order, $tracking))->toOthers();

        // Send WhatsApp to customer
        $message = "Halo {$order->delivery_name},\n\n";
        $message .= "✅ Pesanan Anda telah sampai!\n\n";
        $message .= "No. Pesanan: {$order->order_number}\n";
        $message .= "Waktu pengiriman: " . now()->format('H:i') . "\n\n";
        $message .= "Terima kasih telah memesan di NASIASIA!\n";
        $message .= "Selamat menikmati makanan Anda! 🍚\n\n";
        $message .= "Jangan lupa berikan rating dan review kami 😊";

        WhatsAppHelper::send($order->delivery_phone, $message, $order->id, 'delivery_completed');

        return redirect()->route('driver.dashboard')
            ->with('success', 'Pengiriman berhasil diselesaikan!');
    }
}
