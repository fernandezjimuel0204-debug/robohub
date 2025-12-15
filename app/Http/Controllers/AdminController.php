<?php
// app/Http/Controllers/AdminController.php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\RoboticsPart;
use App\Models\PartUsageLog;
use App\Models\MaintenanceAlert;
use App\Models\SystemAlert;
use App\Models\LabEntry;
use App\Models\LabSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_parts' => RoboticsPart::count(),
            'parts_in_use' => RoboticsPart::where('quantity_in_use', '>', 0)->count(),
            'parts_maintenance' => RoboticsPart::where('status', 'maintenance')->count(),
            'total_students' => User::where('role', 'student')->where('status', 'approved')->count(),
            'pending_users' => User::where('status', 'pending')->count(),
            'active_observers' => User::where('role', 'teacher')->where('is_observer', true)->count(),
            'students_in_lab' => LabEntry::whereNull('exit_time')->count(),
            'pending_alerts' => MaintenanceAlert::where('status', 'pending')->count(),
        ];

        $recentActivity = PartUsageLog::with(['user', 'roboticsPart'])
            ->latest()
            ->take(10)
            ->get();

        $topUsedParts = RoboticsPart::orderBy('usage_count', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentActivity', 'topUsedParts'));
    }

    public function pendingUsers()
    {
        $pendingUsers = User::where('status', 'pending')
            ->latest()
            ->paginate(20);

        return view('admin.users-pending', compact('pendingUsers'));
    }

    public function approveUser($id)
    {
        $user = User::findOrFail($id);
        $user->status = 'approved';
        $user->save();

        return back()->with('success', 'User approved successfully');
    }

    public function rejectUser($id)
    {
        $user = User::findOrFail($id);
        $user->status = 'rejected';
        $user->save();

        return back()->with('success', 'User rejected');
    }

    public function allUsers()
    {
        $users = User::where('role', '!=', 'admin')
            ->withCount('usageLogs')
            ->latest()
            ->paginate(50);

        return view('admin.users-all', compact('users'));
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        
        if ($user->role === 'admin') {
            return back()->with('error', 'Cannot delete admin user');
        }

        $user->delete();
        return back()->with('success', 'User deleted successfully');
    }

    public function parts()
    {
        $parts = RoboticsPart::withCount('usageLogs')
            ->latest()
            ->paginate(30);

        return view('admin.parts', compact('parts'));
    }

    public function createPart()
    {
        return view('admin.parts-create');
    }

    public function storePart(Request $request)
    {
        $validated = $request->validate([
            'part_code' => 'required|unique:robotics_parts|max:50',
            'name' => 'required|max:255',
            'description' => 'nullable|max:1000',
            'category' => 'required|max:100',
            'quantity_total' => 'required|integer|min:1',
            'location' => 'nullable|max:255',
            'price' => 'nullable|numeric|min:0',
            'purchase_date' => 'nullable|date',
        ]);

        $validated['quantity_available'] = $validated['quantity_total'];
        $validated['quantity_in_use'] = 0;

        RoboticsPart::create($validated);

        return redirect()->route('admin.parts')->with('success', 'Part added successfully');
    }

    public function editPart($id)
    {
        $part = RoboticsPart::findOrFail($id);
        return view('admin.parts-edit', compact('part'));
    }

    public function updatePart(Request $request, $id)
    {
        $part = RoboticsPart::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable|max:1000',
            'category' => 'required|max:100',
            'quantity_total' => 'required|integer|min:1',
            'location' => 'nullable|max:255',
            'price' => 'nullable|numeric|min:0',
            'status' => 'required|in:available,maintenance,lost,damaged',
        ]);

        // Adjust available quantity if total changed
        $diff = $validated['quantity_total'] - $part->quantity_total;
        $validated['quantity_available'] = $part->quantity_available + $diff;

        $part->update($validated);

        return redirect()->route('admin.parts')->with('success', 'Part updated successfully');
    }

    public function deletePart($id)
    {
        $part = RoboticsPart::findOrFail($id);
        
        if ($part->quantity_in_use > 0) {
            return back()->with('error', 'Cannot delete part with items currently in use');
        }

        $part->delete();
        return back()->with('success', 'Part deleted successfully');
    }

    public function statistics()
    {
        // Monthly usage statistics
        $monthlyUsage = PartUsageLog::select(
                DB::raw('DATE_FORMAT(borrowed_at, "%Y-%m") as month'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('month')
            ->orderBy('month', 'desc')
            ->take(12)
            ->get();

        // Category usage
        $categoryUsage = DB::table('part_usage_logs')
            ->join('robotics_parts', 'part_usage_logs.robotics_part_id', '=', 'robotics_parts.id')
            ->select('robotics_parts.category', DB::raw('COUNT(*) as count'))
            ->groupBy('robotics_parts.category')
            ->get();

        // Top users
        $topUsers = User::withCount('usageLogs')
            ->where('role', 'student')
            ->orderBy('usage_logs_count', 'desc')
            ->take(10)
            ->get();

        return view('admin.statistics', compact('monthlyUsage', 'categoryUsage', 'topUsers'));
    }

    public function usageAnalytics()
    {
        $parts = RoboticsPart::withCount(['usageLogs as total_borrows'])
            ->orderBy('total_borrows', 'desc')
            ->get();

        return view('admin.analytics', compact('parts'));
    }

    public function labEntries()
    {
        $entries = LabEntry::with('user')
            ->latest('entry_time')
            ->paginate(100);

        $dailyEntries = LabEntry::select(
                DB::raw('DATE(entry_time) as date'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->take(30)
            ->get();

        return view('admin.lab-entries', compact('entries', 'dailyEntries'));
    }

    public function alerts()
    {
        $alerts = SystemAlert::with('creator')
            ->latest()
            ->paginate(30);

        return view('admin.alerts', compact('alerts'));
    }

    public function createAlert(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'message' => 'required|max:1000',
            'type' => 'required|in:warning,shutdown,maintenance,info',
            'target_role' => 'required|in:all,student,teacher',
            'expires_at' => 'nullable|date|after:now',
        ]);

        $validated['created_by'] = Auth::id();
        $validated['is_active'] = true;

        SystemAlert::create($validated);

        return back()->with('success', 'Alert created successfully');
    }

    public function deleteAlert($id)
    {
        $alert = SystemAlert::findOrFail($id);
        $alert->delete();

        return back()->with('success', 'Alert deleted successfully');
    }

    public function maintenanceAlerts()
    {
        $alerts = MaintenanceAlert::with(['roboticsPart', 'creator', 'acknowledger'])
            ->latest()
            ->paginate(50);

        // Check parts that need maintenance (10+ uses)
        $partsNeedingMaintenance = RoboticsPart::where('usage_count', '>=', 10)
            ->where('status', 'available')
            ->get();

        // Auto-create alerts for parts needing maintenance
        foreach ($partsNeedingMaintenance as $part) {
            $existingAlert = MaintenanceAlert::where('robotics_part_id', $part->id)
                ->where('status', 'pending')
                ->where('alert_type', 'maintenance_required')
                ->first();

            if (!$existingAlert) {
                MaintenanceAlert::create([
                    'robotics_part_id' => $part->id,
                    'alert_type' => 'maintenance_required',
                    'message' => "Part '{$part->name}' has been used {$part->usage_count} times and requires maintenance check.",
                    'usage_count_at_alert' => $part->usage_count,
                    'created_by' => Auth::id(),
                ]);
            }
        }

        return view('admin.maintenance', compact('alerts', 'partsNeedingMaintenance'));
    }

    public function settings()
    {
        return view('admin.settings');
    }
}