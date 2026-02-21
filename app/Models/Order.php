<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    //
    protected $fillable = [
        'item_id',
        'user_id',
        'payment_receipt_path',
        'total_price',
        'status',
    ];

    public function serialOrders()
    {
        return $this->hasMany(SerialOrder::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isCompleted()
    {
        return $this->status === 'completed';
    }

    public function isCanceled()
    {
        return $this->status === 'canceled';
    }

    public function isRejected()
    {
        return $this->status === 'rejected';
    }

    
}
