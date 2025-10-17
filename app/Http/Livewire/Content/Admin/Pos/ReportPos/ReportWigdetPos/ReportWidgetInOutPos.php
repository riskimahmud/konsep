<?php

namespace App\Http\Livewire\Content\Admin\Pos\ReportPos\ReportWigdetPos;

use App\Helpers\AlertHelper;
use App\Models\ExpenditurePos;
use App\Models\IncomePos;
use Carbon\Carbon;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class ReportWidgetInOutPos extends Component
{
    use AuthorizesRequests;
    
    public $perPage = 10;


    protected $listeners = [
        'load-more' => 'loadMore'
    ];

    public $dateStar;
    public $dateEnd;

    /**
     * return loadmore function
     */
    public function loadMore()
    {
        $this->perPage = $this->perPage + 5;
    }
    
    /**
     * return mount function
     */
    public function mount()
    {
        $this->authorize('Report-Dashboard-Pos-Index');

        $this->dateStart = Carbon::now()->format('Y-m-d');
        $this->dateEnd   = Carbon::now()->format('Y-m-d');
    }
    
    public function render()
    {

        $dataIn        = IncomePos::orderBy('created_at', 'desc')->whereDate('created_at', '>=', $this->dateStart)->whereDate('created_at', '<=', $this->dateEnd)->paginate($this->perPage);
        $dataOut       = ExpenditurePos::orderBy('created_at', 'desc')->whereDate('created_at', '>=', $this->dateStart)->whereDate('created_at', '<=', $this->dateEnd)->paginate($this->perPage);
        $title         = "Dashboard Report Pos";
        $footerDataIn  = "Data show " . $dataIn->count() . " of " . $dataIn->total();
        $footerDataOut = "Data show " . $dataOut->count() . " of " . $dataOut->total();
        
        $dataSumIn  = IncomePos::orderBy('created_at', 'desc')->whereDate('created_at', '>=', $this->dateStart)->whereDate('created_at', '<=', $this->dateEnd)->sum('total');
        $dataSumOut = ExpenditurePos::orderBy('created_at', 'desc')->whereDate('created_at', '>=', $this->dateStart)->whereDate('created_at', '<=', $this->dateEnd)->sum('total');
        return view('livewire.content.admin.pos.report-pos.report-wigdet-pos.report-widget-in-out-pos', compact('title', 'footerDataIn', 'footerDataOut', 'dataIn', 'dataOut', 'dataSumIn', 'dataSumOut'));
    }
}
