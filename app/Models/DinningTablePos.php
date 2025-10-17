<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DinningTablePos extends Model
{
    use HasFactory, Uuid;

    protected $primaryKey   = 'id';
    public    $incrementing = false;
    protected $keyType      = 'string';

    protected $fillable = [
        'title', 
        'order_id', 
        'status',
    ];

    public function getStatus(){
        // ambil status online/offline
        $data = BillingPos::where('order_id', $this->order_id)->count();
        if($data > 0){
            return true;
        }else{
            return false;
        }
    }
    
    public function getOrder(){
        // ambil data yang belum di antar/order
        $data = BillingPos::where('order_id', $this->order_id)->where('menu_pos_status_order', 0)->count();
        if($data > 0){
            return true;
        }else{
            return false;
        }
    }
}
