<?php

namespace App\Http\Livewire\Content\Admin\Account\User\Billing;

use App\Helpers\AlertHelper;
use App\Helpers\LogActivityHelper;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class BillingIndex extends Component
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
        $this->authorize('User-Billing-Index');
    }

    /**
     * return index function
     */
    public function index()
    {
        $this->authorize('User-Billing-Destroy');

        $data = User::whereIn('id', $this->dataId)->get();
        foreach ($data as $item) {
            if ($item->photo_url != '-') {
                Storage::delete('public/' . $data->photo_url);
            }
            LogActivityHelper::addToLog('User Billing Destroy ' . $item->name);
            $item->delete();

            $this->selectedData = [];
            $this->selectAll    = false;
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
     * status function
     */
    public function status($dataIdStatus)
    {
        $data = User::find($dataIdStatus);
        if ($data) {
            if ($data->status == false) {
                $data->update([
                    'status' => true,
                ]);
                LogActivityHelper::addToLog('Status User Edit Active ' . $data->name);
            } else {
                $data->update([
                    'status' => false,
                ]);
                LogActivityHelper::addToLog('Status User Edit Non Active ' . $data->name);
            }
        }
        $this->render();
    }

    public function render()
    {
        $searchTerm = '%' . $this->searchTerm . '%';

        $data   = User::role(['Billing'])->latest()->where('name', 'like', $searchTerm)->paginate($this->perPage);
        // $data   = User::role(['Billing'])->latest()->paginate($this->perPage);
        // $data = "";
      
        $title  = "User Billing";
        $footer = "Data show " . $data->count() . " of " . $data->total();
        // $footer = "Data show";

        $this->bulkDisabled = count($this->selectedData) < 1;

        return view('livewire.content.admin.account.user.billing.billing-index', compact('title', 'footer', 'data'));
    }


    public function remove(){
        AlertHelper::remove($this, 'Data Berhasil di Hapus', 'Data telah dihapus');
    }
}
