@extends('template')
@section('title')
    MAPROD | Data Manajement Resep
@endsection
@section('content')
    <!-- Page Heading -->
    <h1 class="h3 mb-2 text-gray-800">Data Manajement Resep</h1>
    <p class="mb-4">Ini adalah data manajement Resep.</p>

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Manajement Resep</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered global-table" id="tableResep" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="12%"><a href="javascript:void(0);" class="btn btn-primary btn-circle add-modal"
                                    data-jenis="resep" data-url="{{ route('modal') }}"><i class="fa fa-plus"></i></a></th>
                            <th>Nama</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>

                @component('components.modal')
                    @slot('id_modal', 'myModal')
                    @slot('id_form', 'form')
                    @slot('size_modal', 'modal_size')
                    @slot('title_modal', 'modal_title')
                    @slot('body_modal', 'modal_body')
                    @slot('footer_modal', 'modal_footer')
                @endcomponent

            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        let option = '';
        $(document).ready(function() {
            $('#tableResep').DataTable({
                ordering: false,
                responsive: true,
                processing: true,
                serverSide: true,
                saveState: true,
                ajax: '{{ route('tableResep') }}',
                columns: [{
                        data: 'DT_RowIndex',
                        searchable: false
                    },
                    {
                        data: 'actions',
                        searchable: false
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                ],
                language: {
                    searchPlaceholder: 'Search...',
                    sSearch: '',
                    lengthMenu: '_MENU_ items/page',
                }
            });

            $('.dataTables_length select').select2({
                minimumResultsForSearch: Infinity
            });
        });

        $(document).ready(function() {
        $.ajax({
            type: "GET",
            url: '{{url('/getBahan')}}',
            success: function (data) {
                option = data;
                // $('#list-barang').append(data);
                
            },
            error: function (response) {
                console.log(response);
                    swal({
                        icon: 'error',
                        text: 'Gagal Membuka modal.',
                        title: 'Maaf',
                    });
            },
        });
    });

        $(document).on('click', '.add-resep', function(e) {
            // $('#dynamic-resep > div').find('div .resep').remove()
            $('#dynamic-resep').append(
                '<div class="row resep" id="resep-'+($('.resep').length + 1)+'">'
                    +'<div class="col-lg-4">'
                            +'<div class="form-group has-error">'
                                +'<label class="form-control-label">Bahan : <span style="color: red">*</span></label>'
                                +'<select class="custom-select" name="id_bahan[]">'
                                +'<option disabled selected>-- Silahkan pilih bahan --</option>'
                                +option
                                +'</select>'
                                +'<span class="has-error help-block"></span>'
                            +'</div>'
                        +'</div>'
                    +'<div class="col-lg-4">'
                        +'<div class="form-group has-error">'
                            +'<label class="form-control-label">kuantitas : <span style="color: red">*</span></label>'
                            +'<input autocomplete="off" class="form-control" type="text" name="qty[]" value="" placeholder="Masukan Nama" required>'
                            +'<span class="has-error help-block"></span>'
                        +'</div>'
                    +'</div>'
                    +'<div class="col-lg-3">'
                        +'<div class="form-group has-error">'
                            +'<label class="form-control-label">Satuan : <span style="color: red">*</span></label>'
                            +'<input autocomplete="off" class="form-control" type="text" name="unit[]" placeholder="Masukan Unit" required>'
                            +'<span class="has-error help-block"></span>'
                        +'</div>'
                    +'</div>'
                    +'<div class="col-lg-1">'
                        +'<button class="btn btn-danger btn-circle hapus-bahan" data-id="resep-'+($('.resep').length + 1)+'" ><i class="fas fa-trash"></i></button>'
                    +'</div>'
                +'</div>'
            );
        });

        $(document).on('click', '.hapus-bahan', function(e) {
            console.log($(this).data('id'));
            $('#'+$(this).data('id')).remove();
        });
    </script>
@endsection
