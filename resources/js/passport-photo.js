import { FilesetResolver, ImageSegmenter } from '@mediapipe/tasks-vision';

document.addEventListener('DOMContentLoaded', () => {
    const $ = id => document.getElementById(id);
    const canvas = $('passportCanvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    const imageInput = $('passportImageInput');
    const signatureInput = $('passportSignatureInput');
    const preset = $('passportPreset');
    const customSize = $('passportCustomSize');
    const widthInput = $('passportWidth');
    const heightInput = $('passportHeight');

    let sourceImage = null;
    let foregroundCanvas = null;
    let signatureImage = null;
    let segmenter = null;
    let modelPromise = null;
    let backgroundColor = '#ffffff';
    let crop = null;
    let maskAlpha = 0.50;

    const presets = {
        '35x45': { width: 413, height: 531 },
        '2x2': { width: 600, height: 600 }
    };

    const setStatus = message => {
        $('passportAiStatus').textContent = message;
        $('passportStatus').textContent = message;
    };

    function getDimensions() {
        return preset.value === 'custom'
            ? { width: Number(widthInput.value), height: Number(heightInput.value) }
            : presets[preset.value];
    }

    function validSize(size) {
        return Number.isInteger(size.width) && Number.isInteger(size.height) &&
            size.width >= 100 && size.width <= 2000 &&
            size.height >= 100 && size.height <= 2000;
    }

    function calculateCrop(img, width, height) {
        const targetRatio = width / height;
        const imageRatio = img.width / img.height;
        let sx = 0, sy = 0, sw = img.width, sh = img.height;
        if (imageRatio > targetRatio) {
            sw = img.height * targetRatio;
            sx = (img.width - sw) / 2;
        } else {
            sh = img.width / targetRatio;
            sy = (img.height - sh) / 2;
        }
        return { sx, sy, sw, sh };
    }

    async function loadSegmenter() {
        if (segmenter) return segmenter;
        if (modelPromise) return modelPromise;

        modelPromise = (async () => {
            setStatus('Loading AI background-removal model…');
            const config = window.passportPhotoConfig;
            const vision = await FilesetResolver.forVisionTasks(config.wasmPath);
            const options = {
                baseOptions: { modelAssetPath: config.modelPath },
                runningMode: 'IMAGE',
                outputCategoryMask: false,
                outputConfidenceMasks: true
            };

            let instance;
            try {
                instance = await ImageSegmenter.createFromOptions(vision, {
                    ...options,
                    baseOptions: { ...options.baseOptions, delegate: 'GPU' },
                });
            } catch {
                instance = await ImageSegmenter.createFromOptions(vision, options);
            }
            segmenter = instance;
            return instance;
        })();

        try {
            return await modelPromise;
        } catch (error) {
            modelPromise = null;
            throw error;
        }
    }

    async function removeBackground() {
        if (!sourceImage) return;
        $('passportReprocess').disabled = true;
        $('passportDownload').disabled = true;
        $('passportSheet').disabled = true;

        try {
            const engine = await loadSegmenter();
            setStatus('Detecting person and removing background…');

            const result = engine.segment(sourceImage);
            // SelfieSegmenter classes: 0 = background, 1 = person.
            const confidenceMask = result.confidenceMasks?.[1] ?? result.confidenceMasks?.[0];

            if (!confidenceMask) {
                result.close?.();
                throw new Error('The AI model did not return a person mask.');
            }

            const maskWidth = confidenceMask.width;
            const maskHeight = confidenceMask.height;
            const values = confidenceMask.getAsFloat32Array();

            const maskCanvas = document.createElement('canvas');
            maskCanvas.width = maskWidth;
            maskCanvas.height = maskHeight;
            const maskCtx = maskCanvas.getContext('2d');
            const maskImage = maskCtx.createImageData(maskWidth, maskHeight);

            for (let i = 0; i < values.length; i++) {
                const confidence = Math.max(0, Math.min(1, values[i]));
                // Smooth transition around the person boundary to reduce jagged edges.
                const t = Math.max(0, Math.min(1, (confidence - 0.28) / (0.72 - 0.28)));
                const alpha = t * t * (3 - 2 * t);
                const offset = i * 4;
                maskImage.data[offset] = 255;
                maskImage.data[offset + 1] = 255;
                maskImage.data[offset + 2] = 255;
                maskImage.data[offset + 3] = Math.round(alpha * 255);
            }
            maskCtx.putImageData(maskImage, 0, 0);

            const fullMask = document.createElement('canvas');
            fullMask.width = sourceImage.naturalWidth || sourceImage.width;
            fullMask.height = sourceImage.naturalHeight || sourceImage.height;
            const fullMaskCtx = fullMask.getContext('2d');
            fullMaskCtx.imageSmoothingEnabled = true;
            fullMaskCtx.imageSmoothingQuality = 'high';
            fullMaskCtx.drawImage(maskCanvas, 0, 0, fullMask.width, fullMask.height);

            foregroundCanvas = document.createElement('canvas');
            foregroundCanvas.width = fullMask.width;
            foregroundCanvas.height = fullMask.height;
            const fgCtx = foregroundCanvas.getContext('2d');
            fgCtx.drawImage(sourceImage, 0, 0);
            fgCtx.globalCompositeOperation = 'destination-in';
            fgCtx.drawImage(fullMask, 0, 0);
            fgCtx.globalCompositeOperation = 'source-over';

            confidenceMask.close?.();
            result.close?.();

            crop = calculateCrop(sourceImage, canvas.width, canvas.height);
            renderPreview();
            $('passportDownload').disabled = false;
            $('passportSheet').disabled = false;
            $('passportReprocess').disabled = false;
            setStatus('Background removed. Choose a colour.');
        } catch (error) {
            console.error('Passport background removal error:', error);
            setStatus('Background removal failed. Check model files and browser console.');
            alert('Could not remove the background. Confirm that the MediaPipe WASM and model files are installed locally, then refresh the page.');
            $('passportReprocess').disabled = false;
        }
    }

    function drawCropped(ctx2d, image, targetWidth, targetHeight) {
        if (!crop) crop = calculateCrop(sourceImage, targetWidth, targetHeight);
        ctx2d.drawImage(image, crop.sx, crop.sy, crop.sw, crop.sh, 0, 0, targetWidth, targetHeight);
    }

    function composePhoto(includeText = true, includeSignature = true) {
        const output = document.createElement('canvas');
        output.width = canvas.width;
        output.height = canvas.height;
        const out = output.getContext('2d');

        out.fillStyle = backgroundColor;
        out.fillRect(0, 0, output.width, output.height);

        if (foregroundCanvas) drawCropped(out, foregroundCanvas, output.width, output.height);

        if (includeText) {
            const lines = ['passportName', 'passportDob', 'passportOtherText']
                .map(id => $(id).value.trim())
                .filter(Boolean);
            if (lines.length) {
                const fontSize = Math.max(14, Math.round(output.width * 0.04));
                const lineHeight = fontSize + 5;
                out.font = `bold ${fontSize}px Arial`;
                out.textAlign = 'center';
                const maxWidth = output.width - 16;
                const measured = Math.min(maxWidth, Math.max(...lines.map(line => out.measureText(line).width)) + 16);
                const bandHeight = lines.length * lineHeight + 8;
                const bandY = $('passportTextPosition').value === 'top'
                    ? 4
                    : output.height - bandHeight - 4;
                out.fillStyle = 'rgba(255,255,255,.78)';
                out.fillRect((output.width - measured) / 2, bandY, measured, bandHeight);
                out.fillStyle = $('passportTextColor').value;
                lines.forEach((line, index) => {
                    out.fillText(line, output.width / 2, bandY + fontSize + 2 + index * lineHeight, maxWidth);
                });
            }
        }

        if (includeSignature && signatureImage) {
            const requested = Number($('passportSignatureWidth').value);
            const sigWidth = Math.min(requested, output.width * 0.7);
            const sigHeight = sigWidth * signatureImage.height / signatureImage.width;
            out.drawImage(signatureImage, output.width - sigWidth - 8, output.height - sigHeight - 8, sigWidth, sigHeight);
        }
        return output;
    }

    function renderPreview() {
        if (!foregroundCanvas) return;
        const output = composePhoto();
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        ctx.drawImage(output, 0, 0);
    }

    function setCanvasSize() {
        const size = getDimensions();
        if (!validSize(size)) {
            alert('Enter width and height between 100 and 2000 pixels.');
            return false;
        }
        canvas.width = size.width;
        canvas.height = size.height;
        crop = sourceImage ? calculateCrop(sourceImage, size.width, size.height) : null;
        $('passportDimensions').textContent = `${size.width} × ${size.height} px`;
        return true;
    }

    imageInput.addEventListener('change', async () => {
        const file = imageInput.files?.[0];
        if (!file) return;
        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            alert('Please select a JPG, PNG or WebP image.');
            imageInput.value = '';
            return;
        }
        if (file.size > 10 * 1024 * 1024) {
            alert('Maximum image size is 10 MB.');
            imageInput.value = '';
            return;
        }

        const url = URL.createObjectURL(file);
        const image = new Image();
        image.onload = async () => {
            URL.revokeObjectURL(url);
            if (image.width * image.height > 40000000) {
                alert('Image is too large. Please use an image under 40 megapixels.');
                return;
            }
            sourceImage = image;
            foregroundCanvas = null;
            $('passportFileName').textContent = file.name;
            $('passportEmpty').hidden = true;
            canvas.style.display = 'block';
            $('passportUploadBox').classList.add('has-image');
            $('passportDownload').disabled = true;
            $('passportSheet').disabled = true;
            setCanvasSize();
            await removeBackground();
        };
        image.onerror = () => {
            URL.revokeObjectURL(url);
            alert('Unable to read this image.');
        };
        image.src = url;
    });

    $('passportReprocess').addEventListener('click', removeBackground);

    preset.addEventListener('change', () => {
        customSize.hidden = preset.value !== 'custom';
        if (sourceImage && setCanvasSize() && foregroundCanvas) renderPreview();
    });
    [widthInput, heightInput].forEach(input => input.addEventListener('change', () => {
        if (preset.value === 'custom' && sourceImage && setCanvasSize() && foregroundCanvas) renderPreview();
    }));

    document.querySelectorAll('.passport-color').forEach(button => {
        button.addEventListener('click', () => {
            backgroundColor = button.dataset.color;
            document.querySelectorAll('.passport-color').forEach(el => el.classList.remove('active'));
            button.classList.add('active');
            $('passportCustomColor').value = backgroundColor;
            renderPreview();
        });
    });
    $('passportCustomColor').addEventListener('input', event => {
        backgroundColor = event.target.value;
        document.querySelectorAll('.passport-color').forEach(el => el.classList.remove('active'));
        renderPreview();
    });

    ['passportName', 'passportDob', 'passportOtherText', 'passportTextColor', 'passportTextPosition', 'passportSignatureWidth'].forEach(id => {
        $(id).addEventListener('input', renderPreview);
        $(id).addEventListener('change', renderPreview);
    });

    signatureInput.addEventListener('change', () => {
        const file = signatureInput.files?.[0];
        if (!file) return;
        if (!['image/png', 'image/jpeg', 'image/webp'].includes(file.type) || file.size > 5 * 1024 * 1024) {
            alert('Select a PNG, JPG or WebP signature under 5 MB.');
            signatureInput.value = '';
            return;
        }
        const url = URL.createObjectURL(file);
        const img = new Image();
        img.onload = () => {
            URL.revokeObjectURL(url);
            signatureImage = img;
            renderPreview();
        };
        img.onerror = () => {
            URL.revokeObjectURL(url);
            alert('Unable to read signature image.');
        };
        img.src = url;
    });

    function downloadCanvas(source, filename) {
        const type = $('passportFormat').value;
        const quality = Number($('passportQuality').value) / 100;
        source.toBlob(blob => {
            if (!blob) return alert('Unable to create image.');
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = filename + (type === 'image/png' ? '.png' : '.jpg');
            link.click();
            setTimeout(() => URL.revokeObjectURL(url), 1500);
        }, type, quality);
    }

    $('passportDownload').addEventListener('click', () => {
        if (foregroundCanvas) downloadCanvas(composePhoto(), 'passport-photo');
    });

    $('passportSheet').addEventListener('click', () => {
        if (!foregroundCanvas) return;
        const photo = composePhoto();
        const sheet = document.createElement('canvas');
        sheet.width = 2480;
        sheet.height = 3508;
        const sctx = sheet.getContext('2d');
        sctx.fillStyle = '#fff';
        sctx.fillRect(0, 0, sheet.width, sheet.height);
        const cols = 4, rows = 6, gap = 35;
        const totalW = cols * photo.width + (cols - 1) * gap;
        const totalH = rows * photo.height + (rows - 1) * gap;
        if (totalW > sheet.width || totalH > sheet.height) {
            alert('These dimensions do not fit the A4 sheet. Choose smaller dimensions.');
            return;
        }
        const startX = Math.round((sheet.width - totalW) / 2);
        const startY = Math.round((sheet.height - totalH) / 2);
        for (let row = 0; row < rows; row++) {
            for (let col = 0; col < cols; col++) {
                sctx.drawImage(photo, startX + col * (photo.width + gap), startY + row * (photo.height + gap));
            }
        }
        downloadCanvas(sheet, 'passport-photo-a4-sheet');
    });

    $('passportReset').addEventListener('click', () => {
        sourceImage = null;
        foregroundCanvas = null;
        signatureImage = null;
        imageInput.value = '';
        signatureInput.value = '';
        $('passportFileName').textContent = '';
        $('passportName').value = '';
        $('passportDob').value = '';
        $('passportOtherText').value = '';
        $('passportCustomColor').value = '#ffffff';
        $('passportTextColor').value = '#000000';
        $('passportTextPosition').value = 'bottom';
        $('passportSignatureWidth').value = 150;
        backgroundColor = '#ffffff';
        document.querySelectorAll('.passport-color').forEach(el => el.classList.toggle('active', el.dataset.color === '#ffffff'));
        canvas.style.display = 'none';
        $('passportEmpty').hidden = false;
        $('passportDownload').disabled = true;
        $('passportSheet').disabled = true;
        $('passportReprocess').disabled = true;
        $('passportUploadBox').classList.remove('has-image');
        setStatus('No photo selected');
        ctx.clearRect(0, 0, canvas.width, canvas.height);
    });

    // Re-render preview if the model has finished but a user changes any setting.
    $('passportQuality').addEventListener('input', () => {});
});
