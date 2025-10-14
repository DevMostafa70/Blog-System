<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRes;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $data = Post::paginate(1);
        return view('index', ['data' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PostRes $request)
    {
          $post = new Post();
         $post->title = $request->title;
         $post->content = $request->content;
         $post->author = $request->author;
        $post->save();

        return redirect()->route('post.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data=Post::find($id);
        return view('show', ['data' => $data]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data=Post::find($id);
        return view('edit',['data'=>$data]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $DataToUpdat['title']=$request->title;
          $DataToUpdat['content']=$request->content;
           $DataToUpdat['author']=$request->author;
         Post::where("id","=",$id)->update($DataToUpdat);

        return redirect()->route('post.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
