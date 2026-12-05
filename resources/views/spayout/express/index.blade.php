@include('users/header')
<style>
    .loader {
  width: 40px;
  height: 40px;
  position: relative;
  margin: 0 auto;
}

.loader:before,
.loader:after {
  content: "";
  position: absolute;
  top: 0;
  width: 40px;
  height: 40px;
  border-radius: 50%;
}

.loader:before {
  left: -45px;
  background-color: #3498db;
  animation: loader-anim-before 1s infinite ease-in-out;
}

.loader:after {
  left: 45px;
  background-color: #2ecc71;
  animation: loader-anim-after 1s infinite ease-in-out;
}

@keyframes loader-anim-before {
  0%,
  100% {
    transform: translateX(0);
  }
  50% {
    transform: translateX(90px);
  }
}

@keyframes loader-anim-after {
  0%,
  100% {
    transform: translateX(0);
  }
  50% {
    transform: translateX(-90px);
  }
}
.mb-6.contact-occupation.style\= {
    padding-left: 64px;
}

</style>
 <head>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    
    <!-- Include Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    
    <!-- Include Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
</head>


<div class="container-fluid">
          <div class="card bg-light-info shadow-none position-relative overflow-hidden">
            <div class="card-body px-4 py-3">
              <div class="row align-items-center">
                <div class="col-9">
                  <h4 class="fw-semibold mb-8">Adv Express Transfer</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item"><a class="text-muted" href="/">Dashboard</a></li>
                      <li class="breadcrumb-item" aria-current="page">Adv Express Transfer</li>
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
                        <!-- ---------------------
                                                            start Success Border with Icons
                                                        ---------------- -->
                        <div class="card">
                          <div class="card-body">
                            <h5>Adv Express Transfer  Login</h5>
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
                                <input type="text" class="form-control border border-ecuzen numeric-input" placeholder="Enter your phone number" id="phone" maxlength="10"/>
                                <label ><i class="ti ti-device-mobile-check me-2 fs-4 text-eczn-blue"></i><span class="border-start line-eczn ps-3" ></span >Enter your phone number</label >
                              </div>
        
                              <div class="d-md-flex align-items-center">
                                <div class="mt-3 mt-md-0 mx-auto">
                                  <button type="button" class="btn btn-blue font-medium rounded-pill px-4 payout-login" >
                                    <div class="d-flex align-items-center text-white">
                                      <i class="ti ti-send me-2 fs-4"></i>
                                      Login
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
                <form method="post" action="{{route('advoottp')}}">
                    @csrf
                    <div class="row">
                                    <div class="col-md-12">
                                        <div class="mb-3 contact-email">
                                        <input type="text"  class="form-control" name="name" id="uname" placeholder="Enter Name"  required="required">
                                        <span class="validation-text text-danger"></span>
                                        </div>
                                    </div>
                                    
                                    
                                 <div class="col-md-12">
                                        <div class="mb-3 contact-email">
                                        <input type="text"  class="form-control" name="address" id="address" placeholder="Enter address">
                                        <span class="validation-text text-danger"></span>
                                        </div>
                                    </div>
                                        
                                    
                                    
                                    
                                    <div class="col-md-12">
                                        <div class="mb-3 contact-email">
                                        <input type="text"  class="form-control" name="pin" id="pin" placeholder="Enter Pin" required="required">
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

<!--add account modal-->

<div class="modal fade" id="dmt-transfer" data-bs-backdrop="static"  data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="addContactModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header d-flex align-items-center">
                <h5 class="modal-title">Transfer Money</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="transfer-modal">
                <div class="modal-body">
                    <div class="add-contact-box">
                        <div class="add-contact-content">
                            <form id="addContactModalTitle">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="mb-3 contact-email">
                                        <input type="text" id="transfer-amount" class="form-control numeric-input" placeholder="Enter Amount" />
                                        <span class="validation-text text-danger"></span>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" id="transfer-mode">
                                <input type="hidden" id="transfer-bene-id">
                                <input type="hidden" id="transfer-ifscCode">
                            </form>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button id="btn-add" class="btn btn-success rounded-pill px-4 dmt-send-money">Send</button>
                    <button class="btn btn-danger rounded-pill px-4" data-bs-dismiss="modal"> Discard </button>
                </div>
            </div>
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
@if(session()->has('phone'))
<script>
$(document).ready(function() {
    $("#bankselect2").change(function() {
        const selectedValue = $(this).val(); // Get the selected value
        $("#a-ifsc").val(selectedValue); // Set the value to elements with class a-ifsc
    });
});


  $(document).ready(function() {
    $('#searchable-select').select2({
      placeholder: 'Search for an option',
      allowClear: true
    });
  });


 </script>
 
 
   
@endif





<script>
    $(".payout-login").click(function(){
        var phone = $("#phone").val();
        $("#phone1").val(phone);
        if(phone.length != 10)
        {
            warning('Please enter your 10 digit mobile number');
            return;
        }
       
        $.ajax({
            url : '/adv-express-payout-login',
            method : 'post',
            data :{
                'phone' : phone,
                '_token' : '{{csrf_token()}}',
            },
            success:function(data)
            {
                $("#staticBackdrop").modal("hide");
				
			if(data.status == 'ERROR')
                {
					 error(data.message);
					 
				}
				
				
				
				
				
				else{
					
				if(data.status == 'ERROR2')
                {
					 $("#staticBackdrop").modal("show");
					 
				}
				
				
				
                if(data.status == 'SUCCESS')
                {
                    success(data.message);
                  
                    window.location.href = "{{ route('advaccdash', ['phone' => '']) }}" + phone;

                }
                else
                {
                    $("#staticBackdrop").modal("show");
                }
				
				}
				
				
				
				
            }
        })
    });
    
  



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