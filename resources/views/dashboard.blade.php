<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Dashboard') }}
            </h2>

            <!-- Кнопка экспорта в Excel -->
            <a href="{{ route('dashboard.export') }}" 
               class="px-4 py-2 bg-rose-600 text-white rounded hover:bg-rose-700 text-sm">
               Export to Excel
            </a>
        </div>
    </x-slot>

    <div class="py-12 space-y-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- График: Количество упражнений на тренировку -->
            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4">
                    Exercises per Workout
                </h3>
                <canvas id="exercisesChart"></canvas>
            </div>

            <!-- График: Общий вес -->
            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4">
                    Total Weight Lifted
                </h3>
                <canvas id="weightChart"></canvas>
            </div>

        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            // Данные для графиков из контроллера
            const dates = @json($dates);               // ['2025-12-01', '2025-12-03', ...]
            const totalExercises = @json($totalExercises); // [5, 7, ...]
            const totalWeight = @json($totalWeight);       // [300, 450, ...]

            // Бар-график: количество упражнений
            const ctx1 = document.getElementById('exercisesChart').getContext('2d');
            new Chart(ctx1, {
                type: 'bar',
                data: {
                    labels: dates,
                    datasets: [{
                        label: 'Number of Exercises',
                        data: totalExercises,
                        backgroundColor: '#f43f5e', // rose-600
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false }
                    }
                }
            });

            // Линейный график: общий вес
            const ctx2 = document.getElementById('weightChart').getContext('2d');
            new Chart(ctx2, {
                type: 'line',
                data: {
                    labels: dates,
                    datasets: [{
                        label: 'Total Weight',
                        data: totalWeight,
                        borderColor: '#f43f5e',
                        backgroundColor: 'rgba(244, 63, 94, 0.2)',
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false }
                    }
                }
            });
        </script>
    @endpush
</x-app-layout>
