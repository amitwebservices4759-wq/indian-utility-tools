@props([
    'category' => null,
    'title',
    'description' => null,
])

<header class="tool-page-heading">
    @if ($category)
        <span class="tool-category-label">{{ $category }}</span>
    @endif

    <h1>{{ $title }}</h1>

    @if ($description)
        <p>{{ $description }}</p>
    @endif
</header>
