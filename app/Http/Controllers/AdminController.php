<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard(Request $request)
{
    $query = User::with('workouts');

    // Если есть поисковый запрос
    if ($request->filled('search')) {
        $search = $request->input('search');
        $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
        });
    }

    $users = $query->get();

   
    $stats = [
        'totalUsers' => $users->count(),
        'totalWorkouts' => $users->sum(fn($u) => $u->workouts->count()),
        'activeThisWeek' => $users->count() // можно доработать под last_login_at если есть
    ];

    return view('admin.dashboard', compact('users', 'stats'));
}

    // Дополнительно: блокировка/разблокировка пользователей
    public function blockUser(User $user)
    {
        $user->is_blocked = true;
        $user->save();

        return redirect()->back()->with('status', 'User blocked');
    }

    public function unblockUser(User $user)
    {
        $user->is_blocked = false;
        $user->save();

        return redirect()->back()->with('status', 'User unblocked');
    }

    public function deleteUser(User $user)
    {
        $user->delete();

        return redirect()->back()->with('status', 'User deleted');
    }

    public function editUser(User $user)
{
    return view('admin.editUser', compact('user'));
}

public function updateUser(Request $request, User $user)
{
    $user->update($request->only('name', 'email'));
    return redirect()->route('admin.dashboard')->with('status', 'User updated successfully');
}


}
