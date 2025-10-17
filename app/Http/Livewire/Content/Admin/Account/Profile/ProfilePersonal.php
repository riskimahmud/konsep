<?php

namespace App\Http\Livewire\Content\Admin\Account\Profile;

use App\Helpers\AlertHelper;
use App\Helpers\LogActivityHelper;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ProfilePersonal extends Component
{
    use AuthorizesRequests;
    
    protected $listeners = [
        'index'
    ];

    public $dataId;
    public $name;
    public $phone_number;
    public $email;

    /**
     * mount or construct function
     */
    public function mount()
    {
        $this->authorize('Profile-Personal');

        $data               = User::find(Auth::user()->id);
        $this->dataId       = $data->id;
        $this->name         = $data->name;
        $this->phone_number = $data->phone_number;
        $this->email        = $data->email;
    }

    /**
     * return index function
     */
    public function index()
    {
        //redirect
        return redirect()->back();
    }

    /**
     * update function
     */
    public function update()
    {
        $this->validate(
            [
                'name'         => 'required',
                'phone_number' => 'required|regex:/(0)[0-9]/|not_regex:/[a-z]/|min:9',
                'email'        => 'required|email',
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
                LogActivityHelper::addToLog('Profile update successfully'.$data->name);
            }else{
                AlertHelper::alertFailed($this, 'Gagal di Perbaharui', 'Data gagal diperbaharui');
                LogActivityHelper::addToLog('Profile update failed'.$data->name);
            }
        }
    }

    public function render()
    {
        return view('livewire.content.admin.account.profile.profile-personal');
    }

    
}
