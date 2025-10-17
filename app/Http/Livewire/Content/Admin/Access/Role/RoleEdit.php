<?php

namespace App\Http\Livewire\Content\Admin\Access\Role;

use App\Helpers\AlertHelper;
use App\Helpers\LogActivityHelper;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class RoleEdit extends Component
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
    public $permissions = [];
    public $dataRole;
    public $dataPermission;
    /**
     * mount or construct function
     */
    public function mount($id)
    {
        $this->authorize('Role-Edit');

        $this->dataRole       = Role::find($id);
        $this->dataPermission = Permission::orderBy('name', 'asc')->get();

        if ($this->dataRole) {
            $this->dataId = $this->dataRole->id;
            $this->name   = $this->dataRole->name;
        }

        $this->dataPermission->map(function ($item, $key) {
            return $this->permissions[$item->name] =  $this->dataRole->permissions->contains($item) ? $item->name : 0;
        });
    }

    /**
     * return index function
     */
    public function index()
    {
        //redirect
        return redirect()->route('auth.access.role.index');
    }

    /**
     * update function
     */
    public function update()
    {
        $data = Role::findOrFail($this->dataId);
        if ($this->permissions == []) {
            AlertHelper::alertFailed($this, 'Gagal di Perbaharui', 'Data gagal diperbaharui');
            LogActivityHelper::addToLog('Role Failed to change');
        } else {
            $this->validate([
                'name'        => 'required|unique:roles,name,' . $this->dataId,
                'permissions' => 'required',
            ]);

            if ($data) {
                $data->update([
                    'name' => $this->name,
                ]);

                $p_all = Permission::all();
                $permissions = ($this->permissions);

                foreach ($p_all as $p) {
                    $data->revokePermissionTo($p);
                }

                foreach ($permissions as $permission) {
                    $data->givePermissionTo($permissions);
                }
                
                LogActivityHelper::addToLog('Role Edit '.$data->name.' to '.$this->name);
                AlertHelper::alertSuccess($this, 'Berhasil di Perbaharui', 'Data berhasil diperbaharui');

            }
        }
    }

    public function render()
    {
        $title = "Access Role";
        $footer = "";

        $data  = Permission::orderBy('name', 'desc')->get();
        $data1 = Role::findOrfail($this->dataId);

        return view('livewire.content.admin.access.role.role-edit', compact('title', 'footer', 'data', 'data1'));
    }
    
}
