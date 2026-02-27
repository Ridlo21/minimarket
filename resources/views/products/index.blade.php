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
                            <button class="btn btn-sm btn-primary" id="btn-add">Tambah Product</button>
                            <form action="{{ route('product') }}" method="GET">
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
                                        <th>Kode Barang</th>
                                        <th>Nama Barang</th>
                                        <th>Harga Beli</th>
                                        <th>Harga Jual</th>
                                        <th>Stok</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data as $item)
                                        <tr>
                                            <td>{{ $data->firstItem() + $loop->index }}</td>
                                            <td>{{ $item->kode_barang }}</td>
                                            <td>{{ $item->nama }}</td>
                                            <td>Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                                            <td>Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                                            <td>{{ $item->stok }}</td>
                                            <td>
                                                <button data-id="{{ $item->id }}"
                                                    class="btn btn-warning bt-edit">Edit</button>
                                                <button data-id="{{ $item->id }}"
                                                    class="btn btn-primary bt-stock">Restock</button>
                                            </td>
                                        </tr>
                                    @endforeach
                                    @if ($data->count() == 0)
                                        <tr>
                                            <td colspan="7" class="text-center">Tidak ada data</td>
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
    <div id="modalProduct" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form id="formProduct" data-parsley-validate>
                    @csrf
                    <input type="hidden" name="id" id="id" value="">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalCenterTitle"></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="product" class="form-label">Nama Product</label>
                            <input type="text" class="form-control text-uppercase" id="product" name="nama" required
                                autocomplete="off">
                        </div>
                        <div class="mb-3">
                            <label for="harga_beli" class="form-label">Harga Beli</label>
                            <input type="number" class="form-control" id="harga_beli" name="harga_beli" required>
                        </div>
                        <div class="mb-3">
                            <label for="harga_jual" class="form-label">Harga Jual</label>
                            <input type="number" class="form-control" id="harga_jual" name="harga_jual" required>
                        </div>
                        <div class="mb-3">
                            <label for="stok_minimum" class="form-label">Stok Minimum</label>
                            <input type="number" class="form-control" id="stok_minimum" name="stok_minimum" required>
                        </div>
                        <div class="mb-3">
                            <label for="supplier" class="form-label">Supplier</label>
                            <select class="form-select" id="supplier" name="supplier" required>
                                <option value="">-Pilih Supplier-</option>
                                @foreach ($supplier as $item)
                                    <option value="{{ $item->id }}">{{ $item->nama }}</option>
                                @endforeach
                                @if ($supplier->count() == 0)
                                    <option value="">Tidak ada supplier</option>
                                @endif
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modalStock" tabindex="-1" data-bs-backdrop="static" role="dialog"
        aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="formStock" data-parsley-validate>
                    @csrf
                    <input type="hidden" id="idProduct" name="product_id">
                    <input type="hidden" id="idSupplier" name="supplier_id">
                    <div class="modal-header">
                        <h5 class="modal-title h4" id="myLargeModalLabel">Large Modal</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Tanggal</label>
                                <h6 id="product-date">{{ date('d M Y') }}</h6>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Kode Product</label>
                                <h6 id="product-code"></h6>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Nama Product</label>
                                <h6 id="product-name"></h6>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Supplier</label>
                                <h6 id="product-supplier"></h6>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="stok" class="form-label">Stock</label>
                            <select class="form-select" id="stok" name="stok" required>
                                <option value="">-Pilih Stock-</option>
                                @for ($i = 1; $i <= 100; $i++)
                                    <option value="{{ $i }}">{{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                        <input type="hidden" class="form-control" id="harga" name="harga_beli" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button class="btn btn-primary">Simpan</button>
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
                $('#exampleModalCenterTitle').text('Tambah Product')
                $('#formProduct')[0].reset()
                $('#id').val('')
                $('#modalProduct').modal('show')
            })

            $('.bt-edit').click(function() {
                let id = $(this).data('id');
                $.get("{{ url('product') }}/" + id + "/edit", function(data) {
                    $('#exampleModalCenterTitle').text('Edit Product');
                    $('#modalProduct').modal('show');
                    $('#id').val(data.id);
                    $('#product').val(data.nama);
                    $('#harga_beli').val(data.harga_beli);
                    $('#harga_jual').val(data.harga_jual);
                    $('#stok_minimum').val(data.stok_minimum);
                    $('#supplier').val(data.supplier_id);
                });
            });

            $('.bt-stock').click(function() {
                let id = $(this).data('id');
                $.get("{{ url('product') }}/" + id + "/show", function(data) {
                    $('#myLargeModalLabel').text('Tambah Stock');
                    $('#modalStock').modal('show');
                    $('#idProduct').val(data.id);
                    $('#idSupplier').val(data.supplier_id);
                    $('#harga').val(data.harga_beli);
                    $('#product-code').text(data.kode_barang);
                    $('#product-name').text(data.nama);
                    $('#product-supplier').text(data.supplier.nama);
                });
            });

            $('#formProduct').on('submit', function(e) {
                e.preventDefault()
                let id = $('#id').val()
                let url = id ? "{{ route('updateProduct') }}" : "{{ route('simpanProduct') }}"
                $(this).parsley().validate()
                if ($(this).parsley().isValid()) {
                    Swal.fire({
                        target: document.getElementById('modalProduct'),
                        title: 'Yakin?',
                        text: 'Pastikan data yang anda input benar!',
                        icon: 'question',
                        backdrop: true,
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        cancelButtonText: 'Tidak',
                        confirmButtonText: 'Ya, Benar!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $('#loader').css('display', 'flex')
                            $.ajax({
                                type: "POST",
                                url: url,
                                data: $(this).serialize(),
                                success: function(response) {
                                    if (response.status == 'success') {
                                        $('#loader').css('display', 'none')
                                        $('#modalProduct').modal('hide')
                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Berhasil',
                                            text: response.message,
                                        }).then(() => {
                                            location.reload()
                                        })
                                    } else {
                                        $('#loader').css('display', 'none')
                                        Swal.fire({
                                            icon: 'error',
                                            title: 'Gagal',
                                            text: response.message,
                                        })
                                    }
                                },
                                error: function() {
                                    $('#loader').css('display', 'none')
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: 'Terjadi kesalahan pada server.',
                                    })
                                }
                            })
                        }
                    })
                }
            })

            $('#formStock').on('submit', function(e) {
                e.preventDefault()
                let url = "{{ route('updateStock') }}"
                $(this).parsley().validate()
                if ($(this).parsley().isValid()) {
                    Swal.fire({
                        target: document.getElementById('modalStock'),
                        title: 'Yakin?',
                        text: 'Pastikan data yang anda input benar!',
                        icon: 'question',
                        backdrop: true,
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        cancelButtonText: 'Tidak',
                        confirmButtonText: 'Ya, Benar!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $('#loader').css('display', 'flex')
                            $.ajax({
                                type: "POST",
                                url: url,
                                data: $(this).serialize(),
                                success: function(response) {
                                    if (response.status == 'success') {
                                        $('#loader').css('display', 'none')
                                        $('#modalStock').modal('hide')
                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Berhasil',
                                            text: response.message,
                                        }).then(() => {
                                            location.reload()
                                        })
                                    } else {
                                        $('#loader').css('display', 'none')
                                        Swal.fire({
                                            target: document.getElementById(
                                                'modalStock'),
                                            icon: 'error',
                                            title: 'Gagal',
                                            text: response.message,
                                        })
                                    }
                                },
                                error: function() {
                                    $('#loader').css('display', 'none')
                                    Swal.fire({
                                        target: document.getElementById(
                                            'modalStock'),
                                        icon: 'error',
                                        title: 'Error',
                                        text: 'Terjadi kesalahan pada server.',
                                    })
                                }
                            })
                        }
                    })
                }
            })
        })
    </script>
@endpush
