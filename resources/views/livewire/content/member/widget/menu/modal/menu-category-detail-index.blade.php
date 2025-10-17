<div wire:ignore.self class="modal fade" id="detailCategoryModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title">{{ ApplicationHelper::company_name() }}</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <h5><b>{{ $modalCategoryId ? $modalCategoryId->title : '-' }}</b></h5>
                <table class="table table-sm">
                    <tbody>
                        <tr>
                            <td>Harga </td>
                            <td> : {{ $modalCategoryId ? $modalCategoryId->price : '-' }}</td>
                        </tr>
                        <tr>
                            <td>Terjual </td>
                            <td> : {{ $modalCategoryId ? $modalCategoryId->sold_out : '-' }}</td>
                        </tr>
                        <tr>
                            <td colspan="2">Deskripsi </td>
                        </tr>
                        <tr>
                            <td colspan="2">{!! $modalCategoryId ? $modalCategoryId->description : '-' !!} </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer justify-content-right">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>