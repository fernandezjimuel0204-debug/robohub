@extends('layouts.app')

@section('title', 'System Alerts')
@section('page-title', 'System Alerts')
@section('page-description', 'All system-wide alerts')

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
<a href="{{ route('admin.lab.entries') }}" class="sidebar-link flex items-center px-3 py-2 rounded mb-2">
    <i class="fas fa-door-open mr-2"></i> Lab Entries
</a>
<a href="{{ route('admin.maintenance') }}" class="sidebar-link flex items-center px-3 py-2 rounded mb-2">
    <i class="fas fa-tools mr-2"></i> Maintenance
</a>
<a href="{{ route('admin.alerts') }}" class="sidebar-link active flex items-center px-3 py-2 rounded mb-2">
    <i class="fas fa-bullhorn mr-2"></i> System Alerts
</a>
@endsection

@section('content')
<div class="container mx-auto p-4">
    <h2 class="text-xl font-bold mb-4">System Alerts</h2>

    @if($alerts->count() > 0)
    <table class="w-full border border-gray-300">
        <thead class="bg-gray-100">
            <tr>
                <th class="border px-3 py-2 text-left">Title</th>
                <th class="border px-3 py-2 text-left">Message</th>
                <th class="border px-3 py-2 text-left">Type</th>
                <th class="border px-3 py-2 text-left">Target Role</th>
                <th class="border px-3 py-2 text-left">Created By</th>
                <th class="border px-3 py-2 text-left">Expires At</th>
                <th class="border px-3 py-2 text-left">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($alerts as $alert)
            <tr class="hover:bg-gray-50">
                <td class="border px-3 py-2">{{ $alert->title }}</td>
                <td class="border px-3 py-2">{{ $alert->message }}</td>
                <td class="border px-3 py-2">{{ ucfirst($alert->type) }}</td>
                <td class="border px-3 py-2">{{ ucfirst($alert->target_role) }}</td>
                <td class="border px-3 py-2">{{ $alert->creator->name ?? '-' }}</td>
                <td class="border px-3 py-2">{{ $alert->expires_at ? $alert->expires_at->format('M d, Y H:i') : '-' }}</td>
                <td class="border px-3 py-2">{{ $alert->is_active ? 'Active' : 'Inactive' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $alerts->links() }} <!-- Pagination -->
    </div>
    @else
    <p class="text-gray-500 mt-4">No system alerts found.</p>
    @endif
</div>
@endsection
