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
                                        <a class="nav-link active" id="custom-tabs-one-company-tab" data-toggle="pill"
                                            href="#custom-tabs-one-company" role="tab" aria-controls="custom-tabs-one-company"
                                            aria-selected="true">Company</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="custom-tabs-one-application-tab" data-toggle="pill"
                                            href="#custom-tabs-one-application" role="tab"
                                            aria-controls="custom-tabs-one-application" aria-selected="false">Application</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-body">
                                <div class="tab-content" id="custom-tabs-one-tabContent">
                                    <div class="tab-pane fade active show" id="custom-tabs-one-company" role="tabpanel"
                                        aria-labelledby="custom-tabs-one-company-tab">
                                        <livewire:content.admin.system.website.company.company-index />
                                    </div>
                                    <div class="tab-pane fade" id="custom-tabs-one-application" role="tabpanel"
                                        aria-labelledby="custom-tabs-one-application-tab">
                                        <livewire:content.admin.system.website.application.application-index />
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