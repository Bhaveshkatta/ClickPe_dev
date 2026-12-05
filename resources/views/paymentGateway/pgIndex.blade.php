@include('users.header')

<!-- CSRF Token -->
<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="container-fluid">
   <div class="card bg-light-info shadow-none position-relative overflow-hidden">
      <div class="card-body px-4 py-3">
         <div class="row align-items-center">
            <div class="col-9">
               <h4 class="fw-semibold mb-8">Add Fund By Payment Gatewayhgjhgjh</h4>
               <nav aria-label="breadcrumb">
                  <ol class="breadcrumb">
                     <li class="breadcrumb-item"><a class="text-muted" href="index.html">Dashboard</a></li>
                     <li class="breadcrumb-item" aria-current="page">By Payment Gateway</li>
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
   <div class="row">
      <div class="col-lg-6">
         <div class="card">
            <div class="card-body">
               <h5>Add Fund</h5>
               <p class="card-subtitle mb-3 text-danger">
                  All fields are mandatory
               </p>
               
               <!-- Form with CSRF token included -->
               <form id="raise-form" method="POST">
                  @csrf
                  
                  <!-- Hidden user details -->
                  <input type="hidden" class="form-control border border-ecuzen" placeholder="Enter Name" id="name" value="{{$usr->name}}" required />
                  <input type="hidden" class="form-control border border-ecuzen" placeholder="Enter email" value="{{$usr->email}}" id="email" required />
                  <input type="hidden" class="form-control border border-ecuzen" placeholder="Mobile no" value="{{$usr->phone}}" id="mobile" required />
                  
                  <!-- Amount input -->
                  <div class="form-floating mb-3">
                     <input type="text" class="form-control border border-ecuzen numeric-input" placeholder="Amount" id="amount" name="amount" required />
                     <label for="amount">
                        <i class="ti ti-currency-rupee me-2 fs-4 text-eczn-blue"></i><span class="border-start line-eczn ps-3">Amount</span>
                     </label>  
                  </div>

                  <!-- Payment method selection -->
                  <div class="form-floating mb-3">
                     <select class="form-control border border-ecuzen" id="payment-method" name="payment_method" required>
                        <option value="">--Select PG--</option>
                        <option value="payu">PayU</option>
                        <option value="razorpay">Razorpay</option>
                        <option value="cashfree">Cashfree</option>
                     </select>
                     <label for="payment-method">
                        <i class="ti ti-credit-card me-2 fs-4 text-eczn-blue"></i>
                        <span class="border-start line-eczn ps-3">Select PG</span>
                     </label>
                  </div>

                  <!-- Card Details (shown only when card is selected) -->
                  <div class="col-lg-6" id="card-details" style="display:none;">
                     <div class="card">
                        <div class="card-body">
                           <h5>Card Details</h5>
                           <!-- Card details section -->
                           <div>
                              <!-- Card Number -->
                              <div class="form-floating mb-3">
                                 <input type="text" class="form-control border border-ecuzen" placeholder="Enter Card Number"  name="card_no" required />
                                 <label for="card-no">
                                    <i class="ti ti-credit-card me-2 fs-4 text-eczn-blue"></i>
                                    <span class="border-start line-eczn ps-3">Card Number</span>
                                 </label>
                                 <div id="card-type" class="text-muted mt-2"></div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>

                  <!-- Submit Button -->
                  <div class="d-md-flex align-items-center">
                     <div class="form-check mr-sm-2"></div>
                     <div class="mt-3 mt-md-0 ms-auto">
                        <button type="submit" class="btn btn-primary font-medium rounded-pill px-4" id="confirm-btn">
                           <div class="d-flex align-items-center">
                              <i class="ti ti-check me-2 fs-4"></i>
                              Confirm Payment
                           </div>
                        </button>
                     </div>
                  </div>
               </form>
            </div>
         </div>
      </div>
   </div>
</section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // CSRF Token setup for AJAX (ensure it's included in the request)
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Toggle card details section based on payment method
    document.getElementById('payment-method').addEventListener('change', function (e) {
        const cardDetails = document.getElementById('card-details');
        if (e.target.value === 'payu' || e.target.value === 'razorpay' || e.target.value === 'cashfree') {
            cardDetails.style.display = 'block';
        } else {
            cardDetails.style.display = 'none';
        }
    });

    // Submit the form via AJAX
    $('#raise-form').submit(function (e) {
        e.preventDefault(); // Prevent the default form submission

        // Get form data
        const formData = $(this).serialize(); 

        // Send the data to the backend
        $.ajax({
            type: 'POST',
            url: '{{ route('pgorder') }}', // Make sure this is the correct URL
            data: formData,
            success: function(response) {
                if (response.status === 'SUCCESS' && response.payment_link) {
                    // Open the payment link in a new tab
                    window.open(response.payment_link, '_blank');
                } else {
                    // Handle errors
                    alert(response.message || 'An error occurred');
                }
            },
            error: function(xhr, status, error) {
                alert('An error occurred while processing your request. Please try again later.');
            }
        });
    });
});
</script>

@include('users.footer')
