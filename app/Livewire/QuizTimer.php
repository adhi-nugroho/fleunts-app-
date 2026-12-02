<?php

namespace App\Livewire;

use Livewire\Component;

class QuizTimer extends Component
{
    public int $minutes = 0;

    public function mount(int $minutes): void
    {
        $this->minutes = $minutes;
    }

    public function render()
    {
        return view('livewire.quiz-timer');
    }
}
