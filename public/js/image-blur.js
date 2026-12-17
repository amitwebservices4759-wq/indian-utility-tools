
document.addEventListener('DOMContentLoaded', function () {
    const get = id => document.getElementById(id);

    const input = get('blurImageInput');
    const uploadArea = get('blurUploadArea');
    const browseBtn = get('blurBrowseBtn');
    const workspace = get('blurWorkspace');

    const originalCanvas = get('blurOriginalCanvas');
    const editedCanvas = get('blurEditedCanvas');

    const originalCtx = originalCanvas.getContext('2d');
    const editedCtx = editedCanvas.getContext('2d');

    const intensity = get('blurIntensity');
    const intensityValue = get('blurIntensityValue');

    const format = get('blurFormat');
    const quality = get('blurQuality');

    const downloadBtn = get('blurDownloadBtn');
    const resetBtn = get('blurResetBtn');
    const chooseAnotherBtn = get('blurChooseAnother');
    const status = get('blurStatus');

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
            const pixels = image.naturalWidth * image.naturalHeight;

            if (pixels > MAX_PIXELS) {
                URL.revokeObjectURL(newUrl);
                alert('Image exceeds the 40 megapixel processing limit.');
                return;
            }

            if (objectUrl) URL.revokeObjectURL(objectUrl);

            objectUrl = newUrl;
            sourceImage = image;

            originalCanvas.width = image.naturalWidth;
            originalCanvas.height = image.naturalHeight;

            editedCanvas.width = image.naturalWidth;
            editedCanvas.height = image.naturalHeight;

            originalCtx.clearRect(0, 0, originalCanvas.width, originalCanvas.height);
            originalCtx.drawImage(image, 0, 0);

            uploadArea.hidden = true;
            workspace.hidden = false;

            intensity.value = 6;
            updateIntensityLabel();
            updatePresetButtons();
            renderBlur();
        };

        image.onerror = function () {
            URL.revokeObjectURL(newUrl);
            alert('Unable to load this image. Please try another file.');
        };

        image.src = newUrl;
    }

    function renderBlur() {
        if (!sourceImage) return;

        const blurAmount = Number(intensity.value);

        editedCtx.clearRect(0, 0, editedCanvas.width, editedCanvas.height);
        editedCtx.save();
        editedCtx.filter = blurAmount > 0
            ? 'blur(' + blurAmount + 'px)'
            : 'none';

        editedCtx.drawImage(sourceImage, 0, 0);
        editedCtx.restore();

        setStatus('Preview updated.');
    }

    function updateIntensityLabel() {
        intensityValue.textContent = intensity.value + ' px';
    }

    function updatePresetButtons() {
        document.querySelectorAll('.blur-preset').forEach(button => {
            button.classList.toggle(
                'active',
                Number(button.dataset.blur) === Number(intensity.value)
            );
        });
    }

    document.querySelectorAll('.blur-preset').forEach(button => {
        button.addEventListener('click', function () {
            intensity.value = this.dataset.blur;
            updateIntensityLabel();
            updatePresetButtons();
            renderBlur();
        });
    });

    intensity.addEventListener('input', function () {
        updateIntensityLabel();
        updatePresetButtons();
        renderBlur();
    });

    resetBtn.addEventListener('click', function () {
        if (!sourceImage) return;

        intensity.value = 0;
        updateIntensityLabel();
        updatePresetButtons();
        renderBlur();

        setStatus('Blur has been reset.');
    });

    quality.addEventListener('input', function () {
        get('blurQualityValue').textContent = quality.value + '%';
    });

    format.addEventListener('change', function () {
        get('blurQualityOption').hidden = format.value === 'image/png';
    });

    chooseAnotherBtn.addEventListener('click', function () {
        if (objectUrl) URL.revokeObjectURL(objectUrl);

        objectUrl = null;
        sourceImage = null;
        input.value = '';

        workspace.hidden = true;
        uploadArea.hidden = false;

        originalCtx.clearRect(0, 0, originalCanvas.width, originalCanvas.height);
        editedCtx.clearRect(0, 0, editedCanvas.width, editedCanvas.height);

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
        setStatus('Preparing your blurred image...');

        exportCanvas.toBlob(function (blob) {
            downloadBtn.disabled = false;
            downloadBtn.textContent = 'Download Blurred Image';

            if (!blob) {
                setStatus('Unable to export the image. Please try another format.', true);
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
            link.download = 'blurred-image.' + extensions[outputFormat];

            document.body.appendChild(link);
            link.click();
            link.remove();

            setTimeout(() => URL.revokeObjectURL(url), 1000);

            setStatus('Your blurred image has been downloaded.');
        }, outputFormat, outputQuality);
    });

    window.addEventListener('beforeunload', function () {
        if (objectUrl) URL.revokeObjectURL(objectUrl);
    });
});
