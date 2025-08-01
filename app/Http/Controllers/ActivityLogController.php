<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MonitorLog;

class ActivityLogController extends Controller
{
    public function index()
    {

        $recentLogs = MonitorLog::with('resource.resourcetype')
            ->where('checked_at', '>=', now()->subHours(24))
            ->latest()
            ->take(10)
            ->get();

        return view('activity_logs', compact('recentLogs'));
    }
}
