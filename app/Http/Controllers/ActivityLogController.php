<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin'); // Hanya admin
    }

    public function index(Request $request)
    {
        $query = ActivityLog::with('user');

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $activities = $query->latest()->paginate(30);
        $users = User::all();

        return view('activities.index', compact('activities', 'users'));
    }

    public function destroy($id)
    {
        ActivityLog::findOrFail($id)->delete();
        return redirect()->route('activities.index')->with('success', 'Log aktivitas dihapus');
    }

    public function clearAll()
    {
        ActivityLog::truncate();
        return redirect()->route('activities.index')->with('success', 'Semua log aktivitas dihapus');
    }
}