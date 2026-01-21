<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'is_active' => 'boolean',
            'category_id' => 'nullable|exists:categories,id',
            'category_name' => 'nullable|string|max:255'
        ];

        if ($this->isMethod('POST')) {
            $rules['image'] = 'nullable|string|max:2048'; // Changed to allow string URL
        } else {
            $rules['image'] = 'nullable|string|max:2048';
        }


        return $rules;
    }
}