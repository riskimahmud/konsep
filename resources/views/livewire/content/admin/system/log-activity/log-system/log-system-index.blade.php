<div>
    <div class="card-body">
        <div class="row">
            @foreach ($data as $key => $item)
                <div class="col-12 col-sm-6 col-md-4 d-flex align-items-stretch flex-column">
                    <div class="card d-flex flex-fill card-{{ ApplicationHelper::color() }} card-outline">
                        <div class="card-header text-muted border-bottom-0">
                            <div class="card-tools">
                                <div
                                    class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                    <button wire:click="show('{{ $item->getFilename() }}')"
                                        class="btn btn-xs btn-warning"
                                        title="show"><i class="fas fa-search" target="_blank"></i></button>
                                    <button wire:click="download('{{ $item->getFilename() }}')"
                                            class="btn btn-xs btn-success"
                                            title="download"><i class="fas fa-download"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body pt-0">
                            <div class="row">
                                <div class="col-12">
                                    <h2 class="lead"></h2>
                                    <ul class="ml-4 mb-0 fa-ul text-muted">
                                        <li class="small text-sm"><span class="fa-li"><i
                                                    class="fas fa-lg fa-clock"></i></span>
                                            <b>Time : </b> {{ \Carbon\Carbon::parse(date('Y-m-d H:i:s', $item->getMTime()))->diffForHumans() }} <br>{{ date('d/M/Y h:m:s', $item->getMTime()) }}
                                        </li>
                                        <li class="small text-sm"><span class="fa-li"><i
                                                    class="fas fa-lg fa-code"></i></span>
                                            <b>Filename : </b> {{ $item->getFilename() }}
                                        </li>
                                        <li class="small text-sm"><span class="fa-li"><i
                                                    class="fas fa-lg fa-file"></i></span>
                                            <b>Size : </b> {{ LogActivity::formatSizeUnits($item->getSize()) }}
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <!-- /.card-body -->
    <div class="card-footer">
        {{ $footer }}
    </div>
    <!-- /.card-footer-->
</div>
