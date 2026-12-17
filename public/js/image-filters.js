
document.addEventListener('DOMContentLoaded', function () {
    const get = id => document.getElementById(id);

    const input = get('filtersImageInput');
    const uploadArea = get('filtersUploadArea');
    const browseBtn = get('filtersBrowseBtn');
    const workspace = get('filtersWorkspace');

    const originalCanvas = get('filtersOriginalCanvas');
    const editedCanvas = get('filtersEditedCanvas');

    const originalCtx = originalCanvas.getContext('2d');
    const editedCtx = editedCanvas.getContext('2d');

    const brightness = get('filtersBrightness');
    const contrast = get('filtersContrast');
    const saturation = get('filtersSaturation');

    const format = get('filtersFormat');
    const quality = get('filtersQuality');

    const downloadBtn = get('filtersDownloadBtn');
    const resetBtn = get('filtersResetBtn');
    const chooseAnotherBtn = get('filtersChooseAnother');
    const status = get('filtersStatus');

    const MAX_FILE_SIZE = 10 * 1024 * 1024;
    const MAX_PIXELS = 40 * 1000 * 1000;

    const presets = {
        original: '',
        grayscale: 'grayscale(100%)',
        sepia: 'sepia(100%)',
        vintage: 'sepia(55%) contrast(90%) brightness(95%) saturate(80%)',
        warm: 'sepia(20%) saturate(125%)',
        cool: 'hue-rotate(12deg) saturate(90%)',
        bright: 'brightness(115%) saturate(110%)',
        dark: 'brightness(75%) contrast(110%)',
        contrast: 'contrast(145%) saturate(110%)'
    };

    let sourceImage = null;
    let objectUrl = null;
    let activePreset = 'original';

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

            resetAdjustments();
            renderImage();
        };

        image.onerror = function () {
            URL.revokeObjectURL(newUrl);
            alert('Unable to load this image. Please try another file.');
        };

        image.src = newUrl;
    }

    function getFilterString() {
        const presetFilter = presets[activePreset] || '';

        const customFilter = [
            'brightness(' + brightness.value + '%)',
            'contrast(' + contrast.value + '%)',
            'saturate(' + saturation.value + '%)'
        ].join(' ');

        return [presetFilter, customFilter].filter(Boolean).join(' ');
    }

    function renderImage() {
        if (!sourceImage) return;

        editedCtx.clearRect(0, 0, editedCanvas.width, editedCanvas.height);

        editedCtx.save();
        editedCtx.filter = getFilterString();
        editedCtx.drawImage(sourceImage, 0, 0);
        editedCtx.restore();

        setStatus('Preview updated.');
    }

    function updatePresetButtons() {
        document.querySelectorAll('.filter-preset').forEach(button => {
            button.classList.toggle(
                'active',
                button.dataset.filter === activePreset
            );
        });
    }

    get('filtersPresets').addEventListener('click', function (event) {
        const button = event.target.closest('.filter-preset');
        if (!button) return;

        activePreset = button.dataset.filter;
        updatePresetButtons();
        renderImage();
    });

    function updateAdjustmentLabels() {
        get('filtersBrightnessValue').textContent = brightness.value + '%';
        get('filtersContrastValue').textContent = contrast.value + '%';
        get('filtersSaturationValue').textContent = saturation.value + '%';
    }

    [brightness, contrast, saturation].forEach(control => {
        control.addEventListener('input', function () {
            updateAdjustmentLabels();
            renderImage();
        });
    });

    function resetAdjustments() {
        activePreset = 'original';

        brightness.value = 100;
        contrast.value = 100;
        saturation.value = 100;

        updateAdjustmentLabels();
        updatePresetButtons();
    }

    resetBtn.addEventListener('click', function () {
        if (!sourceImage) return;

        resetAdjustments();
        renderImage();
        setStatus('All filters and adjustments have been reset.');
    });

    quality.addEventListener('input', function () {
        get('filtersQualityValue').textContent = quality.value + '%';
    });

    format.addEventListener('change', function () {
        get('filtersQualityOption').hidden = format.value === 'image/png';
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

        // Export the edited canvas pixels, not the preview's CSS styling.
        exportCtx.drawImage(editedCanvas, 0, 0);

        downloadBtn.disabled = true;
        downloadBtn.textContent = 'Preparing Image...';
        setStatus('Preparing your edited image...');

        exportCanvas.toBlob(function (blob) {
            downloadBtn.disabled = false;
            downloadBtn.textContent = 'Download Edited Image';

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
            link.download = 'edited-image.' + extensions[outputFormat];

            document.body.appendChild(link);
            link.click();
            link.remove();

            setTimeout(() => URL.revokeObjectURL(url), 1000);

            setStatus('Your edited image has been downloaded.');
        }, outputFormat, outputQuality);
    });

    window.addEventListener('beforeunload', function () {
        if (objectUrl) URL.revokeObjectURL(objectUrl);
    });
});
