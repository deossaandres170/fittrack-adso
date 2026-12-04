<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Editar registro en: {{ $workoutLog->routine->name }}
            </h2>
            <a href="{{ route('routines.show', $workoutLog->routine) }}" class="text-sm text-gray-600 hover:text-gray-900">
                ← Volver a la rutina
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
                <form action="{{ route('logs.update', $workoutLog) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="exercise_name" class="block text-sm font-medium text-gray-700">Ejercicio <span class="text-red-500">*</span></label>
                        <input
                            type="text"
                            id="exercise_name"
                            name="exercise_name"
                            value="{{ old('exercise_name', $workoutLog->exercise_name) }}"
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
                                value="{{ old('sets', $workoutLog->sets) }}"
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
                                value="{{ old('reps', $workoutLog->reps) }}"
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
                                value="{{ old('weight_kg', $workoutLog->weight_kg) }}"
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
                            value="{{ old('performed_at', $workoutLog->performed_at->toDateString()) }}"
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
                            value="{{ old('notes', $workoutLog->notes) }}"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-slate-900 focus:ring-slate-900 sm:text-sm"
                        >
                        @error('notes')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <a href="{{ route('routines.show', $workoutLog->routine) }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                            Cancelar
                        </a>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-slate-900 rounded-lg hover:bg-slate-800">
                            Guardar cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
