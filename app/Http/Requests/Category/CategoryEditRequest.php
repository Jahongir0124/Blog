<?php

namespace App\Http\Requests\Category;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CategoryEditRequest extends FormRequest
{
   
    public function rules(): array
    {
        return [
            "id" => "required|integer|exists:categories,id",
            "name" => "required|string"
        ];
    }
}
