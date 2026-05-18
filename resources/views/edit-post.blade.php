@extends('layouts.app')

@section('content')

<div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow-sm border border-gray-100 mb-12">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-semibold text-gray-800">Edit Post</h2>
        <a href="/" class="text-sm font-medium text-gray-600 hover:text-gray-900 border px-3 py-1.5 rounded-lg">Back to Home</a>
    </div>

    <form action="/edit-post/{{ $post->id }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
            <input type="text" name="title" value="{{ old('title', $post->title) }}" class="w-full rounded-lg shadow-sm focus:ring-indigo-500 bg-gray-50 px-4 py-2 border @error('title') border-red-500 focus:border-red-500 @else border-gray-300 focus:border-indigo-500 @enderror">
            @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Content</label>
            <textarea name="body" rows="6" class="w-full rounded-lg shadow-sm focus:ring-indigo-500 bg-gray-50 px-4 py-2 border @error('body') border-red-500 focus:border-red-500 @else border-gray-300 focus:border-indigo-500 @enderror">{{ old('body', $post->body) }}</textarea>
            @error('body') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Image</label>
            
            @if ($post->image)
                <div class="mb-4">
                    <p class="text-xs text-gray-500 mb-2">Current Image:</p>
                    <img src="{{ asset('storage/' . $post->image) }}" alt="Current post image" class="h-32 rounded-lg object-cover border">
                </div>
            @endif

            <p class="text-xs text-gray-500 mb-2">Upload a new image to replace the current one (optional):</p>
            <input type="file" name="image" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
            @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <button class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-6 rounded-lg transition-colors">Update Post</button>
    </form>
</div>

@endsection
