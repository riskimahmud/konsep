<?php

namespace App\Http\Livewire\Content\Member\Widget\Carousel;

use App\Models\BannerPos;
use Livewire\Component;

class CarouselIndex extends Component
{
    public function render()
    {
        $data = BannerPos::where('status', true)->get();
        return view('livewire.content.member.widget.carousel.carousel-index', compact('data'));
    }
}
