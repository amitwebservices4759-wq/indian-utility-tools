
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('jpgPdfInput');
    const browseBtn = document.getElementById('jpgPdfBrowse');
    const addMoreBtn = document.getElementById('jpgPdfAddMore');
    const dropArea = document.getElementById('jpgPdfDropArea');
    const selectedArea = document.getElementById('jpgPdfSelected');
    const previewList = document.getElementById('jpgPdfPreviewList');
    const countText = document.getElementById('jpgPdfCount');
    const submitBtn = document.getElementById('jpgPdfSubmit');
    const form = document.getElementById('jpgToPdfForm');
    const processing = document.getElementById('jpgPdfProcessing');

    let selectedFiles = [];

    const MAX_FILES = 20;
    const MAX_SIZE = 10 * 1024 * 1024;

    function updateInput() {
        const dataTransfer = new DataTransfer();

        selectedFiles.forEach(file => dataTransfer.items.add(file));

        input.files = dataTransfer.files;
    }

    function renderFiles() {
        previewList.innerHTML = '';

        selectedFiles.forEach((file, index) => {
            const item = document.createElement('div');
            item.className = 'jpg-pdf-preview-item';

            const image = document.createElement('img');
            image.src = URL.createObjectURL(file);
            image.alt = file.name;

            image.onload = function () {
                URL.revokeObjectURL(image.src);
            };

            const details = document.createElement('div');
            details.className = 'jpg-pdf-file-details';

            const name = document.createElement('strong');
            name.textContent = file.name;

            const size = document.createElement('small');
            size.textContent = (file.size / 1024 / 1024).toFixed(2) + ' MB';

            details.append(name, size);

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'jpg-pdf-remove-btn';
            removeBtn.textContent = 'Remove';

            removeBtn.addEventListener('click', function () {
                selectedFiles.splice(index, 1);
                updateInput();
                renderFiles();
            });

            item.append(image, details, removeBtn);
            previewList.appendChild(item);
        });

        const count = selectedFiles.length;

        countText.textContent = count + (count === 1 ? ' image' : ' images');

        selectedArea.hidden = count === 0;
        dropArea.hidden = count > 0;
        submitBtn.disabled = count === 0;
    }

    function addFiles(files) {
        const validFiles = Array.from(files).filter(file => {
            const isJpg = /\.(jpe?g)$/i.test(file.name);

            if (!isJpg || file.type !== 'image/jpeg') {
                alert(file.name + ' is not a valid JPG image.');
                return false;
            }

            if (file.size > MAX_SIZE) {
                alert(file.name + ' exceeds the 10 MB limit.');
                return false;
            }

            return true;
        });

        validFiles.forEach(file => {
            if (selectedFiles.length >= MAX_FILES) {
                alert('Maximum 20 images allowed.');
                return;
            }

            selectedFiles.push(file);
        });

        updateInput();
        renderFiles();
    }

    browseBtn.addEventListener('click', () => input.click());
    addMoreBtn.addEventListener('click', () => input.click());

    input.addEventListener('change', function () {
        addFiles(input.files);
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
        addFiles(event.dataTransfer.files);
    });

    form.addEventListener('submit', function (event) {
        if (selectedFiles.length === 0) {
            event.preventDefault();
            alert('Please select at least one JPG image.');
            return;
        }

        submitBtn.disabled = true;
        submitBtn.textContent = 'Converting...';
        processing.hidden = false;
    });
});
