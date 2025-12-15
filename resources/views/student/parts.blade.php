@extends('layouts.app')

@section('title', 'Available Parts')
@section('page-title', 'Available Robotics Parts')
@section('page-description', 'Browse and borrow available parts')

@section('sidebar')
<a href="{{ route('student.dashboard') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg mb-2">
    <i class="fas fa-th-large mr-3"></i> Dashboard
</a>
<a href="{{ route('student.parts') }}" class="sidebar-link active flex items-center px-4 py-3 rounded-lg mb-2">
    <i class="fas fa-box-open mr-3"></i> Available Parts
</a>
<a href="{{ route('student.usage') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg mb-2">
    <i class="fas fa-history mr-3"></i> My Usage History
</a>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Search and Filter -->
    <div class="bg-white rounded-lg shadow-sm p-4">
        <div class="flex items-center space-x-4">
            <input type="text" id="searchInput" placeholder="Search parts..." 
                   class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            <select id="categoryFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">All Categories</option>
                <option value="Microcontrollers">Microcontrollers</option>
                <option value="Sensors">Sensors</option>
                <option value="Motors & Actuators">Motors & Actuators</option>
                <option value="Components">Components</option>
            </select>
        </div>
    </div>

    <!-- Parts Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($parts as $part)
        <div class="bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition part-card" data-category="{{ $part->category }}" data-name="{{ strtolower($part->name) }}">
            <div class="p-6">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <span class="text-xs font-mono bg-gray-100 px-2 py-1 rounded">{{ $part->part_code }}</span>
                        <h3 class="text-xl font-bold text-gray-900 mt-2">{{ $part->name }}</h3>
                        <p class="text-sm text-gray-600">{{ $part->category }}</p>
                    </div>
                </div>

                <p class="text-sm text-gray-700 mb-4 line-clamp-2">{{ $part->description }}</p>

                <div class="flex items-center justify-between mb-4">
                    <div>
                        <p class="text-xs text-gray-600">Available</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $part->quantity_available }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-gray-600">Total</p>
                        <p class="text-lg font-semibold text-gray-700">{{ $part->quantity_total }}</p>
                    </div>
                </div>

                <button onclick="openBorrowModal({{ $part->id }}, '{{ $part->name }}', {{ $part->quantity_available }})" 
                        class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition font-semibold {{ $part->quantity_available == 0 ? 'opacity-50 cursor-not-allowed' : '' }}"
                        {{ $part->quantity_available == 0 ? 'disabled' : '' }}>
                    <i class="fas fa-hand-holding mr-2"></i> Borrow Part
                </button>
            </div>
        </div>
        @endforeach
    </div>

    @if($parts->count() == 0)
    <div class="text-center py-16">
        <i class="fas fa-box-open text-6xl text-gray-300 mb-4"></i>
        <p class="text-xl text-gray-600">No parts available at the moment</p>
    </div>
    @endif
</div>

<!-- Borrow Modal -->
<div id="borrowModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4 shadow-sm">
        <h3 class="text-2xl font-bold mb-4">Borrow Item</h3>
        <p class="text-gray-600 mb-4">Item: <span id="borrowItemName" class="font-semibold"></span></p>
        
        <form id="borrowForm" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Quantity</label>
                <input type="number" name="quantity" min="1" id="maxQuantity" required 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <p class="text-xs text-gray-500 mt-1">Maximum: <span id="maxQtyDisplay"></span></p>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Purpose</label>
                <textarea name="purpose" rows="4" required 
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                          placeholder="Describe why you need this part..."></textarea>
            </div>
            
            <div class="flex space-x-3">
                <button type="submit" class="flex-1 bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">
                    Confirm Borrow
                </button>
                <button type="button" onclick="closeBorrowModal()" 
                        class="flex-1 bg-gray-300 text-gray-700 py-2 rounded-lg hover:bg-gray-400 transition">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openBorrowModal(partId, itemName, maxQty) {
        document.getElementById('borrowItemName').textContent = itemName;
        document.getElementById('maxQtyDisplay').textContent = maxQty;
        document.getElementById('maxQuantity').max = maxQty;
        document.getElementById('borrowForm').action = `/student/parts/${partId}/borrow`;
        document.getElementById('borrowModal').classList.remove('hidden');
    }

    function closeBorrowModal() {
        document.getElementById('borrowModal').classList.add('hidden');
    }

    document.getElementById('searchInput').addEventListener('input', filterParts);
    document.getElementById('categoryFilter').addEventListener('change', filterParts);

    function filterParts() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const category = document.getElementById('categoryFilter').value;
        const cards = document.querySelectorAll('.part-card');

        cards.forEach(card => {
            const name = card.dataset.name;
            const cardCategory = card.dataset.category;
            const matchesSearch = name.includes(searchTerm);
            const matchesCategory = !category || cardCategory === category;

            card.style.display = matchesSearch && matchesCategory ? 'block' : 'none';
        });
    }
</script>
@endsection
