@include('users/header')

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}"> 
</head>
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
        display: flex; /* Added to center the spinner */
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
     
<div id="cover-spin"></div>

@if(!session('dmobile') || !session('stateresp') ||!session('ekyc_id') )
    <script>
        window.location.href = "{{ route('user.dmt') }}";
    </script>
@endif

 
<div class="container-fluid">
  <div class="card bg-light-info shadow-none position-relative overflow-hidden">
    <div class="card-body px-4 py-3">
      <div class="row align-items-center">
        <div class="col-9">
          <h4 class="fw-semibold mb-8">Register Remitter</h4>
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a class="text-muted" href="/">Dashboard</a></li>
              <li class="breadcrumb-item" aria-current="page">DMT</li>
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

</div>


<div class="row">
    <div class="col-md-4 mx-auto">
        <div class="card">
            <div class="card-body" id="divcon">
                <form id="dmtregform" enctype="multipart/form-data" class="row g-3" method="POST">
                    @csrf
                    <input type="hidden" id="mobile" name="mobile" value="{{session('dmobile')}}">
                    <input type="hidden" id="stateresp" name="stateresp" value="{{session('stateresp')}}">
					<input type="hidden" id="ekyc_id" name="ekyc_id" value="{{session('ekyc_id')}}">
					
                    <div class="col-md-6">
                        <label for="inputFirstName" class="form-label">First Name</label>
                        <div class="input-group"> 
                            <span class="input-group-text bg-transparent"><i class="ti ti-user"></i></span>
                            <input value="" type="text" name="firstname" class="form-control border-start-0" id="inputFirstName" placeholder="First Name">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="inputLastName" class="form-label">Last Name</label>
                        <div class="input-group"> 
                            <span class="input-group-text bg-transparent"><i class="ti ti-user"></i></span>
                            <input value="" type="text" name="lastname" class="form-control border-start-0" id="inputLastName" placeholder="Last Name">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <label for="inputAddress" class="form-label">Address</label>
                        <div class="input-group"> 
                            <span class="input-group-text bg-transparent"><i class="ti ti-map-pin"></i></span>
                            <input value="" type="text" name="address" class="form-control border-start-0" id="inputAddress" placeholder="Address">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <label for="inputPincode" class="form-label">Pincode</label>
                        <div class="input-group"> 
                            <span class="input-group-text bg-transparent"><i class="ti ti-device-mobile-check"></i></span>
                            <input value="" type="text" name="pincode" class="form-control border-start-0" id="inputPincode" placeholder="Pincode">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <label for="inputDOB" class="form-label">Date Of Birth</label>
                        <div class="input-group"> 
                            <span class="input-group-text bg-transparent"><i class="ti ti-calendar"></i></span>
                            <input value="" type="date" name="dob" class="form-control border-start-0" id="inputDOB" placeholder="Date of Birth">
                        </div>
                    </div>
                    <hr>
                    <div class="col-md-12">
						<label for="inputOTP" class="form-label">OTP <span class="text-success">( Sent to {{session('dmobile')}} )</span> </label>
                        <div class="input-group"> 
                           <span class="input-group-text bg-transparent"><i class="ti ti-device-mobile-check"></i></span>
                            <input value="" type="text" name="otp" class="form-control border-start-0" id="inputOTP" placeholder="OTP">
                        </div>
                    </div>
                    
                    <div class="col-12">
                        <button type="button" class="dmtregister btn btn-primary px-5">Register</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
$('#cover-spin').hide();
	$('.dmtregister').click(function(e){
    e.preventDefault();  // Prevent form from submitting normally
		$('#cover-spin').show();
    
    var formData = {
        firstname: $('#inputFirstName').val(),
        lastname: $('#inputLastName').val(),
        address: $('#inputAddress').val(),
        pincode: $('#inputPincode').val(),
        dob: $('#inputDOB').val(),
        otp: $('#inputOTP').val(),
		ekyc_id: $('#ekyc_id').val(),
		stateresp: $('#stateresp').val(),
		mobile: $('#mobile').val(),
        _token: $("meta[name='csrf-token']").attr('content')  
    };
	
		var errorMessages = '';  

    if (!formData.firstname) {
        errorMessages += 'First Name is required.<br>';
    }

 
    if (!formData.lastname) {
        errorMessages += 'Last Name is required.<br>';
    }

    if (!formData.address) {
        errorMessages += 'Address is required.<br>';
    }

   
    if (!formData.pincode) {
        errorMessages += 'Pincode is required.<br>';
    } else if (!/^\d{6}$/.test(formData.pincode)) {
        errorMessages += 'Pincode must be a 6-digit number.<br>';
    }

    
    if (!formData.dob) {
        errorMessages += 'Date of Birth is required.<br>';
    }

    
    if (!formData.otp) {
        errorMessages += 'OTP is required.<br>';
    } else if (formData.otp.length < 4) {
        errorMessages += 'OTP must be at least 4 characters long.<br>';
    }

    if (errorMessages) {
		$('#cover-spin').hide();
        Swal.fire({
            icon: 'error',
            title: 'Validation Error',
            html: errorMessages,  
            confirmButtonText: 'Close'
        });
        return;  
    }
    $('#cover-spin').show();
    $.ajax({
        url: "{{ route('user.dmt.dmtkycsb') }}",  // Your route URL
        method: 'POST',
        data: formData,  // Send data as an object
        success: function(response) {
            
            if (response.status === 'ERROR') {
				$('#cover-spin').hide();
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    html: response.msg,
                    confirmButtonText: 'Close'
                });
            } else {
                $('#cover-spin').hide();
              /*  Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: response.msg || 'Registration successful!',
                    confirmButtonText: 'Close'
                });*/
				
				 Swal.fire({
                icon: 'success',
                title: 'Success',
                text: response.msg || 'Registration successful!',
                confirmButtonText: 'Close',
                timer: 5000,              // auto close after 5s
                timerProgressBar: true    // show progress bar
					}).then((result) => {
						// ✅ Redirect if user clicks "Close" OR timer ends
						if (result.isConfirmed || result.dismiss === Swal.DismissReason.timer) {
							 window.location.href = '/remit_Details';
						}
					});
				
				
				
				
				
            }
        },
        error: function(xhr, status, error) {
            $('#cover-spin').hide();
            Swal.fire({
                icon: 'error',
                title: 'An error occurred',
                text: 'Please try again later.',
                confirmButtonText: 'Close'
            });
        }
    });
});

</script>

@include('users/footer');