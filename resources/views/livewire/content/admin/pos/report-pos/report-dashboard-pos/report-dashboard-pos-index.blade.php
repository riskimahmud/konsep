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

                <div class="row justify-content-center">
                    <div class="col-12 col-sm-12 col-md-3">
                        <div class="info-box">
                            <span
                                class="info-box-icon bg-{{ ApplicationHelper::color() }} elevation-1"><i
                                    class="fas fa-smile"></i></span>

                            <div class="info-box-content">
                                <span class="info-box-text">Pemasukan</span>
                                <span class="info-box-number">
                                    @currency($income->sum('total'))
                                </span>
                            </div>
                            <!-- /.info-box-content -->
                        </div>
                        <!-- /.info-box -->
                    </div>
                    <!-- /.col -->
                    <div class="col-12 col-sm-12 col-md-3">
                        <div class="info-box mb-3">
                            <span
                                class="info-box-icon bg-{{ ApplicationHelper::color() }} elevation-1"><i
                                    class="fas fa-sad-cry"></i></span>

                            <div class="info-box-content">
                                <span class="info-box-text">Pengeluaran</span>
                                <span class="info-box-number">@currency($expenditure->sum('total'))</span>
                            </div>
                            <!-- /.info-box-content -->
                        </div>
                        <!-- /.info-box -->
                    </div>
                    <!-- /.col -->

                    <!-- fix for small devices only -->
                    <div class="clearfix hidden-md-up"></div>

                    <div class="col-12 col-sm-12 col-md-3">
                        <div class="info-box mb-3">
                            <span
                                class="info-box-icon bg-{{ ApplicationHelper::color() }} elevation-1"><i
                                    class="fas fa-coins"></i></span>

                            <div class="info-box-content">
                                <span class="info-box-text">Total</span>
                                <span class="info-box-number">@currency($income->sum('total') - $expenditure->sum('total'))</span>
                            </div>
                            <!-- /.info-box-content -->
                        </div>
                        <!-- /.info-box -->
                    </div>
                    <!-- /.col -->
                </div>

                <div class="row">
                    <livewire:content.admin.pos.report-pos.report-wigdet-pos.report-widget-menu-pos />
                    <livewire:content.admin.pos.report-pos.report-wigdet-pos.report-widget-in-out-pos />

                    
                </div>
            </div>
        </section>
        <!-- /.content -->
    </div>
</div>
{!! ApplicationHelper::title($title) !!}