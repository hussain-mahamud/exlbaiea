@extends('layouts.admin')
@section('title', 'Approval History')
@section('page-title', 'Membership Approval History')

@section('content')
<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Member</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Decision</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Approved By</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Remarks</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($approvals as $approval)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-medium text-gray-800">{{ $approval->member->name ?? '-' }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $approval->member->email ?? '-' }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $approval->status === 'approved' ? 'bg-green-100 text-green-700' : ($approval->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                                {{ ucfirst($approval->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-600">{{ $approval->approver->name ?? '-' }}</td>
                        <td class="px-6 py-4 text-gray-500 text-xs max-w-xs">{{ $approval->remarks ?? '-' }}</td>
                        <td class="px-6 py-4 text-gray-500 text-xs">{{ $approval->created_at->format('d M Y, h:i A') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-12 text-center text-gray-400"><i class="fas fa-history text-3xl mb-2 block"></i>No approval history yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t">{{ $approvals->links() }}</div>
</div>
@endsection
