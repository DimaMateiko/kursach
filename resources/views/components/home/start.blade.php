@extends('layouts.app')

@section('content')
<div class="py-16">
    <div class="max-w-4xl mx-auto px-6 text-center">

        <h1 class="text-4xl font-extrabold text-rose-600 mb-6">
            Welcome to {{ config('app.name') }}
        </h1>

        <p class="text-gray-300 text-lg mb-10">
            Track your workouts, analyze your progress and stay consistent.
        </p>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <a href="{{ route('workouts.index') }}"
               class="bg-slate-900 border border-rose-600 rounded-xl p-6 hover:bg-rose-600 hover:text-white transition">
                <i class="fas fa-dumbbell text-3xl mb-3"></i>
                <div class="font-semibold">Workouts</div>
            </a>

            <a href="{{ route('dashboard') }}"
               class="bg-slate-900 border border-rose-600 rounded-xl p-6 hover:bg-rose-600 hover:text-white transition">
                <i class="fas fa-chart-line text-3xl mb-3"></i>
                <div class="font-semibold">Progress</div>
            </a>

            <a href="{{ route('profile.edit') }}"
               class="bg-slate-900 border border-rose-600 rounded-xl p-6 hover:bg-rose-600 hover:text-white transition">
                <i class="fas fa-user text-3xl mb-3"></i>
                <div class="font-semibold">Profile</div>
            </a>
        </div>

    </div>
</div>
@endsection
