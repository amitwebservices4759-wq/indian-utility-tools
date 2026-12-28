
import prettier from 'prettier/standalone';
import babelParser from 'prettier/plugins/babel';
import estreePlugin from 'prettier/plugins/estree';

document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('jsInput');
    const output = document.getElementById('jsOutput');

    const beautifyBtn = document.getElementById('jsBeautifyBtn');
    const sampleBtn = document.getElementById('jsSampleBtn');
    const clearBtn = document.getElementById('jsClearBtn');
    const copyBtn = document.getElementById('jsCopyBtn');
    const downloadBtn = document.getElementById('jsDownloadBtn');

    const indent = document.getElementById('jsIndent');
    const semi = document.getElementById('jsSemi');
    const singleQuote = document.getElementById('jsSingleQuote');
    const trailingComma = document.getElementById('jsTrailingComma');

    const status = document.getElementById('jsStatus');
    const inputCount = document.getElementById('jsInputCount');
    const outputCount = document.getElementById('jsOutputCount');

    if (!input || !output || !beautifyBtn) return;

    const sampleCode = `const users=[{name:"Amit",age:37,active:true},{name:"Neha",age:32,active:false}];function getActiveUsers(data){return data.filter(user=>user.active).map(user=>({name:user.name,age:user.age}));}console.log(getActiveUsers(users));`;

    function updateCounts() {
        inputCount.textContent = `${input.value.length} characters`;
        outputCount.textContent = `${output.value.length} characters`;
    }

    function showStatus(message, type = 'info') {
        status.textContent = message;
        status.className = `dev-tool-status ${type}`;
    }

    async function beautifyCode() {
        const code = input.value.trim();

        if (!code) {
            showStatus('Please enter JavaScript code first.', 'error');
            return;
        }

        beautifyBtn.disabled = true;
        beautifyBtn.textContent = 'Formatting...';

        try {
            const indentValue = indent.value;

            const options = {
                parser: 'babel',
                plugins: [babelParser, estreePlugin],
                semi: semi.checked,
                singleQuote: singleQuote.checked,
                trailingComma: trailingComma.checked ? 'all' : 'none',
                tabWidth: indentValue === 'tab' ? 4 : Number(indentValue),
                useTabs: indentValue === 'tab',
                printWidth: 80,
                bracketSpacing: true,
                arrowParens: 'always',
            };

            const formatted = await prettier.format(code, options);

            output.value = formatted;
            updateCounts();

            showStatus('JavaScript formatted successfully!', 'success');
        } catch (error) {
            output.value = '';
            updateCounts();

            showStatus(
                `Formatting error: ${error.message}`,
                'error'
            );
        } finally {
            beautifyBtn.disabled = false;
            beautifyBtn.textContent = 'Beautify Code';
        }
    }

    beautifyBtn.addEventListener('click', beautifyCode);

    sampleBtn.addEventListener('click', () => {
        input.value = sampleCode;
        output.value = '';
        updateCounts();
        showStatus('Sample JavaScript loaded.');
    });

    clearBtn.addEventListener('click', () => {
        input.value = '';
        output.value = '';
        updateCounts();
        showStatus('Editors cleared.');
    });

    copyBtn.addEventListener('click', async () => {
        if (!output.value) {
            showStatus('Nothing to copy. Beautify your code first.', 'error');
            return;
        }

        try {
            await navigator.clipboard.writeText(output.value);
            showStatus('Formatted code copied successfully!', 'success');
        } catch {
            showStatus('Clipboard access failed. Copy the output manually.', 'error');
        }
    });

    downloadBtn.addEventListener('click', () => {
        if (!output.value) {
            showStatus('Nothing to download.', 'error');
            return;
        }

        const blob = new Blob([output.value], {
            type: 'text/javascript;charset=utf-8'
        });

        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');

        link.href = url;
        link.download = 'formatted-script.js';
        link.click();

        URL.revokeObjectURL(url);

        showStatus('JavaScript file download started.', 'success');
    });

    input.addEventListener('input', updateCounts);

    updateCounts();
});
