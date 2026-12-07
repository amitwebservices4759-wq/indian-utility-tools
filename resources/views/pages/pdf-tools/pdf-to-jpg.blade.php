
@extends('layouts.app')

@section('title', 'PDF to JPG Converter - Indian Utility Tools')

@section('content')

<section class="tool-page">
    <div class="container">

        <x-breadcrumb :items="[
            ['label' => 'PDF Tools', 'url' => route('categories.pdf-tools')],
            ['label' => 'PDF to JPG']
        ]" />

        <x-page-heading
            title="PDF to JPG"
            description="Extract each page of your PDF as a separate file. Download all pages in one ZIP file."
        />

        <div class="merge-pdf-card">

            <form
                action="{{ route('pdf.to-jpg.process') }}"
                method="POST"
                enctype="multipart/form-data"
                id="pdfToJpgForm"
            >
                @csrf

                <label for="pdfFile" class="merge-upload-area" id="uploadArea">

                    <div class="merge-upload-icon">📄</div>

                    <h3>Select PDF file</h3>

                    <p>Click to upload or drag and drop your PDF here</p>

                    <span>PDF only · Maximum size 20 MB</span>

                    <input
                        type="file"
                        name="pdf_file"
                        id="pdfFile"
                        accept=".pdf,application/pdf"
                        hidden
                        required
                    >

                </label>

                <div id="selectedPdf" class="split-selected-file" hidden>

                    <span>📕</span>

                    <div>
                        <strong id="pdfFileName"></strong>
                        <small id="pdfFileSize"></small>
                    </div>

                    <button type="button" id="removePdf">Remove</button>

                </div>

                @error('pdf_file')
                    <p class="text-danger">{{ $message }}</p>
                @enderror

                <div class="pdf-word-info">

                    <h3>Extract PDF pages into individual files</h3>

                    <p>
                        Every page of your PDF will be extracted into
                        a separate PDF file.
                    </p>

                    <div class="pdf-word-format">

                        <div>
                            <span>📄</span>
                            <strong>PDF</strong>
                        </div>

                        <span class="pdf-word-arrow">→</span>

                        <div>
                            <span>📑</span>
                            <strong>PDF PAGES</strong>
                        </div>

                    </div>

                    <div class="pdf-jpg-details">
                        <span>✓ All pages extracted</span>
                        <span>✓ One file per page</span>
                        <span>✓ ZIP download</span>
                    </div>

                </div>

                <button
                    type="submit"
                    id="convertSubmit"
                    class="merge-submit-btn"
                >
                    Extract PDF Pages
                </button>

                <div id="convertProcessing" class="merge-processing" hidden>
                    Extracting PDF pages. Please wait...
                </div>

            </form>

        </div>

        <section class="split-how-section">

            <h2>How to Convert PDF to JPG</h2>

            <div class="split-steps">

                <div>
                    <strong>1. Upload PDF</strong>
                    <p>Select your PDF document.</p>
                </div>

                <div>
                    <strong>2. Extract pages</strong>
                    <p>Each PDF page is extracted into a separate file.</p>
                </div>

                <div>
                    <strong>3. Download pages</strong>
                    <p>Download all pages in a ZIP file.</p>
                </div>

            </div>

        </section>

        <section class="pdf-word-note">

            <h3>Conversion information</h3>

            <p>
                Each page of your PDF is extracted as a separate PDF file
                and bundled into a ZIP archive for easy download.
            </p>

        </section>

    </div>
</section>

@endsection

@push('scripts')
<script src="{{ asset('js/pdf-to-jpg.js') }}"></script>
@endpush
