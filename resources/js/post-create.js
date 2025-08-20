console.log("✅ post-create.js loaded");

function validateAndShowConfirmModal() {
    document.getElementById('title-error').classList.add('hidden');
    document.getElementById('content-error').classList.add('hidden');
    document.getElementById('category_id-error').classList.add('hidden');
    document.getElementById('image-error').classList.add('hidden');

    let isValid = true;

    const title = document.getElementById('title').value.trim();
    const content = document.getElementById('content').value.trim();
    const categoryId = document.getElementById('category_id').value;
    const image = document.getElementById('image').files[0];

    if (!title) {
        document.getElementById('title-error').textContent = 'The title field is required.';
        document.getElementById('title-error').classList.remove('hidden');
        isValid = false;
    } else if (title.length > 255) {
        document.getElementById('title-error').textContent = 'The title must not exceed 255 characters.';
        document.getElementById('title-error').classList.remove('hidden');
        isValid = false;
    }

    if (!content) {
        document.getElementById('content-error').textContent = 'The content field is required.';
        document.getElementById('content-error').classList.remove('hidden');
        isValid = false;
    }

    if (!categoryId) {
        document.getElementById('category_id-error').textContent = 'The category field is required.';
        document.getElementById('category_id-error').classList.remove('hidden');
        isValid = false;
    }

    if (image) {
        const validImageTypes = ['image/jpeg', 'image/jpg', 'image/png','image/avif','image/webp'];
        if (!validImageTypes.includes(image.type)) {
            document.getElementById('image-error').textContent = 'The image must be a file of type: jpg, jpeg, png,aif,webp.';
            document.getElementById('image-error').classList.remove('hidden');
            isValid = false;
        } else if (image.size > 2048 * 1024) {
            document.getElementById('image-error').textContent = 'The image must not be larger than 2MB.';
            document.getElementById('image-error').classList.remove('hidden');
            isValid = false;
        }
    }

    if (isValid) {
        document.getElementById('confirmModal').classList.remove('hidden');
    }
}

function hideConfirmModal() {
    document.getElementById('confirmModal').classList.add('hidden');
}

function submitForm(event) {
    event.preventDefault(); // stop real form submission

    document.getElementById("confirmModal").classList.add("hidden");
    document.getElementById("successModalFrontend").classList.remove("hidden");

    setTimeout(() => {
        document.getElementById("createPostForm").submit();
    }, 1500);
}



function hideSuccessModal() {
    document.getElementById("successModalFrontend").classList.add("hidden");
}

document.addEventListener("DOMContentLoaded", () => {
    document.getElementById("createBtn").addEventListener("click", validateAndShowConfirmModal);
    document.getElementById("cancelBtn").addEventListener("click", hideConfirmModal);
document.getElementById("confirmBtn").addEventListener("click", (e) => submitForm(e));
    document.getElementById("successOkBtn")?.addEventListener("click", hideSuccessModal);
});

document.addEventListener("DOMContentLoaded", () => {
    const imageInput = document.getElementById("image");
    const imagePreview = document.getElementById("imagePreview");
    const imagePreviewContainer = document.getElementById("imagePreviewContainer");

    if (imageInput) {
        imageInput.addEventListener("change", function () {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    imagePreview.src = e.target.result;
                    imagePreviewContainer.classList.remove("hidden");
                };
                reader.readAsDataURL(file);
            } else {
                imagePreview.src = "";
                imagePreviewContainer.classList.add("hidden");
            }
        });
    }
});
