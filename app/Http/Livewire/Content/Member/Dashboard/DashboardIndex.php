<?php

namespace App\Http\Livewire\Content\Member\Dashboard;

use Livewire\Component;

class DashboardIndex extends Component
{
    public function render()
    {
        return view('livewire.content.member.dashboard.dashboard-index')->layout('layouts.member');
    }
}
