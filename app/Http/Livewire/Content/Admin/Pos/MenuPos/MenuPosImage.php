<?php

namespace App\Http\Livewire\Content\Admin\Pos\MenuPos;

use App\Helpers\AlertHelper;
use App\Helpers\LogActivityHelper;
use App\Models\MenuImagePos;
use App\Models\MenuPos;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;

class MenuPosImage extends Component
{
    use AuthorizesRequests;
    use WithFileUploads;

    protected $listeners = [
        'load-more' => 'loadMore',  'remove', 'index'
    ];
    /**
     * define public variable
     */
    public $perPage = 10;
    public $dataId;
    public $dataMenuId;
    public $title_menu;
    public $photo = null;
    public $status;
    public $iteration = 0;


    public $searchTerm;

    public $selectedData   = [];
    public $selectAll      = false;
    public $bulkDisabled   = true;
    public $createUpdate   = false;
    public $selectAllCheck = false;


    /**
     * return loadmore function
     */
    public function loadMore()
    {
        $this->perPage = $this->perPage + 5;
    }

    /**
     * mount or construct function
     */
    public function mount($id)
    {
        $this->authorize('Menu-Pos-Edit');

        $this->dataMenuId = $id;
    }

    /**
     * return index function
     */
    public function index()
    {
        //redirect
        if ($this->createUpdate == false) {
            $this->authorize('Menu-Pos-Destroy');

            $data = MenuImagePos::whereIn('id', $this->dataId)->get();
            foreach ($data as $item) {
                if ($item->photo_url != '-') {
                    Storage::delete('public/' . $item->photo_url);
                    Storage::delete('public/thumbnail' . $item->photo_url);
                }
                LogActivityHelper::addToLog('Menu Image Pos Destroy ');
                $item->delete();

                $this->selectedData = [];
                $this->selectAll    = false;
            }
        }

        //redirect
        $this->createUpdate = false;
        $this->photo        = null;
        $this->iteration++;
        $this->title_name   = null;
        $this->render();
    }

    /**
     * store function
     */
    public function store()
    {
        $this->authorize('Banner-Pos-Create');

        $this->validate(
            [
                'photo' => 'image|max:2048',
            ]
        );

        if (is_null($this->photo)) {
            AlertHelper::alertFailed($this, 'Upload Failed!');
            LogActivityHelper::addToLog('Menu Photo Pos Failed to upload');
        } else {
            $dataId = Str::uuid();

            MenuImagePos::create([
                'menu_pos_id' => $this->dataMenuId,
                'photo_url'   => '/pos/menu/photos/' . $dataId . '.' . $this->photo->extension(),
            ]);

            $this->photo->storeAs(
                'public/pos/menu/photos',
                $dataId . '.' . $this->photo->extension()
            );

            $thumbnail      = $this->photo;
            $thumbnailName  = $dataId . '.' . $thumbnail->extension();

            $path           = ('storage/thumbnail/pos/menu/photos/' . $thumbnailName);

            $thumbnailResize = Image::make($thumbnail->path());
            $thumbnailResize->resize(147, 147);

            $thumbnailResize->save($path);

            $this->createUpdate = true;
            AlertHelper::alertSuccess($this, 'Berhasil Menyimpan', 'Data berhasil disimpan');
            LogActivityHelper::addToLog('Menu Photos Pos Create ' . $this->title_menu);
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
            $data               = MenuImagePos::get()->pluck('id');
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
        $data = MenuImagePos::find($dataIdStatus);
        if ($data) {
            if ($data->status == false) {
                $data->update([
                    'status' => true,
                ]);
                LogActivityHelper::addToLog('Menu Photos Pos Edit Active ' . $data->name);
            } else {
                $data->update([
                    'status' => false,
                ]);
                LogActivityHelper::addToLog('Menu Photos Pos Edit Non Active ' . $data->name);
            }
        }
        $this->render();
    }

    public function render()
    {
        $title = "Menu Pos";
        $footer = "";

        $dataMenu         = MenuPos::find($this->dataMenuId);
        $this->title_menu = $dataMenu->title;

        $data             = MenuImagePos::where('menu_pos_id', $this->dataMenuId)->get();

        $this->bulkDisabled = count($this->selectedData) < 1;

        return view('livewire.content.admin.pos.menu-pos.menu-pos-image', compact('title', 'footer', 'data'));
    }

    public function remove()
    {
        AlertHelper::remove($this, 'Data Berhasil di Hapus', 'Data telah dihapus');
    }
}
