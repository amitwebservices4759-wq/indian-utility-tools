
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('rotatePdfInput');
    const browse = document.getElementById('rotatePdfBrowse');
    const dropArea = document.getElementById('rotatePdfDropArea');
    const selectedArea = document.getElementById('rotatePdfSelected');
    const fileName = document.getElementById('rotatePdfFileName');
    const fileSize = document.getElementById('rotatePdfFileSize');
    const removeBtn = document.getElementById('rotatePdfRemove');
    const submitBtn = document.getElementById('rotatePdfSubmit');
    const form = document.getElementById('rotatePdfForm');
    const processing = document.getElementById('rotatePdfProcessing');

    const MAX_SIZE = 20 * 1024 * 1024;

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
            alert('File size must not exceed 20 MB.');
            input.value = '';
            return;
        }

        fileName.textContent = file.name;
        fileSize.textContent = (file.size / 1024 / 1024).toFixed(2) + ' MB';

        dropArea.hidden = true;
        selectedArea.hidden = false;
        submitBtn.disabled = false;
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
        submitBtn.disabled = true;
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

    form.addEventListener('submit', function (event) {
        if (!input.files.length) {
            event.preventDefault();
            alert('Please select a PDF file.');
            return;
        }

        submitBtn.disabled = true;
        submitBtn.textContent = 'Rotating...';
        processing.hidden = false;
    });
});
