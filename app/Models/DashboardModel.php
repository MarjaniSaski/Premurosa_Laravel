<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DashboardModel extends Model
{
    // Data dummy untuk dashboard
    public static function getDashboardData()
    {
        // Data untuk total pengguna dengan role 'buyer'
        $buyerCount = 50;

        // Data untuk total penukaran
        $ordersCount = 120;

        // Data untuk total penjualan
        $penjualanCount = 3500000;

        // Data untuk total pesanan
        $pemesananCount = 300;

        return [
            'buyerCount' => $buyerCount,
            'ordersCount' => $ordersCount,
            'penjualanCount' => $penjualanCount,
            'pemesananCount' => $pemesananCount,
        ];
    }
}
