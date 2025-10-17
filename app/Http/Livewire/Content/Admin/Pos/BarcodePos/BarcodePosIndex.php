<?php

namespace App\Http\Livewire\Content\Admin\Pos\BarcodePos;

use App\Helpers\AlertHelper;
use App\Helpers\LogActivityHelper;
use App\Models\BarcodePos;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Intervention\Image\Facades\Image;

class BarcodePosIndex extends Component
{
    use AuthorizesRequests;
    use WithFileUploads;

    public $perPage = 10;
    public $dataId;
    public $title_name;
    public $link;
    public $photo = null;
    public $iteration = 0;

    protected $listeners = [
        'load-more' => 'loadMore',  'remove', 'index'
    ];
    public $searchTerm;

    public $selectedData   = [];
    public $selectAll      = false;
    public $bulkDisabled   = true;
    public $createUpdate   = false;
    public $statusUpdate   = false;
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
        $this->authorize('Banner-Barcode-Pos-Index');
    }

    /**
     * return index function
     */
    public function index()
    {

        if ($this->createUpdate == false) {
            $this->authorize('Banner-Barcode-Pos-Destroy');

            $data = BarcodePos::whereIn('id', $this->dataId)->get();
            foreach ($data as $item) {
                if ($item->photo_url != '-') {
                    Storage::delete('public/' . $item->photo_url);
                    Storage::delete('public/thumbnail' . $item->photo_url);
                }
                LogActivityHelper::addToLog('Barcode Pos Destroy ' . $item->name);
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
        $this->link = null;
        $this->statusUpdate = false;
        $this->render();
    }

    /**
     * store function
     */
    public function store()
    {
        if ($this->statusUpdate) {
            $this->authorize('Banner-Barcode-Pos-Edit');

            $data = BarcodePos::find($this->dataId);

            if ($data) {
                $data->update([
                    'title' => $this->title_name,
                    'link'  => $this->link,
                ]);


                if ($this->photo) {
                    $this->validate(
                        [
                            'title_name' => 'required|unique:barcode_pos,title,' . $this->dataId,
                            'photo'      => 'image|max:2048',
                        ]
                    );

                    $data->update([
                        'photo_url' => '/pos/barcode/photos/' . $data->id . '.' . $this->photo->extension(),
                    ]);

                    $this->photo->storeAs(
                        'public/pos/barcode/photos',
                        $data->id . '.' . $this->photo->extension()
                    );

                    $thumbnail      = $this->photo;
                    $thumbnailName  = $data->id . '.' . $thumbnail->extension();

                    $path           = ('storage/thumbnail/pos/barcode/photos/' . $thumbnailName);

                    $thumbnailResize = Image::make($thumbnail->path());
                    $thumbnailResize->resize(null, 3508);

                    $thumbnailResize->save($path);
                }

                $this->createUpdate = true;
                AlertHelper::alertSuccess($this, 'Berhasil Di Update', 'Data berhasil disimpan');
                LogActivityHelper::addToLog('Barcode Pos Edit ' . $this->title_name);
            }
        } else {
            $this->authorize('Banner-Barcode-Pos-Create');

            $this->validate(
                [
                    'title_name' => 'required|unique:banner_pos,title',
                    'photo'      => 'image|max:2048',
                ]
            );

            BarcodePos::create([
                'title' => $this->title_name,
                'link'  => $this->link,
            ]);

            $data = BarcodePos::where('title', $this->title_name)->first();

            if ($data) {
                if (is_null($this->photo)) {
                    AlertHelper::alertFailed($this, 'Upload Failed!');
                    LogActivityHelper::addToLog('Barcode Photo Pos Failed to upload');
                } else {
                    $data->update([
                        'photo_url' => '/pos/barcode/photos/' . $data->id . '.' . $this->photo->extension(),
                    ]);

                    $this->photo->storeAs(
                        'public/pos/barcode/photos',
                        $data->id . '.' . $this->photo->extension()
                    );

                    $thumbnail      = $this->photo;
                    $thumbnailName  = $data->id . '.' . $thumbnail->extension();

                    $path           = ('storage/thumbnail/pos/barcode/photos/' . $thumbnailName);

                    $thumbnailResize = Image::make($thumbnail->path());
                    $thumbnailResize->resize(null, 3508);

                    $thumbnailResize->save($path);

                    $this->createUpdate = true;
                    AlertHelper::alertSuccess($this, 'Berhasil Menyimpan', 'Data berhasil disimpan');
                    LogActivityHelper::addToLog('Barcode Pos Create ' . $this->title_name);
                }
            }
        }
    }

    public function edit($dataIdUpdate)
    {
        $this->statusUpdate = true;

        $data = BarcodePos::find($dataIdUpdate);

        if ($data) {
            $this->dataId     = $data->id;
            $this->title_name = $data->title;
            $this->link       = $data->link;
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
            $data               = BarcodePos::get()->pluck('id');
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
        $data = BarcodePos::find($dataIdStatus);
        if ($data) {
            if ($data->status == false) {
                $data->update([
                    'status' => true,
                ]);
                LogActivityHelper::addToLog('Banner Pos Edit Active ' . $data->name);
            } else {
                $data->update([
                    'status' => false,
                ]);
                LogActivityHelper::addToLog('Banner Pos Edit Non Active ' . $data->name);
            }
        }
        $this->render();
    }



    public function render()
    {
        $searchTerm = '%' . $this->searchTerm . '%';

        $data   = BarcodePos::latest()->where('title', 'like', $searchTerm)->paginate($this->perPage);
        $title  = "Barcode Pos";
        $footer = "Data show " . $data->count() . " of " . $data->total();

        $this->bulkDisabled = count($this->selectedData) < 1;

        return view('livewire.content.admin.pos.banner-barcode-pos.banner-barcode-pos-index', compact('title', 'footer', 'data'));
    }

    public function remove()
    {
        AlertHelper::remove($this, 'Data Berhasil di Hapus', 'Data telah dihapus');
    }
}
