<table id="productTable" class="table">
    <thead>
        <tr>
            <th>#</th>
            <th>Category Name</th>
            <th>Product Name</th>
            <th>Discount Type</th>
            <th>Price</th>
            {{-- <th>Description</th> --}}

            <th>Discount</th>
            <th>Status</th>
            <th>Images</th>

            <th>Action</th>
        </tr>
    </thead>

    <!-- product data will be populated dynamically using JavaScript -->
    <tbody class="table-border-bottom-0">

        @if (!$products->isEmpty())
        @foreach ($products as $key => $p)
        <tr>
            <td>{{ $key+1 }}</td>
            <td>{{ $p->category->category_name ?? 'NA' }}</td>

            <td>{{ $p->product_name ?? 'NA' }}</td>
            <td>
                @if ($p->discount_type == 0)
                <span class="badge rounded-pill bg-info">Percentage</span>
                @elseif ($p->discount_type == 1)
                <span class="badge rounded-pill bg-success">Fixed</span>
                @endif
            </td>

            <td>{{ $p->price ?? 'NA' }}</td>
            {{-- <td>{{ $p->desc_text ?? 'NA' }}</td> --}}

            <td>{{ $p->discount ?? 'NA' }}</td>
            <td>
                <div class="form-check form-switch">

                    <input type="checkbox" value="1"
                        data-target="{{route('product.status', ['id' => $p->id], ['status' => $p->status])}}"
                        id="status-toggle-{{ $p->id }}" class="form-check-input statusSwitch"
                        onchange="updateStatus(this)" data-category-id="{{ $p->id }}" {{ $p->status ? 'checked' : '' }}>

                    <label class="custom-control-label" for="status-toggle-{{ $p->id }}"></label>

                </div>
            </td>

            {{-- 🔥 IMAGES TD --}}
            <td>
                {{-- @if (!empty($p->image) && is_array($p->image))
                <div class="d-flex flex-wrap gap-2">
                    @foreach ($p->image as $img)

                    <img src="{{'http://localhost/trishula/storage/product_images/' . $img }}" width="45" height="45"
                        style="object-fit:cover;border-radius:6px;">
                    @endforeach
                </div>
                @else
                <span class="text-muted">No Image</span>
                @endif --}}

                 <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal"
                    data-bs-target="#viewImagesModal" data-images='@json($p->image)' data-product-id="{{ $p->id }}"
                    onclick="showImagesCarousel(this)">
                    View Images
                </button>
            </td>

            <td>
                <button type="button" onclick="editProduct(this)"
                    data-target="{{ route('product.edit', ['id' => $p->id]) }}" data-modal="edit-product-modal"
                    class="btn btn-primary editUserButton">Edit</button>

                <button type="button" data-action="{{ route('product.delete', ['id' => $p->id]) }}"
                    onclick="deleteProduct(this)" data-product-id="{{ $p->id }}" class="btn btn-danger">Delete</button>

                <!-- New View Images Button -->

               

            </td>
        </tr>
        @endforeach
        @else
        <tr>
            <td colspan="8">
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