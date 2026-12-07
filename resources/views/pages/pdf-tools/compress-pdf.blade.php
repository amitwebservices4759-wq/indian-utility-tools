
@extends('layouts.app')

@section('title', 'Compress PDF Online - Indian Utility Tools')

@section('content')
<section class="tool-page">
    <div class="container">

    <x-breadcrumb :items="[
        ['label' => 'PDF Tools', 'url' => route('categories.pdf-tools')],
        ['label' => 'Compress PDF']
    ]" />

    <x-page-heading
        title="Compress PDF"
        description="Reduce PDF file size while maintaining useful document quality. Free online PDF compression."
    />

    <div class="merge-pdf-card">

        <form action="{{ route('pdf.compress.process') }}"
              method="POST"
              enctype="multipart/form-data"
              id="compressPdfForm">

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

            <div class="compress-quality-section">

                <h3>Choose compression level</h3>

                <label class="compress-option">
                    <input
                        type="radio"
                        name="quality"
                        value="low"
                        {{ old('quality', 'recommended') === 'low' ? 'checked' : '' }}
                    >

                    <span>
                        <strong>Low compression</strong>
                        <small>Better image quality, larger file size</small>
                    </span>
                </label>

                <label class="compress-option">
                    <input
                        type="radio"
                        name="quality"
                        value="recommended"
                        {{ old('quality', 'recommended') === 'recommended' ? 'checked' : '' }}
                    >

                    <span>
                        <strong>Recommended compression</strong>
                        <small>Balanced file size and quality</small>
                    </span>

                    <span class="compress-recommended">Recommended</span>
                </label>

                <label class="compress-option">
                    <input
                        type="radio"
                        name="quality"
                        value="high"
                        {{ old('quality') === 'high' ? 'checked' : '' }}
                    >

                    <span>
                        <strong>High compression</strong>
                        <small>Smaller file size, potentially lower image quality</small>
                    </span>
                </label>

            </div>

            <button type="submit" id="compressSubmit" class="merge-submit-btn">
                Compress PDF
            </button>

            <div id="compressProcessing" class="merge-processing" hidden>
                Compressing your PDF. Please wait...
            </div>

        </form>
    </div>
</section>

    <section class="split-how-section">
        <h2>How to Compress PDF</h2>

        <div class="split-steps">
            <div>
                <strong>1. Upload PDF</strong>
                <p>Select the PDF document you want to compress.</p>
            </div>

            <div>
                <strong>2. Choose quality</strong>
                <p>Select low, recommended or high compression.</p>
            </div>

            <div>
                <strong>3. Download PDF</strong>
                <p>Download your compressed PDF document.</p>
            </div>
        </div>
    </section>

</div>
@endsection

@push('scripts')
<script src="{{ asset('js/compress-pdf.js') }}"></script>
@endpush
