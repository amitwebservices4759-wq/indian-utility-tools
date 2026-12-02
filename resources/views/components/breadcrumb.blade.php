@props([
    'items' => [],
])

<nav class="tool-breadcrumb" aria-label="Breadcrumb">
    <a href="{{ route('home') }}">Home</a>

    @foreach ($items as $item)
        <span class="breadcrumb-separator" aria-hidden="true">/</span>

        @if (!empty($item['url']))
            <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
        @else
            <span class="breadcrumb-current" aria-current="page">{{ $item['label'] }}</span>
        @endif
    @endforeach
</nav>
