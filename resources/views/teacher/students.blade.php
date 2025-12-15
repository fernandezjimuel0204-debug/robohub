@extends('layouts.app')

@section('title', 'Students')
@section('page-title', 'Students')
@section('page-description', 'View all registered students')

@section('sidebar')
<a href="{{ route('teacher.dashboard') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg mb-2">
    <i class="fas fa-th-large mr-3"></i> Dashboard
</a>
<a href="{{ route('teacher.parts') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg mb-2">
    <i class="fas fa-boxes mr-3"></i> All Parts
</a>
<a href="{{ route('teacher.usage.logs') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg mb-2">
    <i class="fas fa-clipboard-list mr-3"></i> Usage Logs
</a>
<a href="{{ route('teacher.students') }}" class="sidebar-link active flex items-center px-4 py-3 rounded-lg mb-2">
    <i class="fas fa-users mr-3"></i> Students
</a>
<a href="{{ route('profile.edit') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg mb-2">
    <i class="fas fa-user-cog mr-3"></i> Profile
</a>
@endsection

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h3 class="text-xl font-bold mb-4 flex items-center">
        <i class="fas fa-users mr-2 text-purple-600"></i> Students
    </h3>

    @if($students->count() > 0)
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Student ID</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Borrowed</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @foreach($students as $student)
            <tr>
                <td class="px-6 py-4">{{ $student->name }}</td>
                <td class="px-6 py-4">{{ $student->student_id ?? '-' }}</td>
                <td class="px-6 py-4">{{ $student->email }}</td>
                <td class="px-6 py-4">{{ $student->usage_logs_count }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $students->links() }}
    </div>
    @else
    <p class="text-gray-500">No approved students found.</p>
    @endif
</div>
@endsection
