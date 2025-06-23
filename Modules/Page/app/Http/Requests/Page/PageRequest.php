<?php

namespace Modules\Page\Http\Requests\Page;

use Illuminate\Foundation\Http\FormRequest;

class PageRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'title' => 'required|max:255',
            'subtitle' => 'nullable',
            'slug' => 'nullable|max:255',
            'keywords' => 'nullable|max:1000',
            'meta_description' => 'nullable|max:1000',
            'body' => 'nullable|max:1000|max:1000',
            'status' => 'required|nullable',
            'visibility' => 'required',
            'parent' => 'nullable|exists:pages,id',
            'template' => 'nullable',
            'author_id' => 'nullable',
            'featured_image' => 'nullable',
            'publish_at' => 'nullable',
            'product_type' => 'nullable',
            'rows' => 'nullable',
            'bg_color' => 'nullable',
            'bg_image' => 'nullable',
            'short_description' => 'nullable',
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
}
