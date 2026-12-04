<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::query()
            ->withCount('routines')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->id === $user->id) {
            return back()->with('error', 'No puedes cambiar tu propio rol administrativo.');
        }

        $validated = $request->validate([
            'role' => ['required', Rule::in(['admin', 'atleta'])],
        ]);

        $user->update(['role' => $validated['role']]);

        return back()->with('status', "Rol de {$user->name} actualizado a {$validated['role']}.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->id === $user->id) {
            return back()->with('error', 'No puedes eliminar tu propia cuenta activa.');
        }

        $user->delete();

        return back()->with('status', "Usuario {$user->name} eliminado.");
    }
}
