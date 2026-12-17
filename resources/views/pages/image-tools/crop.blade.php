
@extends('layouts.app')

@section('title', 'Free Online Image Cropper - Indian Utility Tools')

@section('description', 'Crop JPG, PNG and WebP images online for free. Select the area you want and download your cropped image.')

@section('content')

<div class="image-tool-page">
    <div class="container">

        <div class="tool-breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>/</span>
            <a href="{{ url('/categories/image-tools') }}">Image Tools</a>
            <span>/</span>
            <span>Image Cropper</span>
        </div>

        <div class="tool-heading">
            <h1>Image Cropper</h1>
            <p>Crop your images online for free. Select the area you want to keep and download your cropped image.</p>
        </div>

        <div class="image-cropper-card">

            <div class="crop-upload-area" id="cropUploadArea">
                <input type="file" id="cropImageInput"
                    accept="image/jpeg,image/png,image/webp" hidden>

                <div class="crop-upload-content">
                    <div class="crop-upload-icon">✂️</div>
                    <h3>Upload an Image</h3>
                    <p>Drag and drop your image here or browse files</p>
                    <button type="button" class="tool-btn-primary"
                        id="cropBrowseBtn">Choose Image</button>
                    <small>JPG, JPEG, PNG and WebP (Maximum 10 MB)</small>
                </div>
            </div>

            <div class="crop-workspace" id="cropWorkspace" hidden>

                <div class="crop-toolbar">
                    <div>
                        <strong>Select Crop Area</strong>
                        <p>Drag your mouse or finger over the image.</p>
                    </div>

                    <button type="button" class="tool-btn-light"
                        id="cropResetBtn">Reset</button>
                </div>

                <div class="crop-image-wrapper" id="cropImageWrapper">
                    <img id="cropSourceImage" alt="Image to crop">
                    <div class="crop-selection" id="cropSelection" hidden></div>
                </div>

                <div class="crop-info">
                    <span>Crop dimensions:</span>
                    <strong id="cropDimensions">Not selected</strong>
                </div>

                <div class="crop-options">
                    <div class="crop-option">
                        <label for="cropFormat">Output Format</label>
                        <select id="cropFormat">
                            <option value="image/jpeg">JPG</option>
                            <option value="image/png">PNG</option>
                            <option value="image/webp">WebP</option>
                        </select>
                    </div>

                    <div class="crop-option" id="cropQualityOption">
                        <label for="cropQuality">Image Quality: <span id="cropQualityValue">90%</span></label>
                        <input type="range" id="cropQuality"
                            min="10" max="100" value="90">
                    </div>
                </div>

                <div class="crop-actions">
                    <button type="button" class="tool-btn-light"
                        id="cropClearBtn">Choose Another Image</button>

                    <button type="button" class="tool-btn-primary"
                        id="cropDownloadBtn" disabled>
                        Crop & Download
                    </button>
                </div>

                <div class="crop-result" id="cropResult" hidden>
                    <h3>Cropped Image Preview</h3>
                    <canvas id="cropResultCanvas"></canvas>
                </div>

            </div>
        </div>

        <div class="tool-content-section">
            <h2>How to Crop an Image Online?</h2>
            <ol>
                <li>Upload your JPG, PNG or WebP image.</li>
                <li>Drag over the image to select the area you want to keep.</li>
                <li>Choose your preferred output format.</li>
                <li>Click Crop & Download to save your image.</li>
            </ol>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('js/image-cropper.js') }}"></script>
@endpush
