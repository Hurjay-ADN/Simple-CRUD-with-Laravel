<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::all();
        return view('posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('posts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate the data
        $validated_data = $request->validate([
            'title' => 'required',
            'description' => 'required'
        ]);

        // Insert data into database
        Post::create($validated_data);

        return redirect()->route('posts.index')->with('success', 'Post successfully created.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $post = Post::findOrFail($id);
        return view('posts.edit', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // validate
        $validated_data = $request->validate([
            'title' => 'required',
            'description' => 'required'
        ]);

        $post = Post::findOrFail($id);
        $post->update($validated_data);

        return redirect()->route('posts.index')->with('success', 'Post successfully updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $posts, $id)
    {
        $posts = Post::findOrFail($id);
        $posts->delete();
        return redirect()->route('posts.index')->with('success', 'Post successfully deleted.');
    }
}
