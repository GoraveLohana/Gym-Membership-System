<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Membership;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['user', 'membership']);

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

        // Filter by payment method
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        $payments = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.payments.index', compact('payments'));
    }

    public function create()
    {
        $memberships = Membership::where('status', 'active')
            ->with('user')
            ->get();
        return view('admin.payments.create', compact('memberships'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'membership_id' => 'required|exists:memberships,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,card,online',
            'status' => 'required|in:paid,pending',
            'payment_date' => 'required|date',
        ]);

        $membership = Membership::findOrFail($validated['membership_id']);

        Payment::create([
            'user_id' => $membership->user_id,
            'membership_id' => $validated['membership_id'],
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'],
            'status' => $validated['status'],
            'payment_date' => $validated['payment_date'],
        ]);

        return redirect()->route('admin.payments.index')
            ->with('success', 'Payment recorded successfully.');
    }

    public function show(Payment $payment)
    {
        $payment->load(['user', 'membership.plan']);
        return view('admin.payments.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        $memberships = Membership::with('user')->get();
        return view('admin.payments.edit', compact('payment', 'memberships'));
    }

    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'membership_id' => 'required|exists:memberships,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,card,online',
            'status' => 'required|in:paid,pending',
            'payment_date' => 'required|date',
        ]);

        $membership = Membership::findOrFail($validated['membership_id']);

        $payment->update([
            'user_id' => $membership->user_id,
            'membership_id' => $validated['membership_id'],
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'],
            'status' => $validated['status'],
            'payment_date' => $validated['payment_date'],
        ]);

        return redirect()->route('admin.payments.index')
            ->with('success', 'Payment updated successfully.');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();

        return redirect()->route('admin.payments.index')
            ->with('success', 'Payment deleted successfully.');
    }
}
