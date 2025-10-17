<?php

namespace App\Http\Livewire\Layouts\Member;

use App\Models\Website;
use Livewire\Component;

class Navbar extends Component
{
    public function render()
    {
        $data = Website::first();
        return view('livewire.layouts.member.navbar', compact('data'));
    }
}
