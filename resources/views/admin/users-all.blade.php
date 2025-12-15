@extends('layouts.app')

@section('title', 'All Users')
@section('page-title', 'All Users')
@section('page-description', 'List of all registered users')

@section('sidebar')
<a href="{{ route('admin.dashboard') }}" class="sidebar-link flex items-center px-3 py-2 rounded mb-2">
    <i class="fas fa-th-large mr-2"></i> Dashboard
</a>
<a href="{{ route('admin.users.pending') }}" class="sidebar-link flex items-center px-3 py-2 rounded mb-2">
    <i class="fas fa-user-clock mr-2"></i> Pending Users
</a>
<a href="{{ route('admin.users.index') }}" class="sidebar-link active flex items-center px-3 py-2 rounded mb-2">
    <i class="fas fa-users mr-2"></i> All Users
</a>
@endsection

@section('content')
<div class="container mx-auto p-4">
    <h2 class="text-xl font-bold mb-4">All Users</h2>

    @if($users->count() > 0)
    <table class="w-full border border-gray-300">
        <thead class="bg-gray-100">
            <tr>
                <th class="border px-3 py-2 text-left">Name</th>
                <th class="border px-3 py-2 text-left">Email</th>
                <th class="border px-3 py-2 text-left">Role</th>
                <th class="border px-3 py-2 text-left">Registered At</th>
                <th class="border px-3 py-2 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr class="hover:bg-gray-50">
                <td class="border px-3 py-2">{{ $user->name }}</td>
                <td class="border px-3 py-2">{{ $user->email }}</td>
                <td class="border px-3 py-2">{{ ucfirst($user->role) }}</td>
                <td class="border px-3 py-2">{{ $user->created_at->format('M d, Y H:i') }}</td>
                <td class="border px-3 py-2 space-x-2">
                    @if($user->role !== 'admin')
                    <form method="POST" action="{{ route('admin.users.delete', $user->id) }}" class="inline" 
                          onsubmit="return confirm('Are you sure you want to delete this user?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 text-white px-2 py-1 rounded hover:bg-red-700">
                            Delete
                        </button>
                    </form>
                    @else
                    <span class="text-gray-500 italic">Admin</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $users->links() }} <!-- Pagination links -->
    </div>

    @else
    <p class="text-gray-500 mt-4">No users found.</p>
    @endif
</div>
@endsection
