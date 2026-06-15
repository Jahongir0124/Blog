<?php



namespace app\Repository;

use App\Models\Category;


class CategoryRepository
{
    public function index()
    
    {
        return Category::latest()->get();
    }

    public function store(array $data)
    {
        return Category::create($data);
    }

    public function findBySlug(string $slug)
    {
        return Category::where('slug', $slug)->first();
    }
}