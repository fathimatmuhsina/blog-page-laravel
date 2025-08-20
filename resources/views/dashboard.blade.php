   <x-app-layout>
       <x-slot name="header">
           <h2 class="font-semibold text-xl text-gray-800 leading-tight">
               Dashboard
           </h2>
       </x-slot>

       <div class="py-12">
           <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
               <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                   <div class="p-6 text-gray-900">
                       <div class="mb-6">
                           <div class="mt-4 flex flex-wrap gap-4">
                               <a href="{{ route('posts.index') }}" class="text-blue-600 hover:text-blue-800 font-medium">All Posts</a>
                               <a href="{{ route('posts.my-posts') }}" class="text-blue-600 hover:text-blue-800 font-medium">My Posts</a>
                               <a href="{{ route('posts.create') }}" class="text-blue-600 hover:text-blue-800 font-medium">Create Post</a>
                               @if (auth()->user()->isAdmin())
                                   <a href="{{ route('categories.index') }}" class="text-blue-600 hover:text-blue-800 font-medium">Manage Categories</a>
                                   <a href="{{ route('admin.users.index') }}" class="text-blue-600 hover:text-blue-800 font-medium">View Users</a>
                               @endif
                           </div>
                       </div>

                       <h3 class="text-lg font-semibold text-gray-800 mb-6">Recent Posts</h3>
                       @if ($posts->isEmpty())
                           <p class="text-gray-600">No posts available.</p>
                       @else
                           <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                               @foreach ($posts as $post)
                                   <div class="bg-white rounded-lg shadow-md overflow-hidden">
                                       @if ($post->image)
                                           <img src="{{ Storage::url($post->image) }}" alt="Post Image" class="w-full h-48 object-cover">
                                       @else
                                           <div class="w-full h-48 bg-gray-200"></div>
                                       @endif
                                       <div class="p-4">
                                           <h4 class="text-base font-bold text-gray-900 mb-2">{{ $post->title }}</h4>
                                           <p class="text-gray-600 text-sm mb-3">{{ Str::limit($post->content, 100) }}</p>
                                           <p class="text-sm text-gray-500 mb-3">
                                               By: {{ $post->user->name }} | 
                                               Category: {{ $post->category->name }} | 
                                               Posted: {{ $post->created_at->format('M d, Y') }}
                                           </p>
                                           <a href="{{ route('posts.show', $post) }}" class="text-blue-600 hover:text-blue-800 font-medium">Read More</a>
                                       </div>
                                   </div>
                               @endforeach
                           </div>
                           <div class="mt-6">
                               {{ $posts->links() }}
                           </div>
                       @endif
                   </div>
               </div>
           </div>
       </div>
   </x-app-layout>