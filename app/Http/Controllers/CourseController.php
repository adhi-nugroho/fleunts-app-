<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseController extends Controller
{
    private function courses(): array
    {
        return [
            ['title' => 'Bahasa Inggris untuk Percakapan Sehari-hari', 'tutor' => 'Ms. Sarah', 'level' => 'Menengah', 'category' => 'Speaking', 'progress' => 72, 'tab' => 'semua'],
            ['title' => 'TOEFL Preparation: Structure & Reading', 'tutor' => 'Mr. Andi', 'level' => 'Lanjutan', 'category' => 'TOEFL', 'progress' => 45, 'tab' => 'semua'],
            ['title' => 'Business Writing & Email Profesional', 'tutor' => 'Ms. Lina', 'level' => 'Dasar', 'category' => 'Writing', 'progress' => 18, 'tab' => 'semua'],
            ['title' => 'Pronunciation Clinic: Sounds P, B & V', 'tutor' => 'Mr. John', 'level' => 'Dasar', 'category' => 'Speaking', 'progress' => 100, 'tab' => 'selesai'],
            ['title' => 'Listening Lab: Berita & Podcast Harian', 'tutor' => 'Ms. Sarah', 'level' => 'Menengah', 'category' => 'Listening', 'progress' => 0, 'tab' => 'wishlist'],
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
            ->when($category !== 'Semua', fn ($c) => $c->where('category', $category))
            ->when($level !== 'Semua', fn ($c) => $c->where('level', $level))
            ->when($tutor !== 'Semua', fn ($c) => $c->where('tutor', $tutor))
            ->when($q !== '', fn ($c) => $c->filter(fn ($x) => str_contains(strtolower($x['title']), strtolower($q))))
            ->when($sort === 'nama', fn ($c) => $c->sortBy('title'))
            ->when($sort === 'progres', fn ($c) => $c->sortByDesc('progress'))
            ->map(fn ($c) => (object) $c);

        $filterOptions = [
            'kategori' => collect($all)->pluck('category')->unique()->sort()->values(),
            'kemajuan' => collect($all)->pluck('level')->unique()->values(),
            'instruktur' => collect($all)->pluck('tutor')->unique()->sort()->values(),
        ];

        return view('courses.index', compact('tab', 'tabs', 'courses', 'q', 'category', 'level', 'tutor', 'sort', 'filterOptions'));
    }
}
