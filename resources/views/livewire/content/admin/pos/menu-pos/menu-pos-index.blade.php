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
                    <div class="col-sm-12 col-lg-3">
                        <!-- Default box -->
                        <div class="card card-{{ ApplicationHelper::color() }} card-outline">
                            <div class="card-header">
                                <h3 class="card-title">{{ 'Category ' . $title }}</h3>

                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool" data-card-widget="collapse"
                                        data-toggle="tooltip" title="Collapse">
                                        <i class="fas fa-minus"></i></button>
                                    <button type="button" class="btn btn-tool" data-card-widget="remove"
                                        data-toggle="tooltip" title="Remove">
                                        <i class="fas fa-times"></i></button>
                                </div>
                            </div>
                            <div class="card-body">
                                <form wire:submit.prevent="storeCategory" enctype="multipart/form-data">
                                    <div class="row">
                                        <div class="col-sm-12 col-md-3">
                                            <div class="form-group">
                                                <label>Posisi</label>
                                                <input type="number" wire:model="position_category" placeholder="1"
                                                    class="form-control form-control-sm @error('position_category') is-invalid @enderror"
                                                    required>
                                                @error('position_category')
                                                    <span class="invalid-feedback">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-9">
                                            <div class="form-group">
                                                <label>Icon</label>
                                                <input type="file" accept="image/png, image/gif, image/jpeg"
                                                    id="upload{{ $iteration }}" wire:model="photo_category"
                                                    placeholder="Category Menu..."
                                                    class="@error('photo_category') is-invalid @enderror"
                                                    {{ $this->categoryUpdate ? '' : 'required' }}>
                                                @error('photo_category')
                                                    <span class="invalid-feedback">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label>Nama</label>
                                                <div class="input-group">
                                                    <input type="text" wire:model="title_category"
                                                    placeholder="Category Menu..."
                                                    class="form-control form-control-sm @error('title_category') is-invalid @enderror"
                                                    required>
                                                <span class="input-group-append">
                                                    <button type="submit"
                                                        class="btn bg-{{ ApplicationHelper::color() }} btn-sm">{{ $this->categoryUpdate ? 'Update' : 'Submit' }}</button>
                                                </span>
                                                </div>
                                                @error('title_category')
                                                    <span class="invalid-feedback">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <table class="table table-sm">
                                    <tbody>
                                        @foreach ($dataCategory as $item)
                                            <tr>
                                                <td>{{ $item->position . '. ' . $item->title }}
                                                    <div class="float-right">
                                                        <button wire:click="editCategory('{{ $item->id }}')"
                                                            class="btn btn-xs btn-warning" title="edit"><i
                                                                class="fas fa-edit"></i></button>
                                                        <button wire:click="destroyCategory('{{ $item->id }}')"
                                                            class="btn btn-xs btn-danger" title="delete"><i
                                                                class="fas fa-trash"></i></button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <!-- /.card-body -->
                            <div class="card-footer">
                                {{-- {{ $footer }} --}}
                            </div>
                            <!-- /.card-footer-->
                        </div>
                        <!-- /.card -->
                    </div>
                    <div class="col-sm-12 col-lg-9">
                        <!-- Default box -->
                        <div class="card card-{{ ApplicationHelper::color() }} card-outline">
                            <div class="card-header">
                                <div class="btn-group mr-2">
                                    <button class="btn btn-sm bg-{{ ApplicationHelper::color() }}"
                                        wire:click.prevent="createMenu"><i class="fa fa-plus-circle"></i>
                                        Create</button>
                                </div>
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
                                                            <a href="{{ route('auth.pos.menu.image', $item->id) }}"
                                                                class="btn btn-xs btn-info" title="photo"><i
                                                                    class="fas fa-images"></i></a>
                                                            <a href="{{ route('auth.pos.menu.edit', $item->id) }}"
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
                                                                    <h2 class="lead">
                                                                        <b>{{ $item->title }}</b>
                                                                    </h2>
                                                                </div>
                                                            </div>
                                                            <ul class="ml-4 mb-0 fa-ul text-muted">
                                                                <li class="small text-sm"><span
                                                                        class="fa-li"><i
                                                                            class="fas fa-lg fa-tags"></i></span>
                                                                    <b>Price : </b>{{ $item->price }}
                                                                </li>
                                                                <li class="small text-sm"><span
                                                                        class="fa-li"><i
                                                                            class="fas fa-lg fa-utensils"></i></span>
                                                                    <b>Category :
                                                                    </b>{{ $item->getCategoryNames->pluck('title')->implode(', ') }}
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
