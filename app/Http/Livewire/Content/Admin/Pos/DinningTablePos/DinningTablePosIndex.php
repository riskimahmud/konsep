<?php

namespace App\Http\Livewire\Content\Admin\Pos\DinningTablePos;

use App\Helpers\AlertHelper;
use App\Helpers\LogActivityHelper;
use App\Models\DinningTablePos;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class DinningTablePosIndex extends Component
{
    use AuthorizesRequests;

    public $tableUpdate = false;
    public $title_table;
    public $dataTableId;

    public $perPage = 10;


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
        $this->authorize('Dinning-Table-Pos-Index');
    }

    /**
     * return index function
     */
    public function index()
    {
        $this->authorize('Dinning-Table-Pos-Destroy');

        $data = DinningTablePos::whereIn('id', $this->dataId)->get();
        foreach ($data as $item) {
            LogActivityHelper::addToLog('Dinning Table Pos Destroy ' . $item->title);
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
     * destroy selected function
     */
    public function allSelected($selectCheck)
    {
        $this->selectAllCheck = $selectCheck;

        if ($this->selectAllCheck) {
            $data               = DinningTablePos::get()->pluck('id');
            $this->selectedData = $data;
        } else {
            $this->selectedData = [];
        }
    }


    public function store()
    {
        if ($this->tableUpdate) {
            $this->authorize('Dinning-Table-Pos-Create');
            $this->validate(
                [
                    'title_table' => 'required|unique:dinning_table_pos,title,' . $this->dataTableId,
                ]
            );

            $data = DinningTablePos::find($this->dataTableId);

            $data->update([
                'title' => $this->title_table,
            ]);
        } else {
            $this->authorize('Dinning-Table-Pos-Edit');
            $this->validate(
                [
                    'title_table' => 'required|unique:dinning_table_pos,title',
                ]
            );

            DinningTablePos::create([
                'title' => $this->title_table,
            ]);
        }

        $this->tableUpdate = false;
        $this->title_table = null;
    }

    public function edit($dataId)
    {
        $this->authorize('Dinning-Table-Pos-Edit');
        $data = DinningTablePos::find($dataId);
        if ($data) {
            $this->tableUpdate = true;
            $this->dataTableId = $data->id;
            $this->title_table = $data->title;
        }
    }

    public function render()
    {
        $searchTerm = '%' . $this->searchTerm . '%';

        $data   = DinningTablePos::latest()->where('title', 'like', $searchTerm)->paginate($this->perPage);
        $title  = "Meja Pos";
        $footer = "Data show " . $data->count() . " of " . $data->total();

        $this->bulkDisabled = count($this->selectedData) < 1;

        return view('livewire.content.admin.pos.dinning-table-pos.dinning-table-pos-index', compact('title', 'footer','data'));
    }

    public function remove()
    {
        AlertHelper::remove($this, 'Data Berhasil di Hapus', 'Data telah dihapus');
    }
}
