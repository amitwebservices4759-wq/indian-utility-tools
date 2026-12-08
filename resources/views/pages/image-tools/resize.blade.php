
@extends('layouts.app')

@section('title', 'Free Image Resizer Online - Indian Utility Tools')

@section('description', 'Resize JPG, PNG and WebP images online. Set custom width and height, maintain aspect ratio and download resized images for free.')

@section('content')

{{-- PAGE HERO --}}
<section class="image-tool-hero">
    <div class="container">

        <div class="category-breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>›</span>
            <a href="{{ route('categories.image-tools') }}">Image Tools</a>
            <span>›</span>
            <span>Image Resizer</span>
        </div>

        <div class="image-tool-hero-content">
            <span class="category-hero-label">FREE ONLINE IMAGE TOOL</span>

            <h1>Image Resizer</h1>

            <p>
                Resize your images to any dimension.
                Maintain aspect ratio and download your resized image instantly.
            </p>
        </div>

    </div>
</section>

{{-- IMAGE RESIZER --}}
<section class="container image-resizer-section">

    <div class="image-resizer-wrapper">

        <div class="image-resizer-heading">
            <h2>Resize Your Image</h2>
            <p>Upload an image and customize its dimensions.</p>
        </div>

        <form
            action="{{ route('image.resize.process') }}"
            method="POST"
            enctype="multipart/form-data"
            id="imageResizerForm"
        >
            @csrf

            {{-- UPLOAD AREA --}}
            <div class="image-upload-box" id="imageUploadBox">

                <input
                    type="file"
                    name="image"
                    id="imageFile"
                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    hidden
                    required
                >

                <div id="uploadPlaceholder">

                    <div class="image-upload-icon">📤</div>

                    <h3>Upload Your Image</h3>

                    <p>Drag and drop your image here or browse files</p>

                    <button type="button" id="browseImageButton" class="image-browse-btn">
                        Choose Image
                    </button>

                    <small>JPG, JPEG, PNG or WebP · Maximum 10 MB</small>

                </div>

                <div id="selectedImageInfo" hidden>

                    <img src="" id="imagePreview" alt="Selected image preview">

                    <h4 id="selectedImageName"></h4>

                    <p id="selectedImageDetails"></p>

                    <button type="button" id="removeImageButton">
                        Remove Image
                    </button>

                </div>

            </div>

            @error('image')
                <div class="image-tool-error">{{ $message }}</div>
            @enderror

            {{-- RESIZE SETTINGS --}}
            <div class="image-resize-settings">

                <h3>Resize Settings</h3>

                <div class="image-dimensions-grid">

                    <div class="image-setting-field">

                        <label for="imageWidth">Width (px)</label>

                        <input
                            type="number"
                            name="width"
                            id="imageWidth"
                            min="1"
                            max="8000"
                            value="{{ old('width', 800) }}"
                            required
                        >

                        @error('width')
                            <small class="image-field-error">{{ $message }}</small>
                        @enderror

                    </div>

                    <div class="image-setting-field">

                        <label for="imageHeight">Height (px)</label>

                        <input
                            type="number"
                            name="height"
                            id="imageHeight"
                            min="1"
                            max="8000"
                            value="{{ old('height', 600) }}"
                            required
                        >

                        @error('height')
                            <small class="image-field-error">{{ $message }}</small>
                        @enderror

                    </div>

                </div>

                <label class="image-ratio-option">

                    <input
                        type="checkbox"
                        name="maintain_ratio"
                        id="maintainRatio"
                        value="1"
                        {{ old('maintain_ratio', '1') ? 'checked' : '' }}
                    >

                    <span>
                        <strong>Maintain aspect ratio</strong>
                        <small>Keep the original image proportions.</small>
                    </span>

                </label>

                <div class="image-resize-note">
                    <strong>Note:</strong>
                    When aspect ratio is enabled, the entered width and height
                    are treated as maximum dimensions. The output may be smaller
                    to preserve the original proportions.
                </div>

            </div>

            {{-- SUBMIT --}}
            <div class="image-resize-actions">

                <button
                    type="submit"
                    id="resizeImageButton"
                    class="image-resize-submit"
                >
                    <span id="resizeButtonText">Resize Image & Download</span>
                </button>

                <p id="resizeProcessingMessage" hidden>
                    Processing your image. Please wait...
                </p>

            </div>

        </form>

    </div>

    {{-- TOOL INFORMATION --}}
    <div class="image-tool-information">

        <h2>How to Resize an Image Online?</h2>

        <ol>
            <li>Upload your JPG, PNG or WebP image.</li>
            <li>Enter your desired image width and height.</li>
            <li>Enable or disable maintain aspect ratio.</li>
            <li>Click Resize Image & Download.</li>
            <li>Your resized image will be downloaded automatically.</li>
        </ol>

        <h3>Why use our Image Resizer?</h3>

        <ul>
            <li>Free image resizing.</li>
            <li>No external API required.</li>
            <li>Supports JPG, PNG and WebP.</li>
            <li>Easy custom dimensions.</li>
            <li>Images are processed on our server and temporary output files are deleted after download.</li>
        </ul>

    </div>

</section>

@endsection

@push('scripts')
<script src="{{ asset('js/image-resizer.js') }}"></script>
@endpush
