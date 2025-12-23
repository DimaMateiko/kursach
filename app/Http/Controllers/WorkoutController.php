<?php

namespace App\Http\Controllers;

use App\Models\ExerciseType;
use App\Models\Workout;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class WorkoutController extends Controller
{
    public function index(): View
    {
        return view('workouts.index', [
            'workouts' => Workout::where('user_id', auth()->id())->get()
        ]);
    }

    public function show(Workout $workout): View
    {
        return view('workouts.show', [
            'workout' => $workout,
        ]);
    }

    public function create(): View
    {
        return view('workouts.create', [
            'exerciseTypes' => ExerciseType::all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'required|date',
            'selectedExercises' => 'required|array',
            'weights' => 'nullable|array',
            'sets' => 'nullable|array',
            'reps' => 'nullable|array',
        ]);

        $workout = Workout::create([
            'user_id' => auth()->id(),
            'name' => $validated['name'],
            'date' => $validated['date'],
        ]);

        $pivotData = [];
        foreach ($validated['selectedExercises'] as $exerciseId) {
            $pivotData[$exerciseId] = [
                'weight' => $validated['weights'][$exerciseId] ?? null,
                'sets' => $validated['sets'][$exerciseId] ?? null,
                'reps' => $validated['reps'][$exerciseId] ?? null,
            ];
        }

        $workout->exerciseTypes()->sync($pivotData);

        return redirect()->route('workouts.show', $workout)
                         ->with('success', 'Workout created successfully.');
    }

    public function edit(Workout $workout): View
    {
        return view('workouts.edit', [
            'workout' => $workout,
            'exerciseTypes' => ExerciseType::all(),
        ]);
    }

    public function update(Request $request, Workout $workout): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'required|date',
            'selectedExercises' => 'required|array',
            'weights' => 'nullable|array',
            'sets' => 'nullable|array',
            'reps' => 'nullable|array',
        ]);

        $workout->update([
            'name' => $validated['name'],
            'date' => $validated['date'],
        ]);

        $pivotData = [];
        foreach ($validated['selectedExercises'] as $exerciseId) {
            $pivotData[$exerciseId] = [
                'weight' => $validated['weights'][$exerciseId] ?? null,
                'sets' => $validated['sets'][$exerciseId] ?? null,
                'reps' => $validated['reps'][$exerciseId] ?? null,
            ];
        }

        $workout->exerciseTypes()->sync($pivotData);

        return redirect()->route('workouts.show', $workout)
                         ->with('success', 'Workout updated successfully.');
    }

    public function destroy(Workout $workout): RedirectResponse
    {
        $workout->delete();

        return redirect()->route('workouts.index')
                         ->with('success', 'Workout deleted successfully.');
    }
}
