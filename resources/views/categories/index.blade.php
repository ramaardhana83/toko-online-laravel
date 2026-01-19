<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Master Kategori') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded shadow-sm">
                        {{ session('success') }}
                    </div>
                @endif

                <h3 class="text-lg font-bold mb-4">Tambah Kategori Baru</h3>
                <form action="{{ route('categories.store') }}" method="POST" class="flex gap-4 mb-8">
                    @csrf
                    <div class="flex-1">
                        <input type="text" name="name" placeholder="Masukkan Nama Kategori" 
                               class="w-full rounded border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                               required>
                    </div>
                    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-md font-semibold hover:bg-indigo-700 transition shadow">
                        Simpan
                    </button>
                </form>

                <hr class="mb-8 border-gray-200">

                <h3 class="text-lg font-bold mb-4">Daftar Kategori</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse border border-gray-200">
                        <thead>
                            <tr class="bg-gray-50 text-gray-700 uppercase text-sm">
                                <th class="border p-3 w-16 text-center">No</th>
                                <th class="border p-3">Nama Kategori</th>
                                <th class="border p-3 text-center w-40">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($categories as $key => $cat)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="border p-3 text-center text-gray-600">{{ $key + 1 }}</td>
                                <td class="border p-3 font-medium text-gray-800">{{ $cat->name }}</td>
                                <td class="border p-3 text-center">
                                    <div class="flex justify-center gap-3">
                                        <a href="{{ route('categories.edit', $cat->id) }}" 
                                           class="text-blue-600 hover:text-blue-800 font-bold text-sm">
                                            Edit
                                        </a>
                                        
                                        <span class="text-gray-300">|</span>

                                        <form action="{{ route('categories.destroy', $cat->id) }}" method="POST" 
                                              onsubmit="return confirm('Yakin ingin menghapus kategori ini? Produk yang terkait mungkin akan terpengaruh.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 font-bold text-sm">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="p-4 text-center text-gray-500 italic">Belum ada kategori tersedia.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>