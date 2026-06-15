<?php

namespace App\Http\Requests\Category;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
{
  
    public function rules(): array
    {
        return [
            
            "name" => "required|string|max:255"
        ];
    }
}
