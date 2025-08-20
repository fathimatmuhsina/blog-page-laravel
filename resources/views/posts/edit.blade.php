<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Post
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    {{-- Success Message (server-side fallback) --}}
                    @if (session('success'))
                        <div class="mb-4 text-green-600">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form id="postForm" method="POST" action="{{ route('posts.update', $post) }}"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="title" class="block text-sm font-medium text-gray-700">Title</label>
                            <input type="text" name="title" id="title" value="{{ old('title', $post->title) }}"
                                class="mt-1 block w-full border-gray-300 rounded-md">
                            <span id="title-error" class="text-red-600 text-sm"></span>
                            @error('title')
                                <span class="text-red-600">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="content" class="block text-sm font-medium text-gray-700">Content</label>
                            <textarea name="content" id="content"
                                class="mt-1 block w-full border-gray-300 rounded-md">{{ old('content', $post->content) }}</textarea>
                            <span id="content-error" class="text-red-600 text-sm"></span>
                            @error('content')
                                <span class="text-red-600">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="category_id" class="block text-sm font-medium text-gray-700">Category</label>
                            <select name="category_id" id="category_id"
                                class="mt-1 block w-full border-gray-300 rounded-md">
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            <span id="category-error" class="text-red-600 text-sm"></span>
                            @error('category_id')
                                <span class="text-red-600">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="image" class="block text-sm font-medium text-gray-700">Image</label>

                            {{-- Existing Image --}}
                            @if ($post->image)
                                <img src="{{ Storage::url($post->image) }}" alt="Post Image" class="mb-2 max-w-xs"
                                    id="currentImage">
                            @endif

                            {{-- New Preview (hidden by default) --}}
                            <img id="imagePreview" class="mb-2 max-w-xs hidden" alt="Image Preview">

                            <input type="file" name="image" id="image" accept="image/*" class="mt-1 block w-full">
                            <span id="image-error" class="text-red-600 text-sm"></span>
                            @error('image')
                                <span class="text-red-600">{{ $message }}</span>
                            @enderror
                        </div>


                        <button type="button" id="openConfirmBtn" class="bg-primary text-dark px-4 py-2 rounded">
                            Update
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Confirm Modal --}}
    <div id="confirmModal" class="fixed inset-0 hidden bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 shadow-lg max-w-sm w-full">
            <h2 class="text-lg font-bold mb-4">Confirm Update</h2>
            <p>Are you sure you want to update this post?</p>
            <div class="mt-6 flex justify-end gap-2">
                <button id="cancelBtn" class="px-4 py-2 bg-gray-300 rounded">Cancel</button>
                <button id="confirmBtn" class="px-4 py-2 bg-blue-600 text-white rounded">Yes, Update</button>
            </div>
        </div>
    </div>

    {{-- Success Modal --}}
    <div id="successModalFrontend"
        class="fixed inset-0 hidden bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 shadow-lg max-w-sm w-full text-center">
            <h2 class="text-lg font-bold mb-4 text-green-600">✅ Success!</h2>
            <p>Post updated successfully.</p>
        </div>
    </div>

    @vite('resources/js/post-edit.js')
</x-app-layout>