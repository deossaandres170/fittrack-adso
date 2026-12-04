@php
    $routine = $routine ?? null;
@endphp

<div class="space-y-5">
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700">
            Nombre de la rutina <span class="text-red-500">*</span>
        </label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $routine?->name) }}"
            placeholder="Ej. Torso A, Pierna y Core"
            required
            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-slate-900 focus:ring-slate-900 sm:text-sm"
        >
        @error('name')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="focus" class="block text-sm font-medium text-gray-700">
            Enfoque principal <span class="text-red-500">*</span>
        </label>
        <input
            type="text"
            id="focus"
            name="focus"
            value="{{ old('focus', $routine?->focus) }}"
            placeholder="Ej. Fuerza e hipertrofia, Tren inferior"
            required
            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-slate-900 focus:ring-slate-900 sm:text-sm"
        >
        @error('focus')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="notes" class="block text-sm font-medium text-gray-700">
            Notas o indicaciones
        </label>
        <textarea
            id="notes"
            name="notes"
            rows="3"
            placeholder="Ej. Descanso de 2-3 min en básicos, controlar tempo..."
            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-slate-900 focus:ring-slate-900 sm:text-sm"
        >{{ old('notes', $routine?->notes) }}</textarea>
        @error('notes')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex items-center justify-end gap-3 pt-2">
        <a href="{{ route('routines.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
            Cancelar
        </a>
        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-slate-900 rounded-lg hover:bg-slate-800">
            {{ $submitLabel ?? 'Guardar rutina' }}
        </button>
    </div>
</div>
