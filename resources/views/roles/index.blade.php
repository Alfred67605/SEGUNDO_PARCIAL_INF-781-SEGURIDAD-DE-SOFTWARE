<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-white leading-tight tracking-wider bg-clip-text text-transparent bg-gradient-to-r from-violet-400 to-indigo-400">
                {{ __('Gestión Dinámica de Roles') }}
            </h2>
            <a href="{{ route('roles.create') }}"
               class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-violet-500 to-indigo-600 hover:from-violet-600 hover:to-indigo-700 text-white font-bold rounded-xl shadow-lg shadow-violet-500/20 transition-all duration-300 transform hover:-translate-y-1 active:translate-y-0">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                {{ __('Nuevo Rol') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-[#090b11] min-h-screen text-gray-200">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Alertas --}}
            @if (session('success'))
                <div class="p-4 bg-emerald-500/10 border border-emerald-500/30 rounded-2xl flex items-center space-x-3 text-emerald-400 shadow-xl">
                    <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            @endif
            @if (session('error'))
                <div class="p-4 bg-rose-500/10 border border-rose-500/30 rounded-2xl flex items-center space-x-3 text-rose-400 shadow-xl">
                    <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856C18.448 19 19 18.105 19 17V7c0-1.105-.552-2-1.082-2H6.082C5.552 5 5 5.895 5 7v10c0 1.105.552 2 1.082 2z"/>
                    </svg>
                    <span class="font-medium">{{ session('error') }}</span>
                </div>
            @endif

            {{-- Info Guard --}}
            <div class="bg-indigo-500/5 border border-indigo-500/20 rounded-2xl p-4 text-sm text-indigo-300 flex items-start space-x-3">
                <svg class="w-5 h-5 flex-shrink-0 mt-0.5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p>Solo se muestran y gestionan roles del <strong class="font-mono bg-indigo-500/10 px-1.5 py-0.5 rounded">guard web</strong>. Los roles del <strong class="font-mono bg-indigo-500/10 px-1.5 py-0.5 rounded">guard api</strong> son independientes y se gestionan por separado.</p>
            </div>

            {{-- Tabla de Roles --}}
            <div class="bg-gradient-to-br from-[#121620] to-[#0f121a] rounded-3xl border border-gray-800 shadow-2xl overflow-hidden">
                <div class="p-6 border-b border-gray-800/80 bg-gray-900/30">
                    <h3 class="text-lg font-bold text-white flex items-center">
                        <svg class="w-5 h-5 mr-2 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        Roles del Guard Web
                    </h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-950/40 text-gray-400 text-xs font-semibold uppercase tracking-wider">
                                <th class="p-5">Rol</th>
                                <th class="p-5">Guard</th>
                                <th class="p-5">Permisos Asignados</th>
                                <th class="p-5 text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800/50">
                            @forelse($roles as $role)
                                <tr class="hover:bg-gray-800/20 transition-colors duration-150">
                                    <td class="p-5">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-8 h-8 rounded-lg bg-violet-500/10 border border-violet-500/20 flex items-center justify-center">
                                                <span class="text-violet-400 font-black text-sm uppercase">{{ substr($role->name, 0, 1) }}</span>
                                            </div>
                                            <span class="font-bold text-white capitalize">{{ $role->name }}</span>
                                            @if($role->name === 'admin')
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-500/10 text-rose-400 border border-rose-500/20">
                                                    🔒 PROTEGIDO
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="p-5">
                                        <span class="font-mono text-xs px-2 py-1 bg-indigo-500/10 text-indigo-400 rounded-lg border border-indigo-500/20">{{ $role->guard_name }}</span>
                                    </td>
                                    <td class="p-5">
                                        <div class="flex flex-wrap gap-1.5">
                                            @forelse($role->permissions as $permission)
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-emerald-500/10 text-emerald-400 border border-emerald-500/15">
                                                    {{ $permission->name }}
                                                </span>
                                            @empty
                                                <span class="text-gray-600 text-sm italic">Sin permisos asignados</span>
                                            @endforelse
                                        </div>
                                    </td>
                                    <td class="p-5 text-center">
                                        <div class="flex justify-center items-center space-x-2">
                                            <a href="{{ route('roles.edit', $role) }}"
                                               class="p-2 text-indigo-400 hover:text-indigo-300 hover:bg-indigo-500/10 rounded-xl transition-all duration-200"
                                               title="Editar Rol">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                            </a>
                                            @if($role->name !== 'admin')
                                                <form action="{{ route('roles.destroy', $role) }}" method="POST" class="inline"
                                                      onsubmit="return confirm('¿Eliminar el rol «{{ $role->name }}»? Esta acción no se puede deshacer.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="p-2 text-rose-400 hover:text-rose-300 hover:bg-rose-500/10 rounded-xl transition-all duration-200"
                                                            title="Eliminar Rol">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                            @else
                                                <button class="p-2 text-gray-600 cursor-not-allowed rounded-xl" title="Rol protegido: No se puede eliminar" disabled>
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                                    </svg>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="p-10 text-center text-gray-500">No hay roles creados todavía.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
