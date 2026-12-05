@include('users.header')

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<style>

	.lbl-green {
	background-color: green !important;
	color: white !important;
	padding: 10px 15px;
	border-radius: 5px;
	cursor: pointer;
	display: inline-block;
}


   .no-scrollbar::-webkit-scrollbar {
   display: none;
   }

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
    
    table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            background-color: #fff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #007BFF;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #f1f1f1;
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
                                                 @if($limit !== null && $limit->user_limit !== null)
                                                        {{$limit->user_limit - $DatatxnAmount}}
                                                    @else
                                                        0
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
                    
                    <li><a href="/adv-express-transfer"><button class="btn btn-warning dmt-logout"><i class="ti ti-logout"></i>&nbsp;&nbsp;Change Mobile Number</button></a></li>
                  </ul>
                  
                  <div class="col-lg-12 butt">
                            <label class="lbl-green text-white w-100" data-bs-target="#login-modal">
                                PGWallet Balance :- {{$user1->pgWallet}}  
                            </label>
                        </div>
                  
                  
                  
                </div>
              </div>
      </div>
   </div>
   <div class="row">
      <div class="col-lg-6">
         <div class="card">
            <div class="card-header">
               <h4 class="card-title">Advance Express Transfer </h4>
            </div>
            
            <div class="spinner-overlay">
                <div class="spinner"></div>
            </div>
            <div class="card-body p-4">
               <div class="form-validation">
                  <form class="needs-validation" novalidate >
                   
                   <div class="row">
                      <div class="col-xl-12">
                         <div class="mb-3 row">
                            <label class="col-lg-4 col-form-label" for="validationCustom01" style="font-size: 12px;">CUSTOMER MOB.
                               <span class="text-danger">*</span>
                            </label>
                            <div class="col-lg-8">
                               <input type="text" class="form-control numeric-input" id="mobile" value="{{session('mobile')}}" disabled required maxlength="10">
                               <div class="invalid-feedback">
                                  Mobile number
                               </div>
                            </div>
                         </div>
                         
                         
                         <div class="mb-3 row">
                            <label class="col-lg-4 col-form-label" for="validationCustom01" style="font-size: 12px;">Beneficiary Mobile Number
                               <span class="text-danger">*</span>
                            </label>
                            <div class="col-lg-8">
                               <input type="text" class="form-control numeric-input" id="beneficiarymobile" name="beneficiarymobile"  value="{{$spayaddaccount[0]->beneficiarymobile}}"   required maxlength="10" disabled="disabled">
                               <div class="invalid-feedback">
                                  Mobile number
                               </div>
                            </div>
                         </div>
                         
                         
                         
                         
                         <div class="mb-3 row">
                            <div class="col-lg-8">
                               <input type="hidden" class="form-control" value="{{$spayaddaccount[0]->email_id}}" id="email_id" disabled placeholder="Enter Email id" required >
                            </div>
                         </div>
                         <div class="mb-3 row">
                            <label class="col-lg-4 col-form-label" for="validationCustom02" style="font-size: 12px;">BANK <span class="text-danger">*</span>  
                            </label>
                            <div class="col-lg-8">
                               <select class="form-control" id="bankselect" disabled>
                                   
                                  <option value="{{$spayaddaccount[0]->bank_name}}" >{{$spayaddaccount[0]->bank_name}}</option>
                                 
                               </select>
                            </div>
                         </div>
                         <div class="mb-3 row">
                            <label class="col-lg-4 col-form-label" for="validationCustom03" style="font-size: 12px;">ACCOUNT NO
                               <span class="text-danger">*</span>
                            </label>
                            <div class="col-lg-8">
                               <input type="text" class="form-control numeric-input"  id="account" value="{{$spayaddaccount[0]->acc_no}}" disabled required>
                               <div class="invalid-feedback">
                                  Enter account number
                               </div>
                            </div>
                         </div>
                         <div class="mb-3 row">
                            <label class="col-lg-4 col-form-label" for="validationCustom03" style="font-size: 12px;">A/C HOLDER NAME 
                               <span class="text-danger">*</span>
                            </label>
                            <div class="col-lg-8">
                               <input type="text" class="form-control" value="{{$spayaddaccount[0]->acc_name}}" id="acc_name" disabled required>
                               <div class="invalid-feedback">
                                  Enter account holder name
                               </div>
                            </div>
                         </div>
                         <div class="mb-3 row">
                            <label class="col-lg-4 col-form-label" for="validationCustom03" style="font-size: 12px;">IFSC
                               <span class="text-danger">*</span>
                            </label>
                            <div class="col-lg-8">
                               <input type="text" class="form-control" value="{{$spayaddaccount[0]->ifsc}}"  id="ifsc" disabled  required>
                               <div class="invalid-feedback">
                                  Enter IFSC code
                               </div>
                            </div>
                         </div>
                         <div class="mb-3 row">
                            
                            <div class="col-lg-8">
                               <select class="form-control" id="actype" disabled>
                                  <option value="{{$spayaddaccount[0]->acc_type}}">{{$spayaddaccount[0]->acc_type}}</option>
                               </select>
                            </div>
                         </div>
                         <div class="mb-3 row">
                            <label class="col-lg-4 col-form-label" for="validationCustom03" style="font-size: 12px;">Payment Mode
                               <span class="text-danger">*</span>
                            </label>
                            <div class="col-lg-8">
                               <select class="form-control" id="txntype">
                                  <option>Select Mode</option> 
                                  <option value="IMPS">IMPS</option>
                                  <?php /*?><option value="NEFT">NEFT</option><?php */?>
                               </select>
                            </div>
                         </div>
                         <div class="mb-3 row">
                            <label class="col-lg-4 col-form-label" for="validationCustom03" style="font-size: 12px;">Transfer Amount
                               <span class="text-danger">*</span>
                            </label>
                            <div class="col-lg-8">
                               <input type="text" class="form-control numeric-input" id="amount" placeholder="Enter Transfer Amount" required>
                            </div>
                         </div>
                        
                         
                         <!-- Add the verify button -->
                         
                         
                      </div>
                   </div>
                </form>
                  <div class="mb-3 row" id="txnbtn">
                              <div class="col-lg-4">
                                 <button  class="btn btn-success text-white w-100 " id="showpin" data-toggle="modal" data-target="#confirmationModal">Transfer</button>
                              </div>
                               <div class="col-lg-4">
                                <a href="/adv-accdash-mobile?phone={{session('mobile')}}"><button class="btn btn-warning dmt-logout">
                                <i class="ti ti-arrow-left"></i>&nbsp;&nbsp;Back </button></a>
                              </div>
                              
                              
                              
                         </div>
               </div>
               
            </div>
         </div>
      </div>
      <div class="col-lg-6">
         <div class="card">
            <div class="card-header">
               <h4 class="card-title" id="card-title">Last recent transactions</h4>
            </div>
            <div class="card-body p-4" id="txndata">
               <div class="table-responsive rounded-2 mb-4 overflow-scroll no-scrollbar">
                  <table class="table border text-nowrap customize-table mb-0 align-middle ">
                     <thead class="text-dark fs-4">
                        <tr>
                           <th>
                              <h6 class="fs-4 fw-semibold mb-0">Date</h6>
                           </th>
                           <th>
                              <h6 class="fs-4 fw-semibold mb-0">Customer</h6>
                           </th>
                           <th>
                              <h6 class="fs-4 fw-semibold mb-0">Status</h6>
                           </th>
                           <th>
                              <h6 class="fs-4 fw-semibold mb-0">Ref No</h6>
                           </th>
                           <th><h6 class="fs-4 fw-semibold mb-0">Receipt</h6></th>
                        </tr>
                     </thead>
                       <tbody>
                        @foreach($txnDetails as $txnDetails)
                        <tr>
                            
                           <td>
                              <div class="d-flex align-items-center">
                                 <div class="ms-3">
                                    
                                    <span class="fw-normal">{{$txnDetails->txn_date}}</span>
                                 </div>
                              </div>
                           </td>
                           <td>
                              <h6 class="fw-semibold mb-0">{{$txnDetails->accountHolderName}}</h6>
                              <span class="fw-normal">{{$txnDetails->accountNo}}</span>
                           </td>
                           
                           <td>
                              <h6 class="fw-semibold mb-0">{{$txnDetails->txnAmount}}</h6>
                              <span class="fw-normal">{{$txnDetails->txnStatus}}</span>
                           </td>
                           <td>
                              <h6 class="fw-semibold mb-0">{{$txnDetails->orderRefNo}}</h6>
                            <!--  <span class="fw-normal">{{$txnDetails->bankRefNo}}</span>-->
                           </td>
                           <td>
                           
                             <a href="{{ route('advtransaction.print', $txnDetails->id) }}" target="_blank" class="btn btn-sm btn-primary">Print</a>
            
                           
                           
                           
                           
                          <?php /*?> <input type="hidden" id="rpid" value="{{$txnDetails->orderRefNo}}">
                                    <button id="downloadPdf" class="btn btn-primary">Receipt</button><?php */?></td>
                        </tr>
                        @endforeach
                     </tbody>
                  </table>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>




<!-- Confirmation Modal -->
<div class="modal fade" id="confirmationModal" tabindex="-1" role="dialog" aria-labelledby="confirmationModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmationModalLabel">Confirm Deletion</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="close_box()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="mb-3 row">
                    
                            <label class="col-lg-4 col-form-label" for="validationCustom03">Transfer Amount
                               <span class="text-danger">*</span>
                            </label>
                            <div class="col-lg-8">
   <input type="text" class="form-control numeric-input" id="amount2" readonly placeholder="Enter Transfer Amount" required>
                            </div>
                         </div>
                         
                          <div class="mb-3 row">
                            <label class="col-lg-4 col-form-label" for="validationCustom03">Txn Pin
                               <span class="text-danger">*</span>
                            </label>
                            <div class="col-lg-8">
                               <input type="password" class="form-control numeric-input" id="pin" placeholder="pin" required>
                            </div>
                         </div>
                
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" onclick="close_box()">Cancel</button>
                <button type="button" class="btn btn-danger txnamount" >Submit</button>
            </div>
        </div>
    </div>
</div>





<script>
    $(document).ready(function() {
        $('#showpin').on('click', function() {
            var amount = $("#amount").val();
            $('#amount2').val(amount);
            $('#modalBody').text('You entered: ' + amount);
            $('#confirmationModal').modal('show');
        });
    });
</script>


<!-- After Payment receipt Modal -->

<script>

   // Restrict numeric inputs
   var numericInputs = document.getElementsByClassName('numeric-input');
   for (var i = 0; i < numericInputs.length; i++) {
       numericInputs[i].addEventListener('input', function(event) {
           this.value = this.value.replace(/[^0-9]/g, '');
       });
   }
   

   
   
   
   // Initialize UI elements
   $(".spinner-overlay").hide();
   $("#actype").hide();

   $(".txnamount").click(function() {
       $(".spinner-overlay").show();
       $(this).prop("disabled", true);
       // Collect input values
       var mobile = $("#mobile").val();
      
       var bank = $("#bankselect").val();
       var accountno = $("#account").val();
       var accname = $("#acc_name").val();
       var ifsc = $("#ifsc").val();
       var actype = $("#actype").val();
       var txntype = $("#txntype").val();
       var amount = $("#amount").val();
        var pin = $("#pin").val();
         var beneficiarymobile = $("#beneficiarymobile").val();
       // Validate input
       
       if (pin === "") {
            info('Please provide your PIN');
            $(".txnamount").prop("disabled", false);
            $(".spinner-overlay").hide();
            return;
        } else if (mobile === "") {
            info('Please provide your mobile number');
            $(".txnamount").prop("disabled", false);
            $(".spinner-overlay").hide();
            return;
        
        } else if (bank === "") {
            info('Please provide your bank name');
            $(".txnamount").prop("disabled", false);
            $(".spinner-overlay").hide();
            return;
        } else if (accountno === "") {
            info('Please provide your account number');
            $(".txnamount").prop("disabled", false);
            $(".spinner-overlay").hide();
            return;
        } else if (accname === "") {
            info('Please provide your account name');
            $(".txnamount").prop("disabled", false);
            $(".spinner-overlay").hide();
            return;
        } else if (ifsc === "") {
            info('Please provide your IFSC code');
            $(".txnamount").prop("disabled", false);
            $(".spinner-overlay").hide();
            return;
        } else if (actype === "") {
            info('Please provide your account type');
            $(".txnamount").prop("disabled", false);
            $(".spinner-overlay").hide();
            return;
        } else if (txntype === "") {
            info('Please provide the transaction type');
            $(".txnamount").prop("disabled", false);
            $(".spinner-overlay").hide();
            return;
        } else if (amount === "") {
            info('Please provide the transaction amount');
            $(".txnamount").prop("disabled", false);
            $(".spinner-overlay").hide();
            return;
        }

// If all fields are filled, you can proceed with the transaction

       
       
       
       
       
       
       // AJAX request
       $.ajax({
           url: "{{route('advptxn')}}",
           method: 'post',
           data: {
               mobile: mobile,
               bank: bank,
               accno: accountno,
               accname: accname,
               ifsc: ifsc,
               actype: actype,
               txntype: txntype,
               amount: amount,
               pin: pin, beneficiarymobile: beneficiarymobile,
               _token: "{{csrf_token()}}"
           },
           success: function(data) {
               if (data.status === 'SUCCESS') {
                  
                  success(data.message);
                   location.reload();
               } else {
                   error(data.message);
               }
           },
           error: function(jqXHR, textStatus, errorThrown) {
               error('An error occurred: ' + textStatus);
           },
           complete: function() {
               $(".txnamount").prop("disabled", false);
               $(".spinner-overlay").hide();
           }
       });
   });
</script>

<script>
  $(document).on("click", "#downloadPdf", function() {
    var rid = $(this).closest('tr').find('input#rpid').val();

    if (!rid) {
        info('Invalid Data!');
        return; 
    }

    $.ajax({
        url: '/adv-download-pdf', // Ensure this URL matches your route
        method: 'GET',
        data: { id: rid },
        xhrFields: {
            responseType: 'blob' // Important to handle binary data
        },
        success: function(data) {
            var blob = new Blob([data], { type: 'application/pdf' });
            var link = document.createElement('a');
            link.href = window.URL.createObjectURL(blob);
            link.download = 'receipt.pdf'; // Specify the filename
            link.click();

            $("#staticBackdrop").modal("hide");
        },
        error: function(xhr) {
            $("#staticBackdrop").modal("hide");
            info('An error occurred while downloading the PDF.');
        }
    });   
});

function close_box()
{
	
	$(".modal-backdrop.fade.show").remove();
}



</script>  

@include('users.footer')