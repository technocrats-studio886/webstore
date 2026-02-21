<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $table= "items";
    protected $fillable = [
        'name',
        'description',
        'price',
        'discount_price',
        'item_path',
        'image_path'
    ];
}
