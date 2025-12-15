@extends('layouts.app')

@section('title', 'Statistics')
@section('page-title', 'Statistics')
@section('page-description', 'Usage and activity statistics')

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
<a href="{{ route('admin.statistics') }}" class="sidebar-link active flex items-center px-3 py-2 rounded mb-2">
    <i class="fas fa-chart-bar mr-2"></i> Statistics
</a>
@endsection

@section('content')
<div class="container mx-auto p-4">
    <h2 class="text-xl font-bold mb-4">Statistics</h2>

    <h3 class="font-semibold mt-4">Monthly Usage</h3>
    @if($monthlyUsage->count() > 0)
    <ul class="list-disc pl-5 mt-2">
        @foreach($monthlyUsage as $data)
            <li>{{ $data->month }}: {{ $data->count }} borrows</li>
        @endforeach
    </ul>
    @else
    <p class="text-gray-500 mt-2">No usage data available.</p>
    @endif

    <h3 class="font-semibold mt-4">Category Usage</h3>
    @if($categoryUsage->count() > 0)
    <ul class="list-disc pl-5 mt-2">
        @foreach($categoryUsage as $data)
            <li>{{ $data->category }}: {{ $data->count }} borrows</li>
        @endforeach
    </ul>
    @else
    <p class="text-gray-500 mt-2">No category data available.</p>
    @endif

    <h3 class="font-semibold mt-4">Top Users</h3>
    @if($topUsers->count() > 0)
    <ul class="list-disc pl-5 mt-2">
        @foreach($topUsers as $user)
            <li>{{ $user->name }} ({{ $user->usage_logs_count }} borrows)</li>
        @endforeach
    </ul>
    @else
    <p class="text-gray-500 mt-2">No user data available.</p>
    @endif
</div>
@endsection
