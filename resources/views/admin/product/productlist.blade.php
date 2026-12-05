@include('admin.header')

<div class="row">
   <div class="col-lg-12 ">
      <div class="card ">
         <div class="card-header" style="width: 100%; display: block;">
             <div class="row" style="align-items: center;">
                 <div class="col-md-6 col-sm-12">
                      <h4 class="card-title">Product List</h4>
                 </div>
                <div class="col-md-6 col-sm-12" style="text-align:right;">
                       <button type="button" class="btn btn-primary addproduct-btn" data-route="{{ route('admin.product.addProduct') }}" >Add Product</button>
                 </div>
             </div>
           
          
         </div>
         
         <div class="card-body p-4">
            <div class="table-responsive">
                <table datatable id="" class="table border table-striped table-bordered display text-nowrap">
                   <thead>
                      <tr>
                         <th>#</th>
                         <th>NAME</th>
                         <th>DESCREPTION</th>
                         <th>PRICE</th>
                         <th>IMAGE</th>
                         <th>Action</th>
                      </tr>
                   </thead>
                   @php
                   $i=0
                   @endphp
                   <tbody>
                      @foreach($product as $data)
                      <tr>
                         <td>{{++$i}}</td>
                         <td>{{$data->name}}</td>
                                
                            @php
                            // Split the description into words
                            $words = explode(' ', $data->description);
                            $wordCount = count($words);
                            $output = '';
                            
                            for ($i = 0; $i < $wordCount; $i += 5) {
                            
                                $chunk = array_slice($words, $i, 5);
                                // Append the chunk to the output
                                $output .= implode(' ', $chunk) . ' ';
                                
                                // Add a <br> tag after each chunk except the last one
                                if ($i + 5 < $wordCount) {
                                    $output .= '<br>';
                                }
                            }
                            @endphp
    
                        <td style="text-align: justify;">
                            <p>
                                {!! trim($output) !!}
                            </p>
                        </td>
    
    
                         <td>{{$data->price}}</td>
                        <td>
                        
                            <img src="{{ asset($data->image) }}" alt="Image" style="max-width:60%; height: 123px;">
                        </td>
                        
                        <td>
                        <button class="btn btn-warning update-account" data-id="{{$data->id}}">Edit</button>
             
                        <button class="btn btn-danger delete-account" data-id="{{$data->id}}">Delete</button>
                        </td>
                      </tr>
                      @endforeach
                   </tbody>
                </table>
            </div>
         </div>
      </div>
   </div>
</div>
<div class="modal fade " id="backDropmodal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title m-0" id="backDropmodalTitle">Update Product</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div><!--end modal-header-->
            <div class="modal-body backDropmodal-body">
                <div class="mb-3 row">
                    <label class="col-lg-4 col-form-label" for="validationCustom03">Name</label>
                    <div class="col-lg-8">
                        <input type="text" class="form-control" id="name" placeholder="Product Name" required>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label class="col-lg-4 col-form-label" for="validationCustom03">Description</label>
                    <div class="col-lg-8">
                        <input type="text" class="form-control" id="description" placeholder="Description" required>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label class="col-lg-4 col-form-label" for="validationCustom03">Price</label>
                    <div class="col-lg-8">
                        <input type="text" class="form-control" id="price" placeholder="Price" required>
                    </div>
                </div>
                <div class="mb-3 row">
                    <label class="col-lg-4 col-form-label" for="validationCustom03">Image</label>
                    <div class="col-lg-8">
                        <input type="file" class="form-control" id="image1" name="image1" required>
                        <img id="currentImage" src="" alt="image" style="max-width: 18%; height: auto; margin-top: 10px;">
                    </div>
                </div>
            </div>
            <input type="hidden" id="bankId">
            <div class="modal-footer">
                <button type="button" class="btn btn-warning btn-sm lataest-update">Update</button>
                <button type="button" class="btn btn-soft-secondary btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<script>

$(document).ready(function() {
    $(".addproduct-btn").click(function() {
        var route = $(this).data('route');
        
        window.location.href = route;
    });
});


var accounts = @json($product);

$(".update-account").click(function(){
    var $button = $(this);
    var originalText = $button.text();
    $button.text("Loading...");
    $button.prop('disabled', true);
    
    var bankId = $button.data('id');
    $("#bankId").val(bankId);
    
    // Loop through accounts and update fields
    $.each(accounts, function (index, account) {
        if (bankId == account.id) {
            $("#name").val(account.name);
            $("#description").val(account.description);
            $("#price").val(account.price);
            $("#currentImage").attr("src", "{{ asset('public') }}/" + account.image);  
           
            $("#image").val(""); 
        }
    });

    // Ensure the modal is displayed
    $("#backDropmodal").modal('show');
    
    $button.text(originalText);
    $button.prop('disabled', false);
});


$(".delete-account").click(function(){
    var $button = $(this);
    var originalText = $button.text();
    $button.text("Loading...");
    $button.prop('disabled',true);
    var bankId = $button.data('id');
    Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: "Yes, delete it!"
      }).then(result => {
        if (result.isConfirmed) {
        $.ajax({
            url : '/product-update/delete/'+bankId,
            success:function(data)
            {
                $button.text(originalText);
                $button.prop('disabled',false);
                if(data.status == 'SUCCESS')
                {
                    Swal.fire("Deleted!", data.message, "success");
                }
                else
                {
                    Swal.fire("Failed!", data.message, "error");
                }
            }
            
        })
        }
      });
})

$(".lataest-update").click(function() {
    
    var bankId = $("#bankId").val();
    var name = $("#name").val();
    var description = $("#description").val();
    var price = $("#price").val();
    var image1 = $("#image1")[0].files[0]; // Get the actual file

  // Check if required fields are empty or null
if (name === "" || description === "" || price === "" || bankId === "" || !image1) {
    info('All input fields are required!');
}

// Proceed with the submission regardless of the input validation
submitForm(); // Replace with your form submission logic

function submitForm() {
    // Your form submission logic here
    // e.g., AJAX call, form submit, etc.
    console.log('Form submitted with:', {
        name,
        description,
        price,
        bankId,
        image1
    });
    // Optionally, reset the form or perform other actions after submission
}


    var $button = $(this);
    var originalText = $button.text();
    $button.text("Loading...");
    $button.prop('disabled', true);

    // Create FormData object
    var formData = new FormData();
    formData.append('name', name);
    formData.append('description', description);
    formData.append('price', price);
    formData.append('image1', image1); 
    formData.append('_token', '{{csrf_token()}}'); 

    $.ajax({
        url: '/product-update/update/' + bankId,
        method: 'post',
        data: formData,
        processData: false, 
        contentType: false, 
        success: function(data) {
            $button.text(originalText);
            $button.prop('disabled', false);
            if (data.status == 'SUCCESS') {
                successReload(data.message);
            } else {
                error(data.message);
            }
        }
    });
});

var numericInputs = document.getElementsByClassName('numeric-input');
    for (var i = 0; i < numericInputs.length; i++) {
        numericInputs[i].addEventListener('input', function(event) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    }
</script>
@include('admin.footer')