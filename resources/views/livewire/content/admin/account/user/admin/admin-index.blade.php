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
                                {{-- <h3 class="card-title">Title</h3> --}}
                                <div class="btn-group mr-2">
                                    <a class="btn btn-sm bg-{{ ApplicationHelper::color() }}"
                                        href="{{ route('auth.account.user.admin.create') }}"><i
                                            class="fa fa-plus-circle"></i> Create</a>
                                </div>
                                <div class="btn-group mr-2">
                                    <button class="btn btn-sm btn-default @if ($bulkDisabled) disabled @endif" wire:click.prevent="destroySelected">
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
                                <div class="input-group input-group-sm">
                                    <input type="text" class="form-control" placeholder="Search"
                                        wire:model="searchTerm" />
                                    <div class="input-group-append">
                                        <button type="submit" class="btn btn-default"><i
                                                class="fas fa-search"></i></button>
                                    </div>
                                </div>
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
                                                            <button wire:click="resetpassword('{{ $item->id }}')"
                                                                class="btn btn-xs btn-info" title="reset password"><i
                                                                    class="fas fa-user-lock"></i></button>
                                                            <a href="{{ route('auth.account.user.admin.edit', $item->id) }}"
                                                                class="btn btn-xs btn-warning" title="edit"><i
                                                                    class="fas fa-edit"></i></a>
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
                                                                    <h2 class="lead"><b>{{ $item->name }}</b></h2>
                                                                </div>
                                                                <div class="col-2 col-md-2 col-sm-2">
                                                                    <div class="row">
                                                                        @if (Cache::has('is_online' . $item->id))
                                                                            <span class="badge bg-success"><i
                                                                                    class="fas fa-lg fa-circle"></i>
                                                                                Online</span>
                                                                        @else
                                                                            <span class="badge bg-danger"><i
                                                                                    class="fas fa-lg fa-dot-circle"></i>
                                                                                Offline</span>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <ul class="ml-4 mb-0 fa-ul text-muted">
                                                                <li class="small text-sm"><span class="fa-li"><i
                                                                            class="fas fa-lg fa-phone"></i></span>
                                                                    <b>Phone : </b>+ 62 - {{ $item->phone_number }}
                                                                </li>
                                                                <li class="small text-sm"><span class="fa-li"><i
                                                                            class="fas fa-lg fa-envelope"></i></span>
                                                                    <b>E-Mail : </b>{{ $item->email }}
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
                                                                <li class="small text-sm"><span class="fa-li"><i
                                                                            class="fas fa-lg fa-sign-in-alt"></i></span>
                                                                    <b>Last Login :
                                                                    </b>{{ \Carbon\Carbon::parse($item->last_login_at)->diffForHumans() }}
                                                                </li>
                                                                <li class="small text-sm"><span class="fa-li"><i
                                                                            class="fas fa-lg fa-desktop"></i></span>
                                                                    <b>IP : </b>{{ $item->last_login_ip }}
                                                                </li>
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