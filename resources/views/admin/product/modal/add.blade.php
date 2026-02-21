<!-- users/_add_modal.blade.php -->
<div class="modal" id="add-product-modal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form id="add-product-form" method="post" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="add-product-modalLabel">Add Product</h5>
                    <button type="button" class="close" onclick="addModal.hide()" data-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">


                    <div class="form-group">
                        <label for="name">Category</label>
                        <select id="category" name="category" class="form-control" required>
                            <option value="">-- Select Category --</option>
                            @foreach($categories as $c)
                                <option value="{{ $c->category_name }}">{{ $c->category_name }}</option>
                            @endforeach
                        </select>
                    </div>


                        <!-- MAIN CATEGORY -->
    {{-- <div class="form-group">
        <label>Category</label>
        <select id="category" name="category" class="form-control" required>
            <option value="">-- Select Category --</option>
            <option value="men">Men</option>
            <option value="women">Women</option>
            <option value="home">Home & Living</option>
            <option value="baby">Baby</option>
            <option value="accessories">Accessories</option>
        </select>
    </div> --}}



                        <!-- PRODUCT CATEGORY (DEPENDENT) -->
    <div class="form-group mt-2">
        <label>Product Category</label>
        <select id="product_category" name="product_category" class="form-control" required>
            <option value="">-- Select Product Category --</option>
        </select>
    </div>

                    <div class="form-group">
                        <label for="name">Product</label>
                        <input type="text" id="product_name" name="product_name" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="name">Discount Type</label>
                        <select class="form-control" name="discount_type" required>
                            <option value="" selected>-- Select Discount Type --</option>
                            <option value="0">Percentage</option>
                            <option value="1">Fixed</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Discount</label>
                        <input type="text" id="discount" name="discount" class="form-control" required
                    </div>

                    <div class="form-group mt-2">
                        <label for="email">Price</label>
                        <input type="text" id="price" name="price" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="name">Description</label>
                        <input type="text" id="desc_text" name="desc_text" class="form-control" required>
                    </div>

                    
                    <div class="form-group mt-2">
                        <label for="email">Product Images</label>
                        <input type="file" id="photos" name="photos[]" multiple class="form-control" required>
                    </div>
                   

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="addModal.hide()"
                        data-dismiss="modal">Cancel</button>
                    <button type="button" data-target="{{ route('product.add') }}" class="btn btn-primary"
                        data-form="add-product-form" onclick="addProduct(this)">Add</button>
                </div>
            </form>
        </div>
    </div>
</div>
