
@extends('layouts.app')

@section('title', 'JSON Formatter & Validator Online Free - Indian Utility Tools')

@section('description', 'Format, beautify, minify and validate JSON online for free. Check JSON syntax and copy clean, readable JSON instantly.')

@section('content')

<div class="dev-tool-page">

    <div class="dev-tool-hero">
        <div class="container">

            <div class="dev-tool-breadcrumb">
                <a href="{{ url('/') }}">Home</a>
                <span>›</span>
                <a href="{{ url('/categories/developer-tools') }}">Developer Tools</a>
                <span>›</span>
                <span>JSON Formatter</span>
            </div>

            <span class="tool-category-label">FREE ONLINE DEVELOPER TOOL</span>

            <h1>JSON Formatter & Validator</h1>

            <p>
                Format, beautify, minify and validate JSON data.
                Make complex JSON easy to read and debug.
            </p>

        </div>
    </div>

    <div class="container dev-tool-container">

        <div class="dev-tool-info">
            <div>
                <span class="dev-tool-info-icon">{ }</span>
                <div>
                    <strong>JSON Formatter</strong>
                    <small>Format and validate JSON data</small>
                </div>
            </div>

            <span class="dev-tool-local">✓ Runs locally in your browser</span>
        </div>

        <div class="json-editor-card">

            <div class="json-editor-header">
                <div>
                    <h2>JSON Editor</h2>
                    <p>Paste your JSON below to format or validate it.</p>
                </div>

                <button type="button" id="jsonSample" class="json-light-btn">
                    Load Sample
                </button>
            </div>

            <div class="json-workspace">

                <div class="json-panel">

                    <div class="json-panel-heading">
                        <strong>Input JSON</strong>
                        <span id="jsonInputCount">0 characters</span>
                    </div>

                    <textarea
                        id="jsonInput"
                        class="json-textarea"
                        spellcheck="false"
                        placeholder='Paste your JSON here...

Example:
{
  "name": "Amit",
  "website": "Indian Utility Tools"
}'
                    ></textarea>

                </div>

                <div class="json-actions">

                    <div class="json-indent-control">
                        <label for="jsonIndent">Indentation</label>
                        <select id="jsonIndent">
                            <option value="2">2 spaces</option>
                            <option value="4">4 spaces</option>
                            <option value="tab">Tab</option>
                        </select>
                    </div>

                    <div class="json-action-buttons">
                        <button type="button" id="jsonFormat" class="json-primary-btn">
                            Format JSON
                        </button>

                        <button type="button" id="jsonMinify" class="json-secondary-btn">
                            Minify JSON
                        </button>

                        <button type="button" id="jsonValidate" class="json-secondary-btn">
                            Validate
                        </button>

                        <button type="button" id="jsonClear" class="json-clear-btn">
                            Clear
                        </button>
                    </div>

                </div>

                <div class="json-status" id="jsonStatus" role="status" aria-live="polite">
                    Enter JSON data to get started.
                </div>

                <div class="json-panel json-output-panel">

                    <div class="json-panel-heading">
                        <strong>Formatted Output</strong>

                        <div class="json-output-actions">
                            <span id="jsonOutputCount">0 characters</span>

                            <button type="button" id="jsonCopy" class="json-copy-btn" disabled>
                                Copy
                            </button>
                        </div>
                    </div>

                    <textarea
                        id="jsonOutput"
                        class="json-textarea"
                        spellcheck="false"
                        placeholder="Formatted JSON will appear here..."
                        readonly
                    ></textarea>

                </div>

            </div>

        </div>

        <div class="json-about-section">

            <h2>What is a JSON Formatter?</h2>

            <p>
                A JSON Formatter is an online utility that makes JSON
                (JavaScript Object Notation) data easier to read by adding
                proper indentation and line breaks. It also helps identify
                invalid JSON syntax.
            </p>

            <h2>How to use this JSON Formatter?</h2>

            <ol>
                <li>Paste your JSON data into the input editor.</li>
                <li>Select your preferred indentation.</li>
                <li>Click Format JSON to beautify your data.</li>
                <li>Use Validate to check whether your JSON is valid.</li>
                <li>Click Minify to remove unnecessary spaces.</li>
                <li>Copy your result to use in your project.</li>
            </ol>

            <h2>Is my JSON data secure?</h2>

            <p>
                Yes. JSON formatting and validation happen directly in
                your browser using JavaScript. Your input is not uploaded
                to our server.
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
<script src="{{ asset('js/json-formatter.js') }}"></script>
@endpush
