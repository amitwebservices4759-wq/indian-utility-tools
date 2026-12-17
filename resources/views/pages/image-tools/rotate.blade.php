
@extends('layouts.app')

@section('title', 'Free Online Image Rotator - Indian Utility Tools')

@section('description', 'Rotate and flip JPG, PNG and WebP images online for free. Preview and download your rotated images.')

@section('content')

<div class="image-tool-page">
    <div class="container">

        <div class="tool-breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>/</span>
            <a href="{{ url('/categories/image-tools') }}">Image Tools</a>
            <span>/</span>
            <span>Rotate Image</span>
        </div>

        <div class="tool-heading">
            <h1>Rotate Image</h1>
            <p>Rotate or flip your images online. Preview the result and download it in your preferred format.</p>
        </div>

        <div class="image-rotate-card">

            <div class="rotate-upload-area" id="rotateUploadArea">
                <input type="file" id="rotateImageInput"
                    accept="image/jpeg,image/png,image/webp" hidden>

                <div class="rotate-upload-content">
                    <div class="rotate-upload-icon">🔄</div>
                    <h3>Upload an Image</h3>
                    <p>Drag and drop your image here or browse files</p>
                    <button type="button" class="tool-btn-primary"
                        id="rotateBrowseBtn">Choose Image</button>
                    <small>JPG, JPEG, PNG and WebP (Maximum 10 MB)</small>
                </div>
            </div>

            <div class="rotate-workspace" id="rotateWorkspace" hidden>

                <div class="rotate-preview-heading">
                    <div>
                        <h3>Image Preview</h3>
                        <p>Use the controls to rotate or flip your image.</p>
                    </div>
                    <button type="button" class="tool-btn-light"
                        id="rotateResetBtn">Reset</button>
                </div>

                <div class="rotate-preview-area">
                    <canvas id="rotateCanvas"></canvas>
                </div>

                <div class="rotate-controls">
                    <div class="rotate-control-group">
                        <h4>Rotate</h4>
                        <div class="rotate-button-row">
                            <button type="button" class="rotate-action-btn"
                                id="rotateLeftBtn" title="Rotate left 90 degrees">
                                ↶ <span>Left 90°</span>
                            </button>

                            <button type="button" class="rotate-action-btn"
                                id="rotateRightBtn" title="Rotate right 90 degrees">
                                ↷ <span>Right 90°</span>
                            </button>

                            <button type="button" class="rotate-action-btn"
                                id="rotate180Btn" title="Rotate 180 degrees">
                                ⟳ <span>180°</span>
                            </button>
                        </div>
                    </div>

                    <div class="rotate-control-group">
                        <h4>Flip</h4>
                        <div class="rotate-button-row">
                            <button type="button" class="rotate-action-btn"
                                id="flipHorizontalBtn">
                                ⇋ <span>Horizontal</span>
                            </button>

                            <button type="button" class="rotate-action-btn"
                                id="flipVerticalBtn">
                                ⇵ <span>Vertical</span>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="rotate-export-options">
                    <div class="rotate-option">
                        <label for="rotateFormat">Output Format</label>
                        <select id="rotateFormat">
                            <option value="image/jpeg">JPG</option>
                            <option value="image/png">PNG</option>
                            <option value="image/webp">WebP</option>
                        </select>
                    </div>

                    <div class="rotate-option" id="rotateQualityOption">
                        <label for="rotateQuality">
                            Quality: <span id="rotateQualityValue">90%</span>
                        </label>
                        <input type="range" id="rotateQuality"
                            min="10" max="100" value="90">
                    </div>
                </div>

                <div class="rotate-actions">
                    <button type="button" class="tool-btn-light"
                        id="rotateChooseAnother">Choose Another Image</button>

                    <button type="button" class="tool-btn-primary"
                        id="rotateDownloadBtn">
                        Download Image
                    </button>
                </div>

                <div class="rotate-image-info" id="rotateImageInfo"></div>
            </div>
        </div>

        <div class="tool-content-section">
            <h2>How to Rotate an Image Online?</h2>
            <ol>
                <li>Upload a JPG, PNG or WebP image.</li>
                <li>Choose Rotate Left, Rotate Right or 180°.</li>
                <li>Use horizontal or vertical flip if needed.</li>
                <li>Select your output format and image quality.</li>
                <li>Click Download Image to save the result.</li>
            </ol>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('js/image-rotator.js') }}"></script>
@endpush
