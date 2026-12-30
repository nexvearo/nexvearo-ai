<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $query = ActivityLog::with('user');

        if ($action = $request->input('action')) {
            $query->where('action', 'like', "{$action}%");
        }

        if ($userId = $request->input('user_id')) {
            $query->where('user_id', $userId);
        }

        if ($search = trim((string) $request->input('search'))) {
            $query->where('description', 'like', "%{$search}%");
        }

        return view('dashboard.activity-logs.index', [
            'logs' => $query->latest('created_at')->paginate(20)->withQueryString(),
            'users' => User::orderBy('name')->get(),
        ]);
    }
}
