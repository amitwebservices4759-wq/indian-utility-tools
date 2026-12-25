
@extends('layouts.app')

@section('title', 'HTML Encoder & Decoder Online Free - Indian Utility Tools')

@section('description', 'Encode and decode HTML entities online for free. Convert special characters into HTML entities and decode them instantly.')

@section('content')

<div class="dev-tool-page">

    <div class="dev-tool-hero">
        <div class="container">
            <div class="dev-tool-breadcrumb">
                <a href="{{ url('/') }}">Home</a>
                <span>›</span>
                <a href="{{ url('/categories/developer-tools') }}">Developer Tools</a>
                <span>›</span>
                <span>HTML Encoder & Decoder</span>
            </div>

            <span class="tool-category-label">FREE ONLINE DEVELOPER TOOL</span>

            <h1>HTML Encoder & Decoder</h1>

            <p>
                Encode special HTML characters into entities or decode HTML
                entities into readable text quickly and easily.
            </p>
        </div>
    </div>

    <div class="container dev-tool-container">

        <div class="dev-tool-info">
            <div>
                <span class="dev-tool-info-icon">&lt;/&gt;</span>
                <div>
                    <strong>HTML Encoder & Decoder</strong>
                    <small>Convert HTML special characters and entities</small>
                </div>
            </div>
            <span class="dev-tool-local">✓ Runs locally in your browser</span>
        </div>

        <div class="json-editor-card">

            <div class="json-editor-header">
                <div>
                    <h2>HTML Converter</h2>
                    <p>Enter HTML or text to encode or decode.</p>
                </div>

                <button type="button" id="htmlSample" class="json-light-btn">
                    Load Sample
                </button>
            </div>

            <div class="json-workspace">

                <div class="json-panel">
                    <div class="json-panel-heading">
                        <strong>Input Text / HTML</strong>
                        <span id="htmlInputCount">0 characters</span>
                    </div>

                    <textarea
                        id="htmlInput"
                        class="json-textarea"
                        spellcheck="false"
                        placeholder="Enter your HTML or text here..."
                    ></textarea>
                </div>

                <div class="json-action-buttons">
                    <button type="button" id="htmlEncode" class="json-primary-btn">
                        Encode HTML
                    </button>

                    <button type="button" id="htmlDecode" class="json-secondary-btn">
                        Decode HTML
                    </button>

                    <button type="button" id="htmlClear" class="json-clear-btn">
                        Clear
                    </button>
                </div>

                <div id="htmlStatus" class="json-status" role="status" aria-live="polite">
                    Enter text to get started.
                </div>

                <div class="json-panel">
                    <div class="json-panel-heading">
                        <strong>Result</strong>

                        <div class="json-output-actions">
                            <span id="htmlOutputCount">0 characters</span>

                            <button type="button" id="htmlCopy" class="json-copy-btn" disabled>
                                Copy
                            </button>
                        </div>
                    </div>

                    <textarea
                        id="htmlOutput"
                        class="json-textarea"
                        spellcheck="false"
                        placeholder="Your converted result will appear here..."
                        readonly
                    ></textarea>
                </div>

            </div>
        </div>

        <div class="json-about-section">
            <h2>What is an HTML Encoder & Decoder?</h2>

            <p>
                HTML encoding converts reserved characters such as less-than,
                greater-than and ampersands into HTML entities. Decoding converts
                those entities back into their original characters.
            </p>

            <h2>How to use this HTML Converter?</h2>

            <ol>
                <li>Paste your text or HTML into the input field.</li>
                <li>Click Encode HTML to convert special characters into entities.</li>
                <li>Click Decode HTML to convert entities back into readable text.</li>
                <li>Copy the result using the Copy button.</li>
            </ol>

            <h2>Why use HTML encoding?</h2>

            <p>
                HTML encoding helps display special characters as text rather
                than interpreting them as HTML markup. It is useful when
                displaying user-generated text or working with HTML snippets.
                Remember that encoding output alone is not a substitute for
                context-appropriate security practices.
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
<script src="{{ asset('js/html-encoder-decoder.js') }}"></script>
@endpush
