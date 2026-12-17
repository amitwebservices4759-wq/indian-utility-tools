
@extends('layouts.app')

@section('title', 'Free Online Image Filters - Indian Utility Tools')

@section('description', 'Apply beautiful filters to your photos online. Adjust brightness, contrast and saturation, and download edited images for free.')

@section('content')

<div class="image-tool-page">
    <div class="container">

        <div class="tool-breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>/</span>
            <a href="{{ url('/categories/image-tools') }}">Image Tools</a>
            <span>/</span>
            <span>Image Filters</span>
        </div>

        <div class="tool-heading">
            <h1>Image Filters</h1>
            <p>Enhance your photos with beautiful filters and custom image adjustments.</p>
        </div>

        <div class="image-filters-card">

            <div class="filters-upload-area" id="filtersUploadArea">
                <input type="file" id="filtersImageInput"
                    accept="image/jpeg,image/png,image/webp" hidden>

                <div class="filters-upload-content">
                    <div class="filters-upload-icon">🎨</div>
                    <h3>Upload Your Image</h3>
                    <p>Drag and drop an image here or browse files</p>
                    <button type="button" class="tool-btn-primary"
                        id="filtersBrowseBtn">Choose Image</button>
                    <small>JPG, JPEG, PNG and WebP (Maximum 10 MB)</small>
                </div>
            </div>

            <div class="filters-workspace" id="filtersWorkspace" hidden>

                <div class="filters-preview-heading">
                    <div>
                        <h3>Image Preview</h3>
                        <p>Select a filter or customize the image settings.</p>
                    </div>

                    <button type="button" class="tool-btn-light"
                        id="filtersResetBtn">Reset All</button>
                </div>

                <div class="filters-preview-area">
                    <div class="filters-preview-panel">
                        <span>Original</span>
                        <canvas id="filtersOriginalCanvas"></canvas>
                    </div>

                    <div class="filters-preview-panel">
                        <span>Edited Preview</span>
                        <canvas id="filtersEditedCanvas"></canvas>
                    </div>
                </div>

                <div class="filters-section">
                    <h3>Choose a Filter</h3>

                    <div class="filters-presets" id="filtersPresets">

                        <button type="button" class="filter-preset active"
                            data-filter="original">
                            <span class="filter-preset-icon">◉</span>
                            <span>Original</span>
                        </button>

                        <button type="button" class="filter-preset"
                            data-filter="grayscale">
                            <span class="filter-preset-icon">⚫</span>
                            <span>Grayscale</span>
                        </button>

                        <button type="button" class="filter-preset"
                            data-filter="sepia">
                            <span class="filter-preset-icon">🟤</span>
                            <span>Sepia</span>
                        </button>

                        <button type="button" class="filter-preset"
                            data-filter="vintage">
                            <span class="filter-preset-icon">📷</span>
                            <span>Vintage</span>
                        </button>

                        <button type="button" class="filter-preset"
                            data-filter="warm">
                            <span class="filter-preset-icon">🌅</span>
                            <span>Warm</span>
                        </button>

                        <button type="button" class="filter-preset"
                            data-filter="cool">
                            <span class="filter-preset-icon">❄️</span>
                            <span>Cool</span>
                        </button>

                        <button type="button" class="filter-preset"
                            data-filter="bright">
                            <span class="filter-preset-icon">☀️</span>
                            <span>Bright</span>
                        </button>

                        <button type="button" class="filter-preset"
                            data-filter="dark">
                            <span class="filter-preset-icon">🌙</span>
                            <span>Dark</span>
                        </button>

                        <button type="button" class="filter-preset"
                            data-filter="contrast">
                            <span class="filter-preset-icon">◐</span>
                            <span>High Contrast</span>
                        </button>

                    </div>
                </div>

                <div class="filters-section">
                    <h3>Adjust Image</h3>

                    <div class="filters-adjustments">

                        <div class="filter-adjustment">
                            <div>
                                <label for="filtersBrightness">Brightness</label>
                                <strong id="filtersBrightnessValue">100%</strong>
                            </div>
                            <input type="range" id="filtersBrightness"
                                min="0" max="200" value="100">
                        </div>

                        <div class="filter-adjustment">
                            <div>
                                <label for="filtersContrast">Contrast</label>
                                <strong id="filtersContrastValue">100%</strong>
                            </div>
                            <input type="range" id="filtersContrast"
                                min="0" max="200" value="100">
                        </div>

                        <div class="filter-adjustment">
                            <div>
                                <label for="filtersSaturation">Saturation</label>
                                <strong id="filtersSaturationValue">100%</strong>
                            </div>
                            <input type="range" id="filtersSaturation"
                                min="0" max="200" value="100">
                        </div>

                    </div>
                </div>

                <div class="filters-export">

                    <div class="filter-export-option">
                        <label for="filtersFormat">Output Format</label>
                        <select id="filtersFormat">
                            <option value="image/jpeg">JPG</option>
                            <option value="image/png">PNG</option>
                            <option value="image/webp">WebP</option>
                        </select>
                    </div>

                    <div class="filter-export-option" id="filtersQualityOption">
                        <label for="filtersQuality">
                            Image Quality:
                            <span id="filtersQualityValue">90%</span>
                        </label>
                        <input type="range" id="filtersQuality"
                            min="10" max="100" value="90">
                    </div>

                </div>

                <div class="filters-actions">
                    <button type="button" class="tool-btn-light"
                        id="filtersChooseAnother">Choose Another Image</button>

                    <button type="button" class="tool-btn-primary"
                        id="filtersDownloadBtn">Download Edited Image</button>
                </div>

                <p class="filters-status" id="filtersStatus"
                    role="status" aria-live="polite"></p>

            </div>
        </div>

        <div class="tool-content-section">
            <h2>How to Apply Filters to an Image?</h2>
            <ol>
                <li>Upload a JPG, PNG or WebP image.</li>
                <li>Choose a preset filter such as Vintage, Sepia or Grayscale.</li>
                <li>Adjust brightness, contrast and saturation.</li>
                <li>Preview the edited image.</li>
                <li>Choose an output format and download your image.</li>
            </ol>

            <h2>Why Use Image Filters?</h2>
            <p>Image filters help enhance photographs, create different visual styles and improve the appearance of images without installing editing software.</p>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('js/image-filters.js') }}"></script>
@endpush
