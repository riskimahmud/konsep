<?php

namespace App\Http\Livewire\Content\Admin\System\LogActivity;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class LogActivityIndex extends Component
{
    use AuthorizesRequests;
    
    /**
     * return mount function
     */
    public function mount()
    {
        $this->authorize('Log-Activity-Index');
    }

    public function render()
    {
        $title  = "System Log Activity";
        $footer = "";

        return view('livewire.content.admin.system.log-activity.log-activity-index', compact('title', 'footer'));
    }
}
