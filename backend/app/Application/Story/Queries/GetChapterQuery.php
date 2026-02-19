<?php

declare(strict_types=1);

namespace App\Application\Story\Queries;

use App\Domain\Story\Repositories\StoryRepository;

final readonly class GetChapterQuery
{
    public function __construct(private StoryRepository $stories)
    {
    }

    public function execute(string $storyId, int $chapterNumber): ?array
    {
        $story = $this->stories->byId($storyId);

        if ($story === null) {
            return null;
        }

        $chapter = $story->chapterByNumber($chapterNumber);

        if ($chapter === null) {
            return null;
        }

        return [
            'story' => [
                'id' => $story->id->value,
                'title' => $story->title,
                'author' => $story->author,
            ],
            'chapter' => [
                'number' => $chapter->number,
                'title' => $chapter->title,
                'content' => $chapter->content,
            ],
            'navigation' => [
                'previous' => $chapter->number > 1 ? $chapter->number - 1 : null,
                'next' => $chapter->number < count($story->chapters) ? $chapter->number + 1 : null,
            ],
        ];
    }
}
