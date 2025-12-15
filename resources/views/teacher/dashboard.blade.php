@extends('layouts.app')

@section('title', 'Teacher Dashboard')
@section('page-title', 'Teacher Dashboard')
@section('page-description', 'Monitor laboratory activities and manage parts')

@section('sidebar')
<a href="{{ route('teacher.dashboard') }}" class="sidebar-link active flex items-center px-4 py-3 rounded-lg mb-2">
    <i class="fas fa-th-large mr-3"></i> Dashboard
</a>
<a href="{{ route('teacher.parts') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg mb-2">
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
    <!-- System Alerts -->
    @if($systemAlerts->count() > 0)
    <div class="space-y-3">
        @foreach($systemAlerts as $alert)
        <div class="bg-gray-50 border-l-4 border-{{ $alert->type === 'shutdown' ? 'red' : 'yellow' }}-500 p-4 rounded-lg">
            <div class="flex items-start">
                <i class="fas fa-exclamation-triangle text-2xl mr-3 text-{{ $alert->type === 'shutdown' ? 'red' : 'yellow' }}-600"></i>
                <div>
                    <h4 class="font-bold text-lg text-gray-800">{{ $alert->title }}</h4>
                    <p class="text-sm text-gray-700 mt-1">{{ $alert->message }}</p>
                    <p class="text-xs text-gray-500 mt-2">Posted: {{ $alert->created_at->diffForHumans() }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    <!-- Observer Mode Control -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-xl font-bold mb-4 flex items-center text-gray-800">
            <i class="fas fa-user-shield mr-2 text-gray-600"></i> Laboratory Observer Mode
        </h3>
        
        @if($activeSession)
        <div class="bg-gray-50 border border-green-400 rounded-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <div class="flex items-center mb-2">
                        <span class="relative flex h-3 w-3 mr-3">
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                        </span>
                        <p class="text-green-800 font-bold text-lg">Observer Mode ACTIVE</p>
                    </div>
                    <p class="text-sm text-gray-700">Session started: {{ $activeSession->session_start->format('M d, Y g:i A') }}</p>
                    <p class="text-sm text-gray-600 mt-1">Duration: {{ $activeSession->session_start->diffForHumans(null, true) }}</p>
                </div>
                <form method="POST" action="{{ route('teacher.observer.stop') }}">
                    @csrf
                    <button type="submit" class="bg-gray-200 text-gray-800 px-6 py-3 rounded hover:bg-gray-300 transition font-semibold">
                        <i class="fas fa-stop mr-2"></i> Stop Observer Mode
                    </button>
                </form>
            </div>
        </div>
        @else
        <div class="bg-gray-50 border border-gray-300 rounded-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-700 font-semibold">Observer mode is inactive</p>
                    <p class="text-sm text-gray-600 mt-1">Activate to monitor lab activities and receive maintenance alerts</p>
                </div>
                <form method="POST" action="{{ route('teacher.observer.start') }}">
                    @csrf
                    <button type="submit" class="bg-gray-200 text-gray-800 px-6 py-3 rounded hover:bg-gray-300 transition font-semibold">
                        <i class="fas fa-play mr-2"></i> Start Observer Mode
                    </button>
                </form>
            </div>
        </div>
        @endif
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white text-gray-800 rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Students in Lab</p>
                    <h3 class="text-4xl font-bold mt-2">{{ $studentsInLab->count() }}</h3>
                </div>
                <i class="fas fa-users text-4xl text-gray-300"></i>
            </div>
        </div>

        <div class="bg-white text-gray-800 rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Pending Alerts</p>
                    <h3 class="text-4xl font-bold mt-2">{{ $pendingAlerts->count() }}</h3>
                </div>
                <i class="fas fa-exclamation-triangle text-4xl text-gray-300"></i>
            </div>
        </div>

        <div class="bg-white text-gray-800 rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Observer Status</p>
                    <h3 class="text-2xl font-bold mt-2">{{ $activeSession ? 'ACTIVE' : 'Inactive' }}</h3>
                </div>
                <i class="fas fa-shield-alt text-4xl text-gray-300"></i>
            </div>
        </div>

        <div class="bg-white text-gray-800 rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">System Alerts</p>
                    <h3 class="text-4xl font-bold mt-2">{{ $systemAlerts->count() }}</h3>
                </div>
                <i class="fas fa-bell text-4xl text-gray-300"></i>
            </div>
        </div>
    </div>

    <!-- Two Column Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Students Currently in Lab -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="p-4 bg-gray-100">
                <h3 class="text-lg font-bold flex items-center">
                    <i class="fas fa-user-check mr-2"></i> Students in Lab ({{ $studentsInLab->count() }})
                </h3>
            </div>

            <div class="p-4 max-h-96 overflow-y-auto">
                @if($studentsInLab->count() > 0)
                <div class="space-y-2">
                    @foreach($studentsInLab as $entry)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded hover:bg-gray-100 transition">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-gray-300 text-gray-700 rounded-full flex items-center justify-center font-bold mr-3">
                                {{ substr($entry->user->name, 0, 1) }}
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">{{ $entry->user->name }}</p>
                                <p class="text-xs text-gray-500">{{ $entry->user->student_id }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-medium text-green-600">In Lab</p>
                            <p class="text-xs text-gray-500">{{ $entry->entry_time->format('g:i A') }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-8">
                    <i class="fas fa-user-slash text-4xl text-gray-400 mb-2"></i>
                    <p class="text-gray-500">No students currently in lab</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Maintenance Alerts -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="p-4 bg-gray-100">
                <h3 class="text-lg font-bold flex items-center">
                    <i class="fas fa-tools mr-2"></i> Maintenance Alerts ({{ $pendingAlerts->count() }})
                </h3>
            </div>

            <div class="p-4 max-h-96 overflow-y-auto">
                @if($pendingAlerts->count() > 0)
                <div class="space-y-3">
                    @foreach($pendingAlerts as $alert)
                    <div class="border-l-4 border-{{ $alert->alert_type === 'lost' ? 'red' : 'yellow' }}-500 bg-gray-50 p-4 rounded">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800">{{ $alert->roboticsPart->name }}</p>
                                <p class="text-sm text-gray-700 mt-1">{{ $alert->message }}</p>
                                <p class="text-xs text-gray-500 mt-2">
                                    <i class="fas fa-chart-line mr-1"></i> Usage count: {{ $alert->usage_count_at_alert }}
                                </p>
                            </div>
                            <form method="POST" action="{{ route('teacher.alerts.acknowledge', $alert->id) }}" class="ml-3">
                                @csrf
                                <button type="submit" class="bg-gray-200 text-gray-800 px-3 py-1 rounded text-sm hover:bg-gray-300 transition">
                                    Acknowledge
                                </button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-8">
                    <i class="fas fa-check-circle text-4xl text-gray-400 mb-2"></i>
                    <p class="text-gray-500">No pending maintenance alerts</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <a href="{{ route('teacher.parts') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-md transition group">
            <div class="flex items-center justify-between">
                <div>
                    <h4 class="font-semibold text-gray-800 group-hover:text-gray-900">View All Parts</h4>
                    <p class="text-sm text-gray-500 mt-1">Browse robotics inventory</p>
                </div>
                <i class="fas fa-boxes text-3xl text-gray-400 group-hover:text-gray-600"></i>
            </div>
        </a>

        <a href="{{ route('teacher.usage.logs') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-md transition group">
            <div class="flex items-center justify-between">
                <div>
                    <h4 class="font-semibold text-gray-800 group-hover:text-gray-900">Usage Logs</h4>
                    <p class="text-sm text-gray-500 mt-1">Track part borrowing history</p>
                </div>
                <i class="fas fa-clipboard-list text-3xl text-gray-400 group-hover:text-gray-600"></i>
            </div>
        </a>

        <a href="{{ route('teacher.students') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-md transition group">
            <div class="flex items-center justify-between">
                <div>
                    <h4 class="font-semibold text-gray-800 group-hover:text-gray-900">Student List</h4>
                    <p class="text-sm text-gray-500 mt-1">View registered students</p>
                </div>
                <i class="fas fa-users text-3xl text-gray-400 group-hover:text-gray-600"></i>
            </div>
        </a>
    </div>
</div>
@endsection
