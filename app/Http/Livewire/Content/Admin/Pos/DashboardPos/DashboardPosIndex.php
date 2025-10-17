<?php

namespace App\Http\Livewire\Content\Admin\Pos\DashboardPos;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class DashboardPosIndex extends Component
{
    use AuthorizesRequests;
    
    /**
     * return mount function
     */
    public function mount()
    {
        $this->authorize('Dashboard-Pos-Index');
    }

    public function render()
    {
        $title  = "Dashboard Pos";
        $footer = "";
        return view('livewire.content.admin.pos.dashboard-pos.dashboard-pos-index', compact('title', 'footer'));
    }
}
