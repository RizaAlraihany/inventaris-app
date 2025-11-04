<x-layout>
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom ">
        <h1 class="h2 fw-bold text-primary">💳 Data Transaksi</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('transaksi.create') }}" class="btn btn-sm btn-primary shadow-sm">
                <i class="fas fa-plus me-1"></i>
                Transaksi Baru
            </a>
        </div>
    </div>

    <div class="card shadow-lg border-0 rounded-3">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="bg-gradient text-dark fw-bold"
                        style="background: linear-gradient(90deg,#0d6efd,#0dcaf0);">
                        <tr>
                            <th>No</th>
                            <th>No. Transaksi</th>
                            <th>Tanggal</th>
                            <th>Pelanggan</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Metode</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksi as $index => $item)
                            <tr>
                                <td class="fw-bold">{{ $transaksi->firstItem() + $index }}</td>
                                <td><span class="text-primary fw-semibold">{{ $item->no_transaksi }}</span></td>
                                <td>{{ $item->tanggal_transaksi->format('d/m/Y') }}</td>
                                <td>{{ $item->pelanggan->nama ?? '-' }}</td>
                                <td>Rp {{ number_format($item->total_bayar, 0, ',', '.') }}</td>
                                <td>
                                    <span
                                        class="badge rounded-pill 
                                        {{ $item->status_pembayaran == 'lunas'
                                            ? 'bg-success'
                                            : ($item->status_pembayaran == 'pending'
                                                ? 'bg-warning text-dark'
                                                : 'bg-danger') }}">
                                        {{ ucfirst($item->status_pembayaran) }}
                                    </span>
                                </td>
                                <td>
                                    <span
                                        class="text-capitalize">{{ str_replace('_', ' ', $item->metode_pembayaran) }}</span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('transaksi.show', $item->id) }}"
                                            class="btn btn-sm btn-outline-info" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('transaksi.print', $item->id) }}"
                                            class="btn btn-sm btn-outline-success" title="Print" target="_blank">
                                            <i class="fas fa-print"></i>
                                        </a>
                                        @if ($item->status_pembayaran != 'batal')
                                            <a href="{{ route('transaksi.edit', $item->id) }}"
                                                class="btn btn-sm btn-outline-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @endif
                                        <form action="{{ route('transaksi.destroy', $item->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"
                                                onclick="return confirm('Apakah Anda yakin ingin menghapus transaksi ini?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">
                                    <div class="py-4">
                                        <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">Belum ada transaksi</p>
                                        <a href="{{ route('transaksi.create') }}" class="btn btn-primary shadow-sm">
                                            <i class="fas fa-plus me-1"></i>
                                            Buat Transaksi Pertama
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($transaksi->hasPages())
                <div class="d-flex justify-content-center mt-3">
                    {{ $transaksi->links() }}
                </div>
            @endif
        </div>
    </div>

    <style>
        .table thead th {
            position: sticky;
            top: 0;
            z-index: 1;
        }

        .table-hover tbody tr:hover {
            background-color: #f1f9ff;
            transition: 0.2s;
        }

        .card {
            border-radius: 1rem;
        }

        .btn-group .btn {
            margin: 0 2px;
        }
    </style>
</x-layout>
