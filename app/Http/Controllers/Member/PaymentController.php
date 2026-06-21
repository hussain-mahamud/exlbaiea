<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\MembershipPayment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = auth()->user()
            ->payments()
            ->latest()
            ->paginate(15);

        return view('member.payments.index', compact('payments'));
    }

    public function create()
    {
        return view('member.payments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'amount'         => ['required', 'numeric', 'min:1'],
            'payment_method' => ['required', 'string', 'max:100'],
            'transaction_id' => ['nullable', 'string', 'max:255'],
            'payment_proof'  => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'payment_date'   => ['required', 'date'],
        ]);

        if ($request->hasFile('payment_proof')) {
            $validated['payment_proof'] = $request->file('payment_proof')->store('payments/proofs', 'public');
        }

        $validated['user_id'] = auth()->id();
        $validated['status']  = 'pending';

        MembershipPayment::create($validated);

        return redirect()->route('member.payments.index')
            ->with('success', 'Payment submitted successfully. It will be reviewed shortly.');
    }
}
