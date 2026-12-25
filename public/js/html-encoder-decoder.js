
document.addEventListener('DOMContentLoaded', function () {

    const input = document.getElementById('htmlInput');
    const output = document.getElementById('htmlOutput');

    const encodeBtn = document.getElementById('htmlEncode');
    const decodeBtn = document.getElementById('htmlDecode');
    const clearBtn = document.getElementById('htmlClear');
    const sampleBtn = document.getElementById('htmlSample');
    const copyBtn = document.getElementById('htmlCopy');

    const status = document.getElementById('htmlStatus');
    const inputCount = document.getElementById('htmlInputCount');
    const outputCount = document.getElementById('htmlOutputCount');

    if (!input || !output) return;

    const sampleHTML = `<h1>Hello World</h1>
<p>This is a sample HTML paragraph.</p>
<div class="container">
    <p>Price: $50 & special characters</p>
</div>`;

    function updateCounts() {
        inputCount.textContent = input.value.length + ' characters';
        outputCount.textContent = output.value.length + ' characters';
        copyBtn.disabled = !output.value;
    }

    function showStatus(message, type = 'info') {
        status.textContent = message;
        status.className = 'json-status ' + type;
    }

    function encodeHTML(value) {
        const element = document.createElement('div');
        element.textContent = value;
        return element.innerHTML;
    }

    function decodeHTML(value) {
        const element = document.createElement('textarea');
        element.innerHTML = value;
        return element.value;
    }

    encodeBtn.addEventListener('click', function () {
        if (!input.value.trim()) {
            showStatus('Please enter text or HTML to encode.', 'error');
            return;
        }

        output.value = encodeHTML(input.value);

        updateCounts();
        showStatus('✓ HTML successfully encoded.', 'success');
    });

    decodeBtn.addEventListener('click', function () {
        if (!input.value.trim()) {
            showStatus('Please enter HTML entities to decode.', 'error');
            return;
        }

        output.value = decodeHTML(input.value);

        updateCounts();
        showStatus('✓ HTML entities successfully decoded.', 'success');
    });

    sampleBtn.addEventListener('click', function () {
        input.value = sampleHTML;
        output.value = '';

        updateCounts();
        showStatus('Sample HTML loaded. Choose Encode or Decode.', 'info');
    });

    clearBtn.addEventListener('click', function () {
        input.value = '';
        output.value = '';

        updateCounts();
        showStatus('Editor cleared.', 'info');

        input.focus();
    });

    copyBtn.addEventListener('click', async function () {
        if (!output.value) return;

        try {
            await navigator.clipboard.writeText(output.value);
            showStatus('✓ Result copied to clipboard.', 'success');
        } catch (error) {
            output.focus();
            output.select();

            const copied = document.execCommand('copy');

            showStatus(
                copied ? '✓ Result copied to clipboard.' : 'Unable to copy result.',
                copied ? 'success' : 'error'
            );
        }
    });

    input.addEventListener('input', updateCounts);

    updateCounts();

});
