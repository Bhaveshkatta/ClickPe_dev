@include('users/header')
<style>
   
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
                       <div class="spinner-overlay">
                                     <div class="spinner"></div>
                        </div>
                        <div class="card">
                          <div class="card-body">
                            <h5>Money Transfer Login</h5>
                            <!--<p class="card-subtitle mb-3">-->
                            <!--  made with bootstrap elements-->
                            <!--</p>-->
                            <form class="">
                              <div class="form-floating mb-3">
                                <input type="text" class="form-control border border-ecuzen numeric-input" placeholder="Enter your phone number" id="phone" maxlength="10"/>
                                <label ><i class="ti ti-device-mobile-check me-2 fs-4 text-eczn-blue"></i><span class="border-start line-eczn ps-3" ></span >Enter your phone number</label >
                              </div>
        
                              <div class="d-md-flex align-items-center">
                                <div class="mt-3 mt-md-0 mx-auto">
                                  <button type="button" class="btn btn-blue font-medium rounded-pill px-4 dmt-login" >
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



<!--add account modal-->


<div class="modal fade" id="add-account" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="addContactModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header d-flex align-items-center">
        <h5 class="modal-title">Add Account</h5>
        
               
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="add-contact-box">
          <div class="add-contact-content">
            <form id="addContactModalTitle">
              <div class="row">
                <div class="col-md-6">
                  <div class="mb-3 contact-name">
                    <input type="text" id="a-name" class="form-control" placeholder="Name" />
                    <span class="validation-text text-danger"></span>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="mb-3 contact-email">
                    <input type="text" id="a-account" class="form-control numeric-input" placeholder="Account Number" />
                    <span class="validation-text text-danger"></span>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-6">
                <div class="mb-3 contact-occupation">
                       <select class="form-control selectpicker" id="a-bank" data-live-search="true" style="width: 200px;">
                            <option value="0">Select</option>
                            @foreach($bankList as $bank)
                               <option value="{{ $bank->bid }}" data-ifsc="{{ $bank->ifsc }}" data-name="{{ $bank->bname }}">{{ $bank->bname }}</option>
                            @endforeach
                    </select>
                  <!--<select class="form-control" id="bankselect2">-->
                  <!--                  <option>select</option>-->
                  <!--                  @foreach($bankList as $global)-->
                  <!--                  <option value="{{$global->ifsc}}">{{$global->bname}}</option>-->
                  <!--                  @endforeach -->
                  <!--               </select>-->
                </div>

                </div>
                <div class="col-md-6">
                  <div class="mb-3 contact-phone">
                      <input type="text" id="a-ifsc" class="form-control" placeholder="IFSC Code" />
                    <span class="validation-text text-danger"></span>
                  </div>
                </div>
              </div>
              
              
              <div class="row">
                <div class="col-md-6">
                  <div class="mb-3 contact-name">
                    <input type="date" id="a-dob" class="form-control" placeholder="Date of birth" />
                    <span class="validation-text text-danger"></span>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="mb-3 contact-email">
                    <input type="text" id="a-pincode" class="form-control numeric-input" placeholder="Enter PIN Code" />
                    <span class="validation-text text-danger"></span>
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        
        <button id="btn-edit" class="btn btn-success rounded-pill px-4 verify">Verify Account</button>
        <button id="btn-add" class="btn btn-success rounded-pill px-4 dmt-add-account">Add</button>
        <button class="btn btn-danger rounded-pill px-4" data-bs-dismiss="modal">Discard</button>
      </div>
    </div>
  </div>
</div>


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
    $("#a-bank").change(function() {
        // Get the selected option
        var selectedOption = $(this).find("option:selected");
        var ifscCode = selectedOption.data("ifsc"); 
        $("#a-ifsc").val(ifscCode); // Example: assuming you have an input field with ID 'ifsc-input'
    });
});



  $(document).ready(function() {
    $('#searchable-select').select2({
      placeholder: 'Search for an option',
      allowClear: true
    });
  });

    

// document.addEventListener('DOMContentLoaded', function() {
//     const bankSelect = document.getElementById('a-bank');
//     const ifscInput = document.getElementById('a-ifsc');

//     function updateIFSC() {
//         const selectedOption = bankSelect.options[bankSelect.selectedIndex];
        
//         if (selectedOption.value !== "0") {
//             ifscInput.value = selectedOption.getAttribute('data-ifsc');
//         } else {
//             ifscInput.value = '';
//         }
//     }

//     bankSelect.addEventListener('change', function() {
//         updateIFSC();
//     });

//     setTimeout(function() {
//         updateIFSC();  
//     }, 100); // Slight delay for any first-time page render lag

// });

 </script>
    <script>
        // $("#staticBackdrop").modal("show");
        $.ajax({
            url : '/dmt-login',
            method : 'post',
            data :{
                'phone' : "{{session('phone')}}",
                '_token' : '{{csrf_token()}}',
            },
            success:function(data)
            {
                $("#staticBackdrop").modal("hide");
                if(data.status == 'SUCCESS')
                {
                    if(data.activity == 'dashboard')
                    {
                        $("#content").html(data.view);
                        dmtdata();
                    }
                    else
                    {
                        $("#content").html(data.view);
                    }
                }
                else
                {
                    error(data.message);
                }
            }
        })
    </script>
@endif





<script>
 $(".spinner-overlay").hide();
    $(".dmt-login").click(function(){
        var phone = $("#phone").val();
        if(phone.length != 10)
        {
            warning('Please enter your 10 digit mobile number');
            return;
        }
        $.ajax({
            url : '/dmt-login',
            method : 'post',
            data :{
                'phone' : phone,
                '_token' : '{{csrf_token()}}',
            },
            success:function(data)
            {
                
                if(data.status == 'SUCCESS')
                {
                    if(data.activity == 'dashboard')
                    {
                        shortmessagesuccess(data.message);
                        $("#content").html(data.view);
                        dmtdata();
                        $(".spinner-overlay").hide();
                    }
                    else
                    {
                           $(".spinner-overlay").hide();
                        shortmessageinfo(data.message);
                        
                           $(".spinner-overlay").hide();
                        $("#content").html(data.view);
                     
                    }
                }
                else
                {
                    error(data.message);
                }
            }
        })
    });
    
    $(document).delegate('.dmt-register-submit','click',function(){
        $("#staticBackdrop").modal("show");
    $.ajax({
        url : '/dmt-register/send-data',
        method : 'post',
        data : {
            'fname' : $("#fname").val(),
            'lname' : $("#lname").val(),
            'otp' : $("#otp").val(),
            'pincode' : $("#pincode").val(),
            'address' : $("#address").val(),
            'dob' : $("#dob").val(),
            'mobile' : $("#mobile").val(),
            'key' : $("#key").val(),
            '_token' : '{{csrf_token()}}',
        },
        success:function(data)
        {
            $("#staticBackdrop").modal("hide");
            if(data.status == 'SUCCESS')
            {
                successReload(data.message);
            }
            else
            {
               var errors="";
        	        $.each(data.data, function(key, value) {
        	            errors = errors+"\n"+value[0];
                    });
                    error(errors);
            }
        }
    })
})
function dmtdata()
{
    $("#staticBackdrop").modal("show");
    $.ajax({
       url : '/dmt-call-account-data',
       method : 'GET',
       data : {
           
       },
       success:function(data)
       {
           $("#staticBackdrop").modal("hide");
           if(data.status == 'SUCCESS')
           {
               shortmessagesuccess(data.message);
               $("#accountData").html(data.view);
               
           }
           else
           {
               shortmessageinfo(data.message);
           }
       }
    });
}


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



$(".dmt-add-account").click(function(){
    var name = $("#a-name").val();
    var account = $("#a-account").val();
    var ifsc = $("#a-ifsc").val();
    var bank = $("#a-bank").val();
    var dob = $("#a-dob").val();
    var pincode = $("#a-pincode").val();

    // Validation checks
    if (name.trim() == "" || account.trim() == "" || ifsc.trim() == "" || bank == "" || dob.trim() == "" || pincode.trim() == "" || pincode.length != 6) {
        info('Please send proper data!!');
        return;
    }

    $("#staticBackdrop").modal("show");
    $("#add-account").modal("hide");

    $.ajax({
        url: '/dmt-addaccount',
        method: 'POST',
        data: {
            'name': name,
            'account': account,
            'bid': bank,
            'ifsc': ifsc,
            'dob': dob,
            'pincode': pincode,
            '_token': "{{csrf_token()}}"
        },
        success: function(data) {
            $("#staticBackdrop").modal("hide");
            if (data.status == 'SUCCESS') {
                success(data.message);
                dmtdata();
            } else if (data.status == 'ERROR') {
                var errors = "";
                $.each(data.data, function(key, value) {
                    errors += "\n" + value[0];
                });
                error(errors);
            } else {
                shortmessageinfo(data.message);
            }
        }
    });
});



var numericInputs = document.getElementsByClassName('numeric-input');
    for (var i = 0; i < numericInputs.length; i++) {
        numericInputs[i].addEventListener('input', function(event) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    }
</script>
@include('users/footer')