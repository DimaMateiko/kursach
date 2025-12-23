<?php

namespace App\Exports;

use App\Models\Workout;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class WorkoutsExport implements FromCollection, WithHeadings
{
    protected $userId;

    public function __construct(int $userId)
    {
        $this->userId = $userId;
    }

    public function collection()
    {
        return Workout::with('exerciseTypes')
            ->where('user_id', $this->userId)
            ->get()
            ->map(function($workout) {
                return [
                    'Date' => $workout->date,
                    'Workout Name' => $workout->name,
                    'Exercises Count' => $workout->exerciseTypes->count(),
                    'Total Weight' => $workout->exerciseTypes->sum(fn($e) => ($e->pivot->weight ?? 0) * ($e->pivot->sets ?? 0) * ($e->pivot->reps ?? 0)),
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Date',
            'Workout Name',
            'Exercises Count',
            'Total Weight',
        ];
    }
}
