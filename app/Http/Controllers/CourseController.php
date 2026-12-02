<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CourseController extends Controller
{
    private function courses(): array
    {
        return [
            ['program' => 'active-english', 'title' => 'Bahasa Inggris untuk Percakapan Sehari-hari', 'tutor' => 'Ms. Sarah', 'level' => 'Menengah', 'category' => 'Speaking', 'progress' => 72, 'tab' => 'semua'],
            ['program' => 'toefl-itp', 'title' => 'TOEFL Preparation: Structure & Reading', 'tutor' => 'Mr. Andi', 'level' => 'Lanjutan', 'category' => 'TOEFL', 'progress' => 45, 'tab' => 'semua'],
            ['program' => 'active-english', 'title' => 'Business Writing & Email Profesional', 'tutor' => 'Ms. Lina', 'level' => 'Dasar', 'category' => 'Writing', 'progress' => 18, 'tab' => 'semua'],
            ['program' => 'active-english', 'title' => 'Pronunciation Clinic: Sounds P, B & V', 'tutor' => 'Mr. John', 'level' => 'Dasar', 'category' => 'Speaking', 'progress' => 100, 'tab' => 'selesai'],
            ['program' => 'active-english', 'title' => 'Listening Lab: Berita & Podcast Harian', 'tutor' => 'Ms. Sarah', 'level' => 'Menengah', 'category' => 'Listening', 'progress' => 0, 'tab' => 'wishlist'],
        ];
    }

    public function index(Request $request): View
    {
        $tab = $request->query('tab', 'semua');
        $q = trim($request->query('q', ''));
        $category = $request->query('kategori', 'Semua');
        $level = $request->query('kemajuan', 'Semua');
        $tutor = $request->query('instruktur', 'Semua');
        $sort = $request->query('sort', 'terakhir');
        $program = $request->query('program', '');

        $programName = collect(LearningPathController::programs())->firstWhere('slug', $program)['name'] ?? null;

        $all = $this->courses();

        $tabs = [
            ['key' => 'semua', 'label' => 'Semua kursus'],
            ['key' => 'berjalan', 'label' => 'Sedang berjalan'],
            ['key' => 'wishlist', 'label' => 'Wishlist'],
            ['key' => 'selesai', 'label' => 'Selesai'],
        ];

        $courses = collect($all)
            ->when($tab === 'berjalan', fn ($c) => $c->where('progress', '>', 0)->where('progress', '<', 100))
            ->when($tab === 'selesai', fn ($c) => $c->where('progress', 100))
            ->when($tab === 'wishlist', fn ($c) => $c->where('tab', 'wishlist'))
            ->when($program !== '', fn ($c) => $c->where('program', $program))
            ->when($category !== 'Semua', fn ($c) => $c->where('category', $category))
            ->when($level !== 'Semua', fn ($c) => $c->where('level', $level))
            ->when($tutor !== 'Semua', fn ($c) => $c->where('tutor', $tutor))
            ->when($q !== '', fn ($c) => $c->filter(fn ($x) => str_contains(strtolower($x['title']), strtolower($q))))
            ->when($sort === 'nama', fn ($c) => $c->sortBy('title'))
            ->when($sort === 'progres', fn ($c) => $c->sortByDesc('progress'))
            ->map(fn ($c) => (object) ($c + ['slug' => Str::slug($c['title'])]));

        $filterOptions = [
            'kategori' => collect($all)->pluck('category')->unique()->sort()->values(),
            'kemajuan' => collect($all)->pluck('level')->unique()->values(),
            'instruktur' => collect($all)->pluck('tutor')->unique()->sort()->values(),
        ];

        return view('courses.index', compact('tab', 'tabs', 'courses', 'q', 'category', 'level', 'tutor', 'sort', 'filterOptions', 'program', 'programName'));
    }

    public function catalog(): View
    {
        $courses = collect($this->courses())
            ->map(fn ($course) => (object) ($course + ['slug' => Str::slug($course['title'])]));

        $programs = collect(LearningPathController::programs())->pluck('name', 'slug');

        return view('kelas.index', compact('courses', 'programs'));
    }

    public function show(string $course): RedirectResponse
    {
        $this->findCourse($course);

        return redirect()->route('courses.modules.show', [$course, $this->modules()[0]['slug']]);
    }

    public function module(string $course, string $module): View
    {
        return $this->page($this->findCourse($course), $this->modules(), $module, null, null);
    }

    public function lesson(string $course, string $lesson): View
    {
        return $this->page($this->findCourse($course), $this->modules(), null, 'lesson', $lesson);
    }

    public function quiz(string $course, string $quiz): View
    {
        return $this->page($this->findCourse($course), $this->modules(), null, 'quiz', $quiz);
    }

    private function page(array $course, array $modules, ?string $moduleSlug, ?string $type, ?string $itemSlug): View
    {
        $current = null;
        $item = null;

        foreach ($modules as $module) {
            if ($module['slug'] === $moduleSlug) {
                $current = $module;
            }

            foreach ($module['items'] as $candidate) {
                if ($candidate['slug'] === $itemSlug && $candidate['type'] === $type) {
                    $current = $module;
                    $item = $candidate;
                }
            }
        }

        abort_if($current === null, 404);

        [$prev, $next] = $this->neighbours($course, $modules, $item);

        return view('courses.show', compact('course', 'modules', 'current', 'item', 'prev', 'next'));
    }

    private function neighbours(array $course, array $modules, ?array $item): array
    {
        if ($item === null) {
            return [null, null];
        }

        $flat = collect($modules)->flatMap(fn ($module) => $module['items'])->values();
        $index = $flat->search(fn ($candidate) => $candidate['slug'] === $item['slug']);

        if ($index === false) {
            return [null, null];
        }

        $link = fn (array $candidate) => [
            'title' => $candidate['title'],
            'url' => route(
                $candidate['type'] === 'lesson' ? 'courses.lessons.show' : 'courses.quizzes.show',
                [$course['slug'], $candidate['slug']]
            ),
        ];

        return [
            $index > 0 ? $link($flat[$index - 1]) : null,
            $flat->has($index + 1) ? $link($flat[$index + 1]) : null,
        ];
    }

    private function findCourse(string $slug): array
    {
        $course = collect($this->courses())->first(fn ($candidate) => Str::slug($candidate['title']) === $slug);

        abort_if($course === null, 404);

        return $course + ['slug' => $slug];
    }

    private function modules(): array
    {
        return [
            [
                'slug' => 'perkenalan',
                'title' => 'Module 1 · Perkenalan & Sapaan',
                'description' => 'Mulai dari sapaan yang paling sering dipakai, lalu latih memperkenalkan diri di situasi formal dan santai.',
                'items' => [
                    [
                        'type' => 'lesson',
                        'slug' => 'sapaan-dasar',
                        'title' => 'Sapaan & Perkenalan Diri',
                        'format' => 'text',
                        'duration' => '8 menit',
                        'done' => true,
                        'body' => [
                            'Sapaan adalah pintu pertama percakapan. Dalam bahasa Inggris, pilihan sapaan menentukan nada: "Hi" terasa santai, "Good morning" lebih formal, dan "How do you do?" nyaris hanya dipakai di situasi resmi.',
                            'Saat memperkenalkan diri, urutannya sederhana: nama, asal, lalu konteks. Contoh: "Hi, I am Adhi. I am from Bandung, and I work as a designer." Cukup satu kalimat, jangan menumpuk semua informasi sekaligus.',
                            'Kalau lupa atau tidak mendengar nama lawan bicara, tidak perlu mengangguk saja. Cukup bilang: "Sorry, could you repeat your name?" Itu sopan dan jauh lebih baik daripada salah memanggil nama.',
                        ],
                        'tips' => [
                            'Ucapkan nama dengan tempo lebih lambat, orang asing sering butuh sekali dengar ulang.',
                            'Hindari "Nice to meet you too" sebelum lawan bicara mengucapkannya.',
                        ],
                    ],
                    [
                        'type' => 'lesson',
                        'slug' => 'video-introducing',
                        'title' => 'Video: Introducing Yourself',
                        'format' => 'video',
                        'duration' => '3 menit',
                        'done' => false,
                        'video' => 'introducing-yourself.mp4',
                        'body' => [
                            'Perhatikan bagaimana pembicara di video memecah perkenalan menjadi tiga bagian pendek, lalu memberi jeda supaya lawan bicara bisa bertanya.',
                        ],
                    ],
                    [
                        'type' => 'quiz',
                        'slug' => 'kuis-perkenalan',
                        'title' => 'Kuis Module 1',
                        'duration' => '10 menit',
                        'questions' => 10,
                        'passing' => 70,
                        'max_attempts' => 3,
                        'attempts' => [],
                    ],
                ],
            ],
            [
                'slug' => 'small-talk',
                'title' => 'Module 2 · Small Talk di Kantor',
                'description' => 'Menjaga percakapan tetap hidup tanpa masuk ke topik sensitif. Fokus pada pertanyaan pembuka dan cara mendengarkan.',
                'items' => [
                    [
                        'type' => 'lesson',
                        'slug' => 'topik-aman',
                        'title' => 'Topik Aman untuk Small Talk',
                        'format' => 'text',
                        'duration' => '6 menit',
                        'done' => true,
                        'body' => [
                            'Topik aman di kantor: cuaca, perjalanan ke kantor, makanan, akhir pekan, dan proyek yang sedang dikerjakan. Topik yang sebaiknya dihindari: gaji, agama, politik, dan kondisi kesehatan orang lain.',
                            'Pertanyaan pembuka yang jarang gagal: "How was your weekend?" atau "Did you try the new place downstairs?" Keduanya mudah dijawab singkat dan gampang dikembangkan.',
                        ],
                        'tips' => [
                            'Setelah bertanya, beri jeda. Jangan langsung menyiapkan jawaban sendiri.',
                        ],
                    ],
                    [
                        'type' => 'lesson',
                        'slug' => 'video-pantry',
                        'title' => 'Video: Percakapan di Pantry',
                        'format' => 'video',
                        'duration' => '4 menit',
                        'done' => false,
                        'video' => 'percakapan-pantry.mp4',
                        'body' => [
                            'Contoh percakapan dua rekan kerja di pantry: membuka topik, memberi respons singkat, lalu menutup percakapan dengan sopan.',
                        ],
                    ],
                    [
                        'type' => 'quiz',
                        'slug' => 'kuis-small-talk',
                        'title' => 'Kuis Module 2',
                        'duration' => '10 menit',
                        'questions' => 8,
                        'passing' => 70,
                        'max_attempts' => 3,
                        'attempts' => [
                            ['date' => '28 Nov 2026', 'score' => 80, 'passed' => true],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'telepon-email',
                'title' => 'Module 3 · Telepon & Email',
                'description' => 'Frasa baku untuk menelepon, meninggalkan pesan, dan menulis email kerja yang jelas serta tidak bertele-tele.',
                'items' => [
                    [
                        'type' => 'lesson',
                        'slug' => 'frasa-telepon',
                        'title' => 'Frasa Baku Menelepon',
                        'format' => 'text',
                        'duration' => '7 menit',
                        'done' => false,
                        'body' => [
                            'Menelepon dalam bahasa Inggris hampir selalu memakai frasa yang sama. "This is Adhi speaking" untuk memperkenalkan diri, "Could I speak to ...?" untuk meminta orang tertentu, dan "Could you hold for a moment?" untuk meminta waktu.',
                            'Kalau sambungan kurang jelas, jangan menebak. Minta ulang: "Sorry, the line is not clear. Could you repeat that?"',
                        ],
                        'tips' => [
                            'Siapkan satu kalimat pembuka sebelum menelepon, supaya tidak terbata di awal.',
                        ],
                    ],
                    [
                        'type' => 'quiz',
                        'slug' => 'kuis-telepon',
                        'title' => 'Kuis Module 3',
                        'duration' => '12 menit',
                        'questions' => 12,
                        'passing' => 70,
                        'max_attempts' => 3,
                        'attempts' => [
                            ['date' => '21 Nov 2026', 'score' => 50, 'passed' => false],
                            ['date' => '25 Nov 2026', 'score' => 75, 'passed' => true],
                        ],
                    ],
                ],
            ],
        ];
    }
}
