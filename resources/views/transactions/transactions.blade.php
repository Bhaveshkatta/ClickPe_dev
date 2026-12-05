@include('users.header')

<style>
    .loading {
 --speed-of-animation: 0.9s;
 --gap: 6px;
 --first-color: #4c86f9;
 --second-color: #49a84c;
 --third-color: #f6bb02;
 --fourth-color: #f6bb02;
 --fifth-color: #2196f3;
 display: flex;
 justify-content: center;
 align-items: center;
 width: 100px;
 gap: 6px;
 height: 100px;
}

.loading span {
 width: 4px;
 height: 50px;
 background: var(--first-color);
 animation: scale var(--speed-of-animation) ease-in-out infinite;
}

.loading span:nth-child(2) {
 background: var(--second-color);
 animation-delay: -0.8s;
}

.loading span:nth-child(3) {
 background: var(--third-color);
 animation-delay: -0.7s;
}

.loading span:nth-child(4) {
 background: var(--fourth-color);
 animation-delay: -0.6s;
}

.loading span:nth-child(5) {
 background: var(--fifth-color);
 animation-delay: -0.5s;
}

@keyframes scale {
 0%, 40%, 100% {
  transform: scaleY(0.05);
 }

 20% {
  transform: scaleY(1);
 }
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
</style>

<div class="container-fluid">
          <div class="card bg-light-info shadow-none position-relative overflow-hidden">
            <div class="card-body px-4 py-3">
              <div class="row align-items-center">
                <div class="col-9">
                  <h4 class="fw-semibold mb-8">{{$header}}</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item"><a class="text-muted" href="/">Dashboard</a></li>
                      <li class="breadcrumb-item" aria-current="page">{{strtoupper($type)}}</li>
                    </ol>
                  </nav>
                </div>
                <div class="col-3">
                  <div class="text-center mb-n5">  
                    <img src="{{url('assets')}}/images/psa-logo.png" alt="" class="img-fluid mb-n4">
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
              <div  class="col-lg-3"></div>
            <div class="col-lg-6 ">
              <div class="card ">
                   <div class="card-header">
                        <h4 class="card-title">{{strtoupper($type)}}</h4>
                    </div>
                     <div class="spinner-overlay">
                <div class="spinner"></div>
            </div>
                <div class="card-body p-4">
                    <div class="form-validation">
                                         <form class="needs-validation" novalidate >
                                <div class="row">
                                    <div class="col-xl-12">
                                        
                                     
                                        <!--Date Picker for custom date-->
                                             <div class="mb-3 row">
                                                    <label class="col-lg-3 col-form-label datepicker" for="dateFrom">Date From</label>
                                                    <div class="col-lg-3">
                                                        <input type="date" class="form-control" id="dateFrom" required>
                                                    </div>
                                                   <label class="col-lg-3 col-form-label datepicker" for="dateTo">Date To</label>
                                                    <div class="col-lg-3">
                                                        <input type="date" class="form-control" id="dateTo" required>
                                                    </div>
                                                </div>

                                        
            <!--                            <div class="mb-3 row">-->
            <!--                                <label class="col-lg-3 col-form-label" for="validationCustom03">Amount From-->
            <!--                                </label>-->
            <!--                                <div class="col-lg-3">-->
            <!--                                    <input type="text" class="form-control numeric-input" id="amountFrom" placeholder="Amount" required>-->
												<!--<div class="invalid-feedback">-->
												<!--	Enter account number-->
												<!--</div>-->
            <!--                                </div>-->
            <!--                                <label class="col-lg-3 col-form-label" for="validationCustom03">Amount To-->
            <!--                                </label>-->
            <!--                                <div class="col-lg-3">-->
            <!--                                    <input type="text" class="form-control numeric-input" id="amountTo" placeholder="Amount" required>-->
												<!--<div class="invalid-feedback">-->
												<!--	Enter account number-->
												<!--</div>-->
            <!--                                </div>-->
            <!--                            </div>-->
                                        
                                        <div class="mb-3 row">
                                            <label class="col-lg-3 col-form-label" for="validationCustom02">Select Order</label>
                                            <div class="col-lg-9">
                                                <select class="form-control" id="orderType">
                                                    <option value="1">Desc.</option>
                                                    <option value="2">Asc.</option>
                                                    
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3 row">
                                            <label class="col-lg-3 col-form-label" for="validationCustom02">Select type</label>
                                            <div class="col-lg-9">
                                                <select class="form-control" id="txnType">
                                                    <option value="1">All</option>
                                                    <option value="2">CREDIT</option>
                                                    <option value="3">DEBIT</option>
                                                    
                                                </select>
                                            </div>
                                        </div>
                                        
                                    </div>
                                </div>
                            </form>
                        </div>
                  <button class="btn btn-outline-primary w-100 fetch-transactions">Fetch Transactions</button>
                </div>
              </div> 
            </div>
          </div>
            
</div>
<section id="transactions">
            
</section>
<script>
    // Get today's date in the required format (YYYY-MM-DD)
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('dateFrom').value = today;
    
    document.getElementById('dateTo').value = today;
</script>
<script>
    $(document).ready(function(){
        $("#dateDiv").hide();

    })
    $("#timePeriod").on('change',function(){
        var filter = $("#timePeriod").val();
        if(filter == '3')
        {
            $("#dateDiv").show();
        }
        else
        {
            $("#dateDiv").hide();
        }
    })
    
    
    
     $(".spinner-overlay").hide();
   $(".fetch-transactions").click(function() {
        $(".spinner-overlay").show();
    var from = $("#dateFrom").val(); // Get the value from the date input
    var to = $("#dateTo").val(); // Get the value from the date input

    // Check if the dates are valid
    if (!from || !to) {
        info('Please provide both start and end dates.');
        return;
    }

    // Validate amount fields
    var amountFrom = $("#amountFrom").val();
    var amountTo = $("#amountTo").val();
    if ((amountFrom && !amountTo) || (!amountFrom && amountTo)) {
        info('Please send both amount fields!');
        return;
    }

    var orderType = $("#orderType").val();
    var txnType = $("#txnType").val();

    $.ajax({
        url: '/fetch-transaction/{{$type}}',
        method: 'GET',
        data: {
            from: from, // Use the date values directly
            to: to, // Use the date values directly
            amountTo: amountTo,
            amountFrom: amountFrom,
            orderType: orderType,
            txnType: txnType,
        },
        success: function(data) {
           
            if (data.status === 'SUCCESS') {
                  $(".spinner-overlay").hide();
                toastMsg(data.message);
                $("#transactions").html(data.view);
            } else {
                info(data.message); // Handle failure response
            }
        },
        error: function(xhr) {
            $(".spinner-overlay").hide();
            info('An error occurred while fetching transactions.');
        }
    });
});

    
  
</script>
@include('users.footer')