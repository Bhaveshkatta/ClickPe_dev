@include('users.header')
<head>
  <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<style>
.modal-lg {
    max-width: 600px;
}

#receiptModal .modal-body {
    padding: 20px;
    font-size: 16px;
}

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
                        <img src="{{url('assets')}}/images/aeps-logo.png" alt="" class="img-fluid mb-n4" />
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="">
            <div class="card">
                <div class="card-body">
                    <!-- Nav tabs -->
                    <div class="default-tab">
                        <ul class="nav nav-tabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-bs-toggle="tab" href="#balanceenquiry"><i class="la la-home me-2"></i> BALANCE INQUIRY</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#ministatement"><i class="la la-user me-2"></i> MINI STATEMENT</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#withdrawal"><i class="la la-phone me-2"></i> WITHDRAWAL</a>
                            </li>
                            <li class="nav-item aadhar-pay-tfa">
                                <a class="nav-link" data-bs-toggle="tab" href="#aadharpay"><i class="la la-envelope me-2"></i> ADHAAR PAY</a>
                            </li>
                            
                            <li class="nav-item" style="margin-left:auto">
                                <a class="btn btn-sm btn-danger"  id="locUpd" ><i class="la la-envelope me-2"></i> Location Update</a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="balanceenquiry" role="tabpanel">
                                <div class="form-validation pt-4">
                                    <form class="needs-validation" novalidate>
                                        <div class="row">
                                            <div class="col-xl-6">
                                                <div class="mb-3 row">
                                                    <label class="col-lg-4 col-form-label" for="validationCustom01">
                                                        CUSTOMER NO
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="col-lg-8">
                                                        <input type="text" class="form-control numeric-input" id="mobile" placeholder="Mobile number" required maxlength="10" />
                                                        <div class="invalid-feedback">
                                                            Mobile number
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label class="col-lg-4 col-form-label" for="validationCustom02">BANK <span class="text-danger">*</span> </label>
                                                    <div class="col-lg-8">
                                                        <!--<input type="text" class="form-control" id="validationCustom02"  placeholder="Your valid email.." required>-->
                                                        <select class="form-control" id="bankselect">
                                                            <option>select</option>
                                                            @foreach($banks as $bank)
                                                            <option value="{{$bank->iinno}}">{{$bank->bankName}}</option>
                                                            @endforeach
                                                        </select>
                                                        <div class="invalid-feedback">
                                                            Please enter a Email.
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label class="col-lg-4 col-form-label" for="validationCustom01">
                                                        AADHAR NUMBER
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="col-lg-8">
                                                        <input type="text" class="form-control numeric-input" id="aadhar" placeholder="Aadhar Number" required maxlength="12" />
                                                        <div class="invalid-feedback">
                                                            Aadhar Number
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label class="col-lg-4 col-form-label" for="validationCustom01"> </label>
                                                    <div class="col-lg-8">
                                                        <button class="form-control balance-enquiry btn btn-primary" type="button">Fetch Balance</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="ministatement">
                                <div class="form-validation pt-4">
                                    <form class="needs-validation" novalidate>
                                        <div class="row">
                                            <div class="col-xl-6">
                                                <div class="mb-3 row">
                                                    <label class="col-lg-4 col-form-label" for="validationCustom01">
                                                        CUSTOMER NO
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="col-lg-8">
                                                        <input type="text" class="form-control numeric-input" id="mobile" placeholder="Mobile number" required maxlength="10" />
                                                        <div class="invalid-feedback">
                                                            Mobile number
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label class="col-lg-4 col-form-label" for="validationCustom02">BANK <span class="text-danger">*</span> </label>
                                                    <div class="col-lg-8">
                                                        <!--<input type="text" class="form-control" id="validationCustom02"  placeholder="Your valid email.." required>-->
                                                        <select class="form-control" id="bankselect">
                                                            <option>select</option>
                                                            @foreach($banks as $bank)
                                                            <option value="{{$bank->iinno}}">{{$bank->bankName}}</option>
                                                            @endforeach
                                                        </select>
                                                        <div class="invalid-feedback">
                                                            Please enter a Email.
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label class="col-lg-4 col-form-label" for="validationCustom01">
                                                        AADHAR NUMBER
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="col-lg-8">
                                                        <input type="text" class="form-control numeric-input" id="aadhar" placeholder="Aadhar Number" required maxlength="12" />
                                                        <div class="invalid-feedback">
                                                            Aadhar Number
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label class="col-lg-4 col-form-label" for="validationCustom01"> </label>
                                                    <div class="col-lg-8">
                                                        <button class="form-control ministatement btn btn-primary" type="button">Get Mini Statement</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="withdrawal">
                                <div class="form-validation pt-4">
                                    <form class="needs-validation" novalidate>
                                        <div class="row">
                                            <div class="col-xl-6">
                                                <div class="mb-3 row">
                                                    <label class="col-lg-4 col-form-label" for="validationCustom01">
                                                        CUSTOMER NO
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="col-lg-8">
                                                        <input type="text" class="form-control numeric-input" id="mobile" placeholder="Mobile number" required maxlength="10" />
                                                        <div class="invalid-feedback">
                                                            Mobile number
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label class="col-lg-4 col-form-label" for="validationCustom02">BANK <span class="text-danger">*</span> </label>
                                                    <div class="col-lg-8">
                                                        <!--<input type="text" class="form-control" id="validationCustom02"  placeholder="Your valid email.." required>-->
                                                        <select class="form-control" id="bankselect">
                                                            <option>select</option>
                                                            @foreach($banks as $bank)
                                                            <option value="{{$bank->iinno}}">{{$bank->bankName}}</option>
                                                            @endforeach
                                                        </select>
                                                        <div class="invalid-feedback">
                                                            Please enter a Email.
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label class="col-lg-4 col-form-label" for="validationCustom01">
                                                        AADHAR NUMBER
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="col-lg-8">
                                                        <input type="text" class="form-control numeric-input" id="aadhar" placeholder="Aadhar Number" required maxlength="12" />
                                                        <div class="invalid-feedback">
                                                            Aadhar Number
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label class="col-lg-4 col-form-label" for="validationCustom01">
                                                        Amount
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="col-lg-8">
                                                        <input type="text" class="form-control numeric-input" id="amount" placeholder="Enter Amount" required />
                                                        <div class="invalid-feedback">
                                                            Enter Amount
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label class="col-lg-4 col-form-label" for="validationCustom01"> </label>
                                                    <div class="col-lg-8">
                                                        <button class="form-control withdrawal btn btn-primary" type="button">Withdrawal</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="aadharpay">
                                <div class="form-validation pt-4">
                                    <form class="needs-validation" novalidate>
                                        <div class="row">
                                            <div class="col-xl-6">
                                                <div class="mb-3 row">
                                                    <label class="col-lg-4 col-form-label" for="validationCustom01">
                                                        CUSTOMER NO
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="col-lg-8">
                                                        <input type="text" class="form-control numeric-input" id="mobile" placeholder="Mobile number" required maxlength="10" />
                                                        <div class="invalid-feedback">
                                                            Mobile number
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label class="col-lg-4 col-form-label" for="validationCustom02">BANK <span class="text-danger">*</span> </label>
                                                    <div class="col-lg-8">
                                                        <!--<input type="text" class="form-control" id="validationCustom02"  placeholder="Your valid email.." required>-->
                                                        <select class="form-control" id="bankselect">
                                                            <option>select</option>
                                                            @foreach($banks as $bank)
                                                            <option value="{{$bank->iinno}}">{{$bank->bankName}}</option>
                                                            @endforeach
                                                        </select>
                                                        <div class="invalid-feedback">
                                                            Please enter a Email.
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label class="col-lg-4 col-form-label" for="validationCustom01">
                                                        AADHAR NUMBER
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="col-lg-8">
                                                        <input type="text" class="form-control numeric-input" id="aadhar" placeholder="Aadhar Number" required maxlength="12" />
                                                        <div class="invalid-feedback">
                                                            Aadhar Number
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label class="col-lg-4 col-form-label" for="validationCustom01">
                                                        Amount
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="col-lg-8">
                                                        <input type="text" class="form-control numeric-input" id="amount" placeholder="Enter Amount" required maxlength="12" />
                                                        <div class="invalid-feedback">
                                                            Enter Amount
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label class="col-lg-4 col-form-label" for="validationCustom01"> </label>
                                                    <div class="col-lg-8">
                                                  
                                                        <!--<button class="form-control aadharpay btn btn-primary" type="button">Aadhar Pay</button>-->
                                                    </div>
                                                </div>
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
    </div>
</div>

<div class="modal" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header d-flex align-items-center">
                <h4 class="modal-title" id="myLargeModalLabel1">Request Processing</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h4>Please wait while your request is being processed...</h4>
                <center>
                    <div class="loader"></div>
                </center>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-danger text-danger font-medium waves-effect text-start" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Receipt Modal -->
<div class="modal fade" id="receiptModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="receiptModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg"> 
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="receiptModalLabel">AEPS Transaction Receipt</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="receiptDetails">
        <!-- Receipt content will be injected here -->
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary" onclick="window.print()">🖨️ Print</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>



<script>
$('.loader-overlay').hide();
var numericInputs = document.getElementsByClassName('numeric-input');
        for (var i = 0; i < numericInputs.length; i++) {
            numericInputs[i].addEventListener('input', function(event) {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
        }
        
 $(document).ready(function () {
    $('#locUpd').on('click', function () {
        Swal.fire({
            title: 'Update Location?',
            text: "Are you sure you want to update your current location?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, update it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $('.loader-overlay').show(); // Optional loader before sending request
                $.ajax({
                    url: '/aeps-location-update',
                    type: 'POST',
                    data: {
                        _token: '{{csrf_token()}}',
                        lat: $('#latitude').val(),
                        long: $('#longitude').val()
                    },
                    success: function (response) {
                        $('.loader-overlay').hide();
                        if (response.status === "SUCCESS") {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: response.message,
                                confirmButtonColor: '#28a745',
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: response.message || 'Something went wrong.',
                                confirmButtonColor: '#d33',
                            });
                        }
                    },
                    error: function (xhr, status, error) {
                        $('.loader-overlay').hide();
                        Swal.fire({
                            icon: 'error',
                            title: 'Server Error',
                            text: 'Could not connect to server. Please try again later.',
                            confirmButtonColor: '#d33',
                        });
                    }
                });
            }
        });
    });
});

 $(document).on('click', '.btn-closess', function () {
        location.reload();
    });

$(".balance-enquiry").click(function(){
    var mobile = $("#balanceenquiry #mobile").val();
    var bank = $("#balanceenquiry #bankselect").val();
    var aadhar = $("#balanceenquiry #aadhar").val();
    if(mobile.length != 10 || bank == 'select' || aadhar.length != 12)
    {
        info('Please send proper data');
        return;
    }
    var url = '/aeps-balance-enquiry';
    var calldata = {
        '_token':'{{csrf_token()}}',
        'mobile' : mobile,
        'bank' : bank,
        'aadhar' : aadhar,
        'lat' : $("#latitude").val(),
        'log': $("#longitude").val()
    };
    captureFingerd(url,calldata);
})

$(".ministatement").click(function(){
    var mobile = $("#ministatement #mobile").val();
    var bank = $("#ministatement #bankselect").val();
    var aadhar = $("#ministatement #aadhar").val();
    if(mobile.length != 10 || bank == 'select' || aadhar.length != 12)
    {
        info('Please send proper data');
        return;
    }
    var url = '/aeps-mini-statement';
    var data = {
        '_token':'{{csrf_token()}}',
        'mobile' : mobile,
        'bank' : bank,
        'aadhar' : aadhar,
        'lat' : $("#latitude").val(),
        'log': $("#longitude").val()
    };
    captureFingerd(url,data);
})
    
    

$(document).on("click", ".aadharpay", function () {
        var mobile = $("#aadharpay #mobile").val();
        var bank = $("#aadharpay #bankselect").val();
        var aadhar = $("#aadharpay #aadhar").val();
        var amount = $("#aadharpay #amount").val();
        if(mobile.length != 10 || bank == 'select' || aadhar.length != 12|| amount == ""|| amount == 0)
        {
            info('Please send proper data');
            return;
        }
        
        var url = '/aeps-cash-aadharpay';
        var data = {
            '_token':'{{csrf_token()}}',
            'mobile' : mobile,
            'bank' : bank,
            'aadhar' : aadhar,
            'amount' : amount,
            'lat' : $("#latitude").val(),
            'log': $("#longitude").val()
        };
        captureFingerd(url,data);
    })
    
    
$(document).on("click", ".withdrawal", function () {
    var mobile = $("#withdrawal #mobile").val();
    var bank = $("#withdrawal #bankselect").val();
    var aadhar = $("#withdrawal #aadhar").val();
    var amount = $("#withdrawal #amount").val();
    
    if (mobile.length != 10 || bank == 'select' || aadhar.length != 12 || amount == "" || amount == 0) {
        info('Please send proper data');
        return;
    }

    var url = '/aeps-cash-withdrawal';
    var data = {
        '_token': '{{csrf_token()}}',
        'mobile': mobile,
        'bank': bank,
        'aadhar': aadhar,
        'amount': amount,
        'lat' : $("#latitude").val(),
        'log': $("#longitude").val()
    };
    captureFingerd(url, data);
});

</script>

<script>
var transactiondata,DemoFinalString= '',sendingdata,dataSendurl;
function captureFingerd(url,calldata)
{   
    $('.loader-overlay').show();
    var type = calldata.ttfa;
    sendingdata = calldata;
    dataSendurl = url;
    $('#txtPidData').val('');
    var SuccessFlag = 0;
        primaryUrl = "http://127.0.0.1:";
    url = "";
    for (var i = 11100; i <= 11120; i++) {
        $("#lblstatus").text("Discovering RD service on port : " + i.toString());
        var verb = "RDSERVICE";
        var err = "";
        SuccessFlag = 0;
        var res;
        $.support.cors = true;
        var httpStaus = false;
        var jsonstr = "";
        var data = new Object();
        var obj = new Object();
        $.ajax({
            type: "RDSERVICE",
            async: false,
            crossDomain: true,
            dataType: "xml",
            url: primaryUrl + i.toString(),
            contentType: "text/xml; charset=\"utf-8\"",
            processData: false,
            cache: false,

            success: function (data) {
                httpStaus = true;
                res = { httpStaus: httpStaus, data: data };

                finalUrl = primaryUrl + i.toString();

                var $doc = data;//$.parseXML(data);
                var CmbData1 = $($doc).find('RDService').attr('status');
                var CmbData2 = $($doc).find('RDService').attr('info');

                if (RegExp('\\b' + 'Mantra' + '\\b').test(CmbData2) == true || RegExp('\\b' + 'Morpho_RD_Service' + '\\b').test(CmbData2) == true || RegExp('\\b' + 'SecuGen India Registered device Level 0' + '\\b').test(CmbData2) == true || RegExp('\\b' + 'Precision - Biometric Device is ready for capture' + '\\b').test(CmbData2) == true || RegExp('\\b' + 'RD service for Startek FM220 provided by Access Computech' + '\\b').test(CmbData2) == true || RegExp('\\b' + 'NEXT' + '\\b').test(CmbData2) == true) {
                    /*console.log($($doc).find('Interface').eq(0).attr('path'));*/

                    if (RegExp('\\b' + 'Mantra' + '\\b').test(CmbData2) == true) { 

                        if ($($doc).find('Interface').eq(0).attr('path') == "/rd/capture") {
                            MethodCapture = $($doc).find('Interface').eq(0).attr('path');
                        }
                        if ($($doc).find('Interface').eq(1).attr('path') == "/rd/capture") {
                            MethodCapture = $($doc).find('Interface').eq(1).attr('path');
                        }
                        if ($($doc).find('Interface').eq(0).attr('path') == "/rd/info") {
                            MethodInfo = $($doc).find('Interface').eq(0).attr('path');
                        }
                        if ($($doc).find('Interface').eq(1).attr('path') == "/rd/info") {
                            MethodInfo = $($doc).find('Interface').eq(1).attr('path');
                        }
                        $("#hdnDevice").val('mantra');
                        var usernamett = $("#hdnDevice").val();
                        
                    } else if (RegExp('\\b' + 'Morpho_RD_Service' + '\\b').test(CmbData2) == true) {
                        MethodCapture = $($doc).find('Interface').eq(0).attr('path');
                        MethodInfo = $($doc).find('Interface').eq(1).attr('path');
                        $("#hdnDevice").val('morpho');
                        var usernamett = $("#hdnDevice").val();
                        
                    } else if (RegExp('\\b' + 'SecuGen India Registered device Level 0' + '\\b').test(CmbData2) == true) {
                        MethodCapture = $($doc).find('Interface').eq(0).attr('path');
                        MethodInfo = $($doc).find('Interface').eq(1).attr('path');
                        $("#hdnDevice").val('secugen');
                    } else if (RegExp('\\b' + 'Precision - Biometric Device is ready for capture' + '\\b').test(CmbData2) == true) {
                        MethodCapture = $($doc).find('Interface').eq(0).attr('path');
                        MethodInfo = $($doc).find('Interface').eq(1).attr('path');
                        $("#hdnDevice").val('precision');
                    } else if (RegExp('\\b' + 'RD service for Startek FM220 provided by Access Computech' + '\\b').test(CmbData2) == true) {
                        MethodCapture = $($doc).find('Interface').eq(0).attr('path');
                        MethodInfo = $($doc).find('Interface').eq(1).attr('path');
                        $("#hdnDevice").val('startek');
                        var usernamett = $("#hdnDevice").val();
                        
                    } else if (RegExp('\\b' + 'NEXT' + '\\b').test(CmbData2) == true) {
                        MethodCapture = $($doc).find('Interface').eq(0).attr('path');
                        MethodInfo = $($doc).find('Interface').eq(1).attr('path');
                        $("#hdnDevice").val('nextrd');
                    }
                    
                    if (CmbData1 == 'READY') {
                        SuccessFlag = 1;

                        $('#method').val(finalUrl + MethodCapture);
                        $('#datasubmit').prop('disabled', false);
                        $('#btnBalance').prop('disabled', false);
                        takeFinferprintro(type);
                        return;
                    }
                    else if (CmbData1 == 'NOTREADY') {
                       /*error('No RD Device are attached or check properly!');*/
                        return false;
                    }
                }
            },
            error: function (jqXHR, ajaxOptions, thrownError) {
                //res = { httpStaus: httpStaus, err: getHttpError(jqXHR) };
            },
        });

        if (SuccessFlag == 1) {
            break;
        }
    }
    if (SuccessFlag == 0) {
        error("Connection failed Please try again or device not connected.");
    }
    return res;
}

function takeFinferprintro(type) {
 //var wadh = "18f4CEiXeXcfGXvgWA/blxD+w2pw7hfQPY45JMytkPw=";
    var devicetype = false;
    var run = "mantra";//  $("input[name='capdata']:checked"). val();
    if (run == "iris") {
        var devicetype = true;
        var XML = ' <PidOptions ver="1.0"> <Opts fCount="0" fType="2" iCount="1" pCount="0" format="0" pidVer="2.0" timeout="10000" posh="UNKNOWN" env="P" /> ' + DemoFinalString + '<CustOpts><Param name="mantrakey" value="" /></CustOpts> </PidOptions>';
    } else {
        var devicetype = false;
        if ($("#txtWadh").val().trim() != "") {
            var XML = ' <PidOptions ver="1.0"> <Opts fCount="1" fType="2" iCount="0" pCount="0" format="0" pidVer="2.0" timeout="10000" posh="UNKNOWN" env="P" /> ' + DemoFinalString + '<CustOpts><Param name="mantrakey" value="" /></CustOpts> </PidOptions>';
        }
        else {
            var XML = ' <PidOptions ver="1.0"> <Opts fCount="1" fType="2" iCount="0" pCount="0" format="0" pidVer="2.0" timeout="10000" posh="UNKNOWN" env="P" /> ' + DemoFinalString + '<CustOpts><Param name="mantrakey" value="" /></CustOpts> </PidOptions>';
        }
        
        
    }
    var finUrl = $('#method').val();
    var verb = "CAPTURE";
    var err = "";
    var res;
    $.support.cors = true;
    var httpStaus = false;
    var baseURL = $('head base').attr('href');
    var jsonstr = "";
     
    $.ajax({
        type: "CAPTURE",
        async: false,
        crossDomain: true,
        url: finUrl,
        data: XML,
        contentType: "text/xml; charset=utf-8",
        processData: false,
        success: function (data) {
            // debugger;
            run = $("#hdnDevice").val();
            if (run == "morpho") {
                var xmlString = (new XMLSerializer()).serializeToString(data);  //morpho
            } else if (run == "mantra") {
                var xmlString = data;  //mantra
            } else if (run == "secugen") {
                var xmlString = (new XMLSerializer()).serializeToString(data);  //secugen
            } else if (run == "precision") {
                var xmlString = (new XMLSerializer()).serializeToString(data);
            } else if (run == "startek") {
                var xmlString = (new XMLSerializer()).serializeToString(data);  //startek
            } else if (run == "nextrd") {
                var xmlString = (new XMLSerializer()).serializeToString(data);  //next rd
            } else if (run == "iris") {
                var xmlString = data;   //MANTRA IRIS
            }
            
         
            
                // CallApi(xmlString,siteUrl+'/aeps-verify-finger',run);
            /*console.log(xmlString);
            return;*/
            httpStaus = true;
            $("#ddlAVDM").val(xmlString);
            httpStaus = true;
                    res = { httpStaus: httpStaus, data: data };

                    var $doc = xmlString;
                        $("#divMsg").append("<div> - Capture : <img style='width:25px' src='true.png'/></div>");
                        $(".overlay").hide();
                        $("#divDvc").css("display", "none");
                        var errorcode = $($doc).find("Resp").attr("errCode");
                        var errorinfo = $($doc).find("Resp").attr("errInfo");
                        var fcount = $($doc).find("Resp").attr("fCount");
                        var ftype = $($doc).find("Resp").attr("fType");
                        var nmpoints = $($doc).find("Resp").attr("nmPoints");
                        var qscore = $($doc).find("Resp").attr("qScore");
                        
                        var dpid = $($doc).find("DeviceInfo").attr("dpId");
                        var rdsid = $($doc).find("DeviceInfo").attr("rdsId");
                        var rdsver = $($doc).find("DeviceInfo").attr("rdsVer");
                        var mi = $($doc).find("DeviceInfo").attr("mi");
                        var mc = $($doc).find("DeviceInfo").attr("mc");
                        var dc = $($doc).find("DeviceInfo").attr("dc");
                        
                        var dsrno = $($doc).find('[name="srno"]').attr('value');
                        var ci = $($doc).find("Skey").attr("ci");
                        var sessionkey = $($doc).find("Skey").text().trim();
                        var hmac = $($doc).find("Hmac").text().trim();
                        
                        var pidtype = $($doc).find('Data').attr('type');
                        var piddata = $($doc).find('Data').text();
                        var dataObject = {
                              'errorCode': errorcode,
                              'errorInfo': 'Success',
                              'fCount': fcount,
                              'fType': ftype,
                              'nmPoints': nmpoints,
                              'qScore': qscore,
                              'dpId': dpid,
                              'rdsId': rdsid,
                              'rdsVer': rdsver,
                              'mi': mi,
                              'mc': mc,
                              'dc': dc,
                              'dsrno': dsrno,
                              'ci': ci,
                              'sessionKey': sessionkey,
                              'hmac': hmac,
                              'pidType': pidtype,
                              'pidData': piddata,
                              'newFingerData' : xmlString,
                            };
                            dataObject = { ...dataObject, ...sendingdata };
                            
            $('#cover-spin').show();
            return new Promise((resolve, reject) => {
                
                $.ajax({
                    url: dataSendurl,  
                    type: "POST",
                    data: dataObject,
                    beforeSend: function() {
                        $(".pre").addClass("preloader");
                        $(".statu").addClass("status");
                    },
        success: function(response) {
            $('#cover-spin').hide();
            if (response.status === "SUCCESS") {
                        $('.loader-overlay').hide();
                          
                            const data = response.data;
                                const receiptHtml = `
                                    <table class="table table-bordered table-striped">
                                        <tbody>
                                            <tr>
                                                <th>Transaction Status</th>
                                                <td>${response.message}</td>
                                            </tr>
                                            <tr>
                                                <th>Mobile</th>
                                                <td>${data.mobile}</td>
                                            </tr>
                                            <tr>
                                                <th>Last Aadhar Digits</th>
                                                <td>${data.last_aadhar}</td>
                                            </tr>
                                            <tr>
                                                <th>Balance Amount</th>
                                                <td><strong>₹${data.balanceamount}</strong></td>
                                            </tr>
                                            <tr>
                                                <th>Bank RRN</th>
                                                <td>${data.bankrrn}</td>
                                            </tr>
                                            <tr>
                                                <th>Bank IIN</th>
                                                <td>${data.bankiin}</td>
                                            </tr>
                                            <tr>
                                                <th>Client Ref No</th>
                                                <td>${data.clientrefno}</td>
                                            </tr>
                                            <tr>
                                                <th>ACK No</th>
                                                <td>${data.ackno}</td>
                                            </tr>
                                            
                                        </tbody>
                                    </table>
                                `;
                                
                                $('#receiptDetails').html(receiptHtml);
                                
                                const modal = new bootstrap.Modal(document.getElementById('receiptModal'));
                                modal.show();
                    
                    } else {
                        $('.loader-overlay').hide();
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: response.message,
                            confirmButtonColor: '#d33',
                        });
                    }

         
         
         
        },
       
    });
            });
            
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
            
            
        },
    });
}  

function printReceipt() {
    const printContents = document.getElementById("receiptContent").innerHTML;
    const originalContents = document.body.innerHTML;
    document.body.innerHTML = printContents;
    window.print();
    document.body.innerHTML = originalContents;
    location.reload(); // Reload to restore modal etc.
}

</script>


@include('users.footer')
