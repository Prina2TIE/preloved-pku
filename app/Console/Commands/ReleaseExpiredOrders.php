<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;

class ReleaseExpiredOrders extends Command
{
    protected $signature = 'orders:release-expired';
    protected $description = 'Batalkan pesanan yang kedaluwarsa dan kembalikan barang ke etalase';

    public function handle(): int
    {
        $n = Order::releaseExpired();
        $this->info("$n pesanan dibatalkan.");
        return self::SUCCESS;
    }
}
