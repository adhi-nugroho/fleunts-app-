<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function show(Request $request): View
    {
        $tab = $request->query('tab', 'profil');

        $tabs = [
            ['key' => 'profil', 'label' => 'Profil', 'icon' => 'user'],
            ['key' => 'data-pribadi', 'label' => 'Data Pribadi', 'icon' => 'id-card'],
            ['key' => 'akun', 'label' => 'Akun', 'icon' => 'circle-user'],
            ['key' => 'academy', 'label' => 'Academy', 'icon' => 'graduation-cap'],
        ];

        $profile = [
            'name' => 'adhi nugroho',
            'username' => 'arunikaxadhin',
            'email' => 'adhin5045@gmail.com',
            'headline' => 'English Learner · Level Menengah',
        ];

        $personal = [
            'phone' => '7717172159',
            'city_now' => 'Kabupaten Banjarnegara',
            'birth_place' => 'Kabupaten Sukoharjo',
            'birth_date' => '24-06-2003',
            'gender' => 'Laki-laki',
            'education' => 'SMK',
            'job' => 'Pekerja Lepas / Freelance',
            'company' => 'SMKN 1 BAWANG',
        ];

        $interests = [
            ['label' => 'Speaking', 'icon' => 'microphone', 'active' => true],
            ['label' => 'Listening', 'icon' => 'headphones', 'active' => true],
            ['label' => 'Reading', 'icon' => 'book-open', 'active' => false],
            ['label' => 'Writing', 'icon' => 'pen', 'active' => false],
            ['label' => 'Grammar', 'icon' => 'spell-check', 'active' => true],
            ['label' => 'Vocabulary', 'icon' => 'language', 'active' => false],
            ['label' => 'TOEFL', 'icon' => 'graduation-cap', 'active' => true],
            ['label' => 'IELTS', 'icon' => 'certificate', 'active' => false],
        ];

        return view('settings.show', compact('tab', 'tabs', 'profile', 'personal', 'interests'));
    }
}
