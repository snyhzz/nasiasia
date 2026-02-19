<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\Order;
use App\Models\DriverLocation;

class DriverLocationUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $order;
    public $location;
    public $eta;

    /**
     * Create a new event instance.
     */
    public function __construct(Order $order, DriverLocation $location, $eta = null)
    {
        $this->order = $order;
        $this->location = $location;
        $this->eta = $eta;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('order.' . $this->order->id),
        ];
    }

    /**
     * Get the data to broadcast.
     *
     * @return array
     */
    public function broadcastWith(): array
    {
        return [
            'order_id' => $this->order->id,
            'driver_location' => [
                'latitude' => $this->location->latitude,
                'longitude' => $this->location->longitude,
                'speed' => $this->location->speed,
                'heading' => $this->location->heading,
                'accuracy' => $this->location->accuracy,
                'timestamp' => $this->location->recorded_at->toIso8601String(),
            ],
            'eta' => $this->eta,
            'destination' => [
                'latitude' => $this->order->delivery_latitude,
                'longitude' => $this->order->delivery_longitude,
            ],
        ];
    }

    /**
     * The event's broadcast name.
     *
     * @return string
     */
    public function broadcastAs(): string
    {
        return 'driver.location.updated';
    }
}
