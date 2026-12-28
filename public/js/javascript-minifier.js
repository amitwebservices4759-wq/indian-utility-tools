
import { minify } from 'terser';

document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('jsInput');
    const output = document.getElementById('jsOutput');
    const minifyButton = document.getElementById('jsMinify');
    const copyButton = document.getElementById('jsCopy');
    const status = document.getElementById('jsStatus');
    const comparison = document.getElementById('jsSizeComparison');

    if (!input || !output || !minifyButton || !copyButton || !status || !comparison) return;

    const inputCount = document.getElementById('jsInputCount');
    const outputCount = document.getElementById('jsOutputCount');
    const removeComments = document.getElementById('jsRemoveComments');
    const compress = document.getElementById('jsCompress');
    const mangle = document.getElementById('jsMangle');
    const originalSize = document.getElementById('jsOriginalSize');
    const minifiedSize = document.getElementById('jsMinifiedSize');
    const savedSize = document.getElementById('jsSavedSize');

    const sample = `// Sample JavaScript\nfunction calculateTotal(price, quantity) {\n    const total = price * quantity;\n    console.log("Total amount:", total);\n    return total;\n}\n\nconst products = [{ name: "Laptop", price: 50000 }, { name: "Mobile", price: 20000 }];\nproducts.forEach(function(product) { console.log(product.name, product.price); });`;

    const charCount = (value) => `${value.length} ${value.length === 1 ? 'character' : 'characters'}`;
    const formatBytes = (bytes) => bytes < 1024 ? `${bytes} ${bytes === 1 ? 'byte' : 'bytes'}` : `${(bytes / 1024).toFixed(2)} KB`;
    const showStatus = (message, isError = false) => {
        status.textContent = message;
        status.classList.toggle('error', isError);
        status.classList.toggle('is-error', isError);
        if (!isError) status.classList.remove('error', 'is-error');
    };
    const updateCounts = () => {
        inputCount.textContent = charCount(input.value);
        outputCount.textContent = charCount(output.value);
        copyButton.disabled = output.value.length === 0;
    };
    const resetResult = () => {
        output.value = '';
        comparison.hidden = true;
        updateCounts();
    };

    input.addEventListener('input', () => {
        updateCounts();
        resetResult();
        showStatus('Input changed. Minify again to update the result.');
    });

    document.getElementById('jsSample')?.addEventListener('click', () => {
        input.value = sample;
        resetResult();
        updateCounts();
        showStatus('Sample JavaScript loaded.');
    });

    minifyButton.addEventListener('click', async () => {
        if (!input.value.trim()) {
            resetResult();
            showStatus('Enter JavaScript code to minify.', true);
            return;
        }

        minifyButton.disabled = true;
        minifyButton.textContent = 'Minifying…';
        showStatus('Minifying JavaScript…');

        try {
            const result = await minify(input.value, {
                compress: compress.checked,
                mangle: mangle.checked,
                format: { comments: removeComments.checked ? false : true },
            });

            if (typeof result.code !== 'string') {
                throw new Error('The input did not produce JavaScript output.');
            }

            output.value = result.code;
            updateCounts();

            const before = new TextEncoder().encode(input.value).length;
            const after = new TextEncoder().encode(result.code).length;
            const saved = before ? ((before - after) / before) * 100 : 0;
            originalSize.textContent = formatBytes(before);
            minifiedSize.textContent = formatBytes(after);
            savedSize.textContent = `${saved.toFixed(1)}%`;
            comparison.hidden = false;
            showStatus(saved < 0
                ? 'JavaScript minified successfully. Output is larger with these settings.'
                : 'JavaScript minified successfully.');
        } catch (error) {
            resetResult();
            showStatus(`Could not minify JavaScript: ${error.message}`, true);
        } finally {
            minifyButton.disabled = false;
            minifyButton.textContent = 'Minify JavaScript';
        }
    });

    document.getElementById('jsClear')?.addEventListener('click', () => {
        input.value = '';
        resetResult();
        updateCounts();
        showStatus('Enter JavaScript code to get started.');
        input.focus();
    });

    copyButton.addEventListener('click', async () => {
        if (!output.value) return;

        try {
            if (navigator.clipboard?.writeText) {
                await navigator.clipboard.writeText(output.value);
            } else {
                output.focus();
                output.select();
                if (!document.execCommand('copy')) throw new Error('Copy command was blocked.');
                output.setSelectionRange(0, 0);
            }
            showStatus('Minified JavaScript copied to the clipboard.');
        } catch {
            showStatus('Could not copy automatically. Select the output and copy it manually.', true);
        }
    });

    updateCounts();
});
