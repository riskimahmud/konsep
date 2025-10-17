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
                                <h3 class="card-title">Create {{ $title }}</h3>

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
                                <form wire:submit.prevent="update">
                                    <div class="form-group">
                                        <label>Title</label>
                                        <input type="text" wire:model="title_name"
                                            class="form-control form-control-sm @error('title_name') is-invalid @enderror"
                                            placeholder="Insert Title" required>
                                        @error('title_name')
                                            <span class="invalid-feedback">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label>Price</label>
                                        <input type="number" wire:model="price"
                                            class="form-control form-control-sm @error('price') is-invalid @enderror"
                                            placeholder="Insert Price" required>
                                        @error('price')
                                            <span class="invalid-feedback">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label>Category</label>
                                        <div>
                                            <div class="tab-content">
                                                <div class="tab-pane active" id="tab_1">
                                                    @php $no = 1; @endphp
                                                    @forelse ($data as $item)
                                                        <input class="@error('category') is-invalid @enderror"
                                                            type="checkbox" wire:model="category.{{ $item->title }}"
                                                            value="{{ $item->id }}">
                                                        {{ ucfirst($item->title) }}<br>
                                                        @if ($no++ % 4 == 0)
                                                            <br>
                                                        @endif
                                                    @empty
                                                        <b>No Data Category</b>
                                                    @endforelse
                                                    @error('category')
                                                        <span class="invalid-feedback">
                                                            {{ $message }}
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group" wire:ignore>
                                        <label>Description</label>
                                        <div class="mb-3">
                                            <textarea rows="10"
                                                class="form-control @error('description') is-invalid @enderror"
                                                wire:model="description" name="description" id="description"
                                                autocomplete="off"></textarea>
                                        </div>
                                        @error('description')
                                            <span class="invalid-feedback">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>
                                    <button type="submit"
                                        class="btn bg-{{ ApplicationHelper::color() }} btn-sm">Submit</button>
                                    <a type="button" href="{{ route('auth.pos.menu.index') }}"
                                        class="btn btn-default btn-sm">Cancel</a>
                                </form>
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

@push('stylesheets')
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
@endpush
<!-- Select2 Change-->
@push('javascripts')
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#description').summernote({
                height: 200,
                codemirror: {
                    theme: 'monokai'
                },
                callbacks: {
                    onChange: function(contents, $editable) {
                        @this.set('description', contents);
                    }
                },
                toolbar: [
                    ['style', ['bold', 'italic', 'underline', 'clear']],
                    ['font', ['strikethrough', 'superscript', 'subscript']],
                    ['fontsize', ['fontsize']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['height', ['height']]
                ],
            });
        });
    </script>
@endpush
