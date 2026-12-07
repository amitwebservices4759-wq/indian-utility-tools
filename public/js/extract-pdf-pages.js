
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('extractPdfForm');

    if (!form) return;

    const input = document.getElementById('extractPdfInput');
    const pages = document.getElementById('extractPdfPages');
    const fileName = document.getElementById('extractPdfFileName');
    const submitBtn = document.getElementById('extractPdfSubmit');
    const processing = document.getElementById('extractPdfProcessing');

    let resetTimer = null;

    function updateButton() {
        submitBtn.disabled = !(
            input.files.length &&
            pages.value.trim()
        );
    }

    input.addEventListener('change', function () {
        if (input.files.length) {
            fileName.textContent = 'Selected: ' + input.files[0].name;
            fileName.hidden = false;
        } else {
            fileName.hidden = true;
            fileName.textContent = '';
        }

        updateButton();
    });

    pages.addEventListener('input', updateButton);

    function resetProcessingState() {
        if (!form.dataset.submitting) return;

        clearTimeout(resetTimer);
        delete form.dataset.submitting;

        submitBtn.textContent = 'Extract PDF Pages';
        processing.hidden = true;

        updateButton();
    }

    form.addEventListener('submit', function (event) {
        if (!input.files.length || !pages.value.trim()) {
            event.preventDefault();
            updateButton();
            return;
        }

        form.dataset.submitting = 'true';

        submitBtn.disabled = true;
        submitBtn.textContent = 'Extracting...';
        processing.hidden = false;

        clearTimeout(resetTimer);
        resetTimer = setTimeout(resetProcessingState, 60000);
    });

    window.addEventListener('focus', resetProcessingState);

    document.addEventListener('visibilitychange', function () {
        if (!document.hidden) {
            resetProcessingState();
        }
    });

    window.addEventListener('pageshow', resetProcessingState);

    updateButton();
});
