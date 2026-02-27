@extends('welcome')
@section('konten')
    <div class="pc-content">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h5 class="mb-0">{{ $title }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <div class="justify-content-between mb-3 d-flex">
                            <button class="btn btn-sm btn-primary" id="btn-add">Tambah Supplier</button>
                            <form action="{{ route('suppliers') }}" method="GET">
                                <div class="input-group">
                                    <input type="text" class="form-control" placeholder="Cari" name="search"
                                        value="{{ request('search') }}" />
                                    <button class="btn btn-outline-secondary">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-de">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Alamat</th>
                                        <th>Telepone</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data as $item)
                                        <tr>
                                            <td>{{ $data->firstItem() + $loop->index }}</td>
                                            <td>{{ $item->nama }}</td>
                                            <td>{{ $item->alamat }}</td>
                                            <td>{{ $item->telepon }}</td>
                                            <td>
                                                <button data-id="{{ $item->id }}"
                                                    class="btn btn-warning bt-edit">Edit</button>
                                            </td>
                                        </tr>
                                    @endforeach
                                    @if ($data->count() == 0)
                                        <tr>
                                            <td colspan="5" class="text-center">Tidak ada data</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-end mt-3">
                            {{ $data->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="modalSuppliers" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form id="formSupplier" data-parsley-validate>
                    @csrf
                    <input type="hidden" name="id" id="id" value="">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalCenterTitle"></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="supplier" class="form-label">Nama Supplier</label>
                            <input type="text" class="form-control text-uppercase" id="supplier" name="nama" required
                                autocomplete="off">
                        </div>
                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            <input type="text" class="form-control text-uppercase" id="alamat" name="alamat" required
                                autocomplete="off">
                        </div>
                        <div class="mb-3">
                            <label for="telepone" class="form-label">Telepone</label>
                            <input type="number" class="form-control" id="telepone" name="telepon" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        $(document).ready(function() {
            $('#btn-add').click(function() {
                $('#exampleModalCenterTitle').text('Tambah Supplier');
                $('#formSupplier')[0].reset();
                $('#id').val('');
                $('#modalSuppliers').modal('show');
            });

            $('.bt-edit').click(function() {
                let id = $(this).data('id');
                $.get("{{ url('supplier') }}/" + id + "/edit", function(data) {
                    $('#exampleModalCenterTitle').text('Edit Supplier');
                    $('#modalSuppliers').modal('show');
                    $('#id').val(data.id);
                    $('#supplier').val(data.nama);
                    $('#alamat').val(data.alamat);
                    $('#telepone').val(data.telepon);
                });
            });

            $('#formSupplier').on('submit', function(e) {
                e.preventDefault();
                let id = $('#id').val();
                let url = id ? "{{ route('updateSupplier') }}" : "{{ route('simpanSupplier') }}";
                $(this).parsley().validate();
                if ($(this).parsley().isValid()) {
                    $('#loader').css('display', 'flex');
                    $.ajax({
                        type: "POST",
                        url: url,
                        data: $(this).serialize(),
                        success: function(response) {
                            if (response.status == 'success') {
                                $('#loader').css('display', 'none');
                                $('#modalSuppliers').modal('hide');
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil',
                                    text: response.message,
                                }).then(() => {
                                    location.reload();
                                });
                            } else {
                                $('#loader').css('display', 'none');
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal',
                                    text: response.message,
                                });
                            }
                        },
                        error: function() {
                            $('#loader').css('display', 'none');
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Terjadi kesalahan pada server.',
                            });
                        }
                    });
                }
            })
        })
    </script>
@endpush
