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
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            @if (request('start_date'))
                                <h4 class="card-title">
                                    Menampilkan transaksi:
                                    <b>{{ \Carbon\Carbon::parse(request('start_date'))->format('d M Y') }}</b>
                                    sampai
                                    <b>{{ \Carbon\Carbon::parse(request('end_date'))->format('d M Y') }}</b>
                                </h4>
                            @endif
                            <div class="card-tools">
                                <form method="GET">
                                    <div class="input-group input-group-sm" style="width: 260px;">
                                        <input type="text" id="daterange" class="form-control"
                                            placeholder="Pilih tanggal">
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="card-body table-responsive p-0">
                            <table class="table table-hover text-nowrap">
                                <thead>
                                    <tr>
                                        <th>NO</th>
                                        <th>Kode Transaksi</th>
                                        <th>Total</th>
                                        <th>Bayar</th>
                                        <th>Kembalian</th>
                                        <th>Tanggal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data as $item)
                                        <tr>
                                            <td>{{ $data->firstItem() + $loop->index }}</td>
                                            @php
                                                $no = $item->id < 10 ? '0' . $item->id : $item->id;
                                            @endphp
                                            <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('Ymd') . '-' . $no }}
                                            </td>
                                            <td>Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                                            <td>Rp {{ number_format($item->bayar, 0, ',', '.') }}</td>
                                            <td>Rp {{ number_format($item->kembalian, 0, ',', '.') }}</td>
                                            <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</td>
                                            <td>
                                                <button class="btn btn-sm btn-info bt-lihat"
                                                    data="{{ $item->id }}">Lihat</button>
                                            </td>
                                        </tr>
                                    @endforeach
                                    @if ($data->count() == 0)
                                        <tr>
                                            <td colspan="7" class="text-center text-muted">Tidak Riwayat Transaksi</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer clearfix">
                            {{ $data->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modal-lg" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal-title"></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Kasir</th>
                                <th colspan="3">{{ $user->name }}</th>
                            </tr>
                            <tr>
                                <th>Nama Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Total Harga</th>
                            </tr>
                        </thead>
                        <tbody id="tbl-body">
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-right">Total</th>
                                <th id="total-modal"></th>
                            </tr>
                            <tr>
                                <th colspan="3" class="text-right">Bayar</th>
                                <th id="bayar-modal"></th>
                            </tr>
                            <tr>
                                <th colspan="3" class="text-right">Kembalian</th>
                                <th id="kembalian-modal"></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        $(document).ready(function() {
            function rupiah(angka) {
                return 'Rp ' + new Intl.NumberFormat('id-ID').format(angka);
            }
            $('.bt-lihat').click(function() {
                let id = $(this).attr('data');
                $.get("{{ url('salesDetail') }}/" + id + "/show", function(data) {
                    console.log(data);
                    let tanggal = data[0].sale.tanggal
                        .substring(0, 10)
                        .replace(/-/g, '');
                    let no = data[0].sale.id < 10 ? '0' + data[0].sale.id : data[0].sale.id;
                    $('#modal-title').text('Kode Transaksi : ' + tanggal + '-' + no);
                    $('#total-modal').text('Rp ' + data[0].sale.total.toLocaleString('id-ID'));
                    $('#bayar-modal').text('Rp ' + data[0].sale.bayar.toLocaleString('id-ID'));
                    $('#kembalian-modal').text('Rp ' + data[0].sale.kembalian.toLocaleString(
                        'id-ID'));
                    $('#tbl-body').empty();
                    $.each(data, function(index, item) {
                        $('#tbl-body').append(
                            '<tr>' +
                            '<td>' + item.product.nama + '</td>' +
                            '<td>' + rupiah(item.harga_jual) + '</td>' +
                            '<td>' + item.qty + '</td>' +
                            '<td>' + rupiah(item.subtotal) + '</td>' +
                            '</tr>'
                        );
                    });
                    $('#modal-lg').modal('show');
                });
            });
        })
        $('#daterange').daterangepicker({
            autoUpdateInput: true,
            locale: {
                format: 'YYYY-MM-DD',
                applyLabel: 'Terapkan',
                cancelLabel: 'Batal'
            },
            startDate: "{{ request('start_date') ?? date('Y-m-01') }}",
            endDate: "{{ request('end_date') ?? date('Y-m-d') }}"
        }, function(start, end) {
            let url = new URL(window.location.href);

            url.searchParams.set('start_date', start.format('YYYY-MM-DD'));
            url.searchParams.set('end_date', end.format('YYYY-MM-DD'));

            window.location.href = url.toString();
        });
    </script>
@endpush
