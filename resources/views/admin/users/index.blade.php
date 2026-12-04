<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Administración de Usuarios y Roles (RBAC)
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    Acceso restringido mediante Gate <code class="font-mono text-xs">manage-users</code>.
                </p>
            </div>
            <a href="{{ route('routines.index') }}" class="text-sm text-gray-600 hover:text-gray-900">
                ← Volver a rutinas
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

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

            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead>
                        <tr class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <th class="py-2 pr-4">ID</th>
                            <th class="py-2 px-4">Nombre</th>
                            <th class="py-2 px-4">Correo</th>
                            <th class="py-2 px-4">Rutinas</th>
                            <th class="py-2 px-4">Rol actual</th>
                            <th class="py-2 pl-4 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($users as $user)
                            <tr>
                                <td class="py-3 pr-4 font-mono text-xs text-gray-500">{{ $user->id }}</td>
                                <td class="py-3 px-4 font-medium text-gray-900">{{ $user->name }}</td>
                                <td class="py-3 px-4 text-gray-600">{{ $user->email }}</td>
                                <td class="py-3 px-4 font-mono text-gray-700">{{ $user->routines_count }}</td>
                                <td class="py-3 px-4">
                                    <span class="px-2.5 py-0.5 text-xs font-mono rounded-full {{ $user->role === 'admin' ? 'bg-slate-900 text-emerald-400' : 'bg-gray-100 text-gray-700' }}">
                                        {{ $user->role }}
                                    </span>
                                </td>
                                <td class="py-3 pl-4 text-right whitespace-nowrap">
                                    @if (Auth::id() === $user->id)
                                        <span class="text-xs text-gray-400 italic">Cuenta activa</span>
                                    @else
                                        <div class="inline-flex items-center gap-2">
                                            <form action="{{ route('admin.users.updateRole', $user) }}" method="POST" class="inline-flex items-center gap-1">
                                                @csrf
                                                @method('PATCH')
                                                <select name="role" class="rounded-lg border-gray-300 text-xs py-1">
                                                    <option value="atleta" @selected($user->role === 'atleta')>atleta</option>
                                                    <option value="admin" @selected($user->role === 'admin')>admin</option>
                                                </select>
                                                <button type="submit" class="px-2.5 py-1 text-xs font-medium bg-slate-900 text-white rounded-lg hover:bg-slate-800">
                                                    Cambiar rol
                                                </button>
                                            </form>

                                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('¿Eliminar este usuario?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2.5 py-1 text-xs font-medium text-red-600 hover:text-red-800">
                                                    Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>