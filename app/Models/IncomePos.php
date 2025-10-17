<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncomePos extends Model
{
    use HasFactory, Uuid;

    protected $primaryKey   = 'id';
    public    $incrementing = false;
    protected $keyType      = 'string';

    protected $fillable = [
        'user_id',
        'order_id',
        'subtotal',
        'discount',
        'total',
        'status',
        'created_at',
        'updated_at',
    ];
}
