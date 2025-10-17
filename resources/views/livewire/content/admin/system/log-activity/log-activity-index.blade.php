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
                        <div class="card card-{{ ApplicationHelper::color() }} card-tabs">
                            <div class="card-header p-0 pt-1">
                                <ul class="nav nav-tabs" id="custom-tabs-one-tab" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="custom-tabs-one-user-tab" data-toggle="pill"
                                            href="#custom-tabs-one-user" role="tab" aria-controls="custom-tabs-one-user"
                                            aria-selected="true">Log User</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="custom-tabs-one-system-tab" data-toggle="pill"
                                            href="#custom-tabs-one-system" role="tab"
                                            aria-controls="custom-tabs-one-system" aria-selected="false">Log System</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-body">
                                <div class="tab-content" id="custom-tabs-one-tabContent">
                                    <div class="tab-pane fade active show" id="custom-tabs-one-user" role="tabpanel"
                                        aria-labelledby="custom-tabs-one-user-tab">
                                        <livewire:content.admin.system.log-activity.log-user.log-user-index />
                                    </div>
                                    <div class="tab-pane fade" id="custom-tabs-one-system" role="tabpanel"
                                        aria-labelledby="custom-tabs-one-system-tab">
                                        <livewire:content.admin.system.log-activity.log-system.log-system-index />
                                    </div>
                                </div>
                            </div>
                            <!-- /.card -->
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