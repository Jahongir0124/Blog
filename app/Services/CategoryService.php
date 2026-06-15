<?php



namespace app\Services;

use App\Repository\CategoryRepository;
use Illuminate\Support\Str;
class CategoryService
{
    public function __construct(protected readonly CategoryRepository $categoryRepository)
    {}

    public function index()
    {
        return $this->categoryRepository->index();
    }

    public function store(array $data)
    {
        $data['slug'] = Str::slug($data['name']);
        return $this->categoryRepository->store($data);
    }
    public function findBySlug(string $slug)
    {
        return $this->categoryRepository->findBySlug($slug);
    }
}