@php
    $layout = Cache::store('file')->get('app_layout', 'sidebar');
@endphp

<x-layouts::app.sidebar
    :title="$title ?? null"
    :layout="$layout"
>
    <flux:main>
        {{ $slot }}
    </flux:main>
</x-layouts::app.sidebar>
