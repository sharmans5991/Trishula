<table id="productTable" class="table">
    <thead>
        <tr>
            <th>#</th>
            <th>Category Name</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>

    <!-- product data will be populated dynamically using JavaScript -->
    <tbody class="table-border-bottom-0">
    
        @if (!$category->isEmpty())
            @foreach ($category as $key => $c)
            <tr class="category-row" data-status="{{ $c->status }}">

                    <td>{{ $key+1 }}</td>
                    <td>{{ $c->category_name ?? 'NA' }}</td>
                    
                    <td>
                        <div class="form-check form-switch">
                            
                            <input type="checkbox" 
                                   value="1"  
                                   data-target= "{{route('category.status', ['id' => $c->id], ['status' => $c->status])}}"
                                  id="status-toggle-{{ $c->id }}" 
                                  class="form-check-input statusSwitch" 
                                  onchange="updateStatus(this)" 
                                  data-category-id="{{ $c->id }}" {{ $c->status ? 'checked' : '' }}>

                            
                            <label class="custom-control-label" for="status-toggle-{{ $c->id }}"></label>

                        </div>
                    </td>




                    
                    <td>
                        <button type="button" onclick="editCategory(this)"
                            data-target="{{ route('category.edit', ['id' => $c->id]) }}"
                            data-modal="edit-category-modal" class="btn btn-primary editUserButton">Edit</button>


{{--                         
                            <button type="button" data-action="{{ route('vendor.category.delete', ['id' => $c->id]) }}"
                                onclick="deleteCategory(this)" data-category-id="{{ $c->id }}"
                                class="btn btn-danger">Delete</button>  --}}

                    </td>
                </tr>
            @endforeach
        @else
            <tr>
                <td colspan="6">
                    <div class="alert alert-danger text-center" role="alert">
                        Sorry! Data Not Found
                    </div>
                </td>
            </tr>
        @endif
    </tbody>

</table>
@if (Session::has('success'))
    <div class="alert alert-success mt-2" role="alert">
        {{ session('success') }}
    </div>
@endif
