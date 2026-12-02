<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class LearningPathController extends Controller
{
    public static function programs(): array
    {
        return [
            ['name' => 'Active English', 'slug' => 'active-english'],
            ['name' => 'FluentKidz', 'slug' => 'fluentkidz'],
            ['name' => 'TOEFL ITP', 'slug' => 'toefl-itp'],
            ['name' => 'TOEIC', 'slug' => 'toeic'],
            ['name' => 'Duolingo English Test', 'slug' => 'duolingo-english-test'],
            ['name' => 'IELTS Academic', 'slug' => 'ielts-academic'],
            ['name' => 'IELTS General', 'slug' => 'ielts-general'],
            ['name' => 'TOEFL iBT', 'slug' => 'toefl-ibt'],
            ['name' => 'Pearson PTE', 'slug' => 'pearson-pte'],
        ];
    }

    public function index(): View
    {
        return view('learning-paths.index', ['programs' => self::programs()]);
    }
}
