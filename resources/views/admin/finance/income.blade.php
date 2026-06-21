@extends('layouts.admin')
@section('title', 'Income')
@section('page-title', 'Income Records')

@section('content')
<div x-data="{ showForm: false, editRecord: null }" class="space-y-6">

    {{-- Filter + Add --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <div class="flex flex-wrap items-end gap-4">
            <form method="GET" action="{{ route('admin.finance.income') }}" class="flex flex-wrap items-end gap-3 flex-1">
                <div>
                    <label class="block text-xs text-gray-500 mb-1">From</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30">
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">To</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30">
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Category</label>
                    <select name="category_id" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-lg hover:bg-gray-200 transition">Filter</button>
                @if(request()->hasAny(['date_from','date_to','category_id']))
                    <a href="{{ route('admin.finance.income') }}" class="px-4 py-2 text-gray-500 text-sm hover:text-gray-700">Clear</a>
                @endif
            </form>
            <button @click="showForm = !showForm" class="px-4 py-2 bg-[#1a5276] text-white text-sm font-semibold rounded-lg hover:bg-[#154360] transition shrink-0">
                <i class="fas fa-plus mr-1"></i>Add Income
            </button>
        </div>
    </div>

    {{-- Add Income Form --}}
    <div x-show="showForm" x-cloak x-transition class="bg-green-50 border border-green-200 rounded-xl p-6">
        <h3 class="font-semibold text-gray-800 mb-4">Add Income Record</h3>
        <form action="{{ route('admin.finance.income.store') }}" method="POST" enctype="multipart/form-data" class="grid md:grid-cols-3 gap-4">
            @csrf
            <div>
                <label class="block text-xs text-gray-600 mb-1">Category <span class="text-red-500">*</span></label>
                <select name="category_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30 bg-white">
                    <option value="">Select category</option>
                    @foreach($categories as $cat)<option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>@endforeach
                </select>
                @error('category_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs text-gray-600 mb-1">Amount (৳) <span class="text-red-500">*</span></label>
                <input type="number" name="amount" value="{{ old('amount') }}" step="0.01" min="0.01" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30 bg-white">
                @error('amount')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs text-gray-600 mb-1">Date <span class="text-red-500">*</span></label>
                <input type="date" name="date" value="{{ old('date', today()->format('Y-m-d')) }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30 bg-white">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs text-gray-600 mb-1">Description</label>
                <input type="text" name="description" value="{{ old('description') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30 bg-white">
            </div>
            <div>
                <label class="block text-xs text-gray-600 mb-1">Attachment</label>
                <input type="file" name="attachment" accept=".pdf,.jpg,.jpeg,.png" class="w-full text-xs text-gray-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-white file:text-[#1a5276] file:text-xs hover:file:bg-gray-50">
            </div>
            <div class="md:col-span-3 flex gap-3">
                <button type="submit" class="px-5 py-2 bg-green-600 text-white text-sm font-semibold rounded-lg hover:bg-green-700 transition"><i class="fas fa-save mr-2"></i>Save</button>
                <button type="button" @click="showForm=false" class="px-5 py-2 border border-gray-300 text-gray-600 text-sm rounded-lg hover:bg-gray-50 transition">Cancel</button>
            </div>
        </form>
    </div>

    {{-- Summary --}}
    <div class="bg-green-50 border border-green-200 rounded-xl p-4 flex items-center justify-between">
        <span class="text-sm text-green-700 font-medium">Total Income (filtered)</span>
        <span class="text-xl font-extrabold text-green-800">৳{{ number_format($totalIncome, 2) }}</span>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Category</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Description</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-600 uppercase">Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Attachment</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($records as $record)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-gray-600">{{ $record->date->format('d M Y') }}</td>
                            <td class="px-6 py-4 text-gray-700">{{ $record->category->name ?? '-' }}</td>
                            <td class="px-6 py-4 text-gray-600 max-w-xs truncate">{{ $record->description ?? '-' }}</td>
                            <td class="px-6 py-4 text-right font-semibold text-green-700">৳{{ number_format($record->amount, 2) }}</td>
                            <td class="px-6 py-4">
                                @if($record->attachment)
                                    <a href="{{ asset('storage/'.$record->attachment) }}" target="_blank" class="text-[#1a5276] text-xs hover:underline"><i class="fas fa-paperclip mr-1"></i>File</a>
                                @else
                                    <span class="text-gray-300 text-xs">—</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <form action="{{ route('admin.finance.income.destroy', $record) }}" method="POST" onsubmit="return confirm('Delete this record?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 bg-red-100 text-red-700 text-xs rounded hover:bg-red-200 transition"><i class="fas fa-trash mr-1"></i>Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-12 text-center text-gray-400"><i class="fas fa-coins text-3xl mb-2 block"></i>No income records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t">{{ $records->links() }}</div>
    </div>
</div>
@endsection
