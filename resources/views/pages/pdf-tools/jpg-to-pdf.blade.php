
@extends('layouts.app')

@section('content')
<section class="tool-page">
    <div class="container">

        <x-breadcrumb :items="[
            ['label' => 'PDF Tools', 'url' => route('categories.pdf-tools')],
            ['label' => 'JPG to PDF']
        ]" />

        <x-page-heading
            title="JPG to PDF Converter"
            description="Convert your JPG and JPEG images into a single PDF document. Upload multiple images and download your PDF instantly."
        />

        <div class="jpg-pdf-wrapper">

            <div class="jpg-pdf-card">

                @if(session('error'))
                    <div class="jpg-pdf-alert">
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="jpg-pdf-alert">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form
                    action="{{ route('pdf.jpg-to-pdf.process') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    id="jpgToPdfForm"
                >
                    @csrf

                    <input
                        type="file"
                        name="images[]"
                        id="jpgPdfInput"
                        accept=".jpg,.jpeg,image/jpeg"
                        multiple
                        hidden
                    >

                    <div class="jpg-pdf-upload" id="jpgPdfDropArea">
                        <div class="jpg-pdf-upload-icon">🖼️</div>

                        <h3>Select JPG Images</h3>

                        <p>
                            Drag and drop your images here or browse files
                        </p>

                        <button
                            type="button"
                            class="jpg-pdf-browse-btn"
                            id="jpgPdfBrowse"
                        >
                            Browse Images
                        </button>

                        <small>JPG / JPEG · Maximum 20 images · 10 MB each</small>
                    </div>

                    <div class="jpg-pdf-selected" id="jpgPdfSelected" hidden>
                        <div class="jpg-pdf-selected-heading">
                            <h3>Selected Images</h3>
                            <span id="jpgPdfCount">0 images</span>
                        </div>

                        <div class="jpg-pdf-preview-list" id="jpgPdfPreviewList"></div>

                        <button
                            type="button"
                            class="jpg-pdf-add-btn"
                            id="jpgPdfAddMore"
                        >
                            + Add More Images
                        </button>
                    </div>

                    <button
                        type="submit"
                        class="merge-submit-btn"
                        id="jpgPdfSubmit"
                        disabled
                    >
                        Convert JPG to PDF
                    </button>

                    <div class="merge-processing" id="jpgPdfProcessing" hidden>
                        Converting your images into PDF...
                    </div>
                </form>
            </div>

            <div class="jpg-pdf-info">
                <h3>How to Convert JPG to PDF</h3>

                <ol>
                    <li>Select one or more JPG images.</li>
                    <li>Arrange your images in the desired order.</li>
                    <li>Click the Convert JPG to PDF button.</li>
                    <li>Download your generated PDF document.</li>
                </ol>
            </div>

        </div>
    </div>
</section>
@endsection

@push('scripts')
    <script src="{{ asset('js/jpg-to-pdf.js') }}"></script>
@endpush
