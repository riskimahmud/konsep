<?php

namespace App\Http\Livewire\Content\Member\Barcode;

use Livewire\Component;

class BarcodeIndex extends Component
{
    public function render()
    {
        return view('livewire.content.member.barcode.barcode-index')->layout('layouts.member');
    }
}
