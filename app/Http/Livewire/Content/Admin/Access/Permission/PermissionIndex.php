<?php

namespace App\Http\Livewire\Content\Admin\Access\Permission;

use App\Helpers\AlertHelper;
use App\Helpers\LogActivityHelper;
use App\Models\Permission;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class PermissionIndex extends Component
{
    use AuthorizesRequests;
    
    public $perPage = 10;
    public $dataId;

    protected $listeners = [
        'load-more' => 'loadMore',  'remove', 'index'
    ];
    public $searchTerm;

    public $selectedData = [];
    public $selectAll    = true;
    public $bulkDisabled = true;


    public function loadMore()
    {
        $this->perPage = $this->perPage + 5;
    }

    /**
     * return mount function
     */
    public function mount()
    {
        $this->authorize('Permission-Index');
    }

    /**
     * return index function
     */
    public function index()
    {
        $this->authorize('Permission-Destroy');

        $data = Permission::whereIn('id', $this->dataId)->get();
        foreach ($data as $item) {
            LogActivityHelper::addToLog('Permission Destroy '.$item->name);
            $item->delete();

            $this->selectedData = [];
            $this->selectAll = false;
        }
        //redirect
        return redirect()->route('auth.access.permission.index');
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


    public function render()
    {
        $title      = "Access Permission";
        $footer     = "";
        $searchTerm = '%' . $this->searchTerm . '%';

        $data = Permission::orderBy('name', 'asc')->where('name', 'like', $searchTerm)->paginate($this->perPage);

        $this->bulkDisabled = count($this->selectedData) < 1;
        // $this->selectAll = $this->bulkDisabled;

        return view('livewire.content.admin.access.permission.permission-index', compact('title', 'footer', 'data'));
    }

    public function remove(){
        AlertHelper::remove($this, 'Data Berhasil di Hapus', 'Data telah dihapus');
    }
}
