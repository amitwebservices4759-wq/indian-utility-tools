import * as prettier from 'prettier/standalone';
import * as babelPlugin from 'prettier/plugins/babel';
import * as estreePlugin from 'prettier/plugins/estree';

document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('jsInput');
    const output = document.getElementById('jsOutput');
    const status = document.getElementById('jsStatus');
    const beautifyButton = document.getElementById('jsBeautifyBtn');
    const copyButton = document.getElementById('jsCopyBtn');
    const downloadButton = document.getElementById('jsDownloadBtn');

    if (!input || !output || !status || !beautifyButton) return;

    const inputCount = document.getElementById('jsInputCount');
    const outputCount = document.getElementById('jsOutputCount');
    const count = (value) => `${value.length} ${value.length === 1 ? 'character' : 'characters'}`;
    const setStatus = (message, error = false) => {
        status.textContent = message;
        status.classList.toggle('is-error', error);
        status.classList.toggle('error', error);
    };
    const updateCounts = () => {
        inputCount.textContent = count(input.value);
        outputCount.textContent = count(output.value);
        copyButton.disabled = !output.value;
        downloadButton.disabled = !output.value;
    };
    const clearOutput = () => {
        output.value = '';
        updateCounts();
    };

    input.addEventListener('input', () => {
        clearOutput();
        setStatus('Input changed. Beautify again to update the output.');
    });

    beautifyButton.addEventListener('click', async () => {
        if (!input.value.trim()) {
            clearOutput();
            setStatus('Enter JavaScript code to beautify.', true);
            return;
        }

        beautifyButton.disabled = true;
        setStatus('Formatting JavaScript…');
        try {
            output.value = await prettier.format(input.value, {
                parser: 'babel',
                plugins: [babelPlugin, estreePlugin],
                tabWidth: document.getElementById('jsIndent').value === 'tab'
                    ? 4
                    : Number(document.getElementById('jsIndent').value),
                useTabs: document.getElementById('jsIndent').value === 'tab',
                semi: document.getElementById('jsSemi').checked,
                singleQuote: document.getElementById('jsSingleQuote').checked,
                trailingComma: document.getElementById('jsTrailingComma').checked ? 'all' : 'none',
            });
            updateCounts();
            setStatus('JavaScript formatted successfully.');
        } catch (error) {
            clearOutput();
            setStatus(`Could not format JavaScript: ${error.message}`, true);
        } finally {
            beautifyButton.disabled = false;
        }
    });

    document.getElementById('jsSampleBtn')?.addEventListener('click', () => {
        input.value = `const greet=(name)=>{const message='Hello, '+name+'!';console.log(message);return message};greet('world')`;
        clearOutput();
        updateCounts();
        setStatus('Sample JavaScript loaded.');
    });

    document.getElementById('jsClearBtn')?.addEventListener('click', () => {
        input.value = '';
        clearOutput();
        updateCounts();
        setStatus('Paste JavaScript code and click Beautify Code.');
        input.focus();
    });

    copyButton?.addEventListener('click', async () => {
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
            setStatus('Formatted JavaScript copied to the clipboard.');
        } catch {
            setStatus('Could not copy automatically. Select the output and copy it manually.', true);
        }
    });

    downloadButton?.addEventListener('click', () => {
        if (!output.value) return;
        const url = URL.createObjectURL(new Blob([output.value], { type: 'text/javascript;charset=utf-8' }));
        const link = document.createElement('a');
        link.href = url;
        link.download = 'beautified.js';
        link.click();
        URL.revokeObjectURL(url);
    });

    updateCounts();
});
