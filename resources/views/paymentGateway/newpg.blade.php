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
                                          <input type="hidden" class="form-control border border-ecuzen" placeholder="Enter Name" id="name" value="{{$usr->name}}" required />
                                          <input type="hidden" class="form-control border border-ecuzen" placeholder="Enter email" value="{{$usr->email}}" id="email" required />
                                          <input type="hidden" class="form-control border border-ecuzen" placeholder="Mobile no" value="{{$usr->phone}}" id="mobile" required />
                                           <div class="form-floating mb-3">
                                               
                                           @php
                                        $uniquePGs = $pg_list; 
                                    @endphp
                                    
                                    <div class="form-group">
                                        <label for="pg_select">Select Payment Gateway</label>
                                        <select name="pg_select" id="pg_select" class="form-control">
                                            <option value="">-- Select PG --</option>
                                            @foreach($uniquePGs as $pg)
                                                <option value="{{ $pg->pg_id }}" {{ $pg->pg_id == $selected_pg_id ? 'selected' : '' }}>
                                                    {{ $pg->pg_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                        <div class="form-group">
                                            <label for="cardtype">Select Card Type</label>
                                            <select name="cccc" id="cardtype" class="form-control">
                                                <option value="">-- Select Card --</option>
                                                @foreach($pg_card as $pgcard)
                                                    <option value="{{ $pgcard->pg_id }}" 
                                                            data-charges="{{ $pgcard->pg_charges }}" 
                                                            data-typ="{{ $pgcard->charges_type }}">
                                                        {{ $pgcard->card_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                    <div class="form-group">
                                        <label for="charges">Charges</label>
                                        <input type="text" id="charges" class="form-control" readonly>
                                    </div>
                                            

                                          <!-- Amount input -->
                                          <div class="form-floating mb-3">
                                             <input type="text" class="form-control border border-ecuzen numeric-input" placeholder="Amount" id="amount2" name="amount" required />
                                             <label for="amount">
                                                <i class="ti ti-currency-rupee me-2 fs-4 text-eczn-blue"></i><span class="border-start line-eczn ps-3">Amount</span>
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
                                                        <input type="hidden" class="form-control" name="agent_name" id="agent_name" value="{{$usr->name}}" readonly="">
                                                    </div>
                                                    <div class="form-group">
                                                        <input type="hidden" class="form-control" name="amount" id="amount" readonly="">
                                                    </div>
                                                    <div class="form-group">
                                                        <input type="hidden" class="form-control" name="name" id="name" value="{{$usr->name}}">
                                                    </div>
                                                    <div class="form-group">
                                                        <input type="hidden" class="form-control" name="email" id="email" value="{{$usr->email}}">
                                                        <span id="email_error" style="color:red;"></span>
                                                    </div>
                                        
                                                    <div class="form-floating mb-3">
                                                        <input type="text" class="form-control border border-ecuzen numeric-input" name="mobile" id="mobile" value="{{$usr->phone}}" required />
                                                        <label for="mobile">
                                                            <i class="ti ti-currency-mobile me-2 fs-4 text-eczn-blue"></i><span class="border-start line-eczn ps-3">Mobile No</span>
                                                        </label>  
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
    $(document).ready(function () {
        function loadCards(pg_id) {
            $.ajax({
                url: "{{ route('getPgCards') }}", // Route banani padegi
                type: "GET",
                data: { pg_id: pg_id },
                success: function (response) {
                    $('#cardtype').html('<option value="">-- Select Card --</option>');
                    response.forEach(card => {
                        $('#cardtype').append(
                            `<option value="${card.pg_id}" data-charges="${card.pg_charges}" data-typ="${card.charges_type}">
                                ${card.card_name}
                            </option>`
                        );
                    });
                }
            });
        }

        // PG select hone par cards fetch karna
        $('#pg_select').change(function () {
            let selectedPG = $(this).val();
            if (selectedPG) {
                loadCards(selectedPG);
            } else {
                $('#cardtype').html('<option value="">-- Select Card --</option>');
            }
        });

        // Card select hone par charges update karna
        $('#cardtype').change(function () {
            let selectedOption = $(this).find(':selected');
            let charges = selectedOption.data('charges');
            $('#charges').val(charges);
        });
    });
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
        let charges = selectedOption.getAttribute('data-charges') || 0;
        document.getElementById('chargesDisplay').innerText = charges;
        
        let chrtpy = selectedOption.getAttribute('data-typ') || 0;
        document.getElementById('chrtpy').innerText = chrtpy;
        
    });
    
    
$(document).ready(function() {
    $('#pg_partner, #cardtype').on('change', function() {
        var selectedPgName = $("#pg_partner option:selected").text(); 
        var selectedCardName = $("#cardtype option:selected").text(); 

        if (selectedPgName && selectedCardName) {
            $.ajax({
                url: '{{ route('getPgCharges') }}',
                method: 'GET',
                data: { 
                    pg_name: selectedPgName, 
                    card_name: selectedCardName 
                },  
                success: function(data) {
                    if (data.length > 0) {
                        var charge = data[0]; 
                        var chargesInfo = "<p>"  + charge.pg_charges + " " + charge.charges_type + "</p>";
                        $('#chargesDisplay').html(chargesInfo);
                    } else {
                        $('#chargesDisplay').html("<p>No charges found.</p>");
                    }
                },
                // error: function() {
                //     alert('Error fetching PG charges.');
                // }
            });
        } else {
            $('#chargesDisplay').html(""); 
        }
    });
});


    
    
    
</script>

<script>  
   $(document).ready(function() {
    $('#cardtype').on('change', function() {
        $.ajax({
            url: '{{ route('getnewPgPartners') }}',  
            method: 'GET',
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
    });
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
        const formData = $(this).serialize(); 
        // Send the data to the backend
     
        $.ajax({
            type: 'POST',
            url: '{{ route('newpgorder') }}',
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
