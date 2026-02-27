@extends('template')
@section('konten')
    <div class="content-header">
        <div class="container">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">{{ $title }}</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item active">{{ date('d M Y') }}</li>
                        <li class="breadcrumb-item active">
                            <span id="jam"></span> : <span id="menit"></span> : <span id="detik"></span>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <form id="form-transaksi" data-parsley-validate>
                        @csrf
                        <div class="card card-primary card-outline">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-12 col-md-6">
                                        <input type="text" id="search_produk" class="form-control"
                                            placeholder="Cari Produk">
                                        <input type="hidden" id="produk_id">
                                    </div>
                                </div>
                                <div class="row mt-4">
                                    <div class="col-md-12">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Product</th>
                                                    <th width="120">QTY</th>
                                                    <th width="200">Harga</th>
                                                    <th width="200">Subtotal</th>
                                                    <th width="50">❌</th>
                                                </tr>
                                            </thead>
                                            <tbody id="cart">
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <th colspan="3" class="text-right">Total</th>
                                                    <th colspan="2" id="grand_total" class="text-danger">0</th>
                                                </tr>
                                                <tr>
                                                    <th colspan="3">
                                                        <input type="number" name="bayar" id="bayar"
                                                            class="form-control input-sm" required placeholder="Bayar">
                                                    </th>
                                                    <th colspan="2" id="inputBayar" class="text-primary">0</th>
                                                </tr>
                                                <tr>
                                                    <th colspan="3"class="text-right">Kembalian</th>
                                                    <th colspan="2" id="kembalian" class="text-success">0</th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                        <input type="hidden" name="total" id="total">
                                        <input type="hidden" name="kembalian" id="kembalian_input">
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <div class="row">
                                    <div class="col-12">
                                        <a href="" class="btn btn-warning">Reset</a>
                                        <button type="button" class="btn btn-success float-right btn-sm"
                                            id="simpan_transaksi">Simpan
                                            Transaksi</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        $("#search_produk").easyAutocomplete({
            url: function(phrase) {
                return "/produk/search?q=" + phrase;
            },
            getValue: "nama",
            ajaxSettings: {
                dataType: "json",
                method: "GET"
            },
            list: {
                onChooseEvent: function() {
                    let produk = $("#search_produk").getSelectedItemData();

                    if (produk.stok <= 0) {
                        swal.fire('Stok Habis', 'Produk ini sedang habis stoknya', 'error');
                        $("#search_produk").val('');
                        return;
                    }

                    tambahKeTabel(produk);
                    $("#search_produk").val('');
                }
            },
            template: {
                type: "custom",
                method: function(value, item) {
                    let warna = item.stok <= 0 ? 'text-danger' : 'text-success';
                    return `
                    <div class="d-flex justify-content-between">
                        <span class="${warna}">${item.nama}</span>
                        <small class="text-muted ${warna}">Stok: ${item.stok}</small>
                    </div>
            `;
                }
            }
        });

        function rupiah(angka) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(angka);
        }

        function tambahKeTabel(produk) {

            let row = $("#cart").find(`tr[data-id="${produk.id}"]`);

            if (row.length) {
                let qtyInput = row.find('.qty');
                qtyInput.val(parseInt(qtyInput.val()) + 1);
                hitungSubtotal(row);
                return;
            }

            let html = `
                <tr data-id="${produk.id}">
                    <td>
                        ${produk.nama}
                        <input type="hidden" name="produk_id[]" value="${produk.id}">
                    </td>
                    <td>
                        <input type="number" name="qty[]" class="form-control qty" value="1" min="1">
                    </td>
                    <td>
                        ${rupiah(produk.harga_jual)}
                        <input type="hidden" name="harga[]" value="${produk.harga_jual}">
                    </td>
                    <td>
                        <span class="subtotal">${rupiah(produk.harga_jual)}</span>
                        <input type="hidden" name="subtotal[]" value="${produk.harga_jual}">
                    </td>
                    <td>
                        <button type="button" class="btn btn-danger btn-sm hapus"><i class="fas fa-times"></i></button>
                    </td>
                </tr>
            `;

            $("#cart").append(html);
            hitungTotal();
        }

        $(document).on('input', '.qty', function() {
            let row = $(this).closest('tr');
            hitungSubtotal(row);
        });

        function hitungSubtotal(row) {
            let qty = row.find('.qty').val();
            let harga = row.find('input[name="harga[]"]').val();
            let subtotal = qty * harga;
            row.find('.subtotal').text(rupiah(subtotal));
            row.find('input[name="subtotal[]"]').val(subtotal);
            hitungTotal();
        }

        function hitungTotal() {
            let total = 0;

            $("#cart tr").each(function() {
                let subtotal = parseInt($(this).find('input[name="subtotal[]"]').val()) || 0;
                total += subtotal;
            });

            $("#grand_total").text(rupiah(total));
            $("#total").val(total);
        }

        $(document).on('click', '.hapus', function() {
            $(this).closest('tr').remove();
            hitungTotal();
        });

        $('#bayar').on('input', function() {
            let bayar = parseInt($(this).val()) || 0;
            let total = parseInt($('#total').val()) || 0;

            if ($('#cart tr').length === 0) {
                Swal.fire('Oops', 'Keranjang masih kosong', 'warning');
                $(this).val(0);
                return;
            }

            let kembalian = bayar - total;

            $('#kembalian').text(kembalian >= 0 ? rupiah(kembalian) : 'Kurang');
            $('#kembalian_input').val(kembalian);
            $('#inputBayar').text(rupiah(bayar));
        });

        $('#simpan_transaksi').click(function(e) {
            $('#form-transaksi').parsley().validate()
            if ($('#form-transaksi').parsley().isValid()) {
                e.preventDefault();
                if ($('#cart tr').length === 0) {
                    Swal.fire('Oops', 'Keranjang masih kosong', 'warning');
                    return;
                }
                let data = $('#form-transaksi').serialize();
                $.ajax({
                    url: "{{ route('kasir.simpan') }}",
                    type: "POST",
                    data: data,
                    success: function(res) {
                        $('#cart').html('');
                        $('#grand_total').text('Rp 0');
                        $('#kembalian').text('Rp 0');
                        $('#inputBayar').text('Rp 0');
                        $('#bayar').val('');
                        window.open('/kasir/struk/' + res.sale_id, '_blank');
                    },
                    error: function(xhr) {
                        let msg = xhr.responseJSON?.message ?? 'Terjadi kesalahan';
                        Swal.fire('Gagal', msg, 'error');
                    }
                });
            }

        });
    </script>
@endpush
