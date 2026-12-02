<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\ForumCategory;
use App\Models\Program;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@fluentz.test'],
            ['name' => 'Admin Fluentz', 'password' => 'password', 'role' => 'admin'],
        );

        $programs = [
            'Active English',
            'FluentKidz',
            'TOEFL ITP',
            'TOEIC',
            'Duolingo English Test',
            'IELTS Academic',
            'IELTS General',
            'TOEFL iBT',
            'Pearson PTE',
        ];

        foreach ($programs as $name) {
            Program::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name]);
        }

        foreach ([
            'FC Football',
            'FC Movies',
            'FC News',
            'FC VideoGames',
            'Weekly Forum',
            'Weekly Forum with Native Speaker',
        ] as $name) {
            ForumCategory::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name]);
        }

        $courses = [
            ['Active English', 'Bahasa Inggris untuk Percakapan Sehari-hari', 'Ms. Sarah', 'Menengah', 'B1'],
            ['TOEFL ITP', 'TOEFL Preparation: Structure & Reading', 'Mr. Andi', 'Lanjutan', 'B2'],
            ['Active English', 'Business Writing & Email Profesional', 'Ms. Lina', 'Dasar', 'A2'],
            ['Active English', 'Pronunciation Clinic: Sounds P, B & V', 'Mr. John', 'Dasar', 'A1'],
            ['Active English', 'Listening Lab: Berita & Podcast Harian', 'Ms. Sarah', 'Menengah', 'B1'],
        ];

        foreach ($courses as [$program, $title, $tutor, $level, $cefr]) {
            Course::firstOrCreate(
                ['title' => $title],
                [
                    'program_id' => Program::where('slug', Str::slug($program))->value('id'),
                    'tutor' => $tutor,
                    'level' => $level,
                    'cefr' => $cefr,
                ],
            );
        }
    }
}
