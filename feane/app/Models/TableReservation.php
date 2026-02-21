<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class TableReservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'table_id','date','start_time','end_time','name','phone','end_at','email'
    ];

protected $casts = [
    'date' => 'date',        // Laravel avtomatik Carbon obyekti qiladi
    'start_time' => 'datetime:H:i',  // agar kerak bo‘lsa
    'end_time'   => 'datetime:H:i',
    'end_at'     => 'datetime',
];


    public function table()
    {
        return $this->belongsTo(DiningTable::class);
    }

    // ✅ TO‘G‘RI FUNKSIYA
public function isExpired(): bool
    {
        return $this->end_at && now()->greaterThan($this->end_at);
    }


    
}

