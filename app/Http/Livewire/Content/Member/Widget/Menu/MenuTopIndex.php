<?php

namespace App\Http\Livewire\Content\Member\Widget\Menu;

use App\Models\MenuPos;
use Livewire\Component;

class MenuTopIndex extends Component
{
    public $modalTopId = null;

    public $perPage = 2;

    protected $listeners = [
        'load-more' => 'loadMore'
    ];

    /**
     * return loadmore function
     */
    public function loadMore()
    {
        $this->perPage = $this->perPage + 1;
    }

    public function modalDetail($id){
        $this->modalTopId = MenuPos::find($id);
    }

    public function render()
    {
        $data = MenuPos::where('status', true)->orderBy('sold_out', 'desc')->paginate($this->perPage);
        return view('livewire.content.member.widget.menu.menu-top-index', compact('data'));
    }
}
