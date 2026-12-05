@include('users.header')
<head>
  <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<style>
.loader-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.1); 
  backdrop-filter: blur(2px); 
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 9999;
}

.loader {
  width: 50px;
  padding: 8px;
  aspect-ratio: 1;
  border-radius: 50%;
  background: #25b09b;
  --_m: 
    conic-gradient(#0000 10%,#000),
    linear-gradient(#000 0 0) content-box;
  -webkit-mask: var(--_m);
          mask: var(--_m);
  -webkit-mask-composite: source-out;
          mask-composite: subtract;
  animation: l3 1s infinite linear;
}

@keyframes l3 {
  to {
    transform: rotate(1turn);
  }
}
</style>


        <div class="loader-overlay">
          <div class="loader"></div>
        </div>

        <div class="container-fluid">
          <div class="card bg-light-info shadow-none position-relative overflow-hidden">
            <div class="card-body px-4 py-3">
              <div class="row align-items-center">
                <div class="col-9">
                  <h4 class="fw-semibold mb-8">Aadhar Enabled Payment System</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item"><a class="text-muted" href="/">Dashboard</a></li>
                      <li class="breadcrumb-item" aria-current="page">e-KYC OTP Verification</li>
                    </ol>
                  </nav>
                </div>
                <div class="col-3">
                  <div class="text-center mb-n5">  
                    <img src="{{url('assets')}}/images/aeps-logo.png" alt="" class="img-fluid mb-n4">
                  </div>
                </div>
              </div>
            </div>
          </div>
         
   @if(!$useronboad || $useronboad->service_status != '1')

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    
             <?php /*?>   <ul>
    <li>Status: {{ $apiresponse['status'] ?? 'N/A' }}</li>
    <li>Message: {{ $apiresponse['message'] ?? 'N/A' }}</li>
    <li>Reason: {{ $apiresponse['data']['reason'] ?? 'N/A' }}</li>
</ul>
     
                   <?php */?> 
                   
@php 

$apiresponse['status'] = 0;
@endphp

@if(isset($apiresponse['status'] ) && ($apiresponse['status'] ==0))
    <form method="POST" action="{{ url('/eko-aeps-otpverify') }}" enctype="multipart/form-data" id="onboardForm"> 
    
    <input type="hidden" name="otp_ref_id" id="otp_ref_id" value="{{$apiresponse['data']['otp_ref_id']}}"  />
     
      <input type="hidden" name="reference_tid" id="reference_tid" value="{{$apiresponse['data']['reference_tid']}}"  />
                  
                        @csrf
                        
                          
               <div class="mb-3 row ">
               
                 
           
                
               <div class="alert alert-success" role="alert">
               
               
               
 Please Enter OTP send on your Addhar Numebr is XXXXXXXX - {{ substr($useronboad->aadhar, -4) }}
</div>
               
             <div class="col-lg-12">
                            <label class="col-lg-12 col-form-label">OTP  <span class="text-danger">*</span></label>
                            <div class="col-lg-12">
                             <input type="text" class="form-control" name="otp" id="otp" placeholder="Please Enter OTP send on your Addhar Numebr is XXXXXXXX - {{ substr($useronboad->aadhar, -4) }}">
                                <div class="invalid-feedback">OTP</div>
             
                            </div>
                        </div>
                        
                         
                        
               
               
               </div>          





                         
                        
                        
                        
                         
                        
                        

                         
 
              
  
                        
                  
                        
                        
                        
                        
                        
                        
                        
                        

                        <div class="mb-3 row">
                            <div class="col-lg-2"></div>
                            <div class="col-lg-6">
                                <button type="button" id="onboardA" class="btn btn-outline-primary w-100">Verify OTP</button>
                            </div>
                             <div class="col-lg-4"></div>
                        </div>
                    </form>
    
    
@else


 
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <h6>NOTE</h6>
                    <p class="text-danger">{{$apiresponse['message']}}</p>

                 <p class="text-danger">{{$apiresponse['data']['reason']}}</p>

                </div>
            </div>
        </div>
    </div>
@endif  

                   
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                </div>
            </div>
        </div>
    </div>
@else
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <h6>NOTE</h6>
                    <p class="text-danger">You have already initiated onboarding. You can check your current status below:</p>

                    <div class="row justify-content-center mt-3">
                        <div class="col-lg-4">
                            <button class="btn btn-outline-primary w-100" id="checkStatus">Check Onboard Status</button>
                        </div>
                        
                        <div class="col-lg-4">
                            <a href="aeps-Activate"><button class="btn btn-outline-primary w-100" >Onboard Activation</button></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif

        </div>
        
<script>
$(document).ready(function() {
    $("#checkStatus").click(function() {
        $.ajax({
            url: "{{ route('aeps.OnboardStauts') }}", 
            type: "POST",
            dataType: "json",
            headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            success: function(response) {
                console.log(response);
                Swal.fire({
                    title: "Response Received",
                    text: response.message,
                    icon: "info",
                    confirmButtonText: "OK" 
                }).then(() => {
                                if (response.url) {
                                    window.open(response.url, '_blank'); 
                                }
                                 location.reload(); 
                            });
                           
            },
            error: function(xhr, status, error) {
                console.error("Error: ", error);
                Swal.fire({
                    title: "Error!",
                    text: "Request failed. Check console for details.",
                    icon: "error",
                    confirmButtonText: "OK"
                });
            }
        });
    });
});
</script>
<script>
$('.loader-overlay').hide();
 $(document).ready(function () {
	 
	  let onboardBtn = $('#onboardA');
let originalBtnText = onboardBtn.html();
	 
	 
	 
    $("#onboardA").on("click", function (event) {
        event.preventDefault();

        let form = document.getElementById('onboardForm');
        let formData = new FormData(form);

        let isValid = true;
        $(".invalid-feedback").text("");
        $(".form-control").removeClass("is-invalid");

       

        if ($('#otp').val() == "") {
            $('#otp').addClass('is-invalid');
            $('#otp').siblings(".invalid-feedback").text("otp is required.");
            isValid = false;
        }
		 
		
		 // Validate PAN, Aadhar Front & Back images
    


var latitude = $("#latitude").val();
var longitude = $("#longitude").val();


        $.ajax({
            url: '/eko-aeps-otpverify',
            type: 'POST',
            data: formData,
            processData: false, // Important!
            contentType: false, // Important!
            beforeSend: function () {
					$('#cover-spin').show();
					onboardBtn.prop('disabled', true).html('Please wait...');
				},
            success: function (response) {
               $('#cover-spin').hide();
        onboardBtn.prop('disabled', false).html(originalBtnText);

                if (response.status === "SUCCESS") {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.msg,
                        confirmButtonColor: '#28a745',
                    }).then(() => {
                        if (response.redurl) {
                            window.open(response.redurl, '_blank');
                        }
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: response.message || 'Something went wrong!',
                        confirmButtonColor: '#d33',
                    });
                }
            },
            error: function (xhr) {
                $('#cover-spin').hide();
        onboardBtn.prop('disabled', false).html(originalBtnText);
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: xhr.responseJSON?.message || "An unexpected error occurred.",
                    confirmButtonColor: '#d33',
                });
            }
        });
    });
});

</script>

@include('users.footer')