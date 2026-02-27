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
            <div class="col-md-12 col-xl-3">
                <div class="card">
                    <div class="card-header">
                        <h5 class="m-0">Total Transaksi</h5>
                    </div>
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h5 class="m-0">{{ $totalTransaksi }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12 col-xl-3">
                <div class="card">
                    <div class="card-header">
                        <h5 class="m-0">Total Omzet</h5>
                    </div>
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h5 class="m-0">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12 col-xl-3">
                <div class="card">
                    <div class="card-header">
                        <h5 class="m-0">Total Laba</h5>
                    </div>
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h5 class="m-0">Rp {{ number_format($totalLaba, 0, ',', '.') }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12 col-xl-3">
                <div class="card">
                    <div class="card-header">
                        <h5 class="m-0">Rata-rata per Transaksi</h5>
                    </div>
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h5 class="m-0">Rp {{ number_format($rataRata, 0, ',', '.') }}</h5>
                            </div>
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
                            <h5>Omzet</h5>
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
                                        <th width="5%">No</th>
                                        <th>Tanggal</th>
                                        <th class="text-center">Jumlah Transaksi</th>
                                        <th class="text-end">Omzet</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data as $item)
                                        <tr>
                                            <td>{{ $data->firstItem() + $loop->index }}</td>
                                            <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
                                            <td class="text-center">{{ $item->jumlah_transaksi }}</td>
                                            <td class="text-end">
                                                Rp {{ number_format($item->omzet, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                    @if ($data->count() == 0)
                                        <tr>
                                            <td colspan="4" class="text-center">Tidak ada data transaksi</td>
                                        </tr>
                                    @endif
                                </tbody>
                                @if ($data->count() > 0)
                                    <tfoot>
                                        <tr>
                                            <td colspan="3" class="text-center"><strong>Total Omzet</strong></td>
                                            <td class="text-end"><strong>Rp
                                                    {{ number_format($totalOmzet, 0, ',', '.') }}</strong></td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" class="text-center"><strong>Total Laba</strong></td>
                                            <td class="text-end"><strong>Rp
                                                    {{ number_format($totalLaba, 0, ',', '.') }}</strong></td>
                                        </tr>
                                    </tfoot>
                                @endif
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
