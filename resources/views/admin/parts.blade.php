@extends('layouts.app')

@section('title', 'Parts Management')
@section('page-title', 'Parts Management')
@section('page-description', 'List of all robotics parts')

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
    <h2 class="text-xl font-bold mb-4">All Parts</h2>

    @if($parts->count() > 0)
    <table class="w-full border border-gray-300">
        <thead class="bg-gray-100">
            <tr>
                <th class="border px-3 py-2 text-left">Part Code</th>
                <th class="border px-3 py-2 text-left">Name</th>
                <th class="border px-3 py-2 text-left">Category</th>
                <th class="border px-3 py-2 text-left">Quantity Total</th>
                <th class="border px-3 py-2 text-left">Quantity In Use</th>
                <th class="border px-3 py-2 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($parts as $part)
            <tr class="hover:bg-gray-50">
                <td class="border px-3 py-2">{{ $part->part_code }}</td>
                <td class="border px-3 py-2">{{ $part->name }}</td>
                <td class="border px-3 py-2">{{ $part->category }}</td>
                <td class="border px-3 py-2">{{ $part->quantity_total }}</td>
                <td class="border px-3 py-2">{{ $part->quantity_in_use }}</td>
                <td class="border px-3 py-2 space-x-2">
                    <a href="{{ route('admin.parts.edit', $part->id) }}" class="bg-blue-600 text-white px-2 py-1 rounded hover:bg-blue-700">
                        Edit
                    </a>
                    <form method="POST" action="{{ route('admin.parts.delete', $part->id) }}" class="inline">
                        @csrf
                        @method('DELETE') <!-- important! -->
                        <button type="submit" class="bg-red-600 text-white px-2 py-1 rounded hover:bg-red-700">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $parts->links() }} <!-- Pagination links -->
    </div>

    @else
    <p class="text-gray-500 mt-4">No parts found.</p>
    @endif
</div>
@endsection
