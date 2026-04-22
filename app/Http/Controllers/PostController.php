<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $limit = $request->query('limit');


        if ($limit && is_numeric($limit)) {
            $posts = Post::limit($limit)->get();
        } else {
            $posts = Post::all();
        }

        return view('posts.index', ['posts' => $posts]);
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
      $request->validate([
          'title' => 'required|min:3',
          'content' => 'required|min:5',
      ]);

      Post::create($request->only(['title', 'content']));

      return redirect()->route('posts.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
       return view('posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
      $request->validate([
          'title' => 'required|min:3',
          'content' => 'required|min:5',
      ]);

      $post->update($request->only(['title', 'content']));

      return redirect()->route('posts.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()->route('posts.index');
    }

    public function updateStatus(Request $request, Post $post)
    {
     $request->validate([
         'status' => 'required|string|max:255',
    ]);

     $post->status = $request->status;
     $post->save();

     return redirect()->route('posts.show', $post->id);
    }
}
