<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Barang;
use App\Models\Peminjam;
use App\Models\Pengembalian;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Check if user is admin
        if ($user->role === 'admin') {
            return $this->adminDashboard();
        } else {
            return $this->customerDashboard();
        }
    }

    private function adminDashboard()
    {
        // Get items with zero stock (barang habis)
        $barangHabis = Barang::where('stok', 0)->get();

        // Get all borrowed items (peminjaman)
        $peminjaman = Peminjam::with('barang')->orderBy('tanggal_pinjam', 'desc')->get();

        // Get items that have been returned
        $pengembalian = Pengembalian::with(['peminjaman.barang'])->orderBy('tanggal_pengembalian', 'desc')->get();

        // Calculate statistics
        $totalBarang = Barang::count();
        $totalStok = Barang::sum('stok');
        $totalPinjamanAktif = Peminjam::count();
        $barangHabisCount = $barangHabis->count();

        return view('dashboard.admin', compact(
            'barangHabis',
            'peminjaman',
            'pengembalian',
            'totalBarang',
            'totalStok',
            'totalPinjamanAktif',
            'barangHabisCount'
        ));
    }

    private function customerDashboard()
    {
        $user = Auth::user();

        // Get customer's borrow history
        $peminjaman = Peminjam::with('barang')
            ->where('nama_peminjam', $user->name)
            ->orderBy('tanggal_pinjam', 'desc')
            ->get();

        // Get customer's return history
        $pengembalian = Pengembalian::with(['peminjaman.barang'])
            ->whereHas('peminjaman', function ($query) use ($user) {
                $query->where('nama_peminjam', $user->name);
            })
            ->orderBy('tanggal_pengembalian', 'desc')
            ->get();

        // Calculate statistics for customer
        $totalPinjaman = $peminjaman->count();
        $pinjamanAktif = $peminjaman->whereNull('tanggal_kembali')->count();
        $sudahDikembalikan = $peminjaman->whereNotNull('tanggal_kembali')->count();

        return view('dashboard.customer', compact(
            'peminjaman',
            'pengembalian',
            'totalPinjaman',
            'pinjamanAktif',
            'sudahDikembalikan'
        ));
    }
}
