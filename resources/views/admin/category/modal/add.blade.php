<!-- users/_add_modal.blade.php -->
<div class="modal" id="add-category-modal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form id="add-category-form"   method="post">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="add-category-modalLabel">Add Category</h5>
                    <button type="button" class="close" onclick="addModal.hide()" data-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">



                    <div class="form-group">
                        <label for="name">Category</label>
                        <input type="text" id="category_name" name="category_name" class="form-control" required>
                        {{-- <span class="error-message product_name"></span> --}}
                    </div>



                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="addModal.hide()"
                        data-dismiss="modal">Cancel</button>
                    <button type="button" data-target="{{ route('category.add') }}" class="btn btn-primary"
                        data-form="add-category-form" onclick="addCategory(this)">Add</button>
                </div>
            </form>
        </div>
    </div>
</div>
