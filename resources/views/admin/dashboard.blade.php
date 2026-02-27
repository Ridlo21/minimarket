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
            <div class="col-md-6 col-xl-4">
                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-4">Penjualan Harian</h6>
                        <div class="row d-flex align-items-center">
                            <div class="col-9">
                                <h3 class="f-w-300 d-flex align-items-center m-b-0">
                                    <i
                                        class="ph {{ $dailyPercent >= 0 ? 'ph-arrow-up text-success' : 'ph-arrow-down text-danger' }} f-30 m-r-5"></i>
                                    Rp {{ number_format($todaySales, 0, ',', '.') }}
                                </h3>
                            </div>
                            <div class="col-3 text-end">
                                <p class="m-b-0">{{ number_format(abs($dailyPercent), 1) }}%</p>
                            </div>
                        </div>
                        <div class="progress m-t-30" style="height: 7px">
                            <div class="progress-bar bg-brand-color-1" style="width: {{ min(abs($dailyPercent), 100) }}%">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-4">
                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-4">Penjualan Bulanan</h6>
                        <div class="row d-flex align-items-center">
                            <div class="col-9">
                                <h3 class="f-w-300 d-flex align-items-center m-b-0">
                                    <i
                                        class="ph {{ $monthlyPercent >= 0 ? 'ph-arrow-up text-success' : 'ph-arrow-down text-danger' }} f-30 m-r-5"></i>
                                    Rp {{ number_format($monthlySales, 0, ',', '.') }}
                                </h3>
                            </div>
                            <div class="col-3 text-end">
                                <p class="m-b-0">{{ number_format(abs($monthlyPercent), 1) }}%</p>
                            </div>
                        </div>
                        <div class="progress m-t-30" style="height: 7px">
                            <div class="progress-bar bg-brand-color-2" style="width: {{ min(abs($monthlyPercent), 100) }}%">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12 col-xl-4">
                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-2">Penjualan</h6>
                        <h3 class="f-w-300">
                            Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                        </h3>
                        <span class="d-block text-muted text-uppercase">Total Pendapatan</span>

                        <div class="row">
                            <div class="col-6 m-t-20">
                                <h6 class="text-muted">{{ $totalTransaksi }}</h6>
                                <h6 class="text-muted f-w-300 m-b-0">
                                    Transaksi
                                    <span class="float-end f-w-400">100%</span>
                                </h6>
                                <div class="progress m-t-10" style="height: 7px">
                                    <div class="progress-bar bg-brand-color-1" style="width: 100%"></div>
                                </div>
                            </div>

                            <div class="col-6 m-t-20">
                                <h6 class="text-muted">{{ $dealWon }}</h6>
                                <h6 class="text-muted f-w-300 m-b-0">
                                    Lunas
                                    <span class="float-end f-w-400">✔</span>
                                </h6>
                                <div class="progress m-t-10" style="height: 7px">
                                    <div class="progress-bar bg-brand-color-2" style="width: 100%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-12 ">
                <div class="card">
                    <div class="card-body">
                        <h5 class="m-b-15"><i class="fas fa-exclamation-triangle" style="color: #FFC107;"></i> Stok Hampir
                            Habis</h5>
                        <div class="dt-responsive table-responsive">
                            <table class="table table-striped table-bordered nowrap" id="stokHampirHabisTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Produk</th>
                                        <th>Stok</th>
                                        <th>Minimum</th>
                                    </tr>
                                </thead>
                                <tbody>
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
        $(function() {
            $('#stokHampirHabisTable').DataTable({
                processing: true,
                serverSide: true,
                searching: false,
                ordering: false,
                info: false,
                lengthChange: false,
                ajax: "{{ route('stokData') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'nama',
                        name: 'nama'
                    },
                    {
                        data: 'stok',
                        name: 'stok'
                    },
                    {
                        data: 'stok_minimum',
                        name: 'stok_minimum'
                    }
                ],
                order: [
                    [2, 'asc']
                ],
                language: {
                    emptyTable: "✅ Semua stok aman"
                }
            });

            $('#produkTerlarisTable').DataTable({
                processing: true,
                serverSide: true,
                searching: false,
                ordering: false,
                info: false,
                lengthChange: false,
                ajax: "{{ route('produkTerlaris') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'nama',
                        name: 'product.nama'
                    },
                    {
                        data: 'harga',
                        name: 'product.harga_jual'
                    },
                    {
                        data: 'total_qty',
                        name: 'total_qty'
                    },
                    {
                        data: 'total_omzet',
                        name: 'total_omzet'
                    }
                ],
                order: [
                    [2, 'desc']
                ],
                language: {
                    emptyTable: "📦 Belum ada produk terlaris bulan ini"
                }
            });
        });
    </script>
@endpush
