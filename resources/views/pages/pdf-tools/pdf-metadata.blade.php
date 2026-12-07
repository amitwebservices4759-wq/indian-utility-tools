
@extends('layouts.app')

@section('title', 'PDF Metadata Viewer - Indian Utility Tools')

@section('content')
<div class="container">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => route('home')],
        ['label' => 'PDF Tools', 'url' => url('/categories/pdf-tools')],
        ['label' => 'PDF Metadata Viewer']
    ]" />

    <x-page-heading
        title="PDF Metadata Viewer"
        description="View document properties and technical information from your PDF file."
    />

    <div class="pdf-meta-wrapper">
        <form
            action="{{ route('pdf.metadata.process') }}"
            method="POST"
            enctype="multipart/form-data"
            id="pdfMetadataForm"
        >
            @csrf

            <label for="pdfMetadataInput" class="pdf-meta-upload">
                <span class="pdf-meta-upload-icon">📄</span>
                <strong>Select PDF file</strong>
                <span>Click to browse and choose a PDF</span>
                <input
                    type="file"
                    name="pdf_file"
                    id="pdfMetadataInput"
                    accept=".pdf,application/pdf"
                    required
                >
            </label>

            <div id="pdfMetadataFileName" class="pdf-meta-file-name" hidden></div>

            @error('pdf_file')
                <div class="pdf-meta-error">{{ $message }}</div>
            @enderror

            <button
                type="submit"
                id="pdfMetadataSubmit"
                class="pdf-meta-submit"
                disabled
            >
                View PDF Metadata
            </button>

            <div id="pdfMetadataProcessing" class="pdf-meta-processing" hidden>
                Reading PDF metadata. Please wait...
            </div>
        </form>

        @isset($metadata)
            <div class="pdf-meta-results">
                <div class="pdf-meta-results-heading">
                    <h2>PDF Information</h2>
                    <span class="pdf-meta-success">Metadata loaded</span>
                </div>

                <div class="pdf-meta-file-summary">
                    <span class="pdf-meta-file-icon">📕</span>
                    <div>
                        <strong>{{ $fileName }}</strong>
                        <small>{{ $fileSize }}</small>
                    </div>
                </div>

                <h3>Document Properties</h3>

                <div class="pdf-meta-table">
                    @php
                        $labels = [
                            'Title' => 'Title',
                            'Author' => 'Author',
                            'Subject' => 'Subject',
                            'Keywords' => 'Keywords',
                            'Creator' => 'Creator',
                            'Producer' => 'PDF Producer',
                            'CreationDate' => 'Creation Date',
                            'ModDate' => 'Modified Date',
                        ];
                    @endphp

                    @foreach($labels as $key => $label)
                        <div class="pdf-meta-row">
                            <span>{{ $label }}</span>
                            <strong>{{ $metadata[$key] ?? 'Not available' }}</strong>
                        </div>
                    @endforeach

                    <div class="pdf-meta-row">
                        <span>PDF Version</span>
                        <strong>{{ $pdfVersion }}</strong>
                    </div>

                    <div class="pdf-meta-row">
                        <span>Total Pages</span>
                        <strong>{{ $pageCount }}</strong>
                    </div>

                    <div class="pdf-meta-row">
                        <span>File Size</span>
                        <strong>{{ $fileSize }}</strong>
                    </div>
                </div>

                <button
                    type="button"
                    class="pdf-meta-copy"
                    id="pdfMetadataCopy"
                >
                    Copy Metadata
                </button>

                <textarea id="pdfMetadataText" hidden>{{ collect($labels)->map(function ($label, $key) use ($metadata) {
    return $label . ': ' . ($metadata[$key] ?? 'Not available');
})->implode("\n") . "\nPDF Version: " . $pdfVersion . "\nTotal Pages: " . $pageCount . "\nFile Size: " . $fileSize }}</textarea>

                <p id="pdfMetadataCopyStatus" class="pdf-meta-copy-status" hidden>
                    Metadata copied.
                </p>
            </div>
        @endisset
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/pdf-metadata.js') }}"></script>
@endpush
