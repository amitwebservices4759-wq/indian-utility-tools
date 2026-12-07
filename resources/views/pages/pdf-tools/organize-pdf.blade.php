
@extends('layouts.app')

@section('content')
<section class="tool-page">
    <div class="container">

        <x-breadcrumb :items="[
            ['label' => 'PDF Tools', 'url' => route('categories.pdf-tools')],
            ['label' => 'Organize PDF']
        ]" />

        <x-page-heading
            title="Organize PDF"
            description="Rearrange PDF pages or remove unwanted pages by entering the page numbers in your preferred order."
        />

        <div class="organize-pdf-wrapper">

            <div class="organize-pdf-card">

                @if(session('error'))
                    <div class="organize-pdf-alert">
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="organize-pdf-alert">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form
                    action="{{ route('pdf.organize.process') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    id="organizePdfForm"
                >
                    @csrf

                    <input
                        type="file"
                        name="pdf_file"
                        id="organizePdfInput"
                        accept=".pdf,application/pdf"
                        hidden
                        required
                    >

                    <div class="organize-pdf-upload" id="organizePdfDropArea">
                        <div class="organize-pdf-upload-icon">📄</div>
                        <h3>Select PDF File</h3>
                        <p>Drag and drop your PDF here or browse your device</p>

                        <button type="button" id="organizePdfBrowse">
                            Browse PDF
                        </button>

                        <small>PDF only · Maximum file size 20 MB</small>
                    </div>

                    <div class="organize-pdf-file" id="organizePdfSelected" hidden>
                        <div class="organize-pdf-file-icon">PDF</div>

                        <div class="organize-pdf-file-details">
                            <strong id="organizePdfFileName"></strong>
                            <small id="organizePdfFileSize"></small>
                        </div>

                        <button type="button" id="organizePdfRemove">
                            Remove
                        </button>
                    </div>

                    <div class="organize-pdf-settings">
                        <h3>Arrange Your Pages</h3>

                        <p>
                            Enter the page numbers in the order you want them
                            to appear in the new PDF.
                        </p>

                        <label for="organizePageOrder">Page Order</label>

                        <input
                            type="text"
                            name="page_order"
                            id="organizePageOrder"
                            value="{{ old('page_order', '1,2,3') }}"
                            placeholder="Example: 3,1,2,4"
                            maxlength="5000"
                            required
                        >

                        <small>
                            Separate page numbers with commas. Leave out any
                            page you want to remove. You can also repeat a
                            page number if you want a duplicate.
                        </small>

                        <div class="organize-pdf-example">
                            <strong>Example</strong>
                            <span>Original: 1, 2, 3, 4</span>
                            <span>New order: 3, 1, 4</span>
                            <span>Result: Page 3 → Page 1 → Page 4</span>
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="merge-submit-btn"
                        id="organizePdfSubmit"
                        disabled
                    >
                        Organize PDF
                    </button>

                    <div class="merge-processing" id="organizePdfProcessing" hidden>
                        Organizing your PDF. Please wait...
                    </div>
                </form>
            </div>

            <div class="organize-pdf-info">
                <h3>How to Organize PDF</h3>
                <ol>
                    <li>Upload your PDF document.</li>
                    <li>Enter the page numbers in your preferred order.</li>
                    <li>Remove unwanted pages by leaving their numbers out.</li>
                    <li>Click Organize PDF.</li>
                    <li>Download your new PDF.</li>
                </ol>
            </div>

        </div>
    </div>
</section>
@endsection

@push('scripts')
    <script src="{{ asset('js/organize-pdf.js') }}"></script>
@endpush
