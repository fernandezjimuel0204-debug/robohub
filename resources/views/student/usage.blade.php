@extends('layouts.app')

@section('title', 'My Usage History')
@section('page-title', 'My Usage History')
@section('page-description', 'View all borrowed and returned robotics parts')

@section('sidebar')
<a href="{{ route('student.dashboard') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg mb-2">
    <i class="fas fa-th-large mr-3"></i> Dashboard
</a>
<a href="{{ route('student.parts') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg mb-2">
    <i class="fas fa-box-open mr-3"></i> Available Parts
</a>
<a href="{{ route('student.usage') }}" class="sidebar-link active flex items-center px-4 py-3 rounded-lg mb-2">
    <i class="fas fa-history mr-3"></i> My Usage History
</a>
<a href="{{ route('profile.edit') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg mb-2">
    <i class="fas fa-user-cog mr-3"></i> Profile Settings
</a>
@endsection

@section('content')
<div class="space-y-6">

    {{-- Usage History Table --}}
    <div class="bg-white rounded-lg shadow-sm overflow-hidden border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-xl font-bold flex items-center text-gray-900">
                <i class="fas fa-history mr-2 text-gray-600"></i> My Usage History
            </h3>
        </div>

        @if($logs->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Part Code</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Part Name</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Quantity</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Borrowed At</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Returned At</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Duration</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @foreach($logs as $log)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="font-mono text-sm bg-gray-100 text-gray-800 px-3 py-1 rounded-full font-semibold">
                                {{ $log->roboticsPart->part_code }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-semibold text-gray-900">{{ $log->roboticsPart->name }}</div>
                            <div class="text-xs text-gray-500 mt-1">
                                <i class="fas fa-tag mr-1"></i>{{ $log->roboticsPart->category }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-lg font-bold text-gray-800">{{ $log->quantity_borrowed }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $log->borrowed_at->format('M d, Y') }}</div>
                            <div class="text-xs text-gray-500">{{ $log->borrowed_at->format('g:i A') }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($log->returned_at)
                            <div class="text-sm text-gray-900">{{ $log->returned_at->format('M d, Y') }}</div>
                            <div class="text-xs text-gray-500">{{ $log->returned_at->format('g:i A') }}</div>
                            @else
                            <span class="text-sm text-gray-400 italic">Not returned</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm text-gray-600">
                                <i class="fas fa-clock mr-1"></i>{{ $log->duration ?? '-' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">
                                {{ ucfirst($log->status) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-4 px-6">
            {{ $logs->links() }}
        </div>
        @else
        <div class="p-12 text-center">
            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-history text-5xl text-gray-300"></i>
            </div>
            <p class="text-gray-500 text-lg font-semibold mb-2">No usage history found</p>
            <p class="text-gray-400 text-sm mb-4">Borrow items from the lab to see your history</p>
            <a href="{{ route('student.parts') }}" class="inline-block bg-gray-200 text-gray-900 px-6 py-3 rounded-lg hover:bg-gray-300 transition font-semibold">
                <i class="fas fa-boxes mr-2"></i> Browse Available Parts
            </a>
        </div>
        @endif
    </div>

</div>
@endsection
