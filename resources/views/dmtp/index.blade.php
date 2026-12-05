@include('users/header')
<meta name="csrf-token" content="{{ csrf_token() }}">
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
<div class="container-fluid">
  <div class="card bg-light-info shadow-none position-relative overflow-hidden">
    <div class="card-body px-4 py-3">
      <div class="row align-items-center">
        <div class="col-9">
          <h4 class="fw-semibold mb-8">Domestic Money Transfer</h4>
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

  <div id="content">
    <div class="row">
      <div class="col-lg-3"></div>
      <div class="col-lg-6">
        <!-- Money Transfer Login Form -->
        <div class="card">
          <div class="card-body">
            <h5>Money Transfer Login</h5>
            @if(session('error'))
                <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

            <div class="card-body" id="divcon">
                <span id="msg"></span>
              <form id="dmtform" action="#" class="row g-3" method="post">
                @csrf
                <div class="col-md-12">
                  <label for="mobileno" class="form-label">Enter Mobile Number</label>
                  <div class="input-group">
                    <span class="input-group-text bg-transparent"><i class="ti ti-device-mobile-check"></i></span>
                    <input value="{{ old('mobile') }}" type="number" name="mobile" class="form-control border-start-0" id="mobileno" placeholder="Mobile Number" maxlength="10" >
                  </div>
                </div>

                <div id="aadhaarv">
                  <div class="col-md-12">
                    <label for="aadhaarno" class="form-label">Enter Aadhaar No.</label>
                    <div class="input-group">
                      <span class="input-group-text bg-transparent"><i class="ti ti-device-mobile-check"></i></span>
                      <input value="{{ old('aadhar') }}" type="number" name="aadhar" class="form-control border-start-0" id="aadhaarno" placeholder="Aadhaar Number" maxlength="12" >
                    </div>
                  </div>

                  <br>
                  <div class="col-12">
                    <button type="button" class="dotxn btn btn-primary px-5">Aadhaar Verify</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>






<script>
  $('#aadhaarv').hide();
  $('#cover-spin').hide();

  $(document).ready(function () {
    var csrfToken = $('meta[name="csrf-token"]').attr('content');

    $('#mobileno').on('keyup', function () {
      var mobileno = $(this).val();
	  
   var latitude = $("#latitude").val();
    var longitude = $("#longitude").val();
	// ✅ If latitude or longitude is empty, assign default values
if (!latitude) {
    latitude = "28.6139";   // Default latitude (Delhi)
}
if (!longitude) {
    longitude = "77.2090";  // Default longitude (Delhi)
}
   
// alert(latitude);

      if (mobileno.length === 10 && $.isNumeric(mobileno)) {
        $('#cover-spin').show();
        $.ajax({
          url: "{{ route('dmt.dmtremmitercheck') }}",
          type: 'POST',
          data: {
            mobileNo: mobileno,
			lat:latitude,
			long:longitude,
          },
          headers: {
            'X-CSRF-TOKEN': csrfToken
          },
          success: function (response) {
            if (response.msg === "code1101") {
              $('#cover-spin').hide();
              $('#aadhaarv').show();
            } else if (response.msg === "code1102") {
              $('#cover-spin').hide();
              window.location.href = '/remit_Details';
            } else if (response.msg === "code1103") {
              $('#cover-spin').hide();
              window.location.href = '/newkyc';
            } else {
              $('#cover-spin').hide();
              Swal.fire({
                icon: 'error',
                title: 'Oops...',
                html: response.msg,
                confirmButtonText: 'Close'
              });
            }
          },
          error: function (xhr, status, error) {
            $('#cover-spin').hide();
            console.error('AJAX Error:', error);
          }
        });
      }
    });
  });

$(document).ready(function () {
    $(".dotxn").on("click", function () {
        $('#cover-spin').show();
        
        var mobile = $("#mobileno").val().trim();
        var aadhaar = $("#aadhaarno").val().trim();

        var calldata = {
            mobile: mobile,
            aadhaar: aadhaar
        };

       captureFingerdmt('/dmtkyc', calldata);
       
            
    });
});



</script>

@include('users/footer');
