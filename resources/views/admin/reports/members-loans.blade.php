@extends('layouts.app')

@section('title', 'Members Loans Report - Elite SACCO')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-6 sm:py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header with Search and Export -->
        <div class="mb-6 sm:mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-2">Members Loans Report</h2>
            </div>
            <div class="flex flex-col sm:flex-row gap-2">
                <input type="text" id="searchInput" placeholder="Search member..." class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-600 focus:border-transparent">
                <button onclick="exportToCSV()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-semibold flex items-center justify-center gap-2 text-sm whitespace-nowrap">
                    <i class="fas fa-download"></i> Export
                </button>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 lg:gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6">
                <p class="text-gray-600 text-xs sm:text-sm font-semibold">Total Members</p>
                <p class="text-2xl sm:text-3xl font-bold text-blue-600 mt-2">{{ $totalMembers }}</p>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6">
                <p class="text-gray-600 text-xs sm:text-sm font-semibold">Members with Loans</p>
                <p class="text-2xl sm:text-3xl font-bold text-red-600 mt-2">{{ $membersWithLoans }}</p>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6">
                <p class="text-gray-600 text-xs sm:text-sm font-semibold">Total Loan Amount</p>
                <p class="text-2xl sm:text-3xl font-bold text-purple-600 mt-2">UGX {{ number_format($totalLoanAmount, 0) }}</p>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6">
                <p class="text-gray-600 text-xs sm:text-sm font-semibold">Total Outstanding</p>
                <p class="text-2xl sm:text-3xl font-bold text-yellow-600 mt-2">UGX {{ number_format($totalOutstanding, 0) }}</p>
            </div>
        </div>

        <!-- Members Loans Table/Cards -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-4 sm:px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg sm:text-xl font-bold text-gray-800">All Members Loans</h3>
            </div>

            <!-- Desktop View -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full" id="loansTable">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 cursor-pointer" onclick="sortTable('member')">Member Name</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Phone</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-700 cursor-pointer" onclick="sortTable('principal')">Principal</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-700 cursor-pointer" onclick="sortTable('total')">Total Loan</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-700 cursor-pointer" onclick="sortTable('paid')">Amount Paid</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-700 cursor-pointer" onclick="sortTable('outstanding')">Outstanding</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-gray-700">Loan Count</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-gray-700">Status</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-gray-700">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($membersLoans as $member)
                            <tr class="border-b hover:bg-gray-50 transition member-row" data-member="{{ strtolower($member['name']) }}">
                                <td class="px-6 py-4 font-semibold text-gray-800 text-sm">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-gradient-to-r from-red-500 to-pink-500 flex items-center justify-center text-white font-bold text-sm">
                                            {{ substr($member['name'], 0, 1) }}
                                        </div>
                                        {{ $member['name'] }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-gray-600 text-sm">{{ $member['email'] }}</td>
                                <td class="px-6 py-4 text-gray-600 text-sm">{{ $member['phone'] }}</td>
                                <td class="px-6 py-4 text-right font-semibold text-gray-800 text-sm">UGX {{ number_format($member['principal_amount'], 0) }}</td>
                                <td class="px-6 py-4 text-right font-semibold text-blue-600 text-sm">UGX {{ number_format($member['total_loan'], 0) }}</td>
                                <td class="px-6 py-4 text-right font-semibold text-green-600 text-sm">UGX {{ number_format($member['amount_paid'], 0) }}</td>
                                <td class="px-6 py-4 text-right font-semibold text-red-600 text-sm">UGX {{ number_format($member['outstanding'], 0) }}</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-block bg-red-100 text-red-800 px-3 py-1 rounded-full text-xs font-semibold">
                                        {{ $member['loan_count'] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($member['outstanding'] > 0)
                                        <span class="inline-block bg-red-100 text-red-800 px-3 py-1 rounded-full text-xs font-semibold">Active</span>
                                    @else
                                        <span class="inline-block bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-semibold">Completed</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('admin.analytics.member', $member['id']) }}" class="text-blue-600 hover:text-blue-800 font-semibold text-sm">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="px-6 py-12 text-center text-gray-400">
                                    <i class="fas fa-inbox text-4xl mb-4 block opacity-50"></i>
                                    <p class="text-sm">No loan records found</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile View -->
            <div class="md:hidden divide-y divide-gray-200">
                @forelse($membersLoans as $member)
                    <div class="p-4 sm:p-6 member-row" data-member="{{ strtolower($member['name']) }}">
                        <!-- Member Header -->
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-red-500 to-pink-500 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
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

                        <!-- Principal and Total Grid -->
                        <div class="grid grid-cols-2 gap-3 mb-4">
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Principal</p>
                                <p class="text-gray-800 font-bold text-xs mt-1">UGX {{ number_format($member['principal_amount'], 0) }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Total Loan</p>
                                <p class="text-blue-600 font-bold text-xs mt-1">UGX {{ number_format($member['total_loan'], 0) }}</p>
                            </div>
                        </div>

                        <!-- Paid and Outstanding Grid -->
                        <div class="grid grid-cols-2 gap-3 mb-4">
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Amount Paid</p>
                                <p class="text-green-600 font-bold text-xs mt-1">UGX {{ number_format($member['amount_paid'], 0) }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Outstanding</p>
                                <p class="text-red-600 font-bold text-xs mt-1">UGX {{ number_format($member['outstanding'], 0) }}</p>
                            </div>
                        </div>

                        <!-- Loan Count and Status -->
                        <div class="mb-4 pb-4 border-b border-gray-200 flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Loan Count</p>
                                <span class="inline-block bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-semibold mt-1">
                                    {{ $member['loan_count'] }}
                                </span>
                            </div>
                            <div class="text-right">
                                <p class="text-gray-600 text-xs font-semibold">Status</p>
                                @if($member['outstanding'] > 0)
                                    <span class="inline-block bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-semibold mt-1">Active</span>
                                @else
                                    <span class="inline-block bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold mt-1">Completed</span>
                                @endif
                            </div>
                        </div>

                        <!-- Action Button -->
                        <a href="{{ route('admin.analytics.member', $member['id']) }}" class="w-full text-center text-blue-600 hover:text-blue-800 font-semibold text-sm py-2 bg-blue-50 rounded-lg">
                            <i class="fas fa-eye"></i> View Details
                        </a>
                    </div>
                @empty
                    <div class="p-8 text-center">
                        <i class="fas fa-inbox text-4xl mb-4 block text-gray-300"></i>
                        <p class="text-gray-600 text-sm">No loan records found</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $membersLoans->links() }}
        </div>
    </div>
</div>

<script>
function sortTable(column) {
    const table = document.getElementById('loansTable');
    const rows = Array.from(table.querySelectorAll('tbody tr'));
    
    rows.sort((a, b) => {
        let aValue, bValue;
        
        if (column === 'member') {
            aValue = a.cells[0].textContent.trim().toLowerCase();
            bValue = b.cells[0].textContent.trim().toLowerCase();
        } else if (column === 'principal') {
            aValue = parseFloat(a.cells[3].textContent.replace(/\D/g, ''));
            bValue = parseFloat(b.cells[3].textContent.replace(/\D/g, ''));
        } else if (column === 'total') {
            aValue = parseFloat(a.cells[4].textContent.replace(/\D/g, ''));
            bValue = parseFloat(b.cells[4].textContent.replace(/\D/g, ''));
        } else if (column === 'paid') {
            aValue = parseFloat(a.cells[5].textContent.replace(/\D/g, ''));
            bValue = parseFloat(b.cells[5].textContent.replace(/\D/g, ''));
        } else if (column === 'outstanding') {
            aValue = parseFloat(a.cells[6].textContent.replace(/\D/g, ''));
            bValue = parseFloat(b.cells[6].textContent.replace(/\D/g, ''));
        }
        
        if (typeof aValue === 'number') {
            return bValue - aValue;
        }
        return aValue.localeCompare(bValue);
    });
    
    rows.forEach(row => table.querySelector('tbody').appendChild(row));
}

function exportToCSV() {
    const table = document.getElementById('loansTable');
    let csv = [];
    
    const headers = ['Member Name', 'Email', 'Phone', 'Principal (UGX)', 'Total Loan (UGX)', 'Amount Paid (UGX)', 'Outstanding (UGX)', 'Loan Count', 'Status'];
    csv.push(headers.join(','));
    
    table.querySelectorAll('tbody tr').forEach(row => {
        const cols = [];
        cols.push('"' + row.cells[0].textContent.trim() + '"');
        cols.push('"' + row.cells[1].textContent.trim() + '"');
        cols.push('"' + row.cells[2].textContent.trim() + '"');
        cols.push(row.cells[3].textContent.replace(/\D/g, ''));
        cols.push(row.cells[4].textContent.replace(/\D/g, ''));
        cols.push(row.cells[5].textContent.replace(/\D/g, ''));
        cols.push(row.cells[6].textContent.replace(/\D/g, ''));
        cols.push(row.cells[7].textContent.trim());
        cols.push(row.cells[8].textContent.trim());
        csv.push(cols.join(','));
    });
    
    const csvContent = csv.join('\n');
    const link = document.createElement('a');
    link.href = 'data:text/csv;charset=utf-8,' + encodeURIComponent(csvContent);
    link.download = 'members-loans-' + new Date().toISOString().split('T')[0] + '.csv';
    link.click();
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
