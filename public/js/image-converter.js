
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('imageConverterForm');
    const fileInput = document.getElementById('convertImageFile');
    const uploadBox = document.getElementById('convertUploadBox');

    const browseButton = document.getElementById('convertBrowseButton');
    const removeButton = document.getElementById('convertRemoveButton');

    const placeholder = document.getElementById('convertUploadPlaceholder');
    const selectedInfo = document.getElementById('convertSelectedInfo');

    const preview = document.getElementById('convertImagePreview');
    const imageName = document.getElementById('convertImageName');
    const imageDetails = document.getElementById('convertImageDetails');

    const qualityInput = document.getElementById('convertQuality');
    const qualityValue = document.getElementById('convertQualityValue');
    const formatNote = document.getElementById('convertFormatNote');

    const errorBox = document.getElementById('convertError');
    const resultBox = document.getElementById('convertResult');

    const convertedPreview = document.getElementById('convertedImagePreview');
    const convertedDetails = document.getElementById('convertedImageDetails');
    const downloadButton = document.getElementById('downloadConvertedImage');

    const submitButton = document.getElementById('convertImageButton');
    const buttonText = document.getElementById('convertButtonText');
    const processingMessage = document.getElementById('convertProcessingMessage');

    if (!form || !fileInput) return;

    const maxSize = 10 * 1024 * 1024;
    const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

    let currentFile = null;
    let originalPreviewUrl = null;
    let convertedPreviewUrl = null;
    let downloadUrl = null;

    browseButton.addEventListener('click', function () {
        fileInput.click();
    });

    function showError(message) {
        errorBox.textContent = message;
        errorBox.hidden = false;
    }

    function clearError() {
        errorBox.textContent = '';
        errorBox.hidden = true;
    }

    function revokeConvertedUrls() {

        [convertedPreviewUrl, downloadUrl].forEach(function (url) {
            if (url) URL.revokeObjectURL(url);
        });

        convertedPreviewUrl = null;
        downloadUrl = null;
    }

    function formatFileSize(bytes) {

        if (bytes < 1024) {
            return bytes + ' bytes';
        }

        if (bytes < 1024 * 1024) {
            return (bytes / 1024).toFixed(2) + ' KB';
        }

        return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    }

    function handleImage(file) {

        clearError();

        if (!allowedTypes.includes(file.type)) {
            fileInput.value = '';
            currentFile = null;
            showError('Please select a JPG, PNG or WebP image.');
            return;
        }

        if (file.size > maxSize) {
            fileInput.value = '';
            currentFile = null;
            showError('Maximum image size allowed is 10 MB.');
            return;
        }

        if (originalPreviewUrl) {
            URL.revokeObjectURL(originalPreviewUrl);
        }

        revokeConvertedUrls();

        resultBox.hidden = true;
        currentFile = null;

        const imageUrl = URL.createObjectURL(file);
        originalPreviewUrl = imageUrl;

        const image = new Image();

        image.onload = function () {

            if (
                image.naturalWidth > 10000 ||
                image.naturalHeight > 10000 ||
                image.naturalWidth * image.naturalHeight > 40000000
            ) {
                URL.revokeObjectURL(imageUrl);
                originalPreviewUrl = null;
                fileInput.value = '';
                showError('Maximum supported image dimensions are 40 megapixels.');
                return;
            }

            currentFile = file;

            preview.src = imageUrl;
            imageName.textContent = file.name;

            imageDetails.textContent =
                image.naturalWidth + ' × ' +
                image.naturalHeight + ' px | ' +
                formatFileSize(file.size);

            placeholder.hidden = true;
            selectedInfo.hidden = false;
        };

        image.onerror = function () {

            URL.revokeObjectURL(imageUrl);
            originalPreviewUrl = null;
            currentFile = null;
            fileInput.value = '';

            showError('Unable to load this image.');
        };

        image.src = imageUrl;
    }

    fileInput.addEventListener('change', function () {

        if (fileInput.files.length) {
            handleImage(fileInput.files[0]);
        }
    });

    // Quality slider
    qualityInput.addEventListener('input', function () {
        qualityValue.textContent = qualityInput.value;
    });

    // Output format information
    function updateFormatNote() {

        const format = form.querySelector(
            'input[name="format"]:checked'
        ).value;

        const messages = {
            jpg: 'JPG is suitable for photographs. Transparent areas will be filled with white.',
            png: 'PNG is lossless. The slider controls compression effort, not visual quality.',
            webp: 'WebP is a modern web image format. Quality controls its visual compression.'
        };

        formatNote.textContent = messages[format];
    }

    form.querySelectorAll('input[name="format"]').forEach(function (radio) {
        radio.addEventListener('change', updateFormatNote);
    });

    // Remove selected image
    removeButton.addEventListener('click', function () {

        fileInput.value = '';
        currentFile = null;

        if (originalPreviewUrl) {
            URL.revokeObjectURL(originalPreviewUrl);
            originalPreviewUrl = null;
        }

        revokeConvertedUrls();

        preview.src = '';
        convertedPreview.src = '';

        placeholder.hidden = false;
        selectedInfo.hidden = true;
        resultBox.hidden = true;

        clearError();
        resetButton();
    });

    // Drag and drop
    uploadBox.addEventListener('dragover', function (event) {
        event.preventDefault();
        uploadBox.classList.add('drag-active');
    });

    uploadBox.addEventListener('dragleave', function () {
        uploadBox.classList.remove('drag-active');
    });

    uploadBox.addEventListener('drop', function (event) {

        event.preventDefault();
        uploadBox.classList.remove('drag-active');

        const file = event.dataTransfer.files[0];

        if (!file) return;

        const transfer = new DataTransfer();
        transfer.items.add(file);

        fileInput.files = transfer.files;

        handleImage(file);
    });

    function resetButton() {
        submitButton.disabled = false;
        buttonText.textContent = 'Convert Image';
        processingMessage.hidden = true;
    }

    // Convert image
    form.addEventListener('submit', async function (event) {

        event.preventDefault();

        clearError();

        if (!currentFile || !fileInput.files.length) {
            showError('Please select an image first.');
            return;
        }

        if (submitButton.disabled) return;

        const selectedFormat = form.querySelector(
            'input[name="format"]:checked'
        ).value;

        submitButton.disabled = true;
        buttonText.textContent = 'Converting...';
        processingMessage.hidden = false;

        try {

            const formData = new FormData(form);

            const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) {

                let message = 'Image conversion failed. Please try again.';

                try {
                    const data = await response.json();

                    if (data.errors) {
                        message = Object.values(data.errors)
                            .flat()
                            .join(' ');
                    } else if (data.message) {
                        message = data.message;
                    }
                } catch (error) {
                    // Keep default error message.
                }

                throw new Error(message);
            }

            const outputMime = response.headers.get('X-Output-Mime');

            const expectedMime = {
                jpg: 'image/jpeg',
                png: 'image/png',
                webp: 'image/webp'
            };

            if (outputMime !== expectedMime[selectedFormat]) {
                throw new Error('Server returned an unexpected image format.');
            }

            const blob = await response.blob();

            if (!blob.size) {
                throw new Error('The converted image is empty.');
            }

            revokeConvertedUrls();

            convertedPreviewUrl = URL.createObjectURL(blob);
            downloadUrl = URL.createObjectURL(blob);

            convertedPreview.src = convertedPreviewUrl;

            convertedDetails.textContent =
                selectedFormat.toUpperCase() +
                ' | ' + formatFileSize(blob.size);

            const originalName = currentFile.name.replace(/\.[^/.]+$/, '');

            downloadButton.href = downloadUrl;
            downloadButton.download =
                originalName + '-converted.' + selectedFormat;

            downloadButton.hidden = false;
            resultBox.hidden = false;

            // Trigger download
            const link = document.createElement('a');

            link.href = downloadUrl;
            link.download = downloadButton.download;

            document.body.appendChild(link);
            link.click();
            link.remove();

            resultBox.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });

        } catch (error) {

            showError(error.message || 'Something went wrong.');

        } finally {

            resetButton();

        }
    });

    window.addEventListener('pagehide', function () {

        if (originalPreviewUrl) {
            URL.revokeObjectURL(originalPreviewUrl);
        }

        revokeConvertedUrls();
    });

});
