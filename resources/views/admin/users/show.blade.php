<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            User Details: {{ $user->name }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-md sm:rounded-lg overflow-hidden">
                <div class="p-6 space-y-4">

                    <div class="flex items-center space-x-4">
                        <span class="font-medium text-gray-700 w-32">Name:</span>
                        <span class="text-gray-900">{{ $user->name }}</span>
                    </div>

                    <div class="flex items-center space-x-4">
                        <span class="font-medium text-gray-700 w-32">Email:</span>
                        <span class="text-gray-900">{{ $user->email }}</span>
                    </div>

                    <div class="flex items-center space-x-4">
                        <span class="font-medium text-gray-700 w-32">Role:</span>
                        <span class="text-gray-900 capitalize">{{ $user->role }}</span>
                    </div>

                    <div class="flex items-center space-x-4">
                        <span class="font-medium text-gray-700 w-32">Created At:</span>
                        <span class="text-gray-900">
                            {{ $user->created_at ? $user->created_at->format('d M Y, H:i') : 'N/A' }}
                        </span>
                    </div>


                    <!-- Optional Back Button -->
                    <div class="mt-6">
                        <a href="{{ route('admin.users.index') }}"
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
                            Back to Users
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>