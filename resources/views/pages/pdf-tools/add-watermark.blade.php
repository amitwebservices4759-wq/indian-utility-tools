
@extends('layouts.app')

@section('content')
<section class="tool-page">
    <div class="container">

        <x-breadcrumb :items="[
            ['label' => 'PDF Tools', 'url' => route('categories.pdf-tools')],
            ['label' => 'Add Watermark']
        ]" />

        <x-page-heading
            title="Add Watermark to PDF"
            description="Add custom text to every page of your PDF. Choose your watermark text, color, size, and position."
        />

        <div class="watermark-pdf-wrapper">

            <div class="watermark-pdf-card">

                @if(session('error'))
                    <div class="watermark-pdf-alert">
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="watermark-pdf-alert">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form
                    action="{{ route('pdf.watermark.process') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    id="watermarkPdfForm"
                >
                    @csrf

                    <input
                        type="file"
                        name="pdf_file"
                        id="watermarkPdfInput"
                        accept=".pdf,application/pdf"
                        hidden
                        required
                    >

                    <div class="watermark-pdf-upload" id="watermarkPdfDropArea">
                        <div class="watermark-pdf-upload-icon">📄</div>
                        <h3>Select PDF File</h3>
                        <p>Drag and drop your PDF here or browse your device</p>

                        <button type="button" id="watermarkPdfBrowse">
                            Browse PDF
                        </button>

                        <small>PDF only · Maximum file size 20 MB</small>
                    </div>

                    <div class="watermark-pdf-file" id="watermarkPdfSelected" hidden>
                        <div class="watermark-pdf-file-icon">PDF</div>

                        <div class="watermark-pdf-file-details">
                            <strong id="watermarkPdfFileName"></strong>
                            <small id="watermarkPdfFileSize"></small>
                        </div>

                        <button type="button" id="watermarkPdfRemove">
                            Remove
                        </button>
                    </div>

                    <div class="watermark-pdf-settings">
                        <h3>Watermark Settings</h3>

                        <label for="watermarkText">Watermark Text</label>
                        <input
                            type="text"
                            name="watermark_text"
                            id="watermarkText"
                            maxlength="60"
                            value="{{ old('watermark_text', 'CONFIDENTIAL') }}"
                            placeholder="Enter watermark text"
                            required
                        >

                        <div class="watermark-pdf-settings-grid">

                            <div>
                                <label for="watermarkFontSize">Font Size</label>
                                <select name="font_size" id="watermarkFontSize">
                                    <option value="12">12 px</option>
                                    <option value="16">16 px</option>
                                    <option value="20">20 px</option>
                                    <option value="24" selected>24 px</option>
                                    <option value="30">30 px</option>
                                    <option value="36">36 px</option>
                                    <option value="48">48 px</option>
                                    <option value="60">60 px</option>
                                </select>
                            </div>

                            <div>
                                <label for="watermarkColor">Text Color</label>
                                <select name="color" id="watermarkColor">
                                    <option value="gray" selected>Gray</option>
                                    <option value="red">Red</option>
                                    <option value="blue">Blue</option>
                                    <option value="black">Black</option>
                                </select>
                            </div>

                            <div>
                                <label for="watermarkPosition">Position</label>
                                <select name="position" id="watermarkPosition">
                                    <option value="center" selected>Center</option>
                                    <option value="top">Top</option>
                                    <option value="bottom">Bottom</option>
                                </select>
                            </div>

                        </div>

                        <div class="watermark-pdf-preview">
                            <span>Preview</span>
                            <div id="watermarkPreview">CONFIDENTIAL</div>
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="merge-submit-btn"
                        id="watermarkPdfSubmit"
                        disabled
                    >
                        Add Watermark to PDF
                    </button>

                    <div class="merge-processing" id="watermarkPdfProcessing" hidden>
                        Adding watermark to your PDF. Please wait...
                    </div>
                </form>
            </div>

            <div class="watermark-pdf-info">
                <h3>How to Add Watermark to PDF</h3>
                <ol>
                    <li>Upload your PDF document.</li>
                    <li>Enter your watermark text.</li>
                    <li>Choose font size, color, and position.</li>
                    <li>Click Add Watermark to PDF.</li>
                    <li>Download your watermarked document.</li>
                </ol>
            </div>

        </div>
    </div>
</section>
@endsection

@push('scripts')
    <script src="{{ asset('js/add-watermark.js') }}"></script>
@endpush
