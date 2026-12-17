
@extends('layouts.app')

@section('title', 'Online Signature Maker - Indian Utility Tools')

@section('description', 'Create, draw and resize your digital signature. Download transparent PNG or JPG for exam and government application forms.')

@section('content')

<div class="signature-tool-page">

    <div class="signature-hero">
        <div class="container">
            <div class="passport-breadcrumb">
                <a href="{{ url('/') }}">Home</a>
                <span>/</span>
                <a href="{{ url('/categories/image-tools') }}">Image Tools</a>
                <span>/</span>
                <span>Signature Maker</span>
            </div>

            <h1>Online Signature Maker</h1>
            <p>Create your handwritten digital signature and download it for online forms, competitive exams and applications.</p>
        </div>
    </div>

    <div class="container signature-container">

        <div class="signature-notice">
            <strong>Privacy:</strong> Your signature is processed inside your browser.
            It is not uploaded to our server.
        </div>

        <div class="signature-workspace">

            <div class="signature-editor">

                <div class="signature-section">
                    <h3>1. Draw your signature</h3>

                    <div class="signature-canvas-wrapper">
                        <canvas id="signatureCanvas" width="900" height="300"></canvas>
                    </div>

                    <small class="signature-help">
                        Draw using your mouse, finger or stylus.
                    </small>

                    <div class="signature-actions">
                        <button type="button" id="signatureUndo">Undo</button>
                        <button type="button" id="signatureClear">Clear</button>
                    </div>
                </div>

                <div class="signature-section">
                    <h3>2. Signature colour</h3>

                    <div class="signature-colors">
                        <button type="button" data-color="#000000"
                            style="background:#000000" class="signature-color active"
                            aria-label="Black"></button>

                        <button type="button" data-color="#003399"
                            style="background:#003399" class="signature-color"
                            aria-label="Blue"></button>

                        <button type="button" data-color="#e53935"
                            style="background:#e53935" class="signature-color"
                            aria-label="Red"></button>
                    </div>

                    <label for="signatureCustomColor">Custom ink colour</label>
                    <input type="color" id="signatureCustomColor" value="#000000">
                </div>

                <div class="signature-section">
                    <h3>3. Pen thickness</h3>

                    <label for="signaturePenSize">
                        Pen size: <strong id="signaturePenValue">5 px</strong>
                    </label>

                    <input type="range" id="signaturePenSize"
                        min="1" max="20" value="5">
                </div>

                <div class="signature-section">
                    <h3>4. Upload existing signature</h3>

                    <input type="file" id="signatureUpload"
                        accept="image/png,image/jpeg,image/webp">

                    <small class="signature-help">
                        Upload a scanned or photographed signature.
                    </small>
                </div>

                <div class="signature-section">
                    <h3>5. Background settings</h3>

                    <label class="signature-checkbox">
                        <input type="checkbox" id="signatureTransparent" checked>
                        Remove white background (transparent PNG)
                    </label>

                    <label for="signatureThreshold">
                        White removal strength:
                        <strong id="signatureThresholdValue">35</strong>
                    </label>

                    <input type="range" id="signatureThreshold"
                        min="0" max="100" value="35">

                    <small class="signature-help">
                        Higher values remove more near-white pixels.
                    </small>
                </div>

                <div class="signature-section">
                    <h3>6. Output dimensions</h3>

                    <div class="signature-size-grid">
                        <div>
                            <label for="signatureWidth">Width (px)</label>
                            <input type="number" id="signatureWidth"
                                value="600" min="50" max="2000">
                        </div>

                        <div>
                            <label for="signatureHeight">Height (px)</label>
                            <input type="number" id="signatureHeight"
                                value="200" min="50" max="2000">
                        </div>
                    </div>

                    <label class="signature-checkbox">
                        <input type="checkbox" id="signatureMaintainRatio" checked>
                        Maintain aspect ratio
                    </label>

                    <button type="button" id="signatureResize">
                        Apply dimensions
                    </button>
                </div>

                <div class="signature-section">
                    <h3>7. Download signature</h3>

                    <label for="signatureFormat">Download format</label>
                    <select id="signatureFormat">
                        <option value="image/png">PNG (transparent)</option>
                        <option value="image/jpeg">JPG (white background)</option>
                    </select>

                    <button type="button" id="signatureDownload"
                        class="signature-download">
                        Download Signature
                    </button>

                    <button type="button" id="signatureReset"
                        class="signature-reset">
                        Reset Tool
                    </button>
                </div>

            </div>

            <div class="signature-preview-panel">

                <h3>Signature Preview</h3>

                <div class="signature-preview-box">
                    <canvas id="signaturePreview"></canvas>
                </div>

                <div class="signature-preview-info">
                    <span id="signatureDimensions">600 × 200 px</span>
                    <span id="signatureFileSize">Ready to create</span>
                </div>

                <div class="signature-tips">
                    <strong>Signature tips for competitive exams</strong>
                    <ul>
                        <li>Use a clear and readable signature.</li>
                        <li>Prefer black or blue ink if permitted.</li>
                        <li>Keep the signature within the required dimensions.</li>
                        <li>Check the authority's maximum file-size requirement.</li>
                        <li>Do not use another person's signature.</li>
                    </ul>
                </div>

            </div>

        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('js/signature-maker.js') }}"></script>
@endpush
