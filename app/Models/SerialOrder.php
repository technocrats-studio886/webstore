<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SerialOrder extends Model
{
    protected $fillable = [
        'order_id',
        'serial_number',
    ];

    public static function generateSerialNumber($type) : string
    {

        $characters = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $blocks = [];
        for ($i = 0; $i < 4; $i++) {
            $block = '';
            for ($j = 0; $j < 4; $j++) {
                $block .= $characters[random_int(0, strlen($characters) - 1)];
            }
            $blocks[] = $block;
        }

        return $type. '-' .implode('-', $blocks);
    }
}
