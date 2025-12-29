<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request; 
use App\Models\Kategori;

class TransaksiController extends Controller
{
    // 1. Method INDEX
public function index(Request $request)
{
    $query = Transaksi::with('kategori')->orderBy('tanggal', 'desc');

    if ($request->has('search') && $request->search != '') {
        $query->where('keterangan', 'like', '%' . $request->search . '%');
    }

    $dataTransaksi = $query->paginate(10)->withQueryString();

    $pemasukan = Transaksi::whereHas('kategori', function($q) {
        $q->where('jenis', 'pemasukan');
    })->sum('nominal');

    $pengeluaran = Transaksi::whereHas('kategori', function($q) {
        $q->where('jenis', 'pengeluaran');
    })->sum('nominal');

    $saldo = $pemasukan - $pengeluaran;

    return view('transaksi.index', compact('dataTransaksi', 'pemasukan', 'pengeluaran', 'saldo'));
}

// 2. Method CREATE 
public function create()
{
    $kategoris = Kategori::all(); 
    return view('transaksi.create', compact('kategoris'));
}

// 3. Method STORE 
public function store(Request $request)
{
    $validated = $request->validate([
        'tanggal'     => 'required|date',
        'kategori_id' => 'required|exists:kategoris,id',
        'keterangan'  => 'required|string|max:255',
        'nominal'     => 'required|numeric|min:1000',
    ]);

    Transaksi::create($validated);
    return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil disimpan!');
}

// 4. Method EDIT
public function edit($id)
{
    $transaksi = Transaksi::findOrFail($id);
    $kategoris = Kategori::all();
    return view('transaksi.edit', compact('transaksi', 'kategoris'));
}

// 5. Method UPDATE
public function update(Request $request, $id)
{
    $request->validate([
        'tanggal'     => 'required|date',
        'kategori_id' => 'required|exists:kategoris,id',
        'keterangan'  => 'required|string|max:255',
        'nominal'     => 'required|numeric',
    ]);

    $transaksi = Transaksi::findOrFail($id);
    $transaksi->update($request->all()); 

    return redirect()->route('transaksi.index')->with('success', 'Data berhasil diubah!');
}
public function destroy($id)
{
    $transaksi = Transaksi::findOrFail($id);
    $transaksi->delete();
    return redirect()->route('transaksi.index')->with('success', 'Data berhasil dihapus!');
    }
}