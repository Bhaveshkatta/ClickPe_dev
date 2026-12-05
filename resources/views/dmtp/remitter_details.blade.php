@include('users/header')

@if(!session('limit') || !session('Rmobile') )
<script>
 window.location.href = "{{ route('dmtp') }}";
</script>
@endif


<style>
  #cover-spin {
    position: fixed;
    width: 100%;
    left: 0;
    right: 0;
    top: 0;
    bottom: 0;
    background-color: rgba(255, 255, 255, 0.7);
    z-index: 9999;
    display: none;
    justify-content: center;
    align-items: center;
    display: flex;
    /* Added to center the spinner */
  }

  @keyframes spin {
    from {
      transform: rotate(0deg);
    }

    to {
      transform: rotate(360deg);
    }
  }

  #cover-spin::after {
    content: '';
    box-sizing: border-box;
    position: absolute;
    width: 48px;
    height: 48px;
    border-radius: 50%;
    border-left: 4px solid #FF3D00;
    border-bottom: 4px solid transparent;
    animation: rotation 0.5s linear infinite reverse;
  }

  @keyframes rotation {
    0% {
      transform: rotate(0deg);
    }

    100% {
      transform: rotate(360deg);
    }
  }
</style>

 
<div id="cover-spin" style="display:none;"></div>
<div class="card overflow-hidden">
  <div class="card-body p-0">
    <img src="{{url('assets')}}/dist/images/backgrounds/profilebg.jpg" alt="" class="img-fluid">
    <div class="row align-items-center">
      <div class="col-lg-4 order-lg-1 order-2">
        <div class="d-flex align-items-center justify-content-around m-4">
          <div class="text-center">
            <i class="ti ti-currency-rupee fs-6 d-block mb-2"></i>
            <h4 class="mb-0 fw-semibold lh-1">{{session('limit')}}</h4>
            <p class="mb-0 fs-4">Remaining Limit</p>
          </div>
          <div class="text-center">
            <i class="ti ti-discount-check fs-6 d-block mb-2"></i>
            <h4 class="mb-0 fw-semibold lh-1">{{session('Rmobile')}}</h4>
            <p class="mb-0 fs-4">Mobile Number</p>
          </div>
        </div>
      </div>
      <div class="col-lg-4 mt-n3 order-lg-2 order-1">
        <div class="mt-n5">
          <div class="d-flex align-items-center justify-content-center mb-2">
            <div class="linear-gradient d-flex align-items-center justify-content-center rounded-circle"
              style="width: 110px; height: 110px;" ;>
              <div
                class="border border-4 border-white d-flex align-items-center justify-content-center rounded-circle overflow-hidden"
                style="width: 100px; height: 100px;" ;>
                <img src="{{url('assets')}}/dist/images/profile/user-1.jpg" alt="" class="w-100 h-100">
              </div>
            </div>
          </div>
          <div class="text-center">

          </div>
        </div>
      </div>
      <div class="col-lg-4 order-last">
        <ul class="list-unstyled d-flex align-items-center justify-content-center justify-content-lg-start my-3 gap-3">
          <li><button class="btn btn-primary fetchbene"><i class="ti ti-user-plus"></i>&nbsp;&nbsp;Fetch
              Beneficiery</button></li>
          <li><button class="btn btn-primary add-account" data-bs-toggle="modal" data-bs-target="#exampleModal"><i
                class="ti ti-user-plus"></i>&nbsp;&nbsp;Add Account</button></li>
          <li><button class="btn btn-warning dmt-logout"><i class="ti ti-logout"></i>&nbsp;&nbsp;Logout</button></li>
        </ul>
      </div>

    </div>
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div id="benelist">
          </div>
        </div>
      </div>
    </div>

    <ul class="nav nav-pills user-profile-tab justify-content-end mt-2 bg-light-info rounded-2" id="pills-tab"
      role="tablist">
      <li class="nav-item" role="presentation">
        <button
          class="nav-link position-relative rounded-0 active d-flex align-items-center justify-content-center bg-transparent fs-3 py-6"
          id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab"
          aria-controls="pills-profile" aria-selected="true">
          <i class="ti ti-user-circle me-2 fs-6"></i>
          <span class="d-none d-md-block">Accounts</span>
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button
          class="nav-link position-relative rounded-0 d-flex align-items-center justify-content-center bg-transparent fs-3 py-6"
          id="pills-followers-tab" data-bs-toggle="pill" data-bs-target="#pills-followers" type="button" role="tab"
          aria-controls="pills-followers" aria-selected="false">
          <i class="ti ti-heart me-2 fs-6"></i>
          <span class="d-none d-md-block">Recent Txn's</span>
        </button>
      </li>
    </ul>
  </div>
</div>
<div id="accountData"></div>

<!-- Button trigger modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true"  data-bs-backdrop="static">
  <div class="modal-dialog" style="max-width: 65%;">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Add Beneficiery Account</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form class="row g-3" id="addbeneform">
          @csrf
          <input type='hidden' name='mobile' value="{{session('Rmobile')}}">
           <input type='hidden' name='verified' value="WEB">
            <input type='hidden' name='gst_state' value="Rajasthan">
            
          <div class="col-md-12">
            <label for="inputFirstName" class="form-label">Beneficiery Name</label>
            <input type="text" name='benename' class="form-control" placeholder="Name">
          </div>

          <div class="col-md-6">
            <label for="inputEmail" class="form-label">Bank</label>
           <select name="bankid" id="bankid" class="form-control select2">
              @foreach($banks as $bnk)
              <option value="{{$bnk->bankid}}">{{$bnk->bank_name}}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-6">
            <label for="inputCity" class="form-label">IFSC</label>
            <input name='ifsc' type="text" class="form-control" placeholder="IFSC COde">
          </div>
          <div class="col-md-12">
            <label for="inputFirstName" class="form-label">Account no</label>
            <input name='accno' type="text" class="form-control" placeholder="Account no">
          </div>
           <div class="col-md-12">
            <label for="inputFirstName" class="form-label">Address</label>
            <input name='address' type="text" class="form-control" placeholder="address">
          </div>
          <div class="col-md-6">
            <label for="inputEmail" class="form-label">Pincode</label>
            <input name='pincode' type="text" class="form-control" id="inputEmail" placeholder="Pincode">
          </div>
          <div class="col-md-6">
            <label for="inputAddress2" class="form-label">Date of Birth</label>
            <input name='dob' type='date' class="form-control" id="inputAddress2" placeholder="Date" rows="3">
          </div>
          <div class="col-12">
            <button type="button" class="addbenefinal btn btn-primary px-5">Add
              Beneficiery</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="txncondiv" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true"  data-bs-backdrop="static">
  <div class="modal-dialog" style="max-width: 35%;">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Transfer Amount</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form class="row g-3" id="dmttxnform">@csrf
                    <input type="hidden" name='beneid' id="beneidd">
                    <input type="hidden" name='lat' id="lat">
                    <input type="hidden" name='long' id="long">
                    
                    
                    <input type="hidden" name='mobile' value="{{ session('Rmobile') }}">
                    <div class="col-12">
                        <label for="inputPhoneNo" class="form-label">Amount</label>
                        <div class="input-group"> <span class="input-group-text bg-transparent"><i class="ti ti-currency-rupee"></i></span>
                            <input type="number" name='amount' class="form-control border-start-0" id="inputamount" placeholder="Amount">
                            
                        </div>
                        <div><span id="chargeResponse" style="color:red"></span></div>
                    </div>
                    <div class="col-12">
                        <label for="inputPhoneNo" class="form-label">Method</label>
                        <div class="input-group"> <span class="input-group-text bg-transparent"><i class="ti ti-arrows-exchange"></i></span>
                            <select name="method" class="form-control border-start-0" id="inputPhoneNo" placeholder="Amount">
                                <option value='neft'>NEFT</option>
                                <option value='imps'>IMPS</option>
                            </select>
                        </div>
                    </div>
                      <div class="col-12">
                        <div class="form-check">
                            <input name='confirmed' value='1' class="form-check-input" type="checkbox" id="gridCheck2">
                            <label class="form-check-label" for="gridCheck2">Confirm Transfer</label>
                        </div>
                    </div>
                    <div class="col-12" id="btntxn">
                        <button  type="button" class="dotxnfinal btn btn-block  btn-primary px-5">Transfer</button>
                    </div>
                </form>
      </div>
    </div>
  </div>
</div>


<div class="modal fade" id="otpVerfy" tabindex="-1" aria-labelledby="OTPverify" aria-hidden="true"  data-bs-backdrop="static">
  <div class="modal-dialog" style="max-width: 35%;">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="OTPverify">Transfer Amount</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form method="post" name="txnConfForm">@csrf
                    <input type="hidden" value="" name="skey" id="skey">
                     <input type="hidden" value="" name="ftxnid" id="txnid">
                    
                    <div class="col-12">
                        <label for="inputLastEnterUsername" class="form-label" id="pinLabelText">OTP</label>
                        <div class="input-group input-group-md"> <span class="input-group-text bg-transparent"><i class="bx bx-building"></i></span>
                            <input type="text" name="otp" class="form-control border-start-0" id="inputLastEnterUsername" placeholder="Enter OTP">
                        </div>
                    </div>
                    <div class="col-12 mt-2">
                        <div class="d-grid">
                            <button type="button" class="verifytxn btn btn-dark btn px-5"><i class="bx bxs-bolt"></i>Confirm Transaction</button>
                        </div>
                    </div>
          </form>
      </div>
    </div>
  </div>
</div>


<div class="modal fade" id="receipt" tabindex="-1" aria-labelledby="receipt" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog" style="max-width: 35%;">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="receipt">Transfer Receipt</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        
      </div>
    </div>
  </div>
</div>


@include('users/footer');
<script>
  $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': "{{csrf_token()}}"
    }
  });

  $(document).ready(function () {
    $('.fetchbene').click(function (e) {
        $('#cover-spin').show();
        var clicked = $(this);
        var rHtml = clicked.html();
        clicked.html('<i class="fas fa-spinner fa-spin"></i> Processing');
        e.preventDefault();

        var mobile = "{{ session('Rmobile') }}";
        console.log("Mobile number:", mobile);

        $.post("{{ route('dmt.fetch_bene') }}", { mobile: mobile }, function (r) {
            console.log("API Response:", r);
            $('#cover-spin').hide();

            // Check if the API response is successful
            if (r.status === true && r.beneficiaries && r.beneficiaries.length > 0) {
                var htmlContent = '';
                r.beneficiaries.forEach(function (bene) {
                    htmlContent += '<tr>';
                    htmlContent += '<td>' + bene.bene_id + '</td>';
                    htmlContent += '<td>' + bene.bankname + '</td>';
                    htmlContent += '<td>' + bene.name + '</td>';
                    htmlContent += '<td>' + bene.accno + '</td>';
                    htmlContent += '<td>' + bene.ifsc + '</td>';
                    htmlContent += '<td><button class="btn ' + (bene.verified == 1 ? 'btn-success' : 'btn-warning') + '">' + (bene.verified == 1 ? 'Verified' : 'Not Verified') + '</button></td>';
                    htmlContent += '<td><button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#txncondiv" data-beneidd="' + bene.bene_id + '">Transfer</button></td>';
                    htmlContent += '<td><a href="#" class="btn btn-danger dltbene" data-beneid="' + bene.bene_id + '">Delete</a></td>';
                    htmlContent += '</tr>';
                });

                // Update the table
                $('#benelist').html('<table class="table table-bordered"><thead><tr><th>Beneficiary Id</th><th>Bank Name</th><th>Beneficiary Name</th><th>Account Number</th><th>IFSC</th><th>Verified</th><th>Transfer Amount</th><th>Action</th></tr></thead><tbody>' + htmlContent + '</tbody></table>');
            } else {
                $('#benelist').html('<p>No beneficiaries found or an error occurred.</p>');
            }

            clicked.prop('disabled', false);
            clicked.html(rHtml);
        }).fail(function () {
            $('#cover-spin').hide();
            $('#benelist').html('<p>Error fetching data. Please try again.</p>');
            clicked.prop('disabled', false);
            clicked.html(rHtml);
        });
    });



//----delete beneid--------//
    $(document).on('click', '.dltbene', function (e) {
      e.preventDefault();
      var beneid = $(this).data('beneid');
      var mobile = "{{ session('Rmobile') }}";

      console.log("Bene ID:", beneid);
      console.log("Mobile number:", mobile);
      $.ajax({
        url: "{{ route('dmt.dltbene') }}",
        type: "POST",
        data: {
          _token: "{{ csrf_token() }}",
          beneid: beneid,
          mobile: mobile
        },
        success: function (response) {
          console.log('Success:', response);
          $('.fetchbene').click();
        },
        error: function (xhr, status, error) {
          console.error('Error:', error);
          alert("An error occurred while deleting. Please try again.");
        }
      });
    });
  });



//--add account---------//
 $('.addbene').click(function () {
    $('#addBeneModel').modal('show');
  });

$('.addbenefinal').click(function (e) {
    $('#cover-spin').show();
    var clicked = $(this);
    var rHtml = clicked.html();
    clicked.html('<i class="fas fa-spinner fa-spin"></i> Processing');
    e.preventDefault();

    $.post("{{route('dmt.addbene')}}", $('#addbeneform').serializeArray(), function (r) {
        clicked.html(rHtml);
        $('#cover-spin').hide();
        
        if (r.status) {  // Ensure it checks for boolean true
            $('#addBeneModel').modal('hide');
            $('#addbeneform')[0].reset();
            $('.fetchbene').click();
            
            Swal.fire({
                title: "Success!",
                text: r.msg,  // Show API success message
                icon: "success"
            }).then(() => {
                location.reload();  // Reload the page after clicking "OK"
            });

        } else {
            Swal.fire({
                title: "Sorry!",
                text: r.msg,
                icon: "error"
            });
        }
    }, 'json');
});



//----beneid---pass---//
$(document).on('click', '[data-bs-target="#txncondiv"]', function() {
    var beneId = $(this).data('beneidd');
    $('#beneidd').val(beneId);
    $('#btntxn').hide();
            var lat = $('#latitude').val();
            var long = $('#longitude').val();

            $('#lat').val(lat);
            $('#long').val(long);
});

//-----OTP--------//
$('.dotxnfinal').click(function() {
    if (!$('input[name=confirmed]').is(':checked')) {
        $('input[name=confirmed]').addClass('highlight-checkbox');
        return;
    }
    
    $('#cover-spin').show();
    var formData = $('#dmttxnform').serializeArray();

    $.post("{{route('dmt.txn')}}", formData, function(response) {
        console.log("API Response:", response); 

        if (response.status == "SUCCESS") {
            $('#dmttxnform')[0].reset();
            $('#txncondiv').modal('hide');
            $('#skey').val(response.skey);
            $('#txnid').val(response.txn);
            $('#cover-spin').hide();
            $('#otpVerfy').modal('show');
            if (response.vmethod == "OTP") {
                $('input[name=otp]').attr('placeholder', 'Enter OTP');
                $('#pinLabelText').html('Verify OTP');
            }
        } else {
            $('#cover-spin').hide();
            console.log("Error Message:", response.msg); // DEBUG ERROR
            Swal.fire(
                'Sorry!',
                response.msg,
                'error'
            );
        }
    }, 'json').fail(function(xhr, status, error) {
        console.log("AJAX Error:", xhr.responseText); // DEBUG AJAX ERROR
        $('#cover-spin').hide();
        Swal.fire(
            'Error!',
            'Something went wrong.',
            'error'
        );
    });
});

//------final txn---------------//
    $('.verifytxn').click(function() {
        var clicked = $(this);
        $('#cover-spin').show();
        clicked.prop('disabled', true);
        
        var formData = $('form[name=txnConfForm]').serializeArray();
        
        $.post("{{ route('user.dmt.txn_verify') }}", formData, function(r) {
            
            clicked.prop('disabled', false);
            $('#cover-spin').hide();
            
            if (r.status == 'SUCCESS') {
                var rdata = r.rdata;
                var receiptHtml = `
                    <table class="table">
                        <tr><th>Reference No</th><td>${rdata.refno}</td></tr>
                        <tr><th>Mobile</th><td>${rdata.mobile}</td></tr>
                        <tr><th>Account Name</th><td>${rdata.accountname}</td></tr>
                        <tr><th>Account No</th><td>${rdata.accountno}</td></tr>
                        <tr><th>Amount(Rs.)</th><td>${rdata.amount}</td></tr>
                        <tr><th>Charges(Rs.)</th><td>${rdata.charges}</td></tr>
                        <tr><th>UTR No</th><td>${rdata.utrno}</td></tr>
                        <tr><th>Status</th><td>${rdata.status}</td></tr>
                    </table>
                `;
                $('#receipt .modal-body').html(receiptHtml);
                $('#receipt').modal('show');
                $('#otpVerfy').modal('hide');
            } else {
                Swal.fire(
                    'Transaction Failed!',
                    r.msg,
                    'error'
                );
            }
        }).fail(function() {
            clicked.prop('disabled', false);
            $('#cover-spin').hide();
            Swal.fire(
                'Oops!',
                'Something went wrong, please try again later.',
                'error'
            );
        });
    });


 document.getElementById('inputamount').addEventListener('keyup', function() {
        let amount = this.value; 
        let csrfToken = document.querySelector('input[name="_token"]').value; 
        if (amount && !isNaN(amount)) {
            
            $.ajax({
                url: "{{ route('charges') }}",
                method: "POST",
                data: {
                    _token: csrfToken,
                    amount: amount
                },
                success: function(response) {
                    if (response.status === 'SUCCESS') {
                        if(response.msg=="charges not set"){
                            $('#btntxn').hide();
                            Swal.fire(
                                        'Oops!',
                                        'Please Contact to Admin ! Set Charges on DMT .',
                                        'error'
                                    );
                        }else{
                            document.getElementById('chargeResponse').innerHTML = `<p>Charge(Rs.): ${response.msg}</p>`;
                        
                            $('#btntxn').show();
                        }
                        
                    } else {
                        document.getElementById('chargeResponse').innerHTML = `<p>Something went wrong!</p>`;
                    }
                },
                error: function() {
                    document.getElementById('chargeResponse').innerHTML = `<p>Error with the request!</p>`;
                }
            });
        }
    });






</script>

 <script>
  document.addEventListener('DOMContentLoaded', function() {
    document.querySelector('.dmt-logout').addEventListener('click', function() {
      window.location.href = "{{ route('dmtp') }}";
    });
  });
</script>




 <!-- Select2 CSS (put in head ideally) -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>

<!-- Select2 JS (must be AFTER jQuery) -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
  // DEBUG: run these in console if unsure
  console.log('jQuery present?', typeof jQuery !== 'undefined' ? jQuery.fn.jquery : 'NO jQuery');
  console.log('select2 present?', (typeof jQuery !== 'undefined' && typeof jQuery.fn.select2 !== 'undefined') ? 'YES' : 'NO');
  console.log('bank element exists?', !!document.getElementById('bankid'));

  // Initialize when modal opens (fixes hidden element issues & z-index within modal)
  $('#exampleModal').on('shown.bs.modal', function () {
    if (!$.fn.select2) { console.error('Select2 not loaded'); return; }

    var $bank = $('#bankid');
    if ($bank.data('select2')) {
      $bank.select2('destroy'); // clean up if previously initialized
    }

    $bank.select2({
      placeholder: 'Select or search a bank',
      allowClear: true,
      width: '100%',
      dropdownParent: $('#exampleModal') // <-- very important for modals
    });
  });

  // If select is outside modal, init on document ready
  $(document).ready(function() {
    if ($('#bankid').length && $('#bankid').closest('.modal').length === 0) {
      if ($.fn.select2) {
        $('#bankid').select2({
          placeholder: 'Select or search a bank',
          allowClear: true,
          width: '100%'
        });
      }
    }
  });
</script>

<!-- Optional CSS tweaks so Select2 looks like Bootstrap -->
<style>
.select2-container--default .select2-selection--single {
  height: calc(1.5em + .75rem + 2px) !important;
  padding: .375rem .75rem !important;
  border-radius: .375rem !important;
  border: 1px solid #ced4da !important;
}
.select2-selection__rendered { line-height: 1.5 !important; }
.select2-container--default .select2-selection--single .select2-selection__clear {
	 
	display: none;
}
</style>
