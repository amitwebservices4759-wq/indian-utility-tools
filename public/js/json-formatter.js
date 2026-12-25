
document.addEventListener('DOMContentLoaded', function () {

    const input = document.getElementById('jsonInput');
    const output = document.getElementById('jsonOutput');
    const indent = document.getElementById('jsonIndent');

    const formatBtn = document.getElementById('jsonFormat');
    const minifyBtn = document.getElementById('jsonMinify');
    const validateBtn = document.getElementById('jsonValidate');
    const clearBtn = document.getElementById('jsonClear');
    const sampleBtn = document.getElementById('jsonSample');
    const copyBtn = document.getElementById('jsonCopy');

    const status = document.getElementById('jsonStatus');
    const inputCount = document.getElementById('jsonInputCount');
    const outputCount = document.getElementById('jsonOutputCount');

    if (!input || !output) return;

    const sampleJSON = {
        name: "Indian Utility Tools",
        website: "https://indianutilitytools.com",
        category: "Developer Tools",
        tools: [
            {
                name: "JSON Formatter",
                status: "Active"
            },
            {
                name: "Base64 Encoder",
                status: "Coming Soon"
            }
        ],
        free: true
    };

    function getIndentation() {
        return indent.value === 'tab' ? '\t' : Number(indent.value);
    }

    function updateCounts() {
        inputCount.textContent = input.value.length + ' characters';
        outputCount.textContent = output.value.length + ' characters';
        copyBtn.disabled = !output.value;
    }

    function showStatus(message, type) {
        status.textContent = message;
        status.className = 'json-status ' + type;
    }

    function parseJSON() {
        const value = input.value.trim();

        if (!value) {
            throw new Error('Please enter JSON data first.');
        }

        try {
            return JSON.parse(value);
        } catch (error) {
            throw error;
        }
    }

    function getErrorMessage(error) {
        const match = error.message.match(/position\s+(\d+)/i);

        if (match) {
            const position = Number(match[1]);
            const beforeError = input.value.substring(0, position);

            const line = beforeError.split('\n').length;
            const column = beforeError.length - beforeError.lastIndexOf('\n');

            return `Invalid JSON: ${error.message} (Line ${line}, Column ${column})`;
        }

        return 'Invalid JSON: ' + error.message;
    }

    function processJSON(mode) {
        try {
            const data = parseJSON();

            let result;

            if (mode === 'minify') {
                result = JSON.stringify(data);
            } else {
                result = JSON.stringify(data, null, getIndentation());
            }

            output.value = result;
            updateCounts();

            if (mode === 'minify') {
                showStatus('✓ JSON successfully minified.', 'success');
            } else {
                showStatus('✓ Valid JSON. Formatting completed successfully.', 'success');
            }

        } catch (error) {
            showStatus(getErrorMessage(error), 'error');
            output.value = '';
            updateCounts();
        }
    }

    formatBtn.addEventListener('click', function () {
        processJSON('format');
    });

    minifyBtn.addEventListener('click', function () {
        processJSON('minify');
    });

    validateBtn.addEventListener('click', function () {
        try {
            parseJSON();
            showStatus('✓ Valid JSON. No syntax errors found.', 'success');
        } catch (error) {
            showStatus(getErrorMessage(error), 'error');
        }
    });

    clearBtn.addEventListener('click', function () {
        input.value = '';
        output.value = '';

        updateCounts();
        showStatus('Editor cleared. Enter new JSON data.', 'info');

        input.focus();
    });

    sampleBtn.addEventListener('click', function () {
        input.value = JSON.stringify(sampleJSON, null, 2);
        output.value = '';

        updateCounts();
        showStatus('Sample JSON loaded. Click Format JSON to continue.', 'info');
    });

    copyBtn.addEventListener('click', async function () {
        if (!output.value) return;

        try {
            await navigator.clipboard.writeText(output.value);
            showStatus('✓ Formatted JSON copied to clipboard.', 'success');
        } catch (error) {
            output.focus();
            output.select();

            const copied = document.execCommand('copy');

            showStatus(
                copied ? '✓ JSON copied to clipboard.' : 'Unable to copy JSON.',
                copied ? 'success' : 'error'
            );
        }
    });

    input.addEventListener('input', updateCounts);

    updateCounts();

});
