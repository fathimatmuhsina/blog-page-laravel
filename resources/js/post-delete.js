let postIdToDelete = null;

window.openDeleteConfirmModal = function (postId) {
    postIdToDelete = postId;
    const modal = document.getElementById('deleteConfirmModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
};

window.closeDeleteConfirmModal = function () {
    const modal = document.getElementById('deleteConfirmModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
};

window.confirmDelete = function () {
    if (postIdToDelete) {
        document.getElementById('delete-form-' + postIdToDelete).submit();
    }
};

window.closeSuccessModal = function () {
    const modal = document.getElementById('successModal');
    if (modal) {
        modal.style.display = 'none';
    }
};
