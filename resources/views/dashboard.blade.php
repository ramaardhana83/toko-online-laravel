<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Mulai Belanja</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-700 rounded font-bold">{{ session('error') }}</div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($products as $product)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-200">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-48 object-cover rounded mb-4 shadow-sm">
                    @else
                        <div class="w-full h-48 bg-gray-100 flex items-center justify-center rounded mb-4 italic text-gray-400">No Image</div>
                    @endif

                    <h3 class="text-lg font-bold">{{ $product->name }}</h3>
                    <p class="text-gray-500 text-sm mb-2">Kategori: {{ $product->category->name }}</p>
                    <p class="text-indigo-600 font-bold text-xl mb-4">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    <p class="text-sm mb-4">Stok Tersedia: <span class="font-bold">{{ $product->stock }}</span></p>

                    <form action="{{ route('checkout') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <div class="flex items-center gap-2">
                            <input type="number" name="amount" value="1" min="1" class="w-20 rounded border-gray-300">
                            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                                Beli
                            </button>
                        </div>
                    </form>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>