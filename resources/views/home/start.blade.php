<x-app-layout>
    <div class="py-12 bg-slate-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <!-- Приветствие -->
            <div class="bg-blue-900 shadow-sm sm:rounded-lg p-8 text-center">
                <h1 class="text-4xl font-bold text-rose-500 mb-4">
                    Welcome, {{ auth()->user()->name }}!
                </h1>
                <p class="text-gray-200 mb-6">
                    This is your personal fitness start page.
                </p>
            </div>

            <!-- Быстрые действия -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <a href="{{ route('workouts.index') }}"
                   class="bg-rose-600 hover:bg-rose-700 text-white font-semibold rounded p-6 text-center transition">
                    <i class="fas fa-dumbbell text-2xl mb-2"></i>
                    <p>My Workouts</p>
                </a>

                <a href="{{ route('profile.edit') }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded p-6 text-center transition">
                    <i class="fas fa-user text-2xl mb-2"></i>
                    <p>Profile</p>
                </a>

                <a href="{{ route('workouts.create') }}"
                   class="bg-rose-500 hover:bg-rose-600 text-white font-semibold rounded p-6 text-center transition">
                    <i class="fas fa-plus text-2xl mb-2"></i>
                    <p>Create Workout</p>
                </a>
            </div>

            <!-- Последние тренировки -->
            @if($workouts->count())
                <div class="bg-slate-800 shadow-sm sm:rounded-lg p-6">
                    <h2 class="text-xl font-bold text-rose-500 mb-4">Last Workouts</h2>

                    <ul class="text-gray-200 space-y-2">
                        @foreach($workouts as $w)
                            <li class="flex justify-between bg-slate-700 p-3 rounded">
                                <span>{{ $w->name }}</span>
                                <span>{{ $w->exerciseTypes->count() }} exercises</span>
                                <span>{{ $w->date?->format('d M Y') }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
