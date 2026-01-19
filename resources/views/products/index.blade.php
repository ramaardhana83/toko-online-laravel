<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Master Produk') }}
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

                <h3 class="text-lg font-bold mb-4">Tambah Produk Baru</h3>
                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                    @csrf
                    <div>
                        <label class="block mb-1 font-medium">Nama Produk</label>
                        <input type="text" name="name" class="w-full rounded border-gray-300 shadow-sm" required>
                    </div>

                    <div>
                        <label class="block mb-1 font-medium">Kategori</label>
                        <select name="category_id" class="w-full rounded border-gray-300 shadow-sm" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block mb-1 font-medium">Harga (Rp)</label>
                        <input type="number" name="price" class="w-full rounded border-gray-300 shadow-sm" required>
                    </div>

                    <div>
                        <label class="block mb-1 font-medium">Stok Awal</label>
                        <input type="number" name="stock" class="w-full rounded border-gray-300 shadow-sm" required>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block mb-1 font-medium text-indigo-600">Foto Produk (JPG/PNG)</label>
                        <input type="file" name="image" class="w-full border border-gray-300 rounded p-1 shadow-sm">
                        <p class="text-xs text-gray-500 mt-1">*Ukuran maksimal 2MB</p>
                    </div>

                    <div class="md:col-span-2 text-right">
                        <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-md font-semibold hover:bg-indigo-700 transition">
                            Simpan Produk
                        </button>
                    </div>
                </form>

                <hr class="mb-8 border-gray-200">

                <h3 class="text-lg font-bold mb-4">Daftar Produk Tersedia</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse border border-gray-200">
                        <thead>
                            <tr class="bg-gray-50 text-gray-700 uppercase text-sm">
                                <th class="border p-3">Gambar</th>
                                <th class="border p-3">Nama Produk</th>
                                <th class="border p-3">Kategori</th>
                                <th class="border p-3 text-right">Harga</th>
                                <th class="border p-3 text-center">Stok</th>
                                <th class="border p-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($products as $product)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="border p-3 text-center">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="img" class="h-12 w-12 object-cover rounded shadow-sm mx-auto">
                                    @else
                                        <span class="text-gray-400 text-xs italic">No Image</span>
                                    @endif
                                </td>
                                <td class="border p-3 font-medium">{{ $product->name }}</td>
                                <td class="border p-3">
                                    <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded text-xs">
                                        {{ $product->category->name }}
                                    </span>
                                </td>
                                <td class="border p-3 text-right font-semibold text-green-600">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td class="border p-3 text-center font-bold {{ $product->stock <= 5 ? 'text-red-500' : 'text-gray-700' }}">
                                    {{ $product->stock }}
                                </td>
                                <td class="border p-3 text-center">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('products.edit', $product) }}" class="text-blue-600 hover:text-blue-800 font-bold text-sm">
                                            Edit
                                        </a>
                                        <span class="text-gray-300">|</span>
                                        <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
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
                                <td colspan="6" class="p-4 text-center text-gray-500 italic">Belum ada produk. Silakan tambah di atas.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>