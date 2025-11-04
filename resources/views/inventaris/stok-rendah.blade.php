<x-layout>
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">
            <i class="fas fa-exclamation-triangle text-warning me-2"></i>
            Alert Stok Rendah
        </h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="window.print()">
                    <i class="fas fa-print me-1"></i>
                    Print
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="exportToExcel()">
                    <i class="fas fa-file-excel me-1"></i>
                    Export
                </button>
            </div>
            <a href="{{ route('inventaris.index') }}" class="btn btn-sm btn-primary">
                <i class="fas fa-boxes me-1"></i>
                Lihat Semua Inventaris
            </a>
        </div>
    </div>

    <!-- Alert Summary -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Stok Kritis (≤ 5)
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $inventaris->where('stok', '<=', 5)->count() }}
                            </div>
                            <div class="small text-muted">item</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-circle fa-2x text-gray-300"></i>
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
                                Stok Rendah (6-10)
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $inventaris->whereBetween('stok', [6, 10])->count() }}
                            </div>
                            <div class="small text-muted">item</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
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
                                Total Item Alert
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $inventaris->count() }}
                            </div>
                            <div class="small text-muted">dari {{ App\Models\Inventaris::count() }} total item</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Nilai Stok Alert
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                Rp
                                {{ number_format($inventaris->sum(function ($item) {return $item->stok * $item->harga_beli;}),0,',','.') }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" id="filterForm">
                <div class="row">
                    <div class="col-md-3">
                        <label for="kategori" class="form-label">Kategori</label>
                        <select class="form-select" id="kategori" name="kategori">
                            <option value="">Semua Kategori</option>
                            @foreach (App\Models\Inventaris::select('kategori')->distinct()->pluck('kategori') as $kategori)
                                <option value="{{ $kategori }}"
                                    {{ request('kategori') == $kategori ? 'selected' : '' }}>
                                    {{ $kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="level" class="form-label">Level Alert</label>
                        <select class="form-select" id="level" name="level">
                            <option value="">Semua Level</option>
                            <option value="kritis" {{ request('level') == 'kritis' ? 'selected' : '' }}>Kritis (≤ 5)
                            </option>
                            <option value="rendah" {{ request('level') == 'rendah' ? 'selected' : '' }}>Rendah (6-10)
                            </option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="supplier" class="form-label">Supplier</label>
                        <select class="form-select" id="supplier" name="supplier">
                            <option value="">Semua Supplier</option>
                            @foreach (App\Models\Inventaris::whereNotNull('supplier')->select('supplier')->distinct()->pluck('supplier') as $supplier)
                                <option value="{{ $supplier }}"
                                    {{ request('supplier') == $supplier ? 'selected' : '' }}>
                                    {{ $supplier }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-search me-1"></i>
                            Filter
                        </button>
                        <a href="{{ route('inventaris.stok.rendah') }}" class="btn btn-secondary">
                            <i class="fas fa-refresh me-1"></i>
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Stok Rendah Table -->
    <div class="card shadow-lg border-0 rounded-3">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold text-primary mb-0">
                    <i class="fas fa-list me-1"></i>
                    Daftar Barang Stok Rendah
                </h6>
                <span class="badge bg-warning rounded-pill">
                    {{ $inventaris->count() }} item
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="bg-gradient text-dark fw-bold"
                        style="background: linear-gradient(90deg,#0d6efd,#0dcaf0);">
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Supplier</th>
                            <th>Stok</th>
                            <th>Harga Beli</th>
                            <th>Nilai Stok</th>
                            <th>Alert</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($inventaris as $index => $item)
                            <tr>
                                <td class="fw-bold">{{ $index + 1 }}</td>
                                <td><span class="text-primary fw-semibold">{{ $item->kode_barang }}</span></td>
                                <td>
                                    <div>
                                        <strong>{{ $item->nama_barang }}</strong>
                                        @if ($item->deskripsi)
                                            <br>
                                            <small class="text-muted">{{ Str::limit($item->deskripsi, 50) }}</small>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-secondary rounded-pill">{{ $item->kategori }}</span>
                                </td>
                                <td>{{ $item->supplier ?? '-' }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <span
                                            class="badge rounded-pill bg-{{ $item->stok <= 5 ? 'danger' : 'warning' }} me-2">
                                            {{ $item->stok }}
                                        </span>
                                        @if ($item->stok <= 5)
                                            <i class="fas fa-exclamation-circle text-danger" title="Stok Kritis"></i>
                                        @else
                                            <i class="fas fa-exclamation-triangle text-warning"
                                                title="Stok Rendah"></i>
                                        @endif
                                    </div>
                                </td>
                                <td>Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($item->stok * $item->harga_beli, 0, ',', '.') }}</td>
                                <td>
                                    @if ($item->stok <= 5)
                                        <span class="badge bg-danger rounded-pill">
                                            <i class="fas fa-exclamation-circle me-1"></i>Kritis
                                        </span>
                                    @else
                                        <span class="badge bg-warning rounded-pill text-dark">
                                            <i class="fas fa-exclamation-triangle me-1"></i>Rendah
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('inventaris.show', $item->id) }}"
                                            class="btn btn-sm btn-outline-info" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('inventaris.edit', $item->id) }}"
                                            class="btn btn-sm btn-outline-warning" title="Edit/Tambah Stok">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center">
                                    <div class="py-5">
                                        <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                                        <h5 class="text-success">Semua Stok Aman!</h5>
                                        <p class="text-muted">Tidak ada barang dengan stok rendah saat ini.</p>
                                        <a href="{{ route('inventaris.index') }}" class="btn btn-primary shadow-sm">
                                            <i class="fas fa-boxes me-1"></i>
                                            Lihat Semua Inventaris
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($inventaris->count() > 0)
                <div class="mt-4 p-3 bg-light rounded-3">
                    <h6 class="mb-3">
                        <i class="fas fa-lightbulb text-warning me-1"></i>
                        Rekomendasi Tindakan
                    </h6>
                    <ul class="mb-0">
                        <li class="mb-2">
                            <strong>Stok Kritis (≤ 5):</strong>
                            <span class="text-danger">Segera lakukan pemesanan ulang untuk menghindari kehabisan
                                stok.</span>
                        </li>
                        <li class="mb-2">
                            <strong>Stok Rendah (6-10):</strong>
                            <span class="text-warning">Rencanakan pemesanan dalam waktu dekat.</span>
                        </li>
                        <li>
                            <strong>Hubungi Supplier:</strong>
                            Koordinasi dengan supplier untuk memastikan ketersediaan barang.
                        </li>
                    </ul>
                </div>
            @endif
        </div>
    </div>


    @push('scripts')
        <script>
            function exportToExcel() {
                // Simple table to CSV export
                const table = document.getElementById('stokTable');
                const rows = Array.from(table.querySelectorAll('tr'));
                const csv = rows.map(row => {
                    const cells = Array.from(row.querySelectorAll('th, td'));
                    return cells.map(cell => {
                        // Clean up cell content (remove HTML tags and extra spaces)
                        return cell.textContent.trim().replace(/\s+/g, ' ');
                    }).join(',');
                }).join('\
                                ');

                const blob = new Blob([csv], {
                    type: 'text/csv'
                });
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'stok_rendah_' + new Date().toISOString().split('T')[0] + '.csv';
                a.click();
                window.URL.revokeObjectURL(url);
            }

            // Auto refresh setiap 5 menit untuk data real-time
            setInterval(function() {
                if (confirm('Data stok mungkin sudah berubah. Refresh halaman untuk data terbaru?')) {
                    location.reload();
                }
            }, 300000); // 5 menit
        </script>
    @endpush
</x-layout>

<style>
    .border-left-danger {
        border-left: 0.25rem solid #e74a3b !important;
    }

    @media print {

        .btn-toolbar,
        .card-header .btn,
        .btn-group {
            display: none !important;
        }

        .card {
            border: 1px solid #000 !important;
            box-shadow: none !important;
        }

        .table-danger {
            background-color: #f8d7da !important;
        }

        .table-warning {
            background-color: #fff3cd !important;
        }
    }

    .table-danger {
        --bs-table-accent-bg: rgba(220, 53, 69, 0.075);
    }

    .table-warning {
        --bs-table-accent-bg: rgba(255, 193, 7, 0.075);
    }
</style>
