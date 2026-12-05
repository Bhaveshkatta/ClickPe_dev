@include('users.header')
<style>
   
    .icon-img img{
        width: 100%;
        
    }
            .dash-service{
            min-height: 180px !important;
        }
</style><style>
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
        display: none!important; /* Hidden by default */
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

<div class="container-fluid">
          <div class="card bg-light-info shadow-none position-relative overflow-hidden">
            <div class="card-body px-4 py-3">
              <div class="row align-items-center">
                <div class="col-9">
                  <h4 class="fw-semibold mb-8">Credit Card Bill Pay</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item"><a class="text-muted" href="/">Dashboard</a></li>
                      <li class="breadcrumb-item" aria-current="page">Credit Card Bill Pay</li>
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
            <div class="card-body p-4 pb-0">
                <div class="row">
                   <div id="content">
        <div class="card-body p-4 pb-0">
            <div class="row">
                <div class="col-lg-6">
                     
                    <div class="card">
                    @if($status=='ERROR')
                    <div style="padding: 40px;text-align: center;color: red;font-size: 20px;">Service provider down please contact to admin!!</div>
                    
                   @else
                    
        <div class="spinner-overlay">
                <div class="spinner"></div>
            </div>            
                    
                    
                        <div class="card-body">
                           

                            <div class="mb-3">
                                <select class="form-control border border-ecuzen" name="billerbank" id="billerbank">
                                    <option value="0">select</option>
                                     @foreach($results as $dat)
                                    <option data-thumbnail="{{$dat->bank_id}}" value="{{$dat->bank_id}}">{{$dat->bank_name}}</option>
                                    @endforeach
                                    
                                </select>
                            </div>
                            
                      <div class="form-floating mb-3">
    <input type="email" class="form-control border border-ecuzen" id="cardno" placeholder="Enter Credt Card Number ">
    <label style="color: #000;font-size: 17px;font-weight: bold;"> <span class="border-start   ps-3">Enter Credt Card Number </span></label>
</div>      
                            
                            
                            
                            <div class="form-floating mb-3">
    <input type="email" class="form-control border border-ecuzen" id="amount" placeholder="Enter Amount">
    <label><span class="border-start   ps-3">Enter Amount</span></label>
</div>





<button type="button" class="btn btn-blue text-white font-medium rounded-pill px-4 pay-bill">
    <div class="d-flex align-items-center">
        <i class="ti ti-send me-2 fs-4"></i>
        <span class="btn-text">Pay Bill</span>
    </div>
</button>
                             
                            
                        </div>
                        
                    @endif     
                        
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
                </div>              
              </div>
         </div>
</div>


<!--Datatables-->
 
<!--Pay Bill Modal-->
<div class="modal " id="pay-bill-modal" tabindex="-1" aria-labelledby="vertical-center-modal" aria-hidden="true" data-bs-backdrop="static"  data-bs-keyboard="false" >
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
 
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>

 
 $(".pay-bill").click(function() {
    var $btn = $(this);
    var $textSpan = $btn.find(".btn-text");
    var originalText = $textSpan.text();

    $(".spinner-overlay").show();
    $btn.prop("disabled", true);
    $textSpan.text("Please wait, bill processing...");

    var bank = $("#billerbank").val();
    var amount = $("#amount").val();
    var cardno = $("#cardno").val().replace(/\s+/g, '');

    if (!bank || !amount || !cardno) {
        info('Please share all data');
        $(".txnamount").prop("disabled", false);
        $(".spinner-overlay").hide();
        $btn.prop("disabled", false);
        $textSpan.text(originalText);
        return;
    }

    $.ajax({
        url: "{{ route('billpaycreditcard') }}",
        method: 'POST',
        data: {
            bank: bank,
            amount: amount,
            cardno: cardno,
            _token: "{{ csrf_token() }}"
        },
        success: function(data) {
            $(".spinner-overlay").hide();
            $(".txnamount").prop("disabled", false);
            $btn.prop("disabled", false);
            $textSpan.text(originalText);

            if (data.status === 'SUCCESS') {
				$("#pay-bill-modal").modal("show");
                        $("#receipt-data").html(data.view);
				
				
               // $("#name").val(data.name);
                //success(data.message);
				
				  // ✅ Reset form fields
                $("#billerbank").val("0");
                $("#amount").val("");
                $("#cardno").val("");
                $("#name").val("");

				
				
				
                //window.location.href = "/billpage"; // Change to your bill success page
            } else {
                error(data.message);
            }
        },
        error: function() {
            $(".spinner-overlay").hide();
            $(".txnamount").prop("disabled", false);
            $btn.prop("disabled", false);
            $textSpan.text(originalText);
            error("Something went wrong. Please try again.");
        }
    });
});

</script>


<script>
document.getElementById('cardno').addEventListener('input', function (e) {
    let value = e.target.value.replace(/\D/g, ''); // Remove non-digit characters
    value = value.substring(0, 16); // Limit to 12 digits
    let formatted = value.match(/.{1,4}/g)?.join(' ') || '';
    e.target.value = formatted;
});
</script>
@include('users.footer')





