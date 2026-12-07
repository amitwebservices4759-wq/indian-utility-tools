
@extends('layouts.app')

@section('content')
<section class="tool-page">
    <div class="container">

        <x-breadcrumb :items="[
            ['label' => 'PDF Tools', 'url' => route('categories.pdf-tools')],
            ['label' => 'Unlock PDF']
        ]" />

        <x-page-heading
            title="Unlock PDF"
            description="Remove password protection from a PDF using its existing password. Download your unlocked document."
        />

        <div class="unlock-pdf-wrapper">

            <div class="unlock-pdf-card">

                @if(session('error'))
                    <div class="unlock-pdf-alert">
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="unlock-pdf-alert">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form
                    action="{{ route('pdf.unlock.process') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    id="unlockPdfForm"
                >
                    @csrf

                    <input
                        type="file"
                        name="pdf_file"
                        id="unlockPdfInput"
                        accept=".pdf,application/pdf"
                        hidden
                        required
                    >

                    <div class="unlock-pdf-upload" id="unlockPdfDropArea">
                        <div class="unlock-pdf-upload-icon">🔓</div>
                        <h3>Select Protected PDF</h3>
                        <p>Drag and drop your PDF here or browse your device</p>

                        <button type="button" id="unlockPdfBrowse">
                            Browse PDF
                        </button>

                        <small>PDF only · Maximum file size 20 MB</small>
                    </div>

                    <div class="unlock-pdf-file" id="unlockPdfSelected" hidden>
                        <div class="unlock-pdf-file-icon">PDF</div>

                        <div class="unlock-pdf-file-details">
                            <strong id="unlockPdfFileName"></strong>
                            <small id="unlockPdfFileSize"></small>
                        </div>

                        <button type="button" id="unlockPdfRemove">
                            Remove
                        </button>
                    </div>

                    <div class="unlock-pdf-password-section">
                        <h3>Enter PDF Password</h3>

                        <div class="unlock-pdf-password-input">
                            <input
                                type="password"
                                name="password"
                                id="unlockPdfPassword"
                                placeholder="Enter your existing PDF password"
                                autocomplete="off"
                                required
                            >

                            <button type="button" id="unlockPdfToggle">
                                Show
                            </button>
                        </div>

                        <small>
                            Enter the password currently required to open your PDF.
                        </small>
                    </div>

                    <button
                        type="submit"
                        class="merge-submit-btn"
                        id="unlockPdfSubmit"
                        disabled
                    >
                        🔓 Unlock PDF
                    </button>

                    <div class="merge-processing" id="unlockPdfProcessing" hidden>
                        Unlocking your PDF. Please wait...
                    </div>
                </form>
            </div>

            <div class="unlock-pdf-info">
                <h3>How to Unlock PDF</h3>

                <ol>
                    <li>Upload your password-protected PDF.</li>
                    <li>Enter its existing password.</li>
                    <li>Click Unlock PDF.</li>
                    <li>Download the unlocked document.</li>
                </ol>

                <p>
                    Only unlock documents you own or are authorized to modify.
                    This tool cannot recover an unknown password.
                </p>
            </div>

        </div>
    </div>
</section>
@endsection

@push('scripts')
    <script src="{{ asset('js/unlock-pdf.js') }}"></script>
@endpush
