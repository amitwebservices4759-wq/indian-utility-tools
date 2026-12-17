
document.addEventListener('DOMContentLoaded', function () {
    const get = id => document.getElementById(id);

    const input = get('watermarkImageInput');
    const uploadArea = get('watermarkUploadArea');
    const browseBtn = get('watermarkBrowseBtn');
    const workspace = get('watermarkWorkspace');

    const canvas = get('watermarkCanvas');
    const ctx = canvas.getContext('2d');

    const type = get('watermarkType');
    const textSettings = get('watermarkTextSettings');
    const imageSettings = get('watermarkImageSettings');

    const text = get('watermarkText');
    const color = get('watermarkColor');
    const font = get('watermarkFont');
    const logoInput = get('watermarkLogoInput');

    const position = get('watermarkPosition');
    const size = get('watermarkSize');
    const opacity = get('watermarkOpacity');
    const margin = get('watermarkMargin');

    const format = get('watermarkFormat');
    const quality = get('watermarkQuality');

    const downloadBtn = get('watermarkDownloadBtn');
    const chooseAnotherBtn = get('watermarkChooseAnother');
    const resetBtn = get('watermarkResetBtn');
    const status = get('watermarkStatus');

    const MAX_FILE_SIZE = 10 * 1024 * 1024;
    const MAX_PIXELS = 40 * 1000 * 1000;

    let sourceImage = null;
    let logoImage = null;
    let sourceUrl = null;
    let logoUrl = null;

    function setStatus(message) {
        status.textContent = message;
    }

    function loadImageFile(file, callback, previousUrl) {
        if (!file) return;

        const allowed = ['image/jpeg', 'image/png', 'image/webp'];

        if (!allowed.includes(file.type)) {
            alert('Please select a JPG, PNG or WebP image.');
            return;
        }

        if (file.size > MAX_FILE_SIZE) {
            alert('Image size must be less than 10 MB.');
            return;
        }

        const url = URL.createObjectURL(file);
        const image = new Image();

        image.onload = function () {
            if (previousUrl()) {
                URL.revokeObjectURL(previousUrl());
            }

            callback(image, url);
        };

        image.onerror = function () {
            URL.revokeObjectURL(url);
            alert('Unable to load this image.');
        };

        image.src = url;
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
        if (file) loadSource(file);
    });

    input.addEventListener('change', function () {
        if (this.files[0]) loadSource(this.files[0]);
    });

    function loadSource(file) {
        loadImageFile(file, function (image, url) {
            const pixels = image.naturalWidth * image.naturalHeight;

            if (pixels > MAX_PIXELS) {
                URL.revokeObjectURL(url);
                alert('Image exceeds the 40 megapixel processing limit.');
                return;
            }

            sourceImage = image;
            sourceUrl = url;

            uploadArea.hidden = true;
            workspace.hidden = false;

            renderWatermark();
        }, () => sourceUrl);
    }

    logoInput.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;

        loadImageFile(file, function (image, url) {
            logoImage = image;
            logoUrl = url;
            renderWatermark();
            setStatus('Logo loaded successfully.');
        }, () => logoUrl);
    });

    function drawWatermark() {
        if (!sourceImage) return;

        const width = sourceImage.naturalWidth;
        const height = sourceImage.naturalHeight;

        const sizePercent = Number(size.value) / 100;
        const opacityValue = Number(opacity.value) / 100;
        const marginPercent = Number(margin.value) / 100;

        const edgeX = width * marginPercent;
        const edgeY = height * marginPercent;

        ctx.save();
        ctx.globalAlpha = opacityValue;

        let watermarkWidth;
        let watermarkHeight;

        if (type.value === 'text') {
            const watermarkText = text.value.trim();

            if (!watermarkText) {
                ctx.restore();
                return;
            }

            const fontSize = Math.max(12, Math.round(width * sizePercent));
            ctx.font = `bold ${fontSize}px "${font.value}"`;

            const metrics = ctx.measureText(watermarkText);
            watermarkWidth = metrics.width;
            watermarkHeight = fontSize;

            const coords = getPosition(
                watermarkWidth,
                watermarkHeight,
                width,
                height,
                edgeX,
                edgeY
            );

            ctx.textBaseline = 'top';
            ctx.fillStyle = color.value;
            ctx.shadowColor = 'rgba(0,0,0,0.35)';
            ctx.shadowBlur = Math.max(1, fontSize * 0.06);
            ctx.fillText(watermarkText, coords.x, coords.y);

        } else if (type.value === 'image' && logoImage) {
            const maxWidth = width * sizePercent;
            const ratio = logoImage.naturalWidth / logoImage.naturalHeight;

            watermarkWidth = maxWidth;
            watermarkHeight = maxWidth / ratio;

            // Keep unusually tall logos within the source image.
            const maxHeight = height * 0.5;
            if (watermarkHeight > maxHeight) {
                watermarkHeight = maxHeight;
                watermarkWidth = watermarkHeight * ratio;
            }

            const coords = getPosition(
                watermarkWidth,
                watermarkHeight,
                width,
                height,
                edgeX,
                edgeY
            );

            ctx.drawImage(
                logoImage,
                coords.x,
                coords.y,
                watermarkWidth,
                watermarkHeight
            );
        }

        ctx.restore();
    }

    function getPosition(w, h, canvasWidth, canvasHeight, edgeX, edgeY) {
        const positions = {
            'top-left': [edgeX, edgeY],
            'top-center': [(canvasWidth - w) / 2, edgeY],
            'top-right': [canvasWidth - w - edgeX, edgeY],

            'center-left': [edgeX, (canvasHeight - h) / 2],
            'center': [(canvasWidth - w) / 2, (canvasHeight - h) / 2],
            'center-right': [canvasWidth - w - edgeX, (canvasHeight - h) / 2],

            'bottom-left': [edgeX, canvasHeight - h - edgeY],
            'bottom-center': [(canvasWidth - w) / 2, canvasHeight - h - edgeY],
            'bottom-right': [canvasWidth - w - edgeX, canvasHeight - h - edgeY]
        };

        const selected = positions[position.value] || positions['bottom-right'];

        return {
            x: Math.max(0, Math.min(selected[0], canvasWidth - w)),
            y: Math.max(0, Math.min(selected[1], canvasHeight - h))
        };
    }

    function renderWatermark() {
        if (!sourceImage) return;

        canvas.width = sourceImage.naturalWidth;
        canvas.height = sourceImage.naturalHeight;

        ctx.clearRect(0, 0, canvas.width, canvas.height);
        ctx.globalAlpha = 1;
        ctx.drawImage(sourceImage, 0, 0);

        drawWatermark();

        setStatus('Preview updated.');
    }

    type.addEventListener('change', function () {
        textSettings.hidden = type.value !== 'text';
        imageSettings.hidden = type.value !== 'image';
        renderWatermark();
    });

    [
        text, color, font, position, size, opacity, margin
    ].forEach(control => {
        control.addEventListener('input', renderWatermark);
        control.addEventListener('change', renderWatermark);
    });

    size.addEventListener('input', function () {
        get('watermarkSizeValue').textContent = this.value + '%';
    });

    opacity.addEventListener('input', function () {
        get('watermarkOpacityValue').textContent = this.value + '%';
    });

    margin.addEventListener('input', function () {
        get('watermarkMarginValue').textContent = this.value + '%';
    });

    quality.addEventListener('input', function () {
        get('watermarkQualityValue').textContent = this.value + '%';
    });

    format.addEventListener('change', function () {
        get('watermarkQualityField').hidden =
            format.value === 'image/png';
    });

    function resetSettings() {
        type.value = 'text';
        text.value = '© Your Brand';
        color.value = '#ffffff';
        font.value = 'Arial';
        position.value = 'bottom-right';
        size.value = 5;
        opacity.value = 60;
        margin.value = 3;
        format.value = 'image/jpeg';
        quality.value = 90;

        get('watermarkSizeValue').textContent = '5%';
        get('watermarkOpacityValue').textContent = '60%';
        get('watermarkMarginValue').textContent = '3%';
        get('watermarkQualityValue').textContent = '90%';

        textSettings.hidden = false;
        imageSettings.hidden = true;
        get('watermarkQualityField').hidden = false;

        logoInput.value = '';

        if (logoUrl) {
            URL.revokeObjectURL(logoUrl);
            logoUrl = null;
            logoImage = null;
        }

        renderWatermark();
    }

    resetBtn.addEventListener('click', resetSettings);

    chooseAnotherBtn.addEventListener('click', function () {
        if (sourceUrl) URL.revokeObjectURL(sourceUrl);
        if (logoUrl) URL.revokeObjectURL(logoUrl);

        sourceUrl = null;
        logoUrl = null;
        sourceImage = null;
        logoImage = null;

        input.value = '';
        logoInput.value = '';

        workspace.hidden = true;
        uploadArea.hidden = false;

        setStatus('');
        ctx.clearRect(0, 0, canvas.width, canvas.height);
    });

    downloadBtn.addEventListener('click', function () {
        if (!sourceImage) {
            alert('Please upload an image first.');
            return;
        }

        if (type.value === 'image' && !logoImage) {
            alert('Please upload a logo for the image watermark.');
            return;
        }

        const outputFormat = format.value;
        const outputQuality = Number(quality.value) / 100;

        const exportCanvas = document.createElement('canvas');
        exportCanvas.width = canvas.width;
        exportCanvas.height = canvas.height;

        const exportCtx = exportCanvas.getContext('2d');

        if (outputFormat === 'image/jpeg') {
            exportCtx.fillStyle = '#ffffff';
            exportCtx.fillRect(0, 0, exportCanvas.width, exportCanvas.height);
        }

        exportCtx.drawImage(canvas, 0, 0);

        downloadBtn.disabled = true;
        downloadBtn.textContent = 'Preparing Image...';
        setStatus('Preparing your watermarked image...');

        exportCanvas.toBlob(function (blob) {
            downloadBtn.disabled = false;
            downloadBtn.textContent = 'Download Watermarked Image';

            if (!blob) {
                setStatus('Could not export the image. Try another format.');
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
            link.download = 'watermarked-image.' + extensions[outputFormat];

            document.body.appendChild(link);
            link.click();
            link.remove();

            setTimeout(() => URL.revokeObjectURL(url), 1000);

            setStatus('Your watermarked image has been downloaded.');
        }, outputFormat, outputQuality);
    });

    window.addEventListener('beforeunload', function () {
        if (sourceUrl) URL.revokeObjectURL(sourceUrl);
        if (logoUrl) URL.revokeObjectURL(logoUrl);
    });
});
