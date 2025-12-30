<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Membership;
use App\Models\Payment;
use App\Models\Attendance;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_members' => User::where('role', 'member')->count(),
            'active_memberships' => Membership::where('status', 'active')->count(),
            'total_revenue' => Payment::where('status', 'paid')->sum('amount'),
            'today_attendances' => Attendance::whereDate('date', today())->count(),
            'pending_payments' => Payment::where('status', 'pending')->count(),
            'expired_memberships' => Membership::where('status', 'expired')->count(),
        ];

        $recentMembers = User::where('role', 'member')->latest()->take(5)->get();
        $recentPayments = Payment::with(['user', 'membership'])->latest()->take(5)->get();
        $recentAttendances = Attendance::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentMembers', 'recentPayments', 'recentAttendances'));
    }
}
