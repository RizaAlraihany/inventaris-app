<x-layout>
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Laporan Penjualan</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="window.print()">
                    <i class="fas fa-print me-1"></i>
                    Print Laporan
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="exportToExcel()">
                    <i class="fas fa-file-excel me-1"></i>
                    Export Excel
                </button>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" id="filterForm">
                <div class="row">
                    <div class="col-md-3">
                        <label for="start_date" class="form-label">Tanggal Mulai</label>
                        <input type="date" class="form-control" id="start_date" name="start_date"
                            value="{{ request('start_date', date('Y-m-01')) }}">
                    </div>
                    <div class="col-md-3">
                        <label for="end_date" class="form-label">Tanggal Akhir</label>
                        <input type="date" class="form-control" id="end_date" name="end_date"
                            value="{{ request('end_date', date('Y-m-d')) }}">
                    </div>
                    <div class="col-md-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending
                            </option>
                            <option value="lunas" {{ request('status') == 'lunas' ? 'selected' : '' }}>Lunas</option>
                            <option value="batal" {{ request('status') == 'batal' ? 'selected' : '' }}>Batal</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-search me-1"></i>
                            Filter
                        </button>
                        <a href="{{ route('transaksi.laporan') }}" class="btn btn-secondary">
                            <i class="fas fa-refresh me-1"></i>
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Penjualan Hari Ini
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                Rp {{ number_format($pendapatanHarian, 0, ',', '.') }}
                            </div>
                            <div class="small text-muted">
                                {{ $transaksiHarian->count() }} transaksi
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-day fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Penjualan Bulan Ini
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                Rp {{ number_format($pendapatanBulanan, 0, ',', '.') }}
                            </div>
                            <div class="small text-muted">
                                {{ $transaksiBulanan->count() }} transaksi
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Rata-rata per Transaksi
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                Rp
                                {{ number_format($transaksiBulanan->count() > 0 ? $pendapatanBulanan / $transaksiBulanan->count() : 0, 0, ',', '.') }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Transaksi Pending
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ App\Models\Transaksi::where('status_pembayaran', 'pending')->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart Section -->
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Grafik Penjualan 7 Hari Terakhir</h6>
                </div>
                <div class="card-body">
                    <canvas id="salesChart" width="400" height="200"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Top 5 Barang Terlaris</h6>
                </div>
                <div class="card-body">
                    @php
                        $topItems = App\Models\TransaksiDetail::with('inventaris')
                            ->selectRaw('inventaris_id, SUM(jumlah) as total_terjual')
                            ->groupBy('inventaris_id')
                            ->orderBy('total_terjual', 'desc')
                            ->take(5)
                            ->get();
                    @endphp

                    @forelse($topItems as $item)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <div class="font-weight-bold">{{ $item->inventaris->nama_barang }}</div>
                                <small class="text-muted">{{ $item->inventaris->kategori }}</small>
                            </div>
                            <span class="badge bg-primary">{{ $item->total_terjual }} unit</span>
                        </div>
                    @empty
                        <p class="text-muted text-center">Belum ada data penjualan</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Transaction List -->
    <!-- Detailed Transaction List -->
    <div class="card shadow-lg border-0 rounded-3">
        <div class="card-body">
            <h6 class="mb-3 fw-bold text-primary">Detail Transaksi Bulan Ini</h6>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="bg-gradient text-dark fw-bold" style="background: linear-gradient(90deg,#0d6efd,#0dcaf0);">
                        <tr>
                            <th>No</th>
                            <th>No. Transaksi</th>
                            <th>Tanggal</th>
                            <th>Pelanggan</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Metode</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksiBulanan->take(20) as $index => $transaksi)
                            <tr>
                                <td class="fw-bold">{{ $index + 1 }}</td>
                                <td><span class="text-primary fw-semibold">{{ $transaksi->no_transaksi }}</span></td>
                                <td>{{ $transaksi->tanggal_transaksi->format('d/m/Y') }}</td>
                                <td>{{ $transaksi->pelanggan->nama ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-secondary rounded-pill">{{ $transaksi->details->count() }}
                                        items</span>
                                </td>
                                <td>Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</td>
                                <td>
                                    <span
                                        class="badge rounded-pill
                                    {{ $transaksi->status_pembayaran == 'lunas'
                                        ? 'bg-success'
                                        : ($transaksi->status_pembayaran == 'pending'
                                            ? 'bg-warning text-dark'
                                            : 'bg-danger') }}">
                                        {{ ucfirst($transaksi->status_pembayaran) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="text-capitalize">
                                        {{ str_replace('_', ' ', $transaksi->metode_pembayaran) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('transaksi.show', $transaksi->id) }}"
                                            class="btn btn-sm btn-outline-info" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('transaksi.print', $transaksi->id) }}"
                                            class="btn btn-sm btn-outline-success" title="Print" target="_blank">
                                            <i class="fas fa-print"></i>
                                        </a>
                                        @if ($transaksi->status_pembayaran != 'batal')
                                            <a href="{{ route('transaksi.edit', $transaksi->id) }}"
                                                class="btn btn-sm btn-outline-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @endif
                                        <form action="{{ route('transaksi.destroy', $transaksi->id) }}"
                                            method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                title="Hapus"
                                                onclick="return confirm('Apakah Anda yakin ingin menghapus transaksi ini?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center">
                                    <div class="py-4">
                                        <i class="fas fa-chart-bar fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">Belum ada transaksi bulan ini</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($transaksiBulanan->count() > 20)
                <div class="text-center mt-3">
                    <p class="text-muted">Menampilkan 20 dari {{ $transaksiBulanan->count() }} transaksi</p>
                    <a href="{{ route('transaksi.index') }}" class="btn btn-outline-primary shadow-sm">
                        <i class="fas fa-list me-1"></i> Lihat Semua Transaksi
                    </a>
                </div>
            @endif
        </div>
    </div>


    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            // Sales Chart
            const ctx = document.getElementById('salesChart').getContext('2d');

            // Generate data for last 7 days
            const last7Days = [];
            const salesData = [];

            for (let i = 6; i >= 0; i--) {
                const date = new Date();
                date.setDate(date.getDate() - i);
                last7Days.push(date.toLocaleDateString('id-ID', {
                    weekday: 'short',
                    day: 'numeric'
                }));

                // Simulate sales data (in real app, this would come from controller)
                salesData.push(Math.floor(Math.random() * 10000000) + 1000000);
            }

            const salesChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: last7Days,
                    datasets: [{
                        label: 'Penjualan (Rp)',
                        data: salesData,
                        borderColor: 'rgb(75, 192, 192)',
                        backgroundColor: 'rgba(75, 192, 192, 0.1)',
                        tension: 0.1,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return 'Rp ' + value.toLocaleString('id-ID');
                                }
                            }
                        }
                    },
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return 'Penjualan: Rp ' + context.parsed.y.toLocaleString('id-ID');
                                }
                            }
                        }
                    }
                }
            });

            function exportToExcel() {
                // Simple table to CSV export
                const table = document.querySelector('.table');
                const rows = Array.from(table.querySelectorAll('tr'));
                const csv = rows.map(row => {
                    const cells = Array.from(row.querySelectorAll('th, td'));
                    return cells.map(cell => cell.textContent.trim()).join(',');
                }).join('\
                                ');

                const blob = new Blob([csv], {
                    type: 'text/csv'
                });
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'laporan_penjualan_' + new Date().toISOString().split('T')[0] + '.csv';
                a.click();
                window.URL.revokeObjectURL(url);
            }
        </script>
    @endpush
</x-layout>

<style>
    @media print {

        .btn-toolbar,
        .card-header .btn {
            display: none !important;
        }

        .card {
            border: 1px solid #000 !important;
            box-shadow: none !important;
        }
    }
</style>
