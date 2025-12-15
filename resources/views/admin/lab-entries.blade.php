@extends('layouts.app')

@section('title', 'Lab Entries')
@section('page-title', 'Lab Entries')
@section('page-description', 'List of student lab entries')

@section('sidebar')
<a href="{{ route('admin.dashboard') }}" class="sidebar-link flex items-center px-3 py-2 rounded mb-2">
    <i class="fas fa-th-large mr-2"></i> Dashboard
</a>
<a href="{{ route('admin.users.pending') }}" class="sidebar-link flex items-center px-3 py-2 rounded mb-2">
    <i class="fas fa-user-clock mr-2"></i> Pending Users
</a>
<a href="{{ route('admin.users.index') }}" class="sidebar-link flex items-center px-3 py-2 rounded mb-2">
    <i class="fas fa-users mr-2"></i> All Users
</a>
<a href="{{ route('admin.parts') }}" class="sidebar-link flex items-center px-3 py-2 rounded mb-2">
    <i class="fas fa-boxes mr-2"></i> Parts Management
</a>
<a href="{{ route('admin.statistics') }}" class="sidebar-link flex items-center px-3 py-2 rounded mb-2">
    <i class="fas fa-chart-bar mr-2"></i> Statistics
</a>
<a href="{{ route('admin.lab.entries') }}" class="sidebar-link active flex items-center px-3 py-2 rounded mb-2">
    <i class="fas fa-door-open mr-2"></i> Lab Entries
</a>
@endsection

@section('content')
<div class="container mx-auto p-4">
    <h2 class="text-xl font-bold mb-4">Lab Entries</h2>

    @if($entries->count() > 0)
    <table class="w-full border border-gray-300">
        <thead class="bg-gray-100">
            <tr>
                <th class="border px-3 py-2 text-left">Student Name</th>
                <th class="border px-3 py-2 text-left">Entry Time</th>
                <th class="border px-3 py-2 text-left">Exit Time</th>
            </tr>
        </thead>
        <tbody>
            @foreach($entries as $entry)
            <tr class="hover:bg-gray-50">
                <td class="border px-3 py-2">{{ $entry->user->name }}</td>
                <td class="border px-3 py-2">{{ $entry->entry_time->format('M d, Y H:i') }}</td>
                <td class="border px-3 py-2">
                    {{ $entry->exit_time ? $entry->exit_time->format('M d, Y H:i') : '-' }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $entries->links() }} <!-- Pagination -->
    </div>
    @else
    <p class="text-gray-500 mt-4">No lab entries found.</p>
    @endif
</div>
@endsection
