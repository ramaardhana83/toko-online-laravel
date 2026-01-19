<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Laporan Penjualan Kustom
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white p-6 rounded-lg shadow mb-6">
                <form action="{{ route('laporan') }}" method="GET" class="flex flex-wrap items-end gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Dari Tanggal</label>
                        <input type="date" name="start_date" value="{{ $start_date }}" class="mt-1 rounded border-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Sampai Tanggal</label>
                        <input type="date" name="end_date" value="{{ $end_date }}" class="mt-1 rounded border-gray-300">
                    </div>
                    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700 font-bold shadow">
                        Filter Laporan
                    </button>
                    <a href="{{ route('laporan') }}" class="text-sm text-gray-500 underline mb-2">Reset</a>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white p-6 rounded-lg shadow border-t-4 border-green-500">
                    <h3 class="text-gray-500 text-xs font-bold uppercase tracking-wider">Omset Periode Ini</h3>
                    <p class="text-2xl font-black text-gray-800">Rp {{ number_format($omset, 0, ',', '.') }}</p>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow border-t-4 border-yellow-500">
                    <h3 class="text-gray-500 text-xs font-bold uppercase tracking-wider">Estimasi Keuntungan</h3>
                    <p class="text-2xl font-black text-gray-800">Rp {{ number_format($keuntungan, 0, ',', '.') }}</p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow border-t-4 border-blue-500">
                    <h3 class="text-gray-500 text-xs font-bold uppercase tracking-wider">Produk Terjual</h3>
                    <p class="text-2xl font-black text-gray-800">{{ $paling_laku->sum('total') }} Unit</p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-4 text-gray-700">Peringkat Produk Terlaris</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-gray-50 text-gray-600 uppercase text-xs font-bold">
                                <th class="p-4 border-b">Nama Produk</th>
                                <th class="p-4 border-b text-center">Total Unit Terjual</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($paling_laku as $item)
                            <tr class="hover:bg-gray-50">
                                <td class="p-4 border-b font-medium text-gray-800">{{ $item->product->name }}</td>
                                <td class="p-4 border-b text-center font-bold text-indigo-600 italic">{{ $item->total }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="p-8 text-center text-gray-400">Tidak ada data transaksi pada rentang tanggal ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>