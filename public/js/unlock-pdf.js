
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('unlockPdfInput');
    const browse = document.getElementById('unlockPdfBrowse');
    const dropArea = document.getElementById('unlockPdfDropArea');
    const selectedArea = document.getElementById('unlockPdfSelected');
    const fileName = document.getElementById('unlockPdfFileName');
    const fileSize = document.getElementById('unlockPdfFileSize');
    const removeBtn = document.getElementById('unlockPdfRemove');
    const password = document.getElementById('unlockPdfPassword');
    const toggle = document.getElementById('unlockPdfToggle');
    const submitBtn = document.getElementById('unlockPdfSubmit');
    const form = document.getElementById('unlockPdfForm');
    const processing = document.getElementById('unlockPdfProcessing');

    const MAX_SIZE = 20 * 1024 * 1024;

    function updateButton() {
        submitBtn.disabled = !(
            input.files.length > 0 &&
            password.value.trim().length > 0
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

    password.addEventListener('input', updateButton);

    toggle.addEventListener('click', function () {
        const show = password.type === 'password';

        password.type = show ? 'text' : 'password';
        toggle.textContent = show ? 'Hide' : 'Show';
    });

    form.addEventListener('submit', function (event) {
        if (!input.files.length || !password.value.trim()) {
            event.preventDefault();
            updateButton();
            return;
        }

        submitBtn.disabled = true;
        submitBtn.textContent = 'Unlocking PDF...';
        processing.hidden = false;
    });
});
