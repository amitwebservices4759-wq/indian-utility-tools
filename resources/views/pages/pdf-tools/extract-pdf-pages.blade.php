
@extends('layouts.app')

@section('title', 'Extract PDF Pages - Indian Utility Tools')

@section('content')
<div class="container">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => route('home')],
        ['label' => 'PDF Tools', 'url' => url('/categories/pdf-tools')],
        ['label' => 'Extract PDF Pages']
    ]" />

    <x-page-heading
        title="Extract PDF Pages"
        description="Select specific pages from your PDF and save them as a new PDF file."
    />

    <div class="extract-pdf-wrapper">
        <form
            id="extractPdfForm"
            action="{{ route('pdf.extract-pages.process') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf

            <div class="extract-pdf-upload">
                <label for="extractPdfInput" class="extract-pdf-upload-label">
                    <span class="extract-pdf-icon">📄</span>
                    <strong>Select PDF file</strong>
                    <span>Click to browse or choose a PDF from your device</span>
                    <input
                        type="file"
                        name="pdf_file"
                        id="extractPdfInput"
                        accept=".pdf,application/pdf"
                        required
                    >
                </label>

                <div id="extractPdfFileName" class="extract-pdf-file-name" hidden></div>
            </div>

            @error('pdf_file')
                <div class="extract-pdf-error">{{ $message }}</div>
            @enderror

            <div class="extract-pdf-pages">
                <label for="extractPdfPages">Pages to extract</label>
                <input
                    type="text"
                    name="pages"
                    id="extractPdfPages"
                    placeholder="Example: 1,3,5"
                    value="{{ old('pages') }}"
                    required
                >
                <small>
                    Enter page numbers separated by commas. Example: 2,4,7
                </small>
                @error('pages')
                    <div class="extract-pdf-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="extract-pdf-examples">
                <strong>Examples</strong>
                <p><code>1,3,5</code> Extract pages 1, 3 and 5.</p>
                <p><code>2,3,4</code> Extract pages 2 through 4.</p>
                <p><code>5,1,3</code> Extract pages in the order 5, 1 and 3.</p>
            </div>

            <button type="submit" id="extractPdfSubmit" class="extract-pdf-submit" disabled>
                Extract PDF Pages
            </button>

            <div id="extractPdfProcessing" class="extract-pdf-processing" hidden>
                Extracting your PDF pages. Please wait...
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/extract-pdf-pages.js') }}"></script>
@endpush
