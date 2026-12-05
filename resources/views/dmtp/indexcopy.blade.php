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

      if (mobileno.length === 10 && $.isNumeric(mobileno)) {
        $('#cover-spin').show();
        $.ajax({
          url: "{{ route('dmt.dmtremmitercheck') }}",
          type: 'POST',
          data: {
            mobileNo: mobileno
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
            aadhaar: aadhaar,
            ttfa: 'ttfa'
        };

       createSignal('/dmtkyc', calldata);
       
            
    });
});


 
function createSignal(url, calldata) {
    $('#cover-spin').show();
    return new Promise((resolve, reject) => {
        var type = calldata.ttfa;
        var sendingdata = calldata;
        var dataSendurl = url;
        var finalUrl = "";
        var SuccessFlag = 0;
        var primaryUrl = "http://127.0.0.1:";
        var MethodCapture = "";

        // Discover RD service
        function discoverRDService() {
            return new Promise((resolve, reject) => {
                for (var i = 11100; i <= 11120; i++) {
                    $.ajax({
                        type: "RDSERVICE",
                        async: false, // Consider async: true if you want better performance
                        crossDomain: true,
                        dataType: "xml",
                        url: primaryUrl + i.toString(),
                        contentType: "text/xml; charset=\"utf-8\"",
                        success: function (data) {
                            var CmbData2 = $(data).find('RDService').attr('info');
                            var status = $(data).find('RDService').attr('status');

                            if (RegExp('\\b' + 'Mantra' + '\\b').test(CmbData2)) {
                                MethodCapture = $(data).find('Interface').eq(0).attr('path');
                                $("#hdnDevice").val('mantra');
                            }

                            if (status === "READY") {
                                finalUrl = primaryUrl + i.toString() + MethodCapture;
                                SuccessFlag = 1;
                                resolve(finalUrl); // Resolve with the final URL when successful
                                return false; // Exit loop once successful
                            }
                        },
                        error: function () {
                            // Continue trying other ports
                        }
                    });

                    if (SuccessFlag === 1) break; // Exit loop if found
                }

                if (SuccessFlag === 0) {
                    reject("Device connection failed. Please try again.");
                }
            });
        }

        // Capture fingerprint with the XML request
        function captureFingerprint(finalUrl) {
            $('#cover-spin').show();
            return new Promise((resolve, reject) => {
                var XML = `<PidOptions ver="1.0">
                            <Opts fCount="1" fType="2" iCount="0" pCount="0" format="0" pidVer="2.0" timeout="10000" posh="UNKNOWN" env="P" />
                            <CustOpts><Param name="mantrakey" value="" /></CustOpts>
                        </PidOptions>`;

                $.ajax({
                    type: "CAPTURE",
                    async: false,  // Consider using async: true for better performance
                    crossDomain: true,
                    url: finalUrl,  // URL for the CAPTURE request
                    data: XML,      // Data for the CAPTURE request
                    contentType: "text/xml; charset=utf-8",
                    processData: false,
                    success: function (data) {
                        var xmlString = "";

                        // Check if response data is in XML format
                        if (data && data.documentElement) {
                            xmlString = (new XMLSerializer()).serializeToString(data);  // Serialize the XML response
                        } else {
                            xmlString = data;  // If response is not XML, treat it as a string
                        }

                        // Resolve with the serialized response data (pdata)
                        resolve(xmlString);
                    },
                    error: function(xhr, status, error) {
                        reject("Failed to capture biometric data. Please try again.");
                    }
                });
            });
        }

        // Post the fingerprint data to the server
        function postFingerprintData(pdata) {
            $('#cover-spin').show();
            return new Promise((resolve, reject) => {
                var csrfToken = $('meta[name="csrf-token"]').attr('content'); // Get CSRF token from meta tag
                
                var postData = {
                    mobile: $('#mobileno').val(),
                    aadhaar: $('#aadhaarno').val(),
                    lat: $('#latitude').val(),
                    long: $('#longitude').val(),
                    newFingerData: pdata,
                    _token: csrfToken
                };

                $.ajax({
                    url: "/dmtkyc",  // Route where the data should be submitted
                    type: "POST",
                    data: postData,
                    beforeSend: function() {
                        $(".pre").addClass("preloader");
                        $(".statu").addClass("status");
                    },
                    success: function(response) {
                            $('#cover-spin').hide();
                            
                            // Check if the response is a string and parse it if necessary
                            var res = typeof response === 'string' ? JSON.parse(response) : response;
                           
                            if (res.status === "SUCCESS") {
                                $('#cover-spin').hide();
                               $('#msg').html(`
                                            <div class="alert alert-success" role="alert">
                                                <strong>Error:</strong> ${res.msg}
                                            </div>
                                        `);


                                resolve(res);
                            } else {
                                $('#cover-spin').hide();
                                $('#msg').html(`
                                        <div class="alert alert-danger" role="alert">
                                            <strong>Error:</strong> ${res.msg}
                                        </div>
                                    `);


                                reject(res.msg);
                            }
                        },
                        error: function(xhr, status, error) {
                            $(".pre").removeClass("preloader");
                            $(".statu").removeClass("status");
                        
                            console.error("Error during the transaction:", error);
                            reject("An error occurred while processing your request.");
                        }
                });
            });
        }

        // Discover RD Service and then capture fingerprint
        discoverRDService()
            .then(finalUrl => {
                return captureFingerprint(finalUrl);  
            })
            .then(pdata => {
                return postFingerprintData(pdata);  
            })
            .then(response => {
                resolve(response); 
            })
            .catch(error => {
                reject(error);  
            });
    });
}




</script>

@include('users/footer');
