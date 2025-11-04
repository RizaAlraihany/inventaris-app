<x-layout>
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Transaksi Baru</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('transaksi.index') }}" class="btn btn-sm btn-secondary">
                <i class="fas fa-arrow-left me-1"></i>
                Kembali
            </a>
        </div>
    </div>

    <form action="{{ route('transaksi.store') }}" method="POST" id="transaksiForm">
        @csrf

        <div class="row">
            <div class="col-md-8">
                <!-- Info Transaksi -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="card-title mb-0">Informasi Transaksi</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="pelanggan_id" class="form-label">Pelanggan <span
                                        class="text-danger">*</span></label>
                                <select class="form-select @error('pelanggan_id') is-invalid @enderror"
                                    id="pelanggan_id" name="pelanggan_id" required>
                                    <option value="">Pilih Pelanggan</option>
                                    @foreach ($pelanggan as $item)
                                        <option value="{{ $item->id }}"
                                            {{ old('pelanggan_id') == $item->id ? 'selected' : '' }}>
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
                                    value="{{ old('tanggal_transaksi', date('Y-m-d')) }}" required>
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
                                    <option value="cash" {{ old('metode_pembayaran') == 'cash' ? 'selected' : '' }}>
                                        Cash</option>
                                    <option value="transfer"
                                        {{ old('metode_pembayaran') == 'transfer' ? 'selected' : '' }}>Transfer
                                    </option>
                                    <option value="kartu_kredit"
                                        {{ old('metode_pembayaran') == 'kartu_kredit' ? 'selected' : '' }}>Kartu Kredit
                                    </option>
                                    <option value="kartu_debit"
                                        {{ old('metode_pembayaran') == 'kartu_debit' ? 'selected' : '' }}>Kartu Debit
                                    </option>
                                </select>
                                @error('metode_pembayaran')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="catatan" class="form-label">Catatan</label>
                            <textarea class="form-control" id="catatan" name="catatan" rows="2">{{ old('catatan') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Item Transaksi -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="card-title mb-0">Item Transaksi</h6>
                        <button type="button" class="btn btn-sm btn-success" id="addItem">
                            <i class="fas fa-plus me-1"></i>
                            Tambah Item
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="itemContainer">
                            <!-- Items akan ditambahkan di sini -->
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <!-- Summary -->
                <div class="card position-sticky" style="top: 20px;">
                    <div class="card-header">
                        <h6 class="card-title mb-0">Ringkasan</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span id="subtotal">Rp 0</span>
                        </div>

                        <div class="mb-3">
                            <label for="diskon" class="form-label">Diskon</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="diskon" name="diskon"
                                    value="{{ old('diskon', 0) }}" min="0" step="0.01">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="pajak" class="form-label">Pajak</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="pajak" name="pajak"
                                    value="{{ old('pajak', 0) }}" min="0" step="0.01">
                            </div>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between mb-3">
                            <strong>Total Bayar:</strong>
                            <strong id="totalBayar">Rp 0</strong>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>
                                Simpan Transaksi
                            </button>
                            <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i>
                                Batal
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    @push('scripts')
        <script>
            let itemCount = 0;
            const inventaris = @json($inventaris);

            document.getElementById('addItem').addEventListener('click', addItem);
            document.getElementById('diskon').addEventListener('input', calculateTotal);
            document.getElementById('pajak').addEventListener('input', calculateTotal);

            function addItem() {
                itemCount++;

                const itemHtml = `
            <div class="border rounded p-3 mb-3 item-row" data-item="${itemCount}">
                <div class="row">
                    <div class="col-md-5 mb-2">
                        <label class="form-label">Barang</label>
                        <select class="form-select barang-select" name="items[${itemCount}][inventaris_id]" required>
                            <option value="">Pilih Barang</option>
                            ${inventaris.map(item => `<option value="${item.id}" data-harga="${item.harga_jual}" data-stok="${item.stok}">${item.nama_barang} (Stok: ${item.stok})</option>`).join('')}
                        </select>
                    </div>
                    <div class="col-md-2 mb-2">
                        <label class="form-label">Jumlah</label>
                        <input type="number" class="form-control jumlah-input" name="items[${itemCount}][jumlah]" min="1" required>
                    </div>
                    <div class="col-md-3 mb-2">
                        <label class="form-label">Harga</label>
                        <input type="number" class="form-control harga-input" name="items[${itemCount}][harga_satuan]" min="0" step="0.01" required>
                    </div>
                    <div class="col-md-2 mb-2">
                        <label class="form-label">Aksi</label>
                        <button type="button" class="btn btn-danger btn-sm w-100" onclick="removeItem(${itemCount})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                <div class="text-end">
                    <small class="text-muted">Subtotal: Rp <span class="item-subtotal">0</span></small>
                </div>
            </div>
        `;

                document.getElementById('itemContainer').insertAdjacentHTML('beforeend', itemHtml);

                // Attach event listeners to new item
                const newRow = document.querySelector(`[data-item="${itemCount}"]`);
                newRow.querySelector('.barang-select').addEventListener('change', updateItemPrice);
                newRow.querySelector('.jumlah-input').addEventListener('input', updateItemSubtotal);
                newRow.querySelector('.harga-input').addEventListener('input', updateItemSubtotal);
            }

            function removeItem(itemId) {
                document.querySelector(`[data-item="${itemId}"]`).remove();
                calculateTotal();
            }

            function updateItemPrice(e) {
                const option = e.target.selectedOptions[0];
                const harga = option.dataset.harga || 0;
                const row = e.target.closest('.item-row');

                row.querySelector('.harga-input').value = harga;
                updateItemSubtotal.call(row.querySelector('.harga-input'));
            }

            function updateItemSubtotal() {
                const row = this.closest('.item-row');
                const jumlah = parseFloat(row.querySelector('.jumlah-input').value) || 0;
                const harga = parseFloat(row.querySelector('.harga-input').value) || 0;
                const subtotal = jumlah * harga;

                row.querySelector('.item-subtotal').textContent = subtotal.toLocaleString('id-ID');
                calculateTotal();
            }

            function calculateTotal() {
                let subtotal = 0;

                document.querySelectorAll('.item-row').forEach(row => {
                    const jumlah = parseFloat(row.querySelector('.jumlah-input').value) || 0;
                    const harga = parseFloat(row.querySelector('.harga-input').value) || 0;
                    subtotal += jumlah * harga;
                });

                const diskon = parseFloat(document.getElementById('diskon').value) || 0;
                const pajak = parseFloat(document.getElementById('pajak').value) || 0;
                const total = subtotal - diskon + pajak;

                document.getElementById('subtotal').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
                document.getElementById('totalBayar').textContent = 'Rp ' + total.toLocaleString('id-ID');
            }

            // Add first item by default
            addItem();
        </script>
    @endpush
</x-layout>
