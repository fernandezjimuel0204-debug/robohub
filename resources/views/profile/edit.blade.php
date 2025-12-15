@extends('layouts.app')

@section('title', 'Edit Profile')
@section('page-title', 'Edit Profile')
@section('page-description', 'Update your personal information')

@section('sidebar')
<a href="{{ auth()->user()->role === 'teacher' ? route('teacher.dashboard') : route('student.dashboard') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg mb-2">
    <i class="fas fa-th-large mr-3"></i> Dashboard
</a>
@endsection

@section('content')
<div class="max-w-3xl mx-auto p-6 bg-white rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-4">Edit Your Profile</h2>

    <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('PATCH')

        <div class="mb-4">
            <label class="block text-sm font-semibold mb-2">Name</label>
            <input type="text" name="name" value="{{ auth()->user()->name }}" class="w-full border px-4 py-2 rounded-lg">
        </div>

        <div class="mb-4">
            <label class="block text-sm font-semibold mb-2">Email</label>
            <input type="email" name="email" value="{{ auth()->user()->email }}" class="w-full border px-4 py-2 rounded-lg">
        </div>

        <div class="flex items-center space-x-4">
            <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">
                Update Profile
            </button>

            <a href="{{ auth()->user()->role === 'teacher' ? route('teacher.dashboard') : route('student.dashboard') }}" 
               class="bg-gray-400 text-white px-6 py-3 rounded-lg hover:bg-gray-500">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
