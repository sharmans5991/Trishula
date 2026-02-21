@extends('admin.layouts.app')
@section('content')


<div class="container-fluid mt-3">


 <div class="container-xxl flex-grow-1 container-p-y">
     <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"></span>Product List</h4>
        
    <div class="nav-align-top mb-4">
         <ul class="nav nav-pills mb-3 nav-fill" role="tablist">
        
         <li class="nav-item">
  <button id="addUserButton" onclick="addModal.show()" class="nav-link active" role="tab"
 data-bs-toggle="tab">
    <i class="tf-icons bx bx-data"></i> Add
    <span class="badge rounded-pill badge-center h-px-20 w-px-20 bg-danger">+</span>
    </button>
                        </li>
                       
                        {{-- <li class="nav-item">
        
                            <input type="search" class="nav-link" placeholder="Search Product..." role="tab"
                                data-bs-toggle="tab" oninput="refreshContent(this)" id="search-product"
                                onkeydown="return /[a-z,0-9* ]/i.test(event.key)" />
        
                        </li> --}}
                    </ul>
        
                </div>
        
        
        
                <!-- Basic Bootstrap Table -->
                <div class="card">
        
                    
        
                    <div class="table-responsive text-nowrap" id="content-block-main">
                        @include('admin.product.list', ['products' => $products])
                    </div>
                </div>
        
        
                <!--/ Basic Bootstrap Table -->
            </div>

</div>

<div class="modal fade" id="viewImagesModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Product Images</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="carouselContainer">
          <!-- Carousel injected by JS -->
        </div>
      </div>
    </div>
  </div>
</div>


        
            @include('admin.product.modal.edit')
            @include('admin.product.modal.add') 
            <style>
/* Make carousel controls black */
.carousel-control-prev-icon,
.carousel-control-next-icon {
    background-color: black;   /* Black background */
    border-radius: 50%;        /* Optional: make it circular */
    width: 40px;               /* Optional: size */
    height: 40px;
    background-size: 100%, 100%;
}

/* Optional: hover effect */
.carousel-control-prev-icon:hover,
.carousel-control-next-icon:hover {
    background-color: #333;
}
</style>


        @endsection

               

        @push('footer')
        {{-- <script src="{{ asset('profileform/assets/js/validation.js') }}"></script> --}}
 <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
const productCategories = {
    Men’s Style: [
        "T-Shirt",
        "Shirt",
        "Jeans",
        "Kurta",
        "Blazer"
    ],
    Women’s Fashion: [
        "Kurta Set",
        "Dress",
        "Saree",
        "Lehenga",
        "Top"
    ],
    Home & Living: [
        "Bedsheet",
        "Curtains",
        "Cushion Covers",
        "Wall Decor"
    ],
    Baby Essentials: [
        "Baby Dress",
        "Baby Blanket",
        "Toys",
        "Baby Care"
    ],
    Accessories: [
        "Bags",
        "Belts",
        "Jewellery",
        "Wallets"
    ]
};

document.getElementById('category').addEventListener('change', function () {
    const selectedCategory = this.value;
    const productSelect = document.getElementById('product_category');

    // Reset
    productSelect.innerHTML = '<option value="">-- Select Product Category --</option>';

    if (selectedCategory && productCategories[selectedCategory]) {
        productCategories[selectedCategory].forEach(item => {
            const option = document.createElement('option');
            option.value = item;
            option.textContent = item;
            productSelect.appendChild(option);
        });
    }
});
</script>



    <script>
$(document).ready(function() {
    $('#productTable').DataTable({
        "paging": true,        // Enable pagination
        "pageLength": 10,      // 10 rows per page
        "lengthChange": true,  // Show entries dropdown
        "searching": true,     // Enable search box
        "ordering": true,      // Enable column sorting
        "order": [[ 0, "asc" ]], // Default sort by first column
        "info": true,          // Show "Showing X of Y entries"
        "autoWidth": false,    // Disable auto width
        "columnDefs": [
            { "orderable": false, "targets": [7, 8] } // Disable sorting for Images & Action columns
        ]
    });
});
</script>


        <script>
            const r = "{{ route('product.list') }}";
    
    
            
            const addModal = $('#add-product-modal');
            
    
    
    
    
            function showPopup(t) {
                t.removeClass('hidden');
            }
    
            function hidePopup(t) {
                t.addClass('hidden');
            }
    
    
            function genQuery() {
                var q = '';
                svalue = $("input#search-product").val();
                if ($(svalue).val() !== '') {
                    q = '?search=' + svalue;
                }
                return q;
            }
    
            function refreshContent(c = '') {
                var t = r;
                var q = genQuery();
                console.log(q);
                if (c.length) {
                    t = c;
                }
                $.get(t + q, function(h) {
                        $('#content-block-main').html(h);
                    }, 'html')
                    .fail(err => {
                        console.table(err)
                    })
                    .always(() => {
                        console.log('refreshed')
                    });
            }

            function addProduct(e) {
                route = $(e).data('target');
                var form = $('form#' + $(e).data('form'));
                var route = $(e).data('target');

                var data = new FormData(form.get(0));

                $.ajax({
                    url: route,
                    type: "POST",
                    data: data,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        console.log(data);
                        if (response.status == true) {
                            form.trigger('reset');
                            refreshContent();
                            addModal.hide();
                        } else {
                            console.table(response.msg);
                        }
                    },
                    error: function(error) {
                        console.table(error);
                    }
                });
            }

            
            function hideEditModal() {
            $('#edit-product-modal').hide();
        }


        /**
         * Edit a target content
         *
         * @param dom e Target element
         * @param bool t True if modal else false
         */

        function editProduct(e, t = true) {
            const act = $(e).data('target');
            const md = $(e).data('modal');

            const editModal = $('#' + md);
            $.get(act, function(h) {
                    editModal.find('div.content-box').html(h);
                    editModal.show();
                }, 'html')
                .fail(err => {
                    console.table(err);
                    // editModal.hide();

                }).always(() => {
                    console.log('Completed')
                    //editModal.hide();

                });
        }

        // function updateProduct(e) {
        //     const form = $(e).closest('form');
        //     const action = $(e).data('target');

        //     const editModal = $('#edit-product-modal');
            
        //     $.ajax({
        //         url: action,
        //         type: 'POST',
        //         data: form.serialize(), // Serialize the form data
        //         dataType: 'json',


        //         success: function(response){
        //             if (response.status = true) {
        //                 form.trigger('reset');
        //                 editModal.hide();
        //                 refreshContent();
        //             } else {
        //                 console.table(response.msg);
        //             }
        //         },
        //         error: function(error) {
        //             console.table(error);
        //         }
        //     });
        // }

        function updateProduct(e) {
        const editForm = $(e).closest('form');

        const action = $(e).data('target');
        const editModal = $('#edit-product-modal');


    // Create FormData to handle file uploads
    var formData = new FormData(editForm[0]);

    $.ajax({
        url: action,
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        dataType: 'json',

        success: function(response) {
            if (response.status === true) {
                editForm.trigger('reset');
               editModal.hide();

                refreshContent();
            } else {
                console.table(response.msg);
            }
        },
        error: function(error) {
            console.table(error);
        }
    });
}



        function deleteProduct(e) {
            const action = $(e).data('action');
            console.log(action);

            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.get(action, function(response) {
                            // console.table(response);
                            console.log(response.msg);

                            if (response.status = true) {
                                refreshContent();
                                console.log(response.msg);

                                Swal.fire(
                                    'Deleted!',
                                    response.msg,
                                    'success'
                                )
                            }
                        }, 'html')
                        .fail(err => {
                            console.tsable(err);
                        }).always(() => {
                            console.log('Completed')
                        });
                }
            });
        }


        function updateStatus(t){
            var status = 0;
        
            if($(t).is(':checked')){
                status = 1;
            }
            const tr = $(t).data('target');
            
            if(tr.length > 0){
                

                $.get( tr + '/' + status, function(resp){
                    console.table(resp);
                    successAlert(resp.msg);
                    if(!resp.status){
                        $(t).attr('checked', (status == 1 ? false : true));
                    }
                }, 'json')
                .fail(err => {
                    console.table(err);
                    successAlert(resp.msg);
                    $(t).attr('checked', (status == 1 ? false : true))
                })
                .always(()=>{
                    console.log('Status updated');
                })

            }
        }

 function showImagesCarousel(button) {
    const container = document.getElementById('carouselContainer');
    container.innerHTML = ''; // clear previous carousel

    const productId = button.getAttribute('data-product-id');
    const images = JSON.parse(button.getAttribute('data-images') || '[]');

    if (images.length === 0) {
        container.innerHTML = '<p>No images found.</p>';
        return;
    }

    // Unique carousel ID per product
    const carouselId = 'productImagesCarousel_' + productId;

    let carouselInner = '';
    images.forEach((img, index) => {
        carouselInner += `
            <div class="carousel-item ${index === 0 ? 'active' : ''}">
                <img src="http://localhost/trishula/storage/product_images/${img}" class="d-block w-100" style="max-height:500px; object-fit:contain;">
            </div>
        `;
    });

    container.innerHTML = `
        <div id="${carouselId}" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                ${carouselInner}
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#${carouselId}" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#${carouselId}" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    `;
}

        </script>

        

@endpush
    