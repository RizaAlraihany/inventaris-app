<x-layout>
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2 fw-bold text-primary">📦 Data Inventaris</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('inventaris.create') }}" class="btn btn-sm btn-primary shadow-sm">
                <i class="fas fa-plus me-1"></i>
                Tambah Barang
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
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Harga Beli</th>
                            <th>Harga Jual</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($inventaris as $index => $item)
                            <tr>
                                <td class="fw-bold">{{ $inventaris->firstItem() + $index }}</td>
                                <td><span class="text-primary fw-semibold">{{ $item->kode_barang }}</span></td>
                                <td>{{ $item->nama_barang }}</td>
                                <td>
                                    <span class="badge bg-info text-dark">{{ $item->kategori }}</span>
                                </td>
                                <td>
                                    <span
                                        class="badge rounded-pill bg-{{ $item->stok <= 5 ? 'danger' : ($item->stok <= 10 ? 'warning text-dark' : 'success') }}">
                                        {{ $item->stok }}
                                    </span>
                                </td>
                                <td>Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                                <td>
                                    <span
                                        class="badge rounded-pill bg-{{ $item->status == 'aktif' ? 'success' : 'secondary' }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('inventaris.show', $item->id) }}"
                                            class="btn btn-sm btn-outline-info" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('inventaris.edit', $item->id) }}"
                                            class="btn btn-sm btn-outline-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('inventaris.destroy', $item->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"
                                                onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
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
                                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">Belum ada data inventaris</p>
                                        <a href="{{ route('inventaris.create') }}" class="btn btn-primary shadow-sm">
                                            <i class="fas fa-plus me-1"></i>
                                            Tambah Barang Pertama
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($inventaris->hasPages())
                <div class="d-flex justify-content-center mt-3">
                    {{ $inventaris->links() }}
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
