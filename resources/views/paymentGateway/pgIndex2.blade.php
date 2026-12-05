@include('users.header')

<!-- CSRF Token -->
<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="container-fluid">
   <div class="card bg-light-info shadow-none position-relative overflow-hidden">
      <div class="card-body px-4 py-3">
         <div class="row align-items-center">
            <div class="col-9">
               <h4 class="fw-semibold mb-8">Add Fund By Payment Gateway</h4>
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
               <h4 class="card-subtitle mb-3 text-success" style="font-size: 18px;">
                  Please enter a valid amount. Transactions like 999, 9999, 10001 are allowed.
               </h4>
               <p class="card-subtitle mb-3 text-danger">
                  All fields are mandatory
               </p>
               
               <!-- Form with CSRF token included -->
                            <form id="raise-form" method="POST">
                                        @csrf
                                    
                                        <!-- Hidden user details -->
                                        <input type="hidden" class="form-control" id="name" value="{{$usr->name}}" required />
                                        <input type="hidden" class="form-control" value="{{$usr->email}}" id="email" required />
                                        <input type="hidden" class="form-control" value="{{$usr->phone}}" id="mobile" required />
                                    
                                        <!-- Hidden card_name field to capture selected card text -->
                                        <input type="hidden" name="card_name" id="card_name" />
                                        <input type="hidden" name="excharg" id="excharg" />
                                        <div class="form-floating mb-3">
                                            <select name="cccc" class="form-control" id="cardtype" required>
                                                <option value=""> --Select Card Type</option>
                                                @foreach($pg_card as $pgcard)
                                                    <option value="{{ $pgcard->pg_id }}" data-charges="{{ $pgcard->pg_charges }}" data-typ="{{ $pgcard->charges_type }}">
                                                        {{ $pgcard->card_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control border border-ecuzen numeric-input" placeholder="Amount" id="amount2" name="amount" required maxlength="6" oninput="validateAmount()" />
                                            <label for="amount">
                                                <i class="ti ti-currency-rupee me-2 fs-4 text-eczn-blue"></i>
                                                <span class="border-start line-eczn ps-3">Amount</span>
                                            </label>
                                        </div>
                                    
                                        <!-- Submit Button -->
                                        <div class="d-md-flex align-items-center">
                                            <div class="form-check mr-sm-2"></div>
                                            <div class="mt-3 mt-md-0 ms-auto">
                                                <button type="submit" class="btn btn-primary font-medium rounded-pill px-4" id="confirm-btn">
                                                    <div class="d-flex align-items-center">
                                                        <i class="ti ti-check me-2 fs-4"></i>
                                                        Add Payment
                                                    </div>
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                       
                                       <br>
                                       <br>
               
                                          <?php
                                        $url = "https://neelpe.co.in/api/service/v1/transaction";
                                        ?>
                                        
                                        <div id="mainform" style="display:none;">
                                            <form id="paymentForm" action="<?php echo $url; ?>" target="_blank" method="post">
                                                <div class="form-grid">
                                                    <div class="form-group">
                                                        <input type="hidden" class="form-control" name="agent_name" id="agent_name">
                                                    </div>
                                                    <div class="form-group">
                                                        <input type="hidden" class="form-control" name="amount" id="amount">
                                                        
                                                        
                                                    </div>
                                                    <div class="form-floating mb-3">
                                                        <input type="text" class="form-control border border-ecuzen " name="name" id="name" required />
                                                         <label for="name">
                                                          NAME
                                                        </label> 
                                                    </div>
                                               
                                                    
                                                     <div class="form-floating mb-3">

                                                        <input type="email" class="form-control border border-ecuzen" name="email" id="email" required />
                                                        <label for="email">
                                                         EMAIL
                                                        </label> 
                                                    </div>
                                        
                                                    <div class="form-floating mb-3">
                                                            <input type="text" class="form-control border border-ecuzen numeric-input" 
                                                                   name="mobile" id="mobile" required maxlength="10" 
                                                                   inputmode="numeric" pattern="[0-9]*" 
                                                                   oninput="this.value = this.value.replace(/[^0-9]/g, '')" />
                                                            <label for="mobile">MOBILE NO</label>
                                                        </div>

                                        
                                                       <div class="form-floating mb-3" >
                                                        <select name="pg_partner" class="form-control" id="pg_partner" required>
                                                            <option value="">Select Payment Partner</option>
                                                            <option value="1">CashfreeEdu</option>
                                                            <option value="2">Other</option>
                                                        </select>
                                                    </div>   
                                                    <div class="text-red-500 font-bold">
                                                        <p>Charges: <span id="chargesDisplay">0</span>(<span id="chrtpy">0</span>)</p>             
                                                    </div>
                                                </div>
                                        
                                                <input type="text" id="pg_id" name="pg_id" style="display:none;" value=""> 
                                                <input type="hidden" name="id" value="71864">
                                                <button type="submit" class="btn btn-primary btn-style mt-3" id="paymentButton" style="float:right;">Proceed To Payment</button>
                                            </form>
                                        </div>

               
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </section>

                        </div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>

   function validateAmount() {
      // Get the input value
      let input = document.getElementById('amount2');
      
      // Remove non-numeric characters
      input.value = input.value.replace(/[^0-9]/g, '');

      // Optionally, limit the number of characters
      if (input.value.length > 6) {
         input.value = input.value.slice(0, 6);
      }
   }
</script>
<script>
function updateURL() {
    var pgPartner = document.getElementById("pg_partner").value;
    var form = document.getElementById("paymentForm");

    if (pgPartner === "cashfreeedu") {
        form.action = "https://neelpe.co.in/api/service/v1/checkout/transaction";
    } else {
        form.action = "https://neelpe.co.in/api/service/v1/transaction";
    }
}
</script>
<script>
    
    document.getElementById('cardtype').addEventListener('change', function() {
        let selectedOption = this.options[this.selectedIndex];
        let charges = selectedOption.getAttribute('data-charges');
        document.getElementById('chargesDisplay').innerText = charges;
        $('#excharg').val(charges);
        let chrtpy = selectedOption.getAttribute('data-typ') || 0;
        document.getElementById('chrtpy').innerText = chrtpy;
        
    });
</script>

<script>  
    $(document).ready(function() {
        $('#cardtype').on('change', function() {
            var cardTypeId = $(this).val();
            if(cardTypeId==null){
                alert('please contact to admin ! PG Charges not Set on your id')
            }
            if (cardTypeId) {
                    $.ajax({
                        url: '{{ route('getPgPartners') }}',  
                        method: 'GET',
                        data: { card_type_id: cardTypeId }, // This will be sent as array
                        success: function(data) {
                            $('#pg_partner').empty();
                            $('#pg_partner').append('<option value="">--Select PG--</option>');  
                    
                            $.each(data, function(index, pg) {
                                $('#pg_partner').append('<option value="' + pg.pgcode + '">' + pg.pg_name + '</option>');
                            });
                        },
                        error: function() {
                            alert('Error fetching payment gateways.');
                        }
                    });
            } else {
                $('#pg_partner').empty();
                $('#pg_partner').append('<option value="">--Select PG --</option>');
            }
        });
    });
    
    // Set card_name into hidden field on card type selection
$('#cardtype').on('change', function () {
    var cardName = $(this).find('option:selected').text();
    $('#card_name').val(cardName);
});
    
document.addEventListener('DOMContentLoaded', function () {
    // CSRF Token setup for AJAX (ensure it's included in the request)
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Submit the form via AJAX
    $('#raise-form').submit(function (e) {
        e.preventDefault(); // Prevent the default form submission

        // Get form data
        const formData = $(this).serialize(); // Serialize the form data

        // Send the data to the backend
     
        $.ajax({
            type: 'POST',
            url: '{{ route('pgorder') }}',
            data: formData,
            success: function(response) {
                if (response.status === 'SUCCESS' && response.payment_link) {
                    console.log("Before update:", $('#pg_id').val());
                    
                    $('#pg_id').attr('value', response.payment_link);
                    
                    console.log("After update:", $('#pg_id').val());

                    $('#amount').val($('#amount2').val());
                    
                    $('#mainform').show();
                    $('#confirm-btn').hide();
                    $('#cardtype').hide();
                } else {
                    alert(response.message || 'An error occurred');
                }
            },
            error: function(xhr, status, error) {
                alert(response.payment_link);
                alert('Please avoid transactions with all digits as 000');
            }
        });
  
    });
});
</script>


@include('users.footer')
