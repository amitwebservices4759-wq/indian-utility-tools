
document.addEventListener('DOMContentLoaded', function () {
    const get = id => document.getElementById(id);

    const input = get('pixelateImageInput');
    const uploadArea = get('pixelateUploadArea');
    const browseBtn = get('pixelateBrowseBtn');
    const workspace = get('pixelateWorkspace');

    const originalCanvas = get('pixelateOriginalCanvas');
    const editedCanvas = get('pixelateEditedCanvas');

    const originalCtx = originalCanvas.getContext('2d');
    const editedCtx = editedCanvas.getContext('2d');

    const pixelSize = get('pixelateSize');
    const pixelSizeValue = get('pixelateSizeValue');

    const format = get('pixelateFormat');
    const quality = get('pixelateQuality');

    const downloadBtn = get('pixelateDownloadBtn');
    const resetBtn = get('pixelateResetBtn');
    const chooseAnotherBtn = get('pixelateChooseAnother');
    const status = get('pixelateStatus');

    const MAX_FILE_SIZE = 10 * 1024 * 1024;
    const MAX_PIXELS = 40 * 1000 * 1000;

    let sourceImage = null;
    let objectUrl = null;

    function setStatus(message, isError = false) {
        status.textContent = message;
        status.classList.toggle('is-error', isError);
    }

    browseBtn.addEventListener('click', function (event) {
        event.stopPropagation();
        input.click();
    });

    uploadArea.addEventListener('click', function (event) {
        if (event.target !== browseBtn) input.click();
    });

    ['dragenter', 'dragover'].forEach(eventName => {
        uploadArea.addEventListener(eventName, function (event) {
            event.preventDefault();
            uploadArea.classList.add('drag-active');
        });
    });

    ['dragleave', 'drop'].forEach(eventName => {
        uploadArea.addEventListener(eventName, function (event) {
            event.preventDefault();
            uploadArea.classList.remove('drag-active');
        });
    });

    uploadArea.addEventListener('drop', function (event) {
        const file = event.dataTransfer.files[0];
        if (file) loadImage(file);
    });

    input.addEventListener('change', function () {
        if (this.files[0]) loadImage(this.files[0]);
    });

    function loadImage(file) {
        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {
            alert('Please upload a JPG, PNG or WebP image.');
            return;
        }

        if (file.size > MAX_FILE_SIZE) {
            alert('Image size must be less than 10 MB.');
            return;
        }

        const newUrl = URL.createObjectURL(file);
        const image = new Image();

        image.onload = function () {
            const width = image.naturalWidth;
            const height = image.naturalHeight;

            if (width * height > MAX_PIXELS) {
                URL.revokeObjectURL(newUrl);
                alert('Image exceeds the 40 megapixel processing limit.');
                return;
            }

            if (objectUrl) URL.revokeObjectURL(objectUrl);

            objectUrl = newUrl;
            sourceImage = image;

            originalCanvas.width = width;
            originalCanvas.height = height;

            editedCanvas.width = width;
            editedCanvas.height = height;

            originalCtx.clearRect(0, 0, width, height);
            originalCtx.drawImage(image, 0, 0);

            uploadArea.hidden = true;
            workspace.hidden = false;

            pixelSize.value = 12;
            updatePixelSizeLabel();
            updatePresetButtons();
            renderPixelatedImage();
        };

        image.onerror = function () {
            URL.revokeObjectURL(newUrl);
            alert('Unable to load this image. Please try another file.');
        };

        image.src = newUrl;
    }

    function renderPixelatedImage() {
        if (!sourceImage) return;

        const width = sourceImage.naturalWidth;
        const height = sourceImage.naturalHeight;
        const blockSize = Number(pixelSize.value);

        // Create a temporary, low-resolution canvas.
        const smallCanvas = document.createElement('canvas');

        smallCanvas.width = Math.max(1, Math.ceil(width / blockSize));
        smallCanvas.height = Math.max(1, Math.ceil(height / blockSize));

        const smallCtx = smallCanvas.getContext('2d');

        // Smooth downscaling blends colours within each pixel block.
        smallCtx.imageSmoothingEnabled = true;
        smallCtx.drawImage(
            sourceImage,
            0,
            0,
            smallCanvas.width,
            smallCanvas.height
        );

        // Enlarge without smoothing to create sharp pixel blocks.
        editedCtx.clearRect(0, 0, width, height);
        editedCtx.imageSmoothingEnabled = false;

        editedCtx.drawImage(
            smallCanvas,
            0,
            0,
            smallCanvas.width,
            smallCanvas.height,
            0,
            0,
            width,
            height
        );

        setStatus('Pixelated preview updated.');
    }

    function updatePixelSizeLabel() {
        pixelSizeValue.textContent = pixelSize.value + ' px';
    }

    function updatePresetButtons() {
        document.querySelectorAll('.pixelate-preset').forEach(button => {
            button.classList.toggle(
                'active',
                Number(button.dataset.size) === Number(pixelSize.value)
            );
        });
    }

    document.querySelectorAll('.pixelate-preset').forEach(button => {
        button.addEventListener('click', function () {
            pixelSize.value = this.dataset.size;
            updatePixelSizeLabel();
            updatePresetButtons();
            renderPixelatedImage();
        });
    });

    pixelSize.addEventListener('input', function () {
        updatePixelSizeLabel();
        updatePresetButtons();
        renderPixelatedImage();
    });

    resetBtn.addEventListener('click', function () {
        if (!sourceImage) return;

        pixelSize.value = 12;
        updatePixelSizeLabel();
        updatePresetButtons();
        renderPixelatedImage();

        setStatus('Pixel size has been reset.');
    });

    quality.addEventListener('input', function () {
        get('pixelateQualityValue').textContent = quality.value + '%';
    });

    format.addEventListener('change', function () {
        get('pixelateQualityOption').hidden =
            format.value === 'image/png';
    });

    chooseAnotherBtn.addEventListener('click', function () {
        if (objectUrl) URL.revokeObjectURL(objectUrl);

        objectUrl = null;
        sourceImage = null;
        input.value = '';

        workspace.hidden = true;
        uploadArea.hidden = false;

        originalCtx.clearRect(
            0, 0, originalCanvas.width, originalCanvas.height
        );

        editedCtx.clearRect(
            0, 0, editedCanvas.width, editedCanvas.height
        );

        setStatus('');
    });

    downloadBtn.addEventListener('click', function () {
        if (!sourceImage) {
            setStatus('Please upload an image first.', true);
            return;
        }

        const outputFormat = format.value;
        const outputQuality = Number(quality.value) / 100;

        const exportCanvas = document.createElement('canvas');
        exportCanvas.width = editedCanvas.width;
        exportCanvas.height = editedCanvas.height;

        const exportCtx = exportCanvas.getContext('2d');

        if (outputFormat === 'image/jpeg') {
            exportCtx.fillStyle = '#ffffff';
            exportCtx.fillRect(0, 0, exportCanvas.width, exportCanvas.height);
        }

        exportCtx.drawImage(editedCanvas, 0, 0);

        downloadBtn.disabled = true;
        downloadBtn.textContent = 'Preparing Image...';
        setStatus('Preparing your pixelated image...');

        exportCanvas.toBlob(function (blob) {
            downloadBtn.disabled = false;
            downloadBtn.textContent = 'Download Pixelated Image';

            if (!blob) {
                setStatus(
                    'Unable to export the image. Please try another format.',
                    true
                );
                return;
            }

            const extensions = {
                'image/jpeg': 'jpg',
                'image/png': 'png',
                'image/webp': 'webp'
            };

            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');

            link.href = url;
            link.download = 'pixelated-image.' + extensions[outputFormat];

            document.body.appendChild(link);
            link.click();
            link.remove();

            setTimeout(() => URL.revokeObjectURL(url), 1000);

            setStatus('Your pixelated image has been downloaded.');
        }, outputFormat, outputQuality);
    });

    window.addEventListener('beforeunload', function () {
        if (objectUrl) URL.revokeObjectURL(objectUrl);
    });
});
