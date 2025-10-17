<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BillingPos extends Model
{
    use HasFactory, Uuid;

    protected $primaryKey   = 'id';
    public    $incrementing = false;
    protected $keyType      = 'string';

    protected $fillable = [
        'order_id',
        'dinning_table_pos_title',
        'menu_pos_id',
        'menu_pos_title',
        'menu_pos_count',
        'menu_pos_price',
        'menu_pos_status_order',
        'status',
    ];
}
