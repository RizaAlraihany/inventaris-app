<x-layout>
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Detail Inventaris: {{ $inventaris->nama_barang }}</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('inventaris.edit', $inventaris->id) }}" class="btn btn-sm btn-warning">
                    <i class="fas fa-edit me-1"></i>
                    Edit
                </a>
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="window.print()">
                    <i class="fas fa-print me-1"></i>
                    Print
                </button>
            </div>
            <a href="{{ route('inventaris.index') }}" class="btn btn-sm btn-secondary">
                <i class="fas fa-arrow-left me-1"></i>
                Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Informasi Dasar -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        Informasi Barang
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold" width="40%">Kode Barang:</td>
                                    <td>
                                        <span class="badge bg-primary fs-6">{{ $inventaris->kode_barang }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Nama Barang:</td>
                                    <td>{{ $inventaris->nama_barang }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Kategori:</td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $inventaris->kategori }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Supplier:</td>
                                    <td>{{ $inventaris->supplier ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Status:</td>
                                    <td>
                                        <span
                                            class="badge bg-{{ $inventaris->status == 'aktif' ? 'success' : 'secondary' }}">
                                            {{ ucfirst($inventaris->status) }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold" width="40%">Stok Saat Ini:</td>
                                    <td>
                                        <span
                                            class="badge bg-{{ $inventaris->stok <= 5 ? 'danger' : ($inventaris->stok <= 10 ? 'warning' : 'success') }} fs-6">
                                            {{ $inventaris->stok }} unit
                                        </span>
                                        @if ($inventaris->stok <= 10)
                                            <small class="text-muted d-block">
                                                <i class="fas fa-exclamation-triangle text-warning"></i>
                                                Stok {{ $inventaris->stok <= 5 ? 'kritis' : 'rendah' }}
                                            </small>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Harga Beli:</td>
                                    <td>Rp {{ number_format($inventaris->harga_beli, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Harga Jual:</td>
                                    <td>Rp {{ number_format($inventaris->harga_jual, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Margin:</td>
                                    <td>
                                        <span class="text-success fw-bold">
                                            Rp
                                            {{ number_format($inventaris->harga_jual - $inventaris->harga_beli, 0, ',', '.') }}
                                            ({{ number_format((($inventaris->harga_jual - $inventaris->harga_beli) / $inventaris->harga_beli) * 100, 1) }}%)
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Tanggal Masuk:</td>
                                    <td>{{ $inventaris->tanggal_masuk->format('d F Y') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    @if ($inventaris->deskripsi)
                        <div class="mt-3">
                            <h6 class="fw-bold">Deskripsi:</h6>
                            <p class="text-muted">{{ $inventaris->deskripsi }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Riwayat Transaksi -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-history me-2"></i>
                        Riwayat Transaksi
                    </h5>
                    <span class="badge bg-info">{{ $inventaris->transaksiDetails->count() }} transaksi</span>
                </div>
                <div class="card-body">
                    @if ($inventaris->transaksiDetails->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-sm">
                                <thead class="bg-gradient text-dark fw-bold"
                                    style="background: linear-gradient(90deg,#0d6efd,#0dcaf0);">
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>No. Transaksi</th>
                                        <th>Pelanggan</th>
                                        <th>Jumlah</th>
                                        <th>Harga Satuan</th>
                                        <th>Subtotal</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($inventaris->transaksiDetails->take(10) as $detail)
                                        <tr>
                                            <td>{{ $detail->transaksi->tanggal_transaksi->format('d/m/Y') }}</td>
                                            <td>
                                                <a href="{{ route('transaksi.show', $detail->transaksi->id) }}"
                                                    class="text-decoration-none">
                                                    {{ $detail->transaksi->no_transaksi }}
                                                </a>
                                            </td>
                                            <td>{{ $detail->transaksi->pelanggan->nama }}</td>
                                            <td>{{ $detail->jumlah }} unit</td>
                                            <td>Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                                            <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                            <td>
                                                <span
                                                    class="badge bg-{{ $detail->transaksi->status_pembayaran == 'lunas' ? 'success' : ($detail->transaksi->status_pembayaran == 'pending' ? 'warning' : 'danger') }}">
                                                    {{ ucfirst($detail->transaksi->status_pembayaran) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if ($inventaris->transaksiDetails->count() > 10)
                            <div class="text-center mt-3">
                                <p class="text-muted">Menampilkan 10 dari {{ $inventaris->transaksiDetails->count() }}
                                    transaksi</p>
                            </div>
                        @endif
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Belum ada transaksi untuk barang ini</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Statistik -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-bar me-2"></i>
                        Statistik Penjualan
                    </h5>
                </div>
                <div class="card-body">
                    @php
                        $totalTerjual = $inventaris->transaksiDetails->sum('jumlah');
                        $totalPendapatan = $inventaris->transaksiDetails->sum('subtotal');
                        $rataRataHarga = $inventaris->transaksiDetails->avg('harga_satuan');
                    @endphp

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted">Total Terjual:</span>
                        <span class="fw-bold text-primary">{{ $totalTerjual }} unit</span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted">Total Pendapatan:</span>
                        <span class="fw-bold text-success">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted">Rata-rata Harga Jual:</span>
                        <span class="fw-bold">Rp {{ number_format($rataRataHarga ?? 0, 0, ',', '.') }}</span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted">Nilai Stok Saat Ini:</span>
                        <span class="fw-bold text-info">Rp
                            {{ number_format($inventaris->stok * $inventaris->harga_beli, 0, ',', '.') }}</span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Potensi Keuntungan:</span>
                        <span class="fw-bold text-warning">
                            Rp
                            {{ number_format($inventaris->stok * ($inventaris->harga_jual - $inventaris->harga_beli), 0, ',', '.') }}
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
                        <a href="{{ route('inventaris.edit', $inventaris->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-2"></i>
                            Edit Barang
                        </a>

                        @if ($inventaris->stok <= 10)
                            <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                data-bs-target="#addStockModal">
                                <i class="fas fa-plus me-2"></i>
                                Tambah Stok
                            </button>
                        @endif

                        <a href="{{ route('transaksi.create') }}?item={{ $inventaris->id }}"
                            class="btn btn-primary">
                            <i class="fas fa-shopping-cart me-2"></i>
                            Buat Transaksi
                        </a>

                        <button type="button" class="btn btn-outline-secondary" onclick="window.print()">
                            <i class="fas fa-print me-2"></i>
                            Print Detail
                        </button>
                    </div>
                </div>
            </div>

            <!-- Alert Card -->
            @if ($inventaris->stok <= 10)
                <div class="card border-{{ $inventaris->stok <= 5 ? 'danger' : 'warning' }}">
                    <div class="card-body">
                        <h6 class="card-title text-{{ $inventaris->stok <= 5 ? 'danger' : 'warning' }}">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Stok {{ $inventaris->stok <= 5 ? 'Kritis' : 'Rendah' }}
                        </h6>
                        <p class="card-text small">
                            Stok barang ini sudah {{ $inventaris->stok <= 5 ? 'sangat rendah' : 'mulai menipis' }}.
                            Segera lakukan pemesanan ulang untuk menghindari kehabisan stok.
                        </p>
                        @if ($inventaris->supplier)
                            <small class="text-muted">
                                <i class="fas fa-truck me-1"></i>
                                Hubungi: {{ $inventaris->supplier }}
                            </small>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Modal Tambah Stok -->
    <div class="modal fade" id="addStockModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Stok: {{ $inventaris->nama_barang }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('inventaris.tambah-stok', $inventaris->id) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="jumlah_tambah" class="form-label">Jumlah Stok yang Ditambahkan</label>
                            <input type="number" class="form-control" id="jumlah_tambah" name="jumlah_tambah"
                                min="1" required>
                        </div>
                        <div class="mb-3">
                            <label for="catatan" class="form-label">Catatan (Optional)</label>
                            <textarea class="form-control" id="catatan" name="catatan" rows="2"
                                placeholder="Contoh: Pembelian dari supplier ABC"></textarea>
                        </div>
                        <div class="alert alert-info">
                            <small>
                                <i class="fas fa-info-circle me-1"></i>
                                Stok saat ini: <strong>{{ $inventaris->stok }} unit</strong>
                            </small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-plus me-1"></i>
                            Tambah Stok
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>

<style>
    @media print {

        .btn-toolbar,
        .btn,
        .modal {
            display: none !important;
        }

        .card {
            border: 1px solid #000 !important;
            box-shadow: none !important;
            break-inside: avoid;
        }
    }
</style>
