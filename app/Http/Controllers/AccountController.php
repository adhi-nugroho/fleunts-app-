<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function show(Request $request): View
    {
        $user = [
            'name' => 'Adhi Nugroho',
            'headline' => 'English Learner · Level Menengah',
            'xp' => 2450,
            'joined' => 'Bergabung sejak 2024',
            'location' => 'Kabupaten Banjarnegara',
            'about' => 'Fokus meningkatkan speaking dan TOEFL. Target skor 550 tahun ini.',
        ];

        $tab = $request->query('tab', 'kursus');

        $tabs = [
            ['key' => 'kursus', 'label' => 'Kursus', 'count' => 4],
            ['key' => 'event', 'label' => 'Event', 'count' => 2],
        ];

        $courses = [
            [
                'status' => 'Lulus',
                'title' => 'Bahasa Inggris untuk Percakapan Sehari-hari',
                'hours' => '24 Jam',
                'rating' => '4,9',
                'level' => 'Menengah',
                'description' => 'Percakapan sehari-hari dari perkenalan sampai small talk kantor. Latihan speaking tiap unit dengan umpan balik tutor.',
                'progress' => 100,
            ],
            [
                'status' => 'Berjalan',
                'title' => 'TOEFL Preparation: Structure & Reading',
                'hours' => '30 Jam',
                'rating' => '4,8',
                'level' => 'Lanjutan',
                'description' => 'Strategi structure dan reading TOEFL. Latihan soal per tipe dengan pembahasan dan try out berkala.',
                'progress' => 45,
            ],
        ];

        return view('account.show', compact('user', 'tab', 'tabs', 'courses'));
    }
}
