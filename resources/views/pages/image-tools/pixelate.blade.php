
@extends('layouts.app')

@section('title', 'Free Online Image Pixelator - Indian Utility Tools')

@section('description', 'Pixelate images online for free. Create mosaic and pixel-art effects with adjustable pixel size. Download JPG, PNG or WebP images.')

@section('content')

<div class="image-tool-page">
    <div class="container">

        <div class="tool-breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>/</span>
            <a href="{{ url('/categories/image-tools') }}">Image Tools</a>
            <span>/</span>
            <span>Pixelate Image</span>
        </div>

        <div class="tool-heading">
            <h1>Pixelate Image</h1>
            <p>Turn your photos into a pixelated mosaic effect. Adjust pixel size and download your edited image.</p>
        </div>

        <div class="pixelate-card">

            <div class="pixelate-upload-area" id="pixelateUploadArea">
                <input type="file" id="pixelateImageInput"
                    accept="image/jpeg,image/png,image/webp" hidden>

                <div class="pixelate-upload-content">
                    <div class="pixelate-upload-icon">🟪</div>
                    <h3>Upload Your Image</h3>
                    <p>Drag and drop an image here or browse files</p>

                    <button type="button" class="tool-btn-primary"
                        id="pixelateBrowseBtn">Choose Image</button>

                    <small>JPG, JPEG, PNG and WebP (Maximum 10 MB)</small>
                </div>
            </div>

            <div class="pixelate-workspace" id="pixelateWorkspace" hidden>

                <div class="pixelate-preview-heading">
                    <div>
                        <h3>Image Preview</h3>
                        <p>Adjust pixel size to control the mosaic effect.</p>
                    </div>

                    <button type="button" class="tool-btn-light"
                        id="pixelateResetBtn">Reset Effect</button>
                </div>

                <div class="pixelate-preview-grid">

                    <div class="pixelate-preview-panel">
                        <span>Original Image</span>
                        <canvas id="pixelateOriginalCanvas"></canvas>
                    </div>

                    <div class="pixelate-preview-panel">
                        <span>Pixelated Image</span>
                        <canvas id="pixelateEditedCanvas"></canvas>
                    </div>

                </div>

                <div class="pixelate-settings">

                    <h3>Pixel Settings</h3>

                    <div class="pixelate-presets">
                        <button type="button" class="pixelate-preset"
                            data-size="4">Low</button>

                        <button type="button" class="pixelate-preset active"
                            data-size="12">Medium</button>

                        <button type="button" class="pixelate-preset"
                            data-size="25">High</button>

                        <button type="button" class="pixelate-preset"
                            data-size="40">Extreme</button>
                    </div>

                    <div class="pixelate-size-control">
                        <div>
                            <label for="pixelateSize">Pixel Size</label>
                            <strong id="pixelateSizeValue">12 px</strong>
                        </div>

                        <input type="range" id="pixelateSize"
                            min="2" max="50" value="12" step="1">

                        <div class="pixelate-range-labels">
                            <span>Small Pixels</span>
                            <span>Large Pixels</span>
                        </div>
                    </div>

                </div>

                <div class="pixelate-export-options">

                    <div class="pixelate-option">
                        <label for="pixelateFormat">Output Format</label>
                        <select id="pixelateFormat">
                            <option value="image/jpeg">JPG</option>
                            <option value="image/png">PNG</option>
                            <option value="image/webp">WebP</option>
                        </select>
                    </div>

                    <div class="pixelate-option" id="pixelateQualityOption">
                        <label for="pixelateQuality">
                            Image Quality:
                            <span id="pixelateQualityValue">90%</span>
                        </label>

                        <input type="range" id="pixelateQuality"
                            min="10" max="100" value="90">
                    </div>

                </div>

                <div class="pixelate-actions">
                    <button type="button" class="tool-btn-light"
                        id="pixelateChooseAnother">Choose Another Image</button>

                    <button type="button" class="tool-btn-primary"
                        id="pixelateDownloadBtn">Download Pixelated Image</button>
                </div>

                <p class="pixelate-status" id="pixelateStatus"
                    role="status" aria-live="polite"></p>

            </div>
        </div>

        <div class="tool-content-section">
            <h2>How to Pixelate an Image?</h2>
            <ol>
                <li>Upload a JPG, PNG or WebP image.</li>
                <li>Choose a pixel preset or adjust the pixel size slider.</li>
                <li>Preview the pixelated image.</li>
                <li>Select your preferred output format.</li>
                <li>Download your pixelated image.</li>
            </ol>

            <h2>What Is Image Pixelation?</h2>
            <p>Pixelation transforms an image into visible blocks of colour. It can create a retro pixel-art effect or a mosaic appearance.</p>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('js/image-pixelate.js') }}"></script>
@endpush
