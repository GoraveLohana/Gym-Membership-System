<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\MembershipPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MembershipController extends Controller
{
    public function index()
    {
        $memberships = Auth::user()->memberships()->with('plan')->orderBy('created_at', 'desc')->get();
        return view('member.memberships.index', compact('memberships'));
    }

    public function show($id)
    {
        $membership = Auth::user()->memberships()->with(['plan', 'payments'])->findOrFail($id);
        return view('member.memberships.show', compact('membership'));
    }

    public function plans()
    {
        $plans = MembershipPlan::all();
        return view('member.memberships.plans', compact('plans'));
    }
}
