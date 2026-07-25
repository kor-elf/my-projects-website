<?php declare(strict_types=1);

namespace App\Http\Requests\Admin\Projects\DocumentationCategories;

use Illuminate\Foundation\Http\FormRequest;

final class CreateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'category' => ['nullable', 'integer', 'min:1'],
        ];
    }
}
