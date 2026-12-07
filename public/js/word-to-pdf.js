document.addEventListener('DOMContentLoaded', function () {

    const input       = document.getElementById('wordFile');
    const uploadArea  = document.getElementById('uploadArea');
    const selectedWord = document.getElementById('selectedWord');
    const fileName    = document.getElementById('wordFileName');
    const fileSize    = document.getElementById('wordFileSize');
    const removeBtn   = document.getElementById('removeWord');
    const form        = document.getElementById('wordToPdfForm');
    const submitBtn   = document.getElementById('convertSubmit');
    const processing  = document.getElementById('convertProcessing');
    const maxSize     = 20 * 1024 * 1024;

    const validExts   = ['doc', 'docx'];

    function showFile(file) {
        if (!file) return;

        const ext = file.name.split('.').pop().toLowerCase();
        if (!validExts.includes(ext)) {
            alert('Please select a valid DOC or DOCX file.');
            input.value = '';
            return;
        }

        if (file.size > maxSize) {
            alert('Maximum file size allowed is 20 MB.');
            input.value = '';
            return;
        }

        fileName.textContent  = file.name;
        fileSize.textContent  = (file.size / (1024 * 1024)).toFixed(2) + ' MB';
        selectedWord.hidden   = false;
        uploadArea.hidden     = true;
    }

    input.addEventListener('change', function () {
        showFile(this.files[0]);
    });

    removeBtn.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        input.value          = '';
        selectedWord.hidden  = true;
        uploadArea.hidden    = false;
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
            alert('Please select a Word document.');
            return;
        }
        submitBtn.disabled    = true;
        submitBtn.textContent = 'Converting...';
        processing.hidden     = false;
    });

});
