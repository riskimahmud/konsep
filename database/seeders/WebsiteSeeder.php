<?php

namespace Database\Seeders;

use App\Models\Website;
use Illuminate\Database\Seeder;

class WebsiteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Website::create([
            'name'         => 'alfa i-tech',
            'address'      => 'Jl. alfa i-tech',
            'email'        => 'admin@alfaitech.id',
            'phone_number' => '+6282343269598',
            'about'        => '-',
            'url'          => 'www.alfaitech.id',
            'version'      => '1.1',
            'photo_url'    => '-',
            'color'        => 'warning',
            'language'     => 'id',
            'dark_mode'    => false,
        ]);
    }
}
