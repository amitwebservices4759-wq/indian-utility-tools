
document.addEventListener('DOMContentLoaded', function () {
    const get = id => document.getElementById(id);

    const form = get('imagePdfForm');
    const input = get('imagePdfInput');
    const upload = get('imagePdfUpload');
    const workspace = get('imagePdfWorkspace');
    const browseBtn = get('imagePdfBrowseBtn');
    const addMoreBtn = get('imagePdfAddMoreBtn');
    const list = get('imagePdfList');
    const convertBtn = get('imagePdfConvertBtn');
    const clearBtn = get('imagePdfClearBtn');
    const status = get('imagePdfStatus');

    const MAX_FILES = 15;
    const MAX_SIZE = 10 * 1024 * 1024;
    const ALLOWED = ['image/jpeg', 'image/png', 'image/webp'];

    let selectedFiles = [];

    function setStatus(message, isError = false) {
        status.textContent = message;
        status.classList.toggle('is-error', isError);
    }

    browseBtn.addEventListener('click', () => input.click());
    addMoreBtn.addEventListener('click', () => input.click());

    input.addEventListener('change', function () {
        addFiles(Array.from(this.files || []));
        this.value = '';
    });

    function addFiles(files) {
        let added = 0;

        files.forEach(file => {
            if (!ALLOWED.includes(file.type)) {
                setStatus(file.name + ': unsupported file format.', true);
                return;
            }

            if (file.size > MAX_SIZE) {
                setStatus(file.name + ': file exceeds 10 MB.', true);
                return;
            }

            if (selectedFiles.length >= MAX_FILES) {
                setStatus('You can upload a maximum of 15 images.', true);
                return;
            }

            selectedFiles.push({
                id: (window.crypto && crypto.randomUUID)
                    ? crypto.randomUUID()
                    : Date.now() + '-' + Math.random(),
                file: file
            });

            added++;
        });

        renderFiles();

        if (added > 0) {
            setStatus(added + ' image(s) added successfully.');
        }
    }

    function formatSize(bytes) {
        if (bytes < 1024 * 1024) {
            return (bytes / 1024).toFixed(1) + ' KB';
        }

        return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    }

    function renderFiles() {
        list.innerHTML = '';

        workspace.hidden = selectedFiles.length === 0;
        upload.hidden = selectedFiles.length > 0;

        selectedFiles.forEach((item, index) => {
            const card = document.createElement('div');
            card.className = 'image-pdf-item';

            const preview = document.createElement('img');
            preview.className = 'image-pdf-thumb';
            preview.alt = item.file.name;
            preview.src = URL.createObjectURL(item.file);

            const details = document.createElement('div');
            details.className = 'image-pdf-details';

            const name = document.createElement('strong');
            name.textContent = item.file.name;

            const info = document.createElement('small');
            info.textContent = formatSize(item.file.size) +
                ' · PDF page ' + (index + 1);

            details.append(name, info);

            const controls = document.createElement('div');
            controls.className = 'image-pdf-item-controls';

            const up = createButton('↑', 'Move up', () => moveFile(index, -1));
            const down = createButton('↓', 'Move down', () => moveFile(index, 1));
            const remove = createButton('×', 'Remove image', () => removeFile(item.id));

            up.disabled = index === 0;
            down.disabled = index === selectedFiles.length - 1;

            controls.append(up, down, remove);
            card.append(preview, details, controls);
            list.appendChild(card);
        });

        // Revoke thumbnail URLs after the browser has loaded them.
        list.querySelectorAll('.image-pdf-thumb').forEach(img => {
            img.addEventListener('load', () => {
                const url = img.src;
                if (url.startsWith('blob:')) URL.revokeObjectURL(url);
            }, { once: true });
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

    function moveFile(index, direction) {
        const newIndex = index + direction;

        if (newIndex < 0 || newIndex >= selectedFiles.length) return;

        [selectedFiles[index], selectedFiles[newIndex]] =
            [selectedFiles[newIndex], selectedFiles[index]];

        renderFiles();
    }

    function removeFile(id) {
        selectedFiles = selectedFiles.filter(item => item.id !== id);
        renderFiles();
        setStatus('Image removed.');
    }

    clearBtn.addEventListener('click', function () {
        selectedFiles = [];
        renderFiles();
        setStatus('All images removed.');
    });

    form.addEventListener('submit', async function (event) {
        event.preventDefault();

        if (selectedFiles.length === 0) {
            setStatus('Please select at least one image.', true);
            return;
        }

        const formData = new FormData(form);

        // Append files in the selected order.
        selectedFiles.forEach(item => {
            formData.append('images[]', item.file, item.file.name);
        });

        convertBtn.disabled = true;
        convertBtn.textContent = 'Creating PDF...';
        setStatus('Uploading images and creating your PDF. Please wait.');

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) {
                let message = 'Unable to create PDF. Please try again.';

                try {
                    const data = await response.json();

                    if (data.errors) {
                        message = Object.values(data.errors).flat().join(' ');
                    } else if (data.message) {
                        message = data.message;
                    }
                } catch (error) {
                    // Keep the default message for non-JSON responses.
                }

                throw new Error(message);
            }

            const blob = await response.blob();

            if (!blob.size) {
                throw new Error('The generated PDF is empty. Please try again.');
            }

            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');

            link.href = url;
            link.download = 'images-to-pdf.pdf';

            document.body.appendChild(link);
            link.click();
            link.remove();

            setTimeout(() => URL.revokeObjectURL(url), 1500);

            setStatus('Your PDF has been created and downloaded.');

        } catch (error) {
            setStatus(error.message || 'Something went wrong.', true);
        } finally {
            convertBtn.disabled = false;
            convertBtn.textContent = 'Convert to PDF';
        }
    });
});
