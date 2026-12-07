
@extends('layouts.app')

@section('content')
<section class="tool-page">
    <div class="container">

        <x-breadcrumb :items="[
            ['label' => 'PDF Tools', 'url' => route('categories.pdf-tools')],
            ['label' => 'Add Page Numbers']
        ]" />

        <x-page-heading
            title="Add Page Numbers to PDF"
            description="Insert page numbers into your PDF document. Customize the position, numbering format, starting number, and font size."
        />

        <div class="page-numbers-wrapper">

            <div class="page-numbers-card">

                @if(session('error'))
                    <div class="page-numbers-alert">
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="page-numbers-alert">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form
                    action="{{ route('pdf.page-numbers.process') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    id="pageNumbersForm"
                >
                    @csrf

                    <input
                        type="file"
                        name="pdf_file"
                        id="pageNumbersInput"
                        accept=".pdf,application/pdf"
                        hidden
                        required
                    >

                    <div class="page-numbers-upload" id="pageNumbersDropArea">
                        <div class="page-numbers-upload-icon">📄</div>
                        <h3>Select PDF File</h3>
                        <p>Drag and drop your PDF here or browse your device</p>

                        <button type="button" id="pageNumbersBrowse">
                            Browse PDF
                        </button>

                        <small>PDF only · Maximum file size 20 MB</small>
                    </div>

                    <div class="page-numbers-file" id="pageNumbersSelected" hidden>
                        <div class="page-numbers-file-icon">PDF</div>

                        <div class="page-numbers-file-details">
                            <strong id="pageNumbersFileName"></strong>
                            <small id="pageNumbersFileSize"></small>
                        </div>

                        <button type="button" id="pageNumbersRemove">
                            Remove
                        </button>
                    </div>

                    <div class="page-numbers-settings">
                        <h3>Page Number Settings</h3>

                        <div class="page-numbers-settings-grid">

                            <div>
                                <label for="pageNumberPosition">Position</label>
                                <select name="position" id="pageNumberPosition">
                                    <option value="bottom-center" selected>
                                        Bottom Center
                                    </option>
                                    <option value="bottom-left">Bottom Left</option>
                                    <option value="bottom-right">Bottom Right</option>
                                    <option value="top-center">Top Center</option>
                                </select>
                            </div>

                            <div>
                                <label for="pageNumberFormat">Number Format</label>
                                <select name="format" id="pageNumberFormat">
                                    <option value="number" selected>1, 2, 3</option>
                                    <option value="page">Page 1, Page 2</option>
                                    <option value="total">Page 1 of 10</option>
                                </select>
                            </div>

                            <div>
                                <label for="pageNumberStart">Starting Number</label>
                                <input
                                    type="number"
                                    name="start_number"
                                    id="pageNumberStart"
                                    value="{{ old('start_number', 1) }}"
                                    min="1"
                                    max="9999"
                                    required
                                >
                            </div>

                            <div>
                                <label for="pageNumberFontSize">Font Size</label>
                                <select name="font_size" id="pageNumberFontSize">
                                    <option value="8">8</option>
                                    <option value="10">10</option>
                                    <option value="12" selected>12</option>
                                    <option value="14">14</option>
                                    <option value="16">16</option>
                                    <option value="18">18</option>
                                    <option value="20">20</option>
                                    <option value="24">24</option>
                                </select>
                            </div>

                        </div>

                        <div class="page-numbers-preview">
                            <span>Preview</span>
                            <div class="page-numbers-paper">
                                <div class="page-numbers-preview-label">
                                    Your PDF document
                                </div>
                                <strong id="pageNumbersPreview">1</strong>
                            </div>
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="merge-submit-btn"
                        id="pageNumbersSubmit"
                        disabled
                    >
                        Add Page Numbers
                    </button>

                    <div class="merge-processing" id="pageNumbersProcessing" hidden>
                        Adding page numbers. Please wait...
                    </div>
                </form>
            </div>

            <div class="page-numbers-info">
                <h3>How to Add Page Numbers</h3>
                <ol>
                    <li>Upload your PDF document.</li>
                    <li>Choose where the page numbers should appear.</li>
                    <li>Select the numbering format and starting number.</li>
                    <li>Choose the font size.</li>
                    <li>Click Add Page Numbers and download your PDF.</li>
                </ol>
            </div>

        </div>
    </div>
</section>
@endsection

@push('scripts')
    <script src="{{ asset('js/add-page-numbers.js') }}"></script>
@endpush
