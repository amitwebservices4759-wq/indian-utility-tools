
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('watermarkPdfInput');
    const browse = document.getElementById('watermarkPdfBrowse');
    const dropArea = document.getElementById('watermarkPdfDropArea');
    const selectedArea = document.getElementById('watermarkPdfSelected');
    const fileName = document.getElementById('watermarkPdfFileName');
    const fileSize = document.getElementById('watermarkPdfFileSize');
    const removeBtn = document.getElementById('watermarkPdfRemove');

    const textInput = document.getElementById('watermarkText');
    const fontSize = document.getElementById('watermarkFontSize');
    const color = document.getElementById('watermarkColor');
    const position = document.getElementById('watermarkPosition');
    const preview = document.getElementById('watermarkPreview');

    const submitBtn = document.getElementById('watermarkPdfSubmit');
    const form = document.getElementById('watermarkPdfForm');
    const processing = document.getElementById('watermarkPdfProcessing');

    const MAX_SIZE = 20 * 1024 * 1024;

    function updateButton() {
        submitBtn.disabled = !(
            input.files.length > 0 &&
            textInput.value.trim().length > 0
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
        preview.textContent = textInput.value.trim() || 'YOUR WATERMARK';

        const colors = {
            gray: '#969696',
            red: '#be3737',
            blue: '#04588f',
            black: '#232323'
        };

        preview.style.color = colors[color.value];
        preview.style.fontSize = Math.min(
            28,
            Math.max(12, Number(fontSize.value))
        ) + 'px';

        preview.classList.remove('top', 'bottom', 'center');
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

    [textInput, fontSize, color, position].forEach(element => {
        element.addEventListener('input', updatePreview);
        element.addEventListener('change', updatePreview);
    });

    textInput.addEventListener('input', updateButton);

    form.addEventListener('submit', function (event) {
        if (!input.files.length || !textInput.value.trim()) {
            event.preventDefault();
            updateButton();
            return;
        }

        submitBtn.disabled = true;
        submitBtn.textContent = 'Adding Watermark...';
        processing.hidden = false;
    });

    updatePreview();
    updateButton();
});
