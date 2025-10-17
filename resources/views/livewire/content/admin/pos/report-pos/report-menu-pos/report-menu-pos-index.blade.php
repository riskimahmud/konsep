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
                   <div class="col-12 col-lg-12 col-sm-12">
    <!-- Default box -->
    <div class="card card-{{ ApplicationHelper::color() }} card-outline">
        <div class="card-header">
            <h3 class="card-title">{{ $menu }}</h3>

            <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse"
                    data-toggle="tooltip" title="Collapse">
                    <i class="fas fa-minus"></i></button>
                <button type="button" class="btn btn-tool" data-card-widget="remove"
                    data-toggle="tooltip" title="Remove">
                    <i class="fas fa-times"></i></button>
            </div>
        </div>
        <div class="card-body" style="overflow-x:auto;">
            
                <!--<div class="input-group input-group-sm">-->
                <!--    <input type="text" class="form-control" placeholder="Search"-->
                <!--        wire:model="searchTerm" />-->
                <!--    <div class="input-group-append">-->
                <!--        <button type="submit" class="btn btn-default"><i-->
                <!--                class="fas fa-search"></i></button>-->
                <!--    </div>-->
                <!--</div>-->
                
                <div class="col-6">
                    <div class="form-group">
                        <label>Total Produk Terjual {{ $datacount }}</label>
                    </div>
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
                </div>
            <table
                class="table table-sm table-striped table-hover table-head-fixed text-nowrap text-center">
                <thead>
                    <tr>
                        <th style="width: 1%">No.</th>
                        <th>Meja</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data as $key=>$item)
                        <tr>
                            <td>{{ $key + 1}}</td>
                            <td class="text-left">{{ $item->dinning_table_pos_title }}</td>
                            <td>{{ $item->created_at }}</td>
                        </tr>
                    @endforeach
                    
                </tbody>
            </table>
            <div class="col-12 text-center">
                <button wire:click="loadMore" class="btn btn-xs bg-{{ ApplicationHelper::color() }}"
                    {{ $perPage > $data->count() ? 'hidden' : 'enable' }} title="load more"><i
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

                    
                </div>
            </div>
        </section>
        <!-- /.content -->
    </div>
</div>
{!! ApplicationHelper::title($title) !!}