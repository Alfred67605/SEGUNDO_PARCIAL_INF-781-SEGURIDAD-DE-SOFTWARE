<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white leading-tight tracking-wider bg-clip-text text-transparent bg-gradient-to-r from-violet-400 to-indigo-400">
            {{ __('Crear Nuevo Rol') }}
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

                <form action="{{ route('roles.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div>
                        <label for="name" class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Nombre del Rol</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}"
                               class="w-full bg-[#090b11] border border-gray-800 rounded-xl px-4 py-3 text-white focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition-colors"
                               placeholder="ej: auditor, logística" required>
                        <p class="mt-1.5 text-xs text-gray-500">El rol se creará automáticamente para el <span class="font-mono bg-gray-800 px-1.5 py-0.5 rounded text-indigo-400">guard web</span>.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Permisos a Asignar (Guard Web)</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-[#090b11] border border-gray-800 rounded-xl p-4">
                            @foreach($permissions as $permission)
                                <label class="flex items-center space-x-3 p-2 rounded-lg hover:bg-gray-800/40 transition-colors cursor-pointer group">
                                    <input type="checkbox"
                                           name="permissions[]"
                                           value="{{ $permission->name }}"
                                           {{ in_array($permission->name, old('permissions', [])) ? 'checked' : '' }}
                                           class="w-4 h-4 rounded border-gray-700 bg-gray-900 text-violet-500 focus:ring-violet-500 focus:ring-offset-gray-900">
                                    <span class="text-sm text-gray-300 group-hover:text-white transition-colors">{{ $permission->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex items-center justify-end space-x-4 pt-4 border-t border-gray-800">
                        <a href="{{ route('roles.index') }}"
                           class="px-5 py-3 bg-gray-800 hover:bg-gray-700 text-gray-300 font-bold rounded-xl transition-all duration-200">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="px-6 py-3 bg-gradient-to-r from-violet-500 to-indigo-600 hover:from-violet-600 hover:to-indigo-700 text-white font-bold rounded-xl shadow-lg shadow-violet-500/20 transition-all duration-300 transform hover:-translate-y-0.5">
                            Crear Rol
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
