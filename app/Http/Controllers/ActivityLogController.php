<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ActivityLog;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $activityType = $request->activity_type;

        $query = ActivityLog::with('user');

        if (!empty($activityType)) {
            $query->where('activity', $activityType);
        }

        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('ip_address', 'like', "%{$search}%")
                  ->orWhereHas('user', function($qUser) use ($search) {
                      $qUser->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $logs = $query->latest()->paginate(15);
        
        // Distinct activities for filter dropdown
        $activityTypes = ActivityLog::select('activity')->distinct()->pluck('activity');

        return view('aktivitas.index', compact('logs', 'activityTypes'));
    }
}
