<?php

namespace App\Http\Livewire\Content\Admin\Pos\ReportPos\ReportWigdetPos;

use App\Models\MenuPos;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class ReportWidgetMenuPos extends Component
{
    use AuthorizesRequests;
    
    public $perPage = 10;


    protected $listeners = [
        'load-more' => 'loadMore'
    ];

    public $searchTerm;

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
    }
    
    public function render()
    {
        $searchTerm = '%' . $this->searchTerm . '%';

        $data   = MenuPos::orderBy('sold_out', 'desc')->where('title', 'like', $searchTerm)->paginate($this->perPage);
        $title  = "Dashboard Report Pos";
        $footer = "Data show " . $data->count() . " of " . $data->total();
        
        return view('livewire.content.admin.pos.report-pos.report-wigdet-pos.report-widget-menu-pos', compact('title', 'footer', 'data'));
    }
}
