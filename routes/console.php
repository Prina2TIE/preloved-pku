<?php

use Illuminate\Support\Facades\Schedule;

// Lepas kembali barang yang dipesan tapi tidak dibayar / tidak dikonfirmasi tepat waktu.
Schedule::command('orders:release-expired')->everyTenMinutes();
