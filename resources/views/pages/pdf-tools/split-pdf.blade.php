
@extends('layouts.app')

@section('title', 'Split PDF Online - Indian Utility Tools')

@section('content')
<section class="tool-page">
    <div class="container">
    <x-breadcrumb :items="[
        ['label' => 'PDF Tools', 'url' => route('categories.pdf-tools')],
        ['label' => 'Split PDF']
    ]" />

    <x-page-heading
        title="Split PDF"
        description="Separate PDF pages into individual PDF files. Upload your PDF and download all pages in a ZIP file."
    />

    <div class="merge-pdf-card">
        <form action="{{ route('pdf.split.process') }}"
              method="POST"
              enctype="multipart/form-data"
              id="splitPdfForm">
            @csrf

            <label for="pdfFile" class="merge-upload-area" id="uploadArea">
                <div class="merge-upload-icon">📄</div>
                <h3>Select PDF file</h3>
                <p>Click to upload or drag and drop your PDF here</p>
                <span>PDF files only · Maximum size 20 MB</span>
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

            <div class="split-info">
                <h3>How splitting works</h3>
                <p>
                    Every page of your PDF will be converted into a separate
                    PDF file and packaged into one ZIP download.
                </p>
                <ul>
                    <li>Page 1 → page-1.pdf</li>
                    <li>Page 2 → page-2.pdf</li>
                    <li>Page 3 → page-3.pdf</li>
                </ul>
            </div>

            <button type="submit" id="splitSubmit" class="merge-submit-btn">
                Split PDF
            </button>

            <div id="splitProcessing" class="merge-processing" hidden>
                Processing your PDF. Please wait...
            </div>
        </form>
    </div>
</section>

    <section class="split-how-section">
        <h2>How to Split PDF Files</h2>
        <div class="split-steps">
            <div>
                <strong>1. Upload PDF</strong>
                <p>Select the PDF file you want to split.</p>
            </div>
            <div>
                <strong>2. Split pages</strong>
                <p>Our tool separates each page into an individual PDF.</p>
            </div>
            <div>
                <strong>3. Download ZIP</strong>
                <p>Download a ZIP containing all your separate PDF files.</p>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/split-pdf.js') }}"></script>
@endpush
