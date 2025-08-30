<?php

namespace App\Http\Controllers;

use App\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // GET /api/posts
    public function index()
    {
        return response()->json(Post::all());
    }

    // GET /api/posts/{id}
    public function show($id)
    {
        $post = Post::find($id);
        if (!$post) {
            return response()->json(['message' => 'Post not found'], 404);
        }
        return response()->json($post);
    }

    // POST /api/posts
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'full_name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'publish_date' => 'nullable|date',
            'content' => 'nullable|string',
        ]);
        $post = Post::create($validated);
        return response()->json($post, 201);
    }

    // PUT/PATCH /api/posts/{id}
    public function update(Request $request, $id)
    {
        $post = Post::find($id);
        if (!$post) {
            return response()->json(['message' => 'Post not found'], 404);
        }
        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'full_name' => 'sometimes|string|max:255',
            'role' => 'sometimes|string|max:255',
            'publish_date' => 'nullable|date',
            'content' => 'nullable|string',
        ]);
        $post->update($validated);
        return response()->json($post);
    }

    // DELETE /api/posts/{id}
    public function destroy($id)
    {
        $post = Post::find($id);
        if (!$post) {
            return response()->json(['message' => 'Post not found'], 404);
        }
        $post->delete();
        return response()->json(['message' => 'Post deleted']);
    }
}
