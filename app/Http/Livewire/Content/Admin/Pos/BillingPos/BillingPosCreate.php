<?php

namespace App\Http\Livewire\Content\Admin\Pos\BillingPos;

use App\Helpers\AlertHelper;
use App\Models\BillingPos;
use App\Models\DinningTablePos;
use App\Models\IncomePos;
use App\Models\MenuPos;
use Carbon\Carbon;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

use function PHPUnit\Framework\isEmpty;
use function PHPUnit\Framework\isNull;


class BillingPosCreate extends Component
{
    use AuthorizesRequests;

    public $perPage = 10;


    protected $listeners = [
        'load-more' => 'loadMore', 'index', 'warning'
    ];

    public $searchTerm;

    public $dataTableId;
    public $dataTableDate;
    public $dataOrderId = 0;
    public $dataBilling;
    public $dataTableTitle;

    public $itemCount = 0;
    public $subTotal  = 0;
    public $discount  = 0;
    public $total     = 0;
    public $cash      = 0;
    public $change    = 0;

    public $buttonBilling = false;

    public $statusBilling   = [];
    public $selectAllStatus = false;
    public $storeBilling    = false;

    public $dinningTable;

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
    public function mount($id)
    {
        $this->authorize('Billing-Pos-Create');

        $this->dataTableId   = $id;

        $dataTable           = DinningTablePos::find($this->dataTableId);
		$waktu				= date("Y-m-d H:i:s",time());
        // $this->dataTableDate = Carbon::parse("0000-00-00 00:00:00")->format('Y-m-d\TH:i');
		$this->dataTableDate = Carbon::parse($waktu)->format('Y-m-d\TH:i');
    }

    /**
     * return index function
     */
    public function index()
    {
        $this->authorize('Billing-Pos-Create');
        if ($this->storeBilling) {
            return redirect(route('auth.pos.billing.index'));
        }
    }

    /**
     * return storeMenu function
     */
    public function storeMenu($dataMenuId)
    {
        $this->authorize('Billing-Pos-Create');
        $dataTable = DinningTablePos::find($this->dataTableId);
        $dataMenu  = MenuPos::find($dataMenuId);

        $orderId = random_int(100000, 999999);

        if ($dataTable->status == false) {
            $dataTable->update([
                'order_id' => $orderId,
                'status'   => true,
            ]);
            BillingPos::create([
                'order_id'                => $orderId,
                'dinning_table_pos_title' => $dataTable->title,
                'menu_pos_id'             => $dataMenu->id,
                'menu_pos_title'          => $dataMenu->title,
                'menu_pos_count'          => 1,
                'menu_pos_price'          => $dataMenu->price,
                'status'                  => false,
            ]);
        } else {
            BillingPos::create([
                'order_id'                => $dataTable->order_id,
                'dinning_table_pos_title' => $dataTable->title,
                'menu_pos_id'             => $dataMenu->id,
                'menu_pos_title'          => $dataMenu->title,
                'menu_pos_count'          => 1,
                'menu_pos_price'          => $dataMenu->price,
                'status'                  => false,
            ]);
        }
    }

    /**
     * return destroyMenu function
     */
    public function destroyMenu($dataMenuId)
    {
        $data = BillingPos::find($dataMenuId);
        $data->delete();

        $dataBilling = BillingPos::where('order_id', $data->order_id)->count();
        if ($dataBilling == 0) 
		{
            $dataTable = DinningTablePos::find($this->dataTableId);
            $dataTable->update([
                'order_id' => null,
                'status'   => false,
            ]);
        }
    }
	
    /**
     * return plusMenu function
     */
    public function plusMenu($dataMenuId)
    {
        $data = BillingPos::find($dataMenuId);
        if ($data) {
            $data->update([
                'menu_pos_count' => $data->menu_pos_count + 1,
            ]);
        }
    }

    /**
     * return minusMenu function
     */
    public function minusMenu($dataMenuId)
    {
        $data = BillingPos::find($dataMenuId);
        if ($data) {
            if ($data->menu_pos_count == 1) {
                $data->delete();
            } else {
                $data->update([
                    'menu_pos_count' => $data->menu_pos_count - 1,
                ]);
            }
        }

        $dataBilling = BillingPos::where('order_id', $data->order_id)->count();
        if ($dataBilling == 0) {
            $dataTable = DinningTablePos::find($this->dataTableId);
            $dataTable->update([
                'order_id' => null,
                'status'   => false,
            ]);
        }
    }

    /**
     * return printBilling function
     */
    public function printBilling()
    {
        
        if ($this->dataBilling->count() > 0) {
            $orderId  = $this->dataOrderId;
            $discount = $this->discount;
            $cash     = $this->cash;
            return redirect(route('auth.pos.billing.print', [$orderId, $discount, $cash]));
        } else {
            AlertHelper::alertFailed($this, 'Print Failed!', 'Transaksi Belum Ada');
        }
    }

    /**
     * return warning function
     */
    public function warning()
    {
        $this->storeBilling = true;

        $dataTable = DinningTablePos::find($this->dataTableId);

        IncomePos::create([
            'user_id'    => Auth::user()->id,
            'order_id'   => $this->dataOrderId,
            'subtotal'   => $this->subTotal,
            'discount'   => $this->discount,
            'total'      => $this->total,
            'created_at' => $this->dataTableDate,
        ]);

        $dataTable->update([
            'order_id' => null,
            'status'   => false,
        ]);

        $dataBilling = BillingPos::where('order_id', $this->dataOrderId)->where('status', false)->get();
        foreach ($dataBilling as $item) {
            $item->update([
                'status' => true,
            ]);

            $data = MenuPos::find($item->menu_pos_id);
            $data->update([
                'sold_out' => $data->sold_out + $item->menu_pos_count,
            ]);
        }

        AlertHelper::alertSuccess($this, 'Successfully', 'Data Billing Berhasil di Simpan');
    }

    /**
     * return storeBilling function
     */
    public function storeBilling()
    {
        $dataStatusBilling = BillingPos::where('order_id', $this->dataOrderId)->where('status', false)->where('menu_pos_status_order', '0')->count();
       // dd($this->dataTableDate);

        if ($dataStatusBilling == 0) {
            if($this->dataTableDate == "-0001-11-30T00:00"){
                AlertHelper::alertFailed($this, 'Failed!', 'Tanggal transaksi belum ditentukan');
            }else{
            AlertHelper::alertWarning($this, 'apakah sudah mencetak billing?', 'Ketika sudah di submit tidak dapat lagi mencetak billing');
            }
        } else {
            $this->storeBilling = false;
            AlertHelper::alertFailed($this, 'Failed!', 'Masih ada orderan yang belum di antar');
        }
    }

    /**
     * return orderBilling function
     */
    public function orderBilling()
    {
        $statusBilling = $this->statusBilling;
        $data = BillingPos::whereIn('id', $statusBilling)->get();

        if ($data) {
            foreach ($data as $item) {
                $item->update([
                    'menu_pos_status_order' => 0,
                ]);
            }
        }
    }

    /**
     * return serveBilling function
     */
    public function serveBilling()
    {
		// AlertHelper::alertWarning($this, 'Pesanan ini diantar?', 'Konfirmasi pesanan diantar.');
		
        $statusBilling = $this->statusBilling;
        $data = BillingPos::whereIn('id', $statusBilling)->get();

        if ($data) {
            foreach ($data as $item) 
			{
                $item->update([
                    'menu_pos_status_order' => 1,
                ]);
            }
        }
    }

    /**
     * return changeBilling function
     */
    public function changeBilling()
    {
        $statusBilling = $this->statusBilling;
        $dinningTable  = $this->dinningTable;

        if (count($statusBilling) < 1) {
            AlertHelper::alertFailed($this, 'Failed!', 'Belum ada menu yang dipilih');
        } elseif ($dinningTable == "") {
            AlertHelper::alertFailed($this, 'Failed!', 'Meja belum dipilih');
        } else {
            $dataTable   = DinningTablePos::find($this->dinningTable);
            if ($dataTable) {
                if ($dataTable->status) {
                    foreach ($statusBilling as $item) {
                        $data = BillingPos::find($item)->update([
                            'order_id' => $dataTable->order_id,
                        ]);
                    }
                } else {
                    $orderId = random_int(100000, 999999);

                    $dataTable->update([
                        'order_id' => $orderId,
                        'status'   => true,
                    ]);

                    foreach ($statusBilling as $item) {
                        $data = BillingPos::find($item)->update([
                            'order_id' => $dataTable->order_id,
                        ]);
                    }
                }

                AlertHelper::alertSuccess($this);
                $this->storeBilling = true;
            } else {
                AlertHelper::alertFailed($this, 'Failed!', 'Meja tidak ditemukan');
            }
        }
    }

    /**
     * return selectAllStatusBilling function
     */
    public function selectAllStatusBilling($dataOrderId)
    {
        $data = BillingPos::where('order_id', $dataOrderId)->pluck('id');

        if ($this->selectAllStatus) {
            $this->statusBilling = $data;
        } else {
            $this->statusBilling = [];
        }
    }

    public function render()
    {
        $searchTerm = '%' . $this->searchTerm . '%';
        
        $dataMenu = MenuPos::orderBy('title', 'asc')->where('status', true)->where('title', 'like', $searchTerm)->paginate($this->perPage);
        $title    = "Billing Pos";
        $footer   = "Data show " . $dataMenu->count() . " of " . $dataMenu->total();
        
        $dataTable = DinningTablePos::find($this->dataTableId);
        $data      = BillingPos::where('order_id', $dataTable->order_id)->where('status', false)->get();
        if ($data) {
            $this->itemCount = $data->sum('menu_pos_count');
            $subTotalCount = 0;
            foreach ($data as $item) {
                $subTotalCount += $item->menu_pos_count * $item->menu_pos_price;
            }
            $this->subTotal = $subTotalCount;
            $this->total    = $this->subTotal - (($this->subTotal * (int)$this->discount) / 100);
            $this->change   = ($this->total - (int)$this->cash) * -1;
        }

        if ($data->count() > 0) {
            $this->dataBilling    = $data;
            $this->dataOrderId    = $dataTable->order_id;
            $this->dataTableTitle = $dataTable->title;

            $this->buttonBilling = true;
        } else {
            $this->buttonBilling = false;
        }

        // Get Data Meja Makan
        $dataDinningTable = DinningTablePos::whereNotIn('id', [$dataTable->id])->get();

        return view('livewire.content.admin.pos.billing-pos.billing-pos-create', compact('title', 'footer', 'data', 'dataMenu', 'dataTable', 'dataDinningTable'));
    }
}
