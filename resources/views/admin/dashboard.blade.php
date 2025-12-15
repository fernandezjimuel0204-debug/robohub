@extends('layouts.app')

@section('title', 'Admin Dashboard')
@section('page-title', 'Admin Dashboard')
@section('page-description', 'System overview and management controls')

@section('sidebar')
<a href="{{ route('admin.dashboard') }}"
   class="sidebar-link flex items-center px-4 py-3 rounded-md mb-1
          text-slate-600 hover:bg-slate-100 hover:text-slate-900
          {{ request()->routeIs('admin.dashboard') ? 'bg-slate-100 text-slate-900 font-semibold' : '' }}">
    <i class="fas fa-th-large mr-3"></i> Dashboard
</a>

<a href="{{ route('admin.users.pending') }}"
   class="sidebar-link flex items-center px-4 py-3 rounded-md mb-1
          text-slate-600 hover:bg-slate-100 hover:text-slate-900">
    <i class="fas fa-user-clock mr-3"></i> Pending Users
    @if($stats['pending_users'] > 0)
        <span class="ml-auto text-xs font-semibold text-slate-700 bg-slate-200 px-2 py-0.5 rounded-full">
            {{ $stats['pending_users'] }}
        </span>
    @endif
</a>

<a href="{{ route('admin.users.index') }}" class="sidebar-link flex items-center px-4 py-3 rounded-md mb-1 text-slate-600 hover:bg-slate-100 hover:text-slate-900">
    <i class="fas fa-users mr-3"></i> All Users
</a>

<a href="{{ route('admin.parts') }}" class="sidebar-link flex items-center px-4 py-3 rounded-md mb-1 text-slate-600 hover:bg-slate-100 hover:text-slate-900">
    <i class="fas fa-boxes mr-3"></i> Parts Management
</a>

<a href="{{ route('admin.statistics') }}" class="sidebar-link flex items-center px-4 py-3 rounded-md mb-1 text-slate-600 hover:bg-slate-100 hover:text-slate-900">
    <i class="fas fa-chart-bar mr-3"></i> Statistics
</a>

<a href="{{ route('admin.lab.entries') }}" class="sidebar-link flex items-center px-4 py-3 rounded-md mb-1 text-slate-600 hover:bg-slate-100 hover:text-slate-900">
    <i class="fas fa-door-open mr-3"></i> Lab Entries
</a>

<a href="{{ route('admin.maintenance') }}" class="sidebar-link flex items-center px-4 py-3 rounded-md mb-1 text-slate-600 hover:bg-slate-100 hover:text-slate-900">
    <i class="fas fa-tools mr-3"></i> Maintenance
</a>

<a href="{{ route('admin.alerts') }}" class="sidebar-link flex items-center px-4 py-3 rounded-md mb-1 text-slate-600 hover:bg-slate-100 hover:text-slate-900">
    <i class="fas fa-bullhorn mr-3"></i> System Alerts
</a>
@endsection

@section('content')
<div class="space-y-8">

    <!-- STATS -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        @php
            $cards = [
                ['label'=>'Total Parts','value'=>$stats['total_parts'],'sub'=>$stats['parts_in_use'].' in use'],
                ['label'=>'Total Students','value'=>$stats['total_students'],'sub'=>'Approved users'],
                ['label'=>'Pending Approval','value'=>$stats['pending_users'],'sub'=>'Awaiting verification'],
                ['label'=>'Active Observers','value'=>$stats['active_observers'],'sub'=>$stats['students_in_lab'].' students in lab'],
            ];
        @endphp

        @foreach($cards as $card)
        <div class="bg-white border border-slate-200 rounded-lg p-6 shadow-sm">
            <p class="text-sm text-slate-500">{{ $card['label'] }}</p>
            <p class="text-3xl font-semibold text-slate-900 mt-2">{{ $card['value'] }}</p>
            <p class="text-xs text-slate-400 mt-1">{{ $card['sub'] }}</p>
        </div>
        @endforeach
    </div>

    <!-- STATUS -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white border border-slate-200 rounded-lg p-6 shadow-sm">
            <h3 class="text-sm font-semibold text-slate-700 uppercase mb-4">Parts Requiring Maintenance</h3>
            <p class="text-3xl font-semibold text-slate-900">{{ $stats['parts_maintenance'] }}</p>
        </div>

        <div class="bg-white border border-slate-200 rounded-lg p-6 shadow-sm">
            <h3 class="text-sm font-semibold text-slate-700 uppercase mb-4">Pending Alerts</h3>
            <p class="text-3xl font-semibold text-slate-900">{{ $stats['pending_alerts'] }}</p>
        </div>
    </div>

    <!-- ACTIVITY + TOP PARTS -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- ACTIVITY -->
        <div class="bg-white border border-slate-200 rounded-lg shadow-sm">
            <div class="px-4 py-3 border-b border-slate-200">
                <h3 class="text-sm font-semibold text-slate-700 uppercase">Recent Activity</h3>
            </div>

            <div class="p-4 space-y-3 max-h-96 overflow-y-auto">
                @forelse($recentActivity as $activity)
                <div class="flex items-start gap-3 p-3 border border-slate-200 rounded-md hover:bg-slate-50">
                    <div class="w-9 h-9 bg-slate-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-arrow-right text-slate-500"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-slate-800">
                            {{ $activity->user->name }}
                            <span class="text-slate-500">{{ $activity->status }}</span>
                        </p>
                        <p class="text-xs text-slate-500">{{ $activity->roboticsPart->name }}</p>
                    </div>
                </div>
                @empty
                <p class="text-center text-slate-400 text-sm py-8">No recent activity</p>
                @endforelse
            </div>
        </div>

        <!-- TOP PARTS -->
        <div class="bg-white border border-slate-200 rounded-lg shadow-sm">
            <div class="px-4 py-3 border-b border-slate-200">
                <h3 class="text-sm font-semibold text-slate-700 uppercase">Top Used Parts</h3>
            </div>

            <div class="p-4 space-y-4">
                @forelse($topUsedParts as $index => $part)
                <div class="flex items-center justify-between">
                    <div>
                        <p class="font-medium text-slate-800">{{ $part->name }}</p>
                        <p class="text-xs text-slate-500">{{ $part->category }}</p>
                    </div>
                    <p class="text-sm font-semibold text-slate-700">{{ $part->usage_count }}</p>
                </div>
                @empty
                <p class="text-center text-slate-400 text-sm py-8">No data available</p>
                @endforelse
            </div>
        </div>

    </div>

</div>
@endsection
