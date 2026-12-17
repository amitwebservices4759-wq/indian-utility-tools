
@extends('layouts.app')

@section('title', 'Free Online Image Tools - Indian Utility Tools')

@section('description', 'Explore free online image tools to resize, compress, convert, crop, rotate and edit images.')

@section('content')

@php
    $imageTools = [
        [
            'name' => 'Image Resizer',
            'route' => 'image.resize',
            'icon' => '📐',
            'description' => 'Resize images by custom width, height or percentage.',
            'tag' => 'Popular',
            'status' => 'Open tool'
        ],
        [
            'name' => 'Image Compressor',
            'route' => 'image.compress',
            'icon' => '🗜️',
            'description' => 'Reduce image file size while maintaining quality.',
            'tag' => 'Popular',
            'status' => 'Open tool'
        ],
        [
            'name' => 'Image Converter',
            'route' => 'image.convert',
            'icon' => '🔄',
            'description' => 'Convert JPG, PNG and WebP image formats.',
            'tag' => 'Popular',
            'status' => 'Open tool'
        ],
        [
            'name' => 'Image Cropper',
            'route' => 'image.crop',
            'icon' => '✂️',
            'description' => 'Crop images using custom dimensions and aspect ratios.',
            'tag' => 'Popular',
            'status' => 'Open tool'
        ],
        [
            'name' => 'Rotate Image',
            'route' => 'image.rotate',
            'icon' => '🔃',
            'description' => 'Rotate and flip images in different directions.',
            'tag' => '',
            'status' => 'Open tool'
        ],
        [
            'name' => 'Image Watermark',
            'route' => 'image.watermark',
            'icon' => '💧',
            'description' => 'Add text or logo watermarks to your images.',
            'tag' => '',
            'status' => 'Open tool'
        ],
        [
            'name' => 'Image to PDF',
            'route' => 'image.to.pdf',
            'icon' => '📄',
            'description' => 'Convert multiple images into a single PDF document.',
            'tag' => '',
            'status' => 'Open tool'
        ],
        [
            'name' => 'Image Filters',
            'route' => 'image.filters',
            'icon' => '🎨',
            'description' => 'Apply grayscale, sepia, brightness and contrast effects.',
            'tag' => '',
            'status' => 'Open tool'
        ],
        [
            'name' => 'Blur Image',
            'route' => 'image.blur',
            'icon' => '🌫️',
            'description' => 'Apply blur effects to your images.',
            'tag' => '',
            'status' => 'Open tool'
        ],
        [
            'name' => 'Image Metadata Viewer',
            'route' => 'image.metadata',
            'icon' => '🔍',
            'description' => 'View image dimensions, format, file size and metadata.',
            'tag' => '',
            'status' => 'Open tool'
        ],
        [
            'name' => 'Pixelate Image',
            'route' => 'image.pixelate',
            'icon' => '🟪',
            'description' => 'Create pixelated and mosaic effects.',
            'tag' => '',
            'status' => 'Open tool'
        ],
        [
            'name' => 'Image Collage Maker',
            'route' => 'image.collage',
            'icon' => '🖼️',
            'description' => 'Combine multiple images into a beautiful collage.',
            'tag' => '',
            'status' => 'Open tool'
        ],
        [
            'name' => 'Passport Photo Maker',
            'route' => 'image.passport',
            'icon' => 'ðŸ“·',
            'description' => 'Create passport photos with custom sizes, backgrounds and text.',
            'tag' => 'Popular',
            'status' => 'Open tool'
        ],
        [
            'name' => 'Signature Maker',
            'route' => 'image.signature',
            'icon' => 'âœï¸',
            'description' => 'Create a digital signature from a drawing or uploaded image.',
            'tag' => '',
            'status' => 'Open tool'
        ],
    ];
@endphp

{{-- IMAGE TOOLS CATEGORY HERO --}}
<section class="category-page-hero image-tool-category-page-hero">
    <div class="container category-banner-content">

        <div class="category-breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>›</span>
            <a href="{{ url('/all-tools') }}">All Tools</a>
            <span>›</span>
            <span>Image Tools</span>
        </div>

        <div class="category-banner-text">

            <span class="category-hero-label">
                FREE ONLINE IMAGE TOOLS
            </span>

            <h1>Image Tools</h1>

            <p>
                Edit, resize, compress and convert your images
                with simple free online tools.
            </p>

            <div class="category-page-search">
                <span>⌕</span>
                <input
                    type="search"
                    id="imageToolSearch"
                    placeholder="Search image tools..."
                    autocomplete="off"
                >
            </div>

        </div>
    </div>
</section>

{{-- MAIN CONTENT --}}
<section class="container category-page-section">

    <div class="category-page-heading">
        <div>
            <h2>All Image Tools</h2>
            <p>
                <span id="imageToolCount">{{ count($imageTools) }}</span>
                Image tools available
            </p>
        </div>

        <a href="{{ url('/all-tools') }}">← Explore All Tools</a>
    </div>

    {{-- POPULAR IMAGE TOOLS --}}
    <div class="calculator-popular-section">
        <h3>🔥 Popular Image Tools</h3>

        <div class="calculator-popular-grid">

            @foreach(collect($imageTools)->where('tag', 'Popular') as $tool)

                <a href="{{ route($tool['route']) }}" class="calculator-popular-card">

                    <span>{{ $tool['icon'] }}</span>

                    <strong>{{ $tool['name'] }}</strong>

                    <small>Open tool →</small>

                </a>

            @endforeach

        </div>
    </div>

    {{-- ALL IMAGE TOOLS --}}
    <div class="calculator-list-heading">
        <h3>Browse All Image Tools</h3>
        <span>Find the right tool for your images</span>
    </div>

    <div class="category-calculator-grid" id="imageToolGrid">

        @foreach($imageTools as $tool)

            <a href="{{ route($tool['route']) }}"
                class="category-calculator-card"
                data-name="{{ strtolower($tool['name']) }}"
                data-description="{{ strtolower($tool['description']) }}">

                <div class="category-calculator-icon">
                    {{ $tool['icon'] }}
                </div>

                <div class="category-calculator-info">

                    <div class="calculator-title-row">

                        <h4>{{ $tool['name'] }}</h4>

                        @if($tool['tag'] === 'Popular')
                            <span class="calculator-popular-tag">
                                Popular
                            </span>
                        @endif

                    </div>

                    <p>{{ $tool['description'] }}</p>

                    <span class="image-tool-status">
                        {{ $tool['status'] }}
                    </span>

                </div>

            </a>

        @endforeach

    </div>

    {{-- NO SEARCH RESULTS --}}
    <div class="calculator-no-results" id="imageToolNoResults" hidden>

        <span>🔎</span>

        <h3>No Image tools found</h3>

        <p>Try searching with another tool name.</p>

    </div>

</section>

@endsection

@push('scripts')
<script src="{{ asset('js/image-tools-category.js') }}"></script>
@endpush
