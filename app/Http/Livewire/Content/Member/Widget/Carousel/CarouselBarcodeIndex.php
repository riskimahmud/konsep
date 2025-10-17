<?php

namespace App\Http\Livewire\Content\Member\Widget\Carousel;

use App\Models\BarcodePos;
use Livewire\Component;

class CarouselBarcodeIndex extends Component
{
    public function render()
    {
        $data = BarcodePos::where('status', true)->get();
        return view('livewire.content.member.widget.carousel.carousel-barcode-index', compact('data'));
    }
}
