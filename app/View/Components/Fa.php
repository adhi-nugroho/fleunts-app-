<?php

namespace App\View\Components;

use Closure;
use Illuminate\View\Component;

class Fa extends Component
{
    public function __construct(
        public string $name,
    ) {}

    public function render(): Closure
    {
        return function (array $data) {
            $attributes = $data['attributes']->getIterator()->getArrayCopy();
            $class = $attributes['class'] ?? 'size-6';
            unset($attributes['class']);

            return svg('fas-' . $this->name, $class, $attributes)->toHtml();
        };
    }
}
