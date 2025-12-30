<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Membership;
use App\Models\MembershipPlan;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class MembershipController extends Controller
{
    public function index(Request $request)
    {
        $query = Membership::with(['user', 'plan']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $memberships = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.memberships.index', compact('memberships'));
    }

    public function create()
    {
        $users = User::where('role', 'member')->where('status', 'active')->get();
        $plans = MembershipPlan::all();
        return view('admin.memberships.create', compact('users', 'plans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'plan_id' => 'required|exists:membership_plans,id',
            'start_date' => 'required|date',
        ]);

        $plan = MembershipPlan::findOrFail($validated['plan_id']);
        $startDate = Carbon::parse($validated['start_date']);
        $endDate = $startDate->copy()->addMonths($plan->duration_months);

        // Check for active membership
        $activeMembership = Membership::where('user_id', $validated['user_id'])
            ->where('status', 'active')
            ->first();

        if ($activeMembership) {
            return back()->withErrors(['user_id' => 'User already has an active membership.'])->withInput();
        }

        Membership::create([
            'user_id' => $validated['user_id'],
            'plan_id' => $validated['plan_id'],
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => 'active',
        ]);

        return redirect()->route('admin.memberships.index')
            ->with('success', 'Membership created successfully.');
    }

    public function show(Membership $membership)
    {
        $membership->load(['user', 'plan', 'payments']);
        return view('admin.memberships.show', compact('membership'));
    }

    public function edit(Membership $membership)
    {
        $users = User::where('role', 'member')->get();
        $plans = MembershipPlan::all();
        return view('admin.memberships.edit', compact('membership', 'users', 'plans'));
    }

    public function update(Request $request, Membership $membership)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'plan_id' => 'required|exists:membership_plans,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:active,expired,cancelled',
        ]);

        $membership->update($validated);

        return redirect()->route('admin.memberships.index')
            ->with('success', 'Membership updated successfully.');
    }

    public function destroy(Membership $membership)
    {
        $membership->delete();

        return redirect()->route('admin.memberships.index')
            ->with('success', 'Membership deleted successfully.');
    }
}
