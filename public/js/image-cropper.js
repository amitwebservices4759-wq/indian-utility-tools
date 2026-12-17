
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('cropImageInput');
    const uploadArea = document.getElementById('cropUploadArea');
    const browseBtn = document.getElementById('cropBrowseBtn');
    const workspace = document.getElementById('cropWorkspace');
    const image = document.getElementById('cropSourceImage');
    const wrapper = document.getElementById('cropImageWrapper');
    const selection = document.getElementById('cropSelection');

    const resetBtn = document.getElementById('cropResetBtn');
    const clearBtn = document.getElementById('cropClearBtn');
    const downloadBtn = document.getElementById('cropDownloadBtn');

    const dimensions = document.getElementById('cropDimensions');
    const format = document.getElementById('cropFormat');
    const quality = document.getElementById('cropQuality');
    const qualityValue = document.getElementById('cropQualityValue');
    const qualityOption = document.getElementById('cropQualityOption');

    const result = document.getElementById('cropResult');
    const resultCanvas = document.getElementById('cropResultCanvas');

    let objectUrl = null;
    let startX = 0;
    let startY = 0;
    let crop = null;
    let dragging = false;

    browseBtn.addEventListener('click', () => input.click());

    uploadArea.addEventListener('click', function (event) {
        if (event.target !== browseBtn) {
            input.click();
        }
    });

    ['dragenter', 'dragover'].forEach(eventName => {
        uploadArea.addEventListener(eventName, event => {
            event.preventDefault();
            uploadArea.classList.add('drag-active');
        });
    });

    ['dragleave', 'drop'].forEach(eventName => {
        uploadArea.addEventListener(eventName, event => {
            event.preventDefault();
            uploadArea.classList.remove('drag-active');
        });
    });

    uploadArea.addEventListener('drop', event => {
        const file = event.dataTransfer.files[0];
        if (file) loadImage(file);
    });

    input.addEventListener('change', function () {
        if (this.files[0]) loadImage(this.files[0]);
    });

    function loadImage(file) {
        const allowed = ['image/jpeg', 'image/png', 'image/webp'];

        if (!allowed.includes(file.type)) {
            alert('Please upload a JPG, PNG or WebP image.');
            return;
        }

        if (file.size > 10 * 1024 * 1024) {
            alert('Image size must be less than 10 MB.');
            return;
        }

        if (objectUrl) URL.revokeObjectURL(objectUrl);

        objectUrl = URL.createObjectURL(file);
        image.onload = function () {
            uploadArea.hidden = true;
            workspace.hidden = false;
            resetCrop();
        };

        image.onerror = function () {
            alert('Unable to load this image. Please try another image.');
        };

        image.src = objectUrl;
    }

    function getPointerPosition(event) {
        const rect = image.getBoundingClientRect();

        return {
            x: Math.max(0, Math.min(event.clientX - rect.left, rect.width)),
            y: Math.max(0, Math.min(event.clientY - rect.top, rect.height))
        };
    }

    function updateSelection() {
        if (!crop) return;

        selection.hidden = false;
        selection.style.left = crop.x + 'px';
        selection.style.top = crop.y + 'px';
        selection.style.width = crop.width + 'px';
        selection.style.height = crop.height + 'px';

        const scaleX = image.naturalWidth / image.clientWidth;
        const scaleY = image.naturalHeight / image.clientHeight;

        const realWidth = Math.round(crop.width * scaleX);
        const realHeight = Math.round(crop.height * scaleY);

        dimensions.textContent = realWidth + ' × ' + realHeight + ' px';
        downloadBtn.disabled = false;
    }

    wrapper.addEventListener('pointerdown', function (event) {
        if (!image.naturalWidth) return;

        event.preventDefault();
        dragging = true;

        const point = getPointerPosition(event);
        startX = point.x;
        startY = point.y;

        crop = {
            x: startX,
            y: startY,
            width: 0,
            height: 0
        };

        wrapper.setPointerCapture(event.pointerId);
        result.hidden = true;
        updateSelection();
    });

    wrapper.addEventListener('pointermove', function (event) {
        if (!dragging) return;

        const point = getPointerPosition(event);

        crop = {
            x: Math.min(startX, point.x),
            y: Math.min(startY, point.y),
            width: Math.abs(point.x - startX),
            height: Math.abs(point.y - startY)
        };

        updateSelection();
    });

    function finishSelection() {
        if (!dragging) return;

        dragging = false;

        if (!crop || crop.width < 5 || crop.height < 5) {
            crop = null;
            selection.hidden = true;
            dimensions.textContent = 'Not selected';
            downloadBtn.disabled = true;
        }
    }

    wrapper.addEventListener('pointerup', finishSelection);
    wrapper.addEventListener('pointercancel', finishSelection);

    function resetCrop() {
        crop = null;
        dragging = false;
        selection.hidden = true;
        dimensions.textContent = 'Not selected';
        downloadBtn.disabled = true;
        result.hidden = true;
    }

    resetBtn.addEventListener('click', resetCrop);

    clearBtn.addEventListener('click', function () {
        if (objectUrl) URL.revokeObjectURL(objectUrl);

        objectUrl = null;
        image.removeAttribute('src');
        input.value = '';

        workspace.hidden = true;
        uploadArea.hidden = false;
        resetCrop();
    });

    quality.addEventListener('input', function () {
        qualityValue.textContent = this.value + '%';
    });

    format.addEventListener('change', function () {
        qualityOption.hidden = format.value === 'image/png';
    });

    downloadBtn.addEventListener('click', function () {
        if (!crop || !image.naturalWidth) {
            alert('Please select a crop area first.');
            return;
        }

        const scaleX = image.naturalWidth / image.clientWidth;
        const scaleY = image.naturalHeight / image.clientHeight;

        const sx = Math.round(crop.x * scaleX);
        const sy = Math.round(crop.y * scaleY);
        const sw = Math.round(crop.width * scaleX);
        const sh = Math.round(crop.height * scaleY);

        if (sw <= 0 || sh <= 0) {
            alert('Invalid crop selection. Please select again.');
            return;
        }

        const canvas = document.createElement('canvas');
        canvas.width = sw;
        canvas.height = sh;

        const ctx = canvas.getContext('2d');

        if (format.value === 'image/jpeg') {
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, sw, sh);
        }

        ctx.drawImage(
            image,
            sx, sy, sw, sh,
            0, 0, sw, sh
        );

        resultCanvas.width = sw;
        resultCanvas.height = sh;
        resultCanvas.getContext('2d').drawImage(canvas, 0, 0);

        const imageQuality = Number(quality.value) / 100;

        canvas.toBlob(function (blob) {
            if (!blob) {
                alert('Could not create the cropped image. Try another format.');
                return;
            }

            const extension = {
                'image/jpeg': 'jpg',
                'image/png': 'png',
                'image/webp': 'webp'
            }[format.value];

            const link = document.createElement('a');
            const url = URL.createObjectURL(blob);

            link.href = url;
            link.download = 'cropped-image.' + extension;
            link.click();

            setTimeout(() => URL.revokeObjectURL(url), 1000);

            result.hidden = false;
        }, format.value, imageQuality);
    });
});
