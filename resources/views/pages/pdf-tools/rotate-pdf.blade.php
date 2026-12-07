
@extends('layouts.app')

@section('content')
<section class="tool-page">
    <div class="container">

        <x-breadcrumb :items="[
            ['label' => 'PDF Tools', 'url' => route('categories.pdf-tools')],
            ['label' => 'Rotate PDF']
        ]" />

        <x-page-heading
            title="Rotate PDF"
            description="Rotate your PDF pages clockwise by 90, 180, or 270 degrees and download the updated document."
        />

        <div class="rotate-pdf-wrapper">
            <div class="rotate-pdf-card">

                @if(session('error'))
                    <div class="rotate-pdf-alert">{{ session('error') }}</div>
                @endif

                @if($errors->any())
                    <div class="rotate-pdf-alert">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form
                    action="{{ route('pdf.rotate.process') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    id="rotatePdfForm"
                >
                    @csrf

                    <input
                        type="file"
                        name="pdf_file"
                        id="rotatePdfInput"
                        accept=".pdf,application/pdf"
                        hidden
                        required
                    >

                    <div class="rotate-pdf-upload" id="rotatePdfDropArea">
                        <div class="rotate-pdf-upload-icon">📄</div>
                        <h3>Select PDF File</h3>
                        <p>Drag and drop your PDF here or browse your device</p>

                        <button type="button" id="rotatePdfBrowse">
                            Browse PDF
                        </button>

                        <small>PDF only · Maximum file size 20 MB</small>
                    </div>

                    <div class="rotate-pdf-file" id="rotatePdfSelected" hidden>
                        <div class="rotate-pdf-file-icon">PDF</div>
                        <div class="rotate-pdf-file-details">
                            <strong id="rotatePdfFileName"></strong>
                            <small id="rotatePdfFileSize"></small>
                        </div>
                        <button type="button" id="rotatePdfRemove">Remove</button>
                    </div>

                    <div class="rotate-pdf-options">
                        <h3>Choose Rotation</h3>

                        <div class="rotate-pdf-options-grid">
                            <label class="rotate-pdf-option">
                                <input type="radio" name="rotation" value="90" checked>
                                <span class="rotate-pdf-option-icon">↻</span>
                                <strong>90°</strong>
                                <small>Clockwise</small>
                            </label>

                            <label class="rotate-pdf-option">
                                <input type="radio" name="rotation" value="180">
                                <span class="rotate-pdf-option-icon">↕</span>
                                <strong>180°</strong>
                                <small>Upside down</small>
                            </label>

                            <label class="rotate-pdf-option">
                                <input type="radio" name="rotation" value="270">
                                <span class="rotate-pdf-option-icon">↺</span>
                                <strong>270°</strong>
                                <small>Counterclockwise</small>
                            </label>
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="merge-submit-btn"
                        id="rotatePdfSubmit"
                        disabled
                    >
                        Rotate PDF
                    </button>

                    <div class="merge-processing" id="rotatePdfProcessing" hidden>
                        Rotating your PDF. Please wait...
                    </div>
                </form>
            </div>

            <div class="rotate-pdf-info">
                <h3>How to Rotate PDF</h3>
                <ol>
                    <li>Upload your PDF document.</li>
                    <li>Choose the required rotation angle.</li>
                    <li>Click the Rotate PDF button.</li>
                    <li>Download your rotated PDF.</li>
                </ol>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
    <script src="{{ asset('js/rotate-pdf.js') }}"></script>
@endpush
