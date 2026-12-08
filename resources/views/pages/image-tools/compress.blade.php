
@extends('layouts.app')

@section('title', 'Free Image Compressor Online - Indian Utility Tools')

@section('description', 'Compress JPG, PNG and WebP images online. Reduce image file size with adjustable compression settings and download optimized images for free.')

@section('content')

<section class="image-tool-hero">
    <div class="container">

        <div class="category-breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>›</span>
            <a href="{{ route('categories.image-tools') }}">Image Tools</a>
            <span>›</span>
            <span>Image Compressor</span>
        </div>

        <div class="image-tool-hero-content">

            <span class="category-hero-label">
                FREE ONLINE IMAGE TOOL
            </span>

            <h1>Image Compressor</h1>

            <p>
                Reduce image file sizes without unnecessarily
                sacrificing image quality. Compress JPG, PNG and WebP images.
            </p>

        </div>

    </div>
</section>

<section class="container image-resizer-section">

    <div class="image-resizer-wrapper">

        <div class="image-resizer-heading">
            <h2>Compress Your Image</h2>
            <p>Upload your image and adjust compression settings.</p>
        </div>

        <form
            action="{{ route('image.compress.process') }}"
            method="POST"
            enctype="multipart/form-data"
            id="imageCompressorForm"
        >
            @csrf

            {{-- UPLOAD --}}
            <div class="image-upload-box" id="compressUploadBox">

                <input
                    type="file"
                    name="image"
                    id="compressImageFile"
                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    hidden
                    required
                >

                <div id="compressUploadPlaceholder">

                    <div class="image-upload-icon">🗜️</div>

                    <h3>Upload Your Image</h3>

                    <p>Drag and drop your image here or browse files.</p>

                    <button
                        type="button"
                        id="compressBrowseButton"
                        class="image-browse-btn"
                    >
                        Choose Image
                    </button>

                    <small>JPG, JPEG, PNG or WebP · Maximum 10 MB</small>

                </div>

                <div id="compressSelectedInfo" hidden>

                    <img
                        src=""
                        id="compressImagePreview"
                        alt="Original image preview"
                    >

                    <h4 id="compressImageName"></h4>

                    <p id="compressImageDetails"></p>

                    <button
                        type="button"
                        id="compressRemoveButton"
                    >
                        Remove Image
                    </button>

                </div>

            </div>

            {{-- ERRORS --}}
            <div class="image-tool-error" id="compressError" hidden></div>

            {{-- COMPRESSION SETTINGS --}}
            <div class="image-resize-settings">

                <h3>Compression Settings</h3>

                <div class="compress-quality-heading">

                    <label for="compressQuality">
                        Compression Quality
                    </label>

                    <strong>
                        <span id="compressQualityValue">80</span>%
                    </strong>

                </div>

                <input
                    type="range"
                    name="quality"
                    id="compressQuality"
                    min="10"
                    max="100"
                    step="5"
                    value="80"
                    class="compress-quality-slider"
                >

                <div class="compress-quality-labels">
                    <span>Smaller file</span>
                    <span>Higher quality</span>
                </div>

                <div class="image-resize-note" id="compressFormatNote">
                    <strong>Recommended:</strong>
                    80% quality provides a good balance between
                    file size and image quality for JPG and WebP.
                </div>

            </div>

            {{-- RESULT --}}
            <div class="compress-result" id="compressResult" hidden>

                <h3>Compression Results</h3>

                <div class="compress-result-grid">

                    <div>
                        <small>Original Size</small>
                        <strong id="originalImageSize">-</strong>
                    </div>

                    <div>
                        <small>Compressed Size</small>
                        <strong id="compressedImageSize">-</strong>
                    </div>

                    <div>
                        <small>Size Change</small>
                        <strong id="imageReduction">-</strong>
                    </div>

                </div>

                <img
                    src=""
                    id="compressedImagePreview"
                    alt="Compressed image preview"
                >

                <a
                    href="#"
                    id="downloadCompressedImage"
                    class="compress-download-btn"
                    hidden
                >
                    Download Compressed Image
                </a>

            </div>

            {{-- SUBMIT --}}
            <div class="image-resize-actions">

                <button
                    type="submit"
                    id="compressImageButton"
                    class="image-resize-submit"
                >
                    <span id="compressButtonText">
                        Compress Image
                    </span>
                </button>

                <p id="compressProcessingMessage" hidden>
                    Compressing your image. Please wait...
                </p>

            </div>

        </form>

    </div>

    {{-- INFORMATION --}}
    <div class="image-tool-information">

        <h2>How to Compress an Image Online?</h2>

        <ol>
            <li>Upload a JPG, PNG or WebP image.</li>
            <li>Adjust the compression quality slider.</li>
            <li>Click Compress Image.</li>
            <li>View the original and compressed file sizes.</li>
            <li>Download your compressed image.</li>
        </ol>

        <h3>Why use our Image Compressor?</h3>

        <ul>
            <li>Free image compression.</li>
            <li>No external API required.</li>
            <li>JPG, PNG and WebP support.</li>
            <li>Adjustable compression settings.</li>
            <li>Automatic temporary file cleanup after download.</li>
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
<script src="{{ asset('js/image-compressor.js') }}"></script>
@endpush
