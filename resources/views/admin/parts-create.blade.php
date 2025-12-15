@extends('layouts.app')

@section('title', 'Add New Part')
@section('page-title', 'Add Part')
@section('page-description', 'Create a new robotics part entry')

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
<a href="{{ route('admin.parts') }}" class="sidebar-link active flex items-center px-3 py-2 rounded mb-2">
    <i class="fas fa-boxes mr-2"></i> Parts Management
</a>
@endsection

@section('content')
<div class="container mx-auto p-4">
    <h2 class="text-xl font-bold mb-4">Add New Part</h2>

    <form method="POST" action="{{ route('admin.parts.store') }}">
        @csrf

        <div class="mb-4">
            <label class="block mb-1 font-medium">Part Code</label>
            <input type="text" name="part_code" value="{{ old('part_code') }}" required
                   class="w-full border px-3 py-2 rounded">
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Name</label>
            <input type="text" name="name" value="{{ old('name') }}" required
                   class="w-full border px-3 py-2 rounded">
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Description</label>
            <textarea name="description" class="w-full border px-3 py-2 rounded">{{ old('description') }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Category</label>
            <input type="text" name="category" value="{{ old('category') }}" required
                   class="w-full border px-3 py-2 rounded">
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Quantity Total</label>
            <input type="number" name="quantity_total" value="{{ old('quantity_total') }}" min="1" required
                   class="w-full border px-3 py-2 rounded">
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Location</label>
            <input type="text" name="location" value="{{ old('location') }}"
                   class="w-full border px-3 py-2 rounded">
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Price</label>
            <input type="number" step="0.01" name="price" value="{{ old('price') }}"
                   class="w-full border px-3 py-2 rounded">
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Purchase Date</label>
            <input type="date" name="purchase_date" value="{{ old('purchase_date') }}"
                   class="w-full border px-3 py-2 rounded">
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Add Part
        </button>
    </form>
</div>
@endsection
