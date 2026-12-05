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
                      <li class="breadcrumb-item" aria-current="page">AEPS</li>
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
         
      @if(is_null($tbdata) || $tbdata->onb_status !== 'process')

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <h6>NOTE</h6>
                    <p class="text-danger">
                        Please complete your KYC (Know Your Customer) verification.<br>
                        <b>Transactions may be blocked if your registered address does not match your current location.</b>
                    </p>

                    <form method="POST" action="#">
                        @csrf

                        <div class="mb-3 row d-none">
                            <label class="col-lg-4 col-form-label">Merchant Code <span class="text-danger">*</span></label>
                            <div class="col-lg-6">
                                <input type="text" class="form-control numeric-input" name="merchantcode" id="merchantcode" value="{{ $username }}">
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-lg-4 col-form-label">Mobile <span class="text-danger">*</span></label>
                            <div class="col-lg-6">
                                <input type="text" class="form-control" name="mobile" id="mobile" placeholder="Enter mobile No">
                                <div class="invalid-feedback">Mobile</div>
                            </div>
                        </div>

                        <div class="mb-3 row d-none">
                            <label class="col-lg-4 col-form-label">is_new <span class="text-danger">*</span></label>
                            <div class="col-lg-6">
                                <input type="text" class="form-control numeric-input" value="0" name="is_new" placeholder="is_new">
                                <div class="invalid-feedback">is_new</div>
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-lg-4 col-form-label">Email <span class="text-danger">*</span></label>
                            <div class="col-lg-6">
                                <input type="email" class="form-control" name="email" id="email" placeholder="Enter email">
                                <div class="invalid-feedback">Email</div>
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-lg-4 col-form-label">Firm Name <span class="text-danger">*</span></label>
                            <div class="col-lg-6">
                                <input type="text" class="form-control numeric-input" name="firm" id="firm" placeholder="Enter firm Name">
                                <div class="invalid-feedback">Firm</div>
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <div class="col-lg-4"></div>
                            <div class="col-lg-8">
                                <button type="button" id="onboardA" class="btn btn-outline-primary w-100">OnBoard</button>
                            </div>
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
$(document).ready(function() {
    $("#onboardA").on("click", function(event) {
        event.preventDefault(); 

        var isValid = true;
        $(".invalid-feedback").text("");
        $(".form-control").removeClass("is-invalid");

        var mobile = $("input[name='mobile']").val();
        if (mobile === "") {
            $("input[name='mobile']").addClass("is-invalid");
            $("input[name='mobile']").siblings(".invalid-feedback").text("Mobile is required.");
            isValid = false;
        }

        var email = $("input[name='email']").val();
        if (email === "") {
            $("input[name='email']").addClass("is-invalid");
            $("input[name='email']").siblings(".invalid-feedback").text("Email is required.");
            isValid = false;
        } else if (!validateEmail(email)) {
            $("input[name='email']").addClass("is-invalid");
            $("input[name='email']").siblings(".invalid-feedback").text("Please enter a valid email.");
            isValid = false;
        }

        var firm = $("input[name='firm']").val();
        if (firm === "") {
            $("input[name='firm']").addClass("is-invalid");
            $("input[name='firm']").siblings(".invalid-feedback").text("Firm name is required.");
            isValid = false;
        }

        if (isValid) {
            var csrfToken = $('meta[name="csrf-token"]').attr('content'); // Get CSRF token from meta tag
            
            var postData = {
                mobile: $('#mobile').val(),
                firm: $('#firm').val(),
                email: $('#email').val(),
                _token: csrfToken // Include CSRF token
            };

            $.ajax({
                url: "/aeps-onboard",  
                type: "POST",
                data: postData,
                dataType: "json",
                beforeSend: function(xhr) {
                    xhr.setRequestHeader("X-CSRF-TOKEN", csrfToken); // Set CSRF token in request header
                    $('#cover-spin').show();
                },
               success: function(response) {
                        $('#cover-spin').hide();
                    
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
                error: function(xhr, status, error) {
                    $('#cover-spin').hide();
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: xhr.responseJSON?.message || "An unexpected error occurred.",
                        confirmButtonColor: '#d33',
                    });
                }
            });

        } else {
            Swal.fire({
                icon: 'error',
                title: 'Validation Error',
                text: 'Please fix the errors in the form.',
                confirmButtonColor: '#d33',
            });
        }
    });

    function validateEmail(email) {
        var regex = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
        return regex.test(email);
    }
});

</script>

@include('users.footer')