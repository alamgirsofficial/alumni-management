<div class="modal animated zoomIn" id="delete-modal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center">
                <h3 class="mt-3 text-warning">Delete !</h3>
                <p class="mb-3">Once deleted, you can't get it back.</p>
                <input class="d-none" id="deleteID" />
            </div>
            <div class="modal-footer justify-content-end">
                <div>
                    <button type="button" id="delete-modal-close" class="btn bg-success mx-2" data-bs-dismiss="modal">Cancel</button>
                    <button onclick="blogDelete()" type="button" id="confirmDelete" class="btn bg-danger">Delete</button>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
    async function blogDelete() {
        try {
            let id = document.getElementById('deleteID').value;
            document.getElementById('delete-modal-close').click();

            let res = await axios.delete(`/blogs/${id}`);

            if (res.data.status === 'success') {
                successToast(res.data.message);
                await getBlogList();
            } else {
                errorToast("Failed to delete blog Post: " + res.data.message);
            }
        } catch (error) {
            console.error(error);
            errorToast("An error occurred while deleting the post");
        }
    }
</script>