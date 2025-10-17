<?php

namespace App\Http\Livewire\Content\Admin\Pos\MenuPos;

use App\Helpers\AlertHelper;
use App\Helpers\LogActivityHelper;
use App\Models\CategoryPos;
use App\Models\MenuCategoryPos;
use App\Models\MenuPos;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class MenuPosCreate extends Component
{
    use AuthorizesRequests;

    protected $listeners = [
        'index'
    ];

    /**
     * define public variable
     */
    public $title_name;
    public $price;
    public $description;
    public $category = [];

    public $failed = false;

    /**
     * return mount function
     */
    public function mount()
    {
        $this->authorize('Menu-Pos-Create');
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
     * store function
     */
    public function store()
    {
        if (empty($this->category)) {
            $this->failed = true;
            AlertHelper::alertFailed($this, 'Failed!', 'Category Belum di Pilih');
        } else {
            $this->validate(
                [
                    'title_name'  => 'required|unique:menu_pos,title',
                    'price'       => 'required',
                    'description' => 'required',
                ]
            );

            $data = MenuPos::create([
                'title'       => $this->title_name,
                'price'       => $this->price,
                'description' => $this->description,
            ]);

            foreach ($this->category as $item) {
                MenuCategoryPos::create([
                    'menu_pos_id'     => $data->id,
                    'category_pos_id' => $item,
                ]);
            }

            AlertHelper::alertSuccess($this, 'Berhasil Menyimpan', 'Data berhasil disimpan');
            LogActivityHelper::addToLog('Menu Pos Create ' . $this->title_name);
        }
    }

    public function render()
    {
        $title = "Menu Pos";
        $footer = "";

        $data = CategoryPos::orderBy('title', 'asc')->get();

        return view('livewire.content.admin.pos.menu-pos.menu-pos-create', compact('title', 'footer', 'data'));
    }
}
