<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\InMemory;

use App\Domain\Story\Entities\Chapter;
use App\Domain\Story\Entities\Story;
use App\Domain\Story\Repositories\StoryRepository;
use App\Domain\Story\ValueObjects\StoryId;

final class InMemoryStoryRepository implements StoryRepository
{
    public function all(): array
    {
        return array_values($this->stories());
    }

    public function byId(string $storyId): ?Story
    {
        return $this->stories()[$storyId] ?? null;
    }

    /** @return array<string, Story> */
    private function stories(): array
    {
        return [
            'reincarnated-blacksmith' => new Story(
                id: new StoryId('reincarnated-blacksmith'),
                title: 'Thợ Rèn Tái Sinh',
                author: 'IP Factory Studio',
                description: 'Một thợ rèn huyền thoại sống lại ở thế giới ma pháp.',
                tags: ['fantasy', 'action', 'system'],
                chapters: [
                    new Chapter(1, 'Khởi đầu ở xưởng rèn', 'Lửa lò rèn bùng lên khi cậu mở mắt ở thế giới mới...'),
                    new Chapter(2, 'Nhiệm vụ đầu tiên', 'Hệ thống giao nhiệm vụ chế tạo thanh kiếm cấp sử thi...'),
                    new Chapter(3, 'Khai mở kỹ năng', 'Một nhát búa tạo ra rung chấn làm kinh động cả thành phố...'),
                ],
            ),
            'immortal-archive' => new Story(
                id: new StoryId('immortal-archive'),
                title: 'Tàng Kinh Các Bất Tử',
                author: 'IP Factory Studio',
                description: 'Người giữ thư viện cổ bước vào vòng xoáy tranh đoạt công pháp.',
                tags: ['cultivation', 'mystery'],
                chapters: [
                    new Chapter(1, 'Trang sách bị nguyền', 'Cuộn trục cổ tự mở ra và nuốt lấy linh lực của hắn...'),
                    new Chapter(2, 'Khách viếng đêm mưa', 'Một vị khách lạ mang đến bí mật về tầng cấm...'),
                ],
            ),
        ];
    }
}
