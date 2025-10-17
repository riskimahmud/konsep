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
                    <div class="col-12">
                        <!-- Default box -->
                        <div class="card card-{{ ApplicationHelper::color() }} card-outline">
                            <div class="card-header">
                                {{-- <h3 class="card-title">{{ $title }}</h3> --}}
                                <div class="btn-group mr-2">
                                    <button class="btn btn-sm btn-default"
                                        wire:click.prevent="allSelected('{{ !$selectAllCheck }}')">
                                        <i
                                            class="{{ $selectAllCheck ? 'fas fa-times-circle' : 'fa fa-check-circle' }}"></i>
                                        {{ $selectAllCheck ? 'All UnSelected' : 'All Selected' }}</button>
                                </div>

                                <div class="btn-group mr-2">
                                    <button class="btn btn-sm btn-default @if ($bulkDisabled) disabled @endif"
                                        wire:click.prevent="destroySelected">
                                        <i class="fas fa-trash"></i> Delete Selected</button>
                                </div>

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
                                <form wire:submit.prevent="store" enctype="multipart/form-data">
                                    <div class="form-group">
                                        <label>Title</label>
                                        <input type="text" wire:model="title_name"
                                            class="form-control form-control-sm @error('title_name') is-invalid @enderror"
                                            placeholder="Insert Title" required>
                                        @error('title_name')
                                            <span class="invalid-feedback">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label>Link URL</label>
                                        <input type="text" wire:model="link"
                                            class="form-control form-control-sm @error('link') is-invalid @enderror"
                                            placeholder="Insert Link">
                                        @error('link')
                                            <span class="invalid-feedback">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="row form-group">
                                        <div class="col-12">
                                            <label>Barcode Photo</label>
                                        </div>
                                        <div class="col-12">
                                            <input type="file" wire:model="photo" id="upload{{ $iteration }}"
                                                accept="image/png, image/gif, image/jpeg"
                                                {{ $this->statusUpdate ? '' : 'Required' }}>
                                        </div>
                                        <div class="col-12">
                                            <label>*File maksimal 2MB (2480*3508)</label>
                                        </div>
                                        @error('photo')
                                            <span class="invalid-feedback">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>
                                    <button type="submit"
                                        class="btn bg-{{ ApplicationHelper::color() }} btn-sm">{{ $this->statusUpdate ? 'Update' : 'Submit' }}</button>
                                </form>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    @foreach ($data as $key => $item)
                                        <div class="col-12 col-sm-6 col-md-4 d-flex align-items-stretch flex-column">
                                            <div
                                                class="card d-flex flex-fill card-{{ ApplicationHelper::color() }} card-outline">
                                                <div class="card-header text-muted border-bottom-0">
                                                    <input type="checkbox" wire:model="selectedData"
                                                        value="{{ $item->id }}">
                                                    <div class="card-tools">
                                                        <div
                                                            class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                                            @if ($item->status == true)
                                                                <input wire:click="status('{{ $item->id }}')"
                                                                    type="checkbox" class="custom-control-input"
                                                                    id="status.{{ $item->id }}" title="Active"
                                                                    checked>
                                                                <label class="custom-control-label"
                                                                    for="status.{{ $item->id }}"></label>
                                                            @else
                                                                <input wire:click="status('{{ $item->id }}')"
                                                                    type="checkbox" class="custom-control-input"
                                                                    id="status.{{ $item->id }}" title="Non Active">
                                                                <label class="custom-control-label"
                                                                    for="status.{{ $item->id }}"></label>
                                                            @endif
                                                           {{-- <button wire:click="edit('{{ $item->id }}')"
                                                                class="btn btn-xs btn-success" title="edit"><i
                                                                    class="fas fa-qrcode"></i></button> --}}
                                                            <button wire:click="edit('{{ $item->id }}')"
                                                                class="btn btn-xs btn-warning" title="edit"><i
                                                                    class="fas fa-edit"></i></button>
                                                            <button wire:click="destroy('{{ $item->id }}')"
                                                                class="btn btn-xs btn-danger {{ $bulkDisabled ? '' : 'disabled' }}"
                                                                title="delete"><i class="fas fa-trash"></i></button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card-body pt-0">
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <div class="row">
                                                                <div class="col-10 col-md-10 col-sm-10">
                                                                    <h2 class="lead">
                                                                        <b>{{ $item->name }}</b>
                                                                    </h2>
                                                                </div>
                                                            </div>
                                                            <ul class="ml-4 mb-0 fa-ul text-muted">
                                                                <li class="small text-sm"><span
                                                                        class="fa-li"><i
                                                                            class="fas fa-lg fa-clipboard"></i></span>
                                                                    <b>Title : </b>{{ $item->title }}
                                                                </li>
                                                                <li class="small text-sm"><span
                                                                        class="fa-li"><i
                                                                            class="fas fa-lg fa-link"></i></span>
                                                                    <b>Link : </b>{{ $item->link }}
                                                                </li>
                                                                <li class="small text-sm">
                                                                    <span class="fa-li">
                                                                        <i class="fas fa-lg fa-power-off"></i>
                                                                    </span>
                                                                    <b>Status : </b>
                                                                    @if ($item->status == true)
                                                                        <span class="badge bg-success">Active</span>
                                                                    @else
                                                                        <span class="badge bg-danger">Non Active</span>
                                                                    @endif
                                                                </li>
                                                                <img src="{{ asset('/storage/thumbnail/' . $item->photo_url) }}"
                                                                    class="img-fluid" alt="{{ $item->title }}">
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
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