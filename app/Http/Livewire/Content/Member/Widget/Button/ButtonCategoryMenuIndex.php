<?php

namespace App\Http\Livewire\Content\Member\Widget\Button;

use App\Models\CategoryPos;
use Livewire\Component;

class ButtonCategoryMenuIndex extends Component
{
    public function render()
    {
        $data = CategoryPos::orderBy('position', 'asc')->get();
        return view('livewire.content.member.widget.button.button-category-menu-index', compact('data'));
    }
}
