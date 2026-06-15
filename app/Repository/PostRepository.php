<?php



namespace app\Repository;

use App\Models\Post;

class PostRepository
{
    public function index()
    {
        return Post::latest();
    }

    public function store(array $data)
    {
        return Post::create($data);
    }
}