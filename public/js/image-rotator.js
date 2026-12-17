
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('rotateImageInput');
    const uploadArea = document.getElementById('rotateUploadArea');
    const browseBtn = document.getElementById('rotateBrowseBtn');
    const workspace = document.getElementById('rotateWorkspace');

    const canvas = document.getElementById('rotateCanvas');
    const ctx = canvas.getContext('2d');

    const leftBtn = document.getElementById('rotateLeftBtn');
    const rightBtn = document.getElementById('rotateRightBtn');
    const rotate180Btn = document.getElementById('rotate180Btn');
    const flipHorizontalBtn = document.getElementById('flipHorizontalBtn');
    const flipVerticalBtn = document.getElementById('flipVerticalBtn');
    const resetBtn = document.getElementById('rotateResetBtn');

    const format = document.getElementById('rotateFormat');
    const quality = document.getElementById('rotateQuality');
    const qualityValue = document.getElementById('rotateQualityValue');
    const qualityOption = document.getElementById('rotateQualityOption');

    const downloadBtn = document.getElementById('rotateDownloadBtn');
    const chooseAnotherBtn = document.getElementById('rotateChooseAnother');
    const imageInfo = document.getElementById('rotateImageInfo');

    const MAX_FILE_SIZE = 10 * 1024 * 1024;
    const MAX_PIXELS = 40 * 1000 * 1000;

    let sourceImage = null;
    let objectUrl = null;
    let rotation = 0;
    let flipX = 1;
    let flipY = 1;

    browseBtn.addEventListener('click', function (event) {
        event.stopPropagation();
        input.click();
    });

    uploadArea.addEventListener('click', function (event) {
        if (event.target !== browseBtn) {
            input.click();
        }
    });

    ['dragenter', 'dragover'].forEach(function (eventName) {
        uploadArea.addEventListener(eventName, function (event) {
            event.preventDefault();
            uploadArea.classList.add('drag-active');
        });
    });

    ['dragleave', 'drop'].forEach(function (eventName) {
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
        if (this.files[0]) {
            loadImage(this.files[0]);
        }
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
        const newImage = new Image();

        newImage.onload = function () {
            const pixels = newImage.naturalWidth * newImage.naturalHeight;

            if (pixels > MAX_PIXELS) {
                URL.revokeObjectURL(newUrl);
                alert('This image is too large to process. Maximum supported dimensions are 40 megapixels.');
                return;
            }

            if (objectUrl) {
                URL.revokeObjectURL(objectUrl);
            }

            objectUrl = newUrl;
            sourceImage = newImage;

            rotation = 0;
            flipX = 1;
            flipY = 1;

            uploadArea.hidden = true;
            workspace.hidden = false;

            renderImage();
        };

        newImage.onerror = function () {
            URL.revokeObjectURL(newUrl);
            alert('Unable to load this image. Please try another file.');
        };

        newImage.src = newUrl;
    }

    function renderImage() {
        if (!sourceImage) return;

        const width = sourceImage.naturalWidth;
        const height = sourceImage.naturalHeight;
        const angle = ((rotation % 360) + 360) % 360;

        const isSideways = angle === 90 || angle === 270;

        canvas.width = isSideways ? height : width;
        canvas.height = isSideways ? width : height;

        ctx.clearRect(0, 0, canvas.width, canvas.height);

        ctx.save();

        ctx.translate(canvas.width / 2, canvas.height / 2);
        ctx.rotate(angle * Math.PI / 180);
        ctx.scale(flipX, flipY);

        ctx.drawImage(
            sourceImage,
            -width / 2,
            -height / 2,
            width,
            height
        );

        ctx.restore();

        imageInfo.textContent =
            'Output dimensions: ' + canvas.width + ' × ' +
            canvas.height + ' pixels';
    }

    leftBtn.addEventListener('click', function () {
        rotation = (rotation - 90 + 360) % 360;
        renderImage();
    });

    rightBtn.addEventListener('click', function () {
        rotation = (rotation + 90) % 360;
        renderImage();
    });

    rotate180Btn.addEventListener('click', function () {
        rotation = (rotation + 180) % 360;
        renderImage();
    });

    flipHorizontalBtn.addEventListener('click', function () {
        flipX *= -1;
        renderImage();
    });

    flipVerticalBtn.addEventListener('click', function () {
        flipY *= -1;
        renderImage();
    });

    resetBtn.addEventListener('click', function () {
        rotation = 0;
        flipX = 1;
        flipY = 1;
        renderImage();
    });

    quality.addEventListener('input', function () {
        qualityValue.textContent = this.value + '%';
    });

    format.addEventListener('change', function () {
        qualityOption.hidden = format.value === 'image/png';
    });

    chooseAnotherBtn.addEventListener('click', function () {
        if (objectUrl) {
            URL.revokeObjectURL(objectUrl);
        }

        objectUrl = null;
        sourceImage = null;
        input.value = '';

        workspace.hidden = true;
        uploadArea.hidden = false;

        ctx.clearRect(0, 0, canvas.width, canvas.height);
    });

    downloadBtn.addEventListener('click', function () {
        if (!sourceImage) {
            alert('Please upload an image first.');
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

        exportCanvas.toBlob(function (blob) {
            downloadBtn.disabled = false;
            downloadBtn.textContent = 'Download Image';

            if (!blob) {
                alert('Unable to export this image. Please try another format.');
                return;
            }

            const extensions = {
                'image/jpeg': 'jpg',
                'image/png': 'png',
                'image/webp': 'webp'
            };

            const downloadUrl = URL.createObjectURL(blob);
            const link = document.createElement('a');

            link.href = downloadUrl;
            link.download = 'rotated-image.' + extensions[outputFormat];

            document.body.appendChild(link);
            link.click();
            link.remove();

            setTimeout(function () {
                URL.revokeObjectURL(downloadUrl);
            }, 1000);

        }, outputFormat, outputQuality);
    });
});
