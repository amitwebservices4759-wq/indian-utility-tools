@extends('layouts.app')

@section('title', 'Passport Photo Maker - Indian Utility Tools')
@section('description', 'Create passport-size photos with automatic AI background removal, custom colours, text and signatures.')

@section('content')
<div class="passport-tool-page">
    <div class="passport-hero">
        <div class="container">
            <div class="passport-breadcrumb">
                <a href="{{ url('/') }}">Home</a><span>/</span>
                <a href="{{ url('/categories/image-tools') }}">Image Tools</a><span>/</span>
                <span>Passport Photo Maker</span>
            </div>
            <h1>Passport Photo Maker</h1>
            <p>Create passport-size photos for competitive exams, government forms, admissions and job applications.</p>
        </div>
    </div>

    <div class="container passport-container">
        <div class="passport-notice">
            <strong>Important:</strong> Always check the dimensions, background colour and file-size requirements specified by your exam or application authority.
            Your photograph is processed in your browser and is not uploaded to our server.
        </div>

        <div class="passport-workspace">
            <div class="passport-editor-panel">
                <div class="passport-section">
                    <h3>1. Upload photograph</h3>
                    <label for="passportImageInput" class="passport-upload-box" id="passportUploadBox">
                        <span class="passport-upload-icon">📷</span>
                        <strong>Choose your photograph</strong>
                        <small>JPG, PNG or WebP · Maximum 10 MB</small>
                    </label>
                    <input type="file" id="passportImageInput" accept="image/jpeg,image/png,image/webp" hidden>
                    <p class="passport-file-name" id="passportFileName"></p>
                </div>

                <div class="passport-section">
                    <h3>2. Photo size</h3>
                    <label for="passportPreset">Select photo dimensions</label>
                    <select id="passportPreset" class="passport-control">
                        <option value="35x45">35 × 45 mm (approx. 413 × 531 px at 300 DPI)</option>
                        <option value="2x2">2 × 2 inch (600 × 600 px at 300 DPI)</option>
                        <option value="custom">Custom dimensions</option>
                    </select>
                    <div class="passport-custom-size" id="passportCustomSize" hidden>
                        <div><label for="passportWidth">Width (px)</label><input type="number" id="passportWidth" value="413" min="100" max="2000" class="passport-control"></div>
                        <div><label for="passportHeight">Height (px)</label><input type="number" id="passportHeight" value="531" min="100" max="2000" class="passport-control"></div>
                    </div>
                    <small class="passport-help">These are pixel dimensions, not a guarantee of acceptance by any authority.</small>
                </div>

                <div class="passport-section">
                    <h3>3. Change background</h3>
                    <p class="passport-help">The AI detects the person automatically. White is selected by default; you can choose another colour if needed.</p>
                    <div class="passport-colors">
                        <button type="button" class="passport-color active" data-color="#ffffff" style="background:#ffffff" aria-label="White"></button>
                        <button type="button" class="passport-color" data-color="#dceeff" style="background:#dceeff" aria-label="Light blue"></button>
                        <button type="button" class="passport-color" data-color="#e53935" style="background:#e53935" aria-label="Red"></button>
                        <button type="button" class="passport-color" data-color="#eeeeee" style="background:#eeeeee" aria-label="Light grey"></button>
                    </div>
                    <label for="passportCustomColor">Custom background colour</label>
                    <input type="color" id="passportCustomColor" value="#ffffff" class="passport-color-picker">
                    <div class="passport-ai-status" id="passportAiStatus" role="status">AI model will load when you select a photo.</div>
                    <button type="button" id="passportReprocess" class="passport-secondary" disabled>Run background removal again</button>
                </div>

                <div class="passport-section">
                    <h3>4. Add text</h3>
                    <label for="passportName">Name</label>
                    <input type="text" id="passportName" class="passport-control" placeholder="Enter name" maxlength="40">
                    <label for="passportDob">Date of birth</label>
                    <input type="text" id="passportDob" class="passport-control" placeholder="Enter date of birth" maxlength="24">
                    <label for="passportOtherText">Other text</label>
                    <input type="text" id="passportOtherText" class="passport-control" placeholder="Enter other text" maxlength="40">
                    <label for="passportTextColor">Text colour</label>
                    <input type="color" id="passportTextColor" value="#000000" class="passport-color-picker">
                    <label for="passportTextPosition">Text position</label>
                    <select id="passportTextPosition" class="passport-control">
                        <option value="bottom">Bottom</option><option value="top">Top</option>
                    </select>
                </div>

                <div class="passport-section">
                    <h3>5. Add signature</h3>
                    <input type="file" id="passportSignatureInput" accept="image/png,image/jpeg,image/webp" class="passport-control">
                    <label for="passportSignatureWidth">Signature width</label>
                    <input type="range" id="passportSignatureWidth" min="50" max="300" value="150">
                    <small class="passport-help">Transparent PNG gives the cleanest result.</small>
                </div>

                <div class="passport-section">
                    <h3>6. Download</h3>
                    <label for="passportFormat">Image format</label>
                    <select id="passportFormat" class="passport-control">
                        <option value="image/jpeg">JPG</option><option value="image/png">PNG</option>
                    </select>
                    <label for="passportQuality">JPG quality</label>
                    <input type="range" id="passportQuality" min="50" max="100" value="90">
                    <button type="button" id="passportDownload" class="passport-download" disabled>Download Passport Photo</button>
                    <button type="button" id="passportSheet" class="passport-sheet-button" disabled>Download A4 Photo Sheet</button>
                    <button type="button" id="passportReset" class="passport-secondary">Reset editor</button>
                </div>
            </div>

            <div class="passport-preview-panel">
                <div class="passport-preview-heading">
                    <div><h3>Photo Preview</h3><p>Background replacement is automatic.</p></div>
                    <span class="passport-preview-status" id="passportStatus">No photo selected</span>
                </div>
                <div class="passport-canvas-wrapper">
                    <canvas id="passportCanvas" width="413" height="531"></canvas>
                    <div class="passport-empty" id="passportEmpty"><span>🖼️</span><strong>Your photo will appear here</strong><small>Upload a photograph to start editing</small></div>
                </div>
                <div class="passport-preview-info"><span id="passportDimensions">413 × 531 px</span><span>AI background removal</span></div>
                <div class="passport-tips">
                    <strong>Tips for a good passport photo</strong>
                    <ul>
                        <li>Use a clear, front-facing photograph with the full head and shoulders visible.</li>
                        <li>Use good lighting and avoid a heavily cluttered background.</li>
                        <li>Check hair and shoulder edges after automatic removal.</li>
                        <li>Verify the application authority's exact photo rules before submission.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    window.passportPhotoConfig = {
        wasmPath: @json(asset('vendor/mediapipe/wasm')),
        modelPath: @json(asset('models/selfie_segmenter.tflite')),
    };
</script>
@vite('resources/js/passport-photo.js')
@endpush
