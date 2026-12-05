@include('users.header')
<!-- Font Awesome -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
<link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.10.0/js/bootstrap-select.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.10.0/css/bootstrap-select.min.css" rel="stylesheet" />



<style>
   .no-scrollbar::-webkit-scrollbar {
   display: none;
   }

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

    /* Content styles */
    .content {
        padding: 20px;
    }
    .select-2-bank span.select2.select2-container.select2-container--default {
    width: 100% !important;
}

   
  
  
</style>
<br><br><br><br>
<div class="container">
    <div class="card bg-light-info shadow-none position-relative overflow-hidden" style="margin-top: 30px;">
      <div class="card-body px-4 py-3" style="padding-top: 80px !important;">
          <div class="row align-items-center">
                <div class="col-lg-4 order-lg-1 order-2">
                  <div class="d-flex align-items-center justify-content-around m-4">
                    <div class="text-center">
                      <i class="ti ti-currency-rupee fs-6 d-block mb-2" style="color:#000"></i>
                      <h4 class="mb-0 fw-semibold lh-1">
                                            @if($limit)
                      
                                                 @if($limit !== null && $limit->user_limit !== null)
                                                        {{$limit->user_limit - $DatatxnAmount}}
                                                    @else
                                                        0
                                                    @endif
                                                    
                                                     @endif
                          </h4>
                      <p class="mb-0 fs-4" style="color:#000">Day Limit</p>
                    </div>
                   
                  </div>
                </div>
                <div class="col-lg-4 mt-n3 order-lg-2 order-1">
                  <div class="mt-n5">
                    <div class="d-flex align-items-center justify-content-center mb-2">
                      <div class="linear-gradient d-flex align-items-center justify-content-center rounded-circle" style="width: 110px; height: 110px;";>
                        <div class="border border-4 border-white d-flex align-items-center justify-content-center rounded-circle overflow-hidden" style="width: 100px; height: 100px;";>
                          <img src="{{url('assets')}}/dist/images/profile/user-1.jpg" alt="" class="w-100 h-100">
                        </div>
                      </div>
                    </div>
                    <div class="text-center">
                      <h5 class="fs-5 mb-0 fw-semibold">{{$mobuser->name}} </h5>
                      <p class="mb-0 fs-4" style="color:#000">Phone :- {{$mobuser->mobile}}</p>
                    </div>
                  </div>
                </div>
                <div class="col-lg-4 order-last">
                  <ul class="list-unstyled d-flex align-items-center justify-content-center justify-content-lg-start my-3 gap-3">
                      <form method="post" action="{{route('advaddSpayout')}}">
                    @csrf
                    <input type="hidden"  class="form-control" name="phone" value="{{session('mobile')}}" id="phone1" >
                      
                    <li>
                        
                        <button type="submit" class="btn btn-primary" style="background:#151747"><i class="ti ti-user-plus"></i>&nbsp;&nbsp;Add Beneficiary</button>
                    </li>
                    </form>
                    
                    <li><a href="/adv-express-transfer"><button class="btn btn-warning dmt-logout"><i class="ti ti-logout"></i>&nbsp;&nbsp;Change Mobile Numbr</button></a></li>
                  </ul>
                </div>
              </div>
      </div>
   </div>
   
   
   
   
   
   
   <div class="row">
    
       
   <div class="col-lg-6">
         <div class="card">
            <div class="card-header">
               <h4 class="card-title">Advance Express Transfer</h4>
            </div>
                       <div class="spinner-overlay">
                <div class="spinner"></div>
            </div>
            <div class="card-body p-10">
               <div class="form-validation">
                  <form class="needs-validation" novalidate >
                   
                   <div class="row">
                      <div class="col-xl-12">
                         <div class="mb-3 row">
                            <label class="col-lg-4 col-form-label" for="validationCustom01">CUSTOMER MOB.
                               <span class="text-danger">*</span>
                            </label>
                            <div class="col-lg-8">
                                <input type="text" id="vrf" >
                                <input type="text" class="form-control numeric-input" id="mobile" value="{{ session('mobile') }}" readonly required maxlength="10">

                                
                               <div class="invalid-feedback">
                                  Mobile number
                               </div>
                            </div>
                         </div>
                         
                       <div class="mb-3 row">
                            <label class="col-lg-4 col-form-label" for="validationCustom01">Beneficiary Mobile Number
                               <span class="text-danger">*</span>
                            </label>
                            <div class="col-lg-8">
                               <input type="text" class="form-control numeric-input" id="beneficiarymobile" name="beneficiarymobile" value=""   required maxlength="10">
                               <div class="invalid-feedback">
                                  Mobile number
                               </div>
                            </div>
                         </div>  
                         
                         
                         
                         
                        <div class="mb-3 row">
                            <label class="col-lg-4 col-form-label" for="validationCustom02">BANK <span class="text-danger">*</span></label>
                            <div class="col-lg-8 select-2-bank">
                                <select class="form-control selectpicker" id="bankselect" data-live-search="true">
                                    <option value="">Select</option>
                                    @foreach($global as $bank)
                                        <option value="{{$bank->name}}" data-ifsc="{{$bank->ifscGlobal}}">{{$bank->name}} </option>
                                    @endforeach 
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3 row">
                            <label class="col-lg-4 col-form-label" for="validationCustom03">IFSC <span class="text-danger">*</span></label>
                            <div class="col-lg-8">
                                <input type="text" class="form-control" id="ifsc" placeholder="Enter IFSC code" required>
                                <div class="invalid-feedback">
                                    Enter IFSC code
                                </div>
                            </div>
                        </div>
                         <div class="mb-3 row">
                            <label class="col-lg-4 col-form-label" for="validationCustom03">ACCOUNT NO
                               <span class="text-danger">*</span>
                            </label>
                            <div class="col-lg-8">
                               <input type="text" class="form-control numeric-input account" id="account" placeholder="Enter account number" required>
                               <div class="invalid-feedback">
                                  Enter account number
                               </div>
                            </div>
                         </div>
                         <div class="mb-3 row">
                            <label class="col-lg-4 col-form-label" for="validationCustom03">A/C HOLDER NAME 
                               <span class="text-danger">*</span>
                            </label>
                            <div class="col-lg-6">
                               <input type="text" class="form-control acc_name" id="acc_name" placeholder="Enter account holder name " required>
                               <div class="invalid-feedback">
                                  Enter account holder name
                               </div>
                            </div>
                            <div class="col-lg-2">
                               <button type="button" class="btn btn-primary btn-sm verifyAcc">Verify</button>
                            </div>
                         </div>

                         <div class="mb-3 row">
                               <select class="form-control" id="actype">
                                  <option value="Savings">Savings</option>
                               </select>
                            
                         </div>
                         
                         <!-- Add the verify button -->
                         
                         <div class="mb-3 row">
                            <div class="col-lg-8 offset-lg-4">
                             
                            </div>
                          </div>
                           
                          
                          <div class="row">
                               
                                <div class="col-3">
                                   <button  type="button" class="btn btn-success txnamount"> Add Account </button>
                                </div>
                              <div class="col-lg-4">
                                <a href="/adv-accdash-mobile?phone={{session('mobile')}}"><button type="button"  class="btn btn-warning dmt-logout">
                                <i class="ti ti-arrow-left"></i>&nbsp;&nbsp;Back  </button></a>
                              </div>
                                  
                                
                                
                                
                                
                        </div>
                      
                   </div>
            

                 
               </div>
               </form>
               </div>
               
            </div>
         </div>
      </div>
   
   
   
   
   
   
   
      <div class="col-lg-6">
         <div class="card">
            <div class="card-header">
               <h4 class="card-title">Beneficiary List</h4>
            </div>
                       
            </div>
            <div class="card-body p-10">
               <div class="table-responsive">
                      <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                        <thead>
                          <tr>
                            <th>Date</th>
                            <th>Account Details</th>
                            <th>A/c Holder Name</th>
                            <th>Verify</th>
                            <th>Mobile No</th>
                            <th>Action</th>
                          </tr>
                        </thead>
                        <tbody>
                         @if(!empty($spayaddaccount))
                        @foreach($spayaddaccount as $transactions)
                        <tr>
                            <td>
                              <div class="d-flex align-items-center">
                                 <div class="ms-3">
                                    <span class="fw-normal">{{$transactions->created_at}}</span>
                                 </div>
                              </div>
                           </td>
                           <td>
                              <div class="d-flex align-items-center">
                                 <div class="ms-3">
                                    <h4 class="fs-4">{{$transactions->ifsc}}</h4>
                                    <span class="fw-normal">{{$transactions->acc_no}}</span>
                                 </div>
                              </div>
                           </td>
                           <td>
                              <h6 class="fw-semibold mb-0">{{$transactions->acc_name}}</h6>
                           </td>
                             <td>
                              <h6 class="fw-semibold mb-0">
                                   @if($transactions->acc_vrfy==1)
                              <i class="bi bi-check-circle" style="color: green; font-size: 24px;"></i> 
                                 @else
                               <i class="bi bi-exclamation-circle" style="color: red; font-size: 24px;"></i> 
                                 @endif
                              </h6>
                           </td>
                           
                           <td>
                              <h6 class="fw-semibold mb-0">{{$transactions->mobile_no}}</h6>
                           </td>
                           <td>
                               <form action="{{route('advpayOutTxn')}}" method="post">
                                         @csrf
                                <input type="hidden" name="accID" value="{{$transactions->id}}"
                              <div class="d-flex align-items-center">
                                 <div class="ms-3">
                                    <button type="submit" class="btn btn-success">Transfer</button>
                                    </form>
                           </td>
                        </tr>
                        @endforeach
                        @endif
                     </tbody>
                        
                      </table>
                    </div>
          
               
            </div>
         </div>
      </div>
      
       
   </div>
    
</div>
<!--Payment Modal -->



<!--Datatables-->
<script src="{{url('assets')}}/dashboard/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="{{url('assets')}}/dashboard/plugins/datatables/dataTables.bootstrap5.min.js"></script>
<!-- Buttons examples -->
<script src="{{url('assets')}}/dashboard/plugins/datatables/dataTables.buttons.min.js"></script>
<script src="{{url('assets')}}/dashboard/plugins/datatables/buttons.bootstrap5.min.js"></script>
<script src="{{url('assets')}}/dashboard/plugins/datatables/jszip.min.js"></script>
<script src="{{url('assets')}}/dashboard/plugins/datatables/pdfmake.min.js"></script>
<script src="{{url('assets')}}/dashboard/plugins/datatables/vfs_fonts.js"></script>
<script src="{{url('assets')}}/dashboard/plugins/datatables/buttons.html5.min.js"></script>
<script src="{{url('assets')}}/dashboard/plugins/datatables/buttons.print.min.js"></script>
<script src="{{url('assets')}}/dashboard/plugins/datatables/buttons.colVis.min.js"></script>
<!-- Responsive examples -->
<script src="{{url('assets')}}/dashboard/plugins/datatables/dataTables.responsive.min.js"></script>
<script src="{{url('assets')}}/dashboard/plugins/datatables/responsive.bootstrap4.min.js"></script>
<script src="{{url('assets')}}/dashboard/assets/pages/jquery.datatable.init.js"></script>



<script>
    document.getElementById('bankselect').addEventListener('change', function() {
        // Get the selected option
        const selectedOption = this.options[this.selectedIndex];
        
        // Get the IFSC code from the selected option's data attribute
        const ifscCode = selectedOption.getAttribute('data-ifsc');
        
        // Set the IFSC code in the input field
        document.getElementById('ifsc').value = ifscCode || ''; // If no bank is selected, set an empty string
    });
</script>

<script>




   var numericInputs = document.getElementsByClassName('numeric-input');
   for (var i = 0; i < numericInputs.length; i++) {
       numericInputs[i].addEventListener('input', function(event) {
           this.value = this.value.replace(/[^0-9]/g, '');
       });
   }
  
       
     
    
    //acount verify code 
        $("#actype").hide();
         $("#vrf").val("0");
        $("#vrf").hide();
         $(".spinner-overlay").hide();
           $(document).on("click", ".verifyAcc", function() {
              $(".spinner-overlay").show();
               var account = $("#account").val();
               var ifsc = $("#ifsc").val();
               $("#verifyAcc").hide();
               console.log("Account: " + account);  // Debugging statement
               console.log("IFSC: " + ifsc);  // Debugging statement
               
               if (account == "" || ifsc == "") {
                   alert('Please share all data');
                    $(".spinner-overlay").hide();
                   return;
                  
               }
               
               $.ajax({
                   url: "{{ route('advaccountVerifyexpress') }}",
                   method: 'post',
                   data: {
                       "account": account,
                       "ifsc": ifsc,
                       "_token": "{{ csrf_token() }}"
                   },
                   
                   success: function(data) {
                       if (data.status == 'SUCCESS') {
						    $("#vrf").val("1");
							
                           $("#acc_name").val(data.name);
                          
                           $("#verifyAcc").hide();
                          
                           $(".account").prop("disabled", true);
                           $(".acc_name").prop("disabled", true);
                           $(".spinner-overlay").hide();
                       } else {
                           alert("Error: " + data.message);  // Complete the else block
						    
						   
						   
                       }
                   },
                   error: function(xhr, status, error) {
                       console.error("AJAX error: " + status + ": " + error);  // Debugging for AJAX errors
					    try {
						var response = JSON.parse(xhr.responseText);  // Parse the JSON manually
						alert("Error: " + response.message);  // Show proper error message
					} catch (e) {
						alert("An unknown error occurred."); // Fallback if JSON parsing fails
					}
					$(".spinner-overlay").hide(); // Don't forget to hide the spinner in case of error
						
						
						
						
						
						
						
						
						
						
						
						
					                      }
               });
           });

  //end account verfiy code 
   
   //start txn payout code

$(".txnamount").click(function() {
    $(".spinner-overlay").show();
    $(this).prop("disabled", true);
    var mobile = $("#mobile").val() || "{{ session('mobile') }}"; // Handle mobile value
    var bank = $("#bankselect").val();
    var accountno = $("#account").val();
    var accname = $("#acc_name").val();
    var ifsc = $("#ifsc").val();
    var actype = $("#actype").val();
    var vrf = $("#vrf").val();
	 var beneficiarymobile = $("#beneficiarymobile").val();
	
	
	

    // Check if all required fields are filled
    if (!mobile || !bank || !accountno || !accname || !ifsc || !actype) {
        info('Please share all data');
        $(".txnamount").prop("disabled", false);
        $(".spinner-overlay").hide();
        return;
    }

    // Proceed with AJAX if validation passed
    $.ajax({
        url: "{{route('advpayTxn')}}",
        method: 'post',
        data: {
            "mobile": mobile,
            "bank": bank,
            "accno": accountno,
            "accname": accname,
            "ifsc": ifsc,
            "actype": actype,
            "vrf": vrf, "beneficiarymobile": beneficiarymobile,
            "_token": "{{csrf_token()}}"
        },
        success: function(data) {
            if (data.status == 'SUCCESS') {
                $("#name").val(data.name);
                $(".txnamount").prop("disabled", false);
                $(".spinner-overlay").hide();
                success(data.message);
				  // Redirect after success
				  
        window.location.href = "adv-accdash-mobile?phone={{ session('mobile') }}";
				
				
				
            } else {
                error(data.message);
                $(".txnamount").prop("disabled", false);
                $(".spinner-overlay").hide();
            }
        }
    });
});

</script>
@include('users.footer')