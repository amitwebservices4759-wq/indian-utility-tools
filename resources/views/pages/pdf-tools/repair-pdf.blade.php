
@extends('layouts.app')

@section('title', 'PDF Repair - Indian Utility Tools')

@section('content')
<div class="container">
    <x-breadcrumb :items="[
        ['label' => 'Home', 'url' => route('home')],
        ['label' => 'PDF Tools', 'url' => url('/categories/pdf-tools')],
        ['label' => 'PDF Repair']
    ]" />

    <x-page-heading
        title="PDF Repair"
        description="Try to repair a damaged PDF and download a rewritten copy."
    />

    <div class="repair-pdf-wrapper">
        <form
            id="repairPdfForm"
            action="{{ route('pdf.repair.process') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf

            <label for="repairPdfInput" class="repair-pdf-upload">
                <span class="repair-pdf-icon">🛠️</span>
                <strong>Select damaged PDF</strong>
                <span>Click to browse or choose a PDF from your device</span>
                <input
                    type="file"
                    name="pdf_file"
                    id="repairPdfInput"
                    accept=".pdf,application/pdf"
                    required
                >
            </label>

            <div id="repairPdfFileName" class="repair-pdf-file-name" hidden></div>

            @error('pdf_file')
                <div class="repair-pdf-error">{{ $message }}</div>
            @enderror

            <div class="repair-pdf-notice">
                <strong>Before you continue</strong>
                <ul>
                    <li>Upload a PDF file up to 20 MB.</li>
                    <li>The tool creates a repaired copy; your original file remains unchanged.</li>
                    <li>Some severely corrupted or password-protected PDFs cannot be repaired.</li>
                </ul>
            </div>

            <button
                type="submit"
                id="repairPdfSubmit"
                class="repair-pdf-submit"
                disabled
            >
                Repair PDF
            </button>

            <div id="repairPdfProcessing" class="repair-pdf-processing" hidden>
                Repairing your PDF. Please wait...
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/repair-pdf.js') }}"></script>
@endpush
