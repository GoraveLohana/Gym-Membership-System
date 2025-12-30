<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $activeMembership = $user->memberships()->where('status', 'active')->first();
        $recentPayments = $user->payments()->latest()->take(5)->get();
        $recentAttendances = $user->attendances()->latest()->take(5)->get();
        
        $stats = [
            'total_payments' => $user->payments()->where('status', 'paid')->sum('amount'),
            'total_visits' => $user->attendances()->count(),
            'active_membership' => $activeMembership,
        ];

        return view('member.dashboard', compact('stats', 'recentPayments', 'recentAttendances', 'activeMembership'));
    }
}
