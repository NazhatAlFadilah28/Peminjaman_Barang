<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Peminjam;

class PeminjamanController extends Controller
{
    public function index()
    {
        $Peminjaman = Peminjam::all();

        return view('peminjaman.index', compact('Peminjaman'));
    }

    public function create()
    {
        $barang = Barang::all();
        return view('Peminjaman.create', compact('barang'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_peminjam' => 'required|string|max:255',
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'tenggat_waktu' => 'nullable|date',
        ]);

        Peminjam::create($validated);
        return redirect('/dashboard');
    }

    public function edit($id)
    {
        $peminjam = Peminjam::findOrFail($id);
        $barang = Barang::all();
        return view('Peminjaman.edit', compact('peminjam', 'barang'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_peminjam' => 'required|string|max:255',
            'barang_id' => 'required|exists:barangs,id',
            'tanggal_pinjam' => 'required|date',
        ]);

        $peminjam = Peminjam::findOrFail($id);
        $peminjam->update($validated);
        return redirect('/peminjaman');
    }

    public function destroy($id)
    {
        $peminjam = Peminjam::findOrFail($id);
        $peminjam->delete();
        return redirect('/peminjaman');
    }

    public function getDelete($id)
    {
        $peminjam = Peminjam::findOrFail($id);
        $peminjam->delete();
        return redirect('/peminjaman');
    }
}
