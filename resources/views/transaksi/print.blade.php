<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $transaksi->no_transaksi }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            body {
                margin: 0;
            }

            .no-print {
                display: none !important;
            }
        }

        .invoice-header {
            border-bottom: 2px solid #333;
            margin-bottom: 30px;
        }

        .invoice-title {
            font-size: 2rem;
            font-weight: bold;
            color: #333;
        }

        .company-info {
            text-align: right;
        }

        .invoice-details {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 30px;
        }

        .table th {
            background-color: #333;
            color: white;
        }

        .total-section {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
        }

        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 0.9rem;
            color: #666;
        }

        .status-badge {
            display: inline-block;
            padding: 0.375rem 0.75rem;
            font-size: 0.875rem;
            font-weight: 500;
            border-radius: 0.375rem;
        }

        .status-lunas {
            background-color: #d1e7dd;
            color: #0f5132;
        }

        .status-pending {
            background-color: #fff3cd;
            color: #664d03;
        }

        .status-batal {
            background-color: #f8d7da;
            color: #721c24;
        }
    </style>
</head>

<body>
    <div class="container mt-4">
        <!-- Print Button -->
        <div class="no-print mb-3">
            <button class="btn btn-primary" onclick="window.print()">
                <i class="fas fa-print me-1"></i> Print Invoice
            </button>
            <button class="btn btn-secondary" onclick="window.close()">
                <i class="fas fa-times me-1"></i> Tutup
            </button>
        </div>

        <!-- Header -->
        <div class="invoice-header pb-3">
            <div class="row">
                <div class="col-md-6">
                    <div class="invoice-title">INVOICE</div>
                    <h4 class="text-primary">Sistem Inventaris</h4>
                    <p class="mb-0">
                        Jl. Contoh No. 123<br>
                        Jakarta 12345<br>
                        Telp: (021) 1234-5678<br>
                        Email: info@inventaris.com
                    </p>
                </div>
                <div class="col-md-6 company-info">
                    <h3 class="text-primary">No: {{ $transaksi->no_transaksi }}</h3>
                    <p class="mb-1"><strong>Tanggal:</strong> {{ $transaksi->tanggal_transaksi->format('d F Y') }}</p>
                    <p class="mb-1"><strong>Status:</strong>
                        <span class="status-badge status-{{ $transaksi->status_pembayaran }}">
                            {{ ucfirst($transaksi->status_pembayaran) }}
                        </span>
                    </p>
                    <p class="mb-0"><strong>Metode:</strong>
                        {{ ucwords(str_replace('_', ' ', $transaksi->metode_pembayaran)) }}</p>
                </div>
            </div>
        </div>

        <!-- Customer Info -->
        <div class="invoice-details">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="mb-3">Kepada:</h5>
                    <p class="mb-1"><strong>{{ $transaksi->pelanggan->nama }}</strong></p>
                    <p class="mb-1">{{ $transaksi->pelanggan->kode_pelanggan }}</p>
                    <p class="mb-1">{{ $transaksi->pelanggan->email }}</p>
                    @if ($transaksi->pelanggan->telepon)
                        <p class="mb-1">{{ $transaksi->pelanggan->telepon }}</p>
                    @endif
                    @if ($transaksi->pelanggan->alamat)
                        <p class="mb-1">{{ $transaksi->pelanggan->alamat }}</p>
                    @endif
                    @if ($transaksi->pelanggan->kota)
                        <p class="mb-0">{{ $transaksi->pelanggan->kota }} {{ $transaksi->pelanggan->kode_pos }}</p>
                    @endif
                </div>
                <div class="col-md-6 text-end">
                    <h5 class="mb-3">Detail Transaksi:</h5>
                    <p class="mb-1"><strong>Dibuat:</strong> {{ $transaksi->created_at->format('d F Y H:i') }}</p>
                    <p class="mb-1"><strong>Total Items:</strong> {{ $transaksi->details->sum('jumlah') }} unit</p>
                    <p class="mb-0"><strong>Jenis Items:</strong> {{ $transaksi->details->count() }} item</p>
                </div>
            </div>
        </div>

        <!-- Items Table -->
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="15%">Kode</th>
                        <th width="35%">Nama Barang</th>
                        <th width="10%">Kategori</th>
                        <th width="10%">Qty</th>
                        <th width="12%">Harga</th>
                        <th width="13%">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transaksi->details as $index => $detail)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $detail->inventaris->kode_barang }}</td>
                            <td>
                                <strong>{{ $detail->inventaris->nama_barang }}</strong>
                                @if ($detail->inventaris->deskripsi)
                                    <br><small
                                        class="text-muted">{{ Str::limit($detail->inventaris->deskripsi, 60) }}</small>
                                @endif
                            </td>
                            <td>{{ $detail->inventaris->kategori }}</td>
                            <td class="text-center">{{ $detail->jumlah }}</td>
                            <td class="text-end">Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                            <td class="text-end"><strong>Rp
                                    {{ number_format($detail->subtotal, 0, ',', '.') }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Total Section -->
        <div class="row">
            <div class="col-md-6">
                @if ($transaksi->catatan)
                    <div class="mb-3">
                        <h6>Catatan:</h6>
                        <p class="text-muted">{{ $transaksi->catatan }}</p>
                    </div>
                @endif
            </div>
            <div class="col-md-6">
                <div class="total-section">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <span><strong>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</strong></span>
                    </div>

                    @if ($transaksi->diskon > 0)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Diskon:</span>
                            <span class="text-danger"><strong>- Rp
                                    {{ number_format($transaksi->diskon, 0, ',', '.') }}</strong></span>
                        </div>
                    @endif

                    @if ($transaksi->pajak > 0)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Pajak:</span>
                            <span class="text-info"><strong>+ Rp
                                    {{ number_format($transaksi->pajak, 0, ',', '.') }}</strong></span>
                        </div>
                    @endif

                    <hr>

                    <div class="d-flex justify-content-between">
                        <span class="h5"><strong>TOTAL BAYAR:</strong></span>
                        <span class="h5 text-primary"><strong>Rp
                                {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</strong></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Info -->
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="border p-3">
                    <h6>Informasi Pembayaran:</h6>
                    <p class="mb-1"><strong>Metode:</strong>
                        {{ ucwords(str_replace('_', ' ', $transaksi->metode_pembayaran)) }}</p>
                    <p class="mb-1"><strong>Status:</strong>
                        <span class="status-badge status-{{ $transaksi->status_pembayaran }}">
                            {{ ucfirst($transaksi->status_pembayaran) }}
                        </span>
                    </p>
                    @if ($transaksi->status_pembayaran == 'lunas')
                        <p class="mb-0 text-success">✓ Pembayaran telah diterima</p>
                    @elseif($transaksi->status_pembayaran == 'pending')
                        <p class="mb-0 text-warning">⏳ Menunggu pembayaran</p>
                    @else
                        <p class="mb-0 text-danger">❌ Transaksi dibatalkan</p>
                    @endif
                </div>
            </div>
            <div class="col-md-6">
                <div class="border p-3">
                    <h6>Terbilang:</h6>
                    <p class="mb-0 fst-italic">
                        {{ ucwords(terbilang($transaksi->total_bayar)) }} Rupiah
                    </p>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <hr>
            <p class="mb-1">Terima kasih atas kepercayaan Anda berbelanja di toko kami!</p>
            <p class="mb-1">Untuk pertanyaan, hubungi: (021) 1234-5678 | email: info@inventaris.com</p>
            <small class="text-muted">
                Invoice ini digenerate secara otomatis pada {{ now()->format('d F Y H:i:s') }}
            </small>
        </div>
    </div>

    <script>
        // Auto print when page loads
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        }
    </script>
</body>

</html>

@php
    function terbilang($angka)
    {
        $angka = abs($angka);
        $baca = [
            '',
            'satu',
            'dua',
            'tiga',
            'empat',
            'lima',
            'enam',
            'tujuh',
            'delapan',
            'sembilan',
            'sepuluh',
            'sebelas',
        ];
        $terbilang = '';

        if ($angka < 12) {
            $terbilang = ' ' . $baca[$angka];
        } elseif ($angka < 20) {
            $terbilang = terbilang($angka - 10) . ' belas';
        } elseif ($angka < 100) {
            $terbilang = terbilang($angka / 10) . ' puluh' . terbilang($angka % 10);
        } elseif ($angka < 200) {
            $terbilang = ' seratus' . terbilang($angka - 100);
        } elseif ($angka < 1000) {
            $terbilang = terbilang($angka / 100) . ' ratus' . terbilang($angka % 100);
        } elseif ($angka < 2000) {
            $terbilang = ' seribu' . terbilang($angka - 1000);
        } elseif ($angka < 1000000) {
            $terbilang = terbilang($angka / 1000) . ' ribu' . terbilang($angka % 1000);
        } elseif ($angka < 1000000000) {
            $terbilang = terbilang($angka / 1000000) . ' juta' . terbilang($angka % 1000000);
        } elseif ($angka < 1000000000000) {
            $terbilang = terbilang($angka / 1000000000) . ' milyar' . terbilang(fmod($angka, 1000000000));
        } elseif ($angka < 1000000000000000) {
            $terbilang = terbilang($angka / 1000000000000) . ' trilyun' . terbilang(fmod($angka, 1000000000000));
        }

        return $terbilang;
    }
@endphp
