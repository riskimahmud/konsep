<?php

namespace App\Http\Livewire\Content\Admin\Pos\ReportPos\ReportIncomePos;

use App\Models\BillingPos;
use App\Models\DinningTablePos;
use App\Models\IncomePos;
use Carbon\Carbon;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ReportIncomePosIndex extends Component
{
    use AuthorizesRequests;

    public $perPage = 10;


    protected $listeners = [
        'load-more' => 'loadMore'
    ];

    public $searchTerm;

    public $update = false;
    public $title_income;
    public $total;
    public $dateCreated;
    public $dataId;
    public $dateStar;
    public $dateEnd;

    public $dataBillingIncomePos;
    public $dataBillingPos;
    public $dataBillingTable;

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
        $this->authorize('Report-Income-Pos-Index');

        $this->dateCreated = Carbon::now()->format('Y-m-d\TH:i');

        $this->dateStart = Carbon::now()->format('Y-m-d');
        $this->dateEnd   = Carbon::now()->format('Y-m-d');
    }

    public function store()
    {
        $this->validate(
            [
                'dateCreated'  => 'required',
                'title_income' => 'required',
                'total'        => 'required',
            ]
        );

        if ($this->update) {

            $data = IncomePos::find($this->dataId);

            $data->update([
                'user_id'    => Auth::user()->id,
                'order_id'   => $this->title_income,
                'total'      => $this->total,
                'created_at' => $this->dateCreated,
            ]);
        } else {
            IncomePos::create([
                'user_id'    => Auth::user()->id,
                'order_id'   => $this->title_income,
                'total'      => $this->total,
                'status'     => true,
                'created_at' => $this->dateCreated,
            ]);
        }

        $this->update       = false;
        $this->title_income = null;
        $this->total        = null;
        $this->dateCreated  = Carbon::now()->format('Y-m-d\TH:i');
    }

    public function edit($dataId)
    {
        $data = IncomePos::find($dataId);
        if ($data) {
            $this->update       = true;
            $this->dataId       = $data->id;
            $this->title_income = $data->order_id;
            $this->total        = $data->total;
            $this->dateCreated  = $data->created_at;
        }
    }

    public function destroy($dataId)
    {
        $data = IncomePos::find($dataId);
        if ($data) {
            $data->delete();
        }
    }

    public function modalBilling($dataId){
        $this->dataBillingIncomePos = IncomePos::find($dataId);

        $dataBillingIncomePos   = $this->dataBillingIncomePos;
        $this->dataBillingPos   = BillingPos::where('order_id', $dataBillingIncomePos->order_id)->where('status', true)->get();
        
        $this->dataBillingTable = BillingPos::where('order_id', $dataBillingIncomePos->order_id)->where('status', true)->first();
    }

    public function render()
    {
        $searchTerm = '%' . $this->searchTerm . '%';

        $data    = IncomePos::orderBy('created_at', 'desc')->where('order_id', 'like', $searchTerm)->whereDate('created_at', '>=', $this->dateStart)->whereDate('created_at', '<=', $this->dateEnd)->paginate($this->perPage);
        $dataSum = IncomePos::orderBy('created_at', 'desc')->where('order_id', 'like', $searchTerm)->whereDate('created_at', '>=', $this->dateStart)->whereDate('created_at', '<=', $this->dateEnd)->sum('total');
        $title   = "Pemasukan Pos";
        $footer  = "Data show " . $data->count() . " of " . $data->total();

        return view('livewire.content.admin.pos.report-pos.report-income-pos.report-income-pos-index', compact('title', 'footer', 'data', 'dataSum'));
    }
}
