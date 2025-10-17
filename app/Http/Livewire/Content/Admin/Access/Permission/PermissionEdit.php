<?php

namespace App\Http\Livewire\Content\Admin\Access\Permission;

use App\Helpers\AlertHelper;
use App\Helpers\LogActivityHelper;
use App\Models\Permission;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class PermissionEdit extends Component
{
    use AuthorizesRequests;

    protected $listeners = [
        'index'
    ];
    /**
     * define public variable
     */
    public $dataId;
    public $name;

    /**
     * mount or construct function
     */
    public function mount($id)
    {
        $this->authorize('Permission-Edit');

        $data = Permission::find($id);

        if ($data) {
            $this->dataId       = $data->id;
            $this->name         = $data->name;
        }
    }

    /**
     * return index function
     */
    public function index()
    {
        //redirect
        return redirect()->route('auth.access.permission.index');
    }

    /**
     * update function
     */
    public function update()
    {
        $this->validate([
            'name'         => 'required',
        ]);

        if ($this->dataId) {
            $data = Permission::find($this->dataId);
            if ($data) {
                $data->update([
                    'name' => $this->name,
                ]);
                AlertHelper::alertSuccess($this, 'Berhasil di Perbaharui', 'Data berhasil diperbaharui');
                LogActivityHelper::addToLog('Permission Edit '.$data->name.' to '.$this->name);
            }
        }
    }

    public function render()
    {
        $title = "Access Permission";
        $footer = "";

        return view('livewire.content.admin.access.permission.permission-edit', compact('title', 'footer'));
    }

    
}
