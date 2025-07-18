<?php

namespace Modules\Blog\Enums\Concerns;

trait HasOptions
{
    public static function asOptions(): array
    {
        return collect(self::cases())
            ->map(function ($enum) {
                return [
                    'label' => $enum->getLabel(),
                    'value' => $enum->value,
                ];
            })->toArray();
    }
}
