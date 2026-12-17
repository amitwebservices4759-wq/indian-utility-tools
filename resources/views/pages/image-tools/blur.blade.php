
@extends('layouts.app')

@section('title', 'Free Online Image Blur Tool - Indian Utility Tools')

@section('description', 'Blur images online for free. Adjust blur intensity, preview the result and download JPG, PNG or WebP images.')

@section('content')

<div class="image-tool-page">
    <div class="container">

        <div class="tool-breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>/</span>
            <a href="{{ url('/categories/image-tools') }}">Image Tools</a>
            <span>/</span>
            <span>Blur Image</span>
        </div>

        <div class="tool-heading">
            <h1>Blur Image</h1>
            <p>Blur your photos online. Choose the blur intensity and download your edited image.</p>
        </div>

        <div class="image-blur-card">

            <div class="blur-upload-area" id="blurUploadArea">
                <input type="file" id="blurImageInput"
                    accept="image/jpeg,image/png,image/webp" hidden>

                <div class="blur-upload-content">
                    <div class="blur-upload-icon">🌫️</div>
                    <h3>Upload Your Image</h3>
                    <p>Drag and drop an image here or browse files</p>

                    <button type="button" class="tool-btn-primary"
                        id="blurBrowseBtn">Choose Image</button>

                    <small>JPG, JPEG, PNG and WebP (Maximum 10 MB)</small>
                </div>
            </div>

            <div class="blur-workspace" id="blurWorkspace" hidden>

                <div class="blur-preview-heading">
                    <div>
                        <h3>Image Preview</h3>
                        <p>Adjust the blur strength and preview your result.</p>
                    </div>

                    <button type="button" class="tool-btn-light"
                        id="blurResetBtn">Reset Blur</button>
                </div>

                <div class="blur-preview-grid">

                    <div class="blur-preview-panel">
                        <span>Original Image</span>
                        <canvas id="blurOriginalCanvas"></canvas>
                    </div>

                    <div class="blur-preview-panel">
                        <span>Blurred Image</span>
                        <canvas id="blurEditedCanvas"></canvas>
                    </div>

                </div>

                <div class="blur-settings">

                    <h3>Blur Settings</h3>

                    <div class="blur-presets">
                        <button type="button" class="blur-preset"
                            data-blur="2">Light</button>

                        <button type="button" class="blur-preset active"
                            data-blur="6">Medium</button>

                        <button type="button" class="blur-preset"
                            data-blur="12">Strong</button>

                        <button type="button" class="blur-preset"
                            data-blur="20">Extra Strong</button>
                    </div>

                    <div class="blur-intensity-control">
                        <div>
                            <label for="blurIntensity">Blur Intensity</label>
                            <strong id="blurIntensityValue">6 px</strong>
                        </div>

                        <input type="range" id="blurIntensity"
                            min="0" max="30" value="6" step="1">

                        <div class="blur-range-labels">
                            <span>No Blur</span>
                            <span>Maximum Blur</span>
                        </div>
                    </div>

                </div>

                <div class="blur-export-options">

                    <div class="blur-option">
                        <label for="blurFormat">Output Format</label>
                        <select id="blurFormat">
                            <option value="image/jpeg">JPG</option>
                            <option value="image/png">PNG</option>
                            <option value="image/webp">WebP</option>
                        </select>
                    </div>

                    <div class="blur-option" id="blurQualityOption">
                        <label for="blurQuality">
                            Image Quality:
                            <span id="blurQualityValue">90%</span>
                        </label>

                        <input type="range" id="blurQuality"
                            min="10" max="100" value="90">
                    </div>

                </div>

                <div class="blur-actions">
                    <button type="button" class="tool-btn-light"
                        id="blurChooseAnother">Choose Another Image</button>

                    <button type="button" class="tool-btn-primary"
                        id="blurDownloadBtn">Download Blurred Image</button>
                </div>

                <p class="blur-status" id="blurStatus"
                    role="status" aria-live="polite"></p>

            </div>
        </div>

        <div class="tool-content-section">
            <h2>How to Blur an Image Online?</h2>
            <ol>
                <li>Upload your JPG, PNG or WebP image.</li>
                <li>Choose a blur preset or adjust the intensity slider.</li>
                <li>Preview the blurred image.</li>
                <li>Select your preferred output format.</li>
                <li>Click Download Blurred Image.</li>
            </ol>

            <h2>Why Use an Image Blur Tool?</h2>
            <p>Blurring can soften photographs, create artistic effects and reduce the visibility of background details. This tool applies blur to the entire image.</p>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('js/image-blur.js') }}"></script>
@endpush
