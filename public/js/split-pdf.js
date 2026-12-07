document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('pdfFile');
    const selectedPdf = document.getElementById('selectedPdf');
    const fileName = document.getElementById('pdfFileName');
    const fileSize = document.getElementById('pdfFileSize');
    const removeButton = document.getElementById('removePdf');
    const form = document.getElementById('splitPdfForm');
    const submitButton = document.getElementById('splitSubmit');
    const processing = document.getElementById('splitProcessing');
    const uploadArea = document.getElementById('uploadArea');

    const maxSize = 20 * 1024 * 1024;

    function showFile(file) {
        if (!file) return;

        if (
            file.type !== 'application/pdf' &&
            !file.name.toLowerCase().endsWith('.pdf')
        ) {
            alert('Please select a valid PDF file.');
            input.value = '';
            return;
        }

        if (file.size > maxSize) {
            alert('Maximum file size allowed is 20 MB.');
            input.value = '';
            return;
        }

        fileName.textContent = file.name;
        fileSize.textContent = (file.size / (1024 * 1024)).toFixed(2) + ' MB';

        selectedPdf.hidden = false;
        uploadArea.hidden = true;
    }

    input.addEventListener('change', function () {
        showFile(this.files[0]);
    });

    removeButton.addEventListener('click', function (event) {
        event.preventDefault();
        event.stopPropagation();
        input.value = '';
        // Reset selected file information
        fileName.textContent = '';
        fileSize.textContent = '';
        selectedPdf.hidden = true;
        uploadArea.hidden = false;
    });

    uploadArea.addEventListener('dragover', function (event) {
        event.preventDefault();
        uploadArea.classList.add('dragging');
    });

    uploadArea.addEventListener('dragleave', function () {
        uploadArea.classList.remove('dragging');
    });

    uploadArea.addEventListener('drop', function (event) {
        event.preventDefault();
        uploadArea.classList.remove('dragging');

        const file = event.dataTransfer.files[0];

        if (!file) return;

        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(file);
        input.files = dataTransfer.files;

        showFile(file);
    });

    form.addEventListener('submit', function (event) {
        if (!input.files.length) {
            event.preventDefault();
            alert('Please select a PDF file.');
            return;
        }

        submitButton.disabled = true;
        submitButton.textContent = 'Splitting PDF...';
        processing.hidden = false;
    });
});