<x-app-layout :title="$course['title']" :subtitle="$programName">

    @include('courses.partials.detail', ['appChrome' => true])

</x-app-layout>
