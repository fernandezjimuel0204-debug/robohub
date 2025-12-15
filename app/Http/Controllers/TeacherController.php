<?php

namespace App\Http\Controllers;

use App\Models\RoboticsPart;
use App\Models\PartUsageLog;
use App\Models\LabSession;
use App\Models\MaintenanceAlert;
use App\Models\SystemAlert;
use App\Models\User;
use App\Models\LabEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeacherController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $activeSession = LabSession::where('teacher_id', $user->id)
            ->where('is_active', true)
            ->first();

        $pendingAlerts = MaintenanceAlert::where('status', 'pending')
            ->with('roboticsPart')
            ->latest()
            ->take(10)
            ->get();

        $systemAlerts = SystemAlert::where('is_active', true)
            ->whereIn('target_role', ['all', 'teacher'])
            ->where(function($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->latest()
            ->get();

        $studentsInLab = LabEntry::whereNull('exit_time')
            ->with('user')
            ->latest()
            ->get();

        return view('teacher.dashboard', compact('activeSession', 'pendingAlerts', 'systemAlerts', 'studentsInLab'));
    }

    public function parts()
    {
        $parts = RoboticsPart::with(['usageLogs' => function($query) {
            $query->where('status', 'borrowed')->with('user');
        }])->get();

        return view('teacher.parts', compact('parts'));
    }

    public function showPart($id)
    {
        $part = RoboticsPart::with(['usageLogs' => function($query) {
            $query->latest()->take(20)->with('user');
        }, 'maintenanceAlerts'])->findOrFail($id);

        return view('teacher.part-details', compact('part'));
    }

    public function startObserver(Request $request)
    {
        $user = Auth::user();
        
        // Check if already in observer mode
        $activeSession = LabSession::where('teacher_id', $user->id)
            ->where('is_active', true)
            ->first();

        if ($activeSession) {
            return back()->with('error', 'You already have an active session');
        }

        LabSession::create([
            'teacher_id' => $user->id,
            'session_start' => now(),
            'is_active' => true,
        ]);

        $user->is_observer = true;
        $user->save();

        return back()->with('success', 'Observer mode activated');
    }

    public function stopObserver()
    {
        $user = Auth::user();
        $session = LabSession::where('teacher_id', $user->id)
            ->where('is_active', true)
            ->firstOrFail();

        $session->session_end = now();
        $session->is_active = false;
        $session->save();

        $user->is_observer = false;
        $user->save();

        return back()->with('success', 'Observer mode deactivated');
    }

    public function usageLogs()
    {
        $logs = PartUsageLog::with(['user', 'roboticsPart'])
            ->latest()
            ->paginate(50);

        return view('teacher.usage-logs', compact('logs'));
    }

    public function acknowledgeAlert(Request $request, $id)
    {
        $alert = MaintenanceAlert::findOrFail($id);
        $alert->status = 'acknowledged';
        $alert->acknowledged_by = Auth::id();
        $alert->acknowledged_at = now();
        $alert->save();

        return back()->with('success', 'Alert acknowledged');
    }

    public function students()
    {
        $students = User::where('role', 'student')
            ->where('status', 'approved')
            ->withCount('usageLogs')
            ->paginate(50);

        return view('teacher.students', compact('students'));
    }

    public function reportLost(Request $request, $id)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $part = RoboticsPart::findOrFail($id);
        
        MaintenanceAlert::create([
            'robotics_part_id' => $part->id,
            'alert_type' => 'lost',
            'message' => $request->message,
            'usage_count_at_alert' => $part->usage_count,
            'created_by' => Auth::id(),
        ]);

        $part->status = 'lost';
        $part->save();

        return back()->with('success', 'Lost item reported successfully');
    }
}