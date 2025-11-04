<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use App\Models\Pelanggan;
use App\Models\Inventaris;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksi = Transaksi::with('pelanggan')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        return view('transaksi.index', compact('transaksi'));
    }

    public function create()
    {
        $pelanggan = Pelanggan::aktif()->orderBy('nama')->get();
        $inventaris = Inventaris::aktif()->stokTersedia()->orderBy('nama_barang')->get();
        
        return view('transaksi.create', compact('pelanggan', 'inventaris'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pelanggan_id' => 'required|exists:pelanggan,id',
            'tanggal_transaksi' => 'required|date',
            'metode_pembayaran' => 'required|in:cash,transfer,kartu_kredit,kartu_debit',
            'diskon' => 'nullable|numeric|min:0',
            'pajak' => 'nullable|numeric|min:0',
            'catatan' => 'nullable',
            'items' => 'required|array|min:1',
            'items.*.inventaris_id' => 'required|exists:inventaris,id',
            'items.*.jumlah' => 'required|integer|min:1',
            'items.*.harga_satuan' => 'required|numeric|min:0'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        
        try {
            // Create transaksi
            $transaksi = Transaksi::create([
                'no_transaksi' => Transaksi::generateNoTransaksi(),
                'pelanggan_id' => $request->pelanggan_id,
                'tanggal_transaksi' => $request->tanggal_transaksi,
                'total_harga' => 0,
                'diskon' => $request->diskon ?? 0,
                'pajak' => $request->pajak ?? 0,
                'total_bayar' => 0,
                'status_pembayaran' => 'pending',
                'metode_pembayaran' => $request->metode_pembayaran,
                'catatan' => $request->catatan
            ]);

            $totalHarga = 0;

            // Create transaksi details
            foreach ($request->items as $item) {
                $inventaris = Inventaris::findOrFail($item['inventaris_id']);
                
                // Cek stok
                if ($inventaris->stok < $item['jumlah']) {
                    throw new \Exception("Stok {$inventaris->nama_barang} tidak mencukupi. Stok tersedia: {$inventaris->stok}");
                }

                $subtotal = $item['jumlah'] * $item['harga_satuan'];
                $totalHarga += $subtotal;

                TransaksiDetail::create([
                    'transaksi_id' => $transaksi->id,
                    'inventaris_id' => $item['inventaris_id'],
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $item['harga_satuan'],
                    'subtotal' => $subtotal
                ]);

                // Kurangi stok
                $inventaris->kurangiStok($item['jumlah']);
            }

            // Update total transaksi
            $totalSetelahDiskon = $totalHarga - $transaksi->diskon;
            $totalBayar = $totalSetelahDiskon + $transaksi->pajak;

            $transaksi->update([
                'total_harga' => $totalHarga,
                'total_bayar' => $totalBayar
            ]);

            DB::commit();

            return redirect()->route('transaksi.index')
                ->with('success', 'Transaksi berhasil dibuat dengan nomor: ' . $transaksi->no_transaksi);

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show($id)
    {
        $transaksi = Transaksi::with(['pelanggan', 'details.inventaris'])->findOrFail($id);
        return view('transaksi.show', compact('transaksi'));
    }

    public function edit($id)
    {
        $transaksi = Transaksi::with('details.inventaris')->findOrFail($id);
        $pelanggan = Pelanggan::aktif()->orderBy('nama')->get();
        $inventaris = Inventaris::aktif()->orderBy('nama_barang')->get();
        
        return view('transaksi.edit', compact('transaksi', 'pelanggan', 'inventaris'));
    }

    public function update(Request $request, $id)
    {
        $transaksi = Transaksi::with('details')->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'pelanggan_id' => 'required|exists:pelanggan,id',
            'tanggal_transaksi' => 'required|date',
            'metode_pembayaran' => 'required|in:cash,transfer,kartu_kredit,kartu_debit',
            'status_pembayaran' => 'required|in:pending,lunas,batal',
            'diskon' => 'nullable|numeric|min:0',
            'pajak' => 'nullable|numeric|min:0',
            'catatan' => 'nullable'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        
        try {
            // Jika status berubah menjadi batal, kembalikan stok
            if ($request->status_pembayaran == 'batal' && $transaksi->status_pembayaran != 'batal') {
                foreach ($transaksi->details as $detail) {
                    $detail->inventaris->tambahStok($detail->jumlah);
                }
            }

            // Update transaksi
            $transaksi->update($request->only([
                'pelanggan_id',
                'tanggal_transaksi',
                'metode_pembayaran',
                'status_pembayaran',
                'diskon',
                'pajak',
                'catatan'
            ]));

            // Recalculate total
            $transaksi->hitungTotal();

            DB::commit();

            return redirect()->route('transaksi.index')
                ->with('success', 'Transaksi berhasil diperbarui.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy($id)
    {
        $transaksi = Transaksi::with('details')->findOrFail($id);

        DB::beginTransaction();
        
        try {
            // Kembalikan stok jika transaksi tidak batal
            if ($transaksi->status_pembayaran != 'batal') {
                foreach ($transaksi->details as $detail) {
                    $detail->inventaris->tambahStok($detail->jumlah);
                }
            }

            $transaksi->delete();

            DB::commit();

            return redirect()->route('transaksi.index')
                ->with('success', 'Transaksi berhasil dihapus.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function print($id)
    {
        $transaksi = Transaksi::with(['pelanggan', 'details.inventaris'])->findOrFail($id);
        return view('transaksi.print', compact('transaksi'));
    }

    public function laporan()
    {
        $today = now();
        $startOfMonth = $today->copy()->startOfMonth();
        $endOfMonth = $today->copy()->endOfMonth();

        $transaksiHarian = Transaksi::whereDate('tanggal_transaksi', $today)
            ->where('status_pembayaran', 'lunas')
            ->get();

        $transaksiBulanan = Transaksi::whereBetween('tanggal_transaksi', [$startOfMonth, $endOfMonth])
            ->where('status_pembayaran', 'lunas')
            ->get();

        $pendapatanHarian = $transaksiHarian->sum('total_bayar');
        $pendapatanBulanan = $transaksiBulanan->sum('total_bayar');

        return view('transaksi.laporan', compact(
            'transaksiHarian',
            'transaksiBulanan', 
            'pendapatanHarian',
            'pendapatanBulanan'
        ));
    }
}