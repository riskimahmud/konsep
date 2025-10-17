<?php

namespace App\Http\Livewire\Content\Admin\Pos\MenuPos;

use App\Helpers\AlertHelper;
use App\Helpers\LogActivityHelper;
use App\Models\CategoryPos;
use App\Models\MenuImagePos;
use App\Models\MenuPos;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;
use Livewire\WithFileUploads;

class MenuPosIndex extends Component
{
    use AuthorizesRequests;
    use WithFileUploads;

    public $categoryUpdate = false;
    public $title_category;
    public $position_category = 1;
    public $photo_category;
    public $dataCategoryId;
    public $iteration = 0;

    public $perPage = 10;
    public $dataId;
    public $stasus = [];


    protected $listeners = [
        'load-more' => 'loadMore',  'remove', 'index'
    ];
    public $searchTerm;

    public $selectedData   = [];
    public $selectAll      = false;
    public $bulkDisabled   = true;
    public $selectAllCheck = false;

    /**
     * return loadmore function
     */
    public function loadMore()
    {
        $this->perPage = $this->perPage + 5;
    }

    /**
     * return mount function
     */
    public function mount()
    {
        $this->authorize('Menu-Pos-Index');
    }

    /**
     * return index function
     */
    public function index()
    {
        $this->authorize('Menu-Pos-Destroy');

        $data = MenuPos::whereIn('id', $this->dataId)->get();
        foreach ($data as $item) {
            $dataImage = MenuImagePos::where('menu_pos_id', $item->id)->get();
            foreach ($dataImage as $itemImage) {
                Storage::delete('public/' . $itemImage->photo_url);
                Storage::delete('public/thumbnail' . $itemImage->photo_url);
            }

            LogActivityHelper::addToLog('Menu Pos Destroy ' . $item->name);
            $item->delete();

            $this->selectedData = [];
            $this->selectAll    = false;
        }

        //redirect
        $this->render();
    }

    public function createMenu()
    {
        $this->authorize('Menu-Pos-Create');
        $data = CategoryPos::count();

        if ($data > 0) {
            return redirect(route('auth.pos.menu.create'));
        } else {
            AlertHelper::alertInfo($this, 'Failed', 'Category Menu Belum Ada');
        }
    }

    /**
     * destroy function
     */
    public function destroy($dataIdDestroy)
    {
        AlertHelper::alertConfirm($this, 'Apakah Kamu Yakin?', 'Data akan dihapus permanen');
        $this->dataId = [$dataIdDestroy];
    }

    /**
     * destroy selected function
     */
    public function destroySelected()
    {
        AlertHelper::alertConfirm($this, 'Apakah Kamu Yakin?', 'Data akan dihapus permanen');
        $this->dataId = $this->selectedData;
    }

    /**
     * destroy selected function
     */
    public function allSelected($selectCheck)
    {
        $this->selectAllCheck = $selectCheck;

        if ($this->selectAllCheck) {
            $data               = MenuPos::get()->pluck('id');
            $this->selectedData = $data;
        } else {
            $this->selectedData = [];
        }
    }

    /**
     * status function
     */
    public function status($dataIdStatus)
    {
        $data = MenuPos::find($dataIdStatus);
        if ($data) {
            if ($data->status == false) {
                $data->update([
                    'status' => true,
                ]);
                LogActivityHelper::addToLog('Status Menu Pos Active ' . $data->name);
            } else {
                $data->update([
                    'status' => false,
                ]);
                LogActivityHelper::addToLog('Status Menu Pos Non Active ' . $data->name);
            }
        }
        $this->render();
    }


    public function storeCategory()
    {
        if ($this->categoryUpdate) {
            $this->authorize('Category-Pos-Create');
            $this->validate(
                [
                    'title_category'    => 'required|unique:category_pos,title,' . $this->dataCategoryId,
                    'position_category' => 'required',
                ]
            );

            if ($this->photo_category) {
                $this->validate(
                    [
                        'photo_category' => 'image|max:1048',
                    ]
                );
            }

            $data = CategoryPos::find($this->dataCategoryId);

            $data->update([
                'title'    => $this->title_category,
                'slug'     => Str::slug($this->title_category),
                'position' => $this->position_category,
            ]);

            if ($this->photo_category) {
                $data->update([
                    'photo_url' => '/pos/category/photos/' . $data->id . '.' . $this->photo_category->extension(),
                ]);

                $this->photo_category->storeAs(
                    'public/pos/category/photos',
                    $data->id . '.' . $this->photo_category->extension()
                );

                $thumbnail      = $this->photo_category;
                $thumbnailName  = $data->id . '.' . $thumbnail->extension();

                $path           = ('storage/thumbnail/pos/category/photos/' . $thumbnailName);

                $thumbnailResize = Image::make($thumbnail->path());
                $thumbnailResize->resize(40, 40);

                $thumbnailResize->save($path);
            }
        } else {
            $this->authorize('Category-Pos-Edit');
            $this->validate(
                [
                    'title_category'    => 'required|unique:category_pos,title',
                    'position_category' => 'required',
                    'photo_category'    => 'image|max:1048',
                ]
            );

            $dataId = Str::uuid();

            CategoryPos::create([
                'id'        => $dataId,
                'title'     => $this->title_category,
                'slug'      => Str::slug($this->title_category),
                'position'  => $this->position_category,
                'photo_url' => '/pos/category/photos/' . $dataId . '.' . $this->photo_category->extension(),
            ]);

            $this->photo_category->storeAs(
                'public/pos/category/photos',
                $dataId . '.' . $this->photo_category->extension()
            );

            $thumbnail      = $this->photo_category;
            $thumbnailName  = $dataId . '.' . $thumbnail->extension();

            $path           = ('storage/thumbnail/pos/category/photos/' . $thumbnailName);

            $thumbnailResize = Image::make($thumbnail->path());
            $thumbnailResize->resize(40, 40);

            $thumbnailResize->save($path);
        }

        $this->categoryUpdate    = false;
        $this->title_category    = null;
        $this->position_category = 1;
        $this->photo_category    = null;
        $this->iteration++;
    }

    public function editCategory($dataId)
    {
        $this->authorize('Category-Pos-Edit');
        $data = CategoryPos::find($dataId);
        if ($data) {
            $this->categoryUpdate    = true;
            $this->dataCategoryId    = $data->id;
            $this->title_category    = $data->title;
            $this->position_category = $data->position;
        }
    }

    public function destroyCategory($dataId)
    {
        $this->authorize('Category-Pos-Destroy');
        $data = CategoryPos::find($dataId);
        if ($data) {
            Storage::delete('public/' . $data->photo_url);
            Storage::delete('public/thumbnail' . $data->photo_url);
            $data->delete();
        }
    }

    public function render()
    {
        $searchTerm = '%' . $this->searchTerm . '%';

        $data   = MenuPos::latest()->where('title', 'like', $searchTerm)->paginate($this->perPage);
        $title  = "Menu Pos";
        $footer = "Data show " . $data->count() . " of " . $data->total();

        $this->bulkDisabled = count($this->selectedData) < 1;

        $dataCategory = CategoryPos::orderBy('position', 'asc')->get();
        return view('livewire.content.admin.pos.menu-pos.menu-pos-index', compact('title', 'footer', 'dataCategory', 'data'));
    }

    public function remove()
    {
        AlertHelper::remove($this, 'Data Berhasil di Hapus', 'Data telah dihapus');
    }
}
