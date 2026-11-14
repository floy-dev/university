const input = document.getElementById('Image');
const preview = document.getElementById('game-image-preview');
const status = document.getElementById('game-image-status');
const savedImageUrl = preview.getAttribute('src');
const savedStatus = status.textContent;
let selectedImageUrl = null;

function showSavedImage() {
    if (savedImageUrl == null) {
        preview.removeAttribute('src');
        preview.hidden = true;
    }
    else {
        preview.src = savedImageUrl;
        preview.hidden = false;
    }
}

function updatePreview() {
    if (selectedImageUrl != null) {
        URL.revokeObjectURL(selectedImageUrl);
        selectedImageUrl = null;
    }

    const file = input.files[0];
    if (file == null) {
        showSavedImage();
        status.textContent = savedStatus;
        return;
    }

    selectedImageUrl = URL.createObjectURL(file);
    preview.src = selectedImageUrl;
    preview.hidden = false;
    status.textContent = `выбран файл: ${file.name}`;
}

input.addEventListener('change', updatePreview);

updatePreview();
