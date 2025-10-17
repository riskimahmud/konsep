<div>
    <div class="content-header">
        <livewire:content.member.widget.carousel.carousel-index />
    </div>
    <div class="container">
        <div class="content">
            <div class="row">
                <div class="col-6 col-lg-6">
                    <h6><b>Kategori ({{ $title }}) </b></h6>
                </div>
                <div class="col-6 col-lg-6">
                    <div class="float-right" wire:ignore>
                        <select wire:model="categoryId" name="categoryId"
                            class="form-control form-control-sm selectCategory select2-{{ ApplicationHelper::color() }} @error('userId') is-invalid @enderror"
                            data-dropdown-css-class="select2-{{ ApplicationHelper::color() }}" style="width: 100%;"
                            required>
                            <option value="All">-Pilih Kategori-</option>
                            <option value="All">Semua</option>
                            @foreach ($dataCategory as $item)
                                <option value="{{ $item->slug }}">
                                    {{ $item->title }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-12">
                    <br>
                    <div class="input-group input-group-sm">
                        <input type="text" class="wow zoomIn form-control" placeholder="Search" wire:model="searchTerm" />
                        <div class=" wow zoomIn input-group-append">
                            <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <br>
                    <div class="card-transparent">
                        <div class="row">
                            @if ($title == 'All')
                                @foreach ($data as $item)
                                    <div class="col-6 col-lg-2">
                                        <div class="wow zoomIn card">
                                            @if ($item->getPhotoOne)
                                                <img src="{{ asset('/storage/thumbnail/' . $item->getPhotoOne->photo_url) }}"
                                                    class="img-fluid rounded-top" alt="{{ $item->title }}">
                                            @else
                                                <img src="{{ asset('/storage/website/alfaicon.svg') }}"
                                                    class="img-fluid rounded-top" alt="{{ $item->title }}">
                                            @endif
                                            <!-- /.card-header -->
                                            <div class="card-body">
                                                <table>
                                                    <tbody>
                                                        <tr>
                                                            <td>
                                                                <h6>{{ $item->title }}</h6>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <h6><b>@currency($item->price)</b></h6>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Terjual {{ $item->sold_out }}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <button class="btn bg-{{ ApplicationHelper::color() }}"
                                                data-toggle="modal" data-target="#detailCategoryModal"
                                                wire:click="modalDetail('{{ $item->id }}')">
                                                <b>DETAIL</b>
                                            </button>
                                            <!-- /.card-body -->
                                        </div>
                                        <!-- /.card -->
                                    </div>
                                @endforeach
                            @else
                                @foreach ($data as $item)
                                    <div class="col-6 col-lg-2">
                                        <div class="card">
                                            @if ($item->getMenu->getPhotoOne)
                                                <img src="{{ asset('/storage/thumbnail/' . $item->getMenu->getPhotoOne->photo_url) }}"
                                                    class="img-fluid rounded-top" alt="{{ $item->getMenu->title }}">
                                            @else
                                                <img src="{{ asset('/storage/website/alfaicon.svg') }}"
                                                    class="img-fluid rounded-top" alt="{{ $item->getMenu->title }}">
                                            @endif
                                            <!-- /.card-header -->
                                            <div class="card-body">
                                                <table>
                                                    <tbody>
                                                        <tr>
                                                            <td>
                                                                <h6>{{ $item->getMenu->title }}</h6>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <h6><b>@currency($item->getMenu->price)</b></h6>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Terjual {{ $item->getMenu->sold_out }}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <button class="btn bg-{{ ApplicationHelper::color() }}"
                                                data-toggle="modal" data-target="#detailCategoryModal"
                                                wire:click="modalDetail('{{ $item->getMenu->id }}')">
                                                <b>DETAIL</b>
                                            </button>
                                            <!-- /.card-body -->
                                        </div>
                                        <!-- /.card -->
                                    </div>
                                @endforeach
                            @endif
                            @include('livewire.content.member.widget.menu.modal.menu-category-detail-index')

                            <div class="col-12 text-center">
                                <button wire:click="loadMore" class="btn btn-xs bg-{{ ApplicationHelper::color() }}"
                                    {{ $perPage > $data->count() ? 'hidden' : 'enable' }} title="load more"><i
                                        class="fas fa-recycle"></i> Load More</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {!! ApplicationHelper::title($title) !!}
    @push('javascripts')
        <script>
            $(document).ready(function() {
                $('.selectCategory').select2();
                $('.selectCategory').on('change', function(e) {
                    @this.set('categoryId', e.target.value);
                });
            });
        </script>
    @endpush
