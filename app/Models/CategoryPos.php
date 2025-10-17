<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoryPos extends Model
{
    use HasFactory, Uuid;

    protected $primaryKey   = 'id';
    public    $incrementing = false;
    protected $keyType      = 'string';

    // public $perPage = 2;

    protected $fillable = [
        'id',
        'title',
        'slug',
        'position',
        'photo_url',
    ];

    public function getMenu(){
        // return $this->hasMany(MenuCategoryPos::class, 'category_pos_id', 'id');
        return $this->belongsToMany(MenuPos::class, 'menu_category_pos', 'category_pos_id','menu_pos_id', 'id', 'id');
    }
}
