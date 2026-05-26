@extends('layouts.app')

@section('title', 'Profile - Elite SACCO')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-800">My Profile</h2>
        <a href="{{ route('profile.edit') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-semibold">
            Edit Profile
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Basic Info -->
        <div class="md:col-span-2 bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Basic Information</h3>
            <div class="space-y-4">
                <div>
                    <p class="text-gray-600 text-sm">Full Name</p>
                    <p class="text-gray-800 font-semibold">{{ $user->name }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Email Address</p>
                    <p class="text-gray-800 font-semibold">{{ $user->email }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Phone Number</p>
                    <p class="text-gray-800 font-semibold">{{ $user->phone ?? 'Not set' }}</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">ID Number</p>
                    <p class="text-gray-800 font-semibold">{{ $user->id_number ?? 'Not set' }}</p>
                </div>
            </div>
        </div>

        <!-- Account Status -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Account Status</h3>
            <div class="space-y-4">
                <div>
                    <p class="text-gray-600 text-sm">Role</p>
                    <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold
                        @if($user->role === 'admin')
                            bg-red-100 text-red-800
                        @else
                            bg-blue-100 text-blue-800
                        @endif">
                        {{ ucfirst($user->role) }}
                    </span>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Status</p>
                    <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold
                        @if($user->status === 'active')
                            bg-green-100 text-green-800
                        @elseif($user->status === 'suspended')
                            bg-red-100 text-red-800
                        @else
                            bg-yellow-100 text-yellow-800
                        @endif">
                        {{ ucfirst($user->status) }}
                    </span>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Member Since</p>
                    <p class="text-gray-800 font-semibold">{{ $user->created_at->format('d M Y') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Info -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Additional Information</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="text-gray-600 text-sm">Date of Birth</p>
                <p class="text-gray-800 font-semibold">{{ $user->date_of_birth?->format('d M Y') ?? 'Not set' }}</p>
            </div>
            <div>
                <p class="text-gray-600 text-sm">Address</p>
                <p class="text-gray-800 font-semibold">{{ $user->address ?? 'Not set' }}</p>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Account Actions</h3>
        <div class="flex gap-4">
            <a href="{{ route('profile.change-password') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-semibold transition">
                <i class="fas fa-lock mr-2"></i> Change Password
            </a>
        </div>
    </div>
</div>
@endsection
