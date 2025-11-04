<x-layout>
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Edit Transaksi: {{ $transaksi->no_transaksi }}</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('transaksi.index') }}" class="btn btn-sm btn-secondary">
                <i class="fas fa-arrow-left me-1"></i>
                Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="pelanggan_id" class="form-label">Pelanggan <span
                                        class="text-danger">*</span></label>
                                <select class="form-select @error('pelanggan_id') is-invalid @enderror"
                                    id="pelanggan_id" name="pelanggan_id" required>
                                    <option value="">Pilih Pelanggan</option>
                                    @foreach ($pelanggan as $item)
                                        <option value="{{ $item->id }}"
                                            {{ old('pelanggan_id', $transaksi->pelanggan_id) == $item->id ? 'selected' : '' }}>
                                            {{ $item->kode_pelanggan }} - {{ $item->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('pelanggan_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="tanggal_transaksi" class="form-label">Tanggal Transaksi <span
                                        class="text-danger">*</span></label>
                                <input type="date"
                                    class="form-control @error('tanggal_transaksi') is-invalid @enderror"
                                    id="tanggal_transaksi" name="tanggal_transaksi"
                                    value="{{ old('tanggal_transaksi', $transaksi->tanggal_transaksi->format('Y-m-d')) }}"
                                    required>
                                @error('tanggal_transaksi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="metode_pembayaran" class="form-label">Metode Pembayaran <span
                                        class="text-danger">*</span></label>
                                <select class="form-select @error('metode_pembayaran') is-invalid @enderror"
                                    id="metode_pembayaran" name="metode_pembayaran" required>
                                    <option value="">Pilih Metode</option>
                                    <option value="cash"
                                        {{ old('metode_pembayaran', $transaksi->metode_pembayaran) == 'cash' ? 'selected' : '' }}>
                                        Cash</option>
                                    <option value="transfer"
                                        {{ old('metode_pembayaran', $transaksi->metode_pembayaran) == 'transfer' ? 'selected' : '' }}>
                                        Transfer</option>
                                    <option value="kartu_kredit"
                                        {{ old('metode_pembayaran', $transaksi->metode_pembayaran) == 'kartu_kredit' ? 'selected' : '' }}>
                                        Kartu Kredit</option>
                                    <option value="kartu_debit"
                                        {{ old('metode_pembayaran', $transaksi->metode_pembayaran) == 'kartu_debit' ? 'selected' : '' }}>
                                        Kartu Debit</option>
                                </select>
                                @error('metode_pembayaran')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="status_pembayaran" class="form-label">Status Pembayaran <span
                                        class="text-danger">*</span></label>
                                <select class="form-select @error('status_pembayaran') is-invalid @enderror"
                                    id="status_pembayaran" name="status_pembayaran" required>
                                    <option value="pending"
                                        {{ old('status_pembayaran', $transaksi->status_pembayaran) == 'pending' ? 'selected' : '' }}>
                                        Pending</option>
                                    <option value="lunas"
                                        {{ old('status_pembayaran', $transaksi->status_pembayaran) == 'lunas' ? 'selected' : '' }}>
                                        Lunas</option>
                                    <option value="batal"
                                        {{ old('status_pembayaran', $transaksi->status_pembayaran) == 'batal' ? 'selected' : '' }}>
                                        Batal</option>
                                </select>
                                @error('status_pembayaran')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="diskon" class="form-label">Diskon</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control @error('diskon') is-invalid @enderror"
                                        id="diskon" name="diskon" value="{{ old('diskon', $transaksi->diskon) }}"
                                        min="0" step="0.01">
                                </div>
                                @error('diskon')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="pajak" class="form-label">Pajak</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control @error('pajak') is-invalid @enderror"
                                        id="pajak" name="pajak" value="{{ old('pajak', $transaksi->pajak) }}"
                                        min="0" step="0.01">
                                </div>
                                @error('pajak')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="catatan" class="form-label">Catatan</label>
                            <textarea class="form-control" id="catatan" name="catatan" rows="3">{{ old('catatan', $transaksi->catatan) }}</textarea>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('transaksi.index') }}" class="btn btn-secondary me-md-2">
                                <i class="fas fa-times me-1"></i>
                                Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>
                                Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title mb-0">Detail Item Transaksi</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Barang</th>
                                    <th>Qty</th>
                                    <th>Harga</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($transaksi->details as $detail)
                                    <tr>
                                        <td>{{ $detail->inventaris->nama_barang }}</td>
                                        <td>{{ $detail->jumlah }}</td>
                                        <td>Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                                        <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="table-dark">
                                    <th colspan="3">Total</th>
                                    <th>Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="alert alert-info mt-3">
                        <small>
                            <i class="fas fa-info-circle me-1"></i>
                            Item transaksi tidak dapat diubah. Untuk mengubah item, buat transaksi baru.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
