<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Driver;
use App\Models\OrderTracking;
use App\Events\OrderStatusUpdated;
use App\Helpers\WhatsAppHelper;
use Illuminate\Support\Facades\Auth;

class OrderManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'driver', 'items']);

        // Filter by status
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->has('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('order_number', 'like', '%' . $request->search . '%')
                  ->orWhereHas('user', function ($q2) use ($request) {
                      $q2->where('name', 'like', '%' . $request->search . '%');
                  });
            });
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'driver.driverProfile', 'items.product', 'payment', 'tracking']);
        $availableDrivers = Driver::where('status', 'available')
            ->where('is_active', true)
            ->with('user')
            ->get();

        return view('admin.orders.show', compact('order', 'availableDrivers'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:confirmed,order_received,preparation,quality_check,packing,ready_for_pickup,cancelled',
            'notes' => 'nullable|string',
        ]);

        $oldStatus = $order->status;
        $newStatus = $request->status;

        // Update order status
        $order->update(['status' => $newStatus]);

        // Create tracking record
        $tracking = OrderTracking::create([
            'order_id' => $order->id,
            'status' => $newStatus,
            'description' => $this->getStatusDescription($newStatus),
            'notes' => $request->notes,
            'updated_by' => Auth::id(),
        ]);

        // Broadcast event
        broadcast(new OrderStatusUpdated($order, $tracking))->toOthers();

        // Send WhatsApp notification
        $message = $this->generateWhatsAppMessage($order, $newStatus);
        WhatsAppHelper::send($order->delivery_phone, $message, $order->id, 'status_update');

        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui!');
    }

    public function assignDriver(Request $request, Order $order)
    {
        $request->validate([
            'driver_id' => 'required|exists:users,id',
        ]);

        $driver = Driver::where('user_id', $request->driver_id)->firstOrFail();

        // Update order
        $order->update([
            'driver_id' => $request->driver_id,
            'status' => 'ready_for_pickup',
        ]);

        // Update driver status
        $driver->update(['status' => 'busy']);

        // Create tracking record
        OrderTracking::create([
            'order_id' => $order->id,
            'status' => 'ready_for_pickup',
            'description' => 'Driver telah ditugaskan',
            'notes' => 'Driver: ' . $driver->user->name,
            'updated_by' => Auth::id(),
        ]);

        // Send WhatsApp to driver
        $message = "Halo {$driver->user->name},\n\n";
        $message .= "Anda mendapat pesanan baru!\n\n";
        $message .= "No. Pesanan: {$order->order_number}\n";
        $message .= "Alamat: {$order->delivery_address}\n";
        $message .= "Silakan ambil pesanan dan mulai pengiriman.\n\n";
        $message .= "Terima kasih!";

        WhatsAppHelper::send($driver->user->phone, $message, $order->id, 'driver_assignment');

        return redirect()->back()->with('success', 'Driver berhasil ditugaskan!');
    }

    private function getStatusDescription($status)
    {
        $descriptions = [
            'confirmed' => 'Pesanan dikonfirmasi',
            'order_received' => 'Pesanan diterima dapur',
            'preparation' => 'Sedang dimasak',
            'quality_check' => 'Quality check',
            'packing' => 'Sedang dikemas',
            'ready_for_pickup' => 'Siap untuk diambil driver',
            'cancelled' => 'Pesanan dibatalkan',
        ];

        return $descriptions[$status] ?? 'Status diperbarui';
    }

    private function generateWhatsAppMessage($order, $status)
    {
        $message = "Halo {$order->delivery_name},\n\n";
        $message .= "Update pesanan Anda:\n";
        $message .= "No. Pesanan: {$order->order_number}\n\n";

        switch ($status) {
            case 'confirmed':
                $message .= "✅ Pesanan Anda telah dikonfirmasi dan akan segera diproses.\n";
                break;
            case 'preparation':
                $message .= "👨‍🍳 Pesanan Anda sedang dimasak dengan penuh kasih sayang.\n";
                break;
            case 'quality_check':
                $message .= "🔍 Kami sedang memastikan kualitas pesanan Anda sempurna.\n";
                break;
            case 'packing':
                $message .= "📦 Pesanan Anda sedang dikemas dengan rapi.\n";
                break;
            case 'ready_for_pickup':
                $message .= "🏍️ Driver sedang menuju lokasi Anda. Pesanan akan segera sampai!\n";
                break;
            case 'cancelled':
                $message .= "❌ Maaf, pesanan Anda dibatalkan.\n";
                break;
        }

        $message .= "\nTerima kasih telah memesan di NASIASIA!";

        return $message;
    }
}
