<?php

namespace App\Http\Livewire\Content\Admin\System\LogActivity\LogUser;

use App\Helpers\AlertHelper;
use App\Helpers\LogActivityHelper;
use App\Models\LogActivity as ModelsLogActivity;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class LogUserIndex extends Component
{
    use AuthorizesRequests;

    public $perPage = 10;
    public $dataId;
    public $stasus = [];


    protected $listeners = [
        'load-more' => 'loadMore',  'remove', 'index'
    ];
    public $searchTerm;

    public $selectedData = [];
    public $selectAll    = false;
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
        $this->authorize('Log-User-Index');
    }

    /**
     * return index function
     */
    public function index()
    {
        $this->authorize('Log-User-Destroy');

        if ($this->dataId != 'All') {
            $data = ModelsLogActivity::whereIn('id', $this->dataId)->get();
            foreach ($data as $item) {
                LogActivityHelper::addToLog('Log User Destroy ' . $item->subject);
                $item->delete();

                $this->selectedData = [];
                $this->selectAll    = false;
            }
        } else {
            $data = ModelsLogActivity::truncate();
            LogActivityHelper::addToLog('Log User Destroy All');
        }

        //redirect
        $this->render();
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
     * destroy All function
     */
    public function destroyAll()
    {
        AlertHelper::alertConfirm($this, 'Apakah Kamu Yakin?', 'Data akan dihapus permanen');
        $this->dataId = 'All';
    }

    public function render()
    {
        $searchTerm = '%' . $this->searchTerm . '%';

        $data   = ModelsLogActivity::latest()->where('subject', 'like', $searchTerm)->paginate($this->perPage);
        $title  = "Log User";
        $footer = "Data show " . $data->count() . " of " . $data->total();

        $this->bulkDisabled = count($this->selectedData) < 1;

        return view('livewire.content.admin.system.log-activity.log-user.log-user-index', compact('title', 'footer', 'data'));
    }

    public function remove(){
        AlertHelper::remove($this, 'Data Berhasil di Hapus', 'Data telah dihapus');
    }
}
