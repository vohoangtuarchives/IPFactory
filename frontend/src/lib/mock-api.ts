import { ChapterResponse, Story } from './types';

const stories: Story[] = [
  {
    id: 'reincarnated-blacksmith',
    title: 'Thợ Rèn Tái Sinh',
    author: 'IP Factory Studio',
    description: 'Một thợ rèn huyền thoại sống lại ở thế giới ma pháp.',
    tags: ['fantasy', 'action', 'system'],
    chapter_count: 3,
  },
  {
    id: 'immortal-archive',
    title: 'Tàng Kinh Các Bất Tử',
    author: 'IP Factory Studio',
    description: 'Người giữ thư viện cổ bước vào vòng xoáy tranh đoạt công pháp.',
    tags: ['cultivation', 'mystery'],
    chapter_count: 2,
  },
];

const chapters: Record<string, ChapterResponse[]> = {
  'reincarnated-blacksmith': [
    {
      story: { id: 'reincarnated-blacksmith', title: 'Thợ Rèn Tái Sinh', author: 'IP Factory Studio' },
      chapter: { number: 1, title: 'Khởi đầu ở xưởng rèn', content: 'Lửa lò rèn bùng lên khi cậu mở mắt ở thế giới mới...' },
      navigation: { previous: null, next: 2 },
    },
    {
      story: { id: 'reincarnated-blacksmith', title: 'Thợ Rèn Tái Sinh', author: 'IP Factory Studio' },
      chapter: { number: 2, title: 'Nhiệm vụ đầu tiên', content: 'Hệ thống giao nhiệm vụ chế tạo thanh kiếm cấp sử thi...' },
      navigation: { previous: 1, next: 3 },
    },
    {
      story: { id: 'reincarnated-blacksmith', title: 'Thợ Rèn Tái Sinh', author: 'IP Factory Studio' },
      chapter: { number: 3, title: 'Khai mở kỹ năng', content: 'Một nhát búa tạo ra rung chấn làm kinh động cả thành phố...' },
      navigation: { previous: 2, next: null },
    },
  ],
  'immortal-archive': [
    {
      story: { id: 'immortal-archive', title: 'Tàng Kinh Các Bất Tử', author: 'IP Factory Studio' },
      chapter: { number: 1, title: 'Trang sách bị nguyền', content: 'Cuộn trục cổ tự mở ra và nuốt lấy linh lực của hắn...' },
      navigation: { previous: null, next: 2 },
    },
    {
      story: { id: 'immortal-archive', title: 'Tàng Kinh Các Bất Tử', author: 'IP Factory Studio' },
      chapter: { number: 2, title: 'Khách viếng đêm mưa', content: 'Một vị khách lạ mang đến bí mật về tầng cấm...' },
      navigation: { previous: 1, next: null },
    },
  ],
};

export async function getStories(): Promise<Story[]> {
  return stories;
}

export async function getChapter(storyId: string, chapterNumber: number): Promise<ChapterResponse | null> {
  return chapters[storyId]?.find((item) => item.chapter.number === chapterNumber) ?? null;
}
