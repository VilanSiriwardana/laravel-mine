@extends('layouts.app')

@section('content')

@guest
<div class="grid md:grid-cols-2 gap-8 mb-12">
    <!-- Registration Form -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <h2 class="text-2xl font-semibold mb-6 text-gray-800">Register</h2>
        <form action="/register" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                <input name="name" type="text" value="{{ old('name') }}" class="w-full rounded-lg shadow-sm focus:ring-indigo-500 bg-gray-50 px-4 py-2 border @error('name') border-red-500 focus:border-red-500 @else border-gray-300 focus:border-indigo-500 @enderror">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input name="email" type="email" value="{{ old('email') }}" class="w-full rounded-lg shadow-sm focus:ring-indigo-500 bg-gray-50 px-4 py-2 border @error('email') border-red-500 focus:border-red-500 @else border-gray-300 focus:border-indigo-500 @enderror">
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input name="password" type="password" class="w-full rounded-lg shadow-sm focus:ring-indigo-500 bg-gray-50 px-4 py-2 border @error('password') border-red-500 focus:border-red-500 @else border-gray-300 focus:border-indigo-500 @enderror">
                @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                <input name="password_confirmation" type="password" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-gray-50 px-4 py-2 border">
            </div>

            <button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-lg transition-colors">Register</button>
        </form>
    </div>

    <!-- Login Form -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <h2 class="text-2xl font-semibold mb-6 text-gray-800">Login</h2>
        <form action="/login" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                <input name="loginname" type="text" class="w-full rounded-lg shadow-sm focus:ring-indigo-500 bg-gray-50 px-4 py-2 border @error('loginname') border-red-500 focus:border-red-500 @else border-gray-300 focus:border-indigo-500 @enderror">
                @error('loginname') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input name="loginpassword" type="password" class="w-full rounded-lg shadow-sm focus:ring-indigo-500 bg-gray-50 px-4 py-2 border @error('loginpassword') border-red-500 focus:border-red-500 @else border-gray-300 focus:border-indigo-500 @enderror">
                @error('loginpassword') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <button class="w-full bg-gray-800 hover:bg-gray-900 text-white font-medium py-2 px-4 rounded-lg transition-colors">Login</button>
        </form>
    </div>
</div>
@endguest

@auth
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mb-12">
        <h2 class="text-2xl font-semibold mb-6 text-gray-800">Create a New Post</h2>
        <form action="/create-post" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                <input type="text" name="title" value="{{ old('title') }}" class="w-full rounded-lg shadow-sm focus:ring-indigo-500 bg-gray-50 px-4 py-2 border @error('title') border-red-500 focus:border-red-500 @else border-gray-300 focus:border-indigo-500 @enderror">
                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Content</label>
                <textarea name="body" rows="4" class="w-full rounded-lg shadow-sm focus:ring-indigo-500 bg-gray-50 px-4 py-2 border @error('body') border-red-500 focus:border-red-500 @else border-gray-300 focus:border-indigo-500 @enderror">{{ old('body') }}</textarea>
                @error('body') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Image (Optional)</label>
                <input type="file" name="image" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 @error('image') border-red-500 text-red-500 @enderror">
                @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <button class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-6 rounded-lg transition-colors">Save Post</button>
        </form>
    </div>
@endauth

<!-- Filters & Search -->
<div class="bg-gray-100 p-4 rounded-xl mb-8 flex flex-col md:flex-row gap-4 justify-between items-center">
    <form action="/" method="GET" class="w-full md:w-auto flex gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search posts..." class="w-full md:w-64 border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-4 py-2 border">
        
        <select name="sort" class="border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-4 py-2 border bg-white">
            <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest</option>
            <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest</option>
        </select>

        @auth
        <select name="filter" class="border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-4 py-2 border bg-white">
            <option value="all" {{ request('filter') == 'all' ? 'selected' : '' }}>All Posts</option>
            <option value="mine" {{ request('filter') == 'mine' ? 'selected' : '' }}>My Posts</option>
        </select>
        @endauth

        <button class="bg-gray-800 hover:bg-gray-900 text-white px-4 py-2 rounded-lg">Filter</button>
        <a href="/" class="bg-white text-gray-600 border border-gray-300 hover:bg-gray-50 px-4 py-2 rounded-lg flex items-center">Clear</a>
    </form>
</div>

<!-- Posts List -->
<div>
    <h2 class="text-2xl font-semibold mb-6 text-gray-800">All Posts</h2>
    
    @if ($posts->count())
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($posts as $post)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden flex flex-col">
                @if ($post->image)
                    <img src="{{ asset('storage/' . $post->image) }}" alt="Post image" class="w-full h-48 object-cover">
                @else
                    <div class="w-full h-48 bg-gray-100 flex items-center justify-center">
                        <span class="text-gray-400">No Image</span>
                    </div>
                @endif
                
                <div class="p-6 flex-1 flex flex-col">
                    <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $post->title }}</h3>
                    <p class="text-sm text-gray-500 mb-4">By {{ $post->user->name }} &bull; {{ $post->created_at->diffForHumans() }}</p>
                    <p class="text-gray-700 mb-6 flex-1">{{ Str::limit($post->body, 100) }}</p>
                    
                    @auth
                        @if (Auth::id() === $post->user_id)
                        <div class="flex gap-2 mt-auto border-t pt-4">
                            <a href="/edit-post/{{ $post->id }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800 bg-indigo-50 px-3 py-1.5 rounded-md">Edit</a>
                            <form action="/delete-post/{{ $post->id }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this post?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-800 bg-red-50 px-3 py-1.5 rounded-md">Delete</button>
                            </form>
                        </div>
                        @endif
                    @endauth
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $posts->links() }}
        </div>
    @else
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
            <p class="text-gray-500 text-lg">No posts found.</p>
        </div>
    @endif
</div>

@endsection
