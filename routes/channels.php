<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\Order;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
*/

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// Order tracking channel
Broadcast::channel('order.{orderId}', function ($user, $orderId) {
    $order = Order::find($orderId);
    
    if (!$order) {
        return false;
    }
    
    // Customer can track their own order
    if ($user->id === $order->user_id) {
        return true;
    }
    
    // Driver can track assigned order
    if ($user->id === $order->driver_id) {
        return true;
    }
    
    // Admin can track any order
    if ($user->role === 'admin') {
        return true;
    }
    
    return false;
});

// Driver location channel
Broadcast::channel('driver.{driverId}', function ($user, $driverId) {
    // Admin can see all drivers
    if ($user->role === 'admin') {
        return true;
    }
    
    // Driver can broadcast their own location
    if ($user->id == $driverId && $user->role === 'driver') {
        return true;
    }
    
    return false;
});
