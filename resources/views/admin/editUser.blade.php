@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="max-w-4xl mx-auto py-8">
    <h1 class="text-2xl font-bold mb-6 text-rose-600">Edit User</h1>

    <form action="{{ route('admin.updateUser', $user->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block mb-1">Name</label>
            <input type="text" name="name" value="{{ $user->name }}" class="w-full p-2 border rounded">
        </div>

        <div>
            <label class="block mb-1">Email</label>
            <input type="email" name="email" value="{{ $user->email }}" class="w-full p-2 border rounded">
        </div>

        <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded">Update</button>
    </form>
</div>
@endsection
