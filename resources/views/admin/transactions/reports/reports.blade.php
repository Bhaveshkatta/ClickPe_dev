@include('admin.header')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
<link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.10.0/js/bootstrap-select.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.10.0/css/bootstrap-select.min.css" rel="stylesheet" />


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

    /* Overlay styles */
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
    }
</style>

<div class="row">
    
    <div class="col-lg-3"></div>
    <div class="col-lg-6 ">
        <div class="card ">
            <div class="card-header">
                <h4 class="card-title">{{strtoupper($type) }}</h4>
            </div>
            <div class="spinner-overlay" style="display:none">
                <div class="spinner"></div>
            </div>
            <div class="card-body p-6">
                <div class="form-validation">
                    <form>
                        <div class="row">
                            <div class="col-xl-12">
                                <div class="mb-3 row">
                                    <label class="col-lg-3 col-form-label datepicker" for="validationCustom03">Date From</label>
                                    <div class="col-lg-3">
                                        <input type="date" class="form-control" id="dateFrom" required>
                                    </div>
                                    <label class="col-lg-3 col-form-label datepicker" for="validationCustom03">Date To</label>
                                    <div class="col-lg-3">
                                        <input type="date" class="form-control" id="dateTo" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-lg-3 col-form-label" for="validationCustom02">Report Type</label>
                                    <div class="col-lg-9">
                                        <select class="form-control selectpicker" id="serviceid" data-live-search="true">
                                            <option value="">Select Report Type</option>
                                            <option value="1">Wallet Transactions</option>
                                            <option value="2">Wallet Credit</option>
                                            <option value="3">Wallet Debit</option>
                                            <option value="4">AEPS ICICI</option>
                                            <option value="5">BBPS</option>
                                            <option value="6">Recharge</option>
                                            <option value="7">DMT</option>
                                            <option value="8">Payout</option>
                                            <option value="9">Xpresspayout</option>
                                            <option value="10">Quick Transfer</option>
                                            <option value="11">Wallet to Wallet</option>
                                            <option value="12">MTB</option>
                                             <option value="13">PPI Wallet</option>

                                        </select>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-lg-3 col-form-label" for="validationCustom02">User</label>
                                    <div class="col-lg-9">
                                        <select class="form-control selectpicker" id="user_id" data-live-search="true">
                                            <option value="">Select User Name</option>
                                            <option value="all">All Users</option>
                                            @foreach($cstmDetails as $userDetails)
                                                <option value="{{ $userDetails->id }}">{{ strtoupper($userDetails->name) }} - ({{ $userDetails->username }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="mb-3 row">
                    <div class="col-lg-6">
                       <button type="button" class="btn btn-primary w-10 fetchreport2">Fetch Transactions</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="transactions">
    
</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {
    // Use event delegation for the click event
    $(document).on('click', '.fetchreport2', function() {
     

        // Get values from inputs
        var from = $("#dateFrom").val();
        var to = $("#dateTo").val();
        var serid = $("#serviceid").val();
        var userid = $("#user_id").val();
        alert(serid);
        // Validation checks
        if (to === "") {
            info('Please provide a value for "to" date');
            return;
        } else if (from === "") {
            info('Please provide a value for "from" date');
            return;
        } else if (userid === "") {
            info('Please provide a user Name');
            return;
        } else if (serid === "") {
            info('Please provide a service Name');
            return;
        }

        // Show the spinner overlay while fetching the report
        $(".spinner-overlay").show();

        // AJAX request
        $.ajax({
            url: '/getRportsDetails',
            method: 'POST',
            data: {
                "from": from,
                "to": to,
                "serid": serid,
                "userid": userid,
                "_token": "{{csrf_token()}}",
            },
            success: function(data) {
                $(".spinner-overlay").hide(); // Hide the spinner on success

                if (data.status === 'SUCCESS') {
                    alert("success");
                    $("#transactions").html(data.view);
                } else {
                    info('Failed to fetch reports: ' + data.message);
                }
            },
            error: function(xhr, status, error) {
                $(".spinner-overlay").hide(); // Hide the spinner on error
                info('An error occurred: ' + error);
            }
        });
    });
});
</script>





@include('admin.footer')