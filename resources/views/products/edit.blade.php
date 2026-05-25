<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white leading-tight tracking-wider bg-clip-text text-transparent bg-gradient-to-r from-indigo-400 to-emerald-400">
            {{ __('Editar Producto') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-[#090b11] min-h-screen text-gray-200">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gradient-to-br from-[#121620] to-[#0f121a] p-8 rounded-3xl border border-gray-800 shadow-2xl">
                
                <form action="{{ route('products.update', $product) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Nombre del Producto</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" class="w-full bg-[#090b11] border border-gray-800 rounded-xl px-4 py-3 text-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors" required>
                    </div>

                    <div>
                        <label for="description" class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Descripción</label>
                        <textarea name="description" id="description" rows="4" class="w-full bg-[#090b11] border border-gray-800 rounded-xl px-4 py-3 text-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors">{{ old('description', $product->description) }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="price" class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Precio ($)</label>
                            <input type="number" name="price" id="price" step="0.01" min="0" value="{{ old('price', $product->price) }}" class="w-full bg-[#090b11] border border-gray-800 rounded-xl px-4 py-3 text-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors" required>
                        </div>
                        <div>
                            <label for="stock" class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Stock</label>
                            <input type="number" name="stock" id="stock" min="0" value="{{ old('stock', $product->stock) }}" class="w-full bg-[#090b11] border border-gray-800 rounded-xl px-4 py-3 text-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors" required>
                        </div>
                    </div>

                    <div class="flex items-center justify-end space-x-4 pt-4 border-t border-gray-800">
                        <a href="{{ route('products.index') }}" class="px-5 py-3 bg-gray-800 hover:bg-gray-700 text-gray-300 font-bold rounded-xl transition-all duration-200">
                            Cancelar
                        </a>
                        <button type="submit" class="px-6 py-3 bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white font-bold rounded-xl shadow-lg shadow-emerald-500/25 transition-all duration-300 transform hover:-translate-y-0.5">
                            Actualizar Producto
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
