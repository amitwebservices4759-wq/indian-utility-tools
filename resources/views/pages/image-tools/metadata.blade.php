
@extends('layouts.app')

@section('title', 'Free Image Metadata Viewer - Indian Utility Tools')

@section('description', 'View image dimensions, file size, format and available EXIF metadata including camera details, date taken and GPS information.')

@section('content')

<div class="image-tool-page">
    <div class="container">

        <div class="tool-breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>/</span>
            <a href="{{ url('/categories/image-tools') }}">Image Tools</a>
            <span>/</span>
            <span>Image Metadata Viewer</span>
        </div>

        <div class="tool-heading">
            <h1>Image Metadata Viewer</h1>
            <p>View image properties and available EXIF information, including camera details and location data.</p>
        </div>

        <div class="metadata-card">

            <div class="metadata-upload-area" id="metadataUploadArea">
                <input type="file" id="metadataImageInput"
                    accept="image/jpeg,image/png,image/webp" hidden>

                <div class="metadata-upload-content">
                    <div class="metadata-upload-icon">🔍</div>
                    <h3>Upload an Image</h3>
                    <p>Drag and drop your image here or browse files</p>

                    <button type="button" class="tool-btn-primary"
                        id="metadataBrowseBtn">Choose Image</button>

                    <small>JPG, JPEG, PNG and WebP (Maximum 10 MB)</small>
                </div>
            </div>

            <div class="metadata-workspace" id="metadataWorkspace" hidden>

                <div class="metadata-preview-heading">
                    <div>
                        <h3>Image Information</h3>
                        <p>Properties and metadata extracted from your image.</p>
                    </div>

                    <button type="button" class="tool-btn-light"
                        id="metadataChooseAnother">Choose Another Image</button>
                </div>

                <div class="metadata-image-preview">
                    <img id="metadataPreview" alt="Uploaded image preview">
                    <div>
                        <strong id="metadataFileName"></strong>
                        <span id="metadataFileSummary"></span>
                    </div>
                </div>

                <div class="metadata-section">
                    <h3>Basic Information</h3>
                    <div class="metadata-table" id="metadataBasic"></div>
                </div>

                <div class="metadata-section">
                    <h3>Camera & EXIF Information</h3>
                    <div class="metadata-table" id="metadataExif"></div>
                </div>

                <div class="metadata-section" id="metadataGpsSection" hidden>
                    <h3>GPS Location Information</h3>
                    <p class="metadata-privacy-note">
                        GPS information can reveal where a photograph was taken.
                        Be careful before sharing these coordinates publicly.
                    </p>
                    <div class="metadata-table" id="metadataGps"></div>
                </div>

                <div class="metadata-empty" id="metadataNoExif" hidden>
                    <strong>No EXIF metadata found</strong>
                    <p>This image does not contain readable EXIF camera information.</p>
                </div>

                <div class="metadata-actions">
                    <button type="button" class="tool-btn-light"
                        id="metadataCopyBtn">Copy Metadata</button>

                    <button type="button" class="tool-btn-primary"
                        id="metadataDownloadBtn">Download JSON</button>
                </div>

                <p class="metadata-status" id="metadataStatus"
                    role="status" aria-live="polite"></p>

            </div>
        </div>

        <div class="tool-content-section">
            <h2>What Is Image Metadata?</h2>
            <p>Image metadata is information stored in an image file. It can include image dimensions, file format, camera model, date taken and GPS location.</p>

            <h2>How to View Image Metadata?</h2>
            <ol>
                <li>Upload a JPG, PNG or WebP image.</li>
                <li>View the image's basic properties.</li>
                <li>Check available EXIF camera and GPS information.</li>
                <li>Copy the metadata or download it as a JSON file.</li>
            </ol>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('js/image-metadata.js') }}"></script>
@endpush
