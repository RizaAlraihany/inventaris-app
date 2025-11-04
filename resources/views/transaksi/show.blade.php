<x-layout>
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Detail Transaksi: {{ $transaksi->no_transaksi }}</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                @if ($transaksi->status_pembayaran != 'batal')
                    <a href="{{ route('transaksi.edit', $transaksi->id) }}" class="btn btn-sm btn-warning">
                        <i class="fas fa-edit me-1"></i>
                        Edit
                    </a>
                @endif
                <a href="{{ route('transaksi.print', $transaksi->id) }}" class="btn btn-sm btn-success" target="_blank">
                    <i class="fas fa-print me-1"></i>
                    Print Invoice
                </a>
            </div>
            <a href="{{ route('transaksi.index') }}" class="btn btn-sm btn-secondary">
                <i class="fas fa-arrow-left me-1"></i>
                Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Informasi Transaksi -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        Informasi Transaksi
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold" width="40%">No. Transaksi:</td>
                                    <td>
                                        <span class="badge bg-primary fs-6">{{ $transaksi->no_transaksi }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Tanggal Transaksi:</td>
                                    <td>{{ $transaksi->tanggal_transaksi->format('d F Y') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Pelanggan:</td>
                                    <td>
                                        <a href="{{ route('pelanggan.show', $transaksi->pelanggan->id) }}"
                                            class="text-decoration-none">
                                            {{ $transaksi->pelanggan->nama }}
                                        </a>
                                        <br>
                                        <small class="text-muted">{{ $transaksi->pelanggan->kode_pelanggan }}</small>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Status Pembayaran:</td>
                                    <td>
                                        <span
                                            class="badge bg-{{ $transaksi->status_pembayaran == 'lunas' ? 'success' : ($transaksi->status_pembayaran == 'pending' ? 'warning' : 'danger') }} fs-6">
                                            {{ ucfirst($transaksi->status_pembayaran) }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold" width="40%">Metode Pembayaran:</td>
                                    <td class="text-capitalize">
                                        {{ str_replace('_', ' ', $transaksi->metode_pembayaran) }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Total Items:</td>
                                    <td>{{ $transaksi->details->sum('jumlah') }} unit</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Dibuat:</td>
                                    <td>
                                        {{ $transaksi->created_at->format('d F Y H:i') }}
                                        <br>
                                        <small class="text-muted">{{ $transaksi->created_at->diffForHumans() }}</small>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Terakhir Update:</td>
                                    <td>
                                        {{ $transaksi->updated_at->format('d F Y H:i') }}
                                        <br>
                                        <small class="text-muted">{{ $transaksi->updated_at->diffForHumans() }}</small>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    @if ($transaksi->catatan)
                        <div class="mt-3">
                            <h6 class="fw-bold">Catatan:</h6>
                            <p class="text-muted">{{ $transaksi->catatan }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Detail Items -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-shopping-cart me-2"></i>
                        Detail Items
                    </h5>
                    <span class="badge bg-info">{{ $transaksi->details->count() }} items</span>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead class="bg-gradient text-dark fw-bold"
                                style="background: linear-gradient(90deg,#0d6efd,#0dcaf0);">
                                <tr>
                                    <th>No</th>
                                    <th>Kode Barang</th>
                                    <th>Nama Barang</th>
                                    <th>Kategori</th>
                                    <th>Jumlah</th>
                                    <th>Harga Satuan</th>
                                    <th>Subtotal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($transaksi->details as $index => $detail)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <span
                                                class="badge bg-secondary">{{ $detail->inventaris->kode_barang }}</span>
                                        </td>
                                        <td>
                                            <strong>{{ $detail->inventaris->nama_barang }}</strong>
                                            @if ($detail->inventaris->deskripsi)
                                                <br><small
                                                    class="text-muted">{{ Str::limit($detail->inventaris->deskripsi, 50) }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $detail->inventaris->kategori }}</span>
                                        </td>
                                        <td>
                                            <span class="fw-bold">{{ $detail->jumlah }}</span> unit
                                        </td>
                                        <td>Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                                        <td class="fw-bold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                        <td>
                                            <a href="{{ route('inventaris.show', $detail->inventaris->id) }}"
                                                class="btn btn-sm btn-outline-primary" title="Lihat Barang">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="4" class="text-end">Subtotal:</th>
                                    <th>{{ $transaksi->details->sum('jumlah') }} unit</th>
                                    <th></th>
                                    <th>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</th>
                                    <th></th>
                                </tr>
                                @if ($transaksi->diskon > 0)
                                    <tr>
                                        <th colspan="6" class="text-end">Diskon:</th>
                                        <th class="text-danger">- Rp
                                            {{ number_format($transaksi->diskon, 0, ',', '.') }}</th>
                                        <th></th>
                                    </tr>
                                @endif
                                @if ($transaksi->pajak > 0)
                                    <tr>
                                        <th colspan="6" class="text-end">Pajak:</th>
                                        <th class="text-info">+ Rp {{ number_format($transaksi->pajak, 0, ',', '.') }}
                                        </th>
                                        <th></th>
                                    </tr>
                                @endif
                                <tr class="table-dark">
                                    <th colspan="6" class="text-end">TOTAL BAYAR:</th>
                                    <th class="fs-5">Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}
                                    </th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Ringkasan Pembayaran -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-calculator me-2"></i>
                        Ringkasan Pembayaran
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted">Subtotal:</span>
                        <span class="fw-bold">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
                    </div>

                    @if ($transaksi->diskon > 0)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted">Diskon:</span>
                            <span class="fw-bold text-danger">- Rp
                                {{ number_format($transaksi->diskon, 0, ',', '.') }}</span>
                        </div>
                    @endif

                    @if ($transaksi->pajak > 0)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted">Pajak:</span>
                            <span class="fw-bold text-info">+ Rp
                                {{ number_format($transaksi->pajak, 0, ',', '.') }}</span>
                        </div>
                    @endif

                    <hr>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-bold">TOTAL BAYAR:</span>
                        <span class="fw-bold fs-5 text-primary">Rp
                            {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted">Metode Pembayaran:</span>
                        <span
                            class="badge bg-secondary text-capitalize">{{ str_replace('_', ' ', $transaksi->metode_pembayaran) }}</span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Status:</span>
                        <span
                            class="badge bg-{{ $transaksi->status_pembayaran == 'lunas' ? 'success' : ($transaksi->status_pembayaran == 'pending' ? 'warning' : 'danger') }}">
                            {{ ucfirst($transaksi->status_pembayaran) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Informasi Pelanggan -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-user me-2"></i>
                        Informasi Pelanggan
                    </h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <i class="fas fa-user-circle fa-3x text-muted"></i>
                    </div>

                    <h6 class="text-center mb-3">{{ $transaksi->pelanggan->nama }}</h6>

                    <div class="small">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Kode:</span>
                            <span>{{ $transaksi->pelanggan->kode_pelanggan }}</span>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Email:</span>
                            <span>{{ $transaksi->pelanggan->email }}</span>
                        </div>

                        @if ($transaksi->pelanggan->telepon)
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Telepon:</span>
                                <span>{{ $transaksi->pelanggan->telepon }}</span>
                            </div>
                        @endif

                        @if ($transaksi->pelanggan->kota)
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Kota:</span>
                                <span>{{ $transaksi->pelanggan->kota }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="d-grid mt-3">
                        <a href="{{ route('pelanggan.show', $transaksi->pelanggan->id) }}"
                            class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-eye me-1"></i>
                            Lihat Detail Pelanggan
                        </a>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-tools me-2"></i>
                        Aksi Cepat
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        @if ($transaksi->status_pembayaran != 'batal')
                            <a href="{{ route('transaksi.edit', $transaksi->id) }}" class="btn btn-warning">
                                <i class="fas fa-edit me-2"></i>
                                Edit Transaksi
                            </a>
                        @endif

                        <a href="{{ route('transaksi.print', $transaksi->id) }}" class="btn btn-success"
                            target="_blank">
                            <i class="fas fa-print me-2"></i>
                            Print Invoice
                        </a>

                        <a href="{{ route('transaksi.create') }}?pelanggan={{ $transaksi->pelanggan->id }}"
                            class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>
                            Transaksi Baru (Pelanggan Sama)
                        </a>

                        @if ($transaksi->pelanggan->email)
                            <a href="mailto:{{ $transaksi->pelanggan->email }}?subject=Invoice {{ $transaksi->no_transaksi }}"
                                class="btn btn-outline-primary">
                                <i class="fas fa-envelope me-2"></i>
                                Kirim Email
                            </a>
                        @endif

                        @if ($transaksi->status_pembayaran == 'pending')
                            <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST"
                                class="d-inline">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status_pembayaran" value="lunas">
                                <input type="hidden" name="pelanggan_id" value="{{ $transaksi->pelanggan_id }}">
                                <input type="hidden" name="tanggal_transaksi"
                                    value="{{ $transaksi->tanggal_transaksi->format('Y-m-d') }}">
                                <input type="hidden" name="metode_pembayaran"
                                    value="{{ $transaksi->metode_pembayaran }}">
                                <input type="hidden" name="diskon" value="{{ $transaksi->diskon }}">
                                <input type="hidden" name="pajak" value="{{ $transaksi->pajak }}">
                                <input type="hidden" name="catatan" value="{{ $transaksi->catatan }}">
                                <button type="submit" class="btn btn-success w-100"
                                    onclick="return confirm('Yakin ingin menandai transaksi ini sebagai LUNAS?')">
                                    <i class="fas fa-check me-2"></i>
                                    Tandai Lunas
                                </button>
                            </form>
                        @endif

                        @if ($transaksi->status_pembayaran != 'batal')
                            <hr>
                            <form action="{{ route('transaksi.destroy', $transaksi->id) }}" method="POST"
                                class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger w-100"
                                    onclick="return confirm('Yakin ingin membatalkan transaksi ini? Stok akan dikembalikan.')">
                                    <i class="fas fa-ban me-2"></i>
                                    Batalkan Transaksi
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>

<style>
    @media print {

        .btn-toolbar,
        .btn,
        .card-header {
            display: none !important;
        }

        .card {
            border: 1px solid #000 !important;
            box-shadow: none !important;
            break-inside: avoid;
        }
    }
</style>
