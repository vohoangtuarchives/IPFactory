<?php

declare(strict_types=1);

namespace App\Domain\Story\ValueObjects;

final readonly class StoryId
{
    public function __construct(public string $value)
    {
        if ($value === '') {
            throw new \InvalidArgumentException('Story id cannot be empty');
        }
    }
}
