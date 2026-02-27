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
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header justify-content-between d-flex">
                        <div>
                            <h5>Produk Tidak Laku</h5>
                            @if (request('tgl_awal'))
                                <span
                                    class="d-block m-t-5">{{ \Carbon\Carbon::parse(request('tgl_awal'))->format('d M Y') }}
                                    sampai
                                    {{ \Carbon\Carbon::parse(request('tgl_akhir'))->format('d M Y') }}</span>
                            @endif
                        </div>
                        <div>
                            <form method="GET">
                                <div class="input-group input-group-sm" style="width: 260px;">
                                    <input type="text" id="daterange" class="form-control" placeholder="Pilih tanggal">
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="card-body table-border-style">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Kode</th>
                                        <th>Nama Produk</th>
                                        <th>Stok Saat Ini</th>
                                        <th>Harga Beli</th>
                                        <th>Harga Jual</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $item->kode_barang }}</td>
                                            <td>{{ $item->nama }}</td>
                                            <td>{{ $item->stok }}</td>
                                            <td>Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                                            <td>Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                    @if ($data->count() == 0)
                                        <tr>
                                            <td colspan="6" class="text-center">Tidak ada data produk tidak laku</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $('#daterange').daterangepicker({
            autoUpdateInput: true,
            locale: {
                format: 'YYYY-MM-DD',
                applyLabel: 'Terapkan',
                cancelLabel: 'Batal'
            },
            startDate: "{{ request('tgl_awal') ?? date('Y-m-01') }}",
            endDate: "{{ request('tgl_akhir') ?? date('Y-m-d') }}"
        }, function(start, end) {
            let url = new URL(window.location.href);

            url.searchParams.set('tgl_awal', start.format('YYYY-MM-DD'));
            url.searchParams.set('tgl_akhir', end.format('YYYY-MM-DD'));

            window.location.href = url.toString();
        });
    </script>
@endpush
