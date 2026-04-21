<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\ProductSort;
use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductSearchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('in_stock')) {
            $this->merge([
                'in_stock' => filter_var($this->in_stock, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE),
            ]);
        }
    }

    public function rules(): array
    {
        $priceFromRules = ['sometimes', 'nullable', 'numeric', 'min:0'];
        if ($this->has('price_to')) {
            $priceFromRules[] = 'lte:price_to';
        }

        $priceToRules = ['sometimes', 'nullable', 'numeric', 'min:0'];
        if ($this->has('price_from')) {
            $priceToRules[] = 'gte:price_from';
        }

        return [
            'q' => ['sometimes', 'nullable', 'string', 'max:255'],
            'price_from' => $priceFromRules,
            'price_to' => $priceToRules,
            'category_id' => ['sometimes', 'nullable', 'integer', 'min:1', Rule::exists(Category::class, 'id')],
            'in_stock' => ['sometimes', 'nullable', 'boolean'],
            'rating_from' => ['sometimes', 'nullable', 'numeric', 'min:0', 'max:5'],
            'sort' => ['sometimes', 'nullable', Rule::enum(ProductSort::class)],
            'per_page' => ['sometimes', 'nullable', 'integer', 'min:1', 'max:100'],
            'page' => ['sometimes', 'nullable', 'integer', 'min:1'],
        ];
    }
}
