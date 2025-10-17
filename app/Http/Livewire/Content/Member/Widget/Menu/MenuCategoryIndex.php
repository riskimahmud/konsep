<?php

namespace App\Http\Livewire\Content\Member\Widget\Menu;

use App\Models\CategoryPos;
use App\Models\MenuPos;
use Livewire\Component;

class MenuCategoryIndex extends Component
{
    public $modalCategoryId = null;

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
        $this->modalCategoryId = MenuPos::find($id);
    }
    
    public function render()
    {
        $data = CategoryPos::orderBy('position', 'asc')->with('getMenu')->whereHas('getMenu', function ($query)  {
            $query->where('status', true);
        })->paginate($this->perPage);

        return view('livewire.content.member.widget.menu.menu-category-index', compact('data'));
    }
}
