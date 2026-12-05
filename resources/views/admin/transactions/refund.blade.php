@include('admin.header')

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

    .spinner-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 9999;
        justify-content: center;
        align-items: center;
        display: flex;
        backdrop-filter: blur(5px);
    }

    .content {
        padding: 20px;
    }
</style>

<div class="row">
    <div class="col-lg-3"></div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">{{ strtoupper($type) }}</h4>
            </div>
            <div class="spinner-overlay">
                <div class="spinner"></div>
            </div>
            <div class="card-body p-4">
                <div class="form-validation">
                    <form class="needs-validation" novalidate>
                        <div class="row">
                            <div class="col-xl-12">
                                <div class="mb-3 row">
                                    <label class="col-lg-3 col-form-label">Date From</label>
                                    <div class="col-lg-3">
                                        <input type="date" class="form-control" id="dateFrom" required>
                                    </div>
                                    <label class="col-lg-3 col-form-label">Date To</label>
                                    <div class="col-lg-3">
                                        <input type="date" class="form-control" id="dateTo" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-lg-3 col-form-label">Select type</label>
                                    <div class="col-lg-9">
                                        <select class="form-control" id="serType" required>
                                            <option value="">Select Services</option>
                                            <option value="1">Xpress Payout</option>
                                            <option value="2">Recharge</option>
                                            <option value="3">DMT</option>
                                            <option value="4">Qtransfer</option>
                                            <option value="5">M-T-B</option>
                                            <option value="6">Kyc Wallet</option>
                                            <option value="7">Adv Express Transfer</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="mb-3 row">
                    <label class="col-lg-3 col-form-label"></label>
                    <div class="col-lg-6">
                        <button class="btn btn-outline-primary w-100 fetch-transactions">Fetch Transactions</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<section id="transactions"></section>

<!-- Modal -->
<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header d-flex align-items-center">
                <h4 class="modal-title">Request Processing</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" ></button>
            </div>
            <div class="modal-body text-center">
                <h4>Please wait while your request is being processed...</h4>
                <div class="loading">
                    <span></span><span></span><span></span><span></span><span></span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-danger text-danger" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    // Set today's date as default in both fields
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('dateFrom').value = today;
    document.getElementById('dateTo').value = today;

    $(document).ready(function () {
        $(".spinner-overlay").hide();

        // Check Status Button
        $(document).on('click', '.checkstatus', function () {
            const txnid = $(this).data('txnid');
            $("#staticBackdrop").modal("show");
            $.ajax({
                url: "{{ route('checkstatus') }}",
                method: 'POST',
                data: {
                    txnid: txnid,
                    _token: '{{ csrf_token() }}'
                },
                success: function (response) {
                    $("#staticBackdrop").modal("hide");
                    if (response.status === 'SUCCESS') {
                        success(response.message);
                    } else {
                        error(response.message);
                    }
                },
                error: function () {
                    $("#staticBackdrop").modal("hide");
                    error("Server error");
                }
            });
        });

        // Fetch Transactions Button
        $(document).on('click', '.fetch-transactions', function (e) {
            e.preventDefault();

            const from = $("#dateFrom").val();
            const to = $("#dateTo").val();
            const ser = $("#serType").val();

            if (!from || !to || !ser) {
                info('Please fill all fields');
                return;
            }

            $(".spinner-overlay").show();

            $.ajax({
                url: '{{ route("getDataReund") }}',
                method: 'POST',
                data: {
                    from: from,
                    to: to,
                    ser: ser,
                    _token: '{{ csrf_token() }}'
                },
                success: function (data) {
                    $(".spinner-overlay").hide();
                    if (data.status === 'SUCCESS') {
                        $("#transactions").html(data.view);
                    } else {
                        error(data.message || 'Unexpected error');
                    }
                },
                error: function () {
                    $(".spinner-overlay").hide();
                    error("Failed to fetch data. Try again.");
                }
            });
        });
    });
</script>

@include('admin.footer')
