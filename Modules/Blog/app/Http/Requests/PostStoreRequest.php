<?php

namespace Modules\Blog\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Blog\Enums\PostStatus;
use Modules\Blog\Enums\PostVisibility;

class PostStoreRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'author_id' => ['required', 'exists:users,id'],
            'title' => ['required','string','max:255'],
            'slug' => ['required','string','max:255', 'unique:blog_posts,slug'],
            'body' => ['required','string'],
            'featured_image_path' => ['nullable'],
            'publish_at' => ['sometimes', 'nullable', 'date_format:Y-m-d\TH:i'],
            'status' => [
                'required',
                Rule::enum(PostStatus::class)
                    ->only([
                        PostStatus::DRAFT,
                        PostStatus::PUBLISHED,
                    ]),
            ],
            'visibility' => ['required', Rule::enum(PostVisibility::class)],
            'categories' => ['nullable', 'array'],
            'categories.*' => ['nullable', 'exists:blog_categories,id'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['nullable', 'exists:blog_tags,id'],
            'seo_keywords' => ['nullable', 'string'],
            'seo_description' => ['nullable', 'string'],
            'is_premium' => ['nullable', 'boolean'],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
