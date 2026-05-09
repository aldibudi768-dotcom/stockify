<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:admin'); // hanya admin yang bisa akses
    }

    public function index()
    {
        $users = User::latest()->paginate(10);
        return view('users.index', compact('users'));
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        // Jangan izinkan update role untuk diri sendiri (biar tidak kehilangan akses admin)
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Tidak bisa mengubah role sendiri.');
        }

        $request->validate([
            'role' => 'required|in:admin,manager,staff'
        ]);

        $user->update(['role' => $request->role]);

        return redirect()->route('users.index')->with('success', 'Role user berhasil diubah.');
    }

    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri.');
        }
        $user->delete();
        return redirect()->route('users.index')->with('success', 'User berhasil dihapus.');
    }
}