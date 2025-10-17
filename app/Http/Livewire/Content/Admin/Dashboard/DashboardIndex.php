<?php

namespace App\Http\Livewire\Content\Admin\Dashboard;

use App\Models\Website;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class DashboardIndex extends Component
{
    use AuthorizesRequests;
    
    /**
     * return mount function
     */
    public function mount()
    {
        $this->authorize('Dashboard-Index');
    }

    public function render()
    {
        $title  = "Dashboard";
        $footer = "";
        return view('livewire.content.admin.dashboard.dashboard-index', compact('title', 'footer'));
    }
}
