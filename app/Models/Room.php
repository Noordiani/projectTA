<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $table = 'room';

    protected $fillable = [
    'type_room_id',
    'name',
    'price',
    'status',
    'image',
];

    // Relasi ke TypeRoom
    public function typeRoom()
    {
        return $this->belongsTo(TypeRoom::class);
    }

    // Relasi ke Order
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
