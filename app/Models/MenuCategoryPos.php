<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuCategoryPos extends Model
{
    use HasFactory, Uuid;

    protected $primaryKey   = 'id';
    public    $incrementing = false;
    protected $keyType      = 'string';

    protected $fillable = [
        'menu_pos_id',
        'category_pos_id'
    ];

    public function getMenu(){
        return $this->belongsTo(MenuPos::class, 'menu_pos_id');
        // return $this->belongsToMany(MenuPos::class, 'menu_category_pos', 'category_pos_id','menu_pos_id', 'id', 'id');
    }
}
