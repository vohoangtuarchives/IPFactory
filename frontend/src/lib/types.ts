export type Story = {
  id: string;
  title: string;
  author: string;
  description: string;
  tags: string[];
  chapter_count: number;
};

export type ChapterResponse = {
  story: {
    id: string;
    title: string;
    author: string;
  };
  chapter: {
    number: number;
    title: string;
    content: string;
  };
  navigation: {
    previous: number | null;
    next: number | null;
  };
};
