<?php



namespace app\Services;

use App\Repository\PostRepository;
use Illuminate\Support\Facades\Auth;


class PostService
{
    public function __construct(protected readonly PostRepository $postRepository){}

    public function index()
    {
        return $this->postRepository->index();
    }

    public function store(array $data)
    {
        
        $data['user_id'] = 1;
        if (!empty($data['image']))
            {
                $data['image'] = $data['image']->store('post-images/', 'public');
            }
        return $this->postRepository->store($data); 
    }
}