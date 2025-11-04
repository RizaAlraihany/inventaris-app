<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\Validator;

class PelangganController extends Controller
{
    public function index()
    {
        $pelanggan = Pelanggan::orderBy('created_at', 'desc')->paginate(10);
        return view('pelanggan.index', compact('pelanggan'));
    }

    public function create()
    {
        return view('pelanggan.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_pelanggan' => 'required|unique:pelanggan,kode_pelanggan|max:50',
            'nama' => 'required|max:255',
            'email' => 'required|email|unique:pelanggan,email|max:255',
            'telepon' => 'nullable|max:20',
            'alamat' => 'nullable',
            'kota' => 'nullable|max:100',
            'kode_pos' => 'nullable|max:10',
            'jenis_kelamin' => 'nullable|in:L,P',
            'tanggal_lahir' => 'nullable|date',
            'status' => 'required|in:aktif,tidak_aktif'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        Pelanggan::create($request->all());

        return redirect()->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    public function show($id)
    {
        $pelanggan = Pelanggan::with(['transaksis' => function ($query) {
            $query->orderBy('created_at', 'desc');
        }])->findOrFail($id);

        return view('pelanggan.show', compact('pelanggan'));
    }

    public function edit($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        return view('pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'kode_pelanggan' => 'required|max:50|unique:pelanggan,kode_pelanggan,' . $id,
            'nama' => 'required|max:255',
            'email' => 'required|email|max:255|unique:pelanggan,email,' . $id,
            'telepon' => 'nullable|max:20',
            'alamat' => 'nullable',
            'kota' => 'nullable|max:100',
            'kode_pos' => 'nullable|max:10',
            'jenis_kelamin' => 'nullable|in:L,P',
            'tanggal_lahir' => 'nullable|date',
            'status' => 'required|in:aktif,tidak_aktif'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $pelanggan->update($request->all());

        return redirect()->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        // Cek apakah pelanggan sudah pernah bertransaksi
        if ($pelanggan->transaksis()->exists()) {
            return redirect()->route('pelanggan.index')
                ->with('error', 'Data tidak dapat dihapus karena sudah ada transaksi.');
        }

        $pelanggan->delete();

        return redirect()->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil dihapus.');
    }

    public function generateKode()
    {
        $lastPelanggan = Pelanggan::orderBy('created_at', 'desc')->first();

        if ($lastPelanggan) {
            $lastNumber = (int) substr($lastPelanggan->kode_pelanggan, 3);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        $kode = 'PLG' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);

        return response()->json(['kode' => $kode]);
    }
}
