@extends('layouts.app')

@section('content')

{{-- Header --}}
<div class="mb-8">
    <h2 class="text-2xl font-semibold text-gray-800">Reports Dashboard</h2>
    <p class="text-sm text-gray-500">Overview of system statistics and recent activities</p>
</div>

{{-- Stats Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <p class="text-sm text-gray-500">Total Students</p>
        <p class="text-2xl font-bold text-blue-600 mt-2">
            {{ $totalStudents }}
        </p>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <p class="text-sm text-gray-500">Total Classes</p>
        <p class="text-2xl font-bold text-indigo-600 mt-2">
            {{ $totalClasses }}
        </p>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <p class="text-sm text-gray-500">Income Today</p>
        <p class="text-2xl font-bold text-green-600 mt-2">
            ${{ number_format($todayIncome,2) }}
        </p>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <p class="text-sm text-gray-500">Monthly Income</p>
        <p class="text-2xl font-bold text-yellow-600 mt-2">
            ${{ number_format($monthIncome,2) }}
        </p>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 sm:col-span-2 lg:col-span-4">
        <p class="text-sm text-gray-500">Total Income</p>
        <p class="text-3xl font-bold text-emerald-600 mt-2">
            ${{ number_format($totalIncome,2) }}
        </p>
    </div>

</div>

{{-- Latest Students --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-8">

    <div class="px-6 py-4 border-b border-gray-100">
        <h3 class="text-lg font-semibold text-gray-800">Latest Students</h3>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">

            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="py-3 px-6 text-left">#</th>
                    <th class="py-3 px-6 text-left">Student</th>
                    <th class="py-3 px-6 text-left">Phone</th>
                    <th class="py-3 px-6 text-left">Status</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100 text-gray-700">
                @forelse($latestStudents as $s)
                <tr class="hover:bg-gray-50 transition">
                    <td class="py-3 px-6">{{ $loop->iteration }}</td>

                    <td class="py-3 px-6">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold text-sm">
                                {{ strtoupper(substr($s->name,0,1)) }}
                            </div>
                            <span class="font-medium text-gray-800">
                                {{ $s->name }}
                            </span>
                        </div>
                    </td>

                    <td class="py-3 px-6">{{ $s->phone }}</td>

                    <td class="py-3 px-6">
                        <span class="px-3 py-1 text-xs font-semibold rounded-full
                            {{ $s->status == 'active' 
                                ? 'bg-green-100 text-green-700' 
                                : 'bg-red-100 text-red-700' }}">
                            {{ ucfirst($s->status) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-6 text-gray-500">
                        No recent students found.
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>
</div>

{{-- Latest Payments --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

    <div class="px-6 py-4 border-b border-gray-100">
        <h3 class="text-lg font-semibold text-gray-800">Latest Payments</h3>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">

            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="py-3 px-6 text-left">#</th>
                    <th class="py-3 px-6 text-left">Student</th>
                    <th class="py-3 px-6 text-left">Amount</th>
                    <th class="py-3 px-6 text-left">Date</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100 text-gray-700">
                @forelse($latestPayments as $p)
                <tr class="hover:bg-gray-50 transition">
                    <td class="py-3 px-6">{{ $loop->iteration }}</td>
                    <td class="py-3 px-6 font-medium text-gray-800">
                        {{ $p->student->name ?? 'N/A' }}
                    </td>
                    <td class="py-3 px-6 text-green-600 font-semibold">
                        ${{ number_format($p->amount,2) }}
                    </td>
                    <td class="py-3 px-6">
                        {{ $p->payment_date }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-6 text-gray-500">
                        No recent payments found.
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection
