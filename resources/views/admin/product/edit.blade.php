<form method="post" enctype="multipart/form-data">
    @csrf
    <!-- Form fields and content here -->

    <div class="modal-header">
        <h5 class="modal-title">Edit User</h5>
        <button type="button" class="close" onclick="hideEditModal()" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    
    
    
    
    
    <div class="modal-body">
      
        <div class="form-group">
            <label for="edit-category">Category</label>
            <select id="edit-category" name="category" class="form-control" required>
                <option value="" selected disabled>-- Select Category --</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" {{ $c->id == $data->category_id ? 'selected' : '' }}>
                        {{ $c->category_name }}
                    </option>
                @endforeach
            </select>
        </div>
        
      
      
        <div class="form-group">
            <label for="name">Product</label>
            <input type="text" id="product_name" name="product_name" value="{{ $data->product_name }}" class="form-control"
                required>
        </div>

       
        <div class="form-group">
            <label for="name">Discount Type</label>
            <select class="form-control" name="discount_type" required>
                <option value="" {{ $data->discount_type === null ? 'selected' : '' }}>-- Select Discount Type --</option>
                <option value="0" {{ $data->discount_type === 0 ? 'selected' : '' }}>Percentage</option>
                <option value="1" {{ $data->discount_type === 1 ? 'selected' : '' }}>Fixed</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="email">Price</label>
            <input type="text" id="price" name="price" class="form-control"
                value="{{ $data->price }}"required>
        </div>

        <div class="form-group">
            <label for="email">Description</label>
            <input type="text" id="desc_text" name="desc_text" class="form-control"
                value="{{ $data->desc_text }}"required>
        </div>
       
       
        <div class="form-group">
            <label for="password">Discount</label>
            <input type="text" id="discount" name="discount" value="{{ $data->discount }}" class="form-control"
                required>
        </div>


       {{-- <div class="form-group mt-2">
                        <label for="image">Product Images</label>
                        <input type="file" id="photos" name="photos[]" multiple class="form-control" value="{{ $data->image_name }}" required>
                    </div>
                    --}}
    
                    <div class="form-group mt-2">
    <label for="photos">Product Images</label>

    {{-- File input to add new images --}}
    <input type="file" id="photos" name="photos[]" multiple class="form-control">

    {{-- Show existing image names --}}
    @if(!empty($data->image) && is_array($data->image))
        <small class="d-block mt-1">Currently uploaded images:</small>
        <ul class="mb-0">
            @foreach($data->image as $img)
                <li>{{ $img }}</li>
            @endforeach
        </ul>
    @endif
</div>


       


    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="hideEditModal()" data-dismiss="modal">Cancel</button>



        <button type="button" data-target="{{ route('product.update-product', ['id' => $data->id]) }}"
            class="btn btn-primary" data-form="editForm" onclick="updateProduct(this)">Save</button>



    </div>
</form>
