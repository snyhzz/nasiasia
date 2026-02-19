<?php

namespace App\Helpers;

class OrderHelper
{
    /**
     * Get status badge color
     *
     * @param string $status
     * @return string
     */
    public static function getStatusBadgeColor($status)
    {
        $colors = [
            'pending' => 'bg-yellow-100 text-yellow-800',
            'confirmed' => 'bg-blue-100 text-blue-800',
            'order_received' => 'bg-purple-100 text-purple-800',
            'preparation' => 'bg-orange-100 text-orange-800',
            'quality_check' => 'bg-indigo-100 text-indigo-800',
            'packing' => 'bg-pink-100 text-pink-800',
            'ready_for_pickup' => 'bg-cyan-100 text-cyan-800',
            'on_delivery' => 'bg-blue-100 text-blue-800',
            'delivered' => 'bg-green-100 text-green-800',
            'cancelled' => 'bg-red-100 text-red-800',
            'failed' => 'bg-gray-100 text-gray-800',
        ];

        return $colors[$status] ?? 'bg-gray-100 text-gray-800';
    }

    /**
     * Get status label in Indonesian
     *
     * @param string $status
     * @return string
     */
    public static function getStatusLabel($status)
    {
        $labels = [
            'pending' => 'Menunggu Pembayaran',
            'confirmed' => 'Dikonfirmasi',
            'order_received' => 'Diterima Dapur',
            'preparation' => 'Sedang Dimasak',
            'quality_check' => 'Quality Check',
            'packing' => 'Sedang Dikemas',
            'ready_for_pickup' => 'Siap Diambil',
            'on_delivery' => 'Dalam Pengiriman',
            'delivered' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            'failed' => 'Gagal',
        ];

        return $labels[$status] ?? $status;
    }

    /**
     * Get payment status badge color
     *
     * @param string $status
     * @return string
     */
    public static function getPaymentStatusColor($status)
    {
        $colors = [
            'pending' => 'bg-yellow-100 text-yellow-800',
            'processing' => 'bg-blue-100 text-blue-800',
            'success' => 'bg-green-100 text-green-800',
            'failed' => 'bg-red-100 text-red-800',
            'expired' => 'bg-gray-100 text-gray-800',
            'cancelled' => 'bg-red-100 text-red-800',
            'refunded' => 'bg-purple-100 text-purple-800',
        ];

        return $colors[$status] ?? 'bg-gray-100 text-gray-800';
    }

    /**
     * Format currency to Indonesian Rupiah
     *
     * @param float $amount
     * @return string
     */
    public static function formatRupiah($amount)
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}
