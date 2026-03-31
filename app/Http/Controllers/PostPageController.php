<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostPageController extends Controller
{
    public function index()
    {
        return view('posts');
    }
    public function create()
    {
        return view('create-post');
    }
}
