<head>

    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ $fav }}">

    <!-- jvectormap -->
    <link href="{{url('assets')}}/dashboard/plugins/jvectormap/jquery-jvectormap-2.0.2.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- App css -->
    <link href="{{url('assets')}}/dashboard/assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="{{url('assets')}}/dashboard/assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <link href="{{url('assets')}}/dashboard/assets/css/metisMenu.min.css" rel="stylesheet" type="text/css" />
    <link href="{{url('assets')}}/dashboard/plugins/daterangepicker/daterangepicker.css" rel="stylesheet" type="text/css" />
    <link href="{{url('assets')}}/dashboard/assets/css/app.min.css" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <!-- DataTables -->
        
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bulma/0.9.3/css/bulma.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bulma.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bulma.min.css">

    <link href="{{url('assets')}}/dashboard/plugins/datatables/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <link href="{{url('assets')}}/dashboard/plugins/datatables/buttons.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <link href="{{url('assets')}}/dashboard/plugins/datatables/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />
    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.js"></script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
<link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.10.0/js/bootstrap-select.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.10.0/css/bootstrap-select.min.css" rel="stylesheet" />

<style>
        body{
            background: #F8F8F8;
        }
        .page-wrapper .page-content{
            background: #F8F8F8;
        }
        .left-sidenav-menu li>a{
            color: #000;
            font-weight: bold;
        }
        .navbar-custom{
            background: #00aff0!important;
        }
        .navbar-custom .nav-link{
            color: #fff !important;
        }
        .btn-soft-primary{
            color: #fff !important;
            font-weight: bold !important;
        }
        .btn-soft-primary{
            background-color: rgba(247,47,32,1)!important;
        }
        .navbar-custom .nav-link{
            font-weight: bold !important;
        }
        .left-sidenav-menu li{
            padding: 3px 5px;
        }
        .left-sidenav-menu ul .active{
            background:#00aff0;
            border-radius: 5px;
        }
        .left-sidenav-menu li>a.active .menu-icon{
            color: #fff !important;
        }
        .left-sidenav-menu ul li>a.active span{
            color: #fff;
        }
        .left-sidenav-menu li>a:hover{
            color: #000 !important;
        }
        .report-main-icon img{
            width: 80px;
        }
        .report-card .card-body{
            padding: 25px 20px;
        }
        .left-sidenav-menu li.mm-active .nav-item.active a.nav-link.active{
            color: #fff !important;
        }
        .left-sidenav-menu li.mm-active .mm-active .mm-show li a.active:hover{
            color: #fff !important;
        }
        .left-sidenav-menu li.mm-active .mm-active>a.active{
            color: #f72f20 !important;
        }
        .left-sidenav-menu ul .active ul li a:hover{
            color: #fff !important;
        }
        .left-sidenav-menu li.mm-active .mm-active .mm-show li a.active{
            color: #fff!important;
        }
        .left-sidenav-menu li.mm-active .mm-active>a i{
            color: #fff !important;
        }
        .navbar-custom .dropdown-toggle::after{
            display: inline-block !important;
            margin-left: 6px;
            vertical-align: middle;
            content: "";
            border-top: .35em solid;
            border-right: .35em solid transparent;
            border-left: .35em solid transparent;
        }

        .dropdown-submenu {
            position: relative;
        }

        .dropdown-submenu .dropdown-menu {
            display: none;
            top: 0;
            left: 100%;
        }

        .dropdown-submenu.submenu-left > .dropdown-menu {
            left: auto;
            right: 100%;
        }

        @media (min-width: 1260px) {
            .dropdown-submenu.submenu-left > .dropdown-menu {
                left: 100%;
                right: auto;
            }

            .dark-logo{
                width: 120px;
            }
        }

        .dropdown-submenu.show > .dropdown-menu {
            display: block;
        }

        @media (min-width: 992px) {
            .left-sidenav{
                display:none !important;
            }

            .page-wrapper{
                margin-left:0 !important;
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
<body>
    <div class="page-wrapper">
        <div class="">
            <div class="container-fluid">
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
                                    <label class="col-lg-3 col-form-label datepicker text-start text-lg-end" for="validationCustom03">Date From</label>
                                    <div class="col-lg-3">
                                        <input type="date" class="form-control" id="dateFrom" required>
                                    </div>
                                    <label class="col-lg-3 col-form-label datepicker text-start text-lg-end" for="validationCustom03">Date To</label>
                                    <div class="col-lg-3">
                                        <input type="date" class="form-control" id="dateTo" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-lg-3 col-form-label text-start text-lg-end" for="validationCustom02">Report Type</label>
                                    <div class="col-lg-9">
                                         <select class="form-control selectpicker" id="serviceid" data-live-search="true">
                                            <option value="">Select Report Type</option>
                                            <option value="1">Wallet Transactions</option>
                                            <option value="3">BBPS</option>
                                             <option value="4">Recharge</option>
                                            <option value="5">DMT</option>
                                             <option value="15">AllCommission </option>
                                              <option value="13">PPI Wallet</option>
                                            
                                          <?php /*?>  <option value="2">AEPS ICICI</option>
                                            <option value="3">BBPS</option>
                                           
                                            <option value="6">Move To Bank</option>
                                            <option value="7">Xpresspayout</option>
                                            <option value="8">Quick Transfer</option>
                                            <option value="9">Wallet to Wallet</option>
                                            <option value="10">Aeps To Wallet Transfer</option>
                                            <option value="11">MTB</option>
                                            <option value="12">WALLET-REFILL-BYPG</option>
                                           
                                            <option value="14">AccountVerify</option>
                                           
                                             <option value="16">Adv Express Transfer</option>
                                             <option value="17">Credit Card</option><?php */?>

                                        </select>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-lg-3 col-form-label text-start text-lg-end" for="validationCustom02">User</label>
                                    <div class="col-lg-9">
                                        
                                       <select class="form-control selectpicker" id="user_id" data-live-search="true">
                                            <option value="">Select User Name</option>
                                            <option value="0">All</option> 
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
            </div>
        </div>
    </div>
</body>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const dateFrom = document.getElementById('dateFrom');
        const dateTo = document.getElementById('dateTo');
        const today = new Date().toISOString().split('T')[0]; 

        dateFrom.value = today;   
        dateTo.value = today;     
    });
</script>

<script>
$(document).ready(function() {
    $(document).on('click', '.fetchreport2', function() {
        var from = $("#dateFrom").val();
        var to = $("#dateTo").val();
        var serid = $("#serviceid").val();
        var userid = $("#user_id").val(); // "0" for All Users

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

        $(".spinner-overlay").show();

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
                $(".spinner-overlay").hide();

                if (data.status === 'SUCCESS') {
                    $("#transactions").html(data.view);
                } 
                else {
                    info('Failed to fetch reports: ' + data.message);
                }
            },
            error: function(xhr, status, error) {
                $(".spinner-overlay").hide();
                info('An error occurred: ' + error);
            }
        });
    });
});
</script>

</head>