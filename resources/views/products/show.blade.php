<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white leading-tight tracking-wider bg-clip-text text-transparent bg-gradient-to-r from-indigo-400 to-emerald-400">
            {{ __('Detalles del Producto') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-[#090b11] min-h-screen text-gray-200">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gradient-to-br from-[#121620] to-[#0f121a] p-8 rounded-3xl border border-gray-800 shadow-2xl space-y-6">
                <div>
                    <h3 class="text-xl font-bold text-white mb-2">{{ $product->name }}</h3>
                    <p class="text-gray-400">{{ $product->description ?? 'Sin descripción' }}</p>
                </div>

                <div class="grid grid-cols-2 gap-4 border-t border-b border-gray-800 py-4">
                    <div>
                        <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider">Precio</span>
                        <span class="text-2xl font-bold text-indigo-400">${{ number_format($product->price, 2) }}</span>
                    </div>
                    <div>
                        <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider">Stock Disponible</span>
                        <span class="text-2xl font-bold text-emerald-400">{{ $product->stock }} u.</span>
                    </div>
                </div>

                <div class="flex justify-end space-x-4 pt-4">
                    <a href="{{ route('products.index') }}" class="px-5 py-3 bg-gray-800 hover:bg-gray-700 text-gray-300 font-bold rounded-xl transition-all duration-200">
                        Volver al Catálogo
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
