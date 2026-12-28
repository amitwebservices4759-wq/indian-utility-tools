
@extends('layouts.app')

@section('title', 'JavaScript Minifier Online Free - Indian Utility Tools')

@section('description', 'Minify JavaScript online for free. Compress JS code, remove comments and whitespace, and reduce JavaScript file size.')

@section('content')

<div class="dev-tool-page">

    <div class="dev-tool-hero">
        <div class="container">
            <div class="dev-tool-breadcrumb">
                <a href="{{ url('/') }}">Home</a>
                <span>›</span>
                <a href="{{ url('/categories/developer-tools') }}">Developer Tools</a>
                <span>›</span>
                <span>JavaScript Minifier</span>
            </div>

            <span class="dev-tool-label">FREE ONLINE DEVELOPER TOOL</span>

            <h1>JavaScript Minifier</h1>

            <p>
                Minify and compress JavaScript code to reduce file size.
                Remove unnecessary characters and optimize your JS files.
            </p>
        </div>
    </div>

    <div class="container dev-tool-container">

        <div class="dev-tool-info">
            <div>
                <span class="dev-tool-info-icon">JS</span>
                <div>
                    <strong>JavaScript Minifier</strong>
                    <small>Compress and optimize JavaScript code</small>
                </div>
            </div>

            <span class="dev-tool-local">✓ Runs locally in your browser</span>
        </div>

        <div class="json-editor-card">

            <div class="json-editor-header">
                <div>
                    <h2>JavaScript Minifier</h2>
                    <p>Paste your JavaScript code below to minify it.</p>
                </div>

                <button type="button" id="jsSample" class="json-light-btn">
                    Load Sample
                </button>
            </div>

            <div class="json-workspace">

                <div class="json-panel">
                    <div class="json-panel-heading">
                        <strong>JavaScript Input</strong>
                        <span id="jsInputCount">0 characters</span>
                    </div>

                    <textarea
                        id="jsInput"
                        class="json-textarea"
                        spellcheck="false"
                        placeholder="Paste your JavaScript code here..."
                    ></textarea>
                </div>

                <div class="js-minifier-options">

                    <label>
                        <input type="checkbox" id="jsRemoveComments" checked>
                        Remove comments
                    </label>

                    <label>
                        <input type="checkbox" id="jsCompress" checked>
                        Compress code
                    </label>

                    <label>
                        <input type="checkbox" id="jsMangle">
                        Shorten variable names
                    </label>

                </div>

                <div class="json-action-buttons">
                    <button type="button" id="jsMinify" class="json-primary-btn">
                        Minify JavaScript
                    </button>

                    <button type="button" id="jsClear" class="json-clear-btn">
                        Clear
                    </button>
                </div>

                <div id="jsStatus" class="json-status" role="status" aria-live="polite">
                    Enter JavaScript code to get started.
                </div>

                <div class="css-size-comparison" id="jsSizeComparison" hidden>
                    <div>
                        <small>Original Size</small>
                        <strong id="jsOriginalSize">0 Bytes</strong>
                    </div>

                    <div>
                        <small>Minified Size</small>
                        <strong id="jsMinifiedSize">0 Bytes</strong>
                    </div>

                    <div>
                        <small>Size Reduced</small>
                        <strong id="jsSavedSize">0%</strong>
                    </div>
                </div>

                <div class="json-panel">
                    <div class="json-panel-heading">
                        <strong>Minified JavaScript Output</strong>

                        <div class="json-output-actions">
                            <span id="jsOutputCount">0 characters</span>

                            <button type="button" id="jsCopy" class="json-copy-btn" disabled>
                                Copy
                            </button>
                        </div>
                    </div>

                    <textarea
                        id="jsOutput"
                        class="json-textarea"
                        spellcheck="false"
                        placeholder="Minified JavaScript will appear here..."
                        readonly
                    ></textarea>
                </div>

            </div>
        </div>

        <div class="json-about-section">

            <h2>What is a JavaScript Minifier?</h2>

            <p>
                A JavaScript Minifier reduces the size of JavaScript files
                by removing unnecessary whitespace, comments and optionally
                shortening variable names. It helps optimize website assets.
            </p>

            <h2>How to use this JavaScript Minifier?</h2>

            <ol>
                <li>Paste your JavaScript code into the input editor.</li>
                <li>Select the minification options.</li>
                <li>Click Minify JavaScript.</li>
                <li>Review the compressed output and file-size comparison.</li>
                <li>Copy the result for your project.</li>
            </ol>

            <h2>What is variable name mangling?</h2>

            <p>
                Mangling shortens local variable and function names to reduce
                output size. It can make debugging harder, so test your
                application before deploying mangled code.
            </p>

            <h2>Is my JavaScript code secure?</h2>

            <p>
                Yes. JavaScript processing takes place directly in your browser.
                Your source code is not uploaded to our server.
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
    @vite('public/js/javascript-minifier.js')
@endpush
