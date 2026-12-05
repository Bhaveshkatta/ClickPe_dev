<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>{{$title}}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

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
    <link href="{{url('assets')}}/dashboard/plugins/daterangepicker/daterangepicker.css" rel="stylesheet"
        type="text/css" />
    <link href="{{url('assets')}}/dashboard/assets/css/app.min.css" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <!-- DataTables -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bulma/0.9.3/css/bulma.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bulma.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bulma.min.css">

    <link href="{{url('assets')}}/dashboard/plugins/datatables/dataTables.bootstrap5.min.css" rel="stylesheet"
        type="text/css" />
    <link href="{{url('assets')}}/dashboard/plugins/datatables/buttons.bootstrap5.min.css" rel="stylesheet"
        type="text/css" />
    <link href="{{url('assets')}}/dashboard/plugins/datatables/responsive.bootstrap4.min.css" rel="stylesheet"
        type="text/css" />
    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.js"></script>




    <style>
        .page-wrapper .page-content {
            background: #F8F8F8;
        }

        .left-sidenav-menu li>a {
            color: #000;
            font-weight: bold;
        }

        .navbar-custom {
            background: #140a6a !important;
        }

        .navbar-custom .nav-link {
            color: white !important;
        }

        .btn-soft-primary {
            color: #fff !important;
            font-weight: bold !important;
        }

        .btn-soft-primary {
            background-color: rgba(247, 47, 32, 1) !important;
        }

        .navbar-custom .nav-link {
            font-weight: bold !important;
        }

        .left-sidenav-menu li {
            padding: 3px 5px;
        }

        .left-sidenav-menu ul .active {
            background: #00aff0;
            border-radius: 5px;
        }

        .left-sidenav-menu li>a.active .menu-icon {
            color: #fff !important;
        }

        .left-sidenav-menu ul li>a.active span {
            color: #fff;
        }

        .left-sidenav-menu li>a:hover {
            color: #141414 !important;
        }

        .report-main-icon img {
            width: 80px;
        }

        .report-card .card-body {
            padding: 25px 20px;
        }

        .left-sidenav-menu li.mm-active .nav-item.active a.nav-link.active {
            color: #fff !important;
        }

        .left-sidenav-menu li.mm-active .mm-active .mm-show li a.active:hover {
            color: #fff !important;
        }

        .left-sidenav-menu li.mm-active .mm-active>a.active {
            color: #f72f20 !important;
        }

        .left-sidenav-menu ul .active ul li a:hover {
            color: #fff !important;
        }

        .left-sidenav-menu li.mm-active .mm-active .mm-show li a.active {
            color: #fff !important;
        }

        .left-sidenav-menu li.mm-active .mm-active>a i {
            color: #fff !important;
        }

        .navbar-custom .dropdown-toggle::after {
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

        .dropdown-submenu.submenu-left>.dropdown-menu {
            left: auto;
            right: 100%;
        }

        @media (min-width: 1260px) {
            .dropdown-submenu.submenu-left>.dropdown-menu {
                left: 100%;
                right: auto;
            }

            .dark-logo {
                width: 70px;
            }
        }

        .dropdown-submenu.show>.dropdown-menu {
            display: block;
        }

        @media (min-width: 992px) {
            .left-sidenav {
                display: none !important;
            }

            .page-wrapper {
                margin-left: 0 !important;
            }
        }

        .navbar-inner {
            background: #787ed5;
            border-radius: 22px;
            /* padding:5px 10px; */

            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 22px;
            /* margin-block: 17px; */

            width: 100%;
            /* color: #000; */

            box-shadow: 0 8px 20px rgba(0, 0, 0, .08);
        }

        .topbar {
            position: relative;
        }

        .topbar-status {
            position: absolute;
            top: 2px;
            right: 35px;
            color: #fff;
            font-size: 13px;
            font-weight: 500;
            z-index: 9999;

            display: flex;
            align-items: center;
            gap: 8px;
        }

        .topbar-status i {
            color: #8fd3ff;
        }
    </style>

</head>

<body class="">
    <!-- Left Sidenav -->
    <div class="left-sidenav">
        <!-- LOGO -->
        <div class="brand">
            <a href="/superadmin" class="logo">

                <span>

                    <img src="{{ $logo }}" alt="logo-large" class="logo-lg logo-light">
                    <img src="{{ $logo }}" alt="logo-large" class="logo-lg logo-dark">
                </span>
            </a>
        </div>
        <!--end logo-->
        <div class="menu-content h-100" data-simplebar>
            <ul class="metismenu left-sidenav-menu">
                <li class="menu-label mt-0">Main</li>
                <li>
                    <a href="/superadmin"> <i data-feather="home"
                            class="align-self-center menu-icon"></i><span>Dashboard</span></a>
                </li>

                <li>
                    <a href="javascript: void(0);"><i class="fa-solid fa-users-line"></i><span>Members</span><span
                            class="menu-arrow"><i class="mdi mdi-chevron-right"></i></span></a>
                    <ul class="nav-second-level" aria-expanded="false">




                        <li class="nav-item"><a class="nav-link" href="/admin-add-user"><i
                                    class="ti-control-record"></i>Add Member</a></li>
                        <li>
                            <a href="javascript: void(0);"><i class="ti-control-record"></i>List Member <span
                                    class="menu-arrow left-has-menu"><i class="mdi mdi-chevron-right"></i></span></a>
                            <ul class="nav-second-level" aria-expanded="false">
                                <li><a href="/fetch-list-member/1">State Head</a></li>
                                <li><a href="/fetch-list-member/2">Master Distributor</a></li>
                                <li><a href="/fetch-list-member/3">Distributor</a></li>
                                <li><a href="/fetch-list-member/4">Retailer</a></li>
                                <li><a href="/fetch-list-member/0">All Member</a></li>
                            </ul>
                        </li>

                        <li class="nav-item"><a class="nav-link" href="/user-request"><i
                                    class="ti-control-record"></i>User Request</a></li>

                        <li class="nav-item"><a class="nav-link" href="/upgrade-member"><i
                                    class="ti-control-record"></i>Upgrad Member</a></li>
                        <li class="nav-item"><a class="nav-link" href="/upgrade-owner"><i
                                    class="ti-control-record"></i>Move Member Owner</a></li>

                    </ul>
                </li>
                <li>
                    <a href="javascript: void(0);"><i class="fa-solid fa-fingerprint"></i><span>KYC Request</span><span
                            class="menu-arrow"><i class="mdi mdi-chevron-right"></i></span></a>
                    <ul class="nav-second-level" aria-expanded="false">
                        <li class="nav-item"><a class="nav-link" href="/user-pending-kyc/pending"><i
                                    class="ti-control-record"></i>Pending Profile KYC</a></li>
                        <li class="nav-item"><a class="nav-link" href="/user-pending-kyc/all"><i
                                    class="ti-control-record"></i>Profile KYC</a></li>
                        <!-- <li class="nav-item"><a class="nav-link" href="/users-aeps-kyc"><i
                                    class="ti-control-record"></i>Aeps KYC</a></li> -->
                    </ul>
                </li>
                <!-- <li>
                    <a href="javascript: void(0);"><i class="fa-solid fa-money-bill-transfer"></i><span>Xpress Payout</span><span class="menu-arrow"><i
                                class="mdi mdi-chevron-right"></i></span></a>
                    <ul class="nav-second-level" aria-expanded="false">
                        <li class="nav-item"><a class="nav-link" href="/xpressaccount"><i
                                    class="ti-control-record"></i>Set Limit </a></li>
                        
                    </ul>
                </li>
                
                
               <li>
                    <a href="javascript: void(0);"><i class="fa-solid fa-money-bill-transfer"></i><span style="font-size: 13px;">Adv Express Transfer</span><span class="menu-arrow"><i
                                class="mdi mdi-chevron-right"></i></span></a>
                    <ul class="nav-second-level" aria-expanded="false">
                        <li class="nav-item"><a class="nav-link" href="/advxpressaccount"><i
                                    class="ti-control-record"></i>Set Limit </a></li>
                        
                    </ul>
                </li>           -->




                <!--                 
                <li>
                    <a href="javascript: void(0);"><i class="fa-solid fa-money-bill-transfer"></i><span>Aadhaar Kyc</span><span class="menu-arrow"><i
                                class="mdi mdi-chevron-right"></i></span></a>
                    <ul class="nav-second-level" aria-expanded="false">
                        <li class="nav-item"><a class="nav-link" href="/kycuserlist"><i
                                    class="ti-control-record"></i>Kyc Limit </a>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="/userkycdetails"><i
                                    class="ti-control-record"></i>User Kyc Details </a>
                        </li>
                        
                    </ul>
                </li> -->

                <!--  <li>-->
                <!--    <a href="javascript: void(0);"><i class="fa-solid fa-money-bill-transfer"></i><span>PPI Wallet</span><span class="menu-arrow"><i-->
                <!--                class="mdi mdi-chevron-right"></i></span></a>-->
                <!--    <ul class="nav-second-level" aria-expanded="false">-->
                <!--        <li class="nav-item"><a class="nav-link" href="/kyccharges"><i-->
                <!--                    class="ti-control-record"></i>KYC charges </a>-->
                <!--        </li>-->


                <!--    </ul>-->
                <!--</li>-->

                <!-- <li>
                    <a href="javascript: void(0);"><i class="fa-solid fa-money-bill-transfer"></i><span>Pg List</span><span class="menu-arrow"><i
                                class="mdi mdi-chevron-right"></i></span></a>
                    <ul class="nav-second-level" aria-expanded="false">
                        <li class="nav-item"><a class="nav-link" href="/pglist"><i
                                    class="ti-control-record"></i>Pg List </a>
                        </li>
                       
                        
                    </ul>
                </li> -->
                <!-- <li>
                    <a href="javascript: void(0);"><i class="fa-solid fa-arrows-rotate"></i>
                    <span>Pg Switching</span><span class="menu-arrow"><i
                                class="mdi mdi-chevron-right"></i></span></a>
                    <ul class="nav-second-level" aria-expanded="false">
                        <li class="nav-item"><a class="nav-link" href="/Pg-Switching"><i class="fa-solid fa-building-columns"></i>Pg Switching</a>
                        </li>
                       
                        
                    </ul>
                </li> -->

                <!-- <li>
                    <a href="javascript: void(0);"><i class="fa-solid fa-money-bill-transfer"></i><span>Check Status  & Refund</span><span class="menu-arrow"><i
                                class="mdi mdi-chevron-right"></i></span></a>
                    <ul class="nav-second-level" aria-expanded="false">
                        <li class="nav-item"><a class="nav-link" href="/refund/refund"><i
                                    class="ti-control-record"></i>Transaction Check Status</a></li>
                        
                    </ul>
                </li> -->
                <!-- <li>
                    <a href="javascript: void(0);"><i class="fa-solid fa-money-bill-transfer"></i><span>Move To Bank</span><span class="menu-arrow"><i
                                class="mdi mdi-chevron-right"></i></span></a>
                    <ul class="nav-second-level" aria-expanded="false">
                        <li class="nav-item"><a class="nav-link" href="/payout-account-request/all"><i
                                    class="ti-control-record"></i>Account Approval Request</a></li>
                        <li class="nav-item"><a class="nav-link" href="/payout-account-request/pending"><i
                                    class="ti-control-record"></i>Pending Approval Request</a></li>
                    </ul>
                </li> -->





                <li>
                    <a href="javascript: void(0);"><i class="fas fa-shopping-cart"></i></i><span>E-Commerce </span><span
                            class="menu-arrow"><i class="mdi mdi-chevron-right"></i></span></a>
                    <ul class="nav-second-level" aria-expanded="false">
                        <li class="nav-item"><a class="nav-link" href="/add-product"><i
                                    class="ti-control-record"></i>Add-Product</a></li>

                        <li class="nav-item"><a class="nav-link" href="/product-list"><i
                                    class="ti-control-record"></i>Product List</a></li>
                        <li class="nav-item"><a class="nav-link" href="/orderlist"><i
                                    class="ti-control-record"></i>Order List</a></li>

                    </ul>
                </li>


                <li>
                    <a href="javascript: void(0);"><i class="fa-solid fa-wallet"></i><span>Wallet</span><span
                            class="menu-arrow"><i class="mdi mdi-chevron-right"></i></span></a>
                    <ul class="nav-second-level" aria-expanded="false">
                        <li class="nav-item"><a class="nav-link" href="/wallet-ledger"><i
                                    class="ti-control-record"></i>Wallet</a></li>
                        <li class="nav-item"><a class="nav-link" href="/user-fund/credit"><i
                                    class="ti-control-record"></i>Credit Fund</a></li>
                        <li class="nav-item"><a class="nav-link" href="/user-fund/debit"><i
                                    class="ti-control-record"></i>Debit Fund</a></li>

                        <li class="nav-item"><a class="nav-link" href="/topup-requests/all"><i
                                    class="ti-control-record"></i>Fund Request</a></li>
                        <!-- <li class="nav-item"><a class="nav-link" href="/lock-user-amount"><i
                                    class="ti-control-record"></i>Lock Amount</a></li>
                        <li class="nav-item"><a class="nav-link" href="/release-lock-amount"><i
                                    class="ti-control-record"></i>Release Lock Amount</a></li> -->

                    </ul>
                </li>

                <li>
                    <a href="/admin-fetch-report"><i class="fa-solid fa-landmark"></i><span>Transactions</span>
                    </a>

                </li>

                <li>
                    <a href="/topup-requests/pending"><i class="ti-control-record"></i></i><span>Pending Fund
                            Request</span>
                    </a>

                </li>

                <li>
                    <a href="javascript: void(0);"><i class="fa-solid fa-headset"></i><span>Support Ticket</span><span
                            class="menu-arrow"><i class="mdi mdi-chevron-right"></i></span></a>
                    <ul class="nav-second-level" aria-expanded="false">
                        <li class="nav-item"><a class="nav-link" href="/user-tickets/pending"><i
                                    class="ti-control-record"></i>Pending Support Ticket</a></li>
                        <li class="nav-item"><a class="nav-link" href="/user-tickets/all"><i
                                    class="ti-control-record"></i>Support Ticket</a></li>
                    </ul>
                </li>



                <li>
                    <a href="javascript: void(0);"><i class="fa-solid fa-gear"></i><span>Settings</span><span
                            class="menu-arrow"><i class="mdi mdi-chevron-right"></i></span></a>
                    <ul class="nav-second-level" aria-expanded="false">
                        <li class="nav-item"><a class="nav-link" href="/manage-settings"><i
                                    class="ti-control-record"></i>Main Settings</a></li>
                        <li class="nav-item"><a class="nav-link" href="/manage-package"><i
                                    class="ti-control-record"></i>Package</a></li>
                        <li class="nav-item"><a class="nav-link" href="/admin-package-commission"><i
                                    class="ti-control-record"></i>Commission and Charges</a></li>

                        <!--                                     
                                    
                           <li class="nav-item"><a class="nav-link" href="/aeps-commission"><i
                                    class="ti-control-record"></i>Aeps Commission and Charges</a></li>
                                     -->




                        <!--                    
                        <li class="nav-item"><a class="nav-link" href="/login-logs/user"><i
                                    class="ti-control-record"></i>User Login Logs</a></li>
                        <li class="nav-item"><a class="nav-link" href="/login-logs/admin"><i
                                    class="ti-control-record"></i>Admin Login Logs</a></li> -->
                    </ul>
                </li>

                <!-- <li>
                    <a href="javascript: void(0);"><i class="fa-solid fa-user-tie"></i><span>Other Services</span><span
                            class="menu-arrow"><i class="mdi mdi-chevron-right"></i></span></a>
                    <ul class="nav-second-level" aria-expanded="false">
                        <li class="nav-item"><a class="nav-link" href="/admin-other-services/add"><i
                                    class="ti-control-record"></i>Add Service</a></li>
                        <li class="nav-item"><a class="nav-link" href="/admin-other-services/view-all"><i
                                    class="ti-control-record"></i>List Service</a></li>

                    </ul>
                </li> -->

                <li>
                    <a href="javascript: void(0);"><i class="fa-solid fa-people-roof"></i><span>Manage</span><span
                            class="menu-arrow"><i class="mdi mdi-chevron-right"></i></span></a>
                    <ul class="nav-second-level" aria-expanded="false">
                        <li class="nav-item"><a class="nav-link" href="/admin-add-company-account"><i
                                    class="ti-control-record"></i>Company banks</a></li>

                        <li class="nav-item"><a class="nav-link" href="/admin-manage-services"><i
                                    class="ti-control-record"></i>Manage Services</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{route('notification.index')}}"><i
                                    class="ti-control-record"></i>Notifications</a></li>

                    </ul>
                </li>

                <li>
                    <a href="javascript: void(0);"><i class="fa-solid fa-user-gear"></i><span>Employee
                            Management</span><span class="menu-arrow"><i class="mdi mdi-chevron-right"></i></span></a>
                    <ul class="nav-second-level" aria-expanded="false">
                        <li class="nav-item"><a class="nav-link" href="/admin-add-employee"><i
                                    class="ti-control-record"></i>Add Employee</a></li>
                        <li class="nav-item"><a class="nav-link" href="/admin-manage-all-employee"><i
                                    class="ti-control-record"></i>View Employee</a></li>
                    </ul>
                </li>

                <li>
                    <a href="/website_settings"><i class="ti-control-record"></i></i><span>Website Settings</span>
                    </a>
                </li>

                <hr class="hr-dashed hr-menu">
            </ul>


        </div>
    </div>
    <!-- end left-sidenav-->

    <div class="page-wrapper">
        <!-- Top Bar Start -->
        <div class="topbar">
            <div class="topbar-status d-none d-lg-block">
                <i class="mdi mdi-clock-outline"></i>
                <span id="liveClock"></span>

                <span class="mx-2">|</span>

                <i class="mdi mdi-lan"></i>
                <span>{{ request()->ip() }}</span>
            </div>

            <!-- Navbar -->
            <nav class="navbar-custom d-flex justify-content-between align-items-center">
                <!-- <div class="text-white">hhhh</div> -->
                <div class="navbar-inner">
                    <div class="d-none d-lg-block ps-3" style="margin: 10px;">

                        <img src="{{$logo}}" class="dark-logo" alt="" />
                    </div>


                    <ul class="list-unstyled topbar-nav mb-0 d-flex align-items-center d-none d-lg-block">
                        <!-- <li>
                        <button class="nav-link button-menu-mobile">
                            <i data-feather="menu" class="align-self-center topbar-icon"></i>
                        </button>
                    </li> -->

                        <li class="nav-item  d-none d-lg-block">
                            <a class="nav-link" href="/superadmin">
                                <span>Dashboard</span>
                            </a>
                        </li>
                        <li class="nav-item dropdown d-none d-lg-block">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <span class="hide-menu">Recharge</span>
                            </a>

                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.recharge.report') }}">
                                        <span><i class="ti-control-record"></i></span>
                                        <span class="hide-menu">Transaction Report</span>
                                    </a>
                                </li>

                                <!-- <li>
                                    <a class="dropdown-item" href="/user-pending-kyc/all">
                                        <span><i class="ti-control-record"></i></span>
                                        <span class="hide-menu"></span>
                                    </a>
                                </li> -->
                            </ul>
                        </li>
                        <li class="nav-item dropdown d-none d-lg-block">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <span class="hide-menu">BBPS</span>
                            </a>

                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.bbps.report') }}">
                                        <span><i class="ti-control-record"></i></span>
                                        <span class="hide-menu">Transaction Report</span>
                                    </a>
                                </li>

                                <!-- <li>
                                    <a class="dropdown-item" href="/user-pending-kyc/all">
                                        <span><i class="ti-control-record"></i></span>
                                        <span class="hide-menu"></span>
                                    </a>
                                </li> -->
                            </ul>
                        </li>
                        <!-- <li class="nav-item dropdown d-none d-lg-block">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <span class="hide-menu">DMT</span>
                            </a>

                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="/user-pending-kyc/pending">
                                        <span><i class="ti-control-record"></i></span>
                                        <span class="hide-menu">Transaction</span>
                                    </a>
                                </li>
                            </ul>
                        </li> -->


                        <li class="nav-item dropdown d-none d-lg-block">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown"
                                data-bs-auto-close="outside">
                                <span class="hide-menu">Members</span>
                            </a>

                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="/admin-add-user">
                                        <span><i class="ti-control-record"></i></span>
                                        <span class="hide-menu">Add Member</span>
                                    </a>
                                </li>

                                <li class="dropdown-submenu position-relative">
                                    <a class="dropdown-item dropdown-toggle" href="#">
                                        <span><i class="ti-control-record"></i></span>
                                        <span class="hide-menu">List Member</span>
                                    </a>

                                    <ul class="dropdown-menu position-absolute start-100 top-0">
                                        <li>
                                            <a class="dropdown-item" href="/fetch-list-member/1">
                                                <span class="hide-menu">State Head</span></a>
                                        </li>

                                        <li>
                                            <a class="dropdown-item" href="/fetch-list-member/2">
                                                <span class="hide-menu">Master Distributor</span></a>
                                        </li>

                                        <li>
                                            <a class="dropdown-item" href="/fetch-list-member/3">
                                                <span class="hide-menu">Distributor</span></a>
                                        </li>

                                        <li>
                                            <a class="dropdown-item" href="/fetch-list-member/4">
                                                <span class="hide-menu">Retailer</span></a>
                                        </li>

                                        <li>
                                            <a class="dropdown-item" href="/fetch-list-member/0">
                                                <span class="hide-menu">All Member</span></a>
                                        </li>
                                    </ul>

                                </li>

                                <li>
                                    <a class="dropdown-item" href="/user-request">
                                        <span><i class="ti-control-record"></i></span>
                                        <span class="hide-menu">User Request</span>
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item" href="/upgrade-member">
                                        <span><i class="ti-control-record"></i></span>
                                        <span class="hide-menu">Upgrad Member</span>
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item" href="/upgrade-owner">
                                        <span><i class="ti-control-record"></i></span>
                                        <span class="hide-menu">Move Member Owner</span>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-item dropdown d-none d-lg-block">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <span class="hide-menu">KYC Request</span>
                            </a>

                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="/user-pending-kyc/pending">
                                        <span><i class="ti-control-record"></i></span>
                                        <span class="hide-menu">Pending Profile KYC</span>
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item" href="/user-pending-kyc/all">
                                        <span><i class="ti-control-record"></i></span>
                                        <span class="hide-menu">Profile KYC</span>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-item dropdown d-none d-lg-block">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <span class="hide-menu">E-Commerce</span>
                            </a>

                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="/add-product">
                                        <span><i class="ti-control-record"></i></span>
                                        <span class="hide-menu">Add-Product</span>
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item" href="/product-list">
                                        <span><i class="ti-control-record"></i></span>
                                        <span class="hide-menu">Product List</span>
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item" href="/orderlist">
                                        <span><i class="ti-control-record"></i></span>
                                        <span class="hide-menu">Order List</span>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-item dropdown d-none d-lg-block">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <span class="hide-menu">Wallet</span>
                            </a>

                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="/wallet-ledger">
                                        <span><i class="ti-control-record"></i></span>
                                        <span class="hide-menu">Wallet</span>
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item" href="/user-fund/credit">
                                        <span><i class="ti-control-record"></i></span>
                                        <span class="hide-menu">Credit Fund</span>
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item" href="/user-fund/debit">
                                        <span><i class="ti-control-record"></i></span>
                                        <span class="hide-menu">Debit Fund</span>
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item" href="/topup-requests/all">
                                        <span><i class="ti-control-record"></i></span>
                                        <span class="hide-menu">Fund Request</span>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <!-- <li class="nav-item d-none d-lg-block">
                        <a class="nav-link" href="/admin-fetch-report">
                            <span>Transactions</span>
                        </a>
                    </li> -->

                        <!-- <li class="nav-item d-none d-lg-block">
                        <a class="nav-link" href="/topup-requests/pending">
                            <span>Pending Fund Request</span>
                        </a>
                    </li> -->

                        <!-- <li class="nav-item dropdown d-none d-lg-block">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <span class="hide-menu">Support Ticket</span>
                        </a>

                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="/user-tickets/pending">
                                    <span><i class="ti-control-record"></i></span>
                                    <span class="hide-menu">Pending Support Ticket</span>
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="/user-tickets/all">
                                    <span><i class="ti-control-record"></i></span>
                                    <span class="hide-menu">Support Ticket</span>
                                </a>
                            </li>
                        </ul>
                    </li> -->

                        <li class="nav-item dropdown d-none d-lg-block">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown"
                                data-bs-auto-close="outside">
                                <span class="hide-menu">More</span>
                            </a>

                            <ul class="dropdown-menu">

                                <li>
                                    <a class="dropdown-item" href="/admin-fetch-report">
                                        <span class="hide-menu">Transactions</span>
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item" href="/topup-requests/pending">
                                        <span class="hide-menu">Pending Fund Request</span>
                                    </a>
                                </li>

                                <li class="dropdown-submenu  submenu-left">
                                    <a class="dropdown-item dropdown-toggle" href="#">
                                        <span class="hide-menu">Support Ticket</span>
                                    </a>

                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item" href="/user-tickets/pending">
                                                <span><i class="ti-control-record"></i></span>
                                                <span class="hide-menu">Pending Support Ticket</span>
                                            </a>
                                        </li>

                                        <li>
                                            <a class="dropdown-item" href="/user-tickets/all">
                                                <span><i class="ti-control-record"></i></span>
                                                <span class="hide-menu">Support Ticket</span>
                                            </a>
                                        </li>
                                    </ul>

                                </li>

                                <li class="dropdown-submenu submenu-left">
                                    <a class="dropdown-item dropdown-toggle" href="#">
                                        <span class="hide-menu">Settings</span>
                                    </a>

                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item" href="/manage-settings"><span><i
                                                        class="ti-control-record"></i></span>
                                                <span class="hide-menu">Main Settings</span></a>
                                        </li>

                                        <li>
                                            <a class="dropdown-item" href="/manage-package"><span><i
                                                        class="ti-control-record"></i></span>
                                                <span class="hide-menu">Package</span></a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="/admin-package-commission"><span><i
                                                        class="ti-control-record"></i></span>
                                                <span class="hide-menu">Commission and Charges</span></a>
                                        </li>
                                    </ul>

                                </li>

                                <li class="dropdown-submenu submenu-left">
                                    <a class="dropdown-item dropdown-toggle" href="#">
                                        <span class="hide-menu">Manage</span>
                                    </a>

                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item" href="/admin-add-company-account"><span><i
                                                        class="ti-control-record"></i></span>
                                                <span class="hide-menu">Company banks</span></a>
                                        </li>

                                        <li>
                                            <a class="dropdown-item" href="/admin-manage-services"><span><i
                                                        class="ti-control-record"></i></span>
                                                <span class="hide-menu">Manage Services</span></a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{route('notification.index')}}"><span><i
                                                        class="ti-control-record"></i></span>
                                                <span class="hide-menu">Notifications</span></a>
                                        </li>
                                    </ul>

                                </li>

                                <li class="dropdown-submenu submenu-left">
                                    <a class="dropdown-item dropdown-toggle" href="#">
                                        <span class="hide-menu">Employee Management</span>
                                    </a>

                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item" href="/admin-add-employee"><span><i
                                                        class="ti-control-record"></i></span>
                                                <span class="hide-menu">Add Employee</span></a>
                                        </li>

                                        <li>
                                            <a class="dropdown-item" href="/admin-manage-all-employee"><span><i
                                                        class="ti-control-record"></i></span>
                                                <span class="hide-menu">View Employee</span></a>
                                        </li>
                                    </ul>

                                </li>

                                <li>
                                    <a class="dropdown-item" href="/website_settings">
                                        <span class="hide-menu">Website Settings</span>
                                    </a>
                                </li>

                            </ul>
                        </li>
                    </ul>

                    <ul class="list-unstyled topbar-nav mb-0 me-3 d-flex align-items-center">
                        @php
                            $profile = DB::table('admin')
                                ->where('id', session('taid'))
                                ->value('profile');
                        @endphp

                        <li class="dropdown">
                            <a class="nav-link dropdown-toggle waves-effect waves-light nav-user"
                                data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false"
                                aria-expanded="false">
                                <span class="ms-1 nav-user-name hidden-sm">{{$adminName}}</span>
                                <img id="adminProfileImage"
                                    src="{{ $profile ? url($profile) : url('assets/dashboard/assets/images/users/user-5.jpg') }}"
                                    class="rounded-circle thumb-xs">
                            </a>
                            <div class="dropdown-menu dropdown-menu-end">
                                <!--<a class="dropdown-item" href="pages-profile.html"><i data-feather="user"-->
                                <!--        class="align-self-center icon-xs icon-dual me-1"></i> Profile</a>-->
                                <a class="dropdown-item" href="#" id="changeProfilePic">
                                    <i data-feather="image" class="align-self-center icon-xs icon-dual me-1"></i>
                                    Change Profile Photo
                                </a>

                                <input type="file" id="profileImageInput" accept="image/*" style="display:none;">
                                <a class="dropdown-item" href="/admin-profile-settings"><i data-feather="settings"
                                        class="align-self-center icon-xs icon-dual me-1"></i> Change Password</a>
                                <div class="dropdown-divider mb-0"></div>
                                <a class="dropdown-item" href="/admin-logout"><i data-feather="power"
                                        class="align-self-center icon-xs icon-dual me-1"></i> Logout</a>
                            </div>
                        </li>
                    </ul><!--end topbar-nav-->

                    <ul class="list-unstyled topbar-nav mb-0 d-block d-lg-none">
                        <li>
                            <button class="nav-link button-menu-mobile">
                                <i data-feather="menu" class="align-self-center topbar-icon"></i>
                            </button>
                        </li>

                    </ul>
                </div>
            </nav>
            <!-- end navbar-->
        </div>
        <!-- Top Bar End -->

        <!-- Page Content-->
        <div class="page-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="page-title-box">
                            <div class="row">
                                <div class="col">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="javascript:void(0);">{{$dName}}</a></li>
                                        <li class="breadcrumb-item active">{{$tname}}</li>
                                    </ol>
                                </div><!--end col-->

                            </div><!--end row-->
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div><!--end row-->
                <!-- end page title end breadcrumb -->
                <script>
                    $(document).on("click", ".dropdown-submenu > a", function (e) {

                        e.preventDefault();
                        e.stopPropagation();

                        let parent = $(this).parent();

                        // close other submenus
                        parent.siblings(".dropdown-submenu")
                            .removeClass("show")
                            .children(".dropdown-menu").removeClass("show");

                        // toggle current submenu
                        parent.toggleClass("show");
                        parent.children(".dropdown-menu").toggleClass("show");

                    });


                    // reset submenus whenever a main dropdown is opened
                    $(document).on("click", ".nav-item.dropdown > a", function () {
                        $('.dropdown-submenu').removeClass('show');
                        $('.dropdown-submenu .dropdown-menu').removeClass('show');
                    });
                </script>
                <script>
                    function updateClock() {
                        let now = new Date();

                        let time = now.toLocaleTimeString('en-IN', {
                            hour: '2-digit',
                            minute: '2-digit',
                            second: '2-digit'
                        });

                        let date = now.toLocaleDateString('en-IN', {
                            day: '2-digit',
                            month: 'short',
                            year: 'numeric'
                        });

                        document.getElementById("liveClock").innerHTML = date + " " + time;
                    }

                    updateClock();
                    setInterval(updateClock, 1000);
                </script>
                <script>
                    $("#changeProfilePic").click(function (e) {
                        e.preventDefault();
                        $("#profileImageInput").click();
                    });

                    $("#profileImageInput").change(function () {

                        var file = this.files[0];

                        if (!file) return;

                        var fd = new FormData();
                        fd.append("profile", file);
                        fd.append("_token", $('meta[name="csrf-token"]').attr("content"));

                        $.ajax({

                            url: "{{ route('admin.upload.profile') }}",
                            type: "POST",
                            data: fd,
                            processData: false,
                            contentType: false,

                            success: function (res) {

                                if (res.status == "SUCCESS") {

                                    $("#adminProfileImage").attr("src", res.image + "?" + new Date().getTime());

                                    success("Profile Photo Updated Successfully");

                                } else {
                                    error(res.message);
                                }

                            }

                        });

                    });
                </script>