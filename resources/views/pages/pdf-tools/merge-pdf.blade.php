
@extends('layouts.app')

@section('title', 'Merge PDF Online - Free PDF Merger')

@section('description', 'Merge multiple PDF files into one PDF document. Upload, reorder and combine your PDF files online.')

@section('content')

<section class="tool-page">
    <div class="container">

    <x-breadcrumb :items="[
        ['label' => 'PDF Tools', 'url' => route('categories.pdf-tools')],
        ['label' => 'Merge PDF']
    ]" />

    <x-page-heading
        category="PDF Tool"
        title="Merge PDF Files"
        description="Combine multiple PDF documents into one file. Upload your PDFs, arrange their order and download the merged document."
    />

    <div class="merge-pdf-wrapper">

        <div class="merge-pdf-card">

            <form
                action="{{ route('pdf.merge.process') }}"
                method="POST"
                enctype="multipart/form-data"
                id="mergePdfForm"
            >
                @csrf

                <div class="merge-upload-area" id="mergeUploadArea">

                    <input
                        type="file"
                        id="mergePdfInput"
                        name="pdf_files[]"
                        accept=".pdf,application/pdf"
                        multiple
                        hidden
                    >

                    <div class="merge-upload-icon">📄</div>

                    <h2>Select PDF files</h2>

                    <p>Drag and drop your PDF files here or browse files</p>

                    <button type="button" id="mergeBrowseBtn">
                        Select PDF Files
                    </button>

                    <small>PDF files only · Maximum 10 files · 20 MB per file</small>

                </div>

                @error('pdf_files')
                    <div class="merge-error">{{ $message }}</div>
                @enderror

                @error('pdf_files.*')
                    <div class="merge-error">{{ $message }}</div>
                @enderror

                <div class="merge-file-section" id="mergeFileSection" hidden>

                    <div class="merge-file-heading">
                        <div>
                            <h3>Selected PDF files</h3>
                            <p id="mergeFileCount">0 files selected</p>
                        </div>

                        <button type="button" id="mergeAddMore">
                            + Add more
                        </button>
                    </div>

                    <div id="mergeFileList" class="merge-file-list"></div>

                    <div class="merge-order-note">
                        <span>↕</span>
                        Use the arrows to arrange the order of your PDFs.
                    </div>

                    <button type="submit" class="merge-submit-btn" id="mergeSubmitBtn">
                        Merge PDF Files <span>→</span>
                    </button>

                </div>

            </form>

            <div class="merge-processing" id="mergeProcessing" hidden>
                <div class="merge-loader"></div>
                <h3>Merging your PDF files...</h3>
                <p>Please wait while we combine your documents.</p>
            </div>

        </div>

        <div class="merge-security-note">
            <span>🔒</span>
            <div>
                <strong>Your files are processed securely</strong>
                <p>Uploaded files are processed for this request and are not intentionally saved as permanent documents by this tool.</p>
            </div>
        </div>

    </div>
</section>

    <section class="merge-pdf-info">

        <h2>How to merge PDF files?</h2>

        <div class="merge-steps">
            <div>
                <span>01</span>
                <h3>Upload PDFs</h3>
                <p>Select two or more PDF files from your device.</p>
            </div>

            <div>
                <span>02</span>
                <h3>Arrange files</h3>
                <p>Move files up or down to set their final order.</p>
            </div>

            <div>
                <span>03</span>
                <h3>Merge and download</h3>
                <p>Click Merge PDF Files to download your combined document.</p>
            </div>
        </div>

        <h2>Frequently asked questions</h2>

        <h3>Can I merge multiple PDF files?</h3>
        <p>Yes. You can select between 2 and 10 PDF files in one operation.</p>

        <h3>Can I change the order of PDF files?</h3>
        <p>Yes. Use the up and down controls before merging to arrange the files.</p>

        <h3>Will the original PDF files be changed?</h3>
        <p>No. The tool creates a new merged PDF. Your original files remain unchanged.</p>

        <h3>Can I merge password-protected PDFs?</h3>
        <p>This version does not support password-protected PDFs. Remove the password only if you are authorised to do so, then try again.</p>

    </section>

</div>

@endsection

@section('scripts')
<script src="{{ asset('js/merge-pdf.js') }}"></script>
@endsection
