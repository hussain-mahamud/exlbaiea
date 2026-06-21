@extends('layouts.member')
@section('title', 'My Payments')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Payment History</h1>
    <a href="{{ route('member.payments.create') }}"
       class="px-4 py-2 bg-[#1a5276] text-white text-sm font-semibold rounded-lg hover:bg-[#154360] transition">
        <i class="fas fa-plus mr-1"></i>Submit Payment
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Amount</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Method</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Transaction ID</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Proof</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($payments as $payment)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-gray-600">{{ $payment->payment_date->format('d M Y') }}</td>
                        <td class="px-6 py-4 font-semibold text-gray-800">৳{{ number_format($payment->amount, 2) }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ ucfirst(str_replace('_',' ',$payment->payment_method)) }}</td>
                        <td class="px-6 py-4 text-gray-500 text-xs font-mono">{{ $payment->transaction_id ?? '-' }}</td>
                        <td class="px-6 py-4">
                            @php $pColors = ['pending'=>'bg-yellow-100 text-yellow-700','verified'=>'bg-green-100 text-green-700','rejected'=>'bg-red-100 text-red-700']; @endphp
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $pColors[$payment->status] ?? 'bg-gray-100' }}">
                                {{ ucfirst($payment->status) }}
                            </span>
                            @if($payment->remarks && $payment->status === 'rejected')
                                <p class="text-xs text-red-600 mt-1">{{ $payment->remarks }}</p>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($payment->payment_proof)
                                <a href="{{ asset('storage/'.$payment->payment_proof) }}" target="_blank"
                                   class="text-xs text-[#1a5276] hover:underline"><i class="fas fa-file mr-1"></i>View</a>
                            @else
                                <span class="text-xs text-gray-400">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                            <i class="fas fa-credit-card text-3xl mb-2 block"></i>No payments submitted yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t">{{ $payments->links() }}</div>
</div>
@endsection
