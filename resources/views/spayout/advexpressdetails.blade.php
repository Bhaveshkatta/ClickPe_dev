@include('users.header');
<style>	.lbl-green {
	background-color: green !important;
	color: white !important;
	padding: 10px 15px;
	border-radius: 5px;
	cursor: pointer;
	display: inline-block;
}
        .gradient-background {
            background: linear-gradient(to right, #1fa0ff36, #1fa0ff36);
            color: white; /* Text color for better visibility */
        }
        .htn{
            height:100px;
        }
    </style>
    <br><br><br><br>
<div class="container">
        <div class="card overflow-hidden gradient-background">
            <div class="htn"></div>
            <div class="card-body  p-0">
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
                      <h5 class="fs-5 mb-0 fw-semibold">Welcome {{$mobuser->name}} </h5>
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
          <div id="accountData"></div>
           <div class="row">
      <div class="col-lg-6">
         <div class="card">
            <div class="card-header">
               <h4 class="card-title" id="card-title">Account Lists</h4>
            </div>
            <div class="card-body p-4"  >
                <div class="table-responsive rounded-2 mb-4">
                    <div class="overflow-x-auto" style="white-space: nowrap;">
                        <table class="table border text-nowrap customize-table mb-0 align-middle">
                          <thead class="text-dark fs-4">
                            <tr><th><h6 class="fs-4 fw-semibold mb-0">Sno</h6></th>
                              <th><h6 class="fs-4 fw-semibold mb-0">Accounts</h6></th>
                               
                              
                              <th><h6 class="fs-4 fw-semibold mb-0">Verify</h6></th>
                              <th><h6 class="fs-4 fw-semibold mb-0">Action</h6></th>
                              <th><h6 class="fs-4 fw-semibold mb-0">#</h6></th>
                            </tr>
                          </thead>
                          
                          <tbody class="overflow-x-auto" style="white-space: nowrap;">
                          
                          
                          @php $k = 1; @endphp
                              @foreach($accDetails as $acData)
                            <tr>
                             <td>{{ $k++ }}</td> <!-- Counter Column -->
                              <td>
                                <div class="d-flex align-items-center">
                                  <div class="ms-3">
                                  <p class="mb-0 fw-normal fs-4">{{$acData->acc_name}}</p>
                                    <h6 class="fs-4 fw-semibold mb-0">{{$acData->acc_no}}</h6>
                                    <span class="fw-normal" style="float:left; width:100%;">{{$acData->ifsc}}</span>
                                    <span class="fw-normal"  style="float:left; width:100%;">{{$acData->bank_name}}</span>   
                               	 <span class="fw-normal"  style="float:left; width:100%;">Mob.No {{$acData->mobile_no}}</span>         
                                    
                                                                     
                                  </div>
                                </div>
                              </td>
                               
                              
                              <td>
                                 <div class="d-flex align-items-center">
                                 @if($acData->acc_vrfy==1)
                                 <i class="bi bi-patch-check-fill" style="color: green;"></i>
                                 @else
                                 <i class="bi bi-x-octagon-fill" style="color: red;"></i>
                                 @endif
                                </div>
                                  
                              </td>
                              <td>
                              
                                <form action="{{route('advpayOutTxn')}}" method="post">
                                         @csrf
                                <input type="hidden" name="accID" value="{{$acData->id}}"
                              <div class="d-flex align-items-center">
                                 <div class="ms-3">
                                    <button type="submit" class="btn btn-success">Transfer</button>
                                    </form>
                                    
                                    
                              </td>
                              <td>
                                  
                                  <input type="hidden" id="accId" value="{{$acData->id}}">
                                    <button class="btn btn-sm btn-danger deleteAcc" data-acc-id="{{$acData->id}}">Delete</button>
                              </td>
                            </tr>
                            @endforeach
                          </tbody>
                          
                          
                          
                          
                        </table>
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
                       
                       
             @if(isset($txnDetails) && count($txnDetails) > 0)
    @foreach($txnDetails as $txn)
        <tr>
            <td>
                <div class="d-flex align-items-center">
                    <div class="ms-3">
                        <span class="fw-normal">{{ $txn->txn_date }}</span>
                    </div>
                </div>
            </td>
            <td>
                <h6 class="fw-semibold mb-0">{{ $txn->accountHolderName }}</h6>
                <span class="fw-normal">{{ $txn->accountNo }}</span>
            </td>
            <td>
                <h6 class="fw-semibold mb-0">{{ $txn->txnAmount }}</h6>
                <span class="fw-normal">{{ $txn->txnStatus }}</span>
            </td>
            <td>
                <h6 class="fw-semibold mb-0">{{ $txn->orderRefNo }}</h6>
            </td>
            <td>
            
            
             <a href="{{ route('advtransaction.print', $txn->id) }}" target="_blank" class="btn btn-sm btn-primary">Print</a>
             
             
             
             
               <?php /*?> <input type="hidden" id="rpid" value="{{ $txn->orderRefNo }}">
                <button id="downloadPdf" class="btn btn-primary">Receipt</button><?php */?>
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
          
          
          
          
          
          
          
          
          
          
          
          
          
          
          
<script>

  $(document).ready(function() {
    // Set up CSRF token for AJAX requests
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(".deleteAcc").click(function() {
        var accId = $("#accId").val();
        var $button = $(this);
        var originalText = $button.text();
        $button.html("Waiting...");
        $button.prop("disabled", true);

        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Yes, delete it!",
            cancelButtonText: "Cancel",
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('advspayDeleteAccount', ':account') }}".replace(':account', accId),
                    type: 'DELETE',
                    data : {
                        '_token' : '{{csrf_token()}}',
                    },
                    success: function(data) {
                        if (data.status === 'SUCCESS') {
                            Swal.fire('Deleted!', data.message, 'success');
                            // Optionally refresh or redirect
                        } else {
                            Swal.fire('Error!', data.message, 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error!', 'There was a problem with the request.', 'error');
                    },
                    complete: function() {
                        $button.html(originalText);
                        $button.prop("disabled", false);
                    }
                });
            } else {
                $button.html(originalText);
                $button.prop("disabled", false);
            }
        });
    });
});




$(".dmt-transfer").click(function(){
    var $button = $(this);
    var bene_id = $button.data('bene_id');
    var mode = $button.data('mode');
    var ifscCode = $button.data('ifsccode');
    $("#transfer-mode").val(mode);
    $("#transfer-bene-id").val(bene_id);
    $("#transfer-ifscCode").val(ifscCode);
    $("#dmt-transfer").modal("show");
})

$(".dmt-send-money").click(function(){
    var mode = $("#transfer-mode").val();
    var bene_id = $("#transfer-bene-id").val();
    var amount = $("#transfer-amount").val();
    var ifsc = $("#transfer-ifscCode").val();
    if(mode == "" || bene_id == "" || amount == "" || amount <= 0||ifsc == "")
    {
        info('Please send valid data');
        return;
    }
    $(".modal").modal("hide");
    $("#staticBackdrop").modal("show");
    $.ajax({
        url : '/initiate-dmt-transaction',
        method : 'post',
        data : {
            'mode' : mode,
            'bene_id' : bene_id,
            'amount' : amount,
            'ifsc' : ifsc,
            '_token' : '{{csrf_token()}}',
        },
        success:function(data)
        {
            $("#staticBackdrop").modal("hide");
            if(data.status == 'SUCCESS')
            {
                previousView = data.view;
                txnsuccessNew(data.message,data.view);
            }
            else if(data.status == 'INFO')
            {
                info(data.message);
            }
            else
            {
                error(data.message);
            }
        }
    })
})
function transactions(otp)
{
    $(".modal").modal("hide");
    $("#staticBackdrop").modal("show");
    $.ajax({
        url : '/do-dmt-transactions',
        method : 'post',
        data :{
            "otp" : otp,
            "_token" : "{{csrf_token()}}"
        },
        success:function(data)
        {
            $(".modal").modal("hide");
            if(data.status == 'SUCCESS')
            {
                $("#pop-tool-modal").modal("show");
                $("#receipt-data").html(data.view);
            }
            else if(data.status == 'INFO')
            {
                $("#otp-pin-modal").modal("show");
                $(".pin-modal-title").html('Please enter 6-digit OTP');
                $(".pin-otp-modal-body").html(previousView);
            }
            else
            {
                error(data.message);
            }
        }
    })
}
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