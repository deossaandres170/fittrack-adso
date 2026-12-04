<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-3">
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        {{ $routine->name }}
                    </h2>
                    <span class="px-2.5 py-0.5 text-xs font-medium rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                        {{ $routine->focus }}
                    </span>
                </div>
                @if ($routine->notes)
                    <p class="text-sm text-gray-500 mt-1">{{ $routine->notes }}</p>
                @endif
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('routines.edit', $routine) }}" class="px-3 py-1.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                    Editar rutina
                </a>
                <a href="{{ route('routines.index') }}" class="text-sm text-gray-600 hover:text-gray-900">
                    ← Rutinas
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            @if (session('status'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Progreso por ejercicio -->
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
                <h3 class="text-base font-semibold text-gray-900 mb-4">Resumen de Progreso por Ejercicio</h3>

                @if ($progressByExercise->isEmpty())
                    <p class="text-sm text-gray-500">Aún no hay cargas registradas en esta rutina.</p>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach ($progressByExercise as $item)
                            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                                <div class="flex items-center justify-between">
                                    <h4 class="font-semibold text-gray-900">{{ $item['exercise_name'] }}</h4>
                                    <span class="text-xs font-mono text-gray-500">{{ $item['sessions'] }} {{ Str::plural('registro', $item['sessions']) }}</span>
                                </div>

                                <div class="mt-3 flex items-baseline justify-between">
                                    <div>
                                        <span class="text-xs text-gray-500 block">Última carga</span>
                                        <span class="text-lg font-bold font-mono text-slate-900">{{ number_format($item['latest_weight'], 2) }} kg</span>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-xs text-gray-500 block">Mejor marca (PR)</span>
                                        <span class="text-sm font-semibold font-mono text-emerald-700">{{ number_format($item['best_weight'], 2) }} kg</span>
                                    </div>
                                </div>

                                @if (!is_null($item['diff']))
                                    <div class="mt-2 pt-2 border-t border-slate-200 text-xs font-mono">
                                        @if ($item['diff'] > 0)
                                            <span class="text-emerald-700">+{{ number_format($item['diff'], 2) }} kg vs registro anterior</span>
                                        @elseif ($item['diff'] < 0)
                                            <span class="text-amber-700">{{ number_format($item['diff'], 2) }} kg vs registro anterior</span>
                                        @else
                                            <span class="text-gray-600">0.00 kg (misma carga anterior)</span>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Formulario registrar nueva serie / carga -->
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 h-fit">
                    <h3 class="text-base font-semibold text-gray-900 mb-4">Registrar serie / carga</h3>

                    <form action="{{ route('routines.logs.store', $routine) }}" method="POST" class="space-y-4">
                        @csrf

                        <div>
                            <label for="exercise_name" class="block text-sm font-medium text-gray-700">Ejercicio <span class="text-red-500">*</span></label>
                            <input
                                type="text"
                                id="exercise_name"
                                name="exercise_name"
                                value="{{ old('exercise_name') }}"
                                placeholder="Ej. Press Banca"
                                required
                                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-slate-900 focus:ring-slate-900 sm:text-sm"
                            >
                            @error('exercise_name')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-3 gap-3">
                            <div>
                                <label for="sets" class="block text-sm font-medium text-gray-700">Series <span class="text-red-500">*</span></label>
                                <input
                                    type="number"
                                    id="sets"
                                    name="sets"
                                    min="1"
                                    max="30"
                                    value="{{ old('sets', 3) }}"
                                    required
                                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-slate-900 focus:ring-slate-900 sm:text-sm"
                                >
                                @error('sets')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="reps" class="block text-sm font-medium text-gray-700">Reps <span class="text-red-500">*</span></label>
                                <input
                                    type="number"
                                    id="reps"
                                    name="reps"
                                    min="1"
                                    max="200"
                                    value="{{ old('reps', 8) }}"
                                    required
                                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-slate-900 focus:ring-slate-900 sm:text-sm"
                                >
                                @error('reps')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="weight_kg" class="block text-sm font-medium text-gray-700">Kg <span class="text-red-500">*</span></label>
                                <input
                                    type="number"
                                    step="0.5"
                                    min="0"
                                    max="999.99"
                                    id="weight_kg"
                                    name="weight_kg"
                                    value="{{ old('weight_kg', 20) }}"
                                    required
                                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-slate-900 focus:ring-slate-900 sm:text-sm"
                                >
                                @error('weight_kg')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="performed_at" class="block text-sm font-medium text-gray-700">Fecha <span class="text-red-500">*</span></label>
                            <input
                                type="date"
                                id="performed_at"
                                name="performed_at"
                                value="{{ old('performed_at', now()->toDateString()) }}"
                                required
                                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-slate-900 focus:ring-slate-900 sm:text-sm"
                            >
                            @error('performed_at')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="notes" class="block text-sm font-medium text-gray-700">Notas</label>
                            <input
                                type="text"
                                id="notes"
                                name="notes"
                                value="{{ old('notes') }}"
                                placeholder="Opcional..."
                                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-slate-900 focus:ring-slate-900 sm:text-sm"
                            >
                            @error('notes')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="w-full py-2 px-4 bg-slate-900 text-white text-sm font-medium rounded-lg hover:bg-slate-800">
                            Guardar registro
                        </button>
                    </form>
                </div>

                <!-- Historial de registros -->
                <div class="lg:col-span-2 bg-white rounded-xl border border-gray-100 shadow-sm p-6">
                    <h3 class="text-base font-semibold text-gray-900 mb-4">Historial de Cargas Registradas</h3>

                    @if ($logs->isEmpty())
                        <p class="text-sm text-gray-500">Todavía no has registrado series en esta rutina.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 text-sm">
                                <thead>
                                    <tr class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <th class="py-2 pr-3">Fecha</th>
                                        <th class="py-2 px-3">Ejercicio</th>
                                        <th class="py-2 px-3">Series x Reps</th>
                                        <th class="py-2 px-3">Carga</th>
                                        <th class="py-2 px-3">Volumen</th>
                                        <th class="py-2 pl-3 text-right">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach ($logs as $log)
                                        <tr>
                                            <td class="py-3 pr-3 font-mono text-xs text-gray-600 whitespace-nowrap">
                                                {{ $log->performed_at->format('Y-m-d') }}
                                            </td>
                                            <td class="py-3 px-3 font-medium text-gray-900">
                                                {{ $log->exercise_name }}
                                                @if ($log->notes)
                                                    <span class="block text-xs font-normal text-gray-400">{{ $log->notes }}</span>
                                                @endif
                                            </td>
                                            <td class="py-3 px-3 font-mono text-gray-700 whitespace-nowrap">
                                                {{ $log->sets }} × {{ $log->reps }}
                                            </td>
                                            <td class="py-3 px-3 font-mono font-semibold text-slate-900 whitespace-nowrap">
                                                {{ number_format($log->weight_kg, 2) }} kg
                                            </td>
                                            <td class="py-3 px-3 font-mono text-emerald-700 whitespace-nowrap">
                                                {{ number_format($log->volume, 1) }} kg
                                            </td>
                                            <td class="py-3 pl-3 text-right whitespace-nowrap">
                                                <div class="inline-flex items-center gap-3">
                                                    <a href="{{ route('logs.edit', $log) }}" class="text-xs font-medium text-gray-600 hover:text-gray-900">
                                                        Editar
                                                    </a>
                                                    <form action="{{ route('logs.destroy', $log) }}" method="POST" onsubmit="return confirm('¿Eliminar este registro?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-xs font-medium text-red-600 hover:text-red-800">
                                                            Borrar
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
