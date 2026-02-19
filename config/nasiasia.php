<?php

return [
    // Business Logic
    'free_delivery_city' => env('FREE_DELIVERY_CITY', 'Bandung'),
    'minimum_order_amount' => env('MINIMUM_ORDER_AMOUNT', 50000),
    'tax_percentage' => env('TAX_PERCENTAGE', 10),
    
    // WhatsApp API
    'whatsapp_api_url' => env('WHATSAPP_API_URL', 'https://api.fonnte.com/send'),
    'whatsapp_api_token' => env('WHATSAPP_API_TOKEN'),
    
    // Google Maps API
    'google_maps_api_key' => env('GOOGLE_MAPS_API_KEY'),
    
    // Driver Location Update
    'location_update_interval' => 5, // seconds
    'minimum_speed_threshold' => 5, // km/h (below this is considered traffic jam)
];
