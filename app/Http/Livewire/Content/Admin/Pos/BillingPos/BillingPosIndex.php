<?php

namespace App\Http\Livewire\Content\Admin\Pos\BillingPos;

use App\Models\DinningTablePos;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class BillingPosIndex extends Component
{
    use AuthorizesRequests;
    
    public $perPage = 20;


    protected $listeners = [
        'load-more' => 'loadMore'
    ];

    public $searchTerm;

    /**
     * return loadmore function
     */
    public function loadMore()
    {
        // $this->perPage = $this->perPage + 5;
    }

    /**
     * return mount function
     */
    public function mount()
    {
        $this->authorize('Billing-Pos-Index');
    }

    public function render()
    {
        $searchTerm = '%' . $this->searchTerm . '%';

        $data   = DinningTablePos::latest()->where('title', 'like', $searchTerm)->paginate($this->perPage);
        //$data   = DinningTablePos::latest()->paginate($this->perPage);
      
        $title  = "Billing Pos";
        // $footer = "Data show " . $data->count() . " of " . $data->total();
      
        $footer = "Data show";

        return view('livewire.content.admin.pos.billing-pos.billing-pos-index', compact('title', 'footer','data'));
    }
}
