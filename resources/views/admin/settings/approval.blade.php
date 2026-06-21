@extends('layouts.admin')
@section('title', 'Approval Settings')
@section('page-title', 'Approval Settings')

@section('content')
<div class="max-w-2xl">
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-6 text-sm text-blue-800">
        <i class="fas fa-info-circle mr-2"></i>
        Configure who approves new membership applications and how many levels of approval are required.
    </div>

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <form action="{{ route('admin.settings.approval.update') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-3">Approval Levels</label>
                <div class="grid grid-cols-2 gap-4">
                    <label class="flex items-center gap-3 p-4 border-2 rounded-xl cursor-pointer {{ ($setting?->approval_levels ?? 1) == 1 ? 'border-[#1a5276] bg-blue-50' : 'border-gray-200' }}">
                        <input type="radio" name="approval_levels" value="1" {{ ($setting?->approval_levels ?? 1) == 1 ? 'checked' : '' }}
                               class="text-[#1a5276]">
                        <div>
                            <div class="font-semibold text-sm text-gray-800">1 Level</div>
                            <div class="text-xs text-gray-500">Registration → Approver → Active</div>
                        </div>
                    </label>
                    <label class="flex items-center gap-3 p-4 border-2 rounded-xl cursor-pointer {{ ($setting?->approval_levels ?? 1) == 2 ? 'border-[#1a5276] bg-blue-50' : 'border-gray-200' }}">
                        <input type="radio" name="approval_levels" value="2" {{ ($setting?->approval_levels ?? 1) == 2 ? 'checked' : '' }}
                               class="text-[#1a5276]">
                        <div>
                            <div class="font-semibold text-sm text-gray-800">2 Levels</div>
                            <div class="text-xs text-gray-500">Registration → Level 1 → Level 2 → Active</div>
                        </div>
                    </label>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">First Approver (Level 1)</label>
                <p class="text-xs text-gray-500 mb-2">This person will receive new membership applications for review.</p>
                <select name="first_approver_id"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30 focus:border-[#1a5276]">
                    <option value="">-- None (Auto-approve on admin action) --</option>
                    @foreach($admins as $admin)
                        <option value="{{ $admin->id }}" {{ $setting?->first_approver_id == $admin->id ? 'selected' : '' }}>
                            {{ $admin->name }} ({{ ucfirst(str_replace('_', ' ', $admin->role)) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div id="second_approver_row" {{ ($setting?->approval_levels ?? 1) == 1 ? 'style=display:none' : '' }}>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Second Approver (Level 2)</label>
                <p class="text-xs text-gray-500 mb-2">Required when approval level is set to 2.</p>
                <select name="second_approver_id"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30 focus:border-[#1a5276]">
                    <option value="">-- None --</option>
                    @foreach($admins as $admin)
                        <option value="{{ $admin->id }}" {{ $setting?->second_approver_id == $admin->id ? 'selected' : '' }}>
                            {{ $admin->name }} ({{ ucfirst(str_replace('_', ' ', $admin->role)) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit"
                    class="px-6 py-2.5 bg-[#1a5276] text-white text-sm font-semibold rounded-lg hover:bg-[#154360] transition">
                <i class="fas fa-save mr-2"></i>Save Approval Settings
            </button>
        </form>
    </div>
</div>

<script>
    document.querySelectorAll('input[name="approval_levels"]').forEach(function(el) {
        el.addEventListener('change', function() {
            document.getElementById('second_approver_row').style.display = this.value == '2' ? '' : 'none';
        });
    });
</script>
@endsection
