<?php

namespace App\View\Components\Gamification;

use Closure;
use Illuminate\View\Component;

class StreakFlame extends Component
{
    public string $tier;

    public function __construct(
        public int $days = 0,
        public string $class = 'size-11',
        public string $iconClass = 'size-6',
    ) {
        $this->tier = match (true) {
            $this->days >= 30 => 'plasma',
            $this->days >= 14 => 'blue',
            $this->days >= 7 => 'orange',
            default => 'ember',
        };
    }

    public function render(): Closure
    {
        return function (array $data) {
            $attributes = $data['attributes']->getIterator()->getArrayCopy();
            $class = $attributes['class'] ?? $this->class;
            unset($attributes['class']);

            $colors = [
                'ember' => 'bg-red-500 text-white shadow-[0_0_18px_-2px_var(--color-red-500)]',
                'orange' => 'bg-orange-500 text-white shadow-[0_0_18px_-2px_var(--color-orange-500)]',
                'blue' => 'bg-sky-500 text-white shadow-[0_0_18px_-2px_var(--color-sky-500)]',
                'plasma' => 'bg-gradient-to-br from-sky-300 to-white text-sky-600 shadow-[0_0_22px_-2px_var(--color-sky-300)]',
            ];

            return view('components.gamification.streak-flame', [
                'tier' => $this->tier,
                'boxClass' => $class . ' ' . $colors[$this->tier],
            ]);
        };
    }
}
