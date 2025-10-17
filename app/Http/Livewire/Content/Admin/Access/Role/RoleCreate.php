<?php

namespace App\Http\Livewire\Content\Admin\Access\Role;

use App\Helpers\AlertHelper;
use App\Helpers\LogActivityHelper;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class RoleCreate extends Component
{
    use AuthorizesRequests;
    
    protected $listeners = [
        'index'
    ];

    /**
    * define public variable
    */
    public $name;
    public $permissions = [];

    /**
     * return mount function
     */
    public function mount()
    {
        $this->authorize('Role-Create');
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
     * store function
     */
    public function store()
    {
        $this->validate([
            'name' => 'required|unique:roles',
        ]);

        $data = Role::create([
            'name' => $this->name,
        ]);

        $permissions = $this->permissions;

        if(!empty($permissions)){
            foreach ($permissions as $permission) {
                $p = Permission::where('id', '=', $permission)->firstOrFail();
                $role = Role::where('name', '=', $this->name)->first();
                $role->givePermissionTo($p);
            }
        }
        LogActivityHelper::addToLog('Role create '.$this->name);
        AlertHelper::alertSuccess($this, 'Berhasil Menyimpan', 'Data berhasil disimpan');

    }

    public function render()
    {
        $title = "Access Role";
        $footer = "";

        $data = Permission::orderBy('name', 'desc')->get();

        return view('livewire.content.admin.access.role.role-create', compact('title', 'footer', 'data'));
    }

}
