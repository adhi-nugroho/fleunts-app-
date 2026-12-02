<x-course-layout :course="$course" :modules="$modules" :current="$current" :item="$item">
    <div x-data="{ selesai: {{ !empty($item['done']) ? 'true' : 'false' }} }">
        @if ($item && $item['type'] === 'lesson')
            @include('courses.partials.lesson')
        @elseif ($item)
            @include('courses.partials.quiz')
        @else
            @include('courses.partials.module')
        @endif
    </div>
</x-course-layout>
