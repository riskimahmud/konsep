<?php

namespace App\Http\Livewire\Content\Admin\Account\Profile;

use App\Helpers\AlertHelper;
use App\Helpers\LogActivityHelper;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;

class ProfileIndex extends Component
{
    use AuthorizesRequests;
    
    protected $listeners = [
        'index'
    ];

    use WithFileUploads;

    public $dataId;
    public $photo;

    /**
     * mount or construct function
     */
    public function mount($id)
    {
        $this->authorize('Profile-Index');

        $this->dataId = $id;
    }

    /**
     * return index function
     */
    public function index()
    {
        //redirect
        return redirect()->route('auth.account.profile.index', Auth::user()->id);
    }

    /**
     * return updatedPhoto function
     */
    public function updatedPhoto()
    {
        $this->validate([
            'photo' => 'image|max:1024',
        ]);
    }


    /**
     * return save function
     */
    public function save()
    {
        $data = User::findOrFail($this->dataId);
        if ($data) {
            if (is_null($this->photo)) {
                $this->alertFailed();
                LogActivityHelper::addToLog('Photo Profile Failed to change');
            } else {
                $data->update([
                    'photo_url' => '/account/profile/photos/' . $data->id . '.' . $this->photo->extension(),
                ]);

                $this->photo->storeAs(
                    'public/account/profile/photos',
                    $data->id . '.' . $this->photo->extension()
                );
                AlertHelper::alertSuccess($this, 'Berhasil di Perbaharui', 'Data berhasil diperbaharui');
                LogActivityHelper::addToLog('Photo Profile Save');
            }
        }
    }

    public function render()
    {
        $data = User::findOrFail($this->dataId);

        return view('livewire.content.admin.account.profile.profile-index', compact('data'));
    }

}
