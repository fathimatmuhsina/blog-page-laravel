{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-8">
    <h1 class="text-3xl font-bold mb-6">Admin Dashboard</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        {{-- Total Users --}}
        <div class="p-6 bg-white shadow rounded-lg border border-gray-200">
            <h2 class="text-xl font-semibold mb-2">Users</h2>
            <p class="text-gray-600">{{ $usersCount ?? 0 }} registered users</p>
            <a href="{{ route('admin.users.index') }}"
               class="mt-4 inline-block text-blue-600 hover:underline">Manage Users</a>
        </div>

        {{-- Total Categories --}}
        <div class="p-6 bg-white shadow rounded-lg border border-gray-200">
            <h2 class="text-xl font-semibold mb-2">Categories</h2>
            <p class="text-gray-600">{{ $categoriesCount ?? 0 }} categories available</p>
            <a href="{{ route('categories.index') }}"
               class="mt-4 inline-block text-blue-600 hover:underline">Manage Categories</a>
        </div>

        {{-- Total Posts --}}
        <div class="p-6 bg-white shadow rounded-lg border border-gray-200">
            <h2 class="text-xl font-semibold mb-2">Posts</h2>
            <p class="text-gray-600">{{ $postsCount ?? 0 }} total posts</p>
            <a href="{{ route('posts.index') }}"
               class="mt-4 inline-block text-blue-600 hover:underline">View Posts</a>
        </div>

    </div>
</div>
@endsection
