<?php

namespace App\Http\Livewire\Content\Admin\System\Website\Application;

use App\Helpers\AlertHelper;
use App\Helpers\LogActivityHelper;
use App\Models\Website;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;
use Livewire\WithFileUploads;

class ApplicationIndex extends Component
{
    use AuthorizesRequests;
    
    protected $listeners = [
        'index'
    ];

    use WithFileUploads;

    public $dataId;
    public $color;
    public $language;
    public $dark_mode;

    /**
     * mount or construct function
     */
    public function mount()
    {
        $this->authorize('Website-Application-Index');

        $data            = Website::first();
        $this->dataId    = $data->id;
        $this->color     = $data->color;
        $this->language  = $data->language;
        $this->dark_mode = $data->dark_mode;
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
     * update function
     */
    public function update()
    {
        $this->validate(
            [
                'color'     => 'required',
                'language'  => 'required',
                'dark_mode' => 'required',
            ]
        );

        if ($this->dataId) {
            $data = Website::find($this->dataId);
            if ($data) {
                $data->update([
                    'color'     => $this->color,
                    'language'  => $this->language,
                    'dark_mode' => $this->dark_mode,
                ]);

                AlertHelper::alertSuccess($this, 'Berhasil di Perbaharui', 'Data berhasil diperbaharui');
                LogActivityHelper::addToLog('Application Edit');
            }
        }
    }

    public function render()
    {
        return view('livewire.content.admin.system.website.application.application-index');
    }

}
