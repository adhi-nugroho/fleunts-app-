<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class CourseLayout extends Component
{
    public function __construct(
        public array $course,
        public array $modules,
        public ?array $current = null,
        public ?array $item = null,
    ) {}

    public function render(): View
    {
        return view('layouts.course');
    }
}
