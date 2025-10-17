<div class="col-4 col-lg-4 col-sm-12">
    <!-- Default box -->
    <div class="card card-{{ ApplicationHelper::color() }} card-outline">
        <div class="card-header">
            <h3 class="card-title">Menu Pos</h3>

            <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse"
                    data-toggle="tooltip" title="Collapse">
                    <i class="fas fa-minus"></i></button>
                <button type="button" class="btn btn-tool" data-card-widget="remove"
                    data-toggle="tooltip" title="Remove">
                    <i class="fas fa-times"></i></button>
            </div>
        </div>
        <div class="card-body" style="overflow-x:auto;">
            
                <div class="input-group input-group-sm">
                    <input type="text" class="form-control" placeholder="Search"
                        wire:model="searchTerm" />
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-default"><i
                                class="fas fa-search"></i></button>
                    </div>
                </div>
            <table
                class="table table-sm table-striped table-hover table-head-fixed text-nowrap text-center">
                <thead>
                    <tr>
                        <th style="width: 1%">No.</th>
                        <th>Menu</th>
                        <th>Terjual</th>
                        <th>Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data as $key=>$item)
                        <tr>
                            <td>{{ $key + 1}}</td>
                            <td class="text-left">{{ $item->title }}</td>
                            <td>{{ $item->sold_out }}</td>
                            <td><a href="{{ route('auth.pos.report.menu.index', $item->title) }}"
                                                                class="btn btn-xs btn-info" title="edit"><i
                                                                    class="fas fa-info"></i></a></td>
                        </tr>
                    @endforeach
                    
                </tbody>
            </table>
            <div class="col-12 text-center">
                <button wire:click="loadMore" class="btn btn-xs bg-{{ ApplicationHelper::color() }}"
                    {{ $perPage > $data->count() ? 'hidden' : 'enable' }} title="load more"><i
                        class="fas fa-recycle"></i> Load More</button>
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