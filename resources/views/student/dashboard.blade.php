{{-- resources/views/student/dashboard.blade.php --}}

@extends('layouts.app')

@section('title', 'Student Dashboard')
@section('page-title', 'Student Dashboard')
@section('page-description', 'Welcome back, manage your borrowed items and lab access')

@section('sidebar')
<a href="{{ route('student.dashboard') }}" class="sidebar-link active flex items-center px-4 py-3 rounded-lg mb-2">
    <i class="fas fa-th-large mr-3"></i> Dashboard
</a>
<a href="{{ route('student.parts') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg mb-2">
    <i class="fas fa-box-open mr-3"></i> Available Parts
</a>
<a href="{{ route('student.usage') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg mb-2">
    <i class="fas fa-history mr-3"></i> My Usage History
</a>
<a href="{{ route('profile.edit') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg mb-2">
    <i class="fas fa-user-cog mr-3"></i> Profile Settings
</a>
@endsection

@section('content')
<div class="space-y-6">
    {{-- System Alerts --}}
    @if($alerts->count() > 0)
    <div class="space-y-3">
        @foreach($alerts as $alert)
        <div class="bg-white border-l-4 border-{{ $alert->type === 'warning' ? 'yellow' : ($alert->type === 'shutdown' ? 'red' : 'blue') }}-500 p-4 rounded-lg shadow-sm">
            <div class="flex items-start">
                <i class="fas fa-{{ $alert->type_icon }} text-2xl mr-3 text-{{ $alert->type_color }}-600"></i>
                <div class="flex-1">
                    <h4 class="font-bold text-lg text-gray-800">{{ $alert->title }}</h4>
                    <p class="text-sm mt-1 text-gray-700">{{ $alert->message }}</p>
                    <p class="text-xs text-gray-500 mt-2">
                        <i class="fas fa-clock mr-1"></i> {{ $alert->created_at->diffForHumans() }}
                    </p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    {{-- Lab Status Card --}}
    <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-blue-500">
        <h3 class="text-xl font-bold mb-4 flex items-center text-gray-800">
            <i class="fas fa-door-open mr-2 text-blue-600"></i> Lab Access Status
        </h3>
        
        @if($currentLabEntry)
        <div class="bg-white border-2 border-green-400 rounded-lg p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-800 font-semibold flex items-center">
                        <span class="relative flex h-3 w-3 mr-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                        </span>
                        You are currently in the lab
                    </p>
                    <p class="text-sm text-green-600 mt-1">
                        <i class="fas fa-clock mr-1"></i> Entry time: {{ $currentLabEntry->entry_time->format('g:i A') }}
                    </p>
                    <p class="text-xs text-green-500 mt-1">
                        Duration: {{ $currentLabEntry->duration }}
                    </p>
                </div>
                <form method="POST" action="{{ route('student.lab.exit') }}">
                    @csrf
                    <button type="submit" class="bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition font-semibold">
                        <i class="fas fa-sign-out-alt mr-2"></i> Exit Lab
                    </button>
                </form>
            </div>
        </div>
        @else
        <div class="bg-white border-2 border-gray-300 rounded-lg p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-700 font-semibold">Not currently in the lab</p>
                    <p class="text-sm text-gray-600 mt-1">Click the button to log your entry</p>
                </div>
                <form method="POST" action="{{ route('student.lab.entry') }}">
                    @csrf
                    <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition font-semibold">
                        <i class="fas fa-sign-in-alt mr-2"></i> Enter Lab
                    </button>
                </form>
            </div>
        </div>
        @endif
    </div>

    {{-- Stats Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white text-gray-800 rounded-lg shadow-sm p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm uppercase tracking-wide">Active Borrowings</p>
                    <h3 class="text-3xl font-bold mt-2">{{ $activeBorrowings->count() }}</h3>
                    <p class="text-xs mt-2">
                        <i class="fas fa-cubes mr-1"></i> {{ $activeBorrowings->sum('quantity_borrowed') }} total items
                    </p>
                </div>
                <div class="p-4 rounded-full border border-gray-200">
                    <i class="fas fa-boxes text-3xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white text-gray-800 rounded-lg shadow-sm p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm uppercase tracking-wide">Items Borrowed</p>
                    <h3 class="text-3xl font-bold mt-2">{{ $activeBorrowings->sum('quantity_borrowed') }}</h3>
                    <p class="text-xs mt-2">
                        <i class="fas fa-box mr-1"></i> Currently in use
                    </p>
                </div>
                <div class="p-4 rounded-full border border-gray-200">
                    <i class="fas fa-cubes text-3xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white text-gray-800 rounded-lg shadow-sm p-6 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm uppercase tracking-wide">Lab Status</p>
                    <h3 class="text-3xl font-bold mt-2">{{ $currentLabEntry ? 'IN' : 'OUT' }}</h3>
                    <p class="text-xs mt-2">
                        <i class="fas fa-door-{{ $currentLabEntry ? 'open' : 'closed' }} mr-1"></i> Current status
                    </p>
                </div>
                <div class="p-4 rounded-full border border-gray-200">
                    <i class="fas fa-door-open text-3xl"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Currently Borrowed Items --}}
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <div class="p-6 bg-white border-b border-gray-200">
            <h3 class="text-xl font-bold flex items-center">
                <i class="fas fa-clipboard-list mr-2"></i> Currently Borrowed Items
                <span class="ml-auto px-3 py-1 rounded-full text-sm border border-gray-300">
                    {{ $activeBorrowings->count() }} items
                </span>
            </h3>
        </div>

        @if($activeBorrowings->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-white border-b-2 border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Part Code</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Part Name</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Quantity</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Borrowed At</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Purpose</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Duration</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @foreach($activeBorrowings as $log)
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
                        <td class="px-6 py-4 max-w-xs">
                            <p class="text-sm text-gray-700 line-clamp-2">{{ $log->purpose }}</p>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm text-gray-600">
                                <i class="fas fa-clock mr-1"></i>{{ $log->duration }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <button onclick="openReturnModal({{ $log->id }}, '{{ addslashes($log->roboticsPart->name) }}', {{ $log->quantity_borrowed }})" 
                                    class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-green-700 transition shadow-sm font-semibold">
                                <i class="fas fa-undo mr-1"></i> Return
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="p-12 text-center">
            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-box-open text-5xl text-gray-300"></i>
            </div>
            <p class="text-gray-500 text-lg font-semibold mb-2">No items currently borrowed</p>
            <p class="text-gray-400 text-sm mb-4">Start by browsing available robotics parts</p>
            <a href="{{ route('student.parts') }}" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition shadow-sm font-semibold">
                <i class="fas fa-boxes mr-2"></i> Browse Available Parts
            </a>
        </div>
        @endif
    </div>

    {{-- Quick Actions --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <a href="{{ route('student.parts') }}" class="bg-white rounded-lg shadow-sm p-6 hover:shadow-md transition group border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <h4 class="font-semibold text-gray-800 group-hover:text-blue-600 transition">Browse Parts</h4>
                    <p class="text-sm text-gray-500 mt-1">View available items</p>
                </div>
                <i class="fas fa-boxes text-3xl text-blue-600 opacity-50 group-hover:opacity-100 transition"></i>
            </div>
        </a>

        <a href="{{ route('student.usage') }}" class="bg-white rounded-lg shadow-sm p-6 hover:shadow-md transition group border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <h4 class="font-semibold text-gray-800 group-hover:text-green-600 transition">Usage History</h4>
                    <p class="text-sm text-gray-500 mt-1">View your records</p>
                </div>
                <i class="fas fa-history text-3xl text-green-600 opacity-50 group-hover:opacity-100 transition"></i>
            </div>
        </a>

        <a href="{{ route('profile.edit') }}" class="bg-white rounded-lg shadow-sm p-6 hover:shadow-md transition group border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <h4 class="font-semibold text-gray-800 group-hover:text-purple-600 transition">My Profile</h4>
                    <p class="text-sm text-gray-500 mt-1">Update settings</p>
                </div>
                <i class="fas fa-user-cog text-3xl text-purple-600 opacity-50 group-hover:opacity-100 transition"></i>
            </div>
        </a>
    </div>
</div>

{{-- Return Modal --}}
<div id="returnModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-lg p-8 max-w-md w-full shadow-2xl transform transition-all">
        <div class="text-center mb-6">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-undo text-3xl text-green-600"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-800">Return Item</h3>
        </div>
        
        <div class="bg-white border border-gray-200 rounded-lg p-4 mb-6">
            <p class="text-sm text-gray-700">
                <span class="font-semibold">Item:</span> <span id="returnItemName" class="text-gray-900"></span>
            </p>
            <p class="text-sm text-gray-700 mt-1">
                <span class="font-semibold">Quantity:</span> <span id="returnQuantity" class="text-gray-900"></span>
            </p>
        </div>
        
        <form id="returnForm" method="POST">
            @csrf
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-clipboard-check mr-1"></i> Item Condition After Use *
                </label>
                <textarea name="condition_after" rows="4" required 
                          class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition"
                          placeholder="Describe the condition of the item after use (e.g., Good condition, no visible damage)"></textarea>
                <p class="text-xs text-gray-500 mt-2">
                    <i class="fas fa-info-circle mr-1"></i> Please be detailed and honest about the item's condition
                </p>
            </div>
            
            <div class="flex space-x-3">
                <button type="submit" class="flex-1 bg-green-600 text-white py-3 rounded-lg hover:bg-green-700 transition font-semibold shadow-sm">
                    <i class="fas fa-check mr-2"></i> Confirm Return
                </button>
                <button type="button" onclick="closeReturnModal()" 
                        class="flex-1 bg-gray-300 text-gray-700 py-3 rounded-lg hover:bg-gray-400 transition font-semibold">
                    <i class="fas fa-times mr-2"></i> Cancel
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openReturnModal(logId, itemName, quantity) {
        document.getElementById('returnItemName').textContent = itemName;
        document.getElementById('returnQuantity').textContent = quantity;
        document.getElementById('returnForm').action = `/student/parts/${logId}/return`;
        document.getElementById('returnModal').classList.remove('hidden');
    }

    function closeReturnModal() {
        document.getElementById('returnModal').classList.add('hidden');
        document.getElementById('returnForm').reset();
    }

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeReturnModal();
        }
    });

    document.getElementById('returnModal')?.addEventListener('click', function(event) {
        if (event.target === this) {
            closeReturnModal();
        }
    });
</script>
@endsection
