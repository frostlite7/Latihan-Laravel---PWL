@props(['title' => 'LMS'])

<x-layouts.base :$title>
    <x-nav />
    <x-error />
    {{ $slot }}
</x-layouts.base>