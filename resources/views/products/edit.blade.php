<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Produk</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-medium">Nama Produk</label>
                            <input type="text" name="name" value="{{ $product->name }}" class="w-full rounded border-gray-300">
                        </div>
                        <div>
                            <label class="block font-medium">Kategori</label>
                            <select name="category_id" class="w-full rounded border-gray-300">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block font-medium">Harga</label>
                            <input type="number" name="price" value="{{ $product->price }}" class="w-full rounded border-gray-300">
                        </div>
                        <div>
                            <label class="block font-medium">Stok</label>
                            <input type="number" name="stock" value="{{ $product->stock }}" class="w-full rounded border-gray-300">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block font-medium">Ganti Foto (Kosongkan jika tidak ingin ganti)</label>
                            <input type="file" name="image" class="w-full">
                        </div>
                    </div>

                    <div class="mt-6">
                        <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded font-bold">Update Produk</button>
                        <a href="{{ route('products.index') }}" class="ml-4 text-gray-600">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>