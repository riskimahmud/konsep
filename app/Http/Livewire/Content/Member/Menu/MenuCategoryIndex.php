<?php

namespace App\Http\Livewire\Content\Member\Menu;

use App\Models\CategoryPos;
use App\Models\MenuCategoryPos;
use App\Models\MenuPos;
use Livewire\Component;

class MenuCategoryIndex extends Component
{
    public $dataSlug;
    public $categoryId;
    public $title = 'All';
    public $modalCategoryId = null;

    public $perPage = 2;

    protected $listeners = [
        'load-more' => 'loadMore'
    ];

    public $searchTerm;

    /**
     * return loadmore function
     */
    public function loadMore()
    {
        $this->perPage = $this->perPage + 1;
    }

    public function mount($id)
    {
        $this->dataSlug   = $id;
        $this->categoryId = $this->dataSlug;
    }

    public function modalDetail($id){
        $this->modalCategoryId = MenuPos::find($id);
    }

    public function render()
    {
        $searchTerm = '%' . $this->searchTerm . '%';

        if ($this->categoryId == 'All') {
            $data        = MenuPos::where('status', true)->orderBy('sold_out', 'desc')->where('title', 'like', $searchTerm)->paginate($this->perPage);
            $this->title = 'All';
        } else {
            $dataCategoryId   = CategoryPos::where('slug', $this->categoryId)->first();
            $data = MenuCategoryPos::where('category_pos_id', $dataCategoryId->id)->with('getMenu')->whereHas('getMenu', function ($query) use ($searchTerm) {
                $query->where('status', true)->where('title', 'like', $searchTerm);
            })->paginate($this->perPage);
            $this->title = $dataCategoryId->title;
        }

        $dataCategory = CategoryPos::get();

        return view('livewire.content.member.menu.menu-category-index', compact('data', 'dataCategory'))->layout('layouts.member');
    }
}
