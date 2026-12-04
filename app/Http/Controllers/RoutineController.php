<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUpdateRoutineRequest;
use App\Models\Routine;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoutineController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $user = $request->user();

        $routines = Routine::query()
            ->with('user')
            ->withCount('workoutLogs')
            ->unless($user->isAdmin(), fn ($query) => $query->where('user_id', $user->id))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('focus', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(6)
            ->withQueryString();

        return view('routines.index', compact('routines', 'search'));
    }

    public function create(): View
    {
        $this->authorize('create', Routine::class);

        return view('routines.create');
    }

    public function store(StoreUpdateRoutineRequest $request): RedirectResponse
    {
        $this->authorize('create', Routine::class);

        $routine = $request->user()->routines()->create($request->validated());

        return redirect()
            ->route('routines.show', $routine)
            ->with('status', 'Rutina creada correctamente.');
    }

    public function show(Routine $routine): View
    {
        $this->authorize('view', $routine);

        $logs = $routine->workoutLogs()
            ->orderByDesc('performed_at')
            ->orderByDesc('id')
            ->get();

        // Resumen de progreso por ejercicio: mejor marca (PR), último peso y diferencia vs sesión previa
        $progressByExercise = $logs
            ->groupBy(fn ($log) => mb_strtolower(trim($log->exercise_name)))
            ->map(function ($entries) {
                $latest = $entries->first();
                $previous = $entries->skip(1)->first();
                $bestWeight = (float) $entries->max('weight_kg');
                $diff = $previous ? round((float) $latest->weight_kg - (float) $previous->weight_kg, 2) : null;

                return [
                    'exercise_name' => $latest->exercise_name,
                    'sessions' => $entries->count(),
                    'latest_weight' => (float) $latest->weight_kg,
                    'best_weight' => $bestWeight,
                    'diff' => $diff,
                ];
            })
            ->values();

        return view('routines.show', compact('routine', 'logs', 'progressByExercise'));
    }

    public function edit(Routine $routine): View
    {
        $this->authorize('update', $routine);

        return view('routines.edit', compact('routine'));
    }

    public function update(StoreUpdateRoutineRequest $request, Routine $routine): RedirectResponse
    {
        $this->authorize('update', $routine);

        $routine->update($request->validated());

        return redirect()
            ->route('routines.show', $routine)
            ->with('status', 'Rutina actualizada correctamente.');
    }

    public function destroy(Routine $routine): RedirectResponse
    {
        $this->authorize('delete', $routine);

        $routine->delete();

        return redirect()
            ->route('routines.index')
            ->with('status', 'Rutina eliminada.');
    }
}
