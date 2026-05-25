<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2
                class="font-semibold text-2xl text-white leading-tight tracking-wider bg-clip-text text-transparent bg-gradient-to-r from-indigo-400 to-emerald-400">
                {{ __('AlmaTrack S.R.L. - Control de Inventario') }}
            </h2>

            <!-- Botón Crear Producto (Oculto si no tiene permiso 'crear productos') -->
            @can('crear productos')
                <a href="{{ route('products.create') }}"
                    class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white font-bold rounded-xl shadow-lg transition-all duration-300 transform hover:-translate-y-1 hover:shadow-emerald-500/20 active:translate-y-0">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    {{ __('Crear Producto') }}
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12 bg-[#090b11] min-h-screen text-gray-200">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <!-- Alertas Premium -->
            @if (session('success'))
                <div
                    class="p-4 bg-emerald-500/10 border border-emerald-500/30 rounded-2xl flex items-center space-x-3 text-emerald-400 shadow-xl shadow-emerald-950/20 animate-fade-in">
                    <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            @endif

            <!-- Dashboard Info -->
            <div
                class="bg-gradient-to-br from-[#121620] to-[#0f121a] p-6 rounded-3xl border border-gray-800 shadow-2xl flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h3 class="text-lg font-semibold text-gray-400">Usuario Activo</h3>
                    <p class="text-xl font-bold text-white mt-1">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-400 mt-1">
                        Roles asignados:
                        <span
                            class="px-2 py-0.5 bg-indigo-500/10 text-indigo-400 rounded-full border border-indigo-500/20 font-mono text-[10px]">
                            {{ auth()->user()->getRoleNames()->implode(', ') }}
                        </span>
                    </p>
                </div>
                <div class="bg-gray-800/30 px-6 py-4 rounded-2xl border border-gray-700/50">
                    <p class="text-sm text-gray-400 font-semibold uppercase tracking-wider">Tu Almacén Asignado</p>
                    <p class="text-3xl font-black text-emerald-400 mt-1">
                        {{ auth()->user()->warehouse_id ? 'Almacén #' . auth()->user()->warehouse_id : 'Todos los Almacenes (Admin/Sup)' }}
                    </p>
                </div>
            </div>

            <!-- Grilla de Productos -->
            <div
                class="bg-gradient-to-br from-[#121620] to-[#0f121a] rounded-3xl border border-gray-800 shadow-2xl overflow-hidden">
                <div class="p-6 border-b border-gray-800/80 bg-gray-900/30 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-white flex items-center">
                        <svg class="w-5 h-5 mr-2 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                        Catálogo de Productos
                    </h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-950/40 text-gray-400 text-xs font-semibold uppercase tracking-wider">
                                <th class="p-5">ID</th>
                                <th class="p-5">Nombre</th>
                                <th class="p-5">Descripción</th>
                                <th class="p-5 text-right">Precio</th>
                                <th class="p-5 text-center">Stock</th>
                                <th class="p-5 text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800/50">
                            @forelse($products as $product)
                                <tr class="hover:bg-gray-800/20 transition-colors duration-150">
                                    <td class="p-5 font-mono text-sm text-indigo-400">#{{ $product->id }}</td>
                                    <td class="p-5 font-bold text-white">{{ $product->name }}</td>
                                    <td class="p-5 text-gray-400 text-sm max-w-xs truncate">
                                        {{ $product->description ?? 'Sin descripción' }}</td>
                                    <td class="p-5 text-right font-mono text-white">${{ number_format($product->price, 2) }}
                                    </td>
                                    <td class="p-5 text-center">
                                        <span
                                            class="inline-flex px-3 py-1 rounded-full text-sm font-semibold @if($product->stock > 10) bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 @elseif($product->stock > 0) bg-amber-500/10 text-amber-400 border border-amber-500/20 @else bg-rose-500/10 text-rose-400 border border-rose-500/20 @endif">
                                            {{ $product->stock }} u.
                                        </span>
                                    </td>
                                    <td class="p-5 text-center">
                                        <div class="flex justify-center items-center space-x-2">
                                            <!-- Editar Producto (Oculto si no tiene permiso 'editar productos') -->
                                            @can('editar productos')
                                                <a href="{{ route('products.edit', $product) }}"
                                                    class="p-2 text-indigo-400 hover:text-indigo-300 hover:bg-indigo-500/10 rounded-xl transition-all duration-200"
                                                    title="Editar">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                        </path>
                                                    </svg>
                                                </a>
                                            @endcan

                                            <!-- Eliminar Producto (Oculto si no tiene permiso 'eliminar productos') -->
                                            @can('eliminar productos')
                                                <form action="{{ route('products.destroy', $product) }}" method="POST"
                                                    class="inline"
                                                    onsubmit="return confirm('¿Está seguro de eliminar este producto?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="p-2 text-rose-400 hover:text-rose-300 hover:bg-rose-500/10 rounded-xl transition-all duration-200"
                                                        title="Eliminar">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                            </path>
                                                        </svg>
                                                    </button>
                                                </form>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-10 text-center text-gray-500">
                                        No hay productos registrados en el inventario.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Movimientos e Inventario -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <!-- Registrar Movimiento (Izquierda, Oculto si no tiene permiso 'registrar movimiento') -->
                @can('registrar movimiento')
                    <div
                        class="bg-gradient-to-br from-[#121620] to-[#0f121a] p-6 rounded-3xl border border-gray-800 shadow-2xl h-fit">
                        <h3 class="text-lg font-bold text-white mb-5 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-emerald-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                            </svg>
                            Registrar Movimiento
                        </h3>

                        <form action="{{ route('movements.store') }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label for="product_id"
                                    class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Producto</label>
                                <select name="product_id" id="product_id"
                                    class="w-full bg-[#090b11] border border-gray-800 rounded-xl px-4 py-3 text-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors"
                                    required>
                                    <option value="">Selecciona un producto...</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}">{{ $product->name }} (Stock: {{ $product->stock }}
                                            u.)</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="warehouse_id"
                                        class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Almacén
                                        ID</label>
                                    <input type="number" name="warehouse_id" id="warehouse_id"
                                        value="{{ auth()->user()->warehouse_id }}"
                                        class="w-full bg-[#090b11] border border-gray-800 rounded-xl px-4 py-3 text-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors"
                                        required>
                                </div>
                                <div>
                                    <label for="type"
                                        class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Tipo</label>
                                    <select name="type" id="type"
                                        class="w-full bg-[#090b11] border border-gray-800 rounded-xl px-4 py-3 text-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors"
                                        required>
                                        <option value="entry">Entrada</option>
                                        <option value="exit">Salida</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label for="quantity"
                                    class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Cantidad</label>
                                <input type="number" name="quantity" id="quantity" min="1"
                                    class="w-full bg-[#090b11] border border-gray-800 rounded-xl px-4 py-3 text-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors"
                                    placeholder="Cantidad a mover" required>
                            </div>

                            <button type="submit"
                                class="w-full py-3.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl transition-all duration-300 shadow-lg hover:shadow-indigo-500/25 active:translate-y-0.5">
                                Registrar Movimiento
                            </button>
                        </form>
                    </div>
                @else
                    <div
                        class="bg-gradient-to-br from-[#121620] to-[#0f121a] p-6 rounded-3xl border border-gray-800 shadow-2xl flex flex-col justify-center items-center text-center text-gray-500 min-h-[300px]">
                        <svg class="w-16 h-16 text-gray-700 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                            </path>
                        </svg>
                        <p class="font-bold text-gray-400">Sin permiso para registrar</p>
                        <p class="text-xs mt-1">Solo Almacenistas, Supervisores y Admins con permiso pueden registrar
                            movimientos.</p>
                    </div>
                @endcan

                <!-- Listado de Movimientos Recientes (Derecha, 2 columnas de ancho) -->
                <div
                    class="lg:col-span-2 bg-gradient-to-br from-[#121620] to-[#0f121a] p-6 rounded-3xl border border-gray-800 shadow-2xl overflow-hidden">
                    <h3 class="text-lg font-bold text-white mb-5 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                            </path>
                        </svg>
                        Historial de Movimientos Recientes
                    </h3>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-gray-300">
                            <thead>
                                <tr
                                    class="border-b border-gray-800 text-gray-400 text-xs font-semibold uppercase tracking-wider pb-2">
                                    <th class="py-2">Producto</th>
                                    <th class="py-2">Almacén</th>
                                    <th class="py-2">Tipo</th>
                                    <th class="py-2 text-center">Cant.</th>
                                    <th class="py-2">Estado</th>
                                    <th class="py-2 text-center">Aprobación</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-800/30">
                                @php
                                    $movements = App\Models\Movement::with(['product', 'user'])->orderBy('created_at', 'desc')->get();
                                @endphp
                                @forelse($movements as $movement)
                                    <tr class="hover:bg-gray-800/10 transition-colors">
                                        <td class="py-3.5">
                                            <p class="font-bold text-white">{{ $movement->product->name }}</p>
                                            <p class="text-[10px] text-gray-500 font-mono">Registrado por:
                                                {{ $movement->user->name }}</p>
                                        </td>
                                        <td class="py-3.5 font-semibold text-indigo-400">Almacén
                                            #{{ $movement->warehouse_id }}</td>
                                        <td class="py-3.5">
                                            <span
                                                class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium @if($movement->type === 'entry') bg-emerald-500/10 text-emerald-400 border border-emerald-500/10 @else bg-amber-500/10 text-amber-400 border border-amber-500/10 @endif">
                                                {{ $movement->type === 'entry' ? 'Entrada' : 'Salida' }}
                                            </span>
                                        </td>
                                        <td class="py-3.5 text-center font-mono font-bold">{{ $movement->quantity }} u.</td>
                                        <td class="py-3.5">
                                            <span
                                                class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-bold @if($movement->status === 'approved') bg-emerald-500/20 text-emerald-400 @else bg-gray-500/20 text-gray-400 @endif">
                                                {{ $movement->status === 'approved' ? 'Aprobado' : 'Pendiente' }}
                                            </span>
                                        </td>
                                        <td class="py-3.5 text-center">
                                            {{-- Botón Aprobar (Oculto dinámicamente mediante la MovementPolicy usando @can) --}}
                                            @can('approve', $movement)
                                                @if($movement->status === 'pending')
                                                    <form action="{{ route('movements.approve', $movement) }}" method="POST"
                                                        class="inline">
                                                        @csrf
                                                        <button type="submit"
                                                            class="px-3 py-1 bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white font-bold text-xs rounded-lg shadow transition-all duration-200 transform hover:scale-105 active:scale-95">
                                                            Aprobar
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="text-xs text-gray-500 font-medium">Completado</span>
                                                @endif
                                            @else
                                                <span class="text-xs text-gray-600 italic">No autorizado</span>
                                            @endcan
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-6 text-center text-gray-600">
                                            No hay movimientos registrados.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>