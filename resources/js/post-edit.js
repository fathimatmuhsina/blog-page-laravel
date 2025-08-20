console.log("✅ post-edit.js loaded");

document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("postForm");
    const openConfirmBtn = document.getElementById("openConfirmBtn");
    const confirmModal = document.getElementById("confirmModal");
    const successModal = document.getElementById("successModalFrontend");
    const confirmBtn = document.getElementById("confirmBtn");
    const cancelBtn = document.getElementById("cancelBtn");

    // Validation
    function validateForm() {
        let isValid = true;

        const title = document.getElementById("title").value.trim();
        const content = document.getElementById("content").value.trim();
        const category = document.getElementById("category_id").value;

        // Reset errors
        document.getElementById("title-error").textContent = "";
        document.getElementById("content-error").textContent = "";
        document.getElementById("category-error").textContent = "";
        document.getElementById("image-error").textContent = "";

        if (!title) {
            document.getElementById("title-error").textContent = "Title is required.";
            isValid = false;
        }

        if (!content) {
            document.getElementById("content-error").textContent = "Content is required.";
            isValid = false;
        }

        if (!category) {
            document.getElementById("category-error").textContent = "Category is required.";
            isValid = false;
        }

        const image = document.getElementById("image").files[0];
        if (image) {
            const validTypes = ["image/jpeg", "image/jpg", "image/png",'image/avif','image/webp'];
            if (!validTypes.includes(image.type)) {
                document.getElementById("image-error").textContent = "Allowed types: jpg, jpeg, png,avif,webp.";
                isValid = false;
            } else if (image.size > 2048 * 1024) {
                document.getElementById("image-error").textContent = "Max size: 2MB.";
                isValid = false;
            }
        }

        return isValid;
    }

    // Open confirm modal
    openConfirmBtn.addEventListener("click", (e) => {
        e.preventDefault();
        if (validateForm()) {
            confirmModal.classList.remove("hidden");
        }
    });

    // Cancel confirm modal
    cancelBtn.addEventListener("click", () => {
        confirmModal.classList.add("hidden");
    });

    // Confirm update
    confirmBtn.addEventListener("click", (e) => {
        e.preventDefault();
        confirmModal.classList.add("hidden");
        successModal.classList.remove("hidden");

        // Delay before real submit
        setTimeout(() => {
            form.submit();
        }, 1500);
    });
});

document.addEventListener("DOMContentLoaded", () => {
    const imageInput = document.getElementById("image");
    const imagePreview = document.getElementById("imagePreview");
    const currentImage = document.getElementById("currentImage");

    if (imageInput) {
        imageInput.addEventListener("change", (event) => {
            const file = event.target.files[0];

            if (file) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    imagePreview.src = e.target.result;
                    imagePreview.classList.remove("hidden");

                    // Hide the old image if a new one is chosen
                    if (currentImage) {
                        currentImage.classList.add("hidden");
                    }
                };
                reader.readAsDataURL(file);
            } else {
                imagePreview.classList.add("hidden");
                if (currentImage) {
                    currentImage.classList.remove("hidden");
                }
            }
        });
    }
});
