@extends('layouts.app')

@section('title', 'Savings History - Elite SACCO')

@section('content')
<div class="space-y-6">
    <h2 class="text-2xl font-bold text-gray-800">Savings History</h2>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="px-6 py-3 text-left text-gray-700 font-semibold">Year</th>
                    <th class="px-6 py-3 text-left text-gray-700 font-semibold">Week</th>
                    <th class="px-6 py-3 text-left text-gray-700 font-semibold">Amount</th>
                    <th class="px-6 py-3 text-left text-gray-700 font-semibold">Status</th>
                    <th class="px-6 py-3 text-left text-gray-700 font-semibold">Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($savings as $saving)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-6 py-4 font-semibold text-gray-800">{{ $saving->savings_year }}</td>
                        <td class="px-6 py-4">Week {{ $saving->week_number }}</td>
                        <td class="px-6 py-4 font-semibold text-gray-800">UGX {{ number_format($saving->amount, 0) }}</td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-sm font-semibold
                                @if($saving->status === 'approved')
                                    bg-green-100 text-green-800
                                @elseif($saving->status === 'rejected')
                                    bg-red-100 text-red-800
                                @else
                                    bg-yellow-100 text-yellow-800
                                @endif">
                                {{ ucfirst($saving->status) }}
                            </span>
                            @if($saving->rejection_reason)
                                <p class="text-xs text-red-600 mt-1">Reason: {{ $saving->rejection_reason }}</p>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-600">{{ $saving->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-inbox text-4xl mb-2 block text-gray-300"></i>
                            No savings history found
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $savings->links() }}
</div>
@endsection
