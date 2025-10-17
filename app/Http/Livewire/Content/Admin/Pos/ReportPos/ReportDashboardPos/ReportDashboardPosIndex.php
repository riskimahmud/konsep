<?php

namespace App\Http\Livewire\Content\Admin\Pos\ReportPos\ReportDashboardPos;

use App\Models\ExpenditurePos;
use App\Models\IncomePos;
use App\Models\MenuPos;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class ReportDashboardPosIndex extends Component
{
    use AuthorizesRequests;
    
    /**
     * return mount function
     */
    public function mount()
    {
        $this->authorize('Report-Dashboard-Pos-Index');
    }

    public function render()
    {
       $title  = "Dashboard Report Pos";
       $footer = "";

        $income      = IncomePos::get();
        $expenditure = ExpenditurePos::get();

        return view('livewire.content.admin.pos.report-pos.report-dashboard-pos.report-dashboard-pos-index', compact('title', 'footer',  'income', 'expenditure'));
    }
}
