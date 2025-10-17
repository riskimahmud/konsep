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
                    <div class="col-sm-12 col-lg-12">
                        <!-- Default box -->
                        <div class="card card-{{ ApplicationHelper::color() }} card-outline">
                            <div class="card-header">
                                <h3 class="card-title">{{ $title }}</h3>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool" data-card-widget="collapse"
                                        data-toggle="tooltip" title="Collapse">
                                        <i class="fas fa-minus"></i></button>
                                    <button type="button" class="btn btn-tool" data-card-widget="remove"
                                        data-toggle="tooltip" title="Remove">
                                        <i class="fas fa-times"></i></button>
                                </div>
                            </div>
                            <div class="card-header">
                                <form wire:submit.prevent="store">
                                    <div class="form-group">
                                        <label>Tanggal</label>
                                        <input type="datetime-local" wire:model="dateCreated"
                                            class="form-control form-control-sm @error('dateCreated') is-invalid @enderror"
                                            required>
                                        @error('dateCreated')
                                            <span class="invalid-feedback">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label>Title</label>
                                        <input type="text" wire:model="title_expenditure" placeholder="Title..."
                                            class="form-control form-control-sm @error('title_expenditure') is-invalid @enderror"
                                            required>
                                        @error('title_expenditure')
                                            <span class="invalid-feedback">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label>Jumlah</label>
                                        <input type="number" wire:model="count" placeholder="10000"
                                            class="form-control form-control-sm @error('count') is-invalid @enderror"
                                            required>
                                        @error('count')
                                            <span class="invalid-feedback">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label>Harga</label>
                                        <input type="number" wire:model="price" placeholder="10000"
                                            class="form-control form-control-sm @error('price') is-invalid @enderror"
                                            required>
                                        @error('price')
                                            <span class="invalid-feedback">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label>Description</label>
                                        <input type="text" wire:model="description" placeholder="10000"
                                            class="form-control form-control-sm @error('description') is-invalid @enderror"
                                            required>
                                        @error('description')
                                            <span class="invalid-feedback">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>
                                    <button type="submit"
                                        class="btn bg-{{ ApplicationHelper::color() }} btn-sm">{{ $this->update ? 'Update' : 'Submit' }}</button>
                                </form>
                            </div>
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-12">
                                        <table
                                            class="table table-sm table-striped table-hover table-head-fixed text-nowrap text-left">
                                            <tbody>
                                                <tr>
                                                    <td><b>Tanggal</b> </td>
                                                    <td>{{ ': ' . date('d M Y', strtotime($dateStart)) . ' s/d ' . date('d M Y', strtotime($dateEnd)) }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><b>Total</b> </td>
                                                    <td>: @currency($dataSum)</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="col-4">
                                        <div class="form-group">
                                            <label>Cari Title</label>
                                            <div class="input-group input-group-sm">
                                                <input type="text" class="form-control" placeholder="Search"
                                                    wire:model="searchTerm" />
                                                <div class="input-group-append">
                                                    <button type="submit" class="btn btn-default"><i
                                                            class="fas fa-search"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="form-group">
                                            <label>Dari</label>
                                            <input type="date" wire:model="dateStart"
                                                class="form-control form-control-sm @error('dateStart') is-invalid @enderror"
                                                required>
                                            @error('dateStart')
                                                <span class="invalid-feedback">
                                                    {{ $message }}
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="form-group">
                                            <label>Sampai</label>
                                            <input type="date" wire:model="dateEnd"
                                                class="form-control form-control-sm @error('dateEnd') is-invalid @enderror"
                                                required>
                                            @error('dateEnd')
                                                <span class="invalid-feedback">
                                                    {{ $message }}
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>No.</th>
                                                <th>Tanggal</th>
                                                <th>Title</th>
                                                <th>Total</th>
                                                <th>#</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($data as $key => $item)
                                                <tr>
                                                    <td>{{ $key + 1 }}.</td>
                                                    <td>{{ date('d M Y H:i:s', strtotime($item->created_at)) }}</td>
                                                    <td>{{ $item->title }}</td>
                                                    <td>@currency($item->total)</td>
                                                    <td>
                                                            <button wire:click="edit('{{ $item->id }}')"
                                                                class="btn btn-xs btn-warning" title="edit"><i
                                                                    class="fas fa-edit"></i></button>
                                                            <button wire:click="destroy('{{ $item->id }}')"
                                                                class="btn btn-xs btn-danger" title="delete"><i
                                                                    class="fas fa-trash"></i></button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>

                                    <div class="col-12 text-center">
                                        <button wire:click="loadMore"
                                            class="btn btn-xs bg-{{ ApplicationHelper::color() }}"
                                            {{ $perPage > $data->count() ? 'hidden' : 'enable' }}
                                            title="load more"><i class="fas fa-recycle"></i> Load More</button>
                                    </div>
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