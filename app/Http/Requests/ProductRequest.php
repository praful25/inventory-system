<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'category_id' => 'required|exists:categories,id',

            'name' => 'required|max:255',

            'sku' => [
                'required',
                Rule::unique('products', 'sku')
                    ->ignore($this->route('product'))
            ],

            'price' => 'required|decimal:0,2|min:0',

            'quantity' => 'required|integer|min:0',

            'status' => 'required|in:active,inactive',

            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }
}
