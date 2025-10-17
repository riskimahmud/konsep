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
                            <li class="breadcrumb-item"><a href="{{ route('auth.dashboard.index') }}" class="text-{{ ApplicationHelper::color() }}">Home</a></li>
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
                                    <a class="btn btn-sm bg-{{ ApplicationHelper::color() }}" href="{{ route('auth.access.role.create') }}"><i
                                            class="fa fa-plus-circle"></i> Create</a>
                                </div>
                                <div class="btn-group mr-2">
                                    <button class="btn btn-sm btn-default {{($bulkDisabled) ? 'disabled' : '' }}" wire:click.prevent="destroySelected">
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
                                            <div class="card d-flex flex-fill card-{{ ApplicationHelper::color() }} card-outline">
                                                <div class="card-header text-muted border-bottom-0">
                                                    <input type="checkbox" wire:model="selectedData"
                                                        value="{{ $item->id }}">
                                                    <div class="card-tools">
                                                        <div
                                                            class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                                            <a href="{{ route('auth.access.role.edit', $item->id) }}"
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
                                                            <h2 class="lead"><b>{{ $item->name }}</b></h2>
                                                            <ul class="ml-4 mb-0 fa-ul text-muted">
                                                                <li class="small text-sm"><span class="fa-li"><i
                                                                            class="fas fa-lg fa-user-lock"></i></span>
                                                                    <b>Permission : </b> {{ $item->getPermissionsNames() }}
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
                                            class="btn btn-xs bg-{{ ApplicationHelper::color() }}" {{ $perPage > $data->count() ? 'hidden' : 'enable' }}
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