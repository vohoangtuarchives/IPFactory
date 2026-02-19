<?php

declare(strict_types=1);

namespace App\Domain\Story\Repositories;

use App\Domain\Story\Entities\Story;

interface StoryRepository
{
    /** @return array<int, Story> */
    public function all(): array;

    public function byId(string $storyId): ?Story;
}
