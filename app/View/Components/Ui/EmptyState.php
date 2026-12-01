<?php

namespace App\View\Components\Ui;

use Illuminate\View\Component;
use Illuminate\View\View;

class EmptyState extends Component
{
    public function __construct(
        public string $title = 'Belum ada data',
        public string $message = 'Data akan muncul di sini setelah tersedia.',
        public string $icon = 'inbox',
        public ?string $actionLabel = null,
        public ?string $actionHref = null,
    ) {}

    public function render(): View
    {
        return view('components.ui.empty-state');
    }
}
