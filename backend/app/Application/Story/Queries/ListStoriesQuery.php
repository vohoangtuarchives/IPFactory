<?php

declare(strict_types=1);

namespace App\Application\Story\Queries;

use App\Domain\Story\Repositories\StoryRepository;

final readonly class ListStoriesQuery
{
    public function __construct(private StoryRepository $stories)
    {
    }

    public function execute(): array
    {
        return array_map(static fn ($story) => [
            'id' => $story->id->value,
            'title' => $story->title,
            'author' => $story->author,
            'description' => $story->description,
            'tags' => $story->tags,
            'chapter_count' => count($story->chapters),
        ], $this->stories->all());
    }
}
