<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TypeRoom extends Model
{
    protected $table = 'type_room';

    protected $fillable = [
        'name'
    ];

    // Relasi ke Room
    public function rooms()
    {
        return $this->hasMany(Room::class);
    }
}
