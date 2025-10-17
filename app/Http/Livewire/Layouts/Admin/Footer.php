<?php

namespace App\Http\Livewire\Layouts\Admin;

use App\Models\Website;
use Livewire\Component;

class Footer extends Component
{
    public function render()
    {
        $data = Website::first();
        return view('livewire.layouts.admin.footer', compact('data'));
    }
}
