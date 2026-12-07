
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('protectPdfInput');
    const browse = document.getElementById('protectPdfBrowse');
    const dropArea = document.getElementById('protectPdfDropArea');
    const selectedArea = document.getElementById('protectPdfSelected');
    const fileName = document.getElementById('protectPdfFileName');
    const fileSize = document.getElementById('protectPdfFileSize');
    const removeBtn = document.getElementById('protectPdfRemove');
    const submitBtn = document.getElementById('protectPdfSubmit');
    const form = document.getElementById('protectPdfForm');
    const processing = document.getElementById('protectPdfProcessing');

    const password = document.getElementById('protectPassword');
    const confirmPassword = document.getElementById('protectPasswordConfirm');
    const passwordStatus = document.getElementById('protectPasswordStatus');
    const togglePassword = document.getElementById('toggleProtectPassword');

    const MAX_SIZE = 20 * 1024 * 1024;

    function updateSubmitButton() {
        submitBtn.disabled = !(
            input.files.length &&
            password.value.length >= 4 &&
            password.value === confirmPassword.value &&
            /^[A-Za-z0-9_.@-]+$/.test(password.value)
        );
    }

    function showFile(file) {
        if (!file) return;

        const isPdf = file.type === 'application/pdf' ||
            file.name.toLowerCase().endsWith('.pdf');

        if (!isPdf) {
            alert('Please select a PDF file.');
            input.value = '';
            return;
        }

        if (file.size > MAX_SIZE) {
            alert('PDF file must not exceed 20 MB.');
            input.value = '';
            return;
        }

        fileName.textContent = file.name;
        fileSize.textContent = (file.size / 1024 / 1024).toFixed(2) + ' MB';

        dropArea.hidden = true;
        selectedArea.hidden = false;

        updateSubmitButton();
    }

    browse.addEventListener('click', () => input.click());

    input.addEventListener('change', function () {
        showFile(input.files[0]);
    });

    removeBtn.addEventListener('click', function (event) {
        event.preventDefault();
        event.stopPropagation();

        input.value = '';
        selectedArea.hidden = true;
        dropArea.hidden = false;

        updateSubmitButton();
    });

    ['dragenter', 'dragover'].forEach(eventName => {
        dropArea.addEventListener(eventName, function (event) {
            event.preventDefault();
            dropArea.classList.add('dragging');
        });
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropArea.addEventListener(eventName, function (event) {
            event.preventDefault();
            dropArea.classList.remove('dragging');
        });
    });

    dropArea.addEventListener('drop', function (event) {
        const file = event.dataTransfer.files[0];

        if (!file) return;

        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(file);
        input.files = dataTransfer.files;

        showFile(file);
    });

    function checkPasswords() {
        if (!password.value && !confirmPassword.value) {
            passwordStatus.textContent = '';
        } else if (password.value.length < 4) {
            passwordStatus.textContent = 'Password must be at least 4 characters.';
        } else if (!/^[A-Za-z0-9_.@-]+$/.test(password.value)) {
            passwordStatus.textContent = 'Use only letters, numbers, _, ., @ or -.';
        } else if (password.value !== confirmPassword.value) {
            passwordStatus.textContent = 'Passwords do not match.';
        } else {
            passwordStatus.textContent = 'Passwords match.';
        }

        passwordStatus.classList.toggle(
            'success',
            password.value.length >= 4 &&
            password.value === confirmPassword.value &&
            /^[A-Za-z0-9_.@-]+$/.test(password.value)
        );

        updateSubmitButton();
    }

    function resetProcessingState() {
        submitBtn.disabled = false;
        submitBtn.textContent = '🔒 Protect PDF';
        processing.hidden = true;

        updateSubmitButton();
    }

    password.addEventListener('input', checkPasswords);
    confirmPassword.addEventListener('input', checkPasswords);

    togglePassword.addEventListener('click', function () {
        const show = password.type === 'password';

        password.type = show ? 'text' : 'password';
        confirmPassword.type = show ? 'text' : 'password';
        togglePassword.textContent = show ? 'Hide' : 'Show';
    });

    form.addEventListener('submit', function (event) {
        if (!input.files.length ||
            password.value !== confirmPassword.value ||
            password.value.length < 4 ||
            !/^[A-Za-z0-9_.@-]+$/.test(password.value)) {
            event.preventDefault();
            checkPasswords();
            return;
        }

        submitBtn.disabled = true;
        submitBtn.textContent = 'Protecting PDF...';
        processing.hidden = false;
    });

    // Reset when the browser tab becomes active again.
    window.addEventListener('focus', resetProcessingState);

    document.addEventListener('visibilitychange', function () {
        if (!document.hidden) {
            resetProcessingState();
        }
    });

    // Fallback reset after 60 seconds.
    setTimeout(resetProcessingState, 60000);
});
