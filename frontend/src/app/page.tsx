import { StoryCard } from '@/components/story-card';
import { getStories } from '@/lib/mock-api';

export default async function HomePage() {
  const stories = await getStories();

  return (
    <section>
      <header>
        <p style={{ color: '#a5b4fc', marginBottom: 8 }}>Next.js 16 + Laravel DDD Kafka Architecture</p>
        <h1 style={{ fontSize: 36, margin: 0 }}>Kho truyện IP Factory</h1>
      </header>
      <div
        style={{
          marginTop: 24,
          display: 'grid',
          gridTemplateColumns: 'repeat(auto-fit, minmax(280px, 1fr))',
          gap: 16,
        }}
      >
        {stories.map((story) => (
          <StoryCard key={story.id} story={story} />
        ))}
      </div>
    </section>
  );
}
