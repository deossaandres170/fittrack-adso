<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Editar rutina: {{ $routine->name }}
            </h2>
            <a href="{{ route('routines.show', $routine) }}" class="text-sm text-gray-600 hover:text-gray-900">
                ← Volver al detalle
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-xl border border-gray-100 p-6">
                <form action="{{ route('routines.update', $routine) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @include('routines._form', ['routine' => $routine, 'submitLabel' => 'Actualizar rutina'])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
