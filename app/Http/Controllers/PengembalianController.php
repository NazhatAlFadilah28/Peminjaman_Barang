<?php

namespace App\Http\Controllers;

use App\Models\Pengembalian;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class PengembalianController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pengembalians = Pengembalian::with('barang')->latest()->get();
        return view('Pengembalian.index', compact('pengembalians'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $barangs = Barang::all();
        return view('Pengembalian.form', compact('barangs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pengembalian' => 'required|string|max:255',
            'barang_id' => 'required|exists:barangs,id',
            'tanggal_pengembalian' => 'nullable|date',
            'status' => 'required|in:dikembalikan,hilang',
            'keterangan' => 'nullable|string'
        ]);

        Pengembalian::create($validated);

        return Redirect::route('pengembalian.index')
            ->with('success', 'Data pengembalian berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $pengembalian = Pengembalian::findOrFail($id);
        $barangs = Barang::all();
        return view('Pengembalian.form', compact('pengembalian', 'barangs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_pengembalian' => 'required|string|max:255',
            'barang_id' => 'required|exists:barangs,id',
            'tanggal_pengembalian' => 'nullable|date',
            'status' => 'required|in:dikembalikan,hilang',
            'keterangan' => 'nullable|string'
        ]);

        $pengembalian = Pengembalian::findOrFail($id);
        $pengembalian->update($validated);

        return Redirect::route('pengembalian.index')
            ->with('success', 'Data pengembalian berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $pengembalian = Pengembalian::findOrFail($id);
        $pengembalian->delete();

        return Redirect::route('pengembalian.index')
            ->with('success', 'Data pengembalian berhasil dihapus');
    }
}
