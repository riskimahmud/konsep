<?php

namespace App\Http\Livewire\Content\Admin\Account\User\Member;

use App\Helpers\AlertHelper;
use App\Helpers\LogActivityHelper;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class MemberEdit extends Component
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
    public $phone_number;
    public $email;

    /**
     * mount or construct function
     */
    public function mount($id)
    {
        $this->authorize('User-Member-Edit');

        $data = User::find($id);


        if ($data) {
            $this->dataId       = $data->id;
            $this->name         = $data->name;
            $this->phone_number = $data->phone_number;
            $this->email        = $data->email;
        }
    }

    /**
     * return index function
     */
    public function index()
    {
        //redirect
        return redirect()->route('auth.account.user.member.index');
    }

    /**
     * update function
     */
    public function update()
    {
        $this->validate(
            [
                'name'         => 'required',
                'phone_number' => 'required|unique:users,phone_number,' . $this->dataId,
                'email'        => 'required|email|unique:users,email,' . $this->dataId,
            ]
        );

        if ($this->dataId) {
            $data = User::find($this->dataId);
            if ($data) {
                $data->update([
                    'name'         => $this->name,
                    'phone_number' => $this->phone_number,
                    'email'        => $this->email,
                ]);

                AlertHelper::alertSuccess($this, 'Berhasil di Perbaharui', 'Data berhasil diperbaharui');
                LogActivityHelper::addToLog('User Member Edit '.$data->name.' to '.$this->name);
            }
        }
    }

    public function render()
    {
        $title = "User Member";
        $footer = "";

        $data = Role::all();

        return view('livewire.content.admin.account.user.member.member-edit', compact('title', 'footer', 'data'));
    }

}
