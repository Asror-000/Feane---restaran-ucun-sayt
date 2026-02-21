<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\TableReservation;
use Carbon\Carbon;

class DeleteExpiredReservations extends Command
{
    protected $signature = 'reservations:cleanup';
    protected $description = 'Expired reservationsni avtomatik o‘chiradi';

    public function handle()
    {
        $deleted = TableReservation::where('end_at', '<', now())->delete();
        $this->info("{$deleted} expired reservation(s) deleted.");
    }
}
