import Link from 'next/link';
import { Story } from '@/lib/types';

export function StoryCard({ story }: { story: Story }) {
  return (
    <article className="rounded-xl border border-slate-700 bg-slate-900 p-5">
      <h2 className="text-xl font-semibold text-slate-100">{story.title}</h2>
      <p className="mt-1 text-sm text-slate-400">{story.author}</p>
      <p className="mt-3 text-slate-300">{story.description}</p>
      <div className="mt-3 flex gap-2">
        {story.tags.map((tag) => (
          <span key={tag} className="rounded-full bg-indigo-600/25 px-3 py-1 text-xs text-indigo-200">
            #{tag}
          </span>
        ))}
      </div>
      <Link
        href={`/stories/${story.id}/chapters/1`}
        className="mt-5 inline-block rounded-md bg-indigo-500 px-4 py-2 font-medium text-white"
      >
        Đọc từ chương 1 ({story.chapter_count} chương)
      </Link>
    </article>
  );
}
