
@extends('layouts.app')

@section('title', 'Free Online Image Collage Maker - Indian Utility Tools')

@section('description', 'Create beautiful photo collages online for free. Combine multiple photos, choose layouts, customize spacing and backgrounds, and download your collage.')

@section('content')

<div class="image-tool-page">
    <div class="container">

        <div class="tool-breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>/</span>
            <a href="{{ url('/categories/image-tools') }}">Image Tools</a>
            <span>/</span>
            <span>Image Collage Maker</span>
        </div>

        <div class="tool-heading">
            <h1>Image Collage Maker</h1>
            <p>Combine your favourite photos into a beautiful collage. Choose a layout, customize the design and download it.</p>
        </div>

        <div class="collage-card">

            <div class="collage-upload-area" id="collageUploadArea">
                <input type="file" id="collageImageInput"
                    accept="image/jpeg,image/png,image/webp" multiple hidden>

                <div class="collage-upload-content">
                    <div class="collage-upload-icon">🖼️</div>
                    <h3>Upload Your Photos</h3>
                    <p>Select up to 9 images to create your collage</p>

                    <button type="button" class="tool-btn-primary"
                        id="collageBrowseBtn">Choose Photos</button>

                    <small>JPG, JPEG, PNG and WebP · Maximum 10 MB per image</small>
                </div>
            </div>

            <div class="collage-workspace" id="collageWorkspace" hidden>

                <div class="collage-preview-heading">
                    <div>
                        <h3>Your Photo Collage</h3>
                        <p>Customize your layout and preview the result.</p>
                    </div>

                    <button type="button" class="tool-btn-light"
                        id="collageAddMoreBtn">+ Add Photos</button>
                </div>

                <div class="collage-preview-area">
                    <canvas id="collageCanvas"></canvas>
                </div>

                <div class="collage-settings">

                    <div class="collage-setting-section">
                        <h3>Selected Photos</h3>
                        <p class="collage-help">Use the arrows to change photo order.</p>
                        <div class="collage-photo-list" id="collagePhotoList"></div>
                    </div>

                    <div class="collage-setting-section">
                        <h3>Collage Layout</h3>

                        <div class="collage-field">
                            <label for="collageLayout">Number of Photos</label>
                            <select id="collageLayout">
                                <option value="2">2 Photos</option>
                                <option value="3">3 Photos</option>
                                <option value="4" selected>4 Photos</option>
                                <option value="6">6 Photos</option>
                                <option value="9">9 Photos</option>
                            </select>
                            <small>Each layout uses equal-sized grid cells.</small>
                        </div>
                    </div>

                    <div class="collage-setting-section">
                        <h3>Canvas Shape</h3>

                        <div class="collage-field">
                            <label for="collageShape">Aspect Ratio</label>
                            <select id="collageShape">
                                <option value="square">Square (1:1)</option>
                                <option value="landscape">Landscape (4:3)</option>
                                <option value="portrait">Portrait (3:4)</option>
                                <option value="wide">Wide (16:9)</option>
                                <option value="story">Story (9:16)</option>
                            </select>
                        </div>
                    </div>

                    <div class="collage-setting-section">
                        <h3>Customize Design</h3>

                        <div class="collage-settings-grid">

                            <div class="collage-field">
                                <label for="collageSpacing">
                                    Spacing: <span id="collageSpacingValue">12 px</span>
                                </label>
                                <input type="range" id="collageSpacing"
                                    min="0" max="40" value="12">
                            </div>

                            <div class="collage-field">
                                <label for="collageRadius">
                                    Corner Radius: <span id="collageRadiusValue">8 px</span>
                                </label>
                                <input type="range" id="collageRadius"
                                    min="0" max="40" value="8">
                            </div>

                            <div class="collage-field">
                                <label for="collageBackground">Background Colour</label>
                                <input type="color" id="collageBackground"
                                    value="#ffffff">
                            </div>

                        </div>
                    </div>

                    <div class="collage-setting-section">
                        <h3>Download Settings</h3>

                        <div class="collage-settings-grid">

                            <div class="collage-field">
                                <label for="collageFormat">Output Format</label>
                                <select id="collageFormat">
                                    <option value="image/jpeg">JPG</option>
                                    <option value="image/png">PNG</option>
                                    <option value="image/webp">WebP</option>
                                </select>
                            </div>

                            <div class="collage-field" id="collageQualityField">
                                <label for="collageQuality">
                                    Image Quality:
                                    <span id="collageQualityValue">90%</span>
                                </label>
                                <input type="range" id="collageQuality"
                                    min="10" max="100" value="90">
                            </div>

                        </div>
                    </div>

                    <div class="collage-actions">
                        <button type="button" class="tool-btn-light"
                            id="collageClearBtn">Remove All Photos</button>

                        <button type="button" class="tool-btn-primary"
                            id="collageDownloadBtn">Download Collage</button>
                    </div>

                    <p class="collage-status" id="collageStatus"
                        role="status" aria-live="polite"></p>

                </div>
            </div>
        </div>

        <div class="tool-content-section">
            <h2>How to Make a Photo Collage?</h2>
            <ol>
                <li>Upload up to 9 photos from your device.</li>
                <li>Choose a layout based on the number of photos.</li>
                <li>Select a square, landscape or portrait canvas.</li>
                <li>Customize spacing, corners and background colour.</li>
                <li>Download your finished collage.</li>
            </ol>

            <h2>Why Use an Online Collage Maker?</h2>
            <p>Create photo collections for social media, family memories, travel albums and personal projects without installing editing software.</p>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('js/image-collage.js') }}"></script>
@endpush
