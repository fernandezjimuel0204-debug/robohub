<?php
// app/Http/Controllers/StudentController.php
namespace App\Http\Controllers;

use App\Models\RoboticsPart;
use App\Models\PartUsageLog;
use App\Models\LabEntry;
use App\Models\SystemAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $activeBorrowings = PartUsageLog::where('user_id', $user->id)
            ->where('status', 'borrowed')
            ->with('roboticsPart')
            ->get();
        
        $alerts = SystemAlert::where('is_active', true)
            ->whereIn('target_role', ['all', 'student'])
            ->where(function($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->latest()
            ->get();

        $currentLabEntry = LabEntry::where('user_id', $user->id)
            ->whereNull('exit_time')
            ->first();

        return view('student.dashboard', compact('activeBorrowings', 'alerts', 'currentLabEntry'));
    }

    public function parts()
    {
        $parts = RoboticsPart::where('status', 'available')
            ->where('quantity_available', '>', 0)
            ->get();
        
        return view('student.parts', compact('parts'));
    }

    public function showPart($id)
    {
        $part = RoboticsPart::with(['usageLogs' => function($query) {
            $query->where('user_id', Auth::id())->latest()->take(10);
        }])->findOrFail($id);

        return view('student.part-details', compact('part'));
    }

    public function borrowPart(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
            'purpose' => 'required|string|max:500',
        ]);

        $part = RoboticsPart::findOrFail($id);

        if ($part->quantity_available < $request->quantity) {
            return back()->with('error', 'Insufficient quantity available');
        }

        // Create usage log
        PartUsageLog::create([
            'user_id' => Auth::id(),
            'robotics_part_id' => $part->id,
            'quantity_borrowed' => $request->quantity,
            'borrowed_at' => now(),
            'status' => 'borrowed',
            'purpose' => $request->purpose,
        ]);

        // Update part quantities
        $part->quantity_available -= $request->quantity;
        $part->quantity_in_use += $request->quantity;
        $part->usage_count += 1;
        $part->save();

        return redirect()->route('student.dashboard')
            ->with('success', 'Part borrowed successfully');
    }

    public function returnPart(Request $request, $id)
    {
        $log = PartUsageLog::where('id', $id)
            ->where('user_id', Auth::id())
            ->where('status', 'borrowed')
            ->firstOrFail();

        $request->validate([
            'condition_after' => 'required|string|max:500',
        ]);

        $log->returned_at = now();
        $log->status = 'returned';
        $log->condition_after = $request->condition_after;
        $log->save();

        // Update part quantities
        $part = $log->roboticsPart;
        $part->quantity_available += $log->quantity_borrowed;
        $part->quantity_in_use -= $log->quantity_borrowed;
        $part->save();

        return back()->with('success', 'Part returned successfully');
    }

    public function myUsage()
    {
        $logs = PartUsageLog::where('user_id', Auth::id())
            ->with('roboticsPart')
            ->latest()
            ->paginate(20);

        return view('student.usage', compact('logs'));
    }

    public function labEntry()
    {
        $activeEntry = LabEntry::where('user_id', Auth::id())
            ->whereNull('exit_time')
            ->first();

        if ($activeEntry) {
            return back()->with('error', 'You are already logged in to the lab');
        }

        LabEntry::create([
            'user_id' => Auth::id(),
            'entry_time' => now(),
        ]);

        return back()->with('success', 'Lab entry recorded');
    }

    public function labExit()
    {
        $entry = LabEntry::where('user_id', Auth::id())
            ->whereNull('exit_time')
            ->firstOrFail();

        $entry->exit_time = now();
        $entry->save();

        return back()->with('success', 'Lab exit recorded');
    }
}