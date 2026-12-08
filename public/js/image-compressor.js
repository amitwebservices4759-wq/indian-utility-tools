
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('imageCompressorForm');
    const fileInput = document.getElementById('compressImageFile');
    const uploadBox = document.getElementById('compressUploadBox');

    const browseButton = document.getElementById('compressBrowseButton');
    const removeButton = document.getElementById('compressRemoveButton');

    const placeholder = document.getElementById('compressUploadPlaceholder');
    const selectedInfo = document.getElementById('compressSelectedInfo');

    const preview = document.getElementById('compressImagePreview');
    const imageName = document.getElementById('compressImageName');
    const imageDetails = document.getElementById('compressImageDetails');

    const qualityInput = document.getElementById('compressQuality');
    const qualityValue = document.getElementById('compressQualityValue');
    const formatNote = document.getElementById('compressFormatNote');

    const errorBox = document.getElementById('compressError');
    const resultBox = document.getElementById('compressResult');

    const resultOriginal = document.getElementById('originalImageSize');
    const resultCompressed = document.getElementById('compressedImageSize');
    const resultReduction = document.getElementById('imageReduction');

    const compressedPreview = document.getElementById('compressedImagePreview');
    const downloadButton = document.getElementById('downloadCompressedImage');

    const submitButton = document.getElementById('compressImageButton');
    const buttonText = document.getElementById('compressButtonText');
    const processingMessage = document.getElementById('compressProcessingMessage');

    if (!form || !fileInput) return;

    const maxSize = 10 * 1024 * 1024;
    const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

    let originalPreviewUrl = null;
    let compressedPreviewUrl = null;
    let downloadUrl = null;
    let currentFile = null;

    browseButton.addEventListener('click', function () {
        fileInput.click();
    });

    fileInput.addEventListener('change', function () {
        if (fileInput.files.length) {
            handleImage(fileInput.files[0]);
        }
    });

    function showError(message) {
        errorBox.textContent = message;
        errorBox.hidden = false;
    }

    function clearError() {
        errorBox.textContent = '';
        errorBox.hidden = true;
    }

    function revokeResultUrls() {
        [compressedPreviewUrl, downloadUrl].forEach(function (url) {
            if (url) URL.revokeObjectURL(url);
        });

        compressedPreviewUrl = null;
        downloadUrl = null;
    }

    function handleImage(file) {

        clearError();

        if (!allowedTypes.includes(file.type)) {
            fileInput.value = '';
            showError('Please select a JPG, PNG or WebP image.');
            return;
        }

        if (file.size > maxSize) {
            fileInput.value = '';
            showError('Maximum image size allowed is 10 MB.');
            return;
        }

        if (originalPreviewUrl) {
            URL.revokeObjectURL(originalPreviewUrl);
        }

        revokeResultUrls();

        resultBox.hidden = true;
        currentFile = file;

        originalPreviewUrl = URL.createObjectURL(file);

        const image = new Image();

        image.onload = function () {

            if (
                image.naturalWidth > 10000 ||
                image.naturalHeight > 10000 ||
                image.naturalWidth * image.naturalHeight > 40000000
            ) {
                URL.revokeObjectURL(originalPreviewUrl);
                originalPreviewUrl = null;
                currentFile = null;
                fileInput.value = '';
                showError('Maximum supported image dimensions are 40 megapixels.');
                return;
            }

            preview.src = originalPreviewUrl;
            imageName.textContent = file.name;

            imageDetails.textContent =
                image.naturalWidth + ' × ' +
                image.naturalHeight + ' px | ' +
                formatFileSize(file.size);

            placeholder.hidden = true;
            selectedInfo.hidden = false;

            updateFormatNote(file.type);
        };

        image.onerror = function () {
            URL.revokeObjectURL(originalPreviewUrl);
            originalPreviewUrl = null;
            currentFile = null;
            fileInput.value = '';
            showError('Unable to load this image.');
        };

        image.src = originalPreviewUrl;
    }

    function updateFormatNote(type) {

        if (type === 'image/png') {
            formatNote.innerHTML =
                '<strong>PNG:</strong> PNG uses lossless compression. ' +
                'The slider controls compression effort, not visual quality.';
        } else {
            formatNote.innerHTML =
                '<strong>Recommended:</strong> 80% quality provides a good ' +
                'balance between file size and visual quality.';
        }
    }

    qualityInput.addEventListener('input', function () {
        qualityValue.textContent = qualityInput.value;
    });

    function formatFileSize(bytes) {

        if (bytes < 1024) {
            return bytes + ' bytes';
        }

        if (bytes < 1024 * 1024) {
            return (bytes / 1024).toFixed(2) + ' KB';
        }

        return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    }

    function resetButton() {
        submitButton.disabled = false;
        buttonText.textContent = 'Compress Image';
        processingMessage.hidden = true;
    }

    removeButton.addEventListener('click', function () {

        fileInput.value = '';
        currentFile = null;

        if (originalPreviewUrl) {
            URL.revokeObjectURL(originalPreviewUrl);
            originalPreviewUrl = null;
        }

        revokeResultUrls();

        preview.src = '';
        compressedPreview.src = '';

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

    // Compression request
    form.addEventListener('submit', async function (event) {

        event.preventDefault();

        clearError();

        if (!currentFile || !fileInput.files.length) {
            showError('Please select an image first.');
            return;
        }

        if (submitButton.disabled) return;

        submitButton.disabled = true;
        buttonText.textContent = 'Compressing...';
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

                let message = 'Image compression failed. Please try again.';

                try {
                    const errorData = await response.json();

                    if (errorData.errors) {
                        message = Object.values(errorData.errors)
                            .flat()
                            .join(' ');
                    } else if (errorData.message) {
                        message = errorData.message;
                    }
                } catch (error) {
                    // Use default error message.
                }

                throw new Error(message);
            }

            const contentType = response.headers.get('Content-Type') || '';

            if (!contentType.startsWith('image/')) {
                throw new Error('Server returned an unexpected file format.');
            }

            const blob = await response.blob();

            const originalSize = Number(
                response.headers.get('X-Original-Bytes')
            );

            const compressedSize = Number(
                response.headers.get('X-Compressed-Bytes')
            );

            const reduction = Number(
                response.headers.get('X-Reduction-Percent')
            );

            if (
                !originalSize ||
                !compressedSize ||
                !blob.size
            ) {
                throw new Error('Unable to read compression results.');
            }

            revokeResultUrls();

            compressedPreviewUrl = URL.createObjectURL(blob);
            downloadUrl = URL.createObjectURL(blob);

            compressedPreview.src = compressedPreviewUrl;

            resultOriginal.textContent = formatFileSize(originalSize);
            resultCompressed.textContent = formatFileSize(compressedSize);

            if (reduction >= 0) {
                resultReduction.textContent = reduction + '% saved';
            } else {
                resultReduction.textContent =
                    Math.abs(reduction) + '% larger';
            }

            resultBox.hidden = false;

            const originalName = currentFile.name.replace(/\.[^/.]+$/, '');

            const extension = {
                'image/jpeg': 'jpg',
                'image/png': 'png',
                'image/webp': 'webp'
            }[contentType] || 'jpg';

            downloadButton.href = downloadUrl;
            downloadButton.download = 'compressed-' +
                originalName + '.' + extension;

            downloadButton.hidden = false;

            // Automatically download the compressed image.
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
        if (originalPreviewUrl) URL.revokeObjectURL(originalPreviewUrl);
        revokeResultUrls();
    });

});
