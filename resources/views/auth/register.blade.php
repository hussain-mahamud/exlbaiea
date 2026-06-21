@extends('layouts.auth')
@section('title', 'Join Society')

@section('content')
<div class="w-full max-w-2xl">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Join EXLBAIEA</h1>
        <p class="text-gray-500 text-sm mt-1">Fill in your details to apply for membership</p>
    </div>

    <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" x-data="{ payNow: false, step: 1 }" class="space-y-6">
        @csrf

        {{-- Step 1: Personal Info --}}
        <div>
            <h3 class="text-sm font-semibold text-[#1a5276] uppercase tracking-wide mb-4 flex items-center gap-2">
                <span class="bg-[#1a5276] text-white rounded-full w-6 h-6 flex items-center justify-center text-xs">1</span>
                Personal Information
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="w-full px-4 py-2.5 border @error('name') border-red-400 @else border-gray-300 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30 focus:border-[#1a5276]">
                    @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Address <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full px-4 py-2.5 border @error('email') border-red-400 @else border-gray-300 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30 focus:border-[#1a5276]">
                    @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone') }}"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30 focus:border-[#1a5276]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date of Birth</label>
                    <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30 focus:border-[#1a5276]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Profession</label>
                    <input type="text" name="profession" value="{{ old('profession') }}"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30 focus:border-[#1a5276]">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                    <textarea name="address" rows="2"
                              class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30 focus:border-[#1a5276]">{{ old('address') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">City</label>
                    <input type="text" name="city" value="{{ old('city') }}"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30 focus:border-[#1a5276]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Country</label>
                    <input type="text" name="country" value="{{ old('country', 'Bangladesh') }}"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30 focus:border-[#1a5276]">
                </div>
            </div>
        </div>

        <hr class="border-gray-200">

        {{-- Step 2: Society Info --}}
        <div>
            <h3 class="text-sm font-semibold text-[#1a5276] uppercase tracking-wide mb-4 flex items-center gap-2">
                <span class="bg-[#1a5276] text-white rounded-full w-6 h-6 flex items-center justify-center text-xs">2</span>
                Society Information
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Membership Type <span class="text-red-500">*</span></label>
                    <select name="membership_type" required
                            class="w-full px-4 py-2.5 border @error('membership_type') border-red-400 @else border-gray-300 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30 focus:border-[#1a5276]">
                        <option value="">-- Select Type --</option>
                        <option value="general" {{ old('membership_type') == 'general' ? 'selected' : '' }}>General Member</option>
                        <option value="lifetime" {{ old('membership_type') == 'lifetime' ? 'selected' : '' }}>Lifetime Member</option>
                        <option value="honorary" {{ old('membership_type') == 'honorary' ? 'selected' : '' }}>Honorary Member</option>
                    </select>
                    @error('membership_type')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Bird / Animal Interest</label>
                    <textarea name="bird_animal_interest" rows="2" placeholder="e.g. Parrots, Macaws, Exotic reptiles..."
                              class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30 focus:border-[#1a5276]">{{ old('bird_animal_interest') }}</textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Experience</label>
                    <textarea name="experience" rows="2" placeholder="Describe your experience..."
                              class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30 focus:border-[#1a5276]">{{ old('experience') }}</textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Notes / Additional Info</label>
                    <textarea name="notes" rows="2"
                              class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30 focus:border-[#1a5276]">{{ old('notes') }}</textarea>
                </div>
            </div>
        </div>

        <hr class="border-gray-200">

        {{-- Step 3: Documents --}}
        <div>
            <h3 class="text-sm font-semibold text-[#1a5276] uppercase tracking-wide mb-4 flex items-center gap-2">
                <span class="bg-[#1a5276] text-white rounded-full w-6 h-6 flex items-center justify-center text-xs">3</span>
                Documents
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Profile Photo</label>
                    <input type="file" name="profile_image" accept="image/*"
                           class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-[#1a5276]/10 file:text-[#1a5276] file:font-medium hover:file:bg-[#1a5276]/20">
                    @error('profile_image')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Identity Document (NID/Passport)</label>
                    <input type="file" name="identity_document" accept=".jpg,.jpeg,.png,.pdf"
                           class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-[#1a5276]/10 file:text-[#1a5276] file:font-medium hover:file:bg-[#1a5276]/20">
                    @error('identity_document')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <hr class="border-gray-200">

        {{-- Step 4: Account --}}
        <div>
            <h3 class="text-sm font-semibold text-[#1a5276] uppercase tracking-wide mb-4 flex items-center gap-2">
                <span class="bg-[#1a5276] text-white rounded-full w-6 h-6 flex items-center justify-center text-xs">4</span>
                Account Password
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div x-data="{ show: false }">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <input :type="show ? 'text' : 'password'" name="password" required minlength="8"
                               class="w-full px-4 py-2.5 pr-10 border @error('password') border-red-400 @else border-gray-300 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30 focus:border-[#1a5276]">
                        <button type="button" @click="show=!show" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400">
                            <i :class="show ? 'fas fa-eye-slash' : 'fas fa-eye'" class="text-sm"></i>
                        </button>
                    </div>
                    @error('password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div x-data="{ show: false }">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <input :type="show ? 'text' : 'password'" name="password_confirmation" required
                               class="w-full px-4 py-2.5 pr-10 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30 focus:border-[#1a5276]">
                        <button type="button" @click="show=!show" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400">
                            <i :class="show ? 'fas fa-eye-slash' : 'fas fa-eye'" class="text-sm"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <hr class="border-gray-200">

        {{-- Optional Payment --}}
        <div>
            <label class="flex items-center gap-3 cursor-pointer">
                <input type="checkbox" x-model="payNow" name="pay_now" value="1" class="w-4 h-4 text-[#1a5276] rounded">
                <span class="text-sm font-medium text-gray-700">Submit payment details now (optional — you can also do this after login)</span>
            </label>

            <div x-show="payNow" x-collapse class="mt-4 p-4 bg-yellow-50 border border-yellow-200 rounded-lg space-y-4">
                <h3 class="text-sm font-semibold text-yellow-800 flex items-center gap-2">
                    <i class="fas fa-credit-card"></i> Payment Details
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Amount (BDT)</label>
                        <input type="number" name="amount" value="{{ old('amount') }}" min="1" step="0.01"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-[#1a5276]">
                        @error('amount')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Payment Method</label>
                        <select name="payment_method" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-[#1a5276]">
                            <option value="">-- Select --</option>
                            <option value="bank_transfer">Bank Transfer</option>
                            <option value="mobile_banking">Mobile Banking (bKash/Nagad)</option>
                            <option value="cash">Cash</option>
                            <option value="cheque">Cheque</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Transaction ID</label>
                        <input type="text" name="transaction_id" value="{{ old('transaction_id') }}"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-[#1a5276]">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Payment Date</label>
                        <input type="date" name="payment_date" value="{{ old('payment_date', date('Y-m-d')) }}"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-[#1a5276]">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Payment Proof (screenshot/receipt)</label>
                        <input type="file" name="payment_proof" accept=".jpg,.jpeg,.png,.pdf"
                               class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-yellow-100 file:text-yellow-800 file:font-medium">
                    </div>
                </div>
            </div>
        </div>

        <button type="submit"
                class="w-full py-3 bg-[#d4ac0d] text-[#0e2f44] font-bold text-sm rounded-lg hover:bg-[#b7950b] transition">
            <i class="fas fa-paper-plane mr-2"></i>Submit Membership Application
        </button>

        <p class="text-center text-xs text-gray-400">
            After submission, your application will be reviewed by our admin team. You'll be notified by email.
        </p>
    </form>

    <p class="mt-4 text-center text-sm text-gray-500">
        Already a member?
        <a href="{{ route('login') }}" class="text-[#1a5276] font-medium hover:underline">Sign in</a>
    </p>
</div>
@endsection
