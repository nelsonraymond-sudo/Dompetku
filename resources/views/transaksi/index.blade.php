@extends('layout.master')
@section('title', 'Dashboard')

@section('content')
{{-- DASHBOARD --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total Saldo</h3>
        <p class="mt-2 text-3xl font-bold text-gray-900">Rp {{ number_format($saldo, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <h3 class="text-sm font-medium text-emerald-500 uppercase tracking-wider">Pemasukan</h3>
        <p class="mt-2 text-3xl font-bold text-emerald-600">+ Rp {{ number_format($pemasukan, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <h3 class="text-sm font-medium text-rose-500 uppercase tracking-wider">Pengeluaran</h3>
        <p class="mt-2 text-3xl font-bold text-rose-600">- Rp {{ number_format($pengeluaran, 0, ',', '.') }}</p>
    </div>
</div>

{{-- RIWAYAT TRANSAKSI --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    
    <div class="px-6 py-4 border-b border-gray-100 flex flex-col md:flex-row justify-between items-center gap-4">
        <h2 class="text-lg font-semibold text-gray-800">Riwayat Transaksi Terakhir</h2>
        
        <div class="flex items-center gap-2">
            {{-- Form Pencarian --}}
            <form action="{{ route('transaksi.index') }}" method="GET" class="relative">
                <input type="text" name="search" placeholder="Cari keterangan..." value="{{ request('search') }}"
                       class="pl-3 pr-10 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <button type="submit" class="absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-indigo-600">
                    <i class="fa fa-search"></i>
                </button>
            </form>

            <a href="{{ url('/transaksi/create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-indigo-700 transition">
                + Tambah
            </a>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-600 text-sm">
                    <th class="px-6 py-3 font-medium">No</th>
                    <th class="px-6 py-3 font-medium">Tanggal</th>
                    <th class="px-6 py-3 font-medium">Keterangan</th>
                    <th class="px-6 py-3 font-medium">Jenis</th>
                    <th class="px-6 py-3 font-medium text-right">Nominal</th>
                    <th class="px-6 py-3 font-medium text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm">
                @forelse ($dataTransaksi as $t)
                <tr class="border-b border-gray-100 hover:bg-gray-50">
                    <td class="px-6 py-4">
                        {{ ($dataTransaksi->currentPage() - 1) * $dataTransaksi->perPage() + $loop->iteration }}
                    </td>
                    <td class="px-6 py-4">{{ $t->tanggal }}</td>
                    <td class="px-6 py-4">{{ $t->keterangan }}</td>
                    <td class="px-6 py-4">
    
                    {{ $t->kategori->nama_kategori }} 
                    
                    <span class="text-xs ml-1 px-2 py-0.5 rounded-full {{ $t->kategori->jenis == 'pemasukan' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                        {{ ucfirst($t->kategori->jenis) }}
                    </span>
                </td>
                    <td class="px-6 py-4 text-right">
                        Rp {{ number_format($t->nominal, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        <a href="{{ route('transaksi.edit', $t->id) }}" class="text-yellow-500 hover:text-yellow-700 mx-1">Edit</a>
                        <form action="{{ route('transaksi.destroy', $t->id) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 mx-1" onclick="return confirm('Yakin hapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                        Data tidak ditemukan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="px-6 py-4 border-t border-gray-100">
        {{ $dataTransaksi->links() }}
    </div>

</div>
@endsection