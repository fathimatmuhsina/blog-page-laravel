<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            My Posts
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <a href="{{ route('posts.create') }}" class="block mb-4 text-blue-600 hover:underline">Create New Post</a>

                    @foreach ($posts as $post)
                        <div class="mb-4 border-b pb-4">
                            <h3 class="text-lg font-semibold">{{ $post->title }}</h3>
                            @if ($post->image)
                                <img src="{{ Storage::url($post->image) }}" alt="Post Image" class="my-2 max-w-sm">
                            @endif
                            <p>{{ $post->content }}</p>
                            <p class="text-sm text-gray-600">Category: {{ $post->category->name }}</p>
                            <div class="mt-2">
                                <a href="{{ route('posts.edit', $post) }}" class="text-blue-600 hover:underline">Edit</a>

                                <!-- Delete Button -->
                                <button type="button" class="text-red-600 hover:underline"
                                    onclick="openDeleteConfirmModal({{ $post->id }})">
                                    Delete
                                </button>

                                <!-- Hidden Delete Form -->
                                <form id="delete-form-{{ $post->id }}" action="{{ route('posts.destroy', $post) }}" method="POST" style="display:none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </div>
                    @endforeach
                    {{ $posts->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteConfirmModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden justify-center items-center z-50">
        <div class="bg-white p-6 rounded shadow-lg w-96 text-center">
            <h2 class="text-xl font-semibold mb-4">Are you sure?</h2>
            <p class="mb-4">Do you really want to delete this post?</p>
            <div class="flex justify-center gap-4">
                <button onclick="closeDeleteConfirmModal()" class="bg-gray-500 text-white px-4 py-2 rounded">Cancel</button>
                <button onclick="confirmDelete()" class="bg-red-600 text-white px-4 py-2 rounded">Delete</button>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    @if(session('success'))
        <div id="successModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex justify-center items-center z-50">
            <div class="bg-white p-6 rounded shadow-lg w-96 text-center">
                <h2 class="text-xl font-semibold mb-4">Success!</h2>
                <p class="mb-4">{{ session('success') }}</p>
                <button onclick="closeSuccessModal()" class="bg-green-600 text-white px-4 py-2 rounded">OK</button>
            </div>
        </div>
    @endif

    @vite('resources/js/post-delete.js') 
</x-app-layout>
