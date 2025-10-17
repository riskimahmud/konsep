<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuPos extends Model
{
    use HasFactory, Uuid;

    protected $primaryKey   = 'id';
    public    $incrementing = false;
    protected $keyType      = 'string';

    protected $fillable = [
        'title',
        'price',
        'description',
        'sold_out',
        'status',
    ];

    public function getCategoryNames()
    {
        return $this->belongsToMany(
            CategoryPos::class,
            'menu_category_pos',
            'menu_pos_id',
            'category_pos_id',
            'id', 
            'id'
        );
    }

    public function getPhotoOne(){
        return $this->hasOne(MenuImagePos::class, 'menu_pos_id', 'id');
    }

   
}
