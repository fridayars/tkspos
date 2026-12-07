<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $product->exists ? 'Ubah Produk' : 'Produk Baru' }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <form method="POST"
                  action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}"
                  class="bg-white shadow sm:rounded-lg p-6 space-y-4">
                @csrf
                @if ($product->exists)
                    @method('PUT')
                @endif

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="sku" class="block text-sm font-medium text-gray-700">SKU</label>
                        <input id="sku" name="sku" value="{{ old('sku', $product->sku) }}"
                               class="mt-1 w-full rounded-md border-gray-300 text-sm" required>
                        @error('sku') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Nama produk</label>
                        <input id="name" name="name" value="{{ old('name', $product->name) }}"
                               class="mt-1 w-full rounded-md border-gray-300 text-sm" required>
                        @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="category_id" class="block text-sm font-medium text-gray-700">Kategori</label>
                        <select id="category_id" name="category_id" class="mt-1 w-full rounded-md border-gray-300 text-sm">
                            <option value="">— tanpa kategori —</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((int) old('category_id', $product->category_id) === $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="unit" class="block text-sm font-medium text-gray-700">Satuan</label>
                        <input id="unit" name="unit" value="{{ old('unit', $product->unit) }}"
                               class="mt-1 w-full rounded-md border-gray-300 text-sm" required>
                        @error('unit') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="price" class="block text-sm font-medium text-gray-700">Harga jual (Rp)</label>
                        <input id="price" name="price" type="number" min="0" step="1"
                               value="{{ old('price', $product->price) }}"
                               class="mt-1 w-full rounded-md border-gray-300 text-sm" required>
                        @error('price') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="stock" class="block text-sm font-medium text-gray-700">Stok</label>
                        <input id="stock" name="stock" type="number" step="1"
                               value="{{ old('stock', $product->stock) }}"
                               class="mt-1 w-full rounded-md border-gray-300 text-sm" required>
                        @error('stock') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <label class="flex items-center gap-2 text-sm text-gray-700">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active))
                           class="rounded border-gray-300">
                    Aktif (bisa dijual di kasir)
                </label>

                <div class="flex items-center gap-3 pt-2">
                    <button class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white">Simpan</button>
                    <a href="{{ route('products.index') }}" class="text-sm text-gray-600 underline">batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
