<?php

declare(strict_types=1);

namespace App\Domain\Story\Entities;

use App\Domain\Story\ValueObjects\StoryId;

final readonly class Story
{
    /** @param array<int, Chapter> $chapters */
    public function __construct(
        public StoryId $id,
        public string $title,
        public string $author,
        public string $description,
        public array $chapters,
        public array $tags = [],
    ) {
    }

    public function chapterByNumber(int $number): ?Chapter
    {
        foreach ($this->chapters as $chapter) {
            if ($chapter->number === $number) {
                return $chapter;
            }
        }

        return null;
    }
}
