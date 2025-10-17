<?php

namespace App\Http\Livewire\Content\Admin\System\LogActivity\LogSystem;

use App\Helpers\LogActivityHelper;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\File;
use Livewire\Component;

class LogSystemIndex extends Component
{
    use AuthorizesRequests;
    
    public $perPage = 10;
    public $dataId;

    /**
     * return mount function
     */
    public function mount()
    {
        $this->authorize('Log-System-Index');
    }

    public function loadMore()
    {
        $this->perPage = $this->perPage + 5;
    }

    /**
     * show function
     */
    public function show($dataId)
    {
        if (file_exists(storage_path('logs/'.$dataId))) {
            $path = storage_path('logs/'.$dataId);

            return response()->file($path, ['content-type' => 'text/plain']);
            LogActivityHelper::addToLog('Log System Show');
        }

        return 'Invalid file name.';
    }

    /**
     * download function
     */
    public function download($dataId)
    {
        if (file_exists(storage_path('logs/'.$dataId))) {
            $path = storage_path('logs/'.$dataId);
            $downloadFileName = env('APP_ENV').'.'.$dataId;

            return response()->download($path, $downloadFileName);
            LogActivityHelper::addToLog('Log System Download');
        }

        return 'Invalid file name.';
    }

    public function render()
    {
        if (!file_exists(storage_path('logs'))) {
            return [];
        }

        $data = File::allFiles(storage_path('logs'));

        // Sort files by modified time DESC
        usort($data, function ($a, $b) {
            return -1 * strcmp($a->getMTime(), $b->getMTime());
        });

        $title  = "Log System";
        $footer = "" ;

        return view('livewire.content.admin.system.log-activity.log-system.log-system-index', compact('title', 'footer', 'data'));
    }
}
