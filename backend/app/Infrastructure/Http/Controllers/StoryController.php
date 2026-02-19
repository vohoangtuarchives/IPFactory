<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\Controllers;

use App\Application\Story\Queries\GetChapterQuery;
use App\Application\Story\Queries\ListStoriesQuery;
use App\Application\Story\UseCases\TrackChapterViewUseCase;

final readonly class StoryController
{
    public function __construct(
        private ListStoriesQuery $listStories,
        private GetChapterQuery $getChapter,
        private TrackChapterViewUseCase $trackView,
    ) {
    }

    public function index(): array
    {
        return [
            'data' => $this->listStories->execute(),
        ];
    }

    public function showChapter(string $storyId, int $chapterNumber, string $userAgent = 'unknown'): array
    {
        $chapter = $this->getChapter->execute($storyId, $chapterNumber);

        if ($chapter === null) {
            return [
                'status' => 404,
                'message' => 'Story or chapter not found.',
            ];
        }

        $this->trackView->execute($storyId, $chapterNumber, $userAgent);

        return [
            'data' => $chapter,
        ];
    }
}
