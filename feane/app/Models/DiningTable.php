<?php

// app/Models/DiningTable.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiningTable extends Model
{
    protected $table = 'tables';

    protected $fillable = [
        'capacity',
        'quantity'
    ];

    public function reservations()
    {
        return $this->hasMany(TableReservation::class, 'table_id');
    }
}

