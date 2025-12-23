@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="max-w-7xl mx-auto py-8 space-y-6">

    <h1 class="text-2xl font-bold mb-6 text-rose-600">Admin Dashboard</h1>

    {{-- Суммарная статистика --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-slate-800 text-white p-4 rounded shadow">
            <h2 class="font-bold text-lg">Total Users</h2>
            <p class="text-rose-500 text-2xl">{{ $stats['totalUsers'] }}</p>
        </div>
        <div class="bg-slate-800 text-white p-4 rounded shadow">
            <h2 class="font-bold text-lg">Total Workouts</h2>
            <p class="text-rose-500 text-2xl">{{ $stats['totalWorkouts'] }}</p>
        </div>
        <div class="bg-slate-800 text-white p-4 rounded shadow">
            <h2 class="font-bold text-lg">Active This Week</h2>
            <p class="text-rose-500 text-2xl">{{ $stats['activeThisWeek'] }}</p>
        </div>
    </div>

    {{-- Поиск пользователей --}}
    <form method="GET" class="flex items-center space-x-2">
        <input type="text" name="search" placeholder="Search by name or email" class="p-2 rounded border border-gray-300 flex-1">
        <button class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded">Search</button>
    </form>

    {{-- Таблица пользователей --}}
    <table class="w-full bg-slate-900 text-white rounded shadow mt-4">
        <thead class="bg-rose-600">
            <tr>
                <th class="p-2">Name</th>
                <th class="p-2">Email</th>
                <th class="p-2">Workouts</th>
                <th class="p-2">Last Login</th>
                <th class="p-2">Status</th>
                <th class="p-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr class="border-b border-slate-700">
                <td class="p-2">{{ $user->name }}</td>
                <td class="p-2">{{ $user->email }}</td>
                <td class="p-2">{{ $user->workouts->count() }}</td>
                
                
                <td class="p-2 space-x-2">
    <a href="{{ route('admin.editUser', $user->id) }}" class="px-2 py-1 bg-blue-600 hover:bg-blue-700 rounded">Edit</a>

    <form method="POST" action="{{ route('admin.deleteUser', $user->id) }}" class="inline">
        @csrf
        @method('DELETE')
        <button class="px-2 py-1 bg-rose-600 hover:bg-rose-700 rounded">Delete</button>
    </form>
</td>

            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
