<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    public function index(): View
    {
        $progressCourses = collect([
            [
                'title' => 'Bahasa Inggris untuk Percakapan Sehari-hari',
                'level' => 'Menengah',
                'progress' => 72,
                'next' => 'Unit 8: Small Talk di Kantor',
            ],
            [
                'title' => 'TOEFL Preparation: Structure & Reading',
                'level' => 'Lanjutan',
                'progress' => 45,
                'next' => 'Latihan 12: Inference Questions',
            ],
        ])->map(fn ($course) => $course + ['slug' => Str::slug($course['title'])])->all();

        $recommendations = [
            [
                'title' => 'Pronunciation Clinic: Sounds P, B & V',
                'meta' => 'Pelafalan · 12 materi · 3 jam',
                'tag' => 'Cocok untuk levelmu',
            ],
            [
                'title' => 'Listening Lab: Berita & Podcast Harian',
                'meta' => 'Mendengar · 20 materi · 5 jam',
                'tag' => 'Naikkan skor listening',
            ],
            [
                'title' => 'Grammar Sprint: Tenses dalam 7 Hari',
                'meta' => 'Tata bahasa · 14 materi · 4 jam',
                'tag' => 'Perkuat fondasi',
            ],
        ];

        $events = [
            ['date' => '12 Des', 'title' => 'Speaking Club: Travel Stories', 'meta' => '19:00 WIB · Bersama Ms. Sarah · daring'],
            ['date' => '15 Des', 'title' => 'Try Out TOEFL Mini', 'meta' => '09:00 WIB · 40 soal · gratis'],
            ['date' => '20 Des', 'title' => 'Webinar: CV & Interview Inggris', 'meta' => '13:00 WIB · Bersama HRD startup'],
        ];

        return view('home.index', compact('progressCourses', 'recommendations', 'events'));
    }
}
