@include('users.header')
<style>
        /* Center the loader */
        .loader-container {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            background-color: #f1f1f1;
        }
        
        /* Loader animation */
        .loader {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            perspective: 800px;
        }
        
        .loader:before,
        .loader:after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: #3498db;
            border-radius: 50%;
            opacity: 0.6;
            transform-origin: 50% 100%;
            animation: rotate 2s linear infinite;
        }
        
        .loader:before {
            animation-delay: 0s;
        }
        
        .loader:after {
            animation-delay: -1s;
        }
        
        @keyframes rotate {
            0% {
                transform: perspective(800px) rotateX(0deg) rotateY(0deg);
            }
            100% {
                transform: perspective(800px) rotateX(-360deg) rotateY(-360deg);
            }
        }
        
        /* Optional: Add some text below the loader */
        .loading-text {
            margin-top: 20px;
            text-align: center;
            font-size: 20px;
            color: #555;
        }
    </style>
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
          <div class="row">
        <div class="col-lg-3"></div>
        <div class="col-lg-6">
            <div class="card">
                 <div class="card-body">
                    <h6>Notice</h6>
<p style="color:red;"> Please complete your KYC (Know Your Customer) verification at your shop or company office. Transactions may be blocked if your registered address does not match your current location. 
Thank you for your cooperation.</p>
                    <form class="" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-6">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control border border-success " placeholder="Full Name" value="" id="first_name"/>
                                    <label><i class="ti ti-user me-2 fs-4 text-success"></i><span class="border-start border-success ps-3">First Name</span></label>
                                </div>
                            </div>
                             <div class="col-6">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control border border-success " placeholder="Full Name" value="" id="last_name"/>
                                    <label><i class="ti ti-user me-2 fs-4 text-success"></i><span class="border-start border-success ps-3">Last Name</span></label>
                                </div>
                            </div>
                        </div>
                         <div class="row">
                             <div class="col-12">
                            <select class="form-control border border-success" id="companyBankName" style="margin-bottom: 15px;">
                                <option value="0">Select Bank Name</option>
                                @foreach ($banks as $bank)
                                <option value="{{$bank->name}}">{{$bank->name}}</option>
                                @endforeach
                            </select>
                        </div>
                         
                            
                             <div class="col-6">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control border border-success" placeholder="Bank Account Name" value="" id="bankAccountName"/>
                                    <label><i class="ti ti-user me-2 fs-4 text-success"></i><span class="border-start border-success ps-3">Account Holder Name</span></label>
                                </div>
                            </div>
                        </div>
                        
                         <div class="row">
                             <div class="col-6">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control border border-success " placeholder="Company BankAccount Number" value="" id="companyBankAccountNumber"/>
                                    <label><i class="ti ti-user me-2 fs-4 text-success"></i><span class="border-start border-success ps-3">Account Number</span></label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control border border-success " placeholder="Bank Ifsc Code" value="" id="bankIfscCode"/>
                                    <label><i class="ti ti-user me-2 fs-4 text-success"></i><span class="border-start border-success ps-3">Ifsc Code</span></label>
                                </div>
                            </div>
                        </div>
                       
                        
                        <div class="row">
                        <div class="col-6">
                        <div class="form-floating mb-3">
                            <input type="email" class="form-control border border-success" placeholder="Email" value="{{$details['email']}}" id="email"/>
                            <label><i class="ti ti-mail me-2 fs-4 text-success"></i><span class="border-start border-success ps-3">Email address</span></label>
                        </div>
                        </div>
                        
                          <div class="col-6">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control border border-success numeric-input" placeholder="Aadhar Number" value="{{$details['adhaar']}}" id="aadhar" maxlength="12"/>
                            <label><i class="ti ti-certificate me-2 fs-4 text-success"></i><span class="border-start border-success ps-3">Aadhar Number</span></label>
                        </div>
                        </div>
                        </div>
                        
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control border border-success numeric-input" placeholder="Mobile Number" value="{{$details['phone']}}" id="phone" maxlength="10" readonly/>
                            <label><i class="ti ti-phone me-2 fs-4 text-success"></i><span class="border-start border-success ps-3">Mobile Number</span></label>
                        </div>
                       
                        <!--<div class="col-6">-->
                        <!--<div class="form-floating mb-3">-->
                        <!--    <input type="text" class="form-control border border-success " placeholder="GST Number" value="" id="gst_number" >-->
                        <!--    <label><i class="ti ti-phone me-2 fs-4 text-success"></i><span class="border-start border-success ps-3">GST Number</span></label>-->
                        <!--</div>-->
                        <!--</div>-->
                       
                       <div class="form-floating mb-3">
                            <input type="file" class="form-control border border-success"  value="" name="shop_photo" id="shop_photo"/>
                            <label><i class="ti ti-certificate me-2 fs-4 text-success"></i><span class="border-start border-success ps-3">Shop Photo</span></label>
                        </div>
                       
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control border border-success" placeholder="PAN Number" value="{{$details['pan']}}" id="pan" maxlength="10"/>
                            <label><i class="ti ti-certificate me-2 fs-4 text-success"></i><span class="border-start border-success ps-3">PAN Number</span></label>
                        </div>
                        <div class="mb-3">
                            <select class="form-control border border-success" id="state">
                                <option value="0">select</option>
                                @foreach ($states as $state)
                                <option value="{{$state->code}}">{{$state->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control border border-success" placeholder="City / District" value="{{$details['district']}}" id="city"/>
                            <label><i class="ti ti-map-pin me-2 fs-4 text-success"></i><span class="border-start border-success ps-3">City / District</span></label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control border border-success" placeholder="Resident Address" value="{{$details['address']}}" id="address"/>
                            <label><i class="ti ti-map-pin me-2 fs-4 text-success"></i><span class="border-start border-success ps-3"></span>Resident Address</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control border border-success" placeholder="Shop Location" value="{{$details['shopname']}}" id="shopname"/>
                            <label><i class="ti ti-building-store me-2 fs-4 text-success"></i><span class="border-start border-success ps-3">Shop Name</span></label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control border border-success numeric-input" placeholder="PIN Code" value="{{$details['pincode']}}" id="pincode" maxlength="6"/>
                            <label><i class="ti ti-map-pin-code me-2 fs-4 text-success"></i><span class="border-start border-success ps-3"></span>PIN Code</label>
                        </div>
                        <div class="d-md-flex align-items-center">
                        <div class="mt-3 mt-md-0 ms-auto">
                          <button type="button" class="btn btn-success font-medium rounded-pill px-4 submit-aeps-kyc" >
                            <div class="d-flex align-items-center"><i class="ti ti-send me-2 fs-4"></i>Submit</div>
                          </button>
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
                <!-- ---------------------
                                                    end Success Border with Icons
                                                ---------------- -->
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
                <h4>Please wait while your request is being processed...</h4>
                <center>
                    <div class="loader"></div>
                </center>
            </div>
            <div class="modal-footer">
            <button type="button" class="btn btn-light-danger text-danger font-medium waves-effect text-start" data-bs-dismiss="modal"> Close </button>
            </div>
        </div>
    </div>
</div>

<!--rddaata-->
<input id="ddlAVDM" >
<script>
var numericInputs = document.getElementsByClassName('numeric-input');
    for (var i = 0; i < numericInputs.length; i++) {
        numericInputs[i].addEventListener('input', function(event) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    }
     $(".submit-aeps-kyc").click(function(){
    // Show modal
    $("#staticBackdrop").modal("show");

    // Create a new FormData object to handle the form data, including the file
    var formData = new FormData();

    // Append all form inputs to the FormData object
    formData.append('companyBankName', $("#companyBankName").val());
    formData.append('first_name', $("#first_name").val());
    formData.append('last_name', $("#last_name").val());
    formData.append('bankAccountName', $("#bankAccountName").val());
    formData.append('companyBankAccountNumber', $("#companyBankAccountNumber").val());
    formData.append('bankIfscCode', $("#bankIfscCode").val());
    formData.append('shop_photo', $("#shop_photo")[0].files[0]);  // Add the file here
    formData.append('phone', $("#phone").val());
    formData.append('email', $("#email").val());
    formData.append('aadhar', $("#aadhar").val());
    formData.append('pan', $("#pan").val());
    formData.append('state', $("#state").val());
    formData.append('shopname', $("#shopname").val());
    formData.append('city', $("#city").val());
    formData.append('address', $("#address").val());
    formData.append('pincode', $("#pincode").val());
    formData.append('_token', '{{csrf_token()}}');
    formData.append('lat', $("#latitude").val());
    formData.append('log', $("#longitude").val());
    $.ajax({
        url: '/submit-aeps-kyc',
        method: 'post',
        data: formData,
        processData: false, 
        contentType: false, 
        success: function(data) {
            $("#staticBackdrop").modal("hide");
            if (data.status == 'SUCCESS') {
                successReload(data.message);
            } else if (data.status == 'INFO') {
                info(data.message);
            } else {
                var errors = "";
                $.each(data.data, function(key, value) {
                    errors = errors + "\n" + value[0];
                });
                error(errors);
            }
        }
    });
});
</script>
@include('users.footer')