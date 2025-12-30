<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $query = Auth::user()->attendances();

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->date_to);
        }

        $attendances = $query->orderBy('date', 'desc')
            ->orderBy('check_in_time', 'desc')
            ->paginate(10);

        return view('member.attendances.index', compact('attendances'));
    }

    public function checkIn()
    {
        $today = Carbon::today();
        
        // Check if already checked in today
        $attendance = Auth::user()->attendances()
            ->whereDate('date', $today)
            ->first();

        if ($attendance && $attendance->check_in_time) {
            return back()->with('error', 'You have already checked in today.');
        }

        if ($attendance) {
            $attendance->update(['check_in_time' => now()]);
        } else {
            Attendance::create([
                'user_id' => Auth::id(),
                'date' => $today,
                'check_in_time' => now(),
            ]);
        }

        return back()->with('success', 'Checked in successfully!');
    }

    public function checkOut()
    {
        $today = Carbon::today();
        
        $attendance = Auth::user()->attendances()
            ->whereDate('date', $today)
            ->whereNotNull('check_in_time')
            ->first();

        if (!$attendance) {
            return back()->with('error', 'Please check in first.');
        }

        if ($attendance->check_out_time) {
            return back()->with('error', 'You have already checked out today.');
        }

        $attendance->update(['check_out_time' => now()]);

        return back()->with('success', 'Checked out successfully!');
    }
}
