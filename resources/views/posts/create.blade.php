<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Create Post
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form id="createPostForm" method="POST" action="{{ route('posts.store') }}"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="mb-4">
                            <label for="title" class="block text-sm font-medium text-gray-700">Title</label>
                            <input type="text" name="title" id="title" value="{{ old('title') }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                            @error('title')
                                <span class="text-red-600 text-sm">{{ $message }}</span>
                            @enderror
                            <span id="title-error" class="text-red-600 text-sm hidden"></span>
                        </div>
                        <div class="mb-4">
                            <label for="content" class="block text-sm font-medium text-gray-700">Content</label>
                            <textarea name="content" id="content"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">{{ old('content') }}</textarea>
                            @error('content')
                                <span class="text-red-600 text-sm">{{ $message }}</span>
                            @enderror
                            <span id="content-error" class="text-red-600 text-sm hidden"></span>
                        </div>
                        <div class="mb-4">
                            <label for="category_id" class="block text-sm font-medium text-gray-700">Category</label>
                            <select name="category_id" id="category_id"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <span class="text-red-600 text-sm">{{ $message }}</span>
                            @enderror
                            <span id="category_id-error" class="text-red-600 text-sm hidden"></span>
                        </div>
                        <div class="mb-4">
                            <label for="image" class="block text-sm font-medium text-gray-700">Image</label>
                            <input type="file" name="image" id="image" accept="image/*"
                                class="mt-1 block w-full text-gray-900 border-gray-300 rounded-md">

                            <!-- Preview container -->
                            <div id="imagePreviewContainer" class="mt-3 hidden">
                                <p class="text-sm text-gray-600 mb-2">Selected Image Preview:</p>
                                <img id="imagePreview" src="" alt="Preview"
                                    class="max-w-xs rounded-lg shadow-md border border-gray-200" />
                            </div>

                            @error('image')
                                <span class="text-red-600 text-sm">{{ $message }}</span>
                            @enderror
                            <span id="image-error" class="text-red-600 text-sm hidden"></span>
                        </div>

                        <button id="createBtn" type="button"
                            class="bg-red-900 text-white px-4 py-2 rounded-md hover:bg-red-800">
                            Create
                        </button>
                    </form>

                    <!-- Confirmation Modal -->
                    <div id="confirmModal"
                        class="fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center hidden">
                        <div class="bg-white rounded-lg shadow-lg p-6 max-w-md w-full">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Confirm Post Creation</h3>
                            <p class="text-gray-600 mb-6">Are you sure you want to create this post?</p>
                            <div class="flex justify-end gap-4">
                                <button id="cancelBtn"
                                    class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300">
                                    Cancel
                                </button>
                                <button id="confirmBtn" type="button"
                                    class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                                    Confirm
                                </button>
                            </div>
                        </div>
                    </div>

                    <div id="successModalFrontend"
                        class="hidden fixed inset-0 flex items-center justify-center bg-black bg-opacity-50">
                        <div class="bg-white p-6 rounded-lg shadow-lg text-center">
                            <h2 class="text-lg font-bold text-green-600">✅ Post Created Successfully!</h2>
                            <p>Your post has been saved.</p>
                            <button id="successOkBtn" class="mt-4 px-4 py-2 bg-blue-600 text-white rounded">OK</button>
                        </div>
                    </div>





                </div>
            </div>
        </div>
    </div>

    @vite(['resources/js/post-create.js'])

    <script>
        // Auto-hide backend success modal after 5 seconds
        @if (session('success'))
            setTimeout(() => {
                window.location.href = '{{ route('posts.my-posts') }}';
            }, 5000);
        @endif
    </script>
</x-app-layout>