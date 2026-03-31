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
        $post = Post::all();
       
        return response()->json([
            'status' => true,
            'message' => 'Post fetched successfully',
            'data' => $post

        ],200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {


        $request->validate([
           'title'=>'required|string|min:5',
           'content'=>'required|min:10'
        ]);
         $post= Post::create([
            'title'=>$request->title,
            'content'=>$request->content,
          
         ]);
   
    
         return response()->json([
            'status'=>true,
            'messege' =>"post created successfully",
             'data' => $post
         ],200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json([
                'status' => false,
                'message' => "No post found"
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $post
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required|string|min:5',
            'content' => 'required|min:10'
        ]);

        $post = Post::findOrFail($id);

        $post->update([
            'title' => $request->title,
            'content' => $request->content,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Updated successfully',
            'data' => $post
        ],200);
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json([
                'status' => false,
                'message' => 'Post not found'
            ], 404);
        }

        $post->delete();
    }
}
