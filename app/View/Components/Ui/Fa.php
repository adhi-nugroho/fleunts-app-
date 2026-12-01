<?php

namespace App\View\Components\Ui;

use Illuminate\View\Component;
use Illuminate\View\View;

class Fa extends Component
{
    private const MAP = [
        'house' => 'home',
        'book-open' => 'book-open',
        'calendar-days' => 'calendar-days',
        'award' => 'academic-cap',
        'fire' => 'fire',
        'ellipsis' => 'ellipsis-horizontal',
        'ellipsis-vertical' => 'ellipsis-vertical',
        'magnifying-glass' => 'magnifying-glass',
        'bolt' => 'bolt',
        'circle-check' => 'check-circle',
        'check-circle' => 'check-circle',
        'location-dot' => 'map-pin',
        'clock' => 'clock',
        'comments' => 'chat-bubble-left-right',
        'comment' => 'chat-bubble-left',
        'star' => 'star',
        'signal' => 'signal',
        'user' => 'user',
        'users' => 'users',
        'circle-user' => 'user-circle',
        'id-card' => 'identification',
        'gear' => 'cog-6-tooth',
        'pencil' => 'pencil',
        'right-from-bracket' => 'arrow-right-on-rectangle',
        'chevron-left' => 'chevron-left',
        'chevron-right' => 'chevron-right',
        'chevron-up' => 'chevron-up',
        'xmark' => 'x-mark',
        'eye' => 'eye',
        'inbox' => 'inbox',
        'graduation-cap' => 'academic-cap',
        'microphone' => 'microphone',
        'headphones' => 'musical-note',
        'pen' => 'pencil-square',
        'spell-check' => 'language',
        'language' => 'language',
        'certificate' => 'academic-cap',
        'spinner' => 'arrow-path',
    ];

    public function __construct(
        public string $name,
    ) {}

    public function render(): View
    {
        $icon = self::MAP[$this->name] ?? $this->name;

        return view('components.ui.fa', ['icon' => $icon]);
    }
}
