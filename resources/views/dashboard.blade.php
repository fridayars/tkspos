<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p class="text-lg">Halo, <span class="font-semibold">{{ auth()->user()->name }}</span>.</p>
                    <p class="text-sm text-gray-600">
                        Masuk sebagai <span class="font-medium">{{ auth()->user()->role }}</span>.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-600">Produk aktif</p>
                    <p class="mt-1 text-3xl font-semibold text-gray-900">{{ $productCount }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-600">Produk stok habis</p>
                    <p class="mt-1 text-3xl font-semibold {{ $lowStockCount > 0 ? 'text-red-600' : 'text-gray-900' }}">{{ $lowStockCount }}</p>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p class="text-sm text-gray-600">
                    Modul transaksi kasir dan laporan belum dibuat — berikutnya.
                </p>
            </div>
        </div>
    </div>
</x-app-layout>
