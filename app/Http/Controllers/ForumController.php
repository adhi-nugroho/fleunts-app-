<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ForumController extends Controller
{
    private function categories(): array
    {
        return [
            ['name' => 'FC Football', 'slug' => 'fc-football', 'threads_count' => 12],
            ['name' => 'FC Movies', 'slug' => 'fc-movies', 'threads_count' => 8],
            ['name' => 'FC News', 'slug' => 'fc-news', 'threads_count' => 5],
            ['name' => 'FC VideoGames', 'slug' => 'fc-videogames', 'threads_count' => 9],
            ['name' => 'Weekly Forum', 'slug' => 'weekly-forum', 'threads_count' => 15],
            ['name' => 'Weekly Forum with Native Speaker', 'slug' => 'weekly-native', 'threads_count' => 6],
        ];
    }

    private function threads(): array
    {
        return [
            ['id' => 1, 'title' => 'How do you describe a football match in English?', 'user' => 'Rina', 'replies' => 8, 'time' => '2 jam lalu', 'body' => 'Hi everyone! I watched the match last night and want to tell my friend about it in English. What vocabulary do you usually use for goals, fouls, and comebacks?'],
            ['id' => 2, 'title' => 'Favorite English movies for learning slang', 'user' => 'Budi', 'replies' => 5, 'time' => '5 jam lalu', 'body' => 'I learn a lot of slang from movies. What movies do you recommend for casual daily conversation?'],
            ['id' => 3, 'title' => 'How to disagree politely in a discussion?', 'user' => 'Ms. Sarah', 'replies' => 12, 'time' => '1 hari lalu', 'body' => 'In this week forum we will practice giving opinions and disagreeing politely. Share one sentence you would say when you disagree with a friend.'],
        ];
    }

    private function replies(): array
    {
        return [
            ['user' => 'Dimas', 'time' => '1 jam lalu', 'body' => 'I usually say "what a stunning goal!" for a great goal, and "that was a harsh tackle" for a bad foul. Hope it helps!'],
            ['user' => 'Ms. Sarah', 'time' => '40 menit lalu', 'body' => 'Great examples! Try also "they pulled off an amazing comeback" when a team wins from behind.'],
        ];
    }

    public function index(): View
    {
        $categories = collect($this->categories())->map(fn ($c) => (object) $c);

        return view('forum.index', compact('categories'));
    }

    public function category(string $slug): View
    {
        $data = collect($this->categories())->firstWhere('slug', $slug);
        abort_unless($data, 404);
        $category = (object) $data;

        $threads = collect($this->threads())->map(fn ($t) => (object) [
            'id' => $t['id'],
            'title' => $t['title'],
            'user' => (object) ['name' => $t['user']],
            'replies_count' => $t['replies'],
            'created_at' => now()->subHours(2),
            'created_human' => $t['time'],
        ]);

        return view('forum.category', compact('category', 'threads'));
    }

    public function thread(string $slug, int $threadId): View
    {
        $data = collect($this->categories())->firstWhere('slug', $slug);
        abort_unless($data, 404);
        $category = (object) $data;

        $t = collect($this->threads())->firstWhere('id', $threadId);
        abort_unless($t, 404);

        $thread = (object) [
            'id' => $t['id'],
            'title' => $t['title'],
            'body' => $t['body'],
            'user' => (object) ['name' => $t['user']],
            'created_human' => $t['time'],
            'is_locked' => false,
            'replies' => collect($this->replies())->map(fn ($r) => (object) [
                'user' => (object) ['name' => $r['user']],
                'created_human' => $r['time'],
                'body' => $r['body'],
            ]),
        ];

        return view('forum.thread', compact('category', 'thread'));
    }
}
