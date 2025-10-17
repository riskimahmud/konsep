<?php

namespace App\Http\Livewire\Content\Admin\Access\Permission;

use App\Helpers\AlertHelper;
use App\Helpers\LogActivityHelper;
use App\Models\Permission;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class PermissionCreate extends Component
{
    use AuthorizesRequests;
    
    protected $listeners = [
        'index'
    ];

    /**
    * define public variable
    */
    public $name;

    /**
     * return mount function
     */
    public function mount()
    {
        $this->authorize('Permission-Create');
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
     * store function
     */
    public function store()
    {
        $this->validate([
            'name'         => 'required',
        ]);

        $data = Permission::create([
            'name' => $this->name,
        ]);

        AlertHelper::alertSuccess($this, 'Berhasil Menyimpan', 'Data berhasil disimpan');
        LogActivityHelper::addToLog('Permission Create '.$this->name);
    }

    public function render()
    {
        $title = "Access Permission";
        $footer = "";

        return view('livewire.content.admin.access.permission.permission-create', compact('title', 'footer'));
    }

}
