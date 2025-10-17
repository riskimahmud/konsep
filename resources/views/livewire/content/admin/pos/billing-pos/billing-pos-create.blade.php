<div>
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>{{ $title }}</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('auth.dashboard.index') }}"
                                    class="text-{{ ApplicationHelper::color() }}">Home</a></li>
                            <li class="breadcrumb-item active">{{ $title }}</li>
                        </ol>
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-12 col-lg-3">
                        <!-- Default box -->
                        <div class="card card-{{ ApplicationHelper::color() }} card-outline">
                            <div class="card-header">
                                <h3 class="card-title">Menu Pos</h3>

                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool" data-card-widget="collapse"
                                        data-toggle="tooltip" title="Collapse">
                                        <i class="fas fa-minus"></i></button>
                                    <button type="button" class="btn btn-tool" data-card-widget="remove"
                                        data-toggle="tooltip" title="Remove">
                                        <i class="fas fa-times"></i></button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="input-group input-group-sm">
                                    <input type="text" class="form-control" placeholder="Search"
                                        wire:model="searchTerm" />
                                    <div class="input-group-append">
                                        <button type="submit" class="btn btn-default"><i
                                                class="fas fa-search"></i></button>
                                    </div>
                                </div>
                                <table class="table table-sm">
                                    <tbody>
                                        @foreach ($dataMenu as $item)
                                            <tr>
                                                <td>{{ $item->title }} <br> <b>@currency($item->price)</b>
                                                    <div class="float-right">
                                                        <button wire:click="storeMenu('{{ $item->id }}')"
                                                            class="btn btn-xs btn-{{ ApplicationHelper::color() }}"
                                                            title="add"><i class="fas fa-plus-circle"></i></button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <div class="col-12 text-center">
                                    <button wire:click="loadMore"
                                        class="btn btn-xs bg-{{ ApplicationHelper::color() }}"
                                        {{ $perPage > $dataMenu->count() ? 'hidden' : 'enable' }} title="load more"><i
                                            class="fas fa-recycle"></i> Load More</button>
                                </div>
                            </div>
                            <!-- /.card-body -->
                            <div class="card-footer">
                                {{ $footer }}
                            </div>
                            <!-- /.card-footer-->
                        </div>
                        <!-- /.card -->
                    </div>
                    <div class="col-sm-12 col-lg-9">
                        <!-- Default box -->
                        <div class="card card-{{ ApplicationHelper::color() }} card-outline">
                            <div class="card-header">
                                <h3 class="card-title">{{ $title }} ({{ $dataTable->title }})</h3>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool" data-card-widget="collapse"
                                        data-toggle="tooltip" title="Collapse">
                                        <i class="fas fa-minus"></i></button>
                                    <button type="button" class="btn btn-tool" data-card-widget="remove"
                                        data-toggle="tooltip" title="Remove">
                                        <i class="fas fa-times"></i></button>
                                </div>
                            </div>
                            <div class="card-body table-responsive p-0" style="overflow-x:auto;">
                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul>
                                            <li>{{ $errors->first() }}</li>
                                        </ul>
                                    </div>
                                @endif
                                <table
                                    class="table table-sm table-striped table-hover table-head-fixed text-nowrap text-center">
                                    <thead>
                                        <tr>
                                            <th style="width: 1%">
											
                                                <input type="checkbox" wire:model="selectAllStatus"
                                                    wire:click="selectAllStatusBilling('{{ $dataOrderId }}')">
											
                                            </th>
                                            {{-- <th style="width: 1%">No.</th> --}}
                                            <th>Menu</th>
                                            <th>Jumlah</th>
                                            <th>Harga</th>
                                            <th>Total</th>
                                            <th>Status Order</th>
                                            <th>Orderan</th>
                                            <th>#</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($data as $key => $item)
                                            <tr>
                                                <td>
										
                                                        <input type="checkbox" wire:model="statusBilling"
                                                        value="{{ $item->id }}">
                                            
												</td>
                                                {{-- <td>{{ $key + 1 }}.</td> --}}
                                                <td class="text-left">{{ $item->menu_pos_title }}</td>
                                                <td>
												
													@if ($item->menu_pos_status_order == 0)
                                                       <button wire:click="minusMenu('{{ $item->id }}')"
                                                        class="btn btn-xs btn-danger" title="delete"><i
                                                            class="fas fa-minus-circle"></i></button>
                                                    &nbsp; &nbsp;
                                                    {{ $item->menu_pos_count }} &nbsp; &nbsp;
                                                    <button wire:click="plusMenu('{{ $item->id }}')"
                                                        class="btn btn-xs btn-success" title="plus"><i
                                                            class="fas fa-plus-circle"></i></button>
                                                    @else
														
														<a href="http://127.0.0.1:8000/update/insertpinplus.php?id={{ $item->id }}"
                                                        class="btn btn-xs btn-danger" title="delete"><i
                                                            class="fas fa-minus-circle"></i></a>
                                                    &nbsp; &nbsp;
                                                    {{ $item->menu_pos_count }} &nbsp; &nbsp;
                                                    <a href="http://127.0.0.1:8000/update/insertpinplus.php?id={{ $item->id }}"
                                                        class="btn btn-xs btn-success" title="plus"><i
                                                            class="fas fa-plus-circle"></i></a>
                                                    @endif
												
                                                    
                                                </td>
                                                <td>@currency($item->menu_pos_price)</td>
                                                <td>@currency($item->menu_pos_count * $item->menu_pos_price)</td>
                                                <td>
                                                    @if ($item->menu_pos_status_order == 0)
                                                        <span class="badge badge-danger">Di order</span>
                                                    @else
                                                        <span class="badge badge-success">Di antar</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    {{ $item->created_at->diffForHumans() }}
                                                </td>
                                                <td>
													@if ($item->menu_pos_status_order == 0)
                                                        <button wire:click="destroyMenu('{{ $item->id }}')"
                                                        class="btn btn-xs btn-danger" title="delete"><i
                                                            class="fas fa-trash"></i></button>
                                                    @else
                                                        <a href="http://127.0.0.1:8000/update/insertpin.php?id={{ $item->id }}"
                                                        class="btn btn-xs btn-danger" target="_blank" title="delete"><i
                                                            class="fas fa-trash"></i></a>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="4" style="text-align:right"><b>Tanggal Transaksi</b> </td>
                                            <td colspan="3" style="text-align:left">: 
											
											
											<input type="datetime-local" 
                                                    wire:model="dataTableDate"
                                                    class="@error('dataTableDate') is-invalid @enderror" readonly required>
													
													
											
											<!----
											<input value="{{Carbon\Carbon::now()->format('Y-m-d').'T'.Carbon\Carbon::now()->format('H:i')}}"
													type="datetime-local"
                                                    wire:model="dataTableDate"
                                                    class="@error('dataTableDate') is-invalid @enderror" readonly required>
											---->
													
											</td>
                                        </tr>
                                        <tr>
                                            <td colspan="4" style="text-align:right"><b>Item</b> </td>
                                            <td colspan="3" style="text-align:left">: {{ $itemCount }}</td>
                                        </tr>
                                        <tr>
                                            <td colspan="4" style="text-align:right"><b>Subtotal</b> </td>
                                            <td colspan="3" style="text-align:left">: @currency($subTotal)</td>
                                        </tr>
                                        <tr>
                                            <td colspan="4" style="text-align:right"><b>Diskon</b> </td>
                                            <td colspan="3" style="text-align:left">:
                                                <input type="number" wire:model="discount" min="0"
                                                    class="@error('discount') is-invalid @enderror" required>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="4" style="text-align:right"><b>Total</b> </td>
                                            <td colspan="3" style="text-align:left">: @currency($total)</td>
                                        </tr>
                                        <tr>
                                            <td colspan="4" style="text-align:right"><b>Bayar</b> </td>
                                            <td colspan="3" style="text-align:left">:
                                                <input type="number" wire:model="cash"
                                                    class="@error('cash') is-invalid @enderror" required>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="4" style="text-align:right"><b>Kembalian</b> </td>
                                            <td colspan="3" style="text-align:left">: @currency($change)</td>
                                        </tr>
                                        <tr>
                                            <td colspan="4" style="text-align:left">
											
												<!---
                                                <button wire:click="orderBilling" class="btn btn-xs btn-danger"
                                                    title="order" {{ $buttonBilling ? '' : 'disabled' }}><i
                                                        class="fas fa-times"></i> Di order</button>
												--->
														
                                                <button wire:click="serveBilling" onclick="return confirm('Pesanan diantar?')" class="btn btn-xs btn-success"
                                                    title="serve" {{ $buttonBilling ? '' : 'disabled' }}><i
                                                        class="fas fa-check"></i> Di antar</button>
														
                                                <button data-toggle="modal" data-target="#changeBillingModal"
                                                    class="btn btn-xs btn-secondary" title="change"
                                                    {{ $buttonBilling ? '' : 'disabled' }}><i
                                                        class="fas fa-couch"></i> Pindah Meja</button>
                                            </td>
                                            <td colspan="3" style="text-align:left">
                                                <a href="{{ route('auth.pos.billing.print', [$dataOrderId, $discount, $cash, $dataTableDate]) }}"
                                                    target="_blank"
                                                    class="btn btn-xs btn-success {{ $buttonBilling ? '' : 'disabled' }}"
                                                    title="print"><i class="fas fa-print"></i> Billing</a>
                                                <button wire:click="storeBilling"
                                                    class="btn btn-xs btn-{{ ApplicationHelper::color() }}"
                                                    title="store" {{ $buttonBilling ? '' : 'disabled' }}><i
                                                        class="fas fa-save"></i> Submit</button>
                                                <a type="button" href="{{ route('auth.pos.billing.index') }}"
                                                    class="btn btn-default btn-sm">Cancel</a>
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>

                                {{-- Modal changeBilling --}}
                                <div wire:ignore.self class="modal fade" id="changeBillingModal"
                                    role="dialog" aria-labelledby="changeBillingModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h6 class="modal-title">Pindah Meja</h6>
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            {{-- <form wire:submit.prevent="changeBilling"> --}}
                                            <div class="modal-body">
                                                <div class="form-group row">
                                                    <label class="col-sm-2 col-form-label">Dari Meja</label>
                                                    <div class="col-sm-10">
                                                        <label class="form-control">{{ $dataTable->title }}</label>
                                                    </div>
                                                </div>
                                                <div class="form-group row" wire:ignore>
                                                    <label class="col-sm-2 col-form-label">Ke Meja</label>
                                                    <div class="col-sm-10">
                                                        <select wire:model="dinningTable" name="dinningTable"
                                                            class="form-control form-control-sm select2 select2-{{ ApplicationHelper::color() }} @error('dinningTable') is-invalid @enderror" data-dropdown-css-class="select2-{{ ApplicationHelper::color() }}" style="width: 100%;" required>
                                                            <option value="">-Pilih Meja-</option>
                                                            @foreach ($dataDinningTable as $item)
                                                                <option value="{{ $item->id }}">
                                                                    {{ $item->title }}</option>
                                                            @endforeach

                                                        </select>
                                                        @error('dinningTable')
                                                            <span class="invalid-feedback">
                                                                {{ $message }}
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer justify-content-right">
                                                <button wire:click="changeBilling"
                                                    class="btn bg-{{ ApplicationHelper::color() }} btn-sm">Submit</button>
                                                <button type="button" class="btn btn-default"
                                                    data-dismiss="modal">Close</button>
                                            </div>
                                            {{-- </form> --}}
                                        </div>
                                        <!-- /.modal-content -->
                                    </div>
                                    <!-- /.modal-dialog -->
                                </div>

                            </div>
                            <!-- /.card-body -->
                            <div class="card-footer">
                                {{-- {{ $footer }} --}}
                            </div>
                            <!-- /.card-footer-->
                        </div>
                        <!-- /.card -->
                    </div>
                </div>
            </div>
        </section>
        <!-- /.content -->
    </div>
</div>

{!! ApplicationHelper::title($dataTable->title) !!}

<!-- Select2 Change-->
@push('javascripts')
    <script>
        $(document).ready(function() 
		{
            $('.select2').select2();
            $('.select2').on('change', function(e) {
                // var data = $('.select2').select2("val");
                @this.set('dinningTable', e.target.value);
            });
        });
		
    </script>
@endpush
