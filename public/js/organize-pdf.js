
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('organizePdfInput');
    const browse = document.getElementById('organizePdfBrowse');
    const dropArea = document.getElementById('organizePdfDropArea');
    const selectedArea = document.getElementById('organizePdfSelected');
    const fileName = document.getElementById('organizePdfFileName');
    const fileSize = document.getElementById('organizePdfFileSize');
    const removeBtn = document.getElementById('organizePdfRemove');

    const pageOrder = document.getElementById('organizePageOrder');
    const submitBtn = document.getElementById('organizePdfSubmit');
    const form = document.getElementById('organizePdfForm');
    const processing = document.getElementById('organizePdfProcessing');

    const MAX_SIZE = 20 * 1024 * 1024;
    let resetTimer = null;

    function updateButton() {
        submitBtn.disabled = !(
            input.files.length > 0 &&
            pageOrder.value.trim().length > 0
        );
    }

    function showFile(file) {
        if (!file) return;

        const isPdf = file.type === 'application/pdf' ||
            file.name.toLowerCase().endsWith('.pdf');

        if (!isPdf) {
            alert('Please select a PDF file.');
            input.value = '';
            return;
        }

        if (file.size > MAX_SIZE) {
            alert('PDF file must not exceed 20 MB.');
            input.value = '';
            return;
        }

        fileName.textContent = file.name;
        fileSize.textContent = (file.size / 1024 / 1024).toFixed(2) + ' MB';

        dropArea.hidden = true;
        selectedArea.hidden = false;

        updateButton();
    }

    function resetProcessingState() {
        if (!form.dataset.submitting) return;

        clearTimeout(resetTimer);

        delete form.dataset.submitting;

        submitBtn.textContent = 'Organize PDF';
        processing.hidden = true;

        updateButton();
    }

    browse.addEventListener('click', () => input.click());

    input.addEventListener('change', function () {
        showFile(input.files[0]);
    });

    removeBtn.addEventListener('click', function (event) {
        event.preventDefault();
        event.stopPropagation();

        input.value = '';
        selectedArea.hidden = true;
        dropArea.hidden = false;

        updateButton();
    });

    ['dragenter', 'dragover'].forEach(eventName => {
        dropArea.addEventListener(eventName, function (event) {
            event.preventDefault();
            dropArea.classList.add('dragging');
        });
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropArea.addEventListener(eventName, function (event) {
            event.preventDefault();
            dropArea.classList.remove('dragging');
        });
    });

    dropArea.addEventListener('drop', function (event) {
        const file = event.dataTransfer.files[0];

        if (!file) return;

        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(file);
        input.files = dataTransfer.files;

        showFile(file);
    });

    pageOrder.addEventListener('input', updateButton);

    form.addEventListener('submit', function (event) {
        if (!input.files.length || !pageOrder.value.trim()) {
            event.preventDefault();
            updateButton();
            return;
        }

        form.dataset.submitting = 'true';

        submitBtn.disabled = true;
        submitBtn.textContent = 'Organizing PDF...';
        processing.hidden = false;

        // Fallback if the browser does not regain focus after download.
        resetTimer = setTimeout(resetProcessingState, 60000);
    });

    // The browser normally keeps the page open during a file download.
    // Reset the interface when the user returns to this tab.
    window.addEventListener('focus', resetProcessingState);

    document.addEventListener('visibilitychange', function () {
        if (!document.hidden) {
            resetProcessingState();
        }
    });

    window.addEventListener('pageshow', resetProcessingState);

    updateButton();
});
