<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with(['user', 'categories'])->orderBy('created_at', 'desc')->get();
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        $users = User::all();
        $categories = Category::all();
        return view('posts.create', compact('users', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            "categories_ids" => ["required", "array"],
            "categories_ids.*" => ["integer", "exists:categories,id"],
            "title" => ["required", "string", "min:6", "max:26"],
            "content" => ["required", "string", "min:24", "max:255"],
            "user_id" => ["required", "exists:users,id"]
        ]);
        
        $post = Post::create([
            "title" => $request->title,
            "content" => $request->content,
            "user_id" => $request->user_id,
        ]);
        
        $post->categories()->sync($request->categories_ids);
        
        return redirect()->route('posts.index')->with('success', 'Post created successfully!');
    }

    public function show($id)
    {
        $post = Post::with(['user', 'categories', 'comments.user'])->findOrFail($id);
        return view('posts.show', compact('post'));
    }

    public function edit($id)
    {
        $post = Post::with('categories')->findOrFail($id);
        $users = User::all();
        $categories = Category::all();
        return view('posts.edit', compact('post', 'users', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            "categories_ids" => ["required", "array"],
            "categories_ids.*" => ["integer", "exists:categories,id"],
            "title" => ["required", "string", "min:6", "max:26"],
            "content" => ["required", "string", "min:24", "max:255"],
            "user_id" => ["required", "exists:users,id"]
        ]);
        
        $post = Post::findOrFail($id);
        $post->update([
            "title" => $request->title,
            "content" => $request->content,
            "user_id" => $request->user_id,
        ]);
        
        $post->categories()->sync($request->categories_ids);
        
        return redirect()->route('posts.show', $post->id)->with('success', 'Post updated successfully!');
    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        $post->delete();
        
        return redirect()->route('posts.index')->with('success', 'Post deleted successfully!');
    }
}
