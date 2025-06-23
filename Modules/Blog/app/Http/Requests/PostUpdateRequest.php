<?php

namespace Modules\Blog\Http\Requests;

use Illuminate\Validation\Rule;
use Modules\Blog\Enums\PostStatus;
use Modules\Blog\Http\Requests\PostStoreRequest;

class PostUpdateRequest extends PostStoreRequest
{
    public function rules(): array
    {
        $rules = parent::rules();

        $rules['slug'] = ['required', 'unique:blog_posts,slug,'.$this->post->id];
        $rules['status'] = [
            'required',
            Rule::enum(PostStatus::class)
                ->only([
                    PostStatus::ARCHIVED,
                    PostStatus::PUBLISHED,
                ]),
        ];

        return $rules;
    }

    public function authorize(): bool
    {
        return true;
    }
}
