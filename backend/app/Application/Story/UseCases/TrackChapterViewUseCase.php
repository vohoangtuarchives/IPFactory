<?php

declare(strict_types=1);

namespace App\Application\Story\UseCases;

use App\Domain\Story\Events\ChapterViewed;
use App\Infrastructure\Messaging\Kafka\KafkaProducer;

final readonly class TrackChapterViewUseCase
{
    public function __construct(private KafkaProducer $producer)
    {
    }

    public function execute(string $storyId, int $chapterNumber, string $userAgent): void
    {
        $event = new ChapterViewed(
            storyId: $storyId,
            chapterNumber: $chapterNumber,
            userAgent: $userAgent,
            occurredAt: new \DateTimeImmutable(),
        );

        $this->producer->publish(
            topic: 'story.chapter.viewed.v1',
            payload: $event->toPayload(),
            key: $storyId,
        );
    }
}
