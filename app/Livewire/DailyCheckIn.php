<?php

namespace App\Livewire;

use Livewire\Component;

class DailyCheckIn extends Component
{
    public int $streak = 12;

    public bool $checkedInToday = false;

    public function checkIn(): void
    {
        if ($this->checkedInToday) {
            return;
        }

        $this->checkedInToday = true;
        $this->streak++;
    }

    public function getWeekProperty(): array
    {
        $doneCount = $this->checkedInToday ? 6 : 5;

        return collect(['S', 'S', 'R', 'K', 'J', 'S', 'M'])
            ->map(fn ($day, $i) => [$day, $i < $doneCount])
            ->all();
    }

    public function render()
    {
        return view('livewire.daily-check-in');
    }
}
