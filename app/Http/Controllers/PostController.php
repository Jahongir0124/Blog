<?php

namespace App\Http\Controllers;

use App\Http\Requests\Post\PostRequest;
use App\Http\Resources\PostResource;
use Illuminate\Http\Request;
use App\Services\PostService;



class PostController extends Controller
{
    
    public function __construct(protected readonly PostService $postService){}

    public function index()
    {
        return PostResource::collection($this->postService->index()->get());
    }

    public function store(PostRequest $request)
    {
        dd([
            'token' => $request->bearerToken(),
            'user' => auth()->user(),
            'check' => auth()->check(),
        ]);
        return new PostResource($this->postService->store($request->validated()));
    }


}
