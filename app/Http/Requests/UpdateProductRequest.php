<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $product = $this->route('product');

        return [
            'name' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'exists:categories,id'],
            'sku' => ['required', 'string', 'max:50', Rule::unique('products', 'sku')->ignore($product?->id)],
            'description' => ['nullable', 'string', 'max:5000'],
            'base_price' => ['required', 'integer', 'min:0', 'max:2000000000'],
            'discount_type' => ['nullable', 'in:percent,fixed'],
            'discount_value' => ['nullable', 'required_with:discount_type', 'integer', 'min:1', $this->input('discount_type') === 'percent' ? 'max:100' : 'max:2000000000'],
            'discount_max_amount' => ['nullable', 'integer', 'min:1', 'max:2000000000'],
            'discount_starts_at' => ['nullable', 'date'],
            'discount_ends_at' => ['nullable', 'date', 'after_or_equal:discount_starts_at'],
            'min_stock' => ['nullable', 'integer', 'min:0', 'max:10000000'],
            'is_active' => ['nullable', 'boolean'],
            'images' => ['nullable', 'array', 'max:5'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png', 'max:2048', 'dimensions:min_width=400,min_height=400,max_width=4000,max_height=4000'],
            'updated_at_token' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'base_price.max' => 'Harga dasar tidak boleh melebihi Rp 2.000.000.000.',
            'min_stock.max' => 'Jumlah stok minimum tidak boleh melebihi 10.000.000 unit.',
        ];
    }
}
