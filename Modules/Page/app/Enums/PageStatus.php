<?php

namespace Modules\Page\Enums;

use Modules\Blog\Enums\Concerns\HasOptions;

enum PageStatus: string
{
    use HasOptions;

    case ARCHIVED = 'archive';
    case DRAFT = 'draft';
    case PUBLISHED = 'publish';

    public function getLabel(): string
    {
        return match ($this) {
            self::ARCHIVED => 'Archived',
            self::DRAFT => 'Draft',
            self::PUBLISHED => 'Published',
        };
    }
}
