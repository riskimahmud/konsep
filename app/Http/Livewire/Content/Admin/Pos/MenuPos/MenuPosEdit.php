<?php

namespace App\Http\Livewire\Content\Admin\Pos\MenuPos;

use App\Helpers\AlertHelper;
use App\Helpers\LogActivityHelper;
use App\Models\CategoryPos;
use App\Models\MenuCategoryPos;
use App\Models\MenuPos;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class MenuPosEdit extends Component
{
    use AuthorizesRequests;

    protected $listeners = [
        'index'
    ];
    /**
     * define public variable
     */
    public $dataId;
    public $title_name;
    public $price;
    public $description;
    public $category = [];
    public $dataMenu;
    public $dataCategory;

    public $failed = false;

    /**
     * mount or construct function
     */
    public function mount($id)
    {
        $this->authorize('Menu-Pos-Edit');

        $this->dataMenu     = MenuPos::find($id);
        $this->dataCategory = CategoryPos::orderBy('title', 'asc')->get();

        if ($this->dataMenu) {
            $this->dataId      = $this->dataMenu->id;
            $this->title_name  = $this->dataMenu->title;
            $this->price       = $this->dataMenu->price;
            $this->description = $this->dataMenu->description;
        }

        $this->dataCategory->map(function ($item, $key) {
            return $this->category[$item->title] =  $this->dataMenu->getCategoryNames->contains($item) ? $item->id : false;
        });
    }

    /**
     * return index function
     */
    public function index()
    {
        //redirect
        if ($this->failed == false) {
            return redirect()->route('auth.pos.menu.index');
        }

        $this->failed = false;
    }

    /**
     * update function
     */
    public function update()
    {
        $countCategory = 0;
        foreach($this->category as $item){
            if($item != false){
                $countCategory += 1;
            }
        }
        $resultCategory = $countCategory;

        if ($resultCategory > 0) {
            $this->validate(
                [
                    'title_name'  => 'required|unique:menu_pos,title,' . $this->dataId,
                    'price'       => 'required',
                    'description' => 'required',
                ]
            );

            if ($this->dataId) {
                $data = MenuPos::find($this->dataId);
                if ($data) {
                    $data->update([
                        'title'       => $this->title_name,
                        'price'       => $this->price,
                        'description' => $this->description,
                    ]);

                    MenuCategoryPos::where('menu_pos_id', $this->dataId)->delete();

                    foreach ($this->category as $item) {
                        if ($item) {
                            MenuCategoryPos::create([
                                'menu_pos_id'     => $this->dataId,
                                'category_pos_id' => $item,
                            ]);
                        }
                    }

                    AlertHelper::alertSuccess($this, 'Berhasil di Perbaharui', 'Data berhasil diperbaharui');
                    LogActivityHelper::addToLog('Menu Pos Edit ' . $data->title . ' to ' . $this->title_name);
                }
            }
        } else {
            $this->failed = true;
            AlertHelper::alertFailed($this, 'Failed!', 'Category Belum di Pilih');
        }
    }

    public function render()
    {
        $title = "Menu Pos";
        $footer = "";

        $data = CategoryPos::orderBy('title', 'asc')->get();

        return view('livewire.content.admin.pos.menu-pos.menu-pos-edit', compact('title', 'footer', 'data'));
    }
}
