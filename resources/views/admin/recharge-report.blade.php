@include('admin.header')

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">

<style>
    .dashboard-card {
        border: none;
        border-radius: 15px;
        color: #fff;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, .12);
    }

    .bg-total {
        background: linear-gradient(135deg, #667eea, #764ba2);
    }

    .bg-success-card {
        background: linear-gradient(135deg, #00b09b, #96c93d);
    }

    .bg-warning-card {
        background: linear-gradient(135deg, #f7971e, #ffd200);
    }

    .bg-danger-card {
        background: linear-gradient(135deg, #cb792d, #ef473a);
    }

    .bg-info-card {
        background: linear-gradient(135deg, #ce8139, #ef473a);
    }

    .dashboard-card h6 {
        margin: 0;
        opacity: .9;
    }

    .dashboard-card h2 {
        margin-top: 10px;
        font-weight: 700;
    }


    .card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0, 0, 0, .08);
    }


    .card-header {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        padding: 18px;
    }


    .card-title {
        margin: 0;
        font-size: 22px;
        font-weight: 600;
    }


    .progress {
        height: 22px;
        border-radius: 20px;
    }


    .progress-bar {
        font-weight: 600;
    }



    #rechargeTable thead th {

        background: #2d3748;
        color: white;
        text-align: center;
        padding: 12px;

    }


    #rechargeTable tbody td {

        text-align: center;
        vertical-align: middle;

    }


    #rechargeTable tbody tr:hover {

        background: #f5f9ff;

    }



    .badge-service {

        background: #0d6efd;
        color: white;
        padding: 6px 14px;
        border-radius: 30px;

    }


    .badge-bbps {

        background: #6f42c1;
        color: white;
        padding: 6px 14px;
        border-radius: 30px;

    }


    .status-success {

        background: #16a34a;
        color: white;
        padding: 6px 14px;
        border-radius: 30px;
    }


    .status-pending {

        background: #f59e0b;
        color: white;
        padding: 6px 14px;
        border-radius: 30px;
    }


    .status-failed {

        background: #dc2626;
        color: white;
        padding: 6px 14px;
        border-radius: 30px;
    }


    .dataTables_filter input {

        border-radius: 25px !important;
        padding: 7px 15px !important;

    }


    .dataTables_length select {

        border-radius: 10px;

    }

    .success-rate-card {
        border: 0;
        border-radius: 18px;
        background: #ffffff;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }


    .success-rate-card h6 {
        font-size: 16px;
        font-weight: 700;
        color: #333;
    }


    .rate-circle {
        width: 65px;
        height: 65px;
        border-radius: 50%;
        background: linear-gradient(135deg, #28a745, #20c997);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        font-weight: 700;
        box-shadow: 0 5px 15px rgba(40, 167, 69, .3);
    }


.custom-progress{
    height:14px;
    border-radius:20px;
    background:#e9ecef;
    overflow:hidden;
}


.success-bar{
    height:14px;
    display:block;
    border-radius:20px;
    background:linear-gradient(90deg,#00b09b,#96c93d) !important;
    transition:width 0.8s ease;
}
</style>



<div class="container-fluid">


    <div class="row">
        <div class="col-md">
            <div class="dashboard-card bg-total">
                <h6>Total Transaction</h6>
                <h2>
                    {{ count($transactions) }}
                </h2>
            </div>
        </div>

        <div class="col-md">
            <div class="dashboard-card bg-success-card">
                <h6>Success</h6>
                <h2>
                    {{ collect($transactions)->filter(function ($r) {
    return strtoupper(trim($r->status)) == "SUCCESS";
})->count() }}

                </h2>
            </div>
        </div>

        <div class="col-md">
            <div class="dashboard-card bg-warning-card">
                <h6>Pending</h6>
                <h2>
                    {{ collect($transactions)->filter(function ($r) {
    return strtoupper(trim($r->status)) == "PENDING";
})->count() }}
                </h2>
            </div>
        </div>

        <div class="col-md">
            <div class="dashboard-card bg-danger-card">
                <h6>Failed</h6>
                <h2>{{ collect($transactions)->reject(function ($r) {
    return strtoupper(trim($r->status)) == "SUCCESS" || strtoupper(trim($r->status)) == "PENDING"; })->count() }}
                </h2>
            </div>
        </div>

        <div class="col-md">
            <div class="dashboard-card bg-info-card">
                <h6>Total Amount</h6>
                <h2>
                    ₹ {{ number_format(collect($transactions)->sum('amount'), 2) }}
                </h2>
            </div>
        </div>

    </div>
    @php

        $total = count($transactions);

        $success = collect($transactions)->filter(function ($r) {
            return strtoupper(trim($r->status)) == "SUCCESS";

        })->count();
        $successRate = $total > 0 ? round(($success / $total) * 100) : 0;

    @endphp



    <div class="card success-rate-card mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h6 class="mb-1">
                        📈 Success Rate
                    </h6>
                    <small class="text-muted">
                        Transaction performance
                    </small>
                </div>
                <div class="rate-circle">
                    {{ $successRate }}%
                </div>
            </div>

            <div class="custom-progress">

                <div class="success-bar" role="progressbar" style="width: {{ $successRate }}%;">
                </div>

            </div>
        </div>

    </div>

    <div class="card">
        <div class="card-header">

            <h4 class="card-title">
                {{ $tname }}
            </h4>
        </div>

        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4">
                    <label>
                        From Date
                    </label>
                    <input type="date" id="fromDate" class="form-control">
                </div>

                <div class="col-md-4">
                    <label>
                        To Date
                    </label>
                    <input type="date" id="toDate" class="form-control">
                </div>

                <div class="col-md-4">
                    <label>
                        &nbsp;
                    </label>
                    <button class="btn btn-primary w-100" id="filterDate">
                        Search
                    </button>

                </div>
            </div>

            <div class="table-responsive">
                <table id="rechargeTable" class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Service</th>
                            <th>User</th>
                            <th>Username</th>
                            <th>Mobile</th>
                            <th>Amount</th>
                            <th>Operator</th>
                            <th>Status</th>
                            <th>Txn ID</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transactions as $key => $txn)

                            @php
                                $status = strtoupper(trim($txn->status));
                            @endphp

                            <tr>
                                <td>
                                    {{ $key + 1 }}
                                </td>

                                <td>
                                    @if($txn->service == "Recharge")
                                        <span class="badge-service">
                                            Recharge
                                        </span>
                                    @else
                                        <span class="badge-bbps">
                                            BBPS
                                        </span>

                                    @endif

                                </td>

                                <td>
                                    {{ $txn->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $txn->username ?? '-' }}
                                </td>

                                <td>
                                    <span class="badge-service">

                                        {{ $txn->mobile ?? '-' }}

                                    </span>
                                </td>

                                <td>
                                    <b class="text-success">
                                        ₹ {{ number_format((float) $txn->amount, 2) }}
                                    </b>
                                </td>

                                <td>
                                    {{ $txn->operator ?? '-' }}
                                </td>

                                <td>
                                    @if($status == "SUCCESS")
                                        <span class="status-success">
                                            SUCCESS
                                        </span>

                                    @elseif($status == "PENDING")
                                        <span class="status-pending">
                                            PENDING
                                        </span>
                                    @else
                                        <span class="status-failed">
                                            {{ $txn->status }}
                                        </span>
                                    @endif

                                </td>

                                <td>
                                    <small>
                                        {{ $txn->txnid ?? '-' }}
                                    </small>
                                </td>

                                <td>
                                    @if(isset($txn->date))
                                        {{ date('d-m-Y h:i A', strtotime($txn->date)) }}
                                    @elseif(isset($txn->created_at))
                                        {{ date('d-m-Y h:i A', strtotime($txn->created_at)) }}
                                    @else
                                        -
                                    @endif
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script>
    $(function () {
        var table = $("#rechargeTable").DataTable({

            pageLength: 10,
            lengthMenu: [
                [10, 25, 50, 100, 200, 300, 400, 500],
                [10, 25, 50, 100, 200, 300, 400, 500]
            ],

            responsive: true,
            order: [[9, "desc"]],
            language: {
                search: "Search Transaction:",
                lengthMenu: "Show _MENU_ Records"
            }
        });

        $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
            let from = $("#fromDate").val();
            let to = $("#toDate").val();

            if (!from && !to) {
                return true;
            }
            // DATE COLUMN INDEX
            let dateText = data[9];
            if (!dateText) {
                return false;
            }
            // if date "23-07-2026 12:30:00" type 
            let onlyDate = dateText.split(" ")[0];
            let parts = onlyDate.split("-");
            let rowDate;

            if (parts.length === 3) {
                rowDate = new Date(
                    parts[2],
                    parts[1] - 1,
                    parts[0]
                );
            } else {
                rowDate = new Date(dateText);
            }

            if (from) {
                let fromDate = new Date(from);
                if (rowDate < fromDate) {
                    return false;
                }
            }

            if (to) {
                let toDate = new Date(to);
                // include end date 
                toDate.setHours(23, 59, 59, 999);

                if (rowDate > toDate) {
                    return false;
                }
            }
            return true;
        });

        $("#filterDate").click(function () {
            table.draw();
        });
    });
</script>
@include('admin.footer')