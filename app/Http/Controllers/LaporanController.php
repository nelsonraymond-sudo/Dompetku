<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi; 

class LaporanController extends Controller
{
    public function index()
    {
        // 1. Hitung Total Pemasukan
        $totalPemasukan = Transaksi::whereHas('kategori', function($q) {
            $q->where('jenis', 'pemasukan');
        })->sum('nominal');

        // 2. Hitung Total Pengeluaran
        $totalPengeluaran = Transaksi::whereHas('kategori', function($q) {
            $q->where('jenis', 'pengeluaran');
        })->sum('nominal');

        // 3. Hitung Saldo 
        $saldo = $totalPemasukan - $totalPengeluaran;

        return view('laporan', compact('totalPemasukan', 'totalPengeluaran', 'saldo'));
    }
}