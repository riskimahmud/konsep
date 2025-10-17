<?php

namespace App\Http\Livewire\Content\Admin\Access\Role;

use App\Helpers\AlertHelper;
use App\Helpers\LogActivity;
use App\Helpers\LogActivityHelper;
use App\Models\Role;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class RoleIndex extends Component
{
    use AuthorizesRequests;
    
    public $perPage = 10;
    public $dataId;
    protected $listeners = [
        'load-more' => 'loadMore',  'remove', 'index'
    ];
    public $searchTerm;

    public $selectedData = [];
    public $selectAll = false;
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
        $this->authorize('Role-Index');
    }

    /**
     * return index function
     */
    public function index()
    {
        $this->authorize('Role-Destroy');

        $data = Role::whereIn('id', $this->dataId)->get();
        foreach ($data as $item) {
            LogActivityHelper::addToLog('Role Destroy '.$item->name);
            $item->delete();

            $this->selectedData = [];
            $this->selectAll = false;

        }
        //redirect
        return redirect()->route('auth.access.role.index');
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
        $title      = "Access Role";
        $footer     = "Don't remove Role Admin";
        $searchTerm = '%' . $this->searchTerm . '%';

        $data = Role::latest()->where('name', 'like', $searchTerm)->paginate($this->perPage);

        $this->bulkDisabled = count($this->selectedData) < 1;

        return view('livewire.content.admin.access.role.role-index', compact('title', 'footer', 'data'));
    }

    /**
     * Write code on Method
     *
     * @return response()
     */
    public function alertConfirm()
    {
        $this->dispatchBrowserEvent('swal:confirm', [
                'type' => 'warning',
                'message' => 'Are you sure?',
                'text' => 'If deleted, you will not be able to recover this imaginary file!'
            ]);
    }

    public function remove(){
        AlertHelper::remove($this, 'Data Berhasil di Hapus', 'Data telah dihapus');
    }
}
