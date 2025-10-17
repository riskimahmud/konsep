<?php

namespace App\Http\Livewire\Layouts\Admin;

use App\Models\Website;
use Livewire\Component;

class Sidebar extends Component
{
    public function render()
    {
        $data = Website::first();
        return view('livewire.layouts.admin.sidebar', compact('data'));
    }
}
