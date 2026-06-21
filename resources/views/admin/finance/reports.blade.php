@extends('layouts.admin')
@section('title', 'Financial Reports')
@section('page-title', 'Financial Reports')

@section('content')
{{-- Filter --}}
<div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 mb-6">
    <form method="GET" action="{{ route('admin.finance.reports') }}" class="flex flex-wrap items-end gap-4">
        <div>
            <label class="block text-xs text-gray-500 mb-1">From Date</label>
            <input type="date" name="date_from" value="{{ $dateFrom }}" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30">
        </div>
        <div>
            <label class="block text-xs text-gray-500 mb-1">To Date</label>
            <input type="date" name="date_to" value="{{ $dateTo }}" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30">
        </div>
        <button type="submit" class="px-5 py-2 bg-[#1a5276] text-white text-sm font-semibold rounded-lg hover:bg-[#154360] transition">Generate Report</button>
        @if($dateFrom || $dateTo)
            <a href="{{ route('admin.finance.reports') }}" class="px-4 py-2 text-gray-500 text-sm hover:text-gray-700">Clear</a>
        @endif
        <a href="{{ route('admin.finance.reports.pdf', array_filter(['date_from' => $dateFrom, 'date_to' => $dateTo])) }}"
           class="ml-auto px-5 py-2 bg-red-600 text-white text-sm font-semibold rounded-lg hover:bg-red-700 transition">
            <i class="fas fa-file-pdf mr-2"></i>Download PDF
        </a>
    </form>
</div>

{{-- Summary Cards --}}
<div class="grid md:grid-cols-3 gap-4 mb-6">
    <div class="bg-green-50 border border-green-200 rounded-xl p-6">
        <div class="flex items-center justify-between mb-2">
            <span class="text-sm text-green-700 font-medium">Total Income</span>
            <i class="fas fa-arrow-up text-green-500"></i>
        </div>
        <div class="text-2xl font-extrabold text-green-800">৳{{ number_format($total_income, 2) }}</div>
    </div>
    <div class="bg-red-50 border border-red-200 rounded-xl p-6">
        <div class="flex items-center justify-between mb-2">
            <span class="text-sm text-red-700 font-medium">Total Expense</span>
            <i class="fas fa-arrow-down text-red-500"></i>
        </div>
        <div class="text-2xl font-extrabold text-red-800">৳{{ number_format($total_expense, 2) }}</div>
    </div>
    <div class="{{ $net_balance >= 0 ? 'bg-blue-50 border-blue-200' : 'bg-orange-50 border-orange-200' }} border rounded-xl p-6">
        <div class="flex items-center justify-between mb-2">
            <span class="text-sm {{ $net_balance >= 0 ? 'text-blue-700' : 'text-orange-700' }} font-medium">Net Balance</span>
            <i class="fas fa-{{ $net_balance >= 0 ? 'equals' : 'exclamation-triangle' }} {{ $net_balance >= 0 ? 'text-blue-500' : 'text-orange-500' }}"></i>
        </div>
        <div class="text-2xl font-extrabold {{ $net_balance >= 0 ? 'text-blue-800' : 'text-orange-800' }}">
            {{ $net_balance < 0 ? '-' : '' }}৳{{ number_format(abs($net_balance), 2) }}
        </div>
    </div>
</div>

{{-- Monthly Breakdown --}}
<div class="grid md:grid-cols-2 gap-6">
    {{-- Income by Month --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b bg-green-50">
            <h3 class="font-semibold text-green-800 text-sm">Income by Month</h3>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600">Month</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-600">Amount</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($incomeByMonth as $row)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-3 text-gray-700">{{ \Carbon\Carbon::parse($row->month.'-01')->format('M Y') }}</td>
                        <td class="px-6 py-3 text-right font-semibold text-green-700">৳{{ number_format($row->total, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="2" class="px-6 py-8 text-center text-gray-400 text-xs">No data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Expense by Month --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b bg-red-50">
            <h3 class="font-semibold text-red-800 text-sm">Expense by Month</h3>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600">Month</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-600">Amount</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($expenseByMonth as $row)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-3 text-gray-700">{{ \Carbon\Carbon::parse($row->month.'-01')->format('M Y') }}</td>
                        <td class="px-6 py-3 text-right font-semibold text-red-700">৳{{ number_format($row->total, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="2" class="px-6 py-8 text-center text-gray-400 text-xs">No data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
