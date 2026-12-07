
@extends('layouts.app')

@section('title', 'Word to PDF Converter - Indian Utility Tools')

@section('content')

<section class="tool-page">
    <div class="container">

        <x-breadcrumb :items="[
            ['label' => 'PDF Tools', 'url' => route('categories.pdf-tools')],
            ['label' => 'Word to PDF']
        ]" />

        <x-page-heading
            title="Word to PDF"
            description="Convert Word documents into PDF files online. Preserve your document layout and formatting."
        />

        <div class="merge-pdf-card">

            <form
                action="{{ route('pdf.word-to-pdf.process') }}"
                method="POST"
                enctype="multipart/form-data"
                id="wordToPdfForm"
            >
                @csrf

                <label for="wordFile" class="merge-upload-area" id="uploadArea">

                    <div class="merge-upload-icon">📝</div>

                    <h3>Select Word document</h3>

                    <p>Click to upload or drag and drop your Word file here</p>

                    <span>DOC and DOCX only · Maximum size 20 MB</span>

                    <input
                        type="file"
                        name="word_file"
                        id="wordFile"
                        accept=".doc,.docx,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                        hidden
                        required
                    >

                </label>

                <div id="selectedWord" class="split-selected-file" hidden>

                    <span>📝</span>

                    <div>
                        <strong id="wordFileName"></strong>
                        <small id="wordFileSize"></small>
                    </div>

                    <button type="button" id="removeWord">Remove</button>

                </div>

                @error('word_file')
                    <p class="text-danger">{{ $message }}</p>
                @enderror

                <div class="pdf-word-info">

                    <h3>Convert Word to PDF</h3>

                    <p>
                        Convert Microsoft Word documents into PDF format
                        while retaining the original document's layout.
                    </p>

                    <div class="pdf-word-format">

                        <div>
                            <span>📝</span>
                            <strong>WORD DOCX</strong>
                        </div>

                        <span class="pdf-word-arrow">→</span>

                        <div>
                            <span>📄</span>
                            <strong>PDF</strong>
                        </div>

                    </div>

                </div>

                <button
                    type="submit"
                    id="convertSubmit"
                    class="merge-submit-btn"
                >
                    Convert Word to PDF
                </button>

                <div id="convertProcessing" class="merge-processing" hidden>
                    Converting your Word document. Please wait...
                </div>

            </form>

        </div>

        <section class="split-how-section">

            <h2>How to Convert Word to PDF</h2>

            <div class="split-steps">

                <div>
                    <strong>1. Upload Word</strong>
                    <p>Select your DOC or DOCX document.</p>
                </div>

                <div>
                    <strong>2. Convert document</strong>
                    <p>Our tool converts your Word document into PDF format.</p>
                </div>

                <div>
                    <strong>3. Download PDF</strong>
                    <p>Download your converted PDF document.</p>
                </div>

            </div>

        </section>

        <section class="pdf-word-note">

            <h3>Conversion information</h3>

            <p>
                The converted document may differ slightly if the original
                uses fonts, layouts or features not supported by LibreOffice.
                Check the PDF after conversion before sharing or printing.
            </p>

        </section>

    </div>
</section>

@endsection

@push('scripts')
<script src="{{ asset('js/word-to-pdf.js') }}"></script>
@endpush
