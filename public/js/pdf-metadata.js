
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('pdfMetadataForm');
    const input = document.getElementById('pdfMetadataInput');
    const fileName = document.getElementById('pdfMetadataFileName');
    const submitBtn = document.getElementById('pdfMetadataSubmit');
    const processing = document.getElementById('pdfMetadataProcessing');

    if (form && input && submitBtn) {
        input.addEventListener('change', function () {
            const file = input.files[0];

            if (file) {
                fileName.textContent = 'Selected: ' + file.name;
                fileName.hidden = false;
            } else {
                fileName.textContent = '';
                fileName.hidden = true;
            }

            submitBtn.disabled = !file;
        });

        form.addEventListener('submit', function () {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Reading Metadata...';
            processing.hidden = false;
        });
    }

    const copyButton = document.getElementById('pdfMetadataCopy');
    const metadataText = document.getElementById('pdfMetadataText');
    const copyStatus = document.getElementById('pdfMetadataCopyStatus');

    if (copyButton && metadataText) {
        copyButton.addEventListener('click', async function () {
            try {
                await navigator.clipboard.writeText(metadataText.value);
                copyStatus.textContent = 'Metadata copied successfully.';
                copyStatus.hidden = false;
            } catch (error) {
                metadataText.hidden = false;
                metadataText.select();

                const copied = document.execCommand('copy');

                metadataText.hidden = true;
                copyStatus.textContent = copied
                    ? 'Metadata copied successfully.'
                    : 'Unable to copy metadata. Please copy it manually.';
                copyStatus.hidden = false;
            }
        });
    }
});
