@include('admin.header')
<div class="row" style="">
   <div class="col-lg-12 ">
      <div class="card" style="width: 50%; margin: 0 auto;">
         <div class="card-header">
           
         </div>
           <div class="card-body p-4">
            <div class="form-validation">
                <form class="needs-validation" novalidate>
                    <div class="row">
                        <div class="col-xl-12">
                                     <h4 class="card-title">Add Product </h4>

                            <div class="mb-3 row">
                                <label class="col-12 col-lg-2 col-form-label text-start text-lg-end" for="name">Name</label>
                                <div class="col-lg-10">
                                    <input type="text" class="form-control" id="name" placeholder="Product Name" required>
                                    <div class="invalid-feedback">Name is required.</div>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label class="col-12 col-lg-2 col-form-label text-start text-lg-end" for="description">Description</label>
                                <div class="col-lg-10">
                                    <input type="text" class="form-control" id="description" placeholder="Description" required>
                                    <div class="invalid-feedback">Description is required.</div>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label class="col-12 col-lg-2 col-form-label text-start text-lg-end" for="price">Price</label>
                                <div class="col-lg-10">
                                    <input type="text" class="form-control" id="price" placeholder="Price" required>
                                    <div class="invalid-feedback">Price is required.</div>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label class="col-12 col-lg-2 col-form-label text-start text-lg-end" for="image">Image</label>
                                <div class="col-lg-10">
                                    <input type="file" class="form-control" id="image" placeholder="Image" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-lg-3 col-form-label" for=""></label>
                        <div class="col-lg-6">
                            <button type="button" class="btn btn-outline-primary w-10 submitproduct">Add Product</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
         
      </div>
   </div>
</div>
 
<script>

$(".submitproduct").click(function() {
    var name = $("#name").val();
    var description = $("#description").val();
    var price = $("#price").val();
    var imageFile = $("#image")[0].files[0]; 

    // Validate inputs
    if (name === "" || description === "" || price === "" || !imageFile) {
        alert('Please fill all required fields.'); 
        return;
    }

    var $button = $(this);
    var originalText = $button.text();
    $button.text("Loading...");
    $button.prop('disabled', true);

    // Create a FormData object
    var formData = new FormData();
    formData.append('name', name);
    formData.append('description', description);
    formData.append('price', price);
    formData.append('image', imageFile); 
    formData.append('_token', '{{ csrf_token() }}'); 

    $.ajax({
        url: '/submitproduct',
        method: 'post',
        data: formData,
        contentType: false,
        processData: false,
        success: function(data) {
            $button.text(originalText);
            $button.prop('disabled', false);
            if (data.status === 'SUCCESS') {
                alert(data.message); 
                   window.location.href = "{{ route('admin.product.productlist') }}";
            } else {
                alert(data.message);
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