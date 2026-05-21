<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimeRoom extends Model
{
    protected $table = 'time_room';

    protected $fillable = [
        'time_slot'
    ];

    protected $casts = [
        'time_slot' => 'datetime:H:i'
    ];

    // Relasi ke OrderDetail
    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class);
    }
}
