<x-layout>
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Detail Pelanggan: {{ $pelanggan->nama }}</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('pelanggan.edit', $pelanggan->id) }}" class="btn btn-sm btn-warning">
                    <i class="fas fa-edit me-1"></i>
                    Edit
                </a>
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="window.print()">
                    <i class="fas fa-print me-1"></i>
                    Print
                </button>
            </div>
            <a href="{{ route('pelanggan.index') }}" class="btn btn-sm btn-secondary">
                <i class="fas fa-arrow-left me-1"></i>
                Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Informasi Pelanggan -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-user me-2"></i>
                        Informasi Pelanggan
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold" width="40%">Kode Pelanggan:</td>
                                    <td>
                                        <span class="badge bg-primary fs-6">{{ $pelanggan->kode_pelanggan }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Nama Lengkap:</td>
                                    <td>{{ $pelanggan->nama }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Email:</td>
                                    <td>
                                        <a href="mailto:{{ $pelanggan->email }}" class="text-decoration-none">
                                            {{ $pelanggan->email }}
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Telepon:</td>
                                    <td>
                                        @if ($pelanggan->telepon)
                                            <a href="tel:{{ $pelanggan->telepon }}" class="text-decoration-none">
                                                {{ $pelanggan->telepon }}
                                            </a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Status:</td>
                                    <td>
                                        <span
                                            class="badge bg-{{ $pelanggan->status == 'aktif' ? 'success' : 'secondary' }}">
                                            {{ ucfirst($pelanggan->status) }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold" width="40%">Jenis Kelamin:</td>
                                    <td>
                                        @if ($pelanggan->jenis_kelamin)
                                            <span
                                                class="badge bg-{{ $pelanggan->jenis_kelamin == 'L' ? 'info' : 'pink' }}">
                                                {{ $pelanggan->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Tanggal Lahir:</td>
                                    <td>
                                        @if ($pelanggan->tanggal_lahir)
                                            {{ $pelanggan->tanggal_lahir->format('d F Y') }}
                                            <small class="text-muted">({{ $pelanggan->tanggal_lahir->age }}
                                                tahun)</small>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Kota:</td>
                                    <td>{{ $pelanggan->kota ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Kode Pos:</td>
                                    <td>{{ $pelanggan->kode_pos ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Terdaftar:</td>
                                    <td>{{ $pelanggan->created_at->format('d F Y') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    @if ($pelanggan->alamat)
                        <div class="mt-3">
                            <h6 class="fw-bold">Alamat Lengkap:</h6>
                            <p class="text-muted">{{ $pelanggan->alamat }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Riwayat Transaksi -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-shopping-cart me-2"></i>
                        Riwayat Transaksi
                    </h5>
                    <span class="badge bg-info">{{ $pelanggan->transaksis->count() }} transaksi</span>
                </div>
                <div class="card-body">
                    @if ($pelanggan->transaksis->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="bg-gradient text-dark fw-bold"
                                    style="background: linear-gradient(90deg,#0d6efd,#0dcaf0);">
                                    <tr>
                                        <th>No. Transaksi</th>
                                        <th>Tanggal</th>
                                        <th>Items</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pelanggan->transaksis->take(10) as $transaksi)
                                        <tr>
                                            <td>
                                                <strong>{{ $transaksi->no_transaksi }}</strong>
                                            </td>
                                            <td>{{ $transaksi->tanggal_transaksi->format('d/m/Y') }}</td>
                                            <td>
                                                <span class="badge bg-secondary">{{ $transaksi->details->count() }}
                                                    items</span>
                                            </td>
                                            <td>Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</td>
                                            <td>
                                                <span
                                                    class="badge bg-{{ $transaksi->status_pembayaran == 'lunas' ? 'success' : ($transaksi->status_pembayaran == 'pending' ? 'warning' : 'danger') }}">
                                                    {{ ucfirst($transaksi->status_pembayaran) }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('transaksi.show', $transaksi->id) }}"
                                                    class="btn btn-sm btn-outline-primary" title="Detail">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if ($pelanggan->transaksis->count() > 10)
                            <div class="text-center mt-3">
                                <p class="text-muted">Menampilkan 10 dari {{ $pelanggan->transaksis->count() }}
                                    transaksi</p>
                                <a href="{{ route('transaksi.index') }}?pelanggan={{ $pelanggan->id }}"
                                    class="btn btn-outline-primary">
                                    Lihat Semua Transaksi
                                </a>
                            </div>
                        @endif
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Belum ada transaksi dari pelanggan ini</p>
                            <a href="{{ route('transaksi.create') }}?pelanggan={{ $pelanggan->id }}"
                                class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i>
                                Buat Transaksi Pertama
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Statistik Pelanggan -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-pie me-2"></i>
                        Statistik Pelanggan
                    </h5>
                </div>
                <div class="card-body">
                    @php
                        $totalTransaksi = $pelanggan->transaksis->count();
                        $totalBelanja = $pelanggan->transaksis->where('status_pembayaran', 'lunas')->sum('total_bayar');
                        $rataRataTransaksi = $totalTransaksi > 0 ? $totalBelanja / $totalTransaksi : 0;
                        $transaksiTerakhir = $pelanggan->transaksis->sortByDesc('created_at')->first();
                    @endphp

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted">Total Transaksi:</span>
                        <span class="fw-bold text-primary">{{ $totalTransaksi }}</span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted">Total Belanja:</span>
                        <span class="fw-bold text-success">Rp {{ number_format($totalBelanja, 0, ',', '.') }}</span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted">Rata-rata per Transaksi:</span>
                        <span class="fw-bold">Rp {{ number_format($rataRataTransaksi, 0, ',', '.') }}</span>
                    </div>

                    @if ($transaksiTerakhir)
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted">Transaksi Terakhir:</span>
                            <span
                                class="fw-bold text-info">{{ $transaksiTerakhir->created_at->diffForHumans() }}</span>
                        </div>
                    @endif

                    <hr>

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Status Membership:</span>
                        <span class="fw-bold text-warning">
                            @if ($totalBelanja >= 10000000)
                                <i class="fas fa-crown text-warning"></i> VIP
                            @elseif($totalBelanja >= 5000000)
                                <i class="fas fa-star text-info"></i> Premium
                            @elseif($totalBelanja >= 1000000)
                                <i class="fas fa-user text-success"></i> Regular
                            @else
                                <i class="fas fa-user-plus text-secondary"></i> New
                            @endif
                        </span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-tools me-2"></i>
                        Aksi Cepat
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('pelanggan.edit', $pelanggan->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-2"></i>
                            Edit Pelanggan
                        </a>

                        <a href="{{ route('transaksi.create') }}?pelanggan={{ $pelanggan->id }}"
                            class="btn btn-primary">
                            <i class="fas fa-shopping-cart me-2"></i>
                            Buat Transaksi Baru
                        </a>

                        @if ($pelanggan->email)
                            <a href="mailto:{{ $pelanggan->email }}" class="btn btn-outline-primary">
                                <i class="fas fa-envelope me-2"></i>
                                Kirim Email
                            </a>
                        @endif

                        @if ($pelanggan->telepon)
                            <a href="tel:{{ $pelanggan->telepon }}" class="btn btn-outline-success">
                                <i class="fas fa-phone me-2"></i>
                                Telepon
                            </a>
                        @endif

                        <button type="button" class="btn btn-outline-secondary" onclick="window.print()">
                            <i class="fas fa-print me-2"></i>
                            Print Detail
                        </button>
                    </div>
                </div>
            </div>

            <!-- Customer Insights -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-lightbulb me-2"></i>
                        Customer Insights
                    </h5>
                </div>
                <div class="card-body">
                    @if ($pelanggan->transaksis->count() > 0)
                        @php
                            $metodePembayaranFavorit = $pelanggan->transaksis
                                ->groupBy('metode_pembayaran')
                                ->sortByDesc(function ($group) {
                                    return $group->count();
                                })
                                ->first();
                            $metodeTerbanyak = $pelanggan->transaksis->groupBy('metode_pembayaran')->keys()->first();

                            $bulanTerakhir = $pelanggan->transaksis
                                ->where('created_at', '>=', now()->subMonth())
                                ->count();
                        @endphp

                        <div class="small">
                            <div class="mb-2">
                                <i class="fas fa-credit-card text-primary me-1"></i>
                                <strong>Metode Pembayaran Favorit:</strong><br>
                                <span
                                    class="text-capitalize">{{ str_replace('_', ' ', $metodeTerbanyak ?? 'Belum ada') }}</span>
                            </div>

                            <div class="mb-2">
                                <i class="fas fa-calendar text-info me-1"></i>
                                <strong>Aktivitas Bulan Ini:</strong><br>
                                {{ $bulanTerakhir }} transaksi
                                @if ($bulanTerakhir > 0)
                                    <small class="text-success">(Aktif)</small>
                                @else
                                    <small class="text-warning">(Tidak aktif)</small>
                                @endif
                            </div>

                            <div class="mb-2">
                                <i class="fas fa-trophy text-warning me-1"></i>
                                <strong>Customer Sejak:</strong><br>
                                {{ $pelanggan->created_at->format('F Y') }}
                                <small class="text-muted">({{ $pelanggan->created_at->diffForHumans() }})</small>
                            </div>
                        </div>
                    @else
                        <div class="text-center">
                            <i class="fas fa-user-plus fa-2x text-muted mb-2"></i>
                            <p class="text-muted small">Pelanggan baru belum ada aktivitas transaksi</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-layout>

<style>
    .bg-pink {
        background-color: #e83e8c !important;
    }

    @media print {

        .btn-toolbar,
        .btn,
        .card-header .badge {
            display: none !important;
        }

        .card {
            border: 1px solid #000 !important;
            box-shadow: none !important;
            break-inside: avoid;
        }
    }
</style>
