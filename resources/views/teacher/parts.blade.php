@extends('layouts.app')

@section('title', 'All Parts')
@section('page-title', 'All Parts')
@section('page-description', 'Browse all robotics parts in the inventory')

@section('sidebar')
<a href="{{ route('teacher.dashboard') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg mb-2">
    <i class="fas fa-th-large mr-3"></i> Dashboard
</a>
<a href="{{ route('teacher.parts') }}" class="sidebar-link active flex items-center px-4 py-3 rounded-lg mb-2">
    <i class="fas fa-boxes mr-3"></i> All Parts
</a>
<a href="{{ route('teacher.usage.logs') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg mb-2">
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
        <i class="fas fa-boxes mr-2 text-blue-600"></i> All Parts
    </h3>

    @if($parts->count() > 0)
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Part Name</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Borrowed By</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @foreach($parts as $part)
            <tr>
                <td class="px-6 py-4">{{ $part->name }}</td>
                <td class="px-6 py-4">{{ $part->category ?? 'N/A' }}</td>
                <td class="px-6 py-4 capitalize">{{ $part->status }}</td>
                <td class="px-6 py-4">
                    @if($part->usageLogs->count() > 0)
                        {{ $part->usageLogs->first()->user->name }}
                    @else
                        -
                    @endif
                </td>
                <td class="px-6 py-4">
                    <a href="{{ route('teacher.parts.show', $part->id) }}" class="text-blue-600 hover:underline">View</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p class="text-gray-500">No parts found in the inventory.</p>
    @endif
</div>
@endsection
