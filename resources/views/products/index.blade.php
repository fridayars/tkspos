<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Produk</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">

            @if (session('status'))
                <div class="rounded-md bg-green-50 p-3 text-sm text-green-800">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="rounded-md bg-red-50 p-3 text-sm text-red-800">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <form method="GET" action="{{ route('products.index') }}" class="flex flex-wrap items-end gap-2">
                    <div>
                        <label for="q" class="block text-xs text-gray-600">Cari nama / SKU</label>
                        <input id="q" name="q" value="{{ $term }}" class="mt-1 rounded-md border-gray-300 text-sm" placeholder="mis. beras">
                    </div>
                    <div>
                        <label for="category" class="block text-xs text-gray-600">Kategori</label>
                        <select id="category" name="category" class="mt-1 rounded-md border-gray-300 text-sm">
                            <option value="">Semua</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected($categoryId === $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="rounded-md bg-gray-800 px-3 py-2 text-sm text-white">Filter</button>
                    @if ($term !== '' || $categoryId > 0)
                        <a href="{{ route('products.index') }}" class="text-sm text-gray-600 underline">reset</a>
                    @endif
                </form>

                <a href="{{ route('products.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white">+ Produk</a>
            </div>

            <div class="overflow-x-auto bg-white shadow sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-xs uppercase tracking-wide text-gray-500">
                        <tr>
                            <th class="px-4 py-3">SKU</th>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3 text-right">Harga</th>
                            <th class="px-4 py-3 text-right">Stok</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($products as $product)
                            <tr class="{{ $product->is_active ? '' : 'bg-gray-50 text-gray-400' }}">
                                <td class="px-4 py-3 font-mono text-xs">{{ $product->sku }}</td>
                                <td class="px-4 py-3">{{ $product->name }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $product->category?->name ?? '—' }}</td>
                                <td class="px-4 py-3 text-right">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right">
                                    <span class="{{ $product->stock <= 0 ? 'font-semibold text-red-600' : '' }}">{{ $product->stock }}</span>
                                    <span class="text-xs text-gray-500">{{ $product->unit }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    @if ($product->is_active)
                                        <span class="rounded-full bg-green-100 px-2 py-0.5 text-xs text-green-700">aktif</span>
                                    @else
                                        <span class="rounded-full bg-gray-200 px-2 py-0.5 text-xs text-gray-600">nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <a href="{{ route('products.edit', $product) }}" class="text-indigo-600 hover:underline">ubah</a>
                                    <form method="POST" action="{{ route('products.destroy', $product) }}" class="inline" onsubmit="return confirm('Hapus produk ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="ml-3 text-red-600 hover:underline">hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-gray-500">Belum ada produk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $products->links() }}
        </div>
    </div>
</x-app-layout>
