<div wire:ignore.self class="modal fade" id="detailBillingModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title">#{{ $dataBillingIncomePos ? $dataBillingIncomePos->order_id : '-' }}</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <h5><b>{{ $dataBillingTable ? $dataBillingTable->dinning_table_pos_title : '-' }}</b></h5>
                <table class="table table-sm">
                    <tbody>
                        <tr>
                            <th>#</th>
                            <th>Menu</th>
                            <th>Jumlah</th>
                            <th>Harga</th>
                            <th>Total</th>
                        </tr>
                        @if ($dataBillingPos)
                            @foreach ($dataBillingPos as $key => $item)
                                <tr>
                                    <td>{{ $key + 1 }}.</td>
                                    <td>{{ $item->menu_pos_title }}</td>
                                    <td>{{ $item->menu_pos_count }}</td>
                                    <td>{{ $item->menu_pos_price }}</td>
                                    <td>{{ $item->menu_pos_count * $item->menu_pos_price }}</td>
                                </tr>
                            @endforeach
                            <tr>
                                <th colspan="4" class="text-right">Total</th>
                                {{-- <td></td>
                                <td>{{ $dataBillingPos->sum('menu_pos_count') }}</td>
                                <td>{{ $dataBillingPos->sum('menu_pos_price') }}</td> --}}
                                <td>@currency($dataBillingIncomePos->total)</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
            <div class="modal-footer justify-content-right">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
