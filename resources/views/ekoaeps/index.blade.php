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
                      <li class="breadcrumb-item" aria-current="page">AEPS Onboard</li>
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
                    <h6>NOTE</h6>
                    <p class="text-danger">
                        Please complete your KYC (Know Your Customer) verification.<br>
                        <b>Transactions may be blocked if your registered address does not match your current location.</b>
                    </p>

                   <form method="POST" action="{{ url('/eko-aeps-onboard') }}" enctype="multipart/form-data" id="onboardForm">  
                    
                        @csrf
                        
                          
                        
<div class="mb-3 row">


 <div class="col-lg-4">

                        <div class="mb-3 row ">
                            <label class="col-lg-4 col-form-label">Shop Name <span class="text-danger">*</span></label>
                            <div class="col-lg-12">
          <?php /*?>  <select class="form-control border border-ecuzen" name="shop_type" id="shop_type">
                                    <option value="0"> Shop Type</option>
                                     @foreach($category as $dat)
                                    <option data-thumbnail="{{$dat->shop_id}}" value="{{$dat->shop_id}}">{{$dat->name}}</option>
                                    @endforeach
                                    
                                </select><?php */?>
                                
                                
                   <input type="text" class="form-control" name="shop_type" id="shop_type" placeholder="Enter Shop Name">              
                                
                                
                            </div>
                        </div>
                  
                  </div>
                  <div class="col-lg-4">
                         
<div class="mb-3 row">
                            <label class="col-lg-4 col-form-label">Pan number <span class="text-danger">*</span></label>
                            <div class="col-lg-12">
                                <input type="text" class="form-control" name="pan_number" id="pan_number" placeholder="Enter pan number">
                                <div class="invalid-feedback">Pan number</div>
                            </div>
                        </div>
              
              </div>
              
              
              
              <div class="col-lg-4">
                         
 <div class="mb-3 row">
                            <label class="col-lg-12 col-form-label">Mobile <span class="text-danger">*</span></label>
                            <div class="col-lg-12">
                                <input type="text" class="form-control" name="mobile" id="mobile" placeholder="Enter Mobile">
                                <div class="invalid-feedback">mobile</div>
                            </div>
                        </div>
              
              </div>
              
              
              
              
              </div>
           <div class="mb-3 row">   
              
              <div class="col-lg-4">
                            <label class="col-lg-4 col-form-label">first name <span class="text-danger">*</span></label>
                            <div class="col-lg-12">
                                <input type="text" class="form-control" name="first_name" id="first_name" placeholder="Enter first name">
                                <div class="invalid-feedback">First name</div>
                            </div>
                        </div>
                        
                        
                        <div class="col-lg-4">
                            <label class="col-lg-4 col-form-label">middle name <span class="text-danger">*</span></label>
                            <div class="col-lg-12">
                                <input type="text" class="form-control" name="middle_name" id="middle_name" placeholder="Enter middle name ">
                                <div class="invalid-feedback">Middle name</div>
                            </div>
                        </div>  
                        
                        
                        <div class="col-lg-4">
                            <label class="col-lg-4 col-form-label">Last Name <span class="text-danger">*</span></label>
                            <div class="col-lg-12">
                                <input type="text" class="form-control" name="last_name" id="last_name" placeholder="Enter Last name ">
                                <div class="invalid-feedback">Last Name </div>
                            </div>
                        </div>
                        
                        
                        
                        </div>
                        
                        
     
        <div class="mb-3 row">                         

<div class="col-lg-4">
                            <label class="col-lg-4 col-form-label">Email-id <span class="text-danger">*</span></label>
                            <div class="col-lg-12">
                                <input type="text" class="form-control" name="email" id="email" placeholder="Enter email-id">
                                <div class="invalid-feedback">Email-id</div>
                            </div>
                        </div>


                        
                        
                        
                <div class="col-lg-4">
    <label class="col-lg-4 col-form-label">Date Of Birth <span class="text-danger">*</span></label>
    <div class="col-lg-12">
        <input type="date" class="form-control" name="dob" id="dob" value="1992-05-10" placeholder="Enter Date Of Birth">
        <div class="invalid-feedback">Date Of Birth is required</div>
    </div>
</div>    
                        
                        
                        </div>              
                           

                        <div class="mb-3 row">
                            <label class="col-lg-4 col-form-label">Address Same As Addhar Card  <span class="text-danger">*</span></label>
                             
                        </div>
                        
                     <div class="mb-3 row">     
                         <div class="col-lg-4">
                            <label class="col-lg-4 col-form-label">State  <span class="text-danger">*</span></label>
                            <div class="col-lg-12">
            <select class="form-control border border-ecuzen" name="state_id" id="state_id">
                                    <option value="0"> State</option>
                                     @foreach($state as $dat)
                                    <option data-thumbnail="{{$dat->stateid}}" value="{{$dat->stateid}}">{{$dat->name}}</option>
                                    @endforeach
                                    
                                </select>
                            </div>
                        </div>
                        
                       <div class="col-lg-4">
                            <label class="col-lg-4 col-form-label">district <span class="text-danger">*</span></label>
                            <div class="col-lg-12">
                                <input type="text" class="form-control" name="district" id="district" placeholder="Enter district">
                                <div class="invalid-feedback">district</div>
                            </div>
                        </div>  
                        
                      <div class="col-lg-4">
                            <label class="col-lg-4 col-form-label">city <span class="text-danger">*</span></label>
                            <div class="col-lg-12">
                                <input type="text" class="form-control" name="city" id="city" placeholder="Enter city">
                                <div class="invalid-feedback">city</div>
                            </div>
                        </div>  
                        
                        </div>
                        
                         
                       <div class="mb-3 row">   
                          <div class="col-lg-4">
                            <label class="col-lg-4 col-form-label">area <span class="text-danger">*</span></label>
                            <div class="col-lg-12">
                                <input type="text" class="form-control" name="area" id="area" placeholder="Enter area">
                                <div class="invalid-feedback">area</div>
                            </div>
                        </div>   
                        
                           
                         <div class="col-lg-4">
                            <label class="col-lg-4 col-form-label">Pincode  <span class="text-danger">*</span></label>
                            <div class="col-lg-12">
                                <input type="text" class="form-control" name="pincode" id="pincode" placeholder="Enter pincode">
                                <div class="invalid-feedback">pincode</div>
                            </div>
                        </div>
                         <div class="col-lg-4">
                            <label class="col-lg-4 col-form-label">Address line <span class="text-danger">*</span></label>
                            <div class="col-lg-12">
                                <input type="text" class="form-control" name="line" id="line" placeholder="Enter Address line">
                                <div class="invalid-feedback">line</div>
                            </div>
                        </div>
                        
                        </div>
                         
                        
                        
                        
                        
                   
                        
                        
                        
                        
                        
                        
                        
                          
                        
                        
                        
                        
                        
                        
                        
                        

                        <div class="mb-3 row">
                            <div class="col-lg-2"></div>
                            <div class="col-lg-6">
                                <button type="button" id="onboardA" class="btn btn-outline-primary w-100">OnBoard</button>
                            </div>
                             <div class="col-lg-2"></div>
                        </div>
                    </form>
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

        // Simple example validation (add more for each required field)
        if ($('#shop_type').val() == "0") {
            $('#shop_type').addClass('is-invalid');
            $('#shop_type').closest('.form-group').find('.invalid-feedback').text('Shop Type is required');
            isValid = false;
        }

        if ($('#modelname').val() == "0") {
            $('#modelname').addClass('is-invalid');
            $('#modelname').closest('.form-group').find('.invalid-feedback').text('Model Name is required');
            isValid = false;
        }

        if ($('#aadhar').val() == "") {
            $('#aadhar').addClass('is-invalid');
            $('#aadhar').siblings(".invalid-feedback").text("Aadhar number is required.");
            isValid = false;
        }
		
		 if ($('#devicenumber').val() == "") {
            $('#devicenumber').addClass('is-invalid');
            $('#devicenumber').siblings(".invalid-feedback").text("device number is required.");
            isValid = false;
        }
		 if ($('#State ').val() == "0") {
            $('#State ').addClass('is-invalid');
            $('#State ').siblings(".invalid-feedback").text("State  is required.");
            isValid = false;
        }
		
		 if ($('#city').val() == "") {
            $('#city').addClass('is-invalid');
            $('#city').siblings(".invalid-feedback").text("city is required.");
            isValid = false;
        }
		 if ($('#line').val() == "") {
            $('#line').addClass('is-invalid');
            $('#line').siblings(".invalid-feedback").text("Address is required.");
            isValid = false;
        }
		if ($('#pincode').val() == "") {
            $('#pincode').addClass('is-invalid');
            $('#pincode').siblings(".invalid-feedback").text("pincode is required.");
            isValid = false;
        }
		
		if ($('#pan_number').val() == "") {
            $('#pan_number').addClass('is-invalid');
            $('#pan_number').siblings(".invalid-feedback").text("pan number is required.");
            isValid = false;
        }
		if ($('#mobile').val() == "") {
            $('#mobile').addClass('is-invalid');
            $('#mobile').siblings(".invalid-feedback").text("mobile number is required.");
            isValid = false;
        }
		if ($('#first_name').val() == "") {
            $('#first_name').addClass('is-invalid');
            $('#first_name').siblings(".invalid-feedback").text("first name is required.");
            isValid = false;
        }
		/*if ($('#middle_name').val() == "") {
            $('#middle_name').addClass('is-invalid');
            $('#middle_name').siblings(".invalid-feedback").text("midddle name is required.");
            isValid = false;
        }*/
		if ($('#last_name').val() == "") {
            $('#last_name').addClass('is-invalid');
            $('#last_name').siblings(".invalid-feedback").text("last name is required.");
            isValid = false;
        }
		if ($('#email').val() == "") {
            $('#email').addClass('is-invalid');
            $('#email').siblings(".invalid-feedback").text("Email-id is required.");
            isValid = false;
        }
		
		if ($('#dob').val() == "") {
            $('#dob').addClass('is-invalid');
            $('#dob').siblings(".invalid-feedback").text("dob is required.");
            isValid = false;
        }
		if ($('#district').val() == "") {
            $('#district').addClass('is-invalid');
            $('#district').siblings(".invalid-feedback").text("district is required.");
            isValid = false;
        }
		if ($('#area').val() == "") {
            $('#area').addClass('is-invalid');
            $('#area').siblings(".invalid-feedback").text("area is required.");
            isValid = false;
        }
		
		
		 // Validate PAN, Aadhar Front & Back images
   /* const imageFields = [
        { id: 'pan_card', name: 'PAN Card' },
        { id: 'aadhar_front', name: 'Aadhar Front' },
        { id: 'aadhar_back', name: 'Aadhar Back' }
    ];

    imageFields.forEach(field => {
        const fileInput = document.getElementById(field.id);
        const file = fileInput.files[0];
        if (!file) {
            $(fileInput).addClass('is-invalid');
            $(fileInput).siblings(".invalid-feedback").text(`${field.name} image is required`);
            isValid = false;
        } else if (!['image/jpeg', 'image/jpg', 'image/png'].includes(file.type)) {
            $(fileInput).addClass('is-invalid');
            $(fileInput).siblings(".invalid-feedback").text(`${field.name} must be JPG, JPEG, or PNG`);
            isValid = false;
        }
    });*/

        if (!isValid) {
            Swal.fire({
                icon: 'error',
                title: 'Validation Error',
                text: 'Please correct the highlighted errors.',
                confirmButtonColor: '#d33',
            });
            return;
        }

        $.ajax({
            url: '/eko-aeps-onboard',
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
                        text: response.msg || 'Something went wrong!',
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