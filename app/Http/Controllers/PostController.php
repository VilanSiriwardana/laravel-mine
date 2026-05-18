<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::query();

        // Filtering
        if ($request->has('filter') && $request->filter === 'mine' && Auth::check()) {
            $query->where('user_id', Auth::id());
        }

        if ($request->has('sort')) {
            if ($request->sort === 'oldest') {
                $query->oldest();
            } else {
                $query->latest();
            }
        } else {
            $query->latest();
        }

        // Searching
        if ($request->has('search') && $request->search != '') {
            $searchTerm = '%' . $request->search . '%';
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'like', $searchTerm)
                  ->orWhere('body', 'like', $searchTerm);
            });
        }

        $posts = $query->paginate(10)->withQueryString();

        return view('home', compact('posts'));
    }

    public function store(Request $request)
    {
        $incomingFields = $request->validate([
            'title' => 'required|min:3|max:255',
            'body' => 'required|min:10',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $incomingFields['image'] = $request->file('image')->store('posts', 'public');
        }

        $incomingFields['user_id'] = Auth::id();
        Post::create($incomingFields);

        return redirect('/')->with('success', 'Post created successfully.');
    }

    public function edit(Post $post)
    {
        if (Auth::id() !== $post->user_id) {
            return redirect('/')->with('error', 'You are not authorized to edit this post.');
        }

        return view('edit-post', ['post' => $post]);
    }

    public function update(Post $post, Request $request)
    {
        if (Auth::id() !== $post->user_id) {
            return redirect('/')->with('error', 'You are not authorized to update this post.');
        }

        $incomingFields = $request->validate([
            'title' => 'required|min:3|max:255',
            'body' => 'required|min:10',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($post->image && Storage::disk('public')->exists($post->image)) {
                Storage::disk('public')->delete($post->image);
            }
            $incomingFields['image'] = $request->file('image')->store('posts', 'public');
        }

        $post->update($incomingFields);

        return redirect('/')->with('success', 'Post updated successfully.');
    }

    public function destroy(Post $post)
    {
        if (Auth::id() !== $post->user_id) {
            return redirect('/')->with('error', 'You are not authorized to delete this post.');
        }

        // Delete associated image
        if ($post->image && Storage::disk('public')->exists($post->image)) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();

        return redirect('/')->with('success', 'Post deleted successfully.');
    }
}
