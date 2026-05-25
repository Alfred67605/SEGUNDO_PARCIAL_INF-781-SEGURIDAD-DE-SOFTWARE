<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white leading-tight tracking-wider bg-clip-text text-transparent bg-gradient-to-r from-violet-400 to-indigo-400">
            {{ __('Editar Rol: ') }} <span class="capitalize">{{ $role->name }}</span>
        </h2>
    </x-slot>

    <div class="py-12 bg-[#090b11] min-h-screen text-gray-200">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gradient-to-br from-[#121620] to-[#0f121a] p-8 rounded-3xl border border-gray-800 shadow-2xl space-y-6">

                @if ($errors->any())
                    <div class="p-4 bg-rose-500/10 border border-rose-500/30 rounded-2xl text-rose-400">
                        <ul class="list-disc list-inside space-y-1 text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if($role->name === 'admin')
                    <div class="p-4 bg-amber-500/10 border border-amber-500/30 rounded-2xl flex items-center space-x-3 text-amber-400 text-sm">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <span><strong>Rol crítico:</strong> El nombre <span class="font-mono bg-amber-500/10 px-1 rounded">admin</span> no puede ser cambiado. Solo puedes modificar sus permisos.</span>
                    </div>
                @endif

                <form action="{{ route('roles.update', $role) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Nombre del Rol</label>
                        <input type="text" name="name" id="name"
                               value="{{ old('name', $role->name) }}"
                               {{ $role->name === 'admin' ? 'readonly' : '' }}
                               class="w-full bg-[#090b11] border border-gray-800 rounded-xl px-4 py-3 text-white focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition-colors {{ $role->name === 'admin' ? 'opacity-50 cursor-not-allowed' : '' }}"
                               required>
                        <p class="mt-1.5 text-xs text-gray-500">Guard actual: <span class="font-mono bg-gray-800 px-1.5 py-0.5 rounded text-indigo-400">{{ $role->guard_name }}</span></p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Permisos Asignados (Guard Web)</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-[#090b11] border border-gray-800 rounded-xl p-4">
                            @foreach($permissions as $permission)
                                <label class="flex items-center space-x-3 p-2 rounded-lg hover:bg-gray-800/40 transition-colors cursor-pointer group">
                                    <input type="checkbox"
                                           name="permissions[]"
                                           value="{{ $permission->name }}"
                                           {{ in_array($permission->name, old('permissions', $rolePermissions)) ? 'checked' : '' }}
                                           class="w-4 h-4 rounded border-gray-700 bg-gray-900 text-violet-500 focus:ring-violet-500 focus:ring-offset-gray-900">
                                    <span class="text-sm text-gray-300 group-hover:text-white transition-colors">{{ $permission->name }}</span>
                                </label>
                            @endforeach
                        </div>
                        <p class="mt-2 text-xs text-gray-500">
                            💡 Al guardar, se refresca automáticamente la caché de permisos de Spatie para que los cambios sean efectivos de inmediato.
                        </p>
                    </div>

                    <div class="flex items-center justify-end space-x-4 pt-4 border-t border-gray-800">
                        <a href="{{ route('roles.index') }}"
                           class="px-5 py-3 bg-gray-800 hover:bg-gray-700 text-gray-300 font-bold rounded-xl transition-all duration-200">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="px-6 py-3 bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white font-bold rounded-xl shadow-lg shadow-emerald-500/25 transition-all duration-300 transform hover:-translate-y-0.5">
                            Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
