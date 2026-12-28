
@extends('layouts.app')

@section('title', 'CSS Minifier Online Free - Indian Utility Tools')

@section('description', 'Minify CSS online for free. Remove comments, whitespace and unnecessary characters to reduce CSS file size.')

@section('content')

<div class="dev-tool-page">

    <div class="dev-tool-hero">
        <div class="container">
            <div class="dev-tool-breadcrumb">
                <a href="{{ url('/') }}">Home</a>
                <span>›</span>
                <a href="{{ url('/categories/developer-tools') }}">Developer Tools</a>
                <span>›</span>
                <span>CSS Minifier</span>
            </div>

            <span class="dev-tool-label">FREE ONLINE DEVELOPER TOOL</span>

            <h1>CSS Minifier</h1>

            <p>
                Compress CSS code by removing comments, whitespace and
                unnecessary characters to reduce file size.
            </p>
        </div>
    </div>

    <div class="container dev-tool-container">

        <div class="dev-tool-info">
            <div>
                <span class="dev-tool-info-icon">CSS</span>
                <div>
                    <strong>CSS Minifier</strong>
                    <small>Compress and optimize CSS code</small>
                </div>
            </div>

            <span class="dev-tool-local">✓ Runs locally in your browser</span>
        </div>

        <div class="json-editor-card">

            <div class="json-editor-header">
                <div>
                    <h2>CSS Minifier</h2>
                    <p>Paste your CSS code below to minify it.</p>
                </div>

                <button type="button" id="cssSample" class="json-light-btn">
                    Load Sample
                </button>
            </div>

            <div class="json-workspace">

                <div class="json-panel">
                    <div class="json-panel-heading">
                        <strong>CSS Input</strong>
                        <span id="cssInputCount">0 characters</span>
                    </div>

                    <textarea
                        id="cssInput"
                        class="json-textarea"
                        spellcheck="false"
                        placeholder="Paste your CSS code here..."
                    ></textarea>
                </div>

                <div class="json-action-buttons">
                    <button type="button" id="cssMinify" class="json-primary-btn">
                        Minify CSS
                    </button>

                    <button type="button" id="cssClear" class="json-clear-btn">
                        Clear
                    </button>
                </div>

                <div id="cssStatus" class="json-status" role="status" aria-live="polite">
                    Enter CSS code to get started.
                </div>

                <div class="css-size-comparison" id="cssSizeComparison" hidden>
                    <div>
                        <small>Original Size</small>
                        <strong id="cssOriginalSize">0 Bytes</strong>
                    </div>

                    <div>
                        <small>Minified Size</small>
                        <strong id="cssMinifiedSize">0 Bytes</strong>
                    </div>

                    <div>
                        <small>Size Reduced</small>
                        <strong id="cssSavedSize">0%</strong>
                    </div>
                </div>

                <div class="json-panel">
                    <div class="json-panel-heading">
                        <strong>Minified CSS Output</strong>

                        <div class="json-output-actions">
                            <span id="cssOutputCount">0 characters</span>

                            <button type="button" id="cssCopy" class="json-copy-btn" disabled>
                                Copy
                            </button>
                        </div>
                    </div>

                    <textarea
                        id="cssOutput"
                        class="json-textarea"
                        spellcheck="false"
                        placeholder="Minified CSS will appear here..."
                        readonly
                    ></textarea>
                </div>

            </div>
        </div>

        <div class="json-about-section">

            <h2>What is a CSS Minifier?</h2>

            <p>
                A CSS Minifier is a tool that reduces the size of CSS code
                by removing comments, unnecessary whitespace and redundant
                formatting without changing its intended styling rules.
            </p>

            <h2>How to use this CSS Minifier?</h2>

            <ol>
                <li>Paste your CSS code into the input editor.</li>
                <li>Click Minify CSS.</li>
                <li>Review the compressed CSS output.</li>
                <li>Compare the original and minified file sizes.</li>
                <li>Copy the result for your website or project.</li>
            </ol>

            <h2>Benefits of CSS Minification</h2>

            <ul>
                <li>Reduces CSS file size.</li>
                <li>Can reduce the amount of data transferred to browsers.</li>
                <li>Makes CSS files more compact.</li>
                <li>Helps optimize website asset delivery.</li>
            </ul>

            <h2>Is my CSS code secure?</h2>

            <p>
                Yes. Your CSS is processed directly in your browser.
                It is not uploaded to our server.
            </p>

        </div>

        <div class="dev-tool-back">
            <a href="{{ url('/categories/developer-tools') }}">
                ← Explore More Developer Tools
            </a>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('js/css-minifier.js') }}"></script>
@endpush
