<?php

namespace App\Http\Livewire\Content\Admin\Pos\ReportPos\ReportExpenditurePos;

use App\Models\ExpenditurePos;
use Carbon\Carbon;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class ReportExpenditurePosIndex extends Component
{
    use AuthorizesRequests;

    public $perPage = 10;


    protected $listeners = [
        'load-more' => 'loadMore'
    ];

    public $searchTerm;

    public $update = false;
    public $title_expenditure;
    public $count;
    public $price;
    public $description = '-';
    public $dateCreated;
    public $dataId;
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
        $this->authorize('Report-Income-Pos-Index');

        $this->dateCreated = Carbon::now()->format('Y-m-d\TH:i');

        $this->dateStart = Carbon::now()->format('Y-m-d');
        $this->dateEnd   = Carbon::now()->format('Y-m-d');
    }

    public function store()
    {
        $this->validate(
            [
                'dateCreated'       => 'required',
                'title_expenditure' => 'required',
                'count'             => 'required',
                'price'             => 'required',
                'description'       => 'required',
            ]
        );

        if ($this->update) {

            $data = ExpenditurePos::find($this->dataId);

            $data->update([
                'title'       => $this->title_expenditure,
                'count'       => $this->count,
                'price'       => $this->price,
                'total'       => $this->count * $this->price,
                'description' => $this->description,
                'created_at'  => $this->dateCreated,
            ]);
        } else {
            ExpenditurePos::create([
                'title'       => $this->title_expenditure,
                'count'       => $this->count,
                'price'       => $this->price,
                'total'       => $this->count * $this->price,
                'description' => $this->description,
                'created_at'  => $this->dateCreated,
            ]);
        }

        $this->update            = false;
        $this->title_expenditure = null;
        $this->count             = null;
        $this->price             = null;
        $this->description       = '-';
        $this->dateCreated       = Carbon::now()->format('Y-m-d\TH:i');
    }

    public function edit($dataId)
    {
        $data = ExpenditurePos::find($dataId);
        if ($data) {
            $this->update            = true;
            $this->dataId            = $data->id;
            $this->title_expenditure = $data->title;
            $this->count             = $data->count;
            $this->price             = $data->price;
            $this->description       = $data->description;
            $this->dateCreated       = Carbon::parse($data->created_at)->format('Y-m-d\TH:i');
        }
    }

    public function destroy($dataId)
    {
        $data = ExpenditurePos::find($dataId);
        if ($data) {
            $data->delete();
        }
    }

    public function render()
    {
        $searchTerm = '%' . $this->searchTerm . '%';

        $data    = ExpenditurePos::orderBy('created_at', 'desc')->where('title', 'like', $searchTerm)->whereDate('created_at', '>=', $this->dateStart)->whereDate('created_at', '<=', $this->dateEnd)->paginate($this->perPage);
        $dataSum = ExpenditurePos::orderBy('created_at', 'desc')->where('title', 'like', $searchTerm)->whereDate('created_at', '>=', $this->dateStart)->whereDate('created_at', '<=', $this->dateEnd)->sum('total');
        $title   = "Pengeluaran Pos";
        $footer  = "Data show " . $data->count() . " of " . $data->total();

        return view('livewire.content.admin.pos.report-pos.report-expenditure-pos.report-expenditure-pos-index', compact('title', 'footer', 'data', 'dataSum'));
    }
}
