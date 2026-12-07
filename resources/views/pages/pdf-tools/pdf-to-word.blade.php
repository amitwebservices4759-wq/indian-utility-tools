
@extends('layouts.app')

@section('title', 'PDF to Word Converter - Indian Utility Tools')

@section('content')

<section class="tool-page">
    <div class="container">

        <x-breadcrumb :items="[
            ['label' => 'PDF Tools', 'url' => route('categories.pdf-tools')],
            ['label' => 'PDF to Word']
        ]" />

        <x-page-heading
            title="PDF to Word"
            description="Convert PDF documents into editable Word files (DOCX) online."
        />

        <div class="merge-pdf-card">

            <form
                action="{{ route('pdf.to-word.process') }}"
                method="POST"
                enctype="multipart/form-data"
                id="pdfToWordForm"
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
                    <h3>Convert PDF to editable Word</h3>

                    <p>
                        Upload your PDF document and convert it into a
                        Microsoft Word compatible DOCX file.
                    </p>

                    <div class="pdf-word-format">
                        <div>
                            <span>📄</span>
                            <strong>PDF</strong>
                        </div>

                        <span class="pdf-word-arrow">→</span>

                        <div>
                            <span>📝</span>
                            <strong>WORD DOCX</strong>
                        </div>
                    </div>
                </div>

                <button
                    type="submit"
                    id="convertSubmit"
                    class="merge-submit-btn"
                >
                    Convert PDF to Word
                </button>

                <div id="convertProcessing" class="merge-processing" hidden>
                    Converting your PDF. Please wait...
                </div>

            </form>
        </div>

        <section class="split-how-section">

            <h2>How to Convert PDF to Word</h2>

            <div class="split-steps">

                <div>
                    <strong>1. Upload PDF</strong>
                    <p>Select the PDF document from your device.</p>
                </div>

                <div>
                    <strong>2. Convert document</strong>
                    <p>Our converter processes your PDF into DOCX format.</p>
                </div>

                <div>
                    <strong>3. Download Word</strong>
                    <p>Download and edit your converted Word document.</p>
                </div>

            </div>
        </section>

        <section class="pdf-word-note">
            <h3>Conversion information</h3>
            <p>
                Complex layouts, scanned documents, tables and images may not
                convert perfectly. Scanned PDFs may require OCR to produce
                editable text.
            </p>
        </section>

    </div>
</section>

@endsection

@push('scripts')
<script src="{{ asset('js/pdf-to-word.js') }}"></script>
@endpush
