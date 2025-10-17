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

                                    <div class="col-12 col-sm-6 col-md-12 d-flex align-items-stretch flex-column">
                                        <div class="row">
                                            @foreach ($data as $key => $item)
                                                @if ($item->getStatus() && $item->getOrder())
                                                    <div
                                                        class="col-12 col-sm-6 col-md-2 d-flex align-items-stretch flex-column">
                                                        <div
                                                            class="card d-flex flex-fill card-{{ ApplicationHelper::color() }} card-outline bg-info ">
                                                            <div class="card-header text-muted border-bottom-0">
                                                                <div class="card-tools">
                                                                    <div
                                                                        class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                                                        @if ($item->getStatus())
                                                                            <span class="badge bg-light"><i
                                                                                    class="fas fa-lg fa-circle"></i>
                                                                                Online</span>
                                                                        @else
                                                                            <span class="badge bg-light"><i
                                                                                    class="fas fa-lg fa-dot-circle"></i>
                                                                                Offline</span>
                                                                        @endif
                                                                        <a href="{{ route('auth.pos.billing.create', $item->id) }}"
                                                                            class="btn btn-xs btn-warning"
                                                                            title="billing"><i
                                                                                class="fas fa-concierge-bell"></i></a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="card-body pt-0">
                                                                <div class="row">
                                                                    <div class="col-12">
                                                                        <div class="row">
                                                                            <div class="col-10 col-md-10 col-sm-10">
                                                                                <h2 class="lead">
                                                                                    <b>{{ $item->title }}</b>
                                                                                </h2>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-12 d-flex align-items-stretch flex-column">
                                        <div class="row">
                                            @foreach ($data as $key => $item)
                                                @if ($item->getStatus() && !$item->getOrder())
                                                    <div
                                                        class="col-12 col-sm-6 col-md-2 d-flex align-items-stretch flex-column">
                                                        <div
                                                            class="card d-flex flex-fill card-{{ ApplicationHelper::color() }} card-outline bg-success ">
                                                            <div class="card-header text-muted border-bottom-0">
                                                                <div class="card-tools">
                                                                    <div
                                                                        class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                                                        @if ($item->getStatus())
                                                                            <span class="badge bg-light"><i
                                                                                    class="fas fa-lg fa-circle"></i>
                                                                                Online</span>
                                                                        @else
                                                                            <span class="badge bg-light"><i
                                                                                    class="fas fa-lg fa-dot-circle"></i>
                                                                                Offline</span>
                                                                        @endif
                                                                        <a href="{{ route('auth.pos.billing.create', $item->id) }}"
                                                                            class="btn btn-xs btn-warning"
                                                                            title="billing"><i
                                                                                class="fas fa-concierge-bell"></i></a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="card-body pt-0">
                                                                <div class="row">
                                                                    <div class="col-12">
                                                                        <div class="row">
                                                                            <div class="col-10 col-md-10 col-sm-10">
                                                                                <h2 class="lead">
                                                                                    <b>{{ $item->title }}</b>
                                                                                </h2>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-12 d-flex align-items-stretch flex-column">
                                        <div class="row">
                                            @foreach ($data as $key => $item)
                                                @if (!$item->getStatus())
                                                    <div
                                                        class="col-12 col-sm-6 col-md-2 d-flex align-items-stretch flex-column">
                                                        <div
                                                            class="card d-flex flex-fill card-{{ ApplicationHelper::color() }} card-outline bg-danger ">
                                                            <div class="card-header text-muted border-bottom-0">
                                                                <div class="card-tools">
                                                                    <div
                                                                        class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                                                        @if ($item->getStatus())
                                                                            <span class="badge bg-light"><i
                                                                                    class="fas fa-lg fa-circle"></i>
                                                                                Online</span>
                                                                        @else
                                                                            <span class="badge bg-light"><i
                                                                                    class="fas fa-lg fa-dot-circle"></i>
                                                                                Offline</span>
                                                                        @endif
                                                                        <a href="{{ route('auth.pos.billing.create', $item->id) }}"
                                                                            class="btn btn-xs btn-warning"
                                                                            title="billing"><i
                                                                                class="fas fa-concierge-bell"></i></a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="card-body pt-0">
                                                                <div class="row">
                                                                    <div class="col-12">
                                                                        <div class="row">
                                                                            <div class="col-10 col-md-10 col-sm-10">
                                                                                <h2 class="lead">
                                                                                    <b>{{ $item->title }}</b>
                                                                                </h2>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                            @endforeach
                                            <div class="col-12 text-center">
                                                <button wire:click="loadMore"
                                                    class="btn btn-xs bg-{{ ApplicationHelper::color() }}"
                                                    {{ $perPage > $data->count() ? 'hidden' : 'enable' }}
                                                    title="load more"><i class="fas fa-recycle"></i> Load More</button>
                                            </div>
                                        </div>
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