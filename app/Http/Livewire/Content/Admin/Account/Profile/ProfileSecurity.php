<?php

namespace App\Http\Livewire\Content\Admin\Account\Profile;

use App\Helpers\AlertHelper;
use App\Helpers\LogActivityHelper;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Lang;
use Livewire\Component;

class ProfileSecurity extends Component
{
    use AuthorizesRequests;

    protected $listeners = [
        'index'
    ];

    public $dataId;
    public $password;
    public $confirmpassword;

    /**
     * mount or construct function
     */
    public function mount()
    {
        $this->authorize('Profile-Security');

        $data         = User::find(Auth::user()->id);
        $this->dataId = $data->id;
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
        $checkPassword = Hash::check($this->password, Hash::make($this->confirmpassword));
        $data = User::find($this->dataId);

        if ($checkPassword == true) {
            if ($this->dataId) {
                if ($data) {
                    $data->update([
                        'password' => Hash::make($this->password),
                    ]);

                    AlertHelper::alertSuccess($this, 'Berhasil di Perbaharui', 'Data berhasil diperbaharui');
                    LogActivityHelper::addToLog('Password update successfully' . $data->name);
                } else {
                    AlertHelper::alertFailed($this, Lang::get('auth.failed'), 'Data gagal diperbaharui');
                    LogActivityHelper::addToLog('Password update failed' . $data->name);
                }
            }
        } else {
            $this->alertFailed(Lang::get('auth.match'));
            LogActivityHelper::addToLog('Password update failed' . $data->name);
        }
    }

    public function render()
    {
        return view('livewire.content.admin.account.profile.profile-security');
    }
}
