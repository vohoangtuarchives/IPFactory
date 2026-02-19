import Link from 'next/link';
import { notFound } from 'next/navigation';
import { getChapter } from '@/lib/mock-api';

export default async function ChapterPage({
  params,
}: {
  params: Promise<{ storyId: string; chapterNumber: string }>;
}) {
  const { storyId, chapterNumber } = await params;
  const chapter = await getChapter(storyId, Number(chapterNumber));

  if (!chapter) {
    notFound();
  }

  return (
    <article>
      <Link href="/" style={{ color: '#93c5fd' }}>
        ← Về thư viện
      </Link>
      <h1 style={{ marginBottom: 8 }}>{chapter.story.title}</h1>
      <p style={{ color: '#94a3b8', marginTop: 0 }}>Tác giả: {chapter.story.author}</p>

      <section
        style={{
          marginTop: 20,
          padding: 20,
          borderRadius: 12,
          border: '1px solid #334155',
          background: '#0f172a',
        }}
      >
        <h2 style={{ marginTop: 0 }}>
          Chương {chapter.chapter.number}: {chapter.chapter.title}
        </h2>
        <div className="prose">
          <p>{chapter.chapter.content}</p>
          <p>
            Đây là giao diện mẫu. Khi tích hợp backend Laravel 12, trang này sẽ gọi endpoint
            <code> /api/stories/{'{storyId}'}/chapters/{'{chapterNumber}'}</code> và hệ thống backend sẽ phát sự kiện Kafka
            <code> story.chapter.viewed.v1</code>.
          </p>
        </div>
      </section>

      <nav style={{ marginTop: 16, display: 'flex', gap: 12 }}>
        {chapter.navigation.previous ? (
          <Link href={`/stories/${storyId}/chapters/${chapter.navigation.previous}`} style={{ color: '#c7d2fe' }}>
            ← Chương trước
          </Link>
        ) : null}

        {chapter.navigation.next ? (
          <Link href={`/stories/${storyId}/chapters/${chapter.navigation.next}`} style={{ color: '#c7d2fe' }}>
            Chương sau →
          </Link>
        ) : null}
      </nav>
    </article>
  );
}
