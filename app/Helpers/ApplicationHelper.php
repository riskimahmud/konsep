<?php

namespace App\Helpers;

use App\Models\Website;
use App\Models\BillingPos;

class ApplicationHelper
{
    public static function dark_mode()
    {
        $data = Website::first();
        return $data->dark_mode;
    }

    public static function color()
    {
        $data = Website::first();
        return $data->color;
    }

    public static function language()
    {
        $data = Website::first();
        return $data->language;
    }

    public static function company_name()
    {
        $data = Website::first();
        return $data->name;
    }

    public static function company_photo()
    {
        $data = Website::first();
        return $data->photo_url;
    }

    public static function about()
    {
        $data = Website::first();
        return $data->about;
    }

    public static function url()
    {
        $data = Website::first();
        return $data->url;
    }

    public static function version()
    {
        $data = Website::first();
        return $data->version;
    }

    public static function address()
    {
        $data = Website::first();
        return $data->address;
    }

    public static function email()
    {
        $data = Website::first();
        return $data->email;
    }

    public static function phone_number()
    {
        $data = Website::first();
        return $data->phone_number;
    }
    
    public static function title($title)
    {
        $companyName = ApplicationHelper::company_name();
        
        return "
        
            <title> $title . $companyName</title>
        
        ";
    }
    
    public static function table($orderId)
    {
        $data = BillingPos::where('order_id', $orderId)->first();
        if($data){
            return $data->dinning_table_pos_title; 
        }else{
            return 0;
        }
        
        
       
        
        
    }
}
