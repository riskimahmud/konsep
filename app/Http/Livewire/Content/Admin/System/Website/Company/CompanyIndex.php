<?php

namespace App\Http\Livewire\Content\Admin\System\Website\Company;

use App\Helpers\AlertHelper;
use App\Helpers\LogActivityHelper;
use App\Models\Website;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;
use Livewire\WithFileUploads;

class CompanyIndex extends Component
{
    use AuthorizesRequests;
    
    protected $listeners = [
        'index'
    ];

    use WithFileUploads;

    public $dataId;
    public $photo;
    public $photo_url;
    public $name;
    public $address;
    public $phone_number;
    public $email;
    public $about;
    public $version;

    /**
     * mount or construct function
     */
    public function mount()
    {
        $this->authorize('Website-Company-Index');

        $data               = Website::first();
        $this->dataId       = $data->id;
        $this->photo_url    = $data->photo_url;
        $this->name         = $data->name;
        $this->address      = $data->address;
        $this->phone_number = $data->phone_number;
        $this->email        = $data->email;
        $this->about        = $data->about;
        $this->version      = $data->version;
    }

    /**
     * return index function
     */
    public function index()
    {
        //redirect
        return redirect()->route('auth.system.website.index');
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
        $data = Website::findOrFail($this->dataId);
        if ($data) {
            if (is_null($this->photo)) {
                AlertHelper::alertFailed($this, 'Gagal di Perbaharui', 'Data gagal diperbaharui');
                LogActivityHelper::addToLog('Photo Company Failed to change');
            } else {
                $data->update([
                    'photo_url' => '/website/company/photos/' . $data->id . '.' . $this->photo->extension(),
                ]);

                $this->photo->storeAs(
                    'public/website/company/photos',
                    $data->id . '.' . $this->photo->extension()
                );
                AlertHelper::alertSuccess($this, 'Berhasil di Perbaharui', 'Data berhasil diperbaharui');
                LogActivityHelper::addToLog('Photo Company Save');
            }
        }
    }

    /**
     * update function
     */
    public function update()
    {
        $this->validate(
            [
                'name'         => 'required',
                'address'      => 'required',
                'phone_number' => 'required|regex:/(0)[0-9]/|not_regex:/[a-z]/|min:9',
                'email'        => 'required|email',
                'about'        => 'required',
                'version'      => 'required',
            ]
        );

        if ($this->dataId) {
            $data = Website::find($this->dataId);
            if ($data) {
                $data->update([
                    'name'         => $this->name,
                    'phone_number' => $this->phone_number,
                    'email'        => $this->email,
                    'address'      => $this->address,
                    'about'        => $this->about,
                    'version'      => $this->version,
                ]);

                AlertHelper::alertSuccess($this, 'Berhasil di Perbaharui', 'Data berhasil diperbaharui');
                LogActivityHelper::addToLog('Company Save');
            }
        }
    }

    public function render()
    {
        return view('livewire.content.admin.system.website.company.company-index');
    }

}
