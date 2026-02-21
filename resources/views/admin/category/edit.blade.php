<form method="post">
    @csrf
    <!-- Form fields and content here -->

    <div class="modal-header">
        <h5 class="modal-title">Edit Category</h5>
        <button type="button" class="close" onclick="hideEditModal()" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">
        <div class="form-group">
            <label for="name">Catorery_name</label>
            <input type="text" id="category_name" name="category_name" value="{{ $data->category_name }}" class="form-control"
                required>
        </div>
       
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="hideEditModal()" data-dismiss="modal">Cancel</button>



        <button type="button" data-target="{{ route('category.update-category', ['id' => $data->id]) }}"
            class="btn btn-primary" data-form="editForm" onclick="updateCategory(this)">Save</button>



    </div>
</form>
