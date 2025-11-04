<x-layout>
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom ">
        <h1 class="h2 fw-bold text-primary">👥 Data Pelanggan</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('pelanggan.create') }}" class="btn btn-sm btn-primary shadow-sm">
                <i class="fas fa-plus me-1"></i>
                Tambah Pelanggan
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
                            <th>Kode Pelanggan</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Kota</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pelanggan as $index => $item)
                            <tr>
                                <td class="fw-bold">{{ $pelanggan->firstItem() + $index }}</td>
                                <td><span class="text-primary fw-semibold">{{ $item->kode_pelanggan }}</span></td>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->email }}</td>
                                <td>{{ $item->telepon ?? '-' }}</td>
                                <td>{{ $item->kota ?? '-' }}</td>
                                <td>
                                    <span
                                        class="badge rounded-pill bg-{{ $item->status == 'aktif' ? 'success' : 'secondary' }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('pelanggan.show', $item->id) }}"
                                            class="btn btn-sm btn-outline-info" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('pelanggan.edit', $item->id) }}"
                                            class="btn btn-sm btn-outline-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('pelanggan.destroy', $item->id) }}" method="POST"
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
                                <td colspan="8" class="text-center">
                                    <div class="py-4">
                                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">Belum ada data pelanggan</p>
                                        <a href="{{ route('pelanggan.create') }}" class="btn btn-primary shadow-sm">
                                            <i class="fas fa-plus me-1"></i>
                                            Tambah Pelanggan Pertama
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($pelanggan->hasPages())
                <div class="d-flex justify-content-center mt-3">
                    {{ $pelanggan->links() }}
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
