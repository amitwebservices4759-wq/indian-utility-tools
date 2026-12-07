
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('pageNumbersInput');
    const browse = document.getElementById('pageNumbersBrowse');
    const dropArea = document.getElementById('pageNumbersDropArea');
    const selectedArea = document.getElementById('pageNumbersSelected');
    const fileName = document.getElementById('pageNumbersFileName');
    const fileSize = document.getElementById('pageNumbersFileSize');
    const removeBtn = document.getElementById('pageNumbersRemove');

    const position = document.getElementById('pageNumberPosition');
    const format = document.getElementById('pageNumberFormat');
    const start = document.getElementById('pageNumberStart');
    const fontSize = document.getElementById('pageNumberFontSize');
    const preview = document.getElementById('pageNumbersPreview');

    const submitBtn = document.getElementById('pageNumbersSubmit');
    const form = document.getElementById('pageNumbersForm');
    const processing = document.getElementById('pageNumbersProcessing');

    const MAX_SIZE = 20 * 1024 * 1024;

    function updateButton() {
        submitBtn.disabled = !(
            input.files.length > 0 &&
            Number(start.value) >= 1 &&
            Number(start.value) <= 9999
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

    function updatePreview() {
        const number = Number(start.value) || 1;

        if (format.value === 'page') {
            preview.textContent = 'Page ' + number;
        } else if (format.value === 'total') {
            preview.textContent = 'Page ' + number + ' of ' + number;
        } else {
            preview.textContent = String(number);
        }

        preview.style.fontSize = fontSize.value + 'px';

        preview.className = '';
        preview.classList.add(position.value);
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

    [position, format, start, fontSize].forEach(element => {
        element.addEventListener('change', updatePreview);
        element.addEventListener('input', updatePreview);
    });

    start.addEventListener('input', updateButton);

    form.addEventListener('submit', function (event) {
        if (
            !input.files.length ||
            Number(start.value) < 1 ||
            Number(start.value) > 9999
        ) {
            event.preventDefault();
            updateButton();
            return;
        }

        submitBtn.disabled = true;
        submitBtn.textContent = 'Adding Page Numbers...';
        processing.hidden = false;
    });

    updatePreview();
    updateButton();
});
