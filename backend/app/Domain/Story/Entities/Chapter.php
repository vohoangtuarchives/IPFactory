<?php

declare(strict_types=1);

namespace App\Domain\Story\Entities;

final readonly class Chapter
{
    public function __construct(
        public int $number,
        public string $title,
        public string $content,
    ) {
    }
}
