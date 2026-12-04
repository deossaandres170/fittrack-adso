<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Rutinas y Seguimiento de Cargas
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    Gestiona tus sesiones, registra series/pesos y revisa tu progreso.
                </p>
            </div>

            <a href="{{ route('routines.create') }}" class="inline-flex items-center justify-center px-4 py-2 bg-slate-900 text-white text-sm font-medium rounded-lg hover:bg-slate-800">
                + Nueva rutina
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('status'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Buscador -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                <form method="GET" action="{{ route('routines.index') }}" class="flex flex-col sm:flex-row gap-3">
                    <input
                        type="text"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Buscar por nombre o enfoque (ej. Torso, Fuerza, Pierna)..."
                        class="flex-1 rounded-lg border-gray-300 shadow-sm focus:border-slate-900 focus:ring-slate-900 sm:text-sm"
                    >
                    <div class="flex gap-2">
                        <button type="submit" class="px-4 py-2 bg-slate-900 text-white text-sm font-medium rounded-lg hover:bg-slate-800">
                            Buscar
                        </button>
                        @if ($search !== '')
                            <a href="{{ route('routines.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200">
                                Limpiar
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Listado de rutinas -->
            @if ($routines->isEmpty())
                <div class="bg-white rounded-xl border border-gray-100 p-10 text-center shadow-sm">
                    <p class="text-gray-600 font-medium">No hay rutinas que coincidan con tu búsqueda.</p>
                    <p class="text-sm text-gray-400 mt-1">Crea una nueva rutina o limpia el filtro actual.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($routines as $routine)
                        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 flex flex-col justify-between hover:border-slate-300 transition">
                            <div>
                                <div class="flex items-start justify-between gap-2">
                                    <span class="inline-block px-2.5 py-0.5 text-xs font-medium rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        {{ $routine->focus }}
                                    </span>
                                    <span class="text-xs font-mono text-gray-500">
                                        {{ $routine->workout_logs_count }} {{ Str::plural('registro', $routine->workout_logs_count) }}
                                    </span>
                                </div>

                                <h3 class="text-lg font-semibold text-gray-900 mt-3">
                                    <a href="{{ route('routines.show', $routine) }}" class="hover:underline">
                                        {{ $routine->name }}
                                    </a>
                                </h3>

                                @if ($routine->notes)
                                    <p class="text-sm text-gray-600 mt-2 line-clamp-2">
                                        {{ $routine->notes }}
                                    </p>
                                @endif

                                @if (Auth::user()->isAdmin())
                                    <p class="text-xs text-gray-400 mt-3 font-mono">
                                        Usuario: {{ $routine->user?->name ?? 'Sin usuario' }}
                                    </p>
                                @endif
                            </div>

                            <div class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-between gap-2">
                                <a href="{{ route('routines.show', $routine) }}" class="text-sm font-medium text-slate-900 hover:text-emerald-700">
                                    Ver progreso & cargas →
                                </a>

                                <div class="flex items-center gap-3">
                                    <a href="{{ route('routines.edit', $routine) }}" class="text-xs font-medium text-gray-600 hover:text-gray-900">
                                        Editar
                                    </a>

                                    <form action="{{ route('routines.destroy', $routine) }}" method="POST" onsubmit="return confirm('¿Eliminar esta rutina y todos sus registros de carga?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-medium text-red-600 hover:text-red-800">
                                            Eliminar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div>
                    {{ $routines->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
