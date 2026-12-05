@include('users/header')
<style>
   .no-scrollbar::-webkit-scrollbar {
   display: none;
   }

    /* Spinner styles */
    .spinner {
        border: 8px solid #f3f3f3;
        border-top: 8px solid #3498db;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        animation: spin 1.5s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* Overlay with background blur */
    .spinner-overlay {
        display: none; /* Hidden by default */
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5); /* Semi-transparent black background */
        z-index: 9999; /* Ensure it appears above other content */
        justify-content: center;
        align-items: center;
        display: flex;
        backdrop-filter: blur(5px); /* Apply background blur */
    }

    /* Content styles */
    .content {
        padding: 20px;
    }
    .select-2-bank span.select2.select2-container.select2-container--default {
    width: 100% !important;
}

   
  
  
</style>
 <head>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
</head>


<div class="container-fluid">
          <div class="card bg-light-info shadow-none position-relative overflow-hidden">
            <div class="card-body px-4 py-3">
              <div class="row align-items-center">
                <div class="col-9">
                  <h4 class="fw-semibold mb-8">Kyc Wallet</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item"><a class="text-muted" href="/">Dashboard</a></li>
                      <li class="breadcrumb-item" aria-current="page">Transfer</li>
                    </ol>
                  </nav>
                </div>
                <div class="col-3">
                  <div class="text-center mb-n5">  
                    <img src="{{url('assets')}}/images/dmtlogo.png" alt="" class="img-fluid mb-n4">
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div id="content">
            <div class="spinner-overlay">
                <div class="spinner"></div>
            </div>
            <div class="row">
                  <div class="col-lg-6" id="mobileOOTP">
                        <div class="card">
                          <div class="card-body">
                              
                            
                            <!--<p class="card-subtitle mb-3">-->
                            <!--  made with bootstrap elements-->
                            <!--</p>-->
                            <form class="">
                                @if (session('error'))
                                    <div class="alert alert-danger">
                                        {{ session('error') }}
                                    </div>
                                @endif
                                
                                @if ($errors->any())
                                        <div class="alert alert-danger">
                                            <ul>
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif

                                  <div class="form-floating mb-3">
                                    <input type="text" class="form-control border border-ecuzen numeric-input" placeholder="Enter Your Mobile Number" id="phone" name="phone" maxlength="10"/>
                                    <label ><i class="ti ti-device-mobile-check me-2 fs-4 text-eczn-blue"></i><span class="border-start line-eczn ps-3" ></span >Enter Your mobile Number</label >
                                  </div>
                              
                                <div class="form-floating mb-3" id="otp-field" style="display:none;">
                                    <input type="text" class="form-control border border-ecuzen numeric-input" placeholder="Enter OTP" id="otp" maxlength="6"/>
                                    <label><i class="ti ti-device-mobile-check me-2 fs-4 text-eczn-blue"></i><span class="border-start line-eczn ps-3"></span>Enter Your OTP</label>
                                </div>
                                                              
                              <div class="d-md-flex align-items-center">
                                <div class="mt-3 mt-md-0 mx-auto">
                                  <button type="button" id="send-otp-btn" class="btn btn-blue font-medium rounded-pill px-4 sentOTP" >
                                    <div class="d-flex align-items-center text-white">
                                      <i class="ti ti-send me-2 fs-4"></i>
                                     Continue
                                    </div>
                                  </button>
                                  <button type="button" style="display:none;"  id="verify-otp-btn" class="btn btn-blue font-medium rounded-pill px-4 sentOTP" >
                                    <div class="d-flex align-items-center text-white">
                                      <i class="ti ti-send me-2 fs-4"></i>
                                      Verify OTP
                                    </div>
                                  </button>
                                </div>
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                       <div class="col-lg-6" id="aadhaarOOTP">
                           <div class="card">
                                <div class="card-body">
                                    <h5>User Kyc Details</h5>
                                     <div class="modal-body">
                                            <form method="post">
                                                    <div class="row">
                                                         <div class="col-md-12">
                                                            <div class="mb-3 contact-email">
                                         <input  type="text" class="form-control" name="aadhaarNO" id="aadhaarNO" placeholder="Enter Aadhaar No" maxlength="12" minlength="12" pattern="\d{4}-\d{4}-\d{4}" required >
                                                            <span class="validation-text text-danger"></span>
                                                            </div>
                                                        </div>
                                                         
                                                        <div class="form-floating mb-3" id="otp-aadhaarP" style="display:none;">
                                                            <input type="text" class="form-control border border-ecuzen numeric-input" placeholder="Enter OTP" id="otp-aadhaar" maxlength="6"/>
                                                            <label><i class="ti ti-device-mobile-check me-2 fs-4 text-eczn-blue"></i><span class="border-start line-eczn ps-3"></span>Enter Your OTP</label>
                                                        </div>
                                                        
                                                        <!--<div class="form-floating mb-3" id="pancard" style="display:none;">-->
                                                        <!--    <input type="text" class="form-control border border-ecuzen" placeholder="Enter PAN Card" id="pan" maxlength="10"/>-->
                                                        <!--    <label><i class="ti ti-device-mobile-check me-2 fs-4 text-eczn-blue"></i><span class="border-start line-eczn ps-3"></span>Enter PAN Card No</label>-->
                                                        <!--</div>-->
                                                    </div>
                                                    <div class="modal-footer">
                                                    <button type="button" class="btn btn-blue font-medium rounded-pill px-4" id="aadhaarVerifyOTP" >
                                                        <div class="d-flex align-items-center text-white">
                                                          <i class="ti ti-send me-2 fs-4"></i>
                                                          Aadhaar Send OTP
                                                        </div>
                                                    </button>
                                                    <button type="button" style="display:none;" class="btn btn-blue font-medium rounded-pill px-4" id="verifyAadhaar" >
                                                        <div class="d-flex align-items-center text-white">
                                                          <i class="ti ti-send me-2 fs-4"></i>
                                                          Aadhaar OTP Verify
                                                        </div>
                                                    </button>
                                                    </div>
                                        </div>
                                        
                                     </form>
                                </div>
                            </div>
                       </div>
                 </div>
          </div>
</div>

<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static"  data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true" >
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header d-flex align-items-center">
                <h4 class="modal-title" id="myLargeModalLabel1">Request Processing</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" ></button>
            </div>
            <div class="modal-body">
                <form method="post" action="{{route('oottp')}}">
                    @csrf
                    <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3 contact-email">
                                    <input type="text"  class="form-control" name="name" id="uname" placeholder="Enter Name">
                                    <span class="validation-text text-danger"></span>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3 contact-email">
                                    <input type="text"  class="form-control" name="pin" id="pin" placeholder="Enter Pin">
                                    <span class="validation-text text-danger"></span>
                                    </div>
                                </div>
                    </div>
                    
                    <input type="hidden"  class="form-control" name="phone" id="phone1" >
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-blue font-medium rounded-pill px-4" >
                    <div class="d-flex align-items-center text-white">
                      <i class="ti ti-send me-2 fs-4"></i>
                      Submit
                    </div>
                </button>
            <button type="button" class="btn btn-light-danger text-danger font-medium waves-effect text-start" data-bs-dismiss="modal"> Close </button>
            </div>
             </form>
        </div>
    </div>
</div>

<!-- After Payment receipt Modal -->
<div class="modal fade" id="pop-tool-modal" tabindex="-1" aria-labelledby="vertical-center-modal" aria-hidden="true" data-bs-backdrop="static"  data-bs-keyboard="false" >
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header d-flex align-items-center">
                <h4 class="modal-title" id="myLargeModalLabel">
                    Receipt
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" ></button>
            </div>
            <div class="modal-body" id="receipt-data">

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-danger text-danger font-medium waves-effect text-start" data-bs-dismiss="modal" > Close </button>
            </div>
        </div>
    </div>
</div>
    <script>
        $('#aadhaarNO').keyup(function() {
            var aadhaarNO = $(this).val();  
            if (aadhaarNO.length === 12) {
                $.ajax({
                    url: "{{route('aadhaarcheck')}}", 
                    method: 'GET',
                    data: { aadhaarno: aadhaarNO },
                    success: function(response) {
                        if(response.status === 'success') {
                             $(".spinner-overlay").hide();
                                success(response.message);
                                
                        } else {
                           
                             $(".spinner-overlay").hide();
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                            $(".spinner-overlay").hide();
                            console.error("AJAX error:", textStatus, errorThrown);  // Debugging
                            var errorMessage = JSON.parse(jqXHR.responseText || "Something went wrong!");
                            if(errorMessage.m==null){
                                 $('#aadhaarVerifyOTP').show();
                            }else{
                                 $('#aadhaarOOTP').show();
                                  $('#mobileOOTP').hide();
                                error(jqXHR.responseText);
                                const base64Message = btoa(errorMessage.m);
                                 window.location.href = '/xpayoutpay/' + encodeURIComponent(base64Message);
                                
                            }
                        },
                });
                
                
            } else {
                $('#aadhaarVerifyOTP').hide();
            }
        });
        
         $('#phone').keyup(function() {
            var phone = $(this).val();  
            if (phone.length === 10) {
                $('#send-otp-btn').show();
            } else {
                $('#send-otp-btn').hide();
            }
        });
        
    </script>

<script>
 $('#send-otp-btn').hide();
 $(".spinner-overlay").hide();
 $('#aadhaarOOTP').hide();
  $('#aadhaarVerifyOTP').hide();
$(document).ready(function() {
    $('#send-otp-btn').on('click', function() {
         $(".spinner-overlay").show();
        var phoneNumber = $('#phone').val();
        if(phoneNumber.length !== 10) {
            alert('Please enter a valid phone number.');
            return;
        }
       
        $.ajax({
            url: "{{route('kycxpress')}}", 
            method: 'GET',
            data: { phone: phoneNumber },
            success: function(response) {
                if(response.status === 'error') {
                    $('#phone-field').hide();
                    $('#otp-field').show();
                    $('#send-otp-btn').hide();
                    $('#verify-otp-btn').show();
                     $(".spinner-overlay").hide();
                        success(response.message);
                        
                } else {
                    error(response.mdata);
                     $(".spinner-overlay").hide();
                  
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                    $(".spinner-overlay").hide();
                    console.error("AJAX error:", textStatus, errorThrown);  // Debugging
                    var errorMessage = JSON.parse(jqXHR.responseText || "Something went wrong!");
                
                    if(errorMessage.vdata){
                         $('#aadhaarOOTP').show();
                          $('#mobileOOTP').hide();
                        error(jqXHR.responseText);
                    }else{
                         $('#aadhaarOOTP').show();
                          $('#mobileOOTP').hide();
                        error(jqXHR.responseText);
                         setTimeout(function() {
                            const base64Message = btoa(errorMessage.mdata);  // Use errorMessage.mdata
                            window.location.href = '/xpayoutpay/' + encodeURIComponent(base64Message);
                        }, 1000);  
                    }
                },
        });
    });

    
   $('#verify-otp-btn').on('click', function() {
       $(".spinner-overlay").show();
        var otp = $('#otp').val();
        var phone = $('#phone').val();
        if(otp.length !== 6) {
            alert('Please enter a valid OTP.');
            return;
        }
        $.ajax({
            url: "{{route('kycxpressverify')}}",  
            method: 'POST',
            data: { 
                'otp': otp,
                 'phone':phone,
                 '_token' : '{{csrf_token()}}',
            },
            success: function(response) {
                if(response.status === 'success') {
                     $('#aadhaarOOTP').show();
                     $('#mobileOOTP').hide();
                      $(".spinner-overlay").hide();
                   success(response.message);
                    
                } else {
                    $('#aadhaarOOTP').hide();
                     $(".spinner-overlay").hide();
                   error(response.message);
                }
            },
           error: function(jqXHR, textStatus, errorThrown) {
                    $(".spinner-overlay").hide();
                    console.error("AJAX error:", textStatus, errorThrown);  
                    var errorMessage = JSON.parse(jqXHR.responseText || "Something went wrong!");
                    if(errorMessage.mdata==null){
                        error(jqXHR.responseText);
                    }else{
                      error(jqXHR.responseText);
                    }
                },
        });
    });
    
   $('#aadhaarVerifyOTP').on('click', function() {
       $(".spinner-overlay").show();
                var aadhaarno = $('#aadhaarNO').val();
                if(aadhaarno.length !== 12) {
                    alert('Please enter a valid Aadhaar No.');
                    return;
                }
                $.ajax({
                    url: "{{route('aadhaarOOTP')}}",  
                    method: 'POST',
                    data: { 
                        'aadhaarno': aadhaarno,
                         '_token' : '{{csrf_token()}}',
                    },
                    success: function(response) {
                        if(response.status === 'success') {
                            
                          $('#aadhaarVerifyOTP').hide();
                          $('#otp-aadhaarP').show();
                        
                          $('#verifyAadhaar').show();
                           $(".spinner-overlay").hide();
                           success(response.message);
                           
                        } else {
                             $(".spinner-overlay").hide();
                              error(response.message);
                           
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                    $(".spinner-overlay").hide();
                    console.error("AJAX error:", textStatus, errorThrown);  // Debugging
                    var errorMessage = jqXHR.responseText || "Something went wrong!";
                    if(errorMessage.mdata==null){
                        error(jqXHR.responseText);
                    }else{
                      error(jqXHR.responseText);
                      
                    }
                    }
                });
            });

    $('#verifyAadhaar').on('click', function() {
                $(".spinner-overlay").show();
                var aotp = $('#otp-aadhaar').val();
                if(aotp.length !== 6 ) {
                    alert('Please Enter valid Details.');
                    return;
                    $('#aadhaarOOTP').hide();
                }
                $.ajax({
                    url: "{{route('aadhaarVerifyOtp')}}",  
                    method: 'POST',
                    data: { 
                        'aotp': aotp,
                        '_token' : '{{csrf_token()}}',
                    },
                    success: function(response) {
                        if(response.status === 'success') {
                             $('#aadhaarOOTP').hide();
                              $(".spinner-overlay").hide();
                             success(response.message);
                               setTimeout(function() {
                                        const base64Message = btoa(response.mob);
                                        window.location.href = '/xpayoutpay/' + encodeURIComponent(base64Message);
                                    }, 3000);
                        } else {
                           error(response.message);
                            $(".spinner-overlay").hide();
                        }
                    },
                     error: function(jqXHR, textStatus, errorThrown) {
                        $(".spinner-overlay").hide();
                        console.error("AJAX error:", textStatus, errorThrown);  // Debugging
                        var errorMessage = jqXHR.responseText || "Something went wrong!";
                        error(errorMessage);
                    }
                });
            });
        });
  
</script>
<script>
  
$(".verify").click(function(){
            var account = $("#a-account").val();
            var ifsc = $("#a-ifsc").val();
            if(account == "" || ifsc == "")
            {
                info('Please share all data');
                return;
            }
            $.ajax({
                url : "{{route('accountVerify')}}",
                method : 'post',
                data : {
                    "account" : account,
                    "ifsc" : ifsc,
                    "_token" : "{{csrf_token()}}"
                },
                success:function(data)
                {
                    if(data.status == 'SUCCESS')
                    {
                        success(data.message);
                        $("#a-name").val(data.name);
                    }
                    else
                    error(data.message);
                }
            })
        })

var numericInputs = document.getElementsByClassName('numeric-input');
    for (var i = 0; i < numericInputs.length; i++) {
        numericInputs[i].addEventListener('input', function(event) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    }
</script>
@include('users/footer')

