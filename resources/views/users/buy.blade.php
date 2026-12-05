@include('users/header')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<div class="container-fluid">
          <div class="card bg-light-info shadow-none position-relative overflow-hidden">
            <div class="card-body px-4 py-3">
              <div class="row align-items-center">
                <div class="col-9">
                  <h4 class="fw-semibold mb-8"> Order  </h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item"><a class="text-muted" href="index.html">Dashboard</a></li>
                      <li class="breadcrumb-item" aria-current="page">order Request</li>
                    </ol>
                  </nav>
                </div>
                <div class="col-3">
                  <div class="text-center mb-n5">  
                    <img src="{{url('assets')}}/dist/images/breadcrumb/ChatBc.png" alt="" class="img-fluid mb-n4">
                  </div>
                </div>
              </div>
            </div>
          </div>
          <section>
            <div class="col-6">
            <div class="row">
                <div class="card">
                  <div class="card-body">
                    <h5> Order confirmation </h5>
                    <p class="card-subtitle mb-3 text-danger">
                      All fields are mandatory
                    </p>
            
                        
                  <form action="{{ route('order.store') }}" method="post" id="formdata">
                    @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control border border-ecuzen" placeholder="Name" id="name" name="name" required>
                        <label>Name</label>
                    </div>
                
                    <div class="form-floating mb-3">
                        <input type="number" class="form-control border border-ecuzen" placeholder="Mobile" id="mobile" name="mobile" required>
                        <label>Mobile</label>
                    </div>
                
                    <div class="form-floating mb-3">
                        <input type="number" class="form-control border border-ecuzen" placeholder="Quantity" id="quantity" name="quantity" required>
                        <label>Quantity</label>
                    </div>
                    
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control border border-ecuzen" placeholder="Address" id="address" name="address" required>
                        <label>Address</label>
                    </div>
                
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control border border-ecuzen" placeholder="State" id="state" name="state" required>
                        <label>State</label>
                    </div>
                
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control border border-ecuzen" placeholder="District" id="district" name="district" required>
                        <label>District</label>
                    </div>
                
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control border border-ecuzen" placeholder="Pincode" id="pincode" name="pincode" required>
                        <label>Pincode</label>
                    </div>
                
                    <div class="d-md-flex align-items-center">
                        <div class="mt-3 mt-md-0 ms-auto">
                           <button type="button" class="btn btn-primary font-medium rounded-pill px-4" onclick="submitForm()">
                            <div class="d-flex align-items-center">
                                <i class="ti ti-send me-2 fs-4"></i>
                                Submit
                            </div>
                        </button>
                        </div>
                    </div>
                </form>

            </div>
          </section>
        </div>
</div>
</div>
<script>
    function submitForm() {
        $.ajax({
            type: "POST",
            url: "{{ route('order.store') }}",
            data: $('#formdata').serialize(),
            success: function(response) {
                if (response.status === 'SUCCESS') {
                    success(response.msg);
                    window.location.href = "https://dhanshreepay.in/productlist";
                } else {
                    ERROR("Error: " + response.data);
                }
            },
            error: function(xhr) {
                alert("Insufficient wallet balance");
            }
        });
    }
</script>


@include('users/footer')