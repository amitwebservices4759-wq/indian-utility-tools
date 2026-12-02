
document.addEventListener('DOMContentLoaded', function () {

    const input = document.getElementById('mergePdfInput');
    const browseBtn = document.getElementById('mergeBrowseBtn');
    const addMoreBtn = document.getElementById('mergeAddMore');
    const uploadArea = document.getElementById('mergeUploadArea');
    const fileSection = document.getElementById('mergeFileSection');
    const fileList = document.getElementById('mergeFileList');
    const fileCount = document.getElementById('mergeFileCount');
    const form = document.getElementById('mergePdfForm');
    const processing = document.getElementById('mergeProcessing');

    let selectedFiles = [];

    const MAX_FILES = 10;
    const MAX_FILE_SIZE = 20 * 1024 * 1024;

    function formatSize(bytes) {
        return bytes < 1024 * 1024
            ? (bytes / 1024).toFixed(1) + ' KB'
            : (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    }

    function showError(message) {
        let error = document.getElementById('mergeClientError');

        if (!error) {
            error = document.createElement('div');
            error.id = 'mergeClientError';
            error.className = 'merge-error';
            uploadArea.after(error);
        }

        error.textContent = message;
    }

    function clearError() {
        const error = document.getElementById('mergeClientError');
        if (error) error.remove();
    }

    function updateInputFiles() {
        const dataTransfer = new DataTransfer();

        selectedFiles.forEach(function (file) {
            dataTransfer.items.add(file);
        });

        input.files = dataTransfer.files;
    }

    function addFiles(files) {
        clearError();

        const incoming = Array.from(files);

        for (const file of incoming) {
            if (file.type !== 'application/pdf' &&
                !file.name.toLowerCase().endsWith('.pdf')) {
                showError('Only PDF files are allowed.');
                continue;
            }

            if (file.size > MAX_FILE_SIZE) {
                showError(file.name + ' exceeds the 20 MB file size limit.');
                continue;
            }

            const alreadyAdded = selectedFiles.some(function (existing) {
                return existing.name === file.name &&
                    existing.size === file.size &&
                    existing.lastModified === file.lastModified;
            });

            if (!alreadyAdded) {
                if (selectedFiles.length >= MAX_FILES) {
                    showError('You can select a maximum of 10 PDF files.');
                    break;
                }

                selectedFiles.push(file);
            }
        }

        updateInputFiles();
        renderFiles();
    }

    function renderFiles() {
        fileList.innerHTML = '';

        fileSection.hidden = selectedFiles.length === 0;
        uploadArea.hidden = selectedFiles.length > 0;

        fileCount.textContent = selectedFiles.length +
            (selectedFiles.length === 1 ? ' file selected' : ' files selected');

        selectedFiles.forEach(function (file, index) {

            const item = document.createElement('div');
            item.className = 'merge-file-item';

            const icon = document.createElement('div');
            icon.className = 'merge-file-icon';
            icon.textContent = 'PDF';

            const details = document.createElement('div');
            details.className = 'merge-file-details';

            const name = document.createElement('strong');
            name.textContent = file.name;

            const size = document.createElement('small');
            size.textContent = formatSize(file.size);

            details.appendChild(name);
            details.appendChild(size);

            const controls = document.createElement('div');
            controls.className = 'merge-file-controls';

            const up = document.createElement('button');
            up.type = 'button';
            up.textContent = '↑';
            up.title = 'Move up';
            up.disabled = index === 0;

            up.addEventListener('click', function () {
                [selectedFiles[index - 1], selectedFiles[index]] =
                    [selectedFiles[index], selectedFiles[index - 1]];

                updateInputFiles();
                renderFiles();
            });

            const down = document.createElement('button');
            down.type = 'button';
            down.textContent = '↓';
            down.title = 'Move down';
            down.disabled = index === selectedFiles.length - 1;

            down.addEventListener('click', function () {
                [selectedFiles[index], selectedFiles[index + 1]] =
                    [selectedFiles[index + 1], selectedFiles[index]];

                updateInputFiles();
                renderFiles();
            });

            const remove = document.createElement('button');
            remove.type = 'button';
            remove.textContent = '×';
            remove.title = 'Remove file';
            remove.className = 'merge-remove-btn';

            remove.addEventListener('click', function () {
                selectedFiles.splice(index, 1);
                updateInputFiles();
                renderFiles();
            });

            controls.appendChild(up);
            controls.appendChild(down);
            controls.appendChild(remove);

            item.appendChild(icon);
            item.appendChild(details);
            item.appendChild(controls);

            fileList.appendChild(item);
        });
    }

    browseBtn.addEventListener('click', function () {
        input.click();
    });

    addMoreBtn.addEventListener('click', function () {
        input.click();
    });

    input.addEventListener('change', function () {
        addFiles(input.files);
    });

    uploadArea.addEventListener('dragover', function (event) {
        event.preventDefault();
        uploadArea.classList.add('merge-drag-active');
    });

    uploadArea.addEventListener('dragleave', function () {
        uploadArea.classList.remove('merge-drag-active');
    });

    uploadArea.addEventListener('drop', function (event) {
        event.preventDefault();
        uploadArea.classList.remove('merge-drag-active');

        addFiles(event.dataTransfer.files);
    });

    form.addEventListener('submit', function (event) {
        clearError();

        if (selectedFiles.length < 2) {
            event.preventDefault();
            showError('Please select at least 2 PDF files before merging.');
            return;
        }

        updateInputFiles();

        processing.hidden = false;
        document.getElementById('mergeSubmitBtn').disabled = true;
        document.getElementById('mergeSubmitBtn').textContent = 'Processing...';
    });

});
