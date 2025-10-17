<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpenditurePos extends Model
{
    use HasFactory, Uuid;

    protected $primaryKey   = 'id';
    public    $incrementing = false;
    protected $keyType      = 'string';

    protected $fillable = [
        'title',
        'count',
        'price',
        'total',
        'description',
        'created_at',
    ];
}
