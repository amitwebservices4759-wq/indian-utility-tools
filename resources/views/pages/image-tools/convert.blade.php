
@extends('layouts.app')

@section('title', 'Free Image Converter Online - Indian Utility Tools')

@section('description', 'Convert JPG, PNG and WebP images online for free. Change image formats with quality settings and download converted images.')

@section('content')

{{-- PAGE HERO --}}
<section class="image-tool-hero">
    <div class="container">

        <div class="category-breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>›</span>
            <a href="{{ route('categories.image-tools') }}">Image Tools</a>
            <span>›</span>
            <span>Image Converter</span>
        </div>

        <div class="image-tool-hero-content">

            <span class="category-hero-label">
                FREE ONLINE IMAGE TOOL
            </span>

            <h1>Image Converter</h1>

            <p>
                Convert your images between JPG, PNG and WebP formats.
                Choose your preferred format and download instantly.
            </p>

        </div>

    </div>
</section>

{{-- IMAGE CONVERTER --}}
<section class="container image-resizer-section">

    <div class="image-resizer-wrapper">

        <div class="image-resizer-heading">
            <h2>Convert Your Image</h2>
            <p>Upload an image and select your desired output format.</p>
        </div>

        <form
            action="{{ route('image.convert.process') }}"
            method="POST"
            enctype="multipart/form-data"
            id="imageConverterForm"
        >
            @csrf

            {{-- UPLOAD --}}
            <div class="image-upload-box" id="convertUploadBox">

                <input
                    type="file"
                    name="image"
                    id="convertImageFile"
                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    hidden
                    required
                >

                <div id="convertUploadPlaceholder">

                    <div class="image-upload-icon">🔄</div>

                    <h3>Upload Your Image</h3>

                    <p>Drag and drop your image here or browse files.</p>

                    <button
                        type="button"
                        id="convertBrowseButton"
                        class="image-browse-btn"
                    >
                        Choose Image
                    </button>

                    <small>JPG, JPEG, PNG or WebP · Maximum 10 MB</small>

                </div>

                <div id="convertSelectedInfo" hidden>

                    <img
                        src=""
                        id="convertImagePreview"
                        alt="Original image preview"
                    >

                    <h4 id="convertImageName"></h4>

                    <p id="convertImageDetails"></p>

                    <button
                        type="button"
                        id="convertRemoveButton"
                    >
                        Remove Image
                    </button>

                </div>

            </div>

            <div class="image-tool-error" id="convertError" hidden></div>

            {{-- OUTPUT FORMAT --}}
            <div class="image-resize-settings">

                <h3>Conversion Settings</h3>

                <div class="image-convert-formats">

                    <label class="image-format-option">

                        <input
                            type="radio"
                            name="format"
                            value="jpg"
                            checked
                        >

                        <span class="image-format-icon">📷</span>
                        <strong>JPG</strong>
                        <small>Best for photographs</small>

                    </label>

                    <label class="image-format-option">

                        <input
                            type="radio"
                            name="format"
                            value="png"
                        >

                        <span class="image-format-icon">🖼️</span>
                        <strong>PNG</strong>
                        <small>Supports transparency</small>

                    </label>

                    <label class="image-format-option">

                        <input
                            type="radio"
                            name="format"
                            value="webp"
                        >

                        <span class="image-format-icon">🌐</span>
                        <strong>WebP</strong>
                        <small>Modern web format</small>

                    </label>

                </div>

                {{-- QUALITY --}}
                <div class="convert-quality-section">

                    <div class="compress-quality-heading">
                        <label for="convertQuality">
                            Output Quality
                        </label>

                        <strong>
                            <span id="convertQualityValue">85</span>%
                        </strong>
                    </div>

                    <input
                        type="range"
                        name="quality"
                        id="convertQuality"
                        min="10"
                        max="100"
                        step="5"
                        value="85"
                        class="compress-quality-slider"
                    >

                    <div class="compress-quality-labels">
                        <span>Smaller file</span>
                        <span>Higher quality</span>
                    </div>

                </div>

                <div class="image-resize-note" id="convertFormatNote">
                    JPG is suitable for photographs. Transparent areas
                    will be filled with white when converting to JPG.
                </div>

            </div>

            {{-- RESULT --}}
            <div class="convert-result" id="convertResult" hidden>

                <h3>Conversion Completed</h3>

                <div class="convert-result-preview">

                    <img
                        src=""
                        id="convertedImagePreview"
                        alt="Converted image preview"
                    >

                </div>

                <p id="convertedImageDetails"></p>

                <a
                    href="#"
                    id="downloadConvertedImage"
                    class="compress-download-btn"
                    hidden
                >
                    Download Converted Image
                </a>

            </div>

            {{-- SUBMIT --}}
            <div class="image-resize-actions">

                <button
                    type="submit"
                    id="convertImageButton"
                    class="image-resize-submit"
                >
                    <span id="convertButtonText">
                        Convert Image
                    </span>
                </button>

                <p id="convertProcessingMessage" hidden>
                    Converting your image. Please wait...
                </p>

            </div>

        </form>

    </div>

    {{-- INFORMATION --}}
    <div class="image-tool-information">

        <h2>How to Convert Images Online?</h2>

        <ol>
            <li>Upload your JPG, PNG or WebP image.</li>
            <li>Select your desired output format.</li>
            <li>Adjust the output quality.</li>
            <li>Click Convert Image.</li>
            <li>Preview and download your converted image.</li>
        </ol>

        <h3>Supported Image Formats</h3>

        <ul>
            <li><strong>JPG:</strong> Suitable for photographs and smaller files.</li>
            <li><strong>PNG:</strong> Suitable for graphics and transparent backgrounds.</li>
            <li><strong>WebP:</strong> Modern format for web images.</li>
        </ul>

        <div class="image-resize-note">
            <strong>Privacy:</strong>
            Images are processed on our server. Temporary output files
            are deleted after download.
        </div>

    </div>

</section>

@endsection

@push('scripts')
<script src="{{ asset('js/image-converter.js') }}"></script>
@endpush
