
document.addEventListener('DOMContentLoaded', function () {
    const get = id => document.getElementById(id);

    const input = get('collageImageInput');
    const uploadArea = get('collageUploadArea');
    const browseBtn = get('collageBrowseBtn');
    const addMoreBtn = get('collageAddMoreBtn');
    const workspace = get('collageWorkspace');
    const photoList = get('collagePhotoList');

    const canvas = get('collageCanvas');
    const ctx = canvas.getContext('2d');

    const layout = get('collageLayout');
    const shape = get('collageShape');
    const spacing = get('collageSpacing');
    const radius = get('collageRadius');
    const background = get('collageBackground');
    const format = get('collageFormat');
    const quality = get('collageQuality');

    const downloadBtn = get('collageDownloadBtn');
    const clearBtn = get('collageClearBtn');
    const status = get('collageStatus');

    const MAX_FILES = 9;
    const MAX_FILE_SIZE = 10 * 1024 * 1024;
    const MAX_PIXELS = 40 * 1000 * 1000;

    const ALLOWED_TYPES = [
        'image/jpeg',
        'image/png',
        'image/webp'
    ];

    const canvasShapes = {
        square: [1200, 1200],
        landscape: [1200, 900],
        portrait: [900, 1200],
        wide: [1600, 900],
        story: [900, 1600]
    };

    let photos = [];

    function setStatus(message, isError = false) {
        status.textContent = message;
        status.classList.toggle('is-error', isError);
    }

    browseBtn.addEventListener('click', function (event) {
        event.stopPropagation();
        input.click();
    });

    addMoreBtn.addEventListener('click', () => input.click());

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
        addFiles(Array.from(event.dataTransfer.files || []));
    });

    input.addEventListener('change', function () {
        addFiles(Array.from(this.files || []));
        this.value = '';
    });

    function addFiles(files) {
        let added = 0;

        for (const file of files) {
            if (photos.length >= MAX_FILES) {
                setStatus('You can upload a maximum of 9 photos.', true);
                break;
            }

            if (!ALLOWED_TYPES.includes(file.type)) {
                setStatus(file.name + ': unsupported image format.', true);
                continue;
            }

            if (file.size > MAX_FILE_SIZE) {
                setStatus(file.name + ': file exceeds 10 MB.', true);
                continue;
            }

            const url = URL.createObjectURL(file);
            const image = new Image();

            image.onload = function () {
                if (image.naturalWidth * image.naturalHeight > MAX_PIXELS) {
                    URL.revokeObjectURL(url);
                    setStatus(file.name + ': image exceeds 40 megapixels.', true);
                    return;
                }

                photos.push({
                    id: (window.crypto && crypto.randomUUID)
                        ? crypto.randomUUID()
                        : Date.now() + '-' + Math.random(),
                    file,
                    image,
                    url
                });

                added++;
                updateWorkspace();
                renderCollage();

                if (added > 0) {
                    setStatus(added + ' photo(s) added.');
                }
            };

            image.onerror = function () {
                URL.revokeObjectURL(url);
                setStatus('Unable to load ' + file.name + '.', true);
            };

            image.src = url;
        }
    }

    function updateWorkspace() {
        const hasPhotos = photos.length > 0;

        uploadArea.hidden = hasPhotos;
        workspace.hidden = !hasPhotos;

        renderPhotoList();
    }

    function renderPhotoList() {
        photoList.innerHTML = '';

        photos.forEach((photo, index) => {
            const item = document.createElement('div');
            item.className = 'collage-photo-item';

            const thumbnail = document.createElement('img');
            thumbnail.src = photo.url;
            thumbnail.alt = photo.file.name;

            const details = document.createElement('div');
            details.className = 'collage-photo-details';

            const name = document.createElement('strong');
            name.textContent = photo.file.name;

            const number = document.createElement('small');
            number.textContent = 'Photo ' + (index + 1);

            details.append(name, number);

            const controls = document.createElement('div');
            controls.className = 'collage-photo-controls';

            const up = createButton('↑', 'Move photo up', () => movePhoto(index, -1));
            const down = createButton('↓', 'Move photo down', () => movePhoto(index, 1));
            const remove = createButton('×', 'Remove photo', () => removePhoto(index));

            up.disabled = index === 0;
            down.disabled = index === photos.length - 1;

            controls.append(up, down, remove);
            item.append(thumbnail, details, controls);
            photoList.appendChild(item);
        });
    }

    function createButton(label, title, callback) {
        const button = document.createElement('button');
        button.type = 'button';
        button.textContent = label;
        button.title = title;
        button.setAttribute('aria-label', title);
        button.addEventListener('click', callback);
        return button;
    }

    function movePhoto(index, direction) {
        const nextIndex = index + direction;

        if (nextIndex < 0 || nextIndex >= photos.length) return;

        [photos[index], photos[nextIndex]] =
            [photos[nextIndex], photos[index]];

        renderPhotoList();
        renderCollage();
    }

    function removePhoto(index) {
        URL.revokeObjectURL(photos[index].url);
        photos.splice(index, 1);

        updateWorkspace();
        renderCollage();
        setStatus('Photo removed.');
    }

    function getGrid(count) {
        if (count <= 2) return { columns: 2, rows: 1 };
        if (count <= 4) return { columns: 2, rows: 2 };
        if (count <= 6) return { columns: 3, rows: 2 };

        return { columns: 3, rows: 3 };
    }

    function drawRoundedImage(image, x, y, width, height, cornerRadius) {
        const r = Math.min(cornerRadius, width / 2, height / 2);

        ctx.save();
        ctx.beginPath();
        ctx.moveTo(x + r, y);
        ctx.lineTo(x + width - r, y);
        ctx.quadraticCurveTo(x + width, y, x + width, y + r);
        ctx.lineTo(x + width, y + height - r);
        ctx.quadraticCurveTo(
            x + width, y + height, x + width - r, y + height
        );
        ctx.lineTo(x + r, y + height);
        ctx.quadraticCurveTo(x, y + height, x, y + height - r);
        ctx.lineTo(x, y + r);
        ctx.quadraticCurveTo(x, y, x + r, y);
        ctx.closePath();
        ctx.clip();

        // Cover the cell while preserving the image's aspect ratio.
        const scale = Math.max(
            width / image.naturalWidth,
            height / image.naturalHeight
        );

        const sourceWidth = width / scale;
        const sourceHeight = height / scale;

        const sourceX = (image.naturalWidth - sourceWidth) / 2;
        const sourceY = (image.naturalHeight - sourceHeight) / 2;

        ctx.drawImage(
            image,
            sourceX,
            sourceY,
            sourceWidth,
            sourceHeight,
            x,
            y,
            width,
            height
        );

        ctx.restore();
    }

    function renderCollage() {
        if (!photos.length) return;

        const dimensions = canvasShapes[shape.value] || canvasShapes.square;
        const width = dimensions[0];
        const height = dimensions[1];

        canvas.width = width;
        canvas.height = height;

        ctx.clearRect(0, 0, width, height);
        ctx.fillStyle = background.value;
        ctx.fillRect(0, 0, width, height);

        const count = Number(layout.value);
        const grid = getGrid(count);

        const gap = Number(spacing.value);
        const cornerRadius = Number(radius.value);

        const cellWidth = (width - gap * (grid.columns + 1)) / grid.columns;
        const cellHeight = (height - gap * (grid.rows + 1)) / grid.rows;

        photos.slice(0, count).forEach((photo, index) => {
            const column = index % grid.columns;
            const row = Math.floor(index / grid.columns);

            const x = gap + column * (cellWidth + gap);
            const y = gap + row * (cellHeight + gap);

            drawRoundedImage(
                photo.image,
                x,
                y,
                cellWidth,
                cellHeight,
                cornerRadius
            );
        });

        setStatus('Collage preview updated.');
    }

    [
        layout,
        shape,
        background,
        spacing,
        radius
    ].forEach(control => {
        control.addEventListener('input', renderCollage);
        control.addEventListener('change', renderCollage);
    });

    spacing.addEventListener('input', function () {
        get('collageSpacingValue').textContent = this.value + ' px';
    });

    radius.addEventListener('input', function () {
        get('collageRadiusValue').textContent = this.value + ' px';
    });

    quality.addEventListener('input', function () {
        get('collageQualityValue').textContent = this.value + '%';
    });

    format.addEventListener('change', function () {
        get('collageQualityField').hidden = format.value === 'image/png';
    });

    clearBtn.addEventListener('click', function () {
        photos.forEach(photo => URL.revokeObjectURL(photo.url));

        photos = [];
        updateWorkspace();

        ctx.clearRect(0, 0, canvas.width, canvas.height);
        setStatus('All photos removed.');
    });

    downloadBtn.addEventListener('click', function () {
        if (!photos.length) {
            setStatus('Please upload at least one photo.', true);
            return;
        }

        const outputFormat = format.value;
        const outputQuality = Number(quality.value) / 100;

        downloadBtn.disabled = true;
        downloadBtn.textContent = 'Preparing Collage...';
        setStatus('Preparing your collage for download...');

        canvas.toBlob(function (blob) {
            downloadBtn.disabled = false;
            downloadBtn.textContent = 'Download Collage';

            if (!blob) {
                setStatus('Unable to export the collage. Try another format.', true);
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
            link.download = 'photo-collage.' + extensions[outputFormat];

            document.body.appendChild(link);
            link.click();
            link.remove();

            setTimeout(() => URL.revokeObjectURL(url), 1000);

            setStatus('Your photo collage has been downloaded.');
        }, outputFormat, outputQuality);
    });

    window.addEventListener('beforeunload', function () {
        photos.forEach(photo => URL.revokeObjectURL(photo.url));
    });
});
