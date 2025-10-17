<div class="wow zoomIn container">
    @foreach ($data as $item)
        <div class="row">
            <div class="col-6 col-lg-6">
                <b>{{ $item->title }}</b>
            </div><!-- /.col -->
            <div class="col-6 col-lg-6">
                <div class="float-right">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('member.category.index', $item->slug) }}">Lihat
                                Semua</a></li>
                    </ol>
                </div>
            </div><!-- /.col -->
            <div class="col-12">
                <div class="card-transparent">
                    <div class="scrolling-wrapper row flex-row flex-nowrap overflow-auto">
                        @foreach ($item->getMenu as $item)
                            <div class="wow zoomIn col-6 col-lg-2">
                                <div class="card">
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
                                                        <h6>
                                                            @if (strlen($item->title) > 20)
                                                                {{ substr($item->title, 0, 17) }} ...
                                                            @else
                                                                {{ $item->title }}
                                                            @endif
                                                        </h6>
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
                                    <button class="btn bg-{{ ApplicationHelper::color() }}" data-toggle="modal"
                                        data-target="#detailCategoryModal"
                                        wire:click="modalDetail('{{ $item->id }}')">
                                        <b>DETAIL</b>
                                    </button>
                                    <!-- /.card-body -->
                                </div>
                                <!-- /.card -->
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div><!-- /.row -->
    @endforeach
    @include('livewire.content.member.widget.menu.modal.menu-category-detail-index')
</div>
@push('stylesheets')
    <style>
        div.scrolling-wrapper {
            overflow: auto;
            white-space: nowrap;
        }

    </style>
@endpush
