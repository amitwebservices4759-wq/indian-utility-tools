
document.addEventListener('DOMContentLoaded', function () {

    const input = document.getElementById('cssInput');
    const output = document.getElementById('cssOutput');

    const minifyBtn = document.getElementById('cssMinify');
    const clearBtn = document.getElementById('cssClear');
    const sampleBtn = document.getElementById('cssSample');
    const copyBtn = document.getElementById('cssCopy');

    const status = document.getElementById('cssStatus');

    const inputCount = document.getElementById('cssInputCount');
    const outputCount = document.getElementById('cssOutputCount');

    const comparison = document.getElementById('cssSizeComparison');
    const originalSize = document.getElementById('cssOriginalSize');
    const minifiedSize = document.getElementById('cssMinifiedSize');
    const savedSize = document.getElementById('cssSavedSize');

    if (!input || !output) return;

    const sampleCSS = `/* Main website styles */

body {
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
    background-color: #f5f5f5;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

h1 {
    color: #04588F;
    font-size: 32px;
}

.button {
    background: #0584C5;
    color: white;
    padding: 12px 20px;
    border-radius: 6px;
}`;

    function showStatus(message, type = 'info') {
        status.textContent = message;
        status.className = 'json-status ' + type;
    }

    function updateCounts() {
        inputCount.textContent = input.value.length + ' characters';
        outputCount.textContent = output.value.length + ' characters';
        copyBtn.disabled = !output.value;
    }

    function formatBytes(bytes) {
        if (bytes < 1024) return bytes + ' Bytes';
        return (bytes / 1024).toFixed(2) + ' KB';
    }

    function minifyCSS(css) {
        let result = '';
        let quote = null;
        let escaped = false;
        let pendingSpace = false;
        let parenDepth = 0;
        let bracketDepth = 0;

        for (let i = 0; i < css.length; i++) {
            const char = css[i];
            const next = css[i + 1];

            // Preserve quoted strings.
            if (quote) {
                result += char;

                if (escaped) {
                    escaped = false;
                } else if (char === '\\') {
                    escaped = true;
                } else if (char === quote) {
                    quote = null;
                }

                continue;
            }

            // Start quoted string.
            if (char === '"' || char === "'") {
                if (pendingSpace && needsSpace(result, char)) {
                    result += ' ';
                }

                pendingSpace = false;
                quote = char;
                result += char;
                continue;
            }

            // Remove CSS comments.
            if (char === '/' && next === '*') {
                const end = css.indexOf('*/', i + 2);

                if (end === -1) {
                    throw new Error('Unclosed CSS comment.');
                }

                i = end + 1;
                continue;
            }

            // Track parentheses and brackets.
            if (char === '(') parenDepth++;
            if (char === ')') parenDepth--;
            if (char === '[') bracketDepth++;
            if (char === ']') bracketDepth--;

            if (/\s/.test(char)) {
                pendingSpace = true;
                continue;
            }

            const previous = result[result.length - 1];

            if (pendingSpace && needsSpace(previous, char)) {
                result += ' ';
            }

            pendingSpace = false;

            // Remove unnecessary spaces around punctuation.
            if (
                (char === ':' || char === ';' || char === ',' ||
                 char === '{' || char === '}' || char === '(' ||
                 char === ')' || char === '[' || char === ']') &&
                result.endsWith(' ')
            ) {
                result = result.slice(0, -1);
            }

            if (
                (char === ':' || char === ';' || char === ',' ||
                 char === '{' || char === '}' || char === '(' ||
                 char === ')' || char === '[' || char === ']') &&
                (previous === ':' || previous === ';' ||
                 previous === ',' || previous === '{' ||
                 previous === '(' || previous === '[')
            ) {
                result = result.slice(0, -1);
            }

            result += char;
        }

        if (quote) {
            throw new Error('Unclosed CSS string.');
        }

        if (parenDepth !== 0 || bracketDepth !== 0) {
            throw new Error('Unbalanced parentheses or brackets in CSS.');
        }

        return result.trim();
    }

    function needsSpace(previous, current) {
        if (!previous) return false;

        // Preserve separation between identifiers and values.
        return /[a-zA-Z0-9_#.%\-]/.test(previous) &&
               /[a-zA-Z0-9_#.%\-]/.test(current);
    }

    function updateComparison(original, minified) {
        const originalBytes = new Blob([original]).size;
        const minifiedBytes = new Blob([minified]).size;

        const saved = originalBytes > 0
            ? ((originalBytes - minifiedBytes) / originalBytes) * 100
            : 0;

        originalSize.textContent = formatBytes(originalBytes);
        minifiedSize.textContent = formatBytes(minifiedBytes);
        savedSize.textContent = saved.toFixed(2) + '%';

        comparison.hidden = false;
    }

    minifyBtn.addEventListener('click', function () {

        if (!input.value.trim()) {
            output.value = '';
            updateCounts();
            comparison.hidden = true;
            showStatus('Please enter CSS code first.', 'error');
            return;
        }

        try {
            const result = minifyCSS(input.value);

            output.value = result;

            updateCounts();
            updateComparison(input.value, result);

            showStatus('✓ CSS successfully minified.', 'success');

        } catch (error) {
            output.value = '';
            updateCounts();
            comparison.hidden = true;

            showStatus(error.message, 'error');
        }
    });

    sampleBtn.addEventListener('click', function () {
        input.value = sampleCSS;
        output.value = '';

        updateCounts();
        comparison.hidden = true;

        showStatus('Sample CSS loaded. Click Minify CSS to continue.', 'info');
    });

    clearBtn.addEventListener('click', function () {
        input.value = '';
        output.value = '';

        comparison.hidden = true;

        updateCounts();
        showStatus('Editor cleared.', 'info');

        input.focus();
    });

    copyBtn.addEventListener('click', async function () {
        if (!output.value) return;

        try {
            await navigator.clipboard.writeText(output.value);
            showStatus('✓ Minified CSS copied to clipboard.', 'success');
        } catch (error) {
            output.focus();
            output.select();

            const copied = document.execCommand('copy');

            showStatus(
                copied ? '✓ CSS copied to clipboard.' : 'Unable to copy CSS.',
                copied ? 'success' : 'error'
            );
        }
    });

    input.addEventListener('input', function () {
        updateCounts();
    });

    updateCounts();

});
