<div class="col-8 col-lg-8 col-sm-12">
    <!-- Default box -->
    <div class="card card-{{ ApplicationHelper::color() }} card-outline">
        <div class="card-header">
            <h3 class="card-title">{{ $title }}</h3>

            <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse" data-toggle="tooltip"
                    title="Collapse">
                    <i class="fas fa-minus"></i></button>
                <button type="button" class="btn btn-tool" data-card-widget="remove" data-toggle="tooltip"
                    title="Remove">
                    <i class="fas fa-times"></i></button>
            </div>
        </div>
        <div class="card-body" style="overflow-x:auto;">
            <div class="row">
                <div class="col-12">
                    <table class="table table-sm table-striped table-hover table-head-fixed text-nowrap text-left">
                        <tbody>
                            <tr>
                                <td><b>Tanggal</b> </td>
                                <td>{{ ': '.date('d M Y', strtotime($dateStart)) .' s/d '. date('d M Y', strtotime($dateEnd))}}</td>
                            </tr>
                            <tr>
                                <td><b>Pemasukan</b> </td>
                                <td>: @currency($dataSumIn)</td>
                            </tr>
                            <tr>
                                <td><b>Pengeluaran</b> </td>
                                <td>: @currency($dataSumOut)</td>
                            </tr>
                            <tr>
                                <td><b>Total</b> </td>
                                <td>: @currency($dataSumIn - ($dataSumOut))</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="col-6">
                    <div class="form-group">
                        <label>Dari</label>
                        <input type="date" wire:model="dateStart"
                            class="form-control form-control-sm @error('dateStart') is-invalid @enderror" required>
                        @error('dateStart')
                            <span class="invalid-feedback">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                    <table class="table table-sm table-striped table-hover table-head-fixed text-nowrap text-left">
                        <thead>
                            <tr>
                                <th style="width: 1%">No.</th>
                                <th>Tanggal</th>
                                <th>Pemasukan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($dataIn as $key => $item)
                                <tr>
                                    <td>{{ $key + 1 }}.</td>
                                    <td>{{ date('d M Y H:i', strtotime($item->created_at)) }}</td>
                                    <td>@currency($item->total)</td>
                                </tr>
                            @endforeach                            
                        </tbody>
                    </table>
                    {{ $footerDataIn }}
                    <div class="col-12 text-center">
                        <button wire:click="loadMore" class="btn btn-xs bg-{{ ApplicationHelper::color() }}"
                            {{ $perPage > $dataIn->count() ? 'hidden' : 'enable' }} title="load more"><i
                                class="fas fa-recycle"></i> Load More</button>
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-group">
                        <label>Sampai</label>
                        <input type="date" wire:model="dateEnd"
                            class="form-control form-control-sm @error('dateEnd') is-invalid @enderror" required>
                        @error('dateEnd')
                            <span class="invalid-feedback">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                    <table class="table table-sm table-striped table-hover table-head-fixed text-nowrap text-left">
                        <thead>
                            <tr>
                                <th style="width: 1%">No.</th>
                                <th>Tanggal</th>
                                <th>Pengeluaran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($dataOut as $key => $item)
                                <tr>
                                    <td>{{ $key + 1 }}.</td>
                                    <td>{{ date('d M Y H:i', strtotime($item->created_at)) }}</td>
                                    <td>@currency($item->total)</td>
                                </tr>
                            @endforeach                            
                        </tbody>
                    </table>
                    {{ $footerDataOut }}
                    <div class="col-12 text-center">
                        <button wire:click="loadMore" class="btn btn-xs bg-{{ ApplicationHelper::color() }}"
                            {{ $perPage > $dataOut->count() ? 'hidden' : 'enable' }} title="load more"><i
                                class="fas fa-recycle"></i> Load More</button>
                    </div>
                </div>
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
