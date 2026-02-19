# Architecture - Story Reader

## 1) Context

Hệ thống gồm hai bounded context chính:

1. **Reading Experience** (Next.js 16): hiển thị danh sách truyện, đọc chương.
2. **Story Service** (Laravel 12 DDD): cung cấp dữ liệu truyện/chương + phát sự kiện analytics sang Kafka.

## 2) DDD Layers (Backend)

- **Domain Layer**
  - `Story` aggregate gồm chapters.
  - `ChapterViewed` domain event.
  - `StoryRepository` contract.
- **Application Layer**
  - `ListStoriesQuery`.
  - `GetChapterQuery`.
  - `TrackChapterViewUseCase`.
- **Infrastructure Layer**
  - In-memory repository (demo).
  - Kafka producer adapter.
  - HTTP Controller.

## 3) Event Flow

1. Frontend gọi API đọc chương.
2. Backend load chapter từ repository.
3. Backend gọi `TrackChapterViewUseCase`.
4. Use case publish event `story.chapter.viewed.v1` lên Kafka topic.
5. Consumer khác có thể dùng để thống kê trending, gợi ý truyện.

## 4) API Contracts (dự kiến)

- `GET /api/stories`
- `GET /api/stories/{storyId}/chapters/{chapterNumber}`

Response chapter gồm:

- `story` metadata
- `chapter` nội dung
- `navigation.previous | next`
