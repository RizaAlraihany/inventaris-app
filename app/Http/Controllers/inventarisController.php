<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inventaris;
use Illuminate\Support\Facades\Validator;

class InventarisController extends Controller
{
    public function index()
    {
        $inventaris = Inventaris::orderBy('created_at', 'desc')->paginate(10);
        return view('inventaris.index', compact('inventaris'));
    }

    public function create()
    {
        return view('inventaris.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_barang' => 'required|unique:inventaris,kode_barang|max:50',
            'nama_barang' => 'required|max:255',
            'kategori' => 'required|max:100',
            'stok' => 'required|integer|min:0',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'tanggal_masuk' => 'required|date',
            'supplier' => 'nullable|max:255',
            'deskripsi' => 'nullable',
            'status' => 'required|in:aktif,tidak_aktif'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        Inventaris::create($request->all());

        return redirect()->route('inventaris.index')
            ->with('success', 'Data inventaris berhasil ditambahkan.');
    }

    public function show($id)
    {
        $inventaris = Inventaris::with('transaksiDetails.transaksi')->findOrFail($id);
        return view('inventaris.show', compact('inventaris'));
    }

    public function edit($id)
    {
        $inventaris = Inventaris::findOrFail($id);
        return view('inventaris.edit', compact('inventaris'));
    }

    public function update(Request $request, $id)
    {
        $inventaris = Inventaris::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'kode_barang' => 'required|max:50|unique:inventaris,kode_barang,' . $id,
            'nama_barang' => 'required|max:255',
            'kategori' => 'required|max:100',
            'stok' => 'required|integer|min:0',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'tanggal_masuk' => 'required|date',
            'supplier' => 'nullable|max:255',
            'deskripsi' => 'nullable',
            'status' => 'required|in:aktif,tidak_aktif'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $inventaris->update($request->all());

        return redirect()->route('inventaris.index')
            ->with('success', 'Data inventaris berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $inventaris = Inventaris::findOrFail($id);

        // Cek apakah barang sudah pernah ditransaksikan
        if ($inventaris->transaksiDetails()->exists()) {
            return redirect()->route('inventaris.index')
                ->with('error', 'Data tidak dapat dihapus karena sudah ada transaksi.');
        }

        $inventaris->delete();

        return redirect()->route('inventaris.index')
            ->with('success', 'Data inventaris berhasil dihapus.');
    }
    public function stokRendah(Request $request)
    {
        $query = Inventaris::query()
            ->where('stok', '<=', 10)
            ->where('status', 'aktif');

        // Filter by kategori
        $query->when($request->kategori, function ($q) use ($request) {
            $q->where('kategori', $request->kategori);
        });

        // Filter by level
        $query->when($request->level, function ($q) use ($request) {
            if ($request->level === 'kritis') {
                $q->where('stok', '<=', 5);
            } elseif ($request->level === 'rendah') {
                $q->whereBetween('stok', [6, 10]);
            }
        });

        // Filter by supplier
        $query->when($request->supplier, function ($q) use ($request) {
            $q->where('supplier', $request->supplier);
        });

        $inventaris = $query->orderBy('stok', 'asc')->get();

        return view('inventaris.stok-rendah', compact('inventaris'));
    }

    public function tambahStok(Request $request, $id)
    {
        $inventaris = Inventaris::findOrFail($id);

        $validated = $request->validate([
            'jumlah_tambah' => 'required|integer|min:1',
            'catatan'       => 'nullable|string'
        ]);

        // Pastikan method tambahStok ada di Model Inventaris
        $inventaris->tambahStok($validated['jumlah_tambah']);

        return redirect()
            ->route('inventaris.show', $id)
            ->with('success', "Stok berhasil ditambah {$validated['jumlah_tambah']} unit. Stok sekarang: {$inventaris->fresh()->stok} unit");
    }
}
