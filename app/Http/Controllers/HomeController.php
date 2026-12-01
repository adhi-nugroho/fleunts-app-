<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $stats = [
            ['label' => 'Kursus aktif', 'value' => 4, 'hint' => '2 hampir selesai'],
            ['label' => 'Jam belajar', 'value' => '18,5', 'hint' => 'minggu ini 3,2 jam'],
            ['label' => 'Sertifikat', 'value' => 2, 'hint' => '1 menunggu verifikasi'],
            ['label' => 'Runtutan harian', 'value' => '12 hari', 'hint' => 'rekor pribadimu'],
        ];

        $continueCourses = [
            [
                'title' => 'Bahasa Inggris untuk Percakapan Sehari-hari',
                'level' => 'Menengah',
                'progress' => 72,
                'next' => 'Unit 8: Small Talk di Kantor',
                'minutes_left' => 25,
                'color' => 'emerald',
            ],
            [
                'title' => 'TOEFL Preparation: Structure & Reading',
                'level' => 'Lanjutan',
                'progress' => 45,
                'next' => 'Latihan 12: Inference Questions',
                'minutes_left' => 40,
                'color' => 'sky',
            ],
            [
                'title' => 'Business Writing & Email Profesional',
                'level' => 'Dasar',
                'progress' => 18,
                'next' => 'Unit 2: Formal vs Informal Tone',
                'minutes_left' => 15,
                'color' => 'amber',
            ],
        ];

        $schedule = [
            ['time' => '19:00', 'title' => 'Live class: Speaking Club', 'meta' => 'Bersama Ms. Sarah · 45 mnt'],
            ['time' => 'Besok', 'title' => 'Kuis Unit 8: Small Talk', 'meta' => '20 soal · tenggat 23:59'],
        ];

        return view('home.index', compact('stats', 'continueCourses', 'schedule'));
    }
}
