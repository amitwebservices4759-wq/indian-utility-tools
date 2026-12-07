
@extends('layouts.app')

@section('content')
<section class="tool-page">
    <div class="container">

        <x-breadcrumb :items="[
            ['label' => 'PDF Tools', 'url' => route('categories.pdf-tools')],
            ['label' => 'Protect PDF']
        ]" />

        <x-page-heading
            title="Protect PDF"
            description="Secure your PDF document with a password. Only people with the password can open the protected PDF."
        />

        <div class="protect-pdf-wrapper">

            <div class="protect-pdf-card">

                @if(session('error'))
                    <div class="protect-pdf-alert">
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="protect-pdf-alert">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form
                    action="{{ route('pdf.protect.process') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    id="protectPdfForm"
                >
                    @csrf

                    <input
                        type="file"
                        name="pdf_file"
                        id="protectPdfInput"
                        accept=".pdf,application/pdf"
                        hidden
                        required
                    >

                    <div class="protect-pdf-upload" id="protectPdfDropArea">
                        <div class="protect-pdf-upload-icon">🔒</div>
                        <h3>Select PDF File</h3>
                        <p>Drag and drop your PDF here or browse your device</p>

                        <button type="button" id="protectPdfBrowse">
                            Browse PDF
                        </button>

                        <small>PDF only · Maximum file size 20 MB</small>
                    </div>

                    <div class="protect-pdf-file" id="protectPdfSelected" hidden>
                        <div class="protect-pdf-file-icon">PDF</div>

                        <div class="protect-pdf-file-details">
                            <strong id="protectPdfFileName"></strong>
                            <small id="protectPdfFileSize"></small>
                        </div>

                        <button type="button" id="protectPdfRemove">
                            Remove
                        </button>
                    </div>

                    <div class="protect-pdf-password-section">
                        <h3>Set PDF Password</h3>

                        <label for="protectPassword">Password</label>

                        <div class="protect-pdf-password-input">
                            <input
                                type="password"
                                name="password"
                                id="protectPassword"
                                minlength="4"
                                maxlength="32"
                                pattern="[A-Za-z0-9_.@-]+"
                                placeholder="Enter password"
                                autocomplete="new-password"
                                required
                            >

                            <button type="button" id="toggleProtectPassword">
                                Show
                            </button>
                        </div>

                        <label for="protectPasswordConfirm">
                            Confirm Password
                        </label>

                        <input
                            type="password"
                            name="password_confirmation"
                            id="protectPasswordConfirm"
                            minlength="4"
                            maxlength="32"
                            pattern="[A-Za-z0-9_.@-]+"
                            placeholder="Re-enter password"
                            autocomplete="new-password"
                            required
                        >

                        <small>
                            Use 4–32 characters: letters, numbers, underscore,
                            dot, @ or hyphen.
                        </small>

                        <div class="protect-pdf-password-status"
                             id="protectPasswordStatus"></div>
                    </div>

                    <button
                        type="submit"
                        class="merge-submit-btn"
                        id="protectPdfSubmit"
                        disabled
                    >
                        <span>🔒 Protect PDF</span>
                    </button>

                    <div class="merge-processing" id="protectPdfProcessing" hidden>
                        Encrypting your PDF. Please wait...
                    </div>
                </form>
            </div>

            <div class="protect-pdf-info">
                <h3>How to Protect PDF</h3>

                <ol>
                    <li>Upload your PDF document.</li>
                    <li>Enter a password and confirm it.</li>
                    <li>Click Protect PDF.</li>
                    <li>Download your password-protected PDF.</li>
                    <li>Keep your password safe. You will need it to open the file.</li>
                </ol>
            </div>

        </div>
    </div>
</section>
@endsection

@push('scripts')
    <script src="{{ asset('js/protect-pdf.js') }}"></script>
@endpush
