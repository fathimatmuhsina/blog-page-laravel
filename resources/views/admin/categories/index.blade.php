<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            Categories
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen" x-data="{ showModal: false, deleteId: null, showSuccessModal: false }">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-semibold text-gray-700">All Categories</h3>
                <a href="{{ route('categories.create') }}" 
                   class="px-4 py-2 bg-blue-600 text-white font-semibold rounded-lg shadow hover:bg-blue-700 transition">
                    Create Category
                </a>
            </div>

            <div class="bg-white shadow-md sm:rounded-lg overflow-hidden">
                <ul class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 p-6">
                    @foreach ($categories as $category)
                    <li class="bg-gray-100 rounded-lg shadow hover:shadow-lg transition transform hover:-translate-y-1 flex justify-between items-center p-4 group">
                        <span class="text-gray-800 font-medium text-lg">{{ $category->name }}</span>

                        <div class="flex space-x-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <!-- Edit button -->
                            <a href="{{ route('categories.edit', $category->id) }}" 
                               class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600 text-sm shadow">
                                Edit
                            </a>

                            <!-- Delete button triggers modal -->
                            <button @click="showModal = true; deleteId = {{ $category->id }}" 
                                    class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 text-sm shadow">
                                Delete
                            </button>
                        </div>
                    </li>
                    @endforeach
                </ul>

                <!-- Pagination -->
                <div class="p-6 flex justify-center border-t border-gray-200">
                    {{ $categories->links('vendor.pagination.tailwind') }}
                </div>
            </div>
        </div>

        <!-- Confirmation Modal -->
        <div x-show="showModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
            <div class="bg-white rounded-lg shadow-lg p-6 w-96">
                <h2 class="text-lg font-semibold mb-4">Confirm Delete</h2>
                <p class="mb-6">Are you sure you want to delete this category?</p>
                <div class="flex justify-end space-x-4">
                    <button @click="showModal = false" 
                            class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">
                        Cancel
                    </button>

                    <form :action="`/categories/${deleteId}`" method="POST" @submit.prevent="$el.submit()">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                @click="showModal = false; showSuccessModal = true;" 
                                class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div x-data="{ showSuccessModal: @json(session('success') ? true : false) }">
    
    <!-- Success Modal -->
    <div x-show="showSuccessModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
        <div class="bg-white rounded-lg shadow-lg p-6 w-96 text-center">
            <h2 class="text-lg font-semibold mb-4 text-green-600">Success!</h2>
            <p class="mb-6">{{ session('success') }}</p>
            <button @click="showSuccessModal = false" 
                    class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                Close
            </button>
        </div>
    </div>

</div>


    </div>
</x-app-layout>
