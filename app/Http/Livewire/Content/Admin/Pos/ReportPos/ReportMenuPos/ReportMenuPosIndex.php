<?php

namespace App\Http\Livewire\Content\Admin\Pos\ReportPos\ReportMenuPos;

use App\Models\BillingPos;
use App\Models\MenuPos;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;
use Carbon\Carbon;

class ReportMenuPosIndex extends Component
{
    use AuthorizesRequests;
    
    public $perPage = 10;


    protected $listeners = [
        'load-more' => 'loadMore'
    ];
    
    public $menuName;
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
    public function mount($name)
    {
        $this->authorize('Report-Dashboard-Pos-Index');
        
        $this->menuName = $name;
        
        $this->dateStart = Carbon::now()->format('Y-m-d');
        $this->dateEnd   = Carbon::now()->format('Y-m-d');
    }

    public function render()
    {
       $title  = "Menu Report Pos";
       $footer = "";
       $menu = $this->menuName;

        $data      = BillingPos::where('menu_pos_title', $this->menuName)->whereDate('created_at', '>=', $this->dateStart)->whereDate('created_at', '<=', $this->dateEnd)->orderBy('created_at', 'desc')->paginate($this->perPage);
        $datacount = BillingPos::where('menu_pos_title', $this->menuName)->whereDate('created_at', '>=', $this->dateStart)->whereDate('created_at', '<=', $this->dateEnd)->orderBy('created_at', 'desc')->count();

        return view('livewire.content.admin.pos.report-pos.report-menu-pos.report-menu-pos-index', compact('title', 'footer',  'data', 'datacount','menu'));
    }
}
