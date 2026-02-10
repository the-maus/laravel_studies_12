<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class MainController extends Controller
{
    public function index() : View
    {
        // get all posts and their authors from database
        $posts = Post::with('user')->get();

        return view('home', compact('posts'));
    }

    public function update($id)
    {
        $post = Post::find($id);
        if(Auth::user()->can('update', $post))
            echo 'User can update post';
        else
            echo 'User is not allowed to update post';
    }

    public function delete($id)
    {
        $post = Post::find($id);
        if(Auth::user()->can('delete', $post))
            echo 'User can delete post';
        else
            echo 'User is not allowed to delete post';
    }

    public function create()
    {
        // if (Auth::user()->can('create', Post::class))
        //     echo 'User can create post';
        // else
        //     echo 'User is not allowed to create post';

        // -----------------------------------------------

        // $response = Gate::inspect('create', Post::class);

        // if ($response->allowed())
        //     echo 'User can create post';

        // echo $response->message();

        // -----------------------------------------------

        $response = Gate::inspect('create', Post::class);
        if ($response->allowed())
            echo 'User can create post';
        else {
            if ($response->status() === 403)
                abort(403, $response->message());
        }
    }
}
