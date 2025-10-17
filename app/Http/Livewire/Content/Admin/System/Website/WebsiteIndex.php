<?php

namespace App\Http\Livewire\Content\Admin\System\Website;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class WebsiteIndex extends Component
{
    use AuthorizesRequests;
    
    /**
     * return mount function
     */
    public function mount()
    {
        $this->authorize('Website-Index');
    }

    public function render()
    {
        $title  = "System Website";
        $footer = "";

        return view('livewire.content.admin.system.website.website-index', compact('title', 'footer'));
    }
}
