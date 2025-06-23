<?php

namespace Modules\Blog\Enums;

use Modules\Blog\Enums\Concerns\HasOptions;

enum PostVisibility: string
{
    use HasOptions;

    case PRIVATE = 'private';
    case PUBLIC = 'public';

    public function getLabel(): string
    {
        return match ($this) {
            self::PUBLIC => 'Public',
            self::PRIVATE => 'Private',
        };
    }
}
