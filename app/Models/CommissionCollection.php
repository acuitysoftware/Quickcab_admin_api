<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommissionCollection extends Model
{
    use HasFactory;

    protected $fillable = [
        'driver_id',
        'from_date',
        'to_date',
        'total_fare_amount',
        'commission_amount',
        'paid_amount',
        'pending_amount',
        'date',
        'active'
    ];
    public function driver()
    {
        return $this->belongsTo(User::class,'driver_id');
    }
}
