<?php

namespace App\Http\Controllers;

use App\Http\Resources\CategoryResource;
use App\Services\CategoryService;
use Illuminate\Http\Request;
use App\Http\Requests\Category\CategoryRequest;
use App\Models\Category;

class CategoryController extends Controller
{
    

    public function __construct(protected readonly CategoryService $categoryService){}

    public function index()
    {
        return  CategoryResource::collection($this->categoryService->index());
    }

    public function store(CategoryRequest $request)
    {
        $category =  $this->categoryService->store($request->validated());
        return new CategoryResource($category);
    }

    public function category(string $slug)
    {
        return new CategoryResource($this->categoryService->findBySlug($slug));
    }
    public function edit()
    {}

    

    
}
