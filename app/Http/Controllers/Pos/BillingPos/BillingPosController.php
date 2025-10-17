<?php

namespace App\Http\Controllers\Pos\BillingPos;

use App\Http\Controllers\Controller;
use App\Models\BillingPos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class BillingPosController extends Controller
{
    public function print($orderId, $discount, $cash, $date)
    {
        //dd($date);
        $data = BillingPos::where('order_id', $orderId)->where('status', false)->get();

        if ($data->count() > 0) {
            if($date == "-0001-11-30T00:00"){
                return Redirect::back()->withErrors(['msg' => 'Tanggal transaksi belum ditentukan']);
            }else {
                $orderId     = $orderId;
                $dataBilling = BillingPos::where('order_id', $orderId)->where('status', false)->first();
                $data        = BillingPos::where('order_id', $orderId)->where('status', false)->get();
    
                $dateTransaction = $date;
                $discount        = $discount;
                $cash            = $cash;
                $subTotalCount   = 0;
                foreach ($data as $item) {
                    $subTotalCount += $item->menu_pos_count * $item->menu_pos_price;
                }
    
                return view('livewire.content.admin.pos.billing-pos.billing-pos-print', compact('orderId', 'dataBilling', 'data', 'subTotalCount', 'discount', 'cash', 'dateTransaction'));
            }
        }else{
            return Redirect::back()->withErrors(['msg' => 'Transaksi Belum Ada']);
        }
    }
}
