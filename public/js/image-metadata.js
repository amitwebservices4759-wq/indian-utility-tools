
document.addEventListener('DOMContentLoaded', function () {
    const get = id => document.getElementById(id);

    const input = get('metadataImageInput');
    const uploadArea = get('metadataUploadArea');
    const browseBtn = get('metadataBrowseBtn');
    const workspace = get('metadataWorkspace');

    const preview = get('metadataPreview');
    const basicContainer = get('metadataBasic');
    const exifContainer = get('metadataExif');
    const gpsContainer = get('metadataGps');

    const gpsSection = get('metadataGpsSection');
    const noExif = get('metadataNoExif');

    const copyBtn = get('metadataCopyBtn');
    const downloadBtn = get('metadataDownloadBtn');
    const chooseAnotherBtn = get('metadataChooseAnother');
    const status = get('metadataStatus');

    const MAX_FILE_SIZE = 10 * 1024 * 1024;
    const ALLOWED_TYPES = [
        'image/jpeg',
        'image/png',
        'image/webp'
    ];

    let objectUrl = null;
    let currentMetadata = null;

    const TAGS = {
        0x010F: 'Camera Make',
        0x0110: 'Camera Model',
        0x0112: 'Orientation',
        0x0131: 'Software',
        0x0132: 'Date Modified',
        0x8298: 'Copyright',
        0x829A: 'Exposure Time',
        0x829D: 'F-Number',
        0x8769: 'EXIF IFD Pointer',
        0x8827: 'ISO Speed',
        0x9003: 'Date Taken',
        0x9004: 'Date Digitized',
        0x9201: 'Shutter Speed',
        0x9202: 'Aperture',
        0x9204: 'Exposure Bias',
        0x9207: 'Metering Mode',
        0x9209: 'Flash',
        0x920A: 'Focal Length',
        0xA002: 'Image Width',
        0xA003: 'Image Height',
        0xA434: 'Lens Model'
    };

    const GPS_TAGS = {
        0x0001: 'GPS Latitude Reference',
        0x0002: 'GPS Latitude',
        0x0003: 'GPS Longitude Reference',
        0x0004: 'GPS Longitude',
        0x0005: 'GPS Altitude Reference',
        0x0006: 'GPS Altitude',
        0x0007: 'GPS Time',
        0x001D: 'GPS Date'
    };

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

    function formatSize(bytes) {
        if (bytes < 1024) return bytes + ' Bytes';
        if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(2) + ' KB';
        return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    }

    function formatDate(timestamp) {
        if (!timestamp) return 'Not available';

        return new Date(timestamp).toLocaleString();
    }

    function loadImage(file) {
        if (!ALLOWED_TYPES.includes(file.type)) {
            alert('Please upload a JPG, PNG or WebP image.');
            return;
        }

        if (file.size > MAX_FILE_SIZE) {
            alert('Image size must be less than 10 MB.');
            return;
        }

        const newUrl = URL.createObjectURL(file);
        const image = new Image();

        image.onload = async function () {
            if (objectUrl) URL.revokeObjectURL(objectUrl);

            objectUrl = newUrl;
            preview.src = objectUrl;

            workspace.hidden = false;
            uploadArea.hidden = true;

            get('metadataFileName').textContent = file.name;
            get('metadataFileSummary').textContent =
                image.naturalWidth + ' × ' + image.naturalHeight + ' pixels';

            setStatus('Reading image metadata...');

            const metadata = {
                fileName: file.name,
                fileSize: formatSize(file.size),
                fileSizeBytes: file.size,
                fileType: file.type || 'Unknown',
                extension: file.name.includes('.')
                    ? file.name.split('.').pop().toUpperCase()
                    : 'Unknown',
                width: image.naturalWidth,
                height: image.naturalHeight,
                aspectRatio: getAspectRatio(image.naturalWidth, image.naturalHeight),
                lastModified: formatDate(file.lastModified),
                exif: {},
                gps: {}
            };

            if (file.type === 'image/jpeg') {
                try {
                    const buffer = await file.arrayBuffer();
                    const parsed = parseExif(buffer);

                    metadata.exif = parsed.exif;
                    metadata.gps = parsed.gps;
                } catch (error) {
                    console.error('EXIF parsing error:', error);
                }
            }

            currentMetadata = metadata;

            renderBasic(metadata);
            renderExif(metadata.exif);
            renderGps(metadata.gps);

            setStatus('Image metadata loaded successfully.');
        };

        image.onerror = function () {
            URL.revokeObjectURL(newUrl);
            alert('Unable to read this image. Please try another file.');
        };

        image.src = newUrl;
    }

    function getAspectRatio(width, height) {
        function gcd(a, b) {
            return b === 0 ? a : gcd(b, a % b);
        }

        const divisor = gcd(width, height);
        return (width / divisor) + ':' + (height / divisor);
    }

    function addRow(container, label, value) {
        if (value === undefined || value === null || value === '') return;

        const row = document.createElement('div');
        row.className = 'metadata-row';

        const name = document.createElement('span');
        name.className = 'metadata-label';
        name.textContent = label;

        const result = document.createElement('strong');
        result.className = 'metadata-value';
        result.textContent = String(value);

        row.append(name, result);
        container.appendChild(row);
    }

    function renderBasic(data) {
        basicContainer.innerHTML = '';

        addRow(basicContainer, 'File Name', data.fileName);
        addRow(basicContainer, 'File Size', data.fileSize);
        addRow(basicContainer, 'File Size (Bytes)', data.fileSizeBytes);
        addRow(basicContainer, 'File Format', data.extension);
        addRow(basicContainer, 'MIME Type', data.fileType);
        addRow(basicContainer, 'Image Width', data.width + ' px');
        addRow(basicContainer, 'Image Height', data.height + ' px');
        addRow(basicContainer, 'Dimensions', data.width + ' × ' + data.height);
        addRow(basicContainer, 'Aspect Ratio', data.aspectRatio);
        addRow(basicContainer, 'Last Modified', data.lastModified);
    }

    function renderExif(exif) {
        exifContainer.innerHTML = '';

        const entries = Object.entries(exif);

        noExif.hidden = entries.length > 0;

        entries.forEach(([label, value]) => {
            addRow(exifContainer, label, value);
        });
    }

    function renderGps(gps) {
        gpsContainer.innerHTML = '';

        const entries = Object.entries(gps);

        gpsSection.hidden = entries.length === 0;

        entries.forEach(([label, value]) => {
            addRow(gpsContainer, label, value);
        });
    }

    function parseExif(buffer) {
        const view = new DataView(buffer);
        const exif = {};
        const gps = {};

        if (view.byteLength < 4 ||
            view.getUint16(0, false) !== 0xFFD8) {
            return { exif, gps };
        }

        let offset = 2;
        let tiffStart = -1;
        let littleEndian = false;

        while (offset + 4 <= view.byteLength) {
            if (view.getUint8(offset) !== 0xFF) break;

            const marker = view.getUint8(offset + 1);
            offset += 2;

            if (marker === 0xD9 || marker === 0xDA) break;

            const segmentLength = view.getUint16(offset, false);

            if (segmentLength < 2 || offset + segmentLength > view.byteLength) break;

            if (marker === 0xE1) {
                const exifHeader =
                    view.getUint8(offset + 2) === 0x45 &&
                    view.getUint8(offset + 3) === 0x78 &&
                    view.getUint8(offset + 4) === 0x69 &&
                    view.getUint8(offset + 5) === 0x66 &&
                    view.getUint8(offset + 6) === 0 &&
                    view.getUint8(offset + 7) === 0;

                if (exifHeader) {
                    tiffStart = offset + 8;
                    break;
                }
            }

            offset += segmentLength;
        }

        if (tiffStart < 0 || tiffStart + 8 > view.byteLength) {
            return { exif, gps };
        }

        const byteOrder = view.getUint16(tiffStart, false);

        if (byteOrder === 0x4949) {
            littleEndian = true;
        } else if (byteOrder !== 0x4D4D) {
            return { exif, gps };
        }

        if (view.getUint16(tiffStart + 2, littleEndian) !== 42) {
            return { exif, gps };
        }

        const firstIfd = view.getUint32(tiffStart + 4, littleEndian);

        function readValue(entryOffset, type, count, valueOffset) {
            const typeSizes = {
                1: 1, 2: 1, 3: 2, 4: 4,
                5: 8, 7: 1, 9: 4, 10: 8
            };

            const size = typeSizes[type];

            if (!size || count > 10000) return null;

            const totalSize = size * count;

            const dataOffset = totalSize <= 4
                ? entryOffset + 8
                : tiffStart + valueOffset;

            if (dataOffset < 0 ||
                dataOffset + totalSize > view.byteLength) {
                return null;
            }

            if (type === 2) {
                let value = '';

                for (let i = 0; i < count; i++) {
                    const char = view.getUint8(dataOffset + i);
                    if (char === 0) break;
                    value += String.fromCharCode(char);
                }

                return value.trim();
            }

            function rationalAt(position, signed = false) {
                const numerator = signed
                    ? view.getInt32(position, littleEndian)
                    : view.getUint32(position, littleEndian);

                const denominator = view.getUint32(position + 4, littleEndian);

                return denominator ? numerator / denominator : null;
            }

            const values = [];

            for (let i = 0; i < count; i++) {
                const position = dataOffset + i * size;

                switch (type) {
                    case 1:
                    case 7:
                        values.push(view.getUint8(position));
                        break;
                    case 3:
                        values.push(view.getUint16(position, littleEndian));
                        break;
                    case 4:
                        values.push(view.getUint32(position, littleEndian));
                        break;
                    case 5:
                        values.push(rationalAt(position));
                        break;
                    case 9:
                        values.push(view.getInt32(position, littleEndian));
                        break;
                    case 10:
                        values.push(rationalAt(position, true));
                        break;
                }
            }

            return values.length === 1 ? values[0] : values;
        }

        function readIfd(relativeOffset, isGps = false) {
            const ifdOffset = tiffStart + relativeOffset;
            const target = isGps ? gps : exif;

            if (ifdOffset < tiffStart ||
                ifdOffset + 2 > view.byteLength) return null;

            const count = view.getUint16(ifdOffset, littleEndian);

            if (count > 500 ||
                ifdOffset + 2 + count * 12 > view.byteLength) return null;

            let exifIfdPointer = null;
            let gpsIfdPointer = null;

            for (let i = 0; i < count; i++) {
                const entryOffset = ifdOffset + 2 + i * 12;

                const tag = view.getUint16(entryOffset, littleEndian);
                const type = view.getUint16(entryOffset + 2, littleEndian);
                const valueCount = view.getUint32(entryOffset + 4, littleEndian);
                const valueOffset = view.getUint32(entryOffset + 8, littleEndian);

                const value = readValue(
                    entryOffset, type, valueCount, valueOffset
                );

                if (tag === 0x8769 && !isGps) {
                    exifIfdPointer = value;
                    continue;
                }

                if (tag === 0x8825 && !isGps) {
                    gpsIfdPointer = value;
                    continue;
                }

                const label = isGps
                    ? GPS_TAGS[tag]
                    : TAGS[tag];

                if (label && value !== null) {
                    target[label] = Array.isArray(value)
                        ? value.join(', ')
                        : value;
                }
            }

            return { exifIfdPointer, gpsIfdPointer };
        }

        const ifdResult = readIfd(firstIfd);

        if (ifdResult?.exifIfdPointer) {
            readIfd(ifdResult.exifIfdPointer);
        }

        if (ifdResult?.gpsIfdPointer) {
            readIfd(ifdResult.gpsIfdPointer, true);
        }

        return { exif, gps };
    }

    function parseGpsCoordinates(gps) {
        const lat = gps['GPS Latitude'];
        const latRef = gps['GPS Latitude Reference'];
        const lon = gps['GPS Longitude'];
        const lonRef = gps['GPS Longitude Reference'];

        if (!lat || !lon || !latRef || !lonRef) return null;

        function toDecimal(value, reference) {
            const parts = String(value).split(',').map(Number);

            if (parts.length !== 3 || parts.some(Number.isNaN)) return null;

            let decimal = parts[0] + parts[1] / 60 + parts[2] / 3600;

            if (reference === 'S' || reference === 'W') {
                decimal *= -1;
            }

            return decimal;
        }

        const latitude = toDecimal(lat, latRef);
        const longitude = toDecimal(lon, lonRef);

        if (latitude === null || longitude === null) return null;

        return {
            latitude: latitude.toFixed(6),
            longitude: longitude.toFixed(6)
        };
    }

    function renderGps(gps) {
        gpsContainer.innerHTML = '';

        const entries = Object.entries(gps);

        entries.forEach(([label, value]) => {
            addRow(gpsContainer, label, value);
        });

        const coordinates = parseGpsCoordinates(gps);

        if (coordinates) {
            addRow(
                gpsContainer,
                'GPS Coordinates',
                coordinates.latitude + ', ' + coordinates.longitude
            );
        }

        gpsSection.hidden = entries.length === 0;
    }

    function chooseAnotherImage() {
        if (objectUrl) URL.revokeObjectURL(objectUrl);

        objectUrl = null;
        currentMetadata = null;
        input.value = '';
        preview.removeAttribute('src');

        workspace.hidden = true;
        uploadArea.hidden = false;

        setStatus('');
    }

    chooseAnotherBtn.addEventListener('click', chooseAnotherImage);

    function exportMetadata() {
        if (!currentMetadata) return;

        const output = {
            ...currentMetadata,
            gpsCoordinates: parseGpsCoordinates(currentMetadata.gps)
        };

        const blob = new Blob(
            [JSON.stringify(output, null, 2)],
            { type: 'application/json' }
        );

        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');

        link.href = url;
        link.download = 'image-metadata.json';
        document.body.appendChild(link);
        link.click();
        link.remove();

        setTimeout(() => URL.revokeObjectURL(url), 1000);
    }

    downloadBtn.addEventListener('click', exportMetadata);

    copyBtn.addEventListener('click', async function () {
        if (!currentMetadata) return;

        const output = {
            ...currentMetadata,
            gpsCoordinates: parseGpsCoordinates(currentMetadata.gps)
        };

        try {
            await navigator.clipboard.writeText(
                JSON.stringify(output, null, 2)
            );

            setStatus('Metadata copied to clipboard.');
        } catch (error) {
            setStatus('Clipboard access is unavailable in this browser.', true);
        }
    });

    window.addEventListener('beforeunload', function () {
        if (objectUrl) URL.revokeObjectURL(objectUrl);
    });
});
