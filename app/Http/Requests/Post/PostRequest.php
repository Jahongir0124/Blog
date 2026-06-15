<?php

namespace App\Http\Requests\Post;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class PostRequest extends FormRequest
{
    
    public function rules(): array
    {
        return [
            
            "category_id" => "required|integer|exists:categories,id",
            "title" => "required|string",
            "content" => "required",
            "image" => "nullable|file|mimes:img,jpg,png|max:5120"
        ];
    }
}
