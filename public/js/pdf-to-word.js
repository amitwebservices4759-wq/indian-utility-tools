document.addEventListener('DOMContentLoaded', function () {

    const input       = document.getElementById('pdfFile');
    const uploadArea  = document.getElementById('uploadArea');
    const selectedPdf = document.getElementById('selectedPdf');
    const fileName    = document.getElementById('pdfFileName');
    const fileSize    = document.getElementById('pdfFileSize');
    const removeBtn   = document.getElementById('removePdf');
    const form        = document.getElementById('pdfToWordForm');
    const submitBtn   = document.getElementById('convertSubmit');
    const processing  = document.getElementById('convertProcessing');
    const maxSize     = 20 * 1024 * 1024;

    function showFile(file) {
        if (!file) return;

        if (file.type !== 'application/pdf' && !file.name.toLowerCase().endsWith('.pdf')) {
            alert('Please select a valid PDF file.');
            input.value = '';
            return;
        }

        if (file.size > maxSize) {
            alert('Maximum file size allowed is 20 MB.');
            input.value = '';
            return;
        }

        fileName.textContent = file.name;
        fileSize.textContent = (file.size / (1024 * 1024)).toFixed(2) + ' MB';
        selectedPdf.hidden   = false;
        uploadArea.hidden    = true;
    }

    input.addEventListener('change', function () {
        showFile(this.files[0]);
    });

    removeBtn.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        input.value        = '';
        // Reset selected file information
        fileName.textContent = '';
        fileSize.textContent = '';
        selectedPdf.hidden = true;
        uploadArea.hidden  = false;
    });

    uploadArea.addEventListener('dragover', function (e) {
        e.preventDefault();
        uploadArea.classList.add('dragging');
    });

    uploadArea.addEventListener('dragleave', function () {
        uploadArea.classList.remove('dragging');
    });

    uploadArea.addEventListener('drop', function (e) {
        e.preventDefault();
        uploadArea.classList.remove('dragging');
        const file = e.dataTransfer.files[0];
        if (!file) return;
        const dt = new DataTransfer();
        dt.items.add(file);
        input.files = dt.files;
        showFile(file);
    });

    form.addEventListener('submit', function (e) {
        if (!input.files.length) {
            e.preventDefault();
            alert('Please select a PDF file.');
            return;
        }
        submitBtn.disabled    = true;
        submitBtn.textContent = 'Converting...';
        processing.hidden     = false;
    });

});
