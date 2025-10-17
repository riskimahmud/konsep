<div>
    <div class="card-header">
        {{-- <h3 class="card-title">Title</h3> --}}
        <div class="row">
            <div class="btn-group mr-2">
                <button class="btn btn-sm btn-default @if ($bulkDisabled) disabled @endif" wire:click.prevent="destroySelected">
                    <i class="fas fa-trash"></i> Delete Selected</button>
            </div>
            <div class="btn-group mr-2">
                <button class="btn btn-sm btn-default" wire:click.prevent="destroyAll">
                    <i class="fas fa-trash"></i> Delete All</button>
            </div>
        </div>
    </div>
    <div class="card-header">
        <div class="input-group input-group-sm">
            <input type="text" class="form-control" placeholder="Search" wire:model="searchTerm" />
            <div class="input-group-append">
                <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            @foreach ($data as $key => $item)
                <div class="col-12 col-sm-6 col-md-4 d-flex align-items-stretch flex-column">
                    <div class="card d-flex flex-fill card-{{ ApplicationHelper::color() }} card-outline">
                        <div class="card-header text-muted border-bottom-0">
                            <input type="checkbox" wire:model="selectedData" value="{{ $item->id }}">
                            <div class="card-tools">
                                <div
                                    class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                    <button wire:click="destroy('{{ $item->id }}')"
                                        class="btn btn-xs btn-danger {{ $bulkDisabled ? '' : 'disabled' }}"
                                        title="delete"><i class="fas fa-trash"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body pt-0">
                            <div class="row">
                                <div class="col-12">
                                    <h2 class="lead">
                                        <b>{{ $item->user_id != 1 ? $item->getNameUser->name : 'Anonymous' }}</b></h2>
                                    <ul class="ml-4 mb-0 fa-ul text-muted">
                                        <li class="small text-sm"><span class="fa-li"><i
                                                    class="fas fa-lg fa-clock"></i></span>
                                            <b>Time : </b> {{ $item->created_at->diffForHumans() }}
                                            <br>{{ $item->created_at->format('d/M/Y h:m:s') }}
                                        </li>
                                        <li class="small text-sm"><span class="fa-li"><i
                                                    class="fas fa-lg fa-code"></i></span>
                                            <b>Subject : </b> {{ $item->subject }}
                                        </li>
                                        <li class="small text-sm"><span class="fa-li"><i
                                                    class="fas fa-lg fa-globe"></i></span>
                                            <b>URL : </b> {{ $item->url }}
                                        </li>
                                        <li class="small text-sm"><span class="fa-li"><i
                                                    class="fas fa-lg fa-desktop"></i></span>
                                            <b>IP : </b>{{ $item->ip }}
                                        </li>
                                        <li class="small text-sm"><span class="fa-li"><i
                                                    class="fas fa-lg fa-envelope"></i></span>
                                            <b>User Agent : </b>{{ $item->agent }}
                                        </li>
                                        <li class="small text-sm">
                                            <span class="fa-li">
                                                <i class="fas fa-lg fa-user-md"></i>
                                            </span>
                                            <b>Status : </b>
                                            @if ($item->method == 'POST')
                                                <span class="badge bg-success">{{ $item->method }}</span>
                                            @else
                                                <span class="badge bg-info">{{ $item->method }}</span>
                                            @endif
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
            <div class="col-12 text-center">
                <button wire:click="loadMore" class="btn btn-xs bg-{{ ApplicationHelper::color() }}"
                    {{ $perPage > $data->count() ? 'hidden' : 'enable' }} title="load more"><i
                        class="fas fa-recycle"></i> Load More</button>
            </div>
        </div>
    </div>
    <!-- /.card-body -->
    <div class="card-footer">
        {{ $footer }}
    </div>
    <!-- /.card-footer-->
</div>
