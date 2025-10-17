<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Website extends Model
{
    use HasFactory, Uuid;
    protected $primaryKey   = 'id';
    public    $incrementing = false;
    protected $keyType      = 'string';

    protected $fillable = [
        'name',
        'address',
        'email',
        'phone_number',
        'about',
        'url',
        'version',
        'photo_url',
        'color',
        'language',
        'dark_mode',
    ];
}
