@extends('layouts.app')

@section('title', 'Members Savings Report - Elite SACCO')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-6 sm:py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header with Search and Export -->
        <div class="mb-6 sm:mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-2">Members Savings Report</h2>
            </div>
            <div class="flex flex-col sm:flex-row gap-2">
                <input type="text" id="searchInput" placeholder="Search member..." class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-600 focus:border-transparent">
                <a href="{{ route('admin.reports.members-savings', ['export' => 'csv']) }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-semibold flex items-center justify-center gap-2 text-sm whitespace-nowrap">
                    <i class="fas fa-download"></i> Export
                </a>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 lg:gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6">
                <p class="text-gray-600 text-xs sm:text-sm font-semibold">Total Members</p>
                <p class="text-2xl sm:text-3xl font-bold text-blue-600 mt-2">{{ $totalMembers }}</p>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6">
                <p class="text-gray-600 text-xs sm:text-sm font-semibold">Active Savers</p>
                <p class="text-2xl sm:text-3xl font-bold text-green-600 mt-2">{{ $activeSavers }}</p>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6">
                <p class="text-gray-600 text-xs sm:text-sm font-semibold">Total Savings</p>
                <p class="text-2xl sm:text-3xl font-bold text-purple-600 mt-2">UGX {{ number_format($totalSavings, 0) }}</p>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6">
                <p class="text-gray-600 text-xs sm:text-sm font-semibold">Average Savings</p>
                <p class="text-2xl sm:text-3xl font-bold text-indigo-600 mt-2">UGX {{ number_format($averageSavings, 0) }}</p>
            </div>
        </div>

        <!-- Members Savings Table/Cards -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-4 sm:px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg sm:text-xl font-bold text-gray-800">All Members Savings</h3>
            </div>

            <!-- Desktop View -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full" id="savingsTable">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 cursor-pointer" onclick="sortTable('member')">Member Name</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 cursor-pointer" onclick="sortTable('phone')">Phone</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-700 cursor-pointer" onclick="sortTable('approved')">Approved Savings</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-700 cursor-pointer" onclick="sortTable('pending')">Pending Savings</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-700 cursor-pointer" onclick="sortTable('total')">Total Savings</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-gray-700">Savings Count</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-gray-700">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($paginatedMembers as $member)
                            <tr class="border-b hover:bg-gray-50 transition member-row" data-member="{{ strtolower($member['name']) }}">
                                <td class="px-6 py-4 font-semibold text-gray-800 text-sm">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-purple-500 flex items-center justify-center text-white font-bold text-sm">
                                            {{ substr($member['name'], 0, 1) }}
                                        </div>
                                        {{ $member['name'] }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-gray-600 text-sm">{{ $member['email'] }}</td>
                                <td class="px-6 py-4 text-gray-600 text-sm">{{ $member['phone'] }}</td>
                                <td class="px-6 py-4 text-right font-semibold text-green-600 text-sm">UGX {{ number_format($member['approved_savings'], 0) }}</td>
                                <td class="px-6 py-4 text-right font-semibold text-yellow-600 text-sm">UGX {{ number_format($member['pending_savings'], 0) }}</td>
                                <td class="px-6 py-4 text-right font-semibold text-blue-600 text-sm">UGX {{ number_format($member['total_savings'], 0) }}</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-block bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs font-semibold">
                                        {{ $member['savings_count'] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('admin.analytics.member', $member['id']) }}" class="text-blue-600 hover:text-blue-800 font-semibold text-sm">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center text-gray-400">
                                    <i class="fas fa-inbox text-4xl mb-4 block opacity-50"></i>
                                    <p class="text-sm">No savings records found</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile View -->
            <div class="md:hidden divide-y divide-gray-200">
                @forelse($paginatedMembers as $member)
                    <div class="p-4 sm:p-6 member-row" data-member="{{ strtolower($member['name']) }}">
                        <!-- Member Header -->
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-purple-500 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                                {{ substr($member['name'], 0, 1) }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-gray-800 font-semibold text-sm">{{ $member['name'] }}</p>
                                <p class="text-gray-600 text-xs truncate">{{ $member['email'] }}</p>
                            </div>
                        </div>

                        <!-- Contact Details -->
                        @if($member['phone'])
                            <div class="mb-3 pb-3 border-b border-gray-200">
                                <p class="text-gray-600 text-xs font-semibold">Phone</p>
                                <p class="text-gray-800 text-xs mt-1">{{ $member['phone'] }}</p>
                            </div>
                        @endif

                        <!-- Savings Grid -->
                        <div class="grid grid-cols-2 gap-3 mb-4">
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Approved</p>
                                <p class="text-green-600 font-bold text-xs mt-1">UGX {{ number_format($member['approved_savings'], 0) }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Pending</p>
                                <p class="text-yellow-600 font-bold text-xs mt-1">UGX {{ number_format($member['pending_savings'], 0) }}</p>
                            </div>
                        </div>

                        <!-- Total Savings -->
                        <div class="mb-4 pb-4 border-b border-gray-200">
                            <p class="text-gray-600 text-xs font-semibold">Total Savings</p>
                            <p class="text-blue-600 font-bold text-sm mt-1">UGX {{ number_format($member['total_savings'], 0) }}</p>
                        </div>

                        <!-- Savings Count and Action -->
                        <div class="flex items-center justify-between">
                            <span class="inline-block bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-semibold">
                                {{ $member['savings_count'] }} deposit{{ $member['savings_count'] !== 1 ? 's' : '' }}
                            </span>
                            <a href="{{ route('admin.analytics.member', $member['id']) }}" class="text-blue-600 hover:text-blue-800 font-semibold text-sm">
                                <i class="fas fa-eye"></i> View
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center">
                        <i class="fas fa-inbox text-4xl mb-4 block text-gray-300"></i>
                        <p class="text-gray-600 text-sm">No savings records found</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $paginatedMembers->links() }}
        </div>
    </div>
</div>

<script>
function sortTable(column) {
    const table = document.getElementById('savingsTable');
    const rows = Array.from(table.querySelectorAll('tbody tr'));
    
    rows.sort((a, b) => {
        let aValue, bValue;
        
        if (column === 'member') {
            aValue = a.cells[0].textContent.trim().toLowerCase();
            bValue = b.cells[0].textContent.trim().toLowerCase();
        } else if (column === 'phone') {
            aValue = a.cells[2].textContent.trim();
            bValue = b.cells[2].textContent.trim();
        } else if (column === 'approved') {
            aValue = parseFloat(a.cells[3].textContent.replace(/\D/g, ''));
            bValue = parseFloat(b.cells[3].textContent.replace(/\D/g, ''));
        } else if (column === 'pending') {
            aValue = parseFloat(a.cells[4].textContent.replace(/\D/g, ''));
            bValue = parseFloat(b.cells[4].textContent.replace(/\D/g, ''));
        } else if (column === 'total') {
            aValue = parseFloat(a.cells[5].textContent.replace(/\D/g, ''));
            bValue = parseFloat(b.cells[5].textContent.replace(/\D/g, ''));
        }
        
        if (typeof aValue === 'number') {
            return bValue - aValue;
        }
        return aValue.localeCompare(bValue);
    });
    
    rows.forEach(row => table.querySelector('tbody').appendChild(row));
}

document.getElementById('searchInput').addEventListener('keyup', function() {
    const searchTerm = this.value.toLowerCase();
    document.querySelectorAll('.member-row').forEach(row => {
        const memberName = row.getAttribute('data-member');
        row.style.display = memberName.includes(searchTerm) ? '' : 'none';
    });
});
</script>
@endsection
