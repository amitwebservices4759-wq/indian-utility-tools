
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('imageResizerForm');
    const fileInput = document.getElementById('imageFile');
    const uploadBox = document.getElementById('imageUploadBox');

    const browseButton = document.getElementById('browseImageButton');
    const removeButton = document.getElementById('removeImageButton');

    const placeholder = document.getElementById('uploadPlaceholder');
    const selectedInfo = document.getElementById('selectedImageInfo');

    const preview = document.getElementById('imagePreview');
    const imageName = document.getElementById('selectedImageName');
    const imageDetails = document.getElementById('selectedImageDetails');

    const widthInput = document.getElementById('imageWidth');
    const heightInput = document.getElementById('imageHeight');
    const maintainRatio = document.getElementById('maintainRatio');

    const submitButton = document.getElementById('resizeImageButton');
    const buttonText = document.getElementById('resizeButtonText');
    const processingMessage = document.getElementById('resizeProcessingMessage');

    if (!form || !fileInput) return;

    let originalWidth = 0;
    let originalHeight = 0;
    let imageRatio = 0;
    let previewUrl = null;

    const maxSize = 10 * 1024 * 1024;

    browseButton.addEventListener('click', function () {
        fileInput.click();
    });

    fileInput.addEventListener('change', function () {
        if (fileInput.files.length) {
            handleImage(fileInput.files[0]);
        }
    });

    function handleImage(file) {

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {
            alert('Please select JPG, PNG or WebP image.');
            fileInput.value = '';
            return;
        }

        if (file.size > maxSize) {
            alert('Maximum image size allowed is 10 MB.');
            fileInput.value = '';
            return;
        }

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
        }

        previewUrl = URL.createObjectURL(file);

        const image = new Image();

        image.onload = function () {

            if (
                image.naturalWidth > 10000 ||
                image.naturalHeight > 10000 ||
                image.naturalWidth * image.naturalHeight > 40000000
            ) {
                alert('Image dimensions are too large.');
                URL.revokeObjectURL(previewUrl);
                previewUrl = null;
                fileInput.value = '';
                return;
            }

            originalWidth = image.naturalWidth;
            originalHeight = image.naturalHeight;

            imageRatio = originalWidth / originalHeight;

            preview.src = previewUrl;

            imageName.textContent = file.name;

            imageDetails.textContent =
                originalWidth + ' × ' + originalHeight +
                ' px | ' + formatFileSize(file.size);

            placeholder.hidden = true;
            selectedInfo.hidden = false;

            widthInput.value = originalWidth;
            heightInput.value = originalHeight;
        };

        image.onerror = function () {
            alert('Unable to load this image.');
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
            fileInput.value = '';
        };

        image.src = previewUrl;
    }

    function formatFileSize(bytes) {

        if (bytes < 1024 * 1024) {
            return (bytes / 1024).toFixed(2) + ' KB';
        }

        return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    }

    widthInput.addEventListener('input', function () {

        if (!maintainRatio.checked || !imageRatio) return;

        const width = parseInt(widthInput.value, 10);

        if (width > 0) {
            heightInput.value = Math.max(
                1,
                Math.round(width / imageRatio)
            );
        }
    });

    heightInput.addEventListener('input', function () {

        if (!maintainRatio.checked || !imageRatio) return;

        const height = parseInt(heightInput.value, 10);

        if (height > 0) {
            widthInput.value = Math.max(
                1,
                Math.round(height * imageRatio)
            );
        }
    });

    maintainRatio.addEventListener('change', function () {

        if (maintainRatio.checked && imageRatio) {

            const width = parseInt(widthInput.value, 10);

            if (width > 0) {
                heightInput.value = Math.max(
                    1,
                    Math.round(width / imageRatio)
                );
            }
        }
    });

    removeButton.addEventListener('click', function () {

        fileInput.value = '';

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        preview.src = '';
        placeholder.hidden = false;
        selectedInfo.hidden = true;

        originalWidth = 0;
        originalHeight = 0;
        imageRatio = 0;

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

    // Processing feedback
    form.addEventListener('submit', function (event) {

        if (!fileInput.files.length) {
            event.preventDefault();
            alert('Please select an image first.');
            return;
        }

        const width = Number(widthInput.value);
        const height = Number(heightInput.value);

        if (
            !Number.isInteger(width) ||
            !Number.isInteger(height) ||
            width < 1 ||
            height < 1 ||
            width > 8000 ||
            height > 8000
        ) {
            event.preventDefault();
            alert('Enter valid width and height between 1 and 8000.');
            return;
        }

        submitButton.disabled = true;
        buttonText.textContent = 'Processing...';
        processingMessage.hidden = false;

        // Fallback reset in case the browser keeps the page open
        window.setTimeout(resetButton, 15000);
    });

    function resetButton() {
        submitButton.disabled = false;
        buttonText.textContent = 'Resize Image & Download';
        processingMessage.hidden = true;
    }

    window.addEventListener('pageshow', resetButton);

    window.addEventListener('pagehide', function () {
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }
    });

});
