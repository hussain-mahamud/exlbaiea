@extends('layouts.admin')
@section('title', 'View Message')
@section('page-title', 'Message Detail')

@section('content')
<div class="max-w-2xl">
    <div class="mb-4">
        <a href="{{ route('admin.messages.index') }}" class="text-sm text-gray-500 hover:text-[#1a5276]"><i class="fas fa-arrow-left mr-1"></i>Back to Messages</a>
    </div>

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-8">
        <div class="grid md:grid-cols-2 gap-4 mb-6 pb-6 border-b">
            <div>
                <p class="text-xs text-gray-400 mb-1">From</p>
                <p class="font-semibold text-gray-800">{{ $message->name }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-1">Email</p>
                <a href="mailto:{{ $message->email }}" class="text-[#1a5276] hover:underline">{{ $message->email }}</a>
            </div>
            @if($message->phone)
            <div>
                <p class="text-xs text-gray-400 mb-1">Phone</p>
                <p class="text-gray-700">{{ $message->phone }}</p>
            </div>
            @endif
            <div>
                <p class="text-xs text-gray-400 mb-1">Received</p>
                <p class="text-gray-700">{{ $message->created_at->format('d M Y, h:i A') }}</p>
            </div>
        </div>

        @if($message->subject)
            <div class="mb-4">
                <p class="text-xs text-gray-400 mb-1">Subject</p>
                <p class="font-semibold text-gray-800">{{ $message->subject }}</p>
            </div>
        @endif

        <div>
            <p class="text-xs text-gray-400 mb-2">Message</p>
            <div class="bg-gray-50 rounded-lg p-4 text-gray-700 text-sm leading-relaxed whitespace-pre-wrap">{{ $message->message }}</div>
        </div>

        <div class="mt-8 flex items-center gap-3">
            <a href="mailto:{{ $message->email }}" class="px-5 py-2.5 bg-[#1a5276] text-white text-sm font-semibold rounded-lg hover:bg-[#154360] transition"><i class="fas fa-reply mr-2"></i>Reply via Email</a>
            <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" onsubmit="return confirm('Delete this message?')">
                @csrf @method('DELETE')
                <button type="submit" class="px-5 py-2.5 bg-red-100 text-red-700 text-sm font-semibold rounded-lg hover:bg-red-200 transition"><i class="fas fa-trash mr-2"></i>Delete</button>
            </form>
        </div>
    </div>
</div>
@endsection
