<?php

declare(strict_types=1);

namespace App\Domain\Story\Events;

final readonly class ChapterViewed
{
    public function __construct(
        public string $storyId,
        public int $chapterNumber,
        public string $userAgent,
        public \DateTimeImmutable $occurredAt,
    ) {
    }

    public function toPayload(): array
    {
        return [
            'story_id' => $this->storyId,
            'chapter_number' => $this->chapterNumber,
            'user_agent' => $this->userAgent,
            'occurred_at' => $this->occurredAt->format(DATE_ATOM),
        ];
    }
}
