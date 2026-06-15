<?php

namespace App\Http\Controllers;

use App\Http\Requests\User\UserRequest;
use App\Http\Resources\UserResource;
use App\Services\UserService;
use Illuminate\Http\Request;


class UserController extends Controller
{
    
    public function __construct(protected readonly UserService $userService){}


    public function store(UserRequest $request)
    {
        return new UserResource($this->userService->store($request->validated()));
    }
}
