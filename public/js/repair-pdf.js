
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('repairPdfForm');

    if (!form) return;

    const input = document.getElementById('repairPdfInput');
    const fileName = document.getElementById('repairPdfFileName');
    const submitBtn = document.getElementById('repairPdfSubmit');
    const processing = document.getElementById('repairPdfProcessing');

    let resetTimer = null;

    function updateButton() {
        submitBtn.disabled = !input.files.length;
    }

    input.addEventListener('change', function () {
        const file = input.files[0];

        if (file) {
            fileName.textContent = 'Selected: ' + file.name;
            fileName.hidden = false;
        } else {
            fileName.textContent = '';
            fileName.hidden = true;
        }

        updateButton();
    });

    function resetProcessingState() {
        if (!form.dataset.submitting) return;

        clearTimeout(resetTimer);
        delete form.dataset.submitting;

        submitBtn.textContent = 'Repair PDF';
        processing.hidden = true;

        updateButton();
    }

    form.addEventListener('submit', function (event) {
        if (!input.files.length) {
            event.preventDefault();
            updateButton();
            return;
        }

        form.dataset.submitting = 'true';

        submitBtn.disabled = true;
        submitBtn.textContent = 'Repairing PDF...';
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
