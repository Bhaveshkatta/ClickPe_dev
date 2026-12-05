@include('users.header')

<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />

<style>
    .mobile-form {
        padding: 15px;
        border-radius: 10px;
        box-shadow: 0 0 10px #f2f2f2;
    }

    .plans-container .col-md-12.inn-class {
        margin-bottom: 25px;
    }

    .plans-container .col-md-12.inn-class .card-body {
        overflow-y: unset !important;
        height: auto !important;
    }

    .plans-container .col-md-12 .card .card-body {
        overflow-y: scroll;
        height: 515px;
    }

    .plans-container p {
        padding: 10px;
        font-size: 16px;
    }

    #cover-spin {
        position: fixed;
        width: 100%;
        left: 0;
        right: 0;
        top: 0;
        bottom: 0;
        background-color: rgba(255, 255, 255, 0.7);
        z-index: 9999;
        display: none;
        justify-content: center;
        align-items: center;
        display: flex;
        /* Added to center the spinner */
    }

    @keyframes spin {
        from {
            transform: rotate(0deg);
        }

        to {
            transform: rotate(360deg);
        }
    }

    #cover-spin::after {
        content: '';
        box-sizing: border-box;
        position: absolute;
        width: 48px;
        height: 48px;
        border-radius: 50%;
        border-left: 4px solid #FF3D00;
        border-bottom: 4px solid transparent;
        animation: rotation 0.5s linear infinite reverse;
    }

    @keyframes rotation {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }
    .type-box input {
    display: none;
}

.type-box span {
    display: flex;
    align-items: center;
    gap: 8px;
    border: 1px solid #ddd;
    padding: 8px 18px;
    border-radius: 8px;
    cursor: pointer;
    background: #fff;
}

.type-box i {
    width: 18px;
    height: 18px;
    border: 2px solid #999;
    border-radius: 4px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    font-style: normal;
    color: transparent;
}

.type-box input:checked + span {
    border-color: #0d6efd;
    background: #eaf2ff;
}

.type-box input:checked + span i {
    background: #0d6efd;
    border-color: #0d6efd;
    color: white;
}
</style>
<div id="cover-spin"></div>
<div class="container-fluid">
    <div class="card card-body py-3">
        <div class="row align-items-center">
            <div class="col-12">
                <div class="d-sm-flex align-items-center justify-space-between">
                    <h4 class="mb-4 mb-sm-0 card-title">Mobile / DTH Recharge</h4>
                    <nav aria-label="breadcrumb" class="ms-auto">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item d-flex align-items-center">
                                <a class="text-muted text-decoration-none d-flex" href="../main/index.html">
                                    <iconify-icon icon="solar:home-2-line-duotone" class="fs-6"></iconify-icon>
                                </a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">
                                <span class="badge fw-medium fs-2 bg-primary-subtle text-primary">
                                    Mobile / DTH Recharge
                                </span>
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Form (col-lg-5) -->
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header text-bg-primary">
                    <h4 class="mb-0 text-white">Mobile / DTH Recharge</h4>
                </div>
                <form action="#">
                    <div class="card-body">
                        <div class="row pt-3">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Recharge Type</label>

                                    <div class="d-flex gap-3 mt-2">

                                        <label class="type-box">
                                            <input type="radio" 
                                                   name="recharge_type" 
                                                   value="MOBILE"
                                                   checked>
                                            <span>
                                                <i>✓</i>
                                                Mobile
                                            </span>
                                        </label>


                                        <label class="type-box">
                                            <input type="radio" 
                                                   name="recharge_type" 
                                                   value="DTH">
                                            <span>
                                                <i>✓</i>
                                                DTH
                                            </span>
                                        </label>
                                    </div>
                             </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label"  id="number_label">Mobile Number</label>
                                    <!-- <label class="form-label">Subscriber ID / Registered Mobile Number</label> -->
                                    <input type="text" id="mobile" name="mobile" class="form-control"
                                        placeholder="Mobile Number">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-3 has-success">
                                    <label class="form-label">Circle</label>
                                    <select class="form-select" id="circle" name="circle">
                                        <option value="">----Select Circle----</option>
                                        @foreach($circle as $cic)
                                            <option value="{{$cic->circlecode}}">{{$cic->circlename}} </option>
                                            
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-3 has-success">
                                    <label class="form-label">Operator</label>
                                    <!-- <select class="form-select" id="operator" name="operator">
                                    <option value="">----Select Operator----</option>
                                    @foreach($operators as $operator)
                                    <option value="{{$operator->operator_name}}">{{$operator->operator_name}}</option>
                                    @endforeach
                                </select> -->


                                    <!-- <select name="operator" id="operator" class="form-control">
                                        <option value="">Select Operator</option>
                                        @foreach($operators as $op)
                                            <option value="{{ $apiEnv == 1 ? $op->operator_code : $op->operator_name }}">
                                                {{ $op->operator_name }}
                                            </option>
                                        @endforeach
                                    </select> -->

                                    <select name="operator" id="operator" class="form-control">
                                        <option value="">Select Operator</option>

                                        @foreach($operators as $op)
                                            <option
                                                value="{{ $apiEnv == 1 ? $op->operator_code : $op->operator_name }}"
                                                {{ isset($selectedOperator) && strtolower($selectedOperator) == strtolower($op->operator_name) ? 'selected' : '' }}
                                            >
                                                {{ $op->operator_name }}
                                            </option>
                                        @endforeach

                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Amount</label>
                                    <input type="text" id="amount" name="amount" class="form-control"
                                        placeholder="Amount">
                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <div class="card-body adasd border-top">
                                <div class="row">
                                    <?php ?>
                                    <div class="col-lg-6">
                                        <button type="button" class="btn btn-outline-success w-100 fetch-plans">Fetch
                                            Plans</button>
                                    </div><?php ?>
                                    <div class="col-lg-6">
                                        <button type="button" class="btn btn-outline-primary w-100 recharge">Do
                                            Recharge</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Plans Display (col-lg-7) -->
        <div class="col-lg-7">
            <!-- <div class="card" style="margin-bottom: 0px !important; display:none"> -->
            <div class="card plans-card" style="margin-bottom: 0px !important; display:none">
                <div class="card-header text-bg-info">
                    <h4 class="mb-0 text-white">Available Plans</h4>
                </div>
                <div class="plans-container">
                    <p>Select mobile number, circle, and operator, then click "Fetch Plans".</p>
                </div>
            </div>
        </div>
    </div>


</div>



<!-- After Payment receipt Modal -->
<div class="modal fade" id="pop-tool-modal" tabindex="-1" aria-labelledby="vertical-center-modal" aria-hidden="true"
    data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header d-flex align-items-center">
                <h4 class="modal-title" id="myLargeModalLabel">
                    Receipt
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="receipt-data">

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-danger text-danger font-medium waves-effect text-start"
                    data-bs-dismiss="modal"> Close </button>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<script>
    $(document).ready(function () {
        $("#cover-spin").hide(); // Hide loader initially

    // Auto-fetch operator and circle info when a 10-digit mobile number is entered
   /* $("#mobile").on("keyup", function () {
        var mobile = $(this).val();

        if (mobile.length === 10) {
            $("#cover-spin").show(); // Show loader

            $.ajax({
                url: "{{ url('/mobileinfo') }}",
        type: "GET",
            data: { mobile: mobile },
        dataType: "json",
            success: function (response) {
                $("#cover-spin").hide(); // Hide loader on success

                if (response.operator && response.circle) {
                    // Set operator and trigger change event
                    $("#operator").val(response.operator).change();

                    // Set circle and trigger change event
                    $("#circle").val(response.circle).change();

                    // Auto-fetch plans after setting operator and circle
                    //fetchPlans();
                } else {
                    alert("Invalid Mobile Number!");
                }
            },
        error: function () {
            $("#cover-spin").hide();
            alert("Error Fetching Data. Please try again.");
        }
    });
        }
    });*/

    // Function to fetch recharge plans
    function fetchPlans() {
        let mobile = $("#mobile").val();
        let circle = $("#circle").val();
        let operator = $("#operator").val();
        let type = $('input[name="recharge_type"]:checked').val();

        if (mobile.length === 10 && circle !== "" && operator !== "") {
            $.ajax({
                url: "/get-plans",
                type: "GET",
                data: {
                    mobile: mobile,
                    circle: circle,
                    operator: operator,
                    type: type,

                },
                beforeSend: function () {
                    $("#cover-spin").show();
                    $(".fetch-plans").text("Fetching...").prop("disabled", true);
                },
                success: function (response) { 
                    // console.log("responce",response)
                    $("#cover-spin").hide();

                    // if (response.status === "SUCCESS") {
                    //     $(".plans-container").html(response.plans);
                    // } else {
                    //     $(".plans-container").html('<div class="alert alert-info">' + response.message + '</div>');
                    // }
                    if (response.status === "SUCCESS") {

                        $(".plans-card").show();

                        $(".plans-container").html(response.plans);

                    } else {

                        $(".plans-card").show();    

                        $(".plans-container").html(
                            '<div class="alert alert-info">' + response.message + '</div>'
                        );
                    }
                },
                error: function () {
                    $("#cover-spin").hide();
                    $(".plans-container").html('<div class="alert alert-danger">Something went wrong! Try again.</div>');
                },
                complete: function () {
                    $("#cover-spin").hide();
                    $(".fetch-plans").text("Fetch Plans").prop("disabled", false);
                }
            });
        }
    }

    // Manually trigger fetch plans when the button is clicked
    $(".fetch-plans").on("click", function () {
        fetchPlans();
    });

    // Select a plan and update the amount field
    $(document).on("click", ".select-plan", function () {
        let selectedAmount = $(this).data("amount"); // Get amount from button
        $("#amount").val(selectedAmount); // Update input field
    });

    // Auto-fetch plans when the operator or circle is manually changed
    $("#operator, #circle").on("change", function () {
        //fetchPlans();
    });

    // Handle Recharge Button Click
    $(".recharge").click(function () {
        let mobile = $("#mobile").val();
        let operator = $("#operator").val();
        let amount = $("#amount").val();
        let circle = $("#circle").val();

        if (mobile === "" || operator === "" || amount === "") {
            Swal.fire("Error!", "Please fill all required fields!", "error");
            return;
        }

        $.ajax({
            url: "/do-recharge-submit",
            type: "POST",
            data: {
                mobile: mobile,
                operator: operator,
                 circle: circle,
                amount: amount,
                _token: "{{ csrf_token() }}" // CSRF token for security
            },
            beforeSend: function () {
                $("#cover-spin").show();
                $(".recharge").prop("disabled", true).text("Processing...");

                var token = "{{ csrf_token() }}";
                // console.log("Entering here: Token: " + token + " mobile: " + mobile + " Amount: " + amount + " operator: " + operator);
                // return;
            },
            success: function (response) {
                $("#cover-spin").hide();
                $(".recharge").prop("disabled", false).text("Do Recharge");

                if (response.status === "SUCCESS") {
                    // Swal.fire("Success!", "Recharge successful!", "success");

                    $("#pop-tool-modal").modal("show");
                    $("#receipt-data").html(response.view);
                    // ✅ Reset the form
                    $("form")[0].reset();



                } else {
                    Swal.fire("Failed!", response.message, "error");
                }
            },
            error: function (xhr, status, error) {
                $("#cover-spin").hide();
                $(".recharge").prop("disabled", false).text("Do Recharge");
                Swal.fire("Error!", "Something went wrong! Please try again.", "error");
                console.log("ERROR: ", xhr.responseText);
            }
        });
    });
});
</script>
<script>
    $(document).on("change", "input[name='recharge_type']", function(){

    let type = $(this).val();

    if(type == "DTH")
    {
        $("#number_label").text("Subscriber ID / Registered Mobile Number");
        $("#mobile").attr("placeholder","Subscriber ID / Registered Mobile Number");
    }
    else
    {
        $("#number_label").text("Mobile Number");
        $("#mobile").attr("placeholder","Mobile Number");
    }

});
</script>
@include('users.footer')