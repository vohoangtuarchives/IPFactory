<?php

declare(strict_types=1);

use App\Application\Story\Queries\GetChapterQuery;
use App\Application\Story\Queries\ListStoriesQuery;
use App\Application\Story\UseCases\TrackChapterViewUseCase;
use App\Infrastructure\Http\Controllers\StoryController;
use App\Infrastructure\Messaging\Kafka\KafkaProducer;
use App\Infrastructure\Persistence\InMemory\InMemoryStoryRepository;

$repository = new InMemoryStoryRepository();
$controller = new StoryController(
    new ListStoriesQuery($repository),
    new GetChapterQuery($repository),
    new TrackChapterViewUseCase(new KafkaProducer()),
);

return [
    'GET /api/stories' => [$controller, 'index'],
    'GET /api/stories/{storyId}/chapters/{chapterNumber}' => [$controller, 'showChapter'],
];
