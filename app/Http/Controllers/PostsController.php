<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\models\posts;
use App\Http\Controllers\Controller; 
use Illuminate\Support\Facades\Storage;



class PostsController extends Controller
{
    /**
     * Display a listing of the resource.
     */

   



    public function index()
    {
        // $post = Posts::orderBy('title', 'desc')->get();
        $post=posts::orderBy('created_at', 'desc')->paginate(3);
        return view('posts.index')->with('post', $post);
    }
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('posts.createPost');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validate inputs
        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'Post_pic' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);
    
        $filenameToStore = 'noimage.jpg'; // default
    
        // 2. If image exists
        if ($request->hasFile('Post_pic')) {
    
            // A. Get original filename with extension
            $originalName = $request->file('Post_pic')->getClientOriginalName();
            // e.g. "photo.png"
    
            // B. Extract filename only (without extension)
            $filename = pathinfo($originalName, PATHINFO_FILENAME);
            // e.g. "photo"
    
            // C. Extract extension
            $extension = $request->file('Post_pic')->getClientOriginalExtension();
            // e.g. "png"
    
            // D. Create new filename: photo_17319193.png
            $filenameToStore = $filename . '_' . time() . '.' . $extension;
    
            // E. Store file inside public/Post_covers
            $request->file('Post_pic')->storeAs('Post_covers', $filenameToStore, 'public');
        }
    
        // 3. Save post to DB
        $post = new Posts;
        $post->title = $request->title;
        $post->body = $request->body;
        $post->user_id = auth()->id();
        $post->Post_pic = $filenameToStore;  // <-- save final name
        $post->save();
    
        return redirect('/posts')->with('success', 'Post created successfully!');
    }
    
    

    
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $post=posts::find($id);
        return view('posts.posts')->with('post',$post);

        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $post=posts::find($id);
        if(auth()->user()->id !== $post->user_id){
                return redirect('/posts')->with('error' ,'unauthorized user found');
        }
        return view('posts.editForm')->with('post',$post);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
       
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'body' => 'required|string',
         'Post_pic' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    $filenameToStore = 'noimage.jpg';

     // 2. If image exists
     if ($request->hasFile('Post_pic')) {
    
        // A. Get original filename with extension
        $originalName = $request->file('Post_pic')->getClientOriginalName();
        // e.g. "photo.png"

        // B. Extract filename only (without extension)
        $filename = pathinfo($originalName, PATHINFO_FILENAME);
        // e.g. "photo"

        // C. Extract extension
        $extension = $request->file('Post_pic')->getClientOriginalExtension();
        // e.g. "png"

        // D. Create new filename: photo_17319193.png
        $filenameToStore = $filename . '_' . time() . '.' . $extension;

        // E. Store file inside public/Post_covers
        $request->file('Post_pic')->storeAs('Post_covers', $filenameToStore, 'public');
    }


    
    $post = Posts::findOrFail($id);
    $post->title = $validated['title'];
    $post->body = $validated['body'];
    if($request->hasFile('Post_pic')){
        $post->Post_Pic= $filenameToStore;
    }
    $post->save();

  
    return redirect('/posts')->with('success', 'Post updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $post = Posts::findOrFail($id);
        if(auth()->user()->id !== $post->user_id){
            return redirect('/posts')->with('error' ,'unauthorized user found');
    }

      // Delete Image if Exists and Not Default
      if ($post->Post_pic !== 'noimage.jpg') {
        Storage::delete('public/storage/Post_covers/'. $post->Post_pic);
    }

        $post->delete();
    
        return redirect()->route('posts.index')->with('success', 'Post deleted successfully!');
    }
    
}
