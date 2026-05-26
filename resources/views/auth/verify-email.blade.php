@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <div>
            <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                Verify Email
            </h2>
            <p class="mt-2 text-center text-sm text-gray-600">
                Please verify your email address
            </p>
        </div>

        <div class="rounded-md bg-blue-50 p-4">
            <p class="text-sm text-blue-700">
                A verification link has been sent to your email address. Please check your email and click the link to verify.
            </p>
        </div>

        <form action="{{ route('verification.send') }}" method="POST">
            @csrf
            <button type="submit"
                class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Resend Verification Email
            </button>
        </form>
    </div>
</div>
@endsection
