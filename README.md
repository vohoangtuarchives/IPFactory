# IPFactory Story Reader Platform

Triển khai mẫu hệ thống web xem truyện theo yêu cầu:

- **Backend:** Laravel 12 style, DDD + Event-driven Kafka.
- **Frontend:** Next.js 16 App Router.

## Cấu trúc

- `backend/`: domain-centric backend structure theo DDD layers.
- `frontend/`: UI đọc truyện với danh sách truyện + trang đọc chương.
- `docs/architecture.md`: mô tả luồng hệ thống.

## Backend (Laravel 12 style)

Các lớp chính:

- `Domain/Story`: Entity, ValueObject, Event, Repository contract.
- `Application/Story`: Query + UseCase.
- `Infrastructure/Persistence/InMemory`: sample repository.
- `Infrastructure/Messaging/Kafka`: producer stub (ghi log file giả lập).
- `Infrastructure/Http/Controllers/StoryController`: trình bày API responses.

## Frontend (Next.js 16)

- Trang `/`: thư viện truyện.
- Trang `/stories/[storyId]/chapters/[chapterNumber]`: giao diện đọc chương.
- `src/lib/mock-api.ts`: mock dữ liệu, tương thích shape backend.

## Chạy local (scaffold)

```bash
cd frontend
npm install
npm run dev
```

Backend hiện ở mức scaffold kiến trúc, có thể tích hợp trực tiếp vào project Laravel 12 thật bằng cách bind qua Service Provider + Route API.
