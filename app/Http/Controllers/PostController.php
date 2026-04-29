<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function deletepost(post $post){
         if(auth()->user()->id ===$post[ 'user_id']){
           $post->delete();
          }
           return redirect('/');


    }
    public function actuallyupdatepost(Post $post, Request $request){
          if(auth()->user()->id !==$post[ 'user_id']){
            return redirect('/');
          }
          $incomingFields=$request->validate([
            'title'=>'required',
            'body'=>'required'
          ]);
          $incomingFields['title']=strip_tags($incomingFields['title']);
          $incomingFields['body']=strip_tags($incomingFields['body']);
          $post-update($incomingFields);
          return redirect('/');

    }
    public function showEditscreen(post $post){
        if(auth()->user()->id !==$post[ 'user_id']){
            return redirect('/');

        }
        return view('edit-post', ['post'=>$post]);

    }
    public function store(Request $request)
    {
        // Validate input
        $incomingFields = $request->validate([
            'title' => 'required',
            'body' => 'required',
        ]);

        // Sanitize input
        $incomingFields['title'] = strip_tags($incomingFields['title']);
        $incomingFields['body'] = strip_tags($incomingFields['body']);

        // Attach to logged-in user
        $incomingFields['user_id'] = auth()->id();

        // Save post
        Post::create($incomingFields);

        return redirect('/');
    }
}
