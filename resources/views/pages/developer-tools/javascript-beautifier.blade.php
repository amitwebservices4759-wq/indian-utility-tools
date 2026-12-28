
@extends('layouts.app')

@section('title', 'JavaScript Beautifier Online - Indian Utility Tools')

@section('description', 'Beautify and format JavaScript code online with indentation and readable formatting. Free JavaScript formatter.')

@section('content')
<div class="dev-tool-page">
    <div class="container">
        <div class="dev-tool-breadcrumb">
            <a href="/">Home</a>
            <span>/</span>
            <a href="{{ route('categories.developer-tools') }}">Developer Tools</a>
            <span>/</span>
            <span>JavaScript Beautifier</span>
        </div>

        <div class="dev-tool-header">
            <span class="dev-tool-badge">Developer Tool</span>
            <h1>JavaScript Beautifier</h1>
            <p>
                Format and beautify JavaScript code online.
                Convert compressed or messy code into clean, readable code.
            </p>
        </div>

        <div class="dev-tool-workspace">
            <div class="dev-tool-toolbar">
                <div class="dev-tool-toolbar-left">
                    <button type="button" id="jsBeautifyBtn" class="dev-btn dev-btn-primary">
                        Beautify Code
                    </button>

                    <button type="button" id="jsSampleBtn" class="dev-btn dev-btn-light">
                        Sample
                    </button>

                    <button type="button" id="jsClearBtn" class="dev-btn dev-btn-light">
                        Clear
                    </button>
                </div>

                <div class="dev-tool-toolbar-right">
                    <button type="button" id="jsCopyBtn" class="dev-btn dev-btn-light">
                        Copy Output
                    </button>

                    <button type="button" id="jsDownloadBtn" class="dev-btn dev-btn-light">
                        Download JS
                    </button>
                </div>
            </div>

            <div class="js-beautifier-options">
                <label>
                    Indentation:
                    <select id="jsIndent">
                        <option value="2">2 Spaces</option>
                        <option value="4" selected>4 Spaces</option>
                        <option value="tab">Tab</option>
                    </select>
                </label>

                <label>
                    <input type="checkbox" id="jsSemi" checked>
                    Semicolons
                </label>

                <label>
                    <input type="checkbox" id="jsSingleQuote">
                    Single quotes
                </label>

                <label>
                    <input type="checkbox" id="jsTrailingComma">
                    Trailing commas
                </label>
            </div>

            <div class="dev-tool-editor-grid">
                <div class="dev-tool-editor-panel">
                    <div class="dev-tool-editor-heading">
                        <strong>Input JavaScript</strong>
                        <span id="jsInputCount">0 characters</span>
                    </div>

                    <textarea
                        id="jsInput"
                        class="dev-tool-textarea"
                        placeholder="Paste your JavaScript code here..."
                        spellcheck="false"
                    ></textarea>
                </div>

                <div class="dev-tool-editor-panel">
                    <div class="dev-tool-editor-heading">
                        <strong>Formatted Output</strong>
                        <span id="jsOutputCount">0 characters</span>
                    </div>

                    <textarea
                        id="jsOutput"
                        class="dev-tool-textarea"
                        placeholder="Formatted JavaScript will appear here..."
                        spellcheck="false"
                        readonly
                    ></textarea>
                </div>
            </div>

            <div id="jsStatus" class="dev-tool-status" role="status" aria-live="polite">
                Paste JavaScript code and click Beautify Code.
            </div>
        </div>

        <div class="dev-tool-info">
            <h2>How to Beautify JavaScript?</h2>
            <ol>
                <li>Paste your JavaScript code into the input editor.</li>
                <li>Select your preferred indentation and formatting options.</li>
                <li>Click Beautify Code.</li>
                <li>Copy or download your formatted JavaScript.</li>
            </ol>

            <h2>Why use JavaScript Beautifier?</h2>
            <p>
                Improve code readability, organize functions and objects,
                and make JavaScript easier to maintain and debug.
            </p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    @vite('resources/js/javascript-beautifier.js')
@endpush
