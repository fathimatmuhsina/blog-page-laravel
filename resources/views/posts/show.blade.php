<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $post->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if ($post->image)
                        <img src="{{ Storage::url($post->image) }}" alt="Post Image" class="mb-4 w-full max-w-lg rounded-lg object-cover">
                    @endif
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ $post->title }}</h3>
                    <p class="text-gray-600 mb-4">{{ $post->content }}</p>
                    <p class="text-sm text-gray-500">
                        By: {{ $post->user->name }} | 
                        Category: {{ $post->category->name }} | 
                        Posted: {{ $post->created_at->format('M d, Y') }}
                    </p>
                    <a href="{{ route('dashboard') }}" class="mt-4 inline-block text-blue-600 hover:text-blue-800">Back to Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>