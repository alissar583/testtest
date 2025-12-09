<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class BladeController extends Controller
{
    public function index()
    {
        $posts = Post::with('user')->get();
        return view("test", compact("posts"));
    }
}
