<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUpdateWorkoutLogRequest;
use App\Models\Routine;
use App\Models\WorkoutLog;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WorkoutLogController extends Controller
{
    use AuthorizesRequests;

    public function store(StoreUpdateWorkoutLogRequest $request, Routine $routine): RedirectResponse
    {
        $this->authorize('update', $routine);

        $routine->workoutLogs()->create($request->validated());

        return redirect()
            ->route('routines.show', $routine)
            ->with('status', 'Serie/carga registrada en la rutina.');
    }

    public function edit(WorkoutLog $workoutLog): View
    {
        $this->authorize('update', $workoutLog->routine);

        return view('workout_logs.edit', compact('workoutLog'));
    }

    public function update(StoreUpdateWorkoutLogRequest $request, WorkoutLog $workoutLog): RedirectResponse
    {
        $this->authorize('update', $workoutLog->routine);

        $workoutLog->update($request->validated());

        return redirect()
            ->route('routines.show', $workoutLog->routine)
            ->with('status', 'Registro de carga actualizado.');
    }

    public function destroy(WorkoutLog $workoutLog): RedirectResponse
    {
        $routine = $workoutLog->routine;
        $this->authorize('update', $routine);

        $workoutLog->delete();

        return redirect()
            ->route('routines.show', $routine)
            ->with('status', 'Registro de carga eliminado.');
    }
}
