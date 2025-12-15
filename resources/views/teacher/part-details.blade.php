@extends('layouts.app')

@section('title', 'Part Details')
@section('page-title', 'Part Details')
@section('page-description', 'View detailed information about this part')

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
<div class="space-y-6">

    <!-- Back Button -->
    <a href="{{ route('teacher.parts') }}" class="inline-block mb-4 text-blue-600 hover:underline">
        <i class="fas fa-arrow-left mr-2"></i> Back to All Parts
    </a>

    <!-- Part Info -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-xl font-bold mb-4 flex items-center">
            <i class="fas fa-boxes mr-2 text-blue-600"></i> {{ $part->name }}
        </h3>
        <p><strong>Category:</strong> {{ $part->category ?? 'N/A' }}</p>
        <p><strong>Status:</strong> <span class="capitalize">{{ $part->status }}</span></p>
        <p><strong>Total Usage Count:</strong> {{ $part->usage_count }}</p>
    </div>

    <!-- Current Borrowed Users -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-bold mb-4 flex items-center">
            <i class="fas fa-users mr-2 text-green-600"></i> Currently Borrowed By
        </h3>

        @if($part->usageLogs->count() > 0)
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Student Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Student ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Borrowed At</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($part->usageLogs as $log)
                <tr>
                    <td class="px-6 py-4">{{ $log->user->name }}</td>
                    <td class="px-6 py-4">{{ $log->user->student_id ?? '-' }}</td>
                    <td class="px-6 py-4">{{ $log->borrowed_at->format('M d, Y g:i A') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p class="text-gray-500">This part is not currently borrowed by anyone.</p>
        @endif
    </div>

    <!-- Maintenance Alerts -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-bold mb-4 flex items-center">
            <i class="fas fa-exclamation-triangle mr-2 text-red-600"></i> Maintenance Alerts
        </h3>

        @if($part->maintenanceAlerts->count() > 0)
        <div class="space-y-3">
            @foreach($part->maintenanceAlerts as $alert)
            <div class="border-l-4 border-{{ $alert->alert_type === 'lost' ? 'red' : 'yellow' }}-500 bg-gray-50 p-4 rounded">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <p class="font-semibold text-gray-900">{{ ucfirst($alert->alert_type) }} Alert</p>
                        <p class="text-sm text-gray-600 mt-1">{{ $alert->message }}</p>
                        <p class="text-xs text-gray-500 mt-2">
                            <i class="fas fa-chart-line mr-1"></i> Usage count at alert: {{ $alert->usage_count_at_alert }}
                        </p>
                        <p class="text-xs text-gray-400 mt-1">Posted: {{ $alert->created_at->diffForHumans() }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <p class="text-gray-500">No maintenance alerts for this part.</p>
        @endif
    </div>

    <!-- Quick Action: Report Lost -->
    @if($part->status !== 'lost')
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-bold mb-4 flex items-center">
            <i class="fas fa-flag mr-2 text-red-600"></i> Report Lost Part
        </h3>
        <form method="POST" action="{{ route('teacher.parts.report-lost', $part->id) }}">
            @csrf
            <div class="mb-4">
                <label for="message" class="block text-gray-700 font-medium mb-2">Message / Reason:</label>
                <textarea name="message" id="message" rows="3" class="w-full border border-gray-300 rounded-lg p-2" required></textarea>
            </div>
            <button type="submit" class="bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition font-semibold">
                <i class="fas fa-flag mr-2"></i> Report Lost
            </button>
        </form>
    </div>
    @endif

</div>
@endsection
