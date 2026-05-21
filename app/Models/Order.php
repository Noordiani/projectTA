<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'order';
//ini fillable tabel yang lama
 //   protected $fillable = [
//'user_id',
 //       'room_id',
  //      'date',
  //      'total_price',
  //      'status',
  //      'file'
  //  ];
// karena ada tabel yang tidak sesuai pada blade walkin maka tambahakan ini
    protected $fillable = [
    'user_id',
    'room_id',
    'date',
    'total_price',
    'status',
    'file',
    'customer_name',
    'customer_phone',
];

    protected $casts = [
        'date' => 'date'
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Room
    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    // Relasi ke OrderDetail
    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class);
    }
}
