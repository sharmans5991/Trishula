@extends('admin.layouts.app')
@section('content')

<div class="container-fluid mt-3">


 <div class="container-xxl flex-grow-1 container-p-y">
     <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"></span>Category List</h4>
        
    <div class="nav-align-top mb-4">
         <ul class="nav nav-pills mb-3 nav-fill" role="tablist">
        
         <li class="nav-item">
  <button id="addUserButton" onclick="addModal.show()" class="nav-link active" role="tab"
 data-bs-toggle="tab">
    <i class="tf-icons bx bx-data"></i> Add
    <span class="badge rounded-pill badge-center h-px-20 w-px-20 bg-danger">+</span>
    </button>
                        </li>
                       
                        <li class="nav-item">
        
                            <input type="search" class="nav-link" placeholder="Search Category..." role="tab"
                                data-bs-toggle="tab" oninput="refreshContent(this)" id="search-category"
                                onkeydown="return /[a-z,0-9* ]/i.test(event.key)" />
        
                        </li>
                    </ul>
        
                </div>
        
        
        
                <!-- Basic Bootstrap Table -->
                <div class="card">
        
                    
        
                    <div class="table-responsive text-nowrap" id="content-block-main">
                        @include('admin.category.list', ['category' => $category])
                    </div>
                </div>
        
        
                <!--/ Basic Bootstrap Table -->
            </div>

</div>
        
            @include('admin.category.modal.edit')
            @include('admin.category.modal.add') 

        @endsection

               

        @push('footer')
        {{-- <script src="{{ asset('public/profileform/assets/js/validation.js') }}"></script> --}}

        {{-- <script>$(document).ready(function () {
            // Attach event handler when the document is ready
            $("#selector").change(function () {
                const selectedValue = $(this).val();
                const rows = $(".category-row");
        
                rows.each(function () {
                    const status = $(this).data("status");
        
                    if ((selectedValue === "1" && status === 1) ||
                        (selectedValue === "0" && status === 0)) {
                        $(this).removeClass("hidden");
                    } else {
                        $(this).addClass("hidden");
                    }
                });
            });
        
            // Trigger the change event initially to apply the filter
            $("#selector").trigger("change");
        });
        </script> --}}

        
        <script>
            const r = "{{ route('category.list') }}";
    
    
    
            
            const addModal = $('#add-category-modal');
            
    
    
    
    
            function showPopup(t) {
                t.removeClass('hidden');
            }
    
            function hidePopup(t) {
                t.addClass('hidden');
            }
    
    
            function genQuery() {
                var q = '';
                svalue = $("input#search-category").val();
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

         function addCategory(e)
        {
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
            $('#edit-category-modal').hide();
        }


        /**
         * Edit a target content
         *
         * @param dom e Target element
         * @param bool t True if modal else false
         */

        function editCategory(e, t = true) {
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

        function updateCategory(e) {
            const editModal = $('#edit-category-modal');


            const form = $(e).closest('form');
            const action = $(e).data('target');

            $.ajax({
                url: action,
                type: 'POST',
                data: form.serialize(), // Serialize the form data
                dataType: 'json',


                success: function(response) {
                    if (response.status = true) {
                        form.trigger('reset');
                        //editModal.hide();
                        hideEditModal();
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

        function deleteCategory(e) {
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
        


    
        </script>
@endpush
    