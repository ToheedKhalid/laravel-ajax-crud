<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // Returns the HTML page
    public function index()
    {
        return view('posts');
    }

    // Returns all posts as JSON → called by fetchPosts() AJAX
    public function getPosts()
    {
        $posts = Post::all();
        return response()->json([
            'posts' => $posts
        ]);
    }

    // Store new post
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'body'  => 'required',
        ]);

        $post = Post::create([
            'title' => $request->title,
            'body'  => $request->body,
        ]);

        return response()->json([
            'success' => true,
            'post'    => $post
        ]);
    }

    // Update existing post
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required',
            'body'  => 'required',
        ]);

        $post = Post::findOrFail($id);
        $post->update([
            'title' => $request->title,
            'body'  => $request->body,
        ]);

        return response()->json([
            'success' => true,
            'post'    => $post
        ]);
    }

    // Delete post
    public function destroy(string $id)
    {
        $post = Post::findOrFail($id);
        $post->delete();

        return response()->json([
            'success' => true,
            'message' => 'Post deleted successfully'
        ]);
    }
}
