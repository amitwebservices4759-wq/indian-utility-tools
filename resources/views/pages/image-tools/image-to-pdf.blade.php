
@extends('layouts.app')

@section('title', 'Free Image to PDF Converter - Indian Utility Tools')

@section('description', 'Convert multiple JPG, PNG and WebP images into one PDF online. Choose page size, orientation and margins for free.')

@section('content')

<div class="image-tool-page">
    <div class="container">

        <div class="tool-breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>/</span>
            <a href="{{ url('/categories/image-tools') }}">Image Tools</a>
            <span>/</span>
            <span>Image to PDF</span>
        </div>

        <div class="tool-heading">
            <h1>Image to PDF Converter</h1>
            <p>Convert multiple images into a single PDF document. Arrange images and customize your PDF page settings.</p>
        </div>

        <div class="image-pdf-card">

            <form id="imagePdfForm"
                action="{{ route('image.to.pdf.convert') }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                <div class="image-pdf-upload" id="imagePdfUpload">
                    <input type="file" id="imagePdfInput"
                        accept="image/jpeg,image/png,image/webp"
                        multiple hidden>

                    <div class="image-pdf-upload-icon">📄</div>
                    <h3>Upload Your Images</h3>
                    <p>Select multiple JPG, PNG or WebP images</p>

                    <button type="button" class="tool-btn-primary"
                        id="imagePdfBrowseBtn">Choose Images</button>

                    <small>Maximum 15 images, 10 MB per image</small>
                </div>

                <div class="image-pdf-workspace" id="imagePdfWorkspace" hidden>

                    <div class="image-pdf-section-heading">
                        <div>
                            <h3>Selected Images</h3>
                            <p>Use the arrows to arrange the PDF page order.</p>
                        </div>

                        <button type="button" class="tool-btn-light"
                            id="imagePdfAddMoreBtn">+ Add More</button>
                    </div>

                    <div class="image-pdf-list" id="imagePdfList"></div>

                    <div class="image-pdf-settings">
                        <h3>PDF Settings</h3>

                        <div class="image-pdf-settings-grid">

                            <div class="image-pdf-field">
                                <label for="imagePdfPageSize">Page Size</label>
                                <select name="page_size" id="imagePdfPageSize">
                                    <option value="A4" selected>A4</option>
                                    <option value="A5">A5</option>
                                    <option value="LETTER">Letter</option>
                                    <option value="LEGAL">Legal</option>
                                </select>
                            </div>

                            <div class="image-pdf-field">
                                <label for="imagePdfOrientation">Orientation</label>
                                <select name="orientation" id="imagePdfOrientation">
                                    <option value="portrait">Portrait</option>
                                    <option value="landscape">Landscape</option>
                                </select>
                            </div>

                            <div class="image-pdf-field">
                                <label for="imagePdfMargin">Page Margin</label>
                                <select name="margin" id="imagePdfMargin">
                                    <option value="0">No Margin</option>
                                    <option value="5">Small (5 mm)</option>
                                    <option value="10" selected>Normal (10 mm)</option>
                                    <option value="20">Large (20 mm)</option>
                                </select>
                            </div>

                        </div>
                    </div>

                    <div class="image-pdf-actions">
                        <button type="button" class="tool-btn-light"
                            id="imagePdfClearBtn">Remove All Images</button>

                        <button type="submit" class="tool-btn-primary"
                            id="imagePdfConvertBtn">
                            Convert to PDF
                        </button>
                    </div>

                    <p class="image-pdf-status" id="imagePdfStatus"
                        role="status" aria-live="polite"></p>

                </div>
            </form>
        </div>

        <div class="tool-content-section">
            <h2>How to Convert Images to PDF?</h2>
            <ol>
                <li>Select one or more images from your device.</li>
                <li>Arrange the images in the order you want.</li>
                <li>Choose your PDF page size and orientation.</li>
                <li>Set the page margins.</li>
                <li>Click Convert to PDF to download your document.</li>
            </ol>

            <h2>Supported Image Formats</h2>
            <p>Upload JPG, JPEG, PNG and WebP images. Each image is placed on a separate PDF page.</p>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('js/image-to-pdf.js') }}"></script>
@endpush
