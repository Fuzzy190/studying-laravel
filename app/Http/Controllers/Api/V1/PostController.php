<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Resources\PostResource;
use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Support\Facades\Auth as FacadesAuth;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = request()->user();
        $post = $user->posts()->paginate();
        return PostResource::collection($post);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostRequest $request)
    {
        $data = $request->validated();
        // return $data;
        $data['author_id'] = $request->user()->id; 

        $post = Post::create($data);

        return response()->json(new PostResource($post), 201)
        //->setStatusCode(201)
        ;
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    { 

        abort_if(FacadesAuth::id() != $post->author_id, 403, 'Access fobidden');
        return new PostResource($post) ;
        // return response()->json([
        //     'id' => 1,
        //     'title' => 'test',
        //     'body' => 'post body'
        // ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        abort_if(FacadesAuth::id() != $post->author_id, 403, 'Access fobidden');
        $data = $request->validate([
            'title'=> 'required|string|min:2',
            'body'=> ['required', 'string', 'min:2']
        ]);

        $post->update($data);

        return $post;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        abort_if(FacadesAuth::id() != $post->author_id, 403, 'Access fobidden');
        $post->delete(); 
        return response()->noContent();
    }
}
