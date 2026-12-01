<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    private function sessions(): array
    {
        return [
            ['title' => 'Speaking Club: Travel Stories', 'tutor' => 'Ms. Sarah', 'date' => 'Jumat, 12 Des', 'time' => '19:00 - 19:45 WIB', 'type' => 'Live class', 'slot' => '12/30 terisi', 'status' => 'buka'],
            ['title' => 'Try Out TOEFL Mini', 'tutor' => 'Mr. Andi', 'date' => 'Senin, 15 Des', 'time' => '09:00 - 10:40 WIB', 'type' => 'Try out', 'slot' => '45/100 terisi', 'status' => 'buka'],
            ['title' => 'Webinar: CV & Interview dalam Bahasa Inggris', 'tutor' => 'HRD Startup', 'date' => 'Sabtu, 20 Des', 'time' => '13:00 - 14:30 WIB', 'type' => 'Webinar', 'slot' => 'Penuh', 'status' => 'penuh'],
            ['title' => 'Weekly Forum with Native Speaker', 'tutor' => 'Mr. John', 'date' => 'Rabu, 24 Des', 'time' => '19:00 - 20:00 WIB', 'type' => 'Live class', 'slot' => '8/25 terisi', 'status' => 'buka'],
        ];
    }

    public function index(Request $request): View
    {
        $filter = $request->query('filter', 'semua');

        $filters = [
            ['key' => 'semua', 'label' => 'Semua'],
            ['key' => 'live', 'label' => 'Live class'],
            ['key' => 'tryout', 'label' => 'Try out'],
            ['key' => 'webinar', 'label' => 'Webinar'],
        ];

        $sessions = collect($this->sessions())
            ->when($filter === 'live', fn ($c) => $c->where('type', 'Live class'))
            ->when($filter === 'tryout', fn ($c) => $c->where('type', 'Try out'))
            ->when($filter === 'webinar', fn ($c) => $c->where('type', 'Webinar'))
            ->map(fn ($s) => (object) $s);

        return view('schedules.index', compact('filter', 'filters', 'sessions'));
    }
}
