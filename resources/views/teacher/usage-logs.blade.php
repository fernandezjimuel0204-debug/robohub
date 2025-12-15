@extends('layouts.app')

@section('title', 'Usage Logs')
@section('page-title', 'Usage Logs')
@section('page-description', 'Track part borrowing history')

@section('sidebar')
<a href="{{ route('teacher.dashboard') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg mb-2">
    <i class="fas fa-th-large mr-3"></i> Dashboard
</a>
<a href="{{ route('teacher.parts') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg mb-2">
    <i class="fas fa-boxes mr-3"></i> All Parts
</a>
<a href="{{ route('teacher.usage.logs') }}" class="sidebar-link active flex items-center px-4 py-3 rounded-lg mb-2">
    <i class="fas fa-clipboard-list mr-3"></i> Usage Logs
</a>
<a href="{{ route('teacher.students') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg mb-2">
    <i class="fas fa-users mr-3"></i> Students
</a>
<a href="{{ route('profile.edit') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg mb-2">
    <i class="fas fa-user-cog mr-3"></i> Profile
</a>
@endsection

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h3 class="text-xl font-bold mb-4 flex items-center">
        <i class="fas fa-clipboard-list mr-2 text-green-600"></i> Usage Logs
    </h3>

    @if($logs->count() > 0)
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Part</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Borrowed By</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Borrowed At</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Returned At</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @foreach($logs as $log)
            <tr>
                <td class="px-6 py-4">{{ $log->roboticsPart->name }}</td>
                <td class="px-6 py-4">{{ $log->user->name }}</td>
                <td class="px-6 py-4 capitalize">{{ $log->status }}</td>
                <td class="px-6 py-4">{{ $log->borrowed_at->format('M d, Y g:i A') }}</td>
                <td class="px-6 py-4">{{ $log->returned_at ? $log->returned_at->format('M d, Y g:i A') : '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $logs->links() }}
    </div>
    @else
    <p class="text-gray-500">No usage logs available.</p>
    @endif
</div>
@endsection
