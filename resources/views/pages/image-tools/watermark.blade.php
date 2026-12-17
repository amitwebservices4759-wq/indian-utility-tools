
@extends('layouts.app')

@section('title', 'Free Online Image Watermark Tool - Indian Utility Tools')

@section('description', 'Add text or logo watermarks to JPG, PNG and WebP images online. Customize position, size and opacity for free.')

@section('content')

<div class="image-tool-page">
    <div class="container">

        <div class="tool-breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>/</span>
            <a href="{{ url('/categories/image-tools') }}">Image Tools</a>
            <span>/</span>
            <span>Image Watermark</span>
        </div>

        <div class="tool-heading">
            <h1>Image Watermark</h1>
            <p>Add your name, brand or logo to an image. Customize the watermark and download your result.</p>
        </div>

        <div class="watermark-card">

            <div class="watermark-upload-area" id="watermarkUploadArea">
                <input type="file" id="watermarkImageInput"
                    accept="image/jpeg,image/png,image/webp" hidden>

                <div class="watermark-upload-content">
                    <div class="watermark-upload-icon">💧</div>
                    <h3>Upload Your Image</h3>
                    <p>Drag and drop an image here or browse files</p>
                    <button type="button" class="tool-btn-primary"
                        id="watermarkBrowseBtn">Choose Image</button>
                    <small>JPG, JPEG, PNG and WebP (Maximum 10 MB)</small>
                </div>
            </div>

            <div class="watermark-workspace" id="watermarkWorkspace" hidden>

                <div class="watermark-preview-heading">
                    <div>
                        <h3>Image Preview</h3>
                        <p>Your watermark will appear on this image.</p>
                    </div>
                    <button type="button" class="tool-btn-light"
                        id="watermarkResetBtn">Reset Settings</button>
                </div>

                <div class="watermark-preview-area">
                    <canvas id="watermarkCanvas"></canvas>
                </div>

                <div class="watermark-settings">

                    <h3>Watermark Settings</h3>

                    <div class="watermark-field">
                        <label for="watermarkType">Watermark Type</label>
                        <select id="watermarkType">
                            <option value="text">Text Watermark</option>
                            <option value="image">Logo / Image Watermark</option>
                        </select>
                    </div>

                    <div id="watermarkTextSettings">

                        <div class="watermark-field">
                            <label for="watermarkText">Watermark Text</label>
                            <input type="text" id="watermarkText"
                                maxlength="100" value="© Your Brand"
                                placeholder="Enter watermark text">
                        </div>

                        <div class="watermark-settings-grid">
                            <div class="watermark-field">
                                <label for="watermarkColor">Text Color</label>
                                <input type="color" id="watermarkColor"
                                    value="#ffffff">
                            </div>

                            <div class="watermark-field">
                                <label for="watermarkFont">Font Style</label>
                                <select id="watermarkFont">
                                    <option value="Arial">Arial</option>
                                    <option value="Georgia">Georgia</option>
                                    <option value="Verdana">Verdana</option>
                                    <option value="Tahoma">Tahoma</option>
                                    <option value="Times New Roman">Times New Roman</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <div id="watermarkImageSettings" hidden>
                        <div class="watermark-field">
                            <label for="watermarkLogoInput">Upload Logo</label>
                            <input type="file" id="watermarkLogoInput"
                                accept="image/png,image/jpeg,image/webp">
                            <small>Transparent PNG logos work especially well.</small>
                        </div>
                    </div>

                    <div class="watermark-settings-grid">

                        <div class="watermark-field">
                            <label for="watermarkPosition">Position</label>
                            <select id="watermarkPosition">
                                <option value="top-left">Top Left</option>
                                <option value="top-center">Top Center</option>
                                <option value="top-right">Top Right</option>
                                <option value="center-left">Center Left</option>
                                <option value="center">Center</option>
                                <option value="center-right">Center Right</option>
                                <option value="bottom-left">Bottom Left</option>
                                <option value="bottom-center">Bottom Center</option>
                                <option value="bottom-right" selected>Bottom Right</option>
                            </select>
                        </div>

                        <div class="watermark-field">
                            <label for="watermarkSize">
                                Size: <span id="watermarkSizeValue">5%</span>
                            </label>
                            <input type="range" id="watermarkSize"
                                min="2" max="20" value="5">
                        </div>

                        <div class="watermark-field">
                            <label for="watermarkOpacity">
                                Opacity: <span id="watermarkOpacityValue">60%</span>
                            </label>
                            <input type="range" id="watermarkOpacity"
                                min="10" max="100" value="60">
                        </div>

                        <div class="watermark-field">
                            <label for="watermarkMargin">
                                Edge Spacing: <span id="watermarkMarginValue">3%</span>
                            </label>
                            <input type="range" id="watermarkMargin"
                                min="0" max="15" value="3">
                        </div>

                    </div>

                    <div class="watermark-field">
                        <label for="watermarkFormat">Output Format</label>
                        <select id="watermarkFormat">
                            <option value="image/jpeg">JPG</option>
                            <option value="image/png">PNG</option>
                            <option value="image/webp">WebP</option>
                        </select>
                    </div>

                    <div class="watermark-field" id="watermarkQualityField">
                        <label for="watermarkQuality">
                            Image Quality: <span id="watermarkQualityValue">90%</span>
                        </label>
                        <input type="range" id="watermarkQuality"
                            min="10" max="100" value="90">
                    </div>

                    <div class="watermark-actions">
                        <button type="button" class="tool-btn-light"
                            id="watermarkChooseAnother">Choose Another Image</button>

                        <button type="button" class="tool-btn-primary"
                            id="watermarkDownloadBtn">Download Watermarked Image</button>
                    </div>

                    <p class="watermark-status" id="watermarkStatus"
                        role="status" aria-live="polite"></p>

                </div>
            </div>
        </div>

        <div class="tool-content-section">
            <h2>How to Add a Watermark to an Image?</h2>
            <ol>
                <li>Upload the image you want to protect.</li>
                <li>Choose a text watermark or upload your logo.</li>
                <li>Set the watermark position, size and opacity.</li>
                <li>Preview your changes.</li>
                <li>Download your watermarked image.</li>
            </ol>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('js/image-watermark.js') }}"></script>
@endpush
