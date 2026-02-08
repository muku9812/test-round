<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function getPostsWithCommentsLast7Days()
    {
        $posts = Post::where('created_at', '>=', now()->subDays(7))
                     ->with('comments')
                     ->get();

        return response()->json($posts);
    }

    public function update(Request $request, Post $post)
    {
        $this->authorize('update', $post);

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $post->update($request->only(['title', 'content']));

        return response()->json($post);
    }
}
