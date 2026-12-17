
document.addEventListener('DOMContentLoaded', () => {

    const $ = id => document.getElementById(id);

    const canvas = $('signatureCanvas');
    const ctx = canvas.getContext('2d', { willReadFrequently: true });

    const preview = $('signaturePreview');
    const previewCtx = preview.getContext('2d');

    let penColor = '#000000';
    let penSize = 5;
    let drawing = false;
    let lastPoint = null;
    let history = [];
    let uploadedImage = null;

    let outputWidth = 600;
    let outputHeight = 200;
    let aspectRatio = outputWidth / outputHeight;

    function getPoint(event) {
        const rect = canvas.getBoundingClientRect();

        return {
            x: (event.clientX - rect.left) * canvas.width / rect.width,
            y: (event.clientY - rect.top) * canvas.height / rect.height
        };
    }

    function saveHistory() {
        if (history.length >= 20) history.shift();

        history.push(ctx.getImageData(
            0, 0, canvas.width, canvas.height
        ));
    }

    function drawLine(point) {
        ctx.beginPath();
        ctx.moveTo(lastPoint.x, lastPoint.y);
        ctx.lineTo(point.x, point.y);

        ctx.strokeStyle = penColor;
        ctx.lineWidth = penSize;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';
        ctx.stroke();

        lastPoint = point;
    }

    function startDrawing(event) {
        event.preventDefault();

        drawing = true;
        lastPoint = getPoint(event);

        saveHistory();

        canvas.setPointerCapture(event.pointerId);

        ctx.beginPath();
        ctx.arc(lastPoint.x, lastPoint.y, penSize / 2, 0, Math.PI * 2);
        ctx.fillStyle = penColor;
        ctx.fill();
    }

    function moveDrawing(event) {
        if (!drawing) return;

        event.preventDefault();

        const point = getPoint(event);
        drawLine(point);
    }

    function stopDrawing() {
        drawing = false;
        lastPoint = null;
        renderPreview();
    }

    canvas.addEventListener('pointerdown', startDrawing);
    canvas.addEventListener('pointermove', moveDrawing);
    canvas.addEventListener('pointerup', stopDrawing);
    canvas.addEventListener('pointercancel', stopDrawing);
    canvas.addEventListener('lostpointercapture', stopDrawing);

    $('signaturePenSize').addEventListener('input', event => {
        penSize = Number(event.target.value);
        $('signaturePenValue').textContent = penSize + ' px';
    });

    document.querySelectorAll('.signature-color').forEach(button => {
        button.addEventListener('click', () => {
            penColor = button.dataset.color;

            document.querySelectorAll('.signature-color')
                .forEach(el => el.classList.remove('active'));

            button.classList.add('active');
            $('signatureCustomColor').value = penColor;
        });
    });

    $('signatureCustomColor').addEventListener('input', event => {
        penColor = event.target.value;

        document.querySelectorAll('.signature-color')
            .forEach(el => el.classList.remove('active'));
    });

    $('signatureUndo').addEventListener('click', () => {
        if (!history.length) return;

        const previous = history.pop();
        ctx.putImageData(previous, 0, 0);

        renderPreview();
    });

    $('signatureClear').addEventListener('click', () => {
        saveHistory();
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        renderPreview();
    });

    $('signatureUpload').addEventListener('change', event => {
        const file = event.target.files[0];
        if (!file) return;

        if (!['image/png', 'image/jpeg', 'image/webp'].includes(file.type)) {
            alert('Please select JPG, PNG or WebP.');
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            alert('Maximum signature image size is 5 MB.');
            return;
        }

        const url = URL.createObjectURL(file);
        const img = new Image();

        img.onload = () => {
            URL.revokeObjectURL(url);

            uploadedImage = img;

            canvas.width = img.width;
            canvas.height = img.height;

            ctx.clearRect(0, 0, canvas.width, canvas.height);
            ctx.drawImage(img, 0, 0);

            history = [];

            aspectRatio = canvas.width / canvas.height;

            $('signatureWidth').value = canvas.width;
            $('signatureHeight').value = canvas.height;

            outputWidth = canvas.width;
            outputHeight = canvas.height;

            renderPreview();
        };

        img.onerror = () => {
            URL.revokeObjectURL(url);
            alert('Unable to read signature image.');
        };

        img.src = url;
    });

    function getCleanImage() {
        const imageData = ctx.getImageData(
            0, 0, canvas.width, canvas.height
        );

        const removeWhite = $('signatureTransparent').checked;
        const threshold = Number($('signatureThreshold').value);

        if (removeWhite) {
            for (let i = 0; i < imageData.data.length; i += 4) {

                const r = imageData.data[i];
                const g = imageData.data[i + 1];
                const b = imageData.data[i + 2];

                const brightness = (r + g + b) / 3;

                if (r > 235 && g > 235 && b > 235) {
                    imageData.data[i + 3] = 0;
                } else if (brightness > 180) {
                    const factor = Math.max(
                        0,
                        Math.min(1, (255 - brightness) / (threshold + 1))
                    );

                    imageData.data[i + 3] = Math.round(
                        imageData.data[i + 3] * factor
                    );
                }
            }
        }

        const cleanCanvas = document.createElement('canvas');

        cleanCanvas.width = canvas.width;
        cleanCanvas.height = canvas.height;

        cleanCanvas.getContext('2d').putImageData(imageData, 0, 0);

        return cleanCanvas;
    }

    function renderPreview() {
        const clean = getCleanImage();

        preview.width = outputWidth;
        preview.height = outputHeight;

        previewCtx.clearRect(0, 0, outputWidth, outputHeight);

        if (!$('signatureTransparent').checked) {
            previewCtx.fillStyle = '#ffffff';
            previewCtx.fillRect(0, 0, outputWidth, outputHeight);
        }

        previewCtx.drawImage(
            clean,
            0, 0, clean.width, clean.height,
            0, 0, outputWidth, outputHeight
        );

        $('signatureDimensions').textContent =
            `${outputWidth} × ${outputHeight} px`;

        updateFileSize();
    }

    function updateFileSize() {
        const type = $('signatureFormat').value;
        const output = createDownloadCanvas();

        output.toBlob(blob => {
            if (!blob) return;

            $('signatureFileSize').textContent =
                (blob.size / 1024).toFixed(2) + ' KB';
        }, type, 0.95);
    }

    function createDownloadCanvas() {
        const output = document.createElement('canvas');

        output.width = outputWidth;
        output.height = outputHeight;

        const out = output.getContext('2d');

        if ($('signatureFormat').value === 'image/jpeg') {
            out.fillStyle = '#ffffff';
            out.fillRect(0, 0, outputWidth, outputHeight);
        }

        const clean = getCleanImage();

        out.drawImage(
            clean,
            0, 0, clean.width, clean.height,
            0, 0, outputWidth, outputHeight
        );

        return output;
    }

    $('signatureTransparent').addEventListener('change', renderPreview);
    $('signatureThreshold').addEventListener('input', event => {
        $('signatureThresholdValue').textContent = event.target.value;
        renderPreview();
    });

    $('signatureFormat').addEventListener('change', renderPreview);

    $('signatureResize').addEventListener('click', () => {
        const width = Number($('signatureWidth').value);
        const height = Number($('signatureHeight').value);

        if (
            !Number.isInteger(width) || !Number.isInteger(height) ||
            width < 50 || width > 2000 ||
            height < 50 || height > 2000
        ) {
            alert('Enter dimensions between 50 and 2000 pixels.');
            return;
        }

        outputWidth = width;
        outputHeight = height;

        renderPreview();
    });

    $('signatureMaintainRatio').addEventListener('change', () => {
        aspectRatio = outputWidth / outputHeight;
    });

    $('signatureWidth').addEventListener('input', event => {
        if (!$('signatureMaintainRatio').checked) return;

        const width = Number(event.target.value);
        if (width < 50 || width > 2000) return;

        $('signatureHeight').value = Math.round(width / aspectRatio);
    });

    $('signatureHeight').addEventListener('input', event => {
        if (!$('signatureMaintainRatio').checked) return;

        const height = Number(event.target.value);
        if (height < 50 || height > 2000) return;

        $('signatureWidth').value = Math.round(height * aspectRatio);
    });

    $('signatureDownload').addEventListener('click', () => {
        const output = createDownloadCanvas();
        const type = $('signatureFormat').value;

        output.toBlob(blob => {
            if (!blob) {
                alert('Unable to create signature.');
                return;
            }

            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');

            link.href = url;
            link.download = type === 'image/png'
                ? 'signature.png'
                : 'signature.jpg';

            link.click();

            setTimeout(() => URL.revokeObjectURL(url), 1000);
        }, type, 0.95);
    });

    $('signatureReset').addEventListener('click', () => {
        ctx.clearRect(0, 0, canvas.width, canvas.height);

        canvas.width = 900;
        canvas.height = 300;

        history = [];
        uploadedImage = null;

        $('signatureUpload').value = '';
        $('signatureWidth').value = 600;
        $('signatureHeight').value = 200;
        $('signatureMaintainRatio').checked = true;
        $('signatureTransparent').checked = true;
        $('signatureThreshold').value = 35;
        $('signatureThresholdValue').textContent = '35';

        outputWidth = 600;
        outputHeight = 200;
        aspectRatio = 3;

        renderPreview();
    });

    renderPreview();
});
