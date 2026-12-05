<!DOCTYPE html>
<html lang="en">

<head>
    <!-- ----------------------------------------------------->
    <!-- Title -->
    <!-- ----------------------------------------------------->
    <title>{{$title}}</title>
    <!-- ----------------------------------------------------->
    <!-- Required Meta Tag -->
    <!-- ----------------------------------------------------->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="handheldfriendly" content="true" />
    <meta name="MobileOptimized" content="width" />
    <meta name="description" content="Ecuzen" />
    <meta name="author" content="" />
    <meta name="keywords" content="Ecuzen" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
     <!--  Favicon -->
    <!--<link rel="shortcut icon" type="image/png" href="{{url('assets')}}/dist/images/logos/favicon.png" />-->
    <link rel="shortcut icon" type="image/png" href="{{$fav}}" />
    <!-- Owl Carousel  -->
    <link rel="stylesheet" href="{{url('assets')}}/dist/libs/owl.carousel/dist/assets/owl.carousel.min.css">
    
    <!-- Core Css -->
    <link  id="themeColors"  rel="stylesheet" href="{{url('assets')}}/dist/css/style.min.css" />
    <link rel="stylesheet" href="{{url('assets')}}/dist/libs/datatables.net-bs5/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
<script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
<input type="hidden" id="latitude">
<input type="hidden" id="longitude">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css" />

<style>
        /* Custom CSS for SweetAlert dialog */
        .custom-dialog-txn {
            width: 400px; /* Set desired width */
            height: 230px;
            
        }
        .preheader-wallet i{
            font-size: 24px;
            color: #151747;
        }
        .dash-icon img{
            width: 30px;
        }
        .dash-icon{
            background-color: #151747 !important;
        }
        .bg-light-red{
            background: rgba(247, 47, 32, 0.1);
        }
        .bg-light-blue{
            background: rgba(21, 23, 71, 0.1);
        }
        .bbps-icons{
            height: 90px;
            padding: 20px;
        }
        .bbps-icons img{
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        .side-icons img{
            height: 21px;
        }
        .header-news{
            margin-top: 60px;
            background: rgba(247, 47, 32, 0.1);
            padding: 10px 0;
            color: #000;
            font-weight: bold;
            font-size: 18px;
        }
        .border-ecuzen{
            border: 1px solid #151747 !important;
        }
        .text-eczn-blue{
            color: #151747 !important;
        }
        .line-eczn{
            border-left: 1px solid #151747 !important;
        }
        .btn-blue{
            background: #151747 !important;
        }
        .navbar-nav {
            flex-wrap: nowrap;
        }
        .navbar-nav .nav-item {
            flex-shrink: 0;
        }
        .navbar-nav .nav-item.dropdown {
            position: relative;
        }
        .dropdown-menu {
            z-index: 1050;
        }
        
        .bg-light-info div img{
            filter: hue-rotate(45deg);
        }
        .dash-service{
            min-height: 160px !important;
            box-shadow: rgba(60, 64, 67, 0.3) 0px 1px 2px 0px, rgba(60, 64, 67, 0.15) 0px 1px 3px 1px;
        }
        .dash-service:hover{
            box-shadow: rgba(60, 64, 67, 0.3) 0px 1px 2px 0px, rgba(60, 64, 67, 0.15) 0px 2px 6px 2px;
        }
        .table-txn{
            overflow: scroll !important;
        }
        .table-txn::-webkit-scrollbar {
          display: none;
        }
        .btn:hover {
            color: #fff;
            background-color: #151747;
            border-color: #151747;
        }
        .spinner {
              border: 4px solid rgba(0, 0, 0, 0.1);
              border-left-color: #7983ff;
              border-radius: 50%;
              width: 40px;
              height: 40px;
              animation: spin 1s linear infinite;
              position: absolute;
              top: 50%;
              left: 50%;
              transform: translate(-50%, -50%);
              z-index: 9999;
            }
            
            @keyframes spin {
              0% {
                transform: translate(-50%, -50%) rotate(0deg);
              }
              100% {
                transform: translate(-50%, -50%) rotate(360deg);
              }
            }
            
            /* Additional styling to visually disable the body */
            .disabled-body {
              pointer-events: none;
              opacity: 0.5;
              position: relative;
            }
            #extraServices{
                display: none;
            }
            .btnextraServices{
                position: relative;
                margin-bottom: 50px;
            }
            #viewextraServices{
                position: absolute;
                display: flex;
                left: 50%;
                transform: translate(-50%, 0);
                cursor: pointer;
                font-size: 16px;
                color: #151747;
            }
            #viewextraServices i{
                margin-left: 5px;
            }
            
            
            
            .preheader-wallet {
    background-color: #f8f9fa; /* Light background */
    border-radius: 5px; /* Rounded corners */
    padding: 10px 15px; /* Padding for spacing */
    transition: background-color 0.3s; /* Smooth transition */
}

.preheader-wallet:hover {
    background-color: #e9ecef; /* Darker on hover */
}

.wallet-icon {
    font-size: 24px; /* Icon size */
    color: #007bff; /* Icon color */
}

.wallet-info {
    display: flex;
    flex-direction: column; /* Stack title and balance */
}

.wallet-title {
    font-weight: bold; /* Bold title */
    color: #343a40; /* Darker text color */
}

.wallet-balance {
    font-size: 18px; /* Larger balance text */
    color: #28a745; /* Green color for balance */
}

.dropdown-menu {
    border-radius: 5px;
}
.dropdown-menu input.form-control {
    font-size: 14px;
}

/* .dropdown-submenu:hover > .dropdown-menu {
  display: block;
}

.dropdown-submenu .dropdown-menu {
  left: 100%;
  top: 0;
  margin-top: -1px;
} */

  .dropdown-submenu .dropdown-menu {
  display: none;
}

.dropdown-submenu .dropdown-menu.show {
  display: block;
}

/* .app-header {
    background: #2906ed !important;
}

.navbar-3div {
    background: #2906ed !important;
} */

   .app-header{
    background:#2906ed !important;
    padding:10px 15px;
}

.navbar-3div{
    background:#fff !important;
    border-radius:12px;
    padding:10px 20px;
    box-shadow:0 2px 10px rgba(0,0,0,.1);
}

/* Scroll hone ke baad */
.app-header.fixed-header {
    background: transparent !important;
}

.app-header.fixed-header .navbar-3div {
    background: #2906ed !important;
}
.navbar-services-section {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    align-content: flex-start;
}
.app-header.fixed-header .navbar-services-section > .nav-item-wrapper > .nav-item > .nav-link{
    color:#fff !important;
}

.app-header.fixed-header .navbar-services-section > .nav-item-wrapper > .nav-item > .nav-link .hide-menu{
    color:#fff !important;
}

/* Each menu item */
.nav-item-wrapper {
    white-space: nowrap;
}

/* Ensure alignment starts after logo */
/* .navbar-logo-section {
    min-width: 140px; 
} */

    .navbar-logo-section{
    width: 110px;      
    height: 80px;     
    overflow: hidden;
    margin-left: 5px;
}

.navbar-logo-section .logo-img{
    width: 100%;
    height: 100%;
    object-fit: cover;   
}

/* Make middle section take remaining space */
.navbar-services-section {
    margin-left: 20px;
}

/* Prevent right section from shrinking */
.navbar-end-section {
    flex-shrink: 0;
}

.navbar-services-section .nav-link {
    padding: 6px 10px;
  size: 14px;
}
/* Profile Dropdown */
.profile-dropdown{
    width: 320px !important;
    max-width: 95vw;
}

@media (max-width:576px){

    .dropdown-menu.content-dd{
        width: calc(100vw - 20px) !important;
        min-width: calc(100vw - 20px) !important;
        max-width: calc(100vw - 20px) !important;

        left: 10px !important;
        right: auto !important;
        transform: none !important;
    }

    .profile-dropdown{
        width:100% !important;
    }
}
    </style>
    
</head>
  <body>
    <!-- Preloader -->
    <div class="preloader">
      <!--<img src="{{url('assets')}}/dist/images/logos/favicon.png" alt="loader" class="lds-ripple img-fluid" />-->
      <img src="{{$logo}}" alt="loader" class="lds-ripple img-fluid" />
      
      
    </div>
    <!-- Preloader -->
    <div class="preloader">
      <!--<img src="{{url('assets')}}/dist/images/logos/favicon.png" alt="loader" class="lds-ripple img-fluid" />-->
      <img src="{{$logo}}" alt="loader" class="lds-ripple img-fluid" />
    </div>
    <!--  Body Wrapper -->
    <div class="page-wrapper" id="main-wrapper" data-theme="blue_theme"  data-layout="vertical" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">
      <!-- Sidebar Start -->
      <aside class="left-sidebar d-block d-lg-none">
        <!-- Sidebar scroll-->
        <div>
          <div class="brand-logo d-flex align-items-center justify-content-between">
            <a href="{{route('home')}}" class="text-nowrap logo-img">
              <img src="{{$logo}}" class="dark-logo" width="180" alt="" />
              <img src="{{$logo}}" class="light-logo"  width="180" alt="" />
            </a>
            <div class="close-btn d-lg-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
              <i class="ti ti-x fs-8"></i>
            </div>
          </div>
          <!-- Sidebar navigation-->
          <nav class="sidebar-nav scroll-sidebar" data-simplebar>
            <ul id="sidebarnav">
              <!-- ============================= -->
              <!-- Home -->
              <!-- ============================= -->
              <li class="nav-small-cap">
                <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                <span class="hide-menu">Home</span>
              </li>
              <!-- =================== -->
              <!-- Dashboard -->
              <!-- =================== -->
              <li class="sidebar-item">
                <a class="sidebar-link" href="{{route('home')}}" aria-expanded="false">
                  <span>
                    <i class="ti ti-aperture"></i>
                  </span>
                  <span class="hide-menu">Dashboard</span>
                </a>
              </li>
              @if($userRole != 4)
              <li class="sidebar-item">
                <a class="sidebar-link" href="/addmember" aria-expanded="false">          
                  <span>
                    <i class="fa-solid fa-user-plus"></i>
                  </span>
                  <span class="hide-menu">My Members</span>
                </a>
              </li>
              
             
              @endif
              
              
              <li class="sidebar-item">
                <a class="sidebar-link has-arrow" href="#" aria-expanded="false">
                  <span class="d-flex">
                    <i class="fa-solid fa-wallet"></i>
                  </span>
                  <span class="hide-menu">Add Fund</span>
                </a>
                <ul aria-expanded="false" class="collapse first-level">
                    
                    
               @if($user->wallet_refill == 1)
                      
                            <li class="sidebar-item">
                                    <a class="sidebar-link" href="/wRefill" aria-expanded="false">
                                      <span>
                                         <i class="ti ti-circle"></i>
                                      </span>
                                      <span class="hide-menu">Wallet Refill by PG</span>
                                    </a>
                                  </li>
                    @endif


                  <li class="sidebar-item">
                    <a href="/addfund" class="sidebar-link">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Add Fund by Bank</span>
                    </a>
                    </li>
                     </li>
                   <li class="sidebar-item">
                <a class="sidebar-link" href="/transactions/topup" aria-expanded="false">
                  <span class="side-icons">
                   <i class="ti ti-circle"></i>
                  </span>
                  <span class="hide-menu">Fund Status History</span>
                </a>
              </li>
                    
                    
                    @if($userRole != 4)
                 <li class="sidebar-item">
                    <a href="/creditfund/credit" class="sidebar-link">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Fund Credit</span>
                    </a>
                    </li>
                 @endif
                </ul>
             
                 
              @if($user->wallettowallet == 1)
              <li class="sidebar-item">
                <a class="sidebar-link" href="{{route('walletTowallet')}}" aria-expanded="false">
                  <span>
                    <i class="fa-solid fa-wallet"></i>
                  </span>
                  <span class="hide-menu">Wallet to Wallet</span>
                </a>
              </li>
              @endif
              <li class="sidebar-item">
                <a class="sidebar-link" href="/commission-charges" aria-expanded="false">
                  <span>
                    <i class="fa-solid fa-gift"></i>
                  </span>
                  <span class="hide-menu">Commission Plan</span>
                </a>
              </li>
              <li class="sidebar-item">
                <a class="sidebar-link" href="{{route('raiseTicket')}}" aria-expanded="false">
                  <span>
                    <i class="fa fa-ticket"></i>
                  </span>
                  <span class="hide-menu">Support Ticket</span>
                </a>
              </li>
              
              
              <!-- ============================= -->
              <!-- ALL API -->
              <!-- ============================= -->
              
            
              <li class="nav-small-cap">
                <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                <span class="hide-menu">ALL SERVICES</span>
              </li>
              
        
           
                     @if($user->aeps == 1)
                            <li class="sidebar-item">
                                    <a class="sidebar-link" href="/aeps-new" aria-expanded="false">
                                      <span>
                                      <i class="ti ti-coins"></i>
                                      </span>
                                      <span class="hide-menu">Aeps</span>
                                    </a>
                                  </li>
                            @endif
                  

               @if( $user->bbps == 1)
                       
                            <li class="sidebar-item">
                                    <a class="sidebar-link" href="{{route('bbps.index')}}" aria-expanded="false">
                                      <span>
                                        <i class="ti ti-list-details"></i>
                                      </span>
                                      <span class="hide-menu">Bbps New</span>
                                    </a>
                                  </li>
                    @endif
                    
                    
                      @if( $user->credit_card == 1)
                       
                            <li class="sidebar-item">
                                    <a class="sidebar-link" href="{{route('creditcardbillpay')}}" aria-expanded="false">
                                      <span>
                                        <i class="ti ti-list-details"></i>
                                      </span>
                                      <span class="hide-menu">Credit Card Bill Pay</span>
                                    </a>
                                  </li>
                    @endif
                    
                      @if( $user->eko_aeps == 1)
                       
                            <li class="sidebar-item">
                                    <a class="sidebar-link" href="{{route('ekaeps')}}" aria-expanded="false">
                                      <span>
                                        <i class="ti ti-list-details"></i>
                                      </span>
                                      <span class="hide-menu">New Aeps</span>
                                    </a>
                                  </li>
                    @endif
                    
                    
                    
                    
                    
                    
                    
               
               
                   @if($user->kyc_xpress == 1)
                            <li class="sidebar-item">
                                    <a class="sidebar-link" href="{{route('kycwallet')}}" aria-expanded="false">
                                      <span>
                                        <i class="ti ti-list-details"></i>
                                      </span>
                                      <span class="hide-menu">Kyc Wallet</span>
                                    </a>
                                  </li>
                      
                    @endif
               
                @if( $user->xpress == 1)
                            <li class="sidebar-item">
                                    <a class="sidebar-link" href="/payout-mobile" aria-expanded="false">
                                      <span>
                                        <i class="fa-solid fa-money-bill-transfer"></i>
                                      </span>
                                      <span class="hide-menu">XPress Transfer</span>
                                    </a>
                                  </li>
                    @endif
                    
                    
                    @if( $user->adv_xpress == 1)
                            <li class="sidebar-item">
                                    <a class="sidebar-link" href="/adv-express-transfer" aria-expanded="false">
                                      <span>
                                        <i class="fa-solid fa-money-bill-transfer"></i>
                                      </span>
                                      <span class="hide-menu">Adv Express Transfer</span>
                                    </a>
                                  </li>
                    @endif  
                    
                    
                      
                    @if( $user->offline_electricity == 1)
                            <li class="sidebar-item">
                                    <a class="sidebar-link" href="/electricitybill" aria-expanded="false">
                                      <span>
                                        <i class="fa-solid fa-money-bill-transfer"></i>
                                      </span>
                                      <span class="hide-menu">Electricity Bill</span>
                                    </a>
                                  </li>
                    @endif  
                    
                    
                    
              
                  @if($user->dmt == 1)
                  
                <li class="sidebar-item">
                                    <a class="sidebar-link" href="/p-money-transfer" aria-expanded="false">
                                      <span>
                                        <i class="fa-solid fa-money-bill-transfer"></i>
                                      </span>
                                      <span class="hide-menu">Money Transfer</span>
                                    </a>
                                  </li>
                      
                    @endif
          
                 @if($user->qtransfer == 1)
                            <li class="sidebar-item">
                                    <a class="sidebar-link" href="/quick-transfer" aria-expanded="false">
                                      <span>
                                        <i class="fa-solid fa-money-bill-transfer"></i>
                                      </span>
                                      <span class="hide-menu">Quick transfer</span>
                                    </a>
                                  </li>
                    @endif
              
              
              
              @if($user->payout == 1)
                            <li class="sidebar-item">
                                    <a class="sidebar-link" href="/payout" aria-expanded="false">
                                      <span>
                                        <i class="fa-solid fa-money-bill-transfer"></i>
                                      </span>
                                      <span class="hide-menu">Move To Bank</span>
                                    </a>
                                  </li>
                    @endif
           
             @if($user->mtb == 1)
              <li class="sidebar-item">
                <a class="sidebar-link" href="/move-to-bank" aria-expanded="false">
                  <span class="side-icons">
                   <i class="fa-solid fa-arrow-right-arrow-left"></i>
                  </span>
                  <span class="hide-menu">M-T-B</span>
                </a>
              </li>
               @endif
           
           
                     @if( $user->ppi == 1)
                       
                            <li class="sidebar-item">
                                    <a class="sidebar-link" href="{{route('ppiwallet')}}" aria-expanded="false">
                                      <span>
                                        <i class="ti ti-currency-rupee"></i>
                                      </span>
                                      <span class="hide-menu">PPI Wallet</span>
                                    </a>
                                  </li>
                    @endif
                      @if( $user->ppi == 1)
                                 <li class="sidebar-item">
                                    <a class="sidebar-link" href="{{route('user.ppiwallet')}}" aria-expanded="false">
                                      <span>
                                        <i class="ti ti-rotate-clockwise"></i>
                                      </span>
                                      <span class="hide-menu">PPI Refund</span>
                                    </a>
                                  </li>
              @endif
               @if ($user->recharge == 1)
                            <li class="sidebar-item">
                                    <a class="sidebar-link" href="/mobile-recharge" aria-expanded="false">
                                      <span>
                                        <i class="ti ti-device-mobile-bolt"></i>
                                      </span>
                                      <span class="hide-menu">Mobile Recharge</span>
                                    </a>
                                  </li>
                    @endif
       
             <?php /*?><li class="sidebar-item">
                <a class="sidebar-link" href="/other-services" aria-expanded="false">
                  <span>
                     <i class="ti ti-24-hours"></i>
                  </span>
                  <span class="hide-menu">Other Services</span>
                </a>
              </li><?php */?>
              <li class="nav-small-cap">
                <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                <span class="hide-menu">Transaction History</span>
           
            <?php /*?>   <li class="sidebar-item">
                <a class="sidebar-link" href="/transactions/apesWallet" aria-expanded="false">
                  <span class="side-icons">
                    <i class="fa-solid fa-fingerprint"></i>
                  </span>
                  <span class="hide-menu">Aeps Wallet</span>
                </a>
              </li>
              <?php */?>
              @if($user->aeps == 1)
              <li class="sidebar-item">
                <a class="sidebar-link" href="/transactions/aeps" aria-expanded="false">
                  <span class="side-icons">
                    <i class="fa-solid fa-fingerprint"></i>
                  </span>
                  <span class="hide-menu">Aeps</span>
                </a>
              </li>
               @endif
              @if($user->dmt == 1)
              <li class="sidebar-item">
                <a class="sidebar-link" href="/transactions/money-transfer" aria-expanded="false">
                  <span class="side-icons">
                   <i class="fa-solid fa-arrow-right-arrow-left"></i>
                  </span>
                  <span class="hide-menu">Money Transfer</span>
                </a>
              </li>
               @endif
              @if($user->qtransfer == 1)
              <li class="sidebar-item">
                <a class="sidebar-link" href="/transactions/qtransfer" aria-expanded="false">
                  <span class="side-icons">
                    <i class="bi bi-bank2"></i>
                  </span>
                  <span class="hide-menu">Qtransfer</span>
                </a>
              </li>
               @endif
              @if($user->mtb == 1)
              <li class="sidebar-item">
                <a class="sidebar-link" href="/transactions/MTB" aria-expanded="false">
                  <span class="side-icons">
                    <i class="bi bi-currency-rupee"></i>
                  </span>
                  <span class="hide-menu">MTB</span>
                </a>
              </li>
               @endif
               
               
                 @if( $user->adv_xpress == 1)
              <li class="sidebar-item">
                <a class="sidebar-link" href="/transactions/advexpress" aria-expanded="false">
                  <span class="side-icons">
                    <i class="bi bi-currency-rupee"></i>
                  </span>
                  <span class="hide-menu" style="font-size:13px">Adv Express Transfer History</span>
                </a>
              </li>
               @endif
               
               
               
                @if( $user->credit_card == 1)
              <li class="sidebar-item">
                <a class="sidebar-link" href="/transactions/creditcard" aria-expanded="false">
                  <span class="side-icons">
                    <i class="bi bi-currency-rupee"></i>
                  </span>
                  <span class="hide-menu" style="font-size:13px">Credit Card History</span>
                </a>
              </li>
               @endif

  @if( $user->offline_electricity == 1)
              <li class="sidebar-item">
                <a class="sidebar-link" href="/transactions/electricity" aria-expanded="false">
                  <span class="side-icons">
                    <i class="bi bi-currency-rupee"></i>
                  </span>
                  <span class="hide-menu" style="font-size:13px">Electricity Bill History</span>
                </a>
              </li>
               @endif

               
               
               
               
               
               
                @if($user->ppi == 1)
              <li class="sidebar-item">
                <a class="sidebar-link" href="/transactions/ppi" aria-expanded="false">
                  <span class="side-icons">
                    <i class="bi bi-currency-rupee"></i>
                  </span>
                  <span class="hide-menu">PPI-Wallet</span>
                </a>
              </li>
               @endif
                 @if($user->kyc_xpress == 1)
              <li class="sidebar-item">
                <a class="sidebar-link" href="/transactions/sreport" aria-expanded="false">
                  <span class="side-icons">
                    <i class="bi bi-currency-rupee"></i>
                  </span>
                  <span class="hide-menu">Kyc Wallet</span>
                </a>
              </li>
               @endif
              @if($user->recharge == 1)
               <li class="sidebar-item">
                <a class="sidebar-link" href="/transactions/recharge" aria-expanded="false">
                  <span class="side-icons">
                    <i class="fa-solid fa-mobile-button"></i>
                  </span>
                  <span class="hide-menu">Recharge</span>
                </a>
              </li>
               @endif
              @if($user->bbps == 1)
               <li class="sidebar-item">
                <a class="sidebar-link" href="/transactions/bbps" aria-expanded="false">
                  <span class="side-icons">
                    <i class="bi bi-receipt-cutoff"></i>
                  </span>
                  <span class="hide-menu">Bbps</span>
                </a>
              </li>
               @endif
               @if($user->wallet_refill == 1)
               <li class="sidebar-item">
                <a class="sidebar-link" href="/transactions/Wallet-Refill-byPG" aria-expanded="false">
                  <span class="side-icons">
                    <i class="bi bi-receipt-cutoff"></i>
                  </span>
                  <span class="hide-menu">Wallet-Refill-byPG</span>
                </a>
              </li>
                 @endif
               <!--<li class="sidebar-item">
                <a class="sidebar-link" href="/transactions/Transfer" aria-expanded="false">
                  <span class="side-icons">
                    <i class="bi bi-receipt-cutoff"></i>
                  </span>
                  <span class="hide-menu">  AEPS Transfer</span>
                </a>
              </li>-->
               
              <!-- <li class="sidebar-item">
                <a class="sidebar-link" href="/transactions/uti-coupan" aria-expanded="false">
                  <span class="side-icons">
                    <i class="bi bi-credit-card-2-front"></i>
                  </span>
                  <span class="hide-menu">Uti Coupon</span>
                </a>
              </li>-->
               <li class="sidebar-item">
                <a class="sidebar-link" href="/transactions/wallet-credit" aria-expanded="false">
                  <span class="side-icons">
                    <i class="fa-solid fa-wallet"></i>
                  </span>
                  <span class="hide-menu">Wallet-credit</span>
                </a>
              </li>
               <li class="sidebar-item">
                <a class="sidebar-link" href="/transactions/wallet-debit" aria-expanded="false">
                  <span class="side-icons">
                    <i class="fa-solid fa-wallet"></i>
                  </span>
                  <span class="hide-menu">Wallet-debit</span>
                </a>
              </li>
              <li class="sidebar-item">
                <a class="sidebar-link" href="/transactions/wallet" aria-expanded="false">
                  <span class="side-icons">
                    <i class="fa-solid fa-wallet"></i>
                  </span>
                  <span class="hide-menu">Wallet</span>
                </a>
              </li>
             <!-- <li class="sidebar-item">
                <a class="sidebar-link" href="/transactions/wallet-to-wallet" aria-expanded="false">
                  <span class="side-icons">
                    <i class="fa-solid fa-wallet"></i>
                  </span>
                  <span class="hide-menu">Wallet To Wallet</span>
                </a>
              </li>-->
              
             </ul>
             
             
             
            <!--<div class="unlimited-access hide-menu bg-light-primary position-relative my-7 rounded">-->
            <!--  <div class="d-flex">-->
            <!--    <div class="unlimited-access-title">-->
            <!--      <h6 class="fw-semibold fs-4 mb-6 text-dark w-85">Unlimited Access</h6>-->
            <!--      <button class="btn btn-primary fs-2 fw-semibold lh-sm">Signup</button>-->
            <!--    </div>-->
            <!--    <div class="unlimited-access-img">-->
            <!--      <img src="{{url('assets')}}/dist/images/backgrounds/rocket.png" alt="" class="img-fluid">-->
            <!--    </div>-->
            <!--  </div>-->
            <!--</div>-->
          </nav>
          <div class="fixed-profile p-3 bg-light-secondary rounded sidebar-ad mt-3">
            <div class="hstack gap-3">
              <div class="john-img">
                <img src="{{url('assets')}}/dist/images/profile/user-1.jpg" class="rounded-circle" width="40" height="40" alt="">
              </div>
              <div class="john-title">
                <h6 class="mb-0 fs-4 fw-semibold">Mathew</h6>
                <span class="fs-2 text-dark">Designer</span>
              </div>
              <button class="border-0 bg-transparent text-primary ms-auto" tabindex="0" type="button" aria-label="logout" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="logout">
                <i class="ti ti-power fs-6"></i>
              </button>
            </div>
          </div>  
          <!-- End Sidebar navigation -->
        </div>
        <!-- End Sidebar scroll-->
      </aside>
      <!-- --------------------------------------------------- -->
      <!-- Main Wrapper -->
      <!-- --------------------------------------------------- -->
      <div class="body-wrapper">
        <!-- --------------------------------------------------- -->
        <!-- Header Start -->
        <!-- --------------------------------------------------- -->
        <header class="app-header"> 
          <nav class="navbar navbar-expand-lg navbar-light navbar-3div">
            <!-- LEFT: LOGO SECTION -->
            <!-- <div class="navbar-logo-section d-none d-lg-flex align-items-center justify-content-center border border-danger">
              <img src="{{$logo}}" class="dark-logo border border-danger bg-danger " width="100" alt="" />
              <img src="{{$logo}}" class="light-logo border border-success"  width="80" alt="" />
            </div> -->
            <div class="navbar-logo-section d-none d-lg-flex align-items-center justify-content-center">
    <img src="{{$logo}}" class="dark-logo logo-img" alt="">
    <img src="{{$logo}}" class="light-logo logo-img" alt="">
</div>

            <!-- MOBILE TOGGLE & LOGO -->
            <div class="d-lg-none d-flex align-items-center gap-2 ">
              <li class="nav-item d-block d-lg-none">
                <a class="nav-link sidebartoggler nav-icon-hover ms-n3" id="headerCollapse" href="javascript:void(0)">
                  <i class="ti ti-menu-2"></i>
                </a>
              </li>
              <img src="{{$logo}}" class="dark-logo" width="80" alt="" />
              <img src="{{$logo}}" class="light-logo"  width="80" alt="" />
            </div>

            <!-- MIDDLE: SERVICE BUTTONS SECTION (Grid-based with col-3) -->
            <div class="navbar-services-section d-none d-lg-flex flex-grow-1 flex-wrap align-items-start">
              <!-- <div class="navbar-services-section d-flex flex-wrap align-items-start"> -->
              <!-- <div class="row w-100 gx-2"> -->
                <!-- Home Dropdown -->
                <div class="nav-item-wrapper">
                  <div class="nav-item dropdown w-100">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                      <span class="hide-menu">Home</span>
                    </a>
                    <ul class="dropdown-menu">
                      <li><a class="dropdown-item" href="{{route('home')}}"><span><i class="ti ti-aperture"></i></span><span class="hide-menu">Dashboard</span></a></li>
                      @if($userRole != 4)
                      <li><a class="dropdown-item" href="/addmember"><span><i class="fa-solid fa-user-plus"></i></span><span class="hide-menu">My Members</span></a></li>
                      @endif
                      <li class="dropdown-submenu position-relative">
                        <!-- <a class="dropdown-item dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"> -->
                          <a class="dropdown-item dropdown-toggle submenu-toggle" href="#">
                          <span><i class="fa-solid fa-wallet"></i></span>
                          <span class="hide-menu">Add Fund</span>
                        </a>
                        <ul class="dropdown-menu position-absolute start-100 top-0">
                          @if($user->wallet_refill == 1)
                          <li><a class="dropdown-item" href="/wRefill"><span><i class="ti ti-circle"></i></span><span class="hide-menu">Wallet Refill by PG</span></a></li>
                          @endif
                          <li><a class="dropdown-item" href="/addfund"><span><i class="ti ti-circle"></i></span><span class="hide-menu">Add Fund by Bank</span></a></li>
                          <li><a class="dropdown-item" href="/transactions/topup"><span><i class="ti ti-circle"></i></span><span class="hide-menu">Fund Status History</span></a></li>
                          @if($userRole != 4)
                          <li><a class="dropdown-item" href="/creditfund/credit"><span><i class="ti ti-circle"></i></span><span class="hide-menu">Fund Credit</span></a></li>
                          @endif
                          @if($user->wallettowallet == 1)
                          <li><a class="dropdown-item" href="{{route('walletTowallet')}}"><span><i class="fa-solid fa-wallet"></i></span><span class="hide-menu">Wallet to Wallet</span></a></li>
                          @endif
                        </ul>
                      </li>
                      <li><a class="dropdown-item" href="/commission-charges"><span><i class="fa-solid fa-gift"></i></span><span class="hide-menu">Commission Plan</span></a></li>
                      <li><a class="dropdown-item" href="{{route('raiseTicket')}}"><span><i class="fa fa-ticket"></i></span><span class="hide-menu">Support Ticket</span></a></li>
                    </ul>
                  </div>
                </div>

                <!-- Aeps -->
                @if($user->aeps == 1)
                <div class="nav-item-wrapper">
                  <div class="nav-item w-100">
                    <a class="nav-link" href="/aeps-new">
                      <span class="hide-menu ">Aeps</span>
                    </a>
                  </div>
                </div>
                @endif


                 <!-- Mobile Recharge -->
                @if( $user->recharge == 1)
                <div class="nav-item-wrapper">
                  <div class="nav-item w-100">
                    <a class="nav-link" href="/mobile-recharge">
                      <span class="hide-menu">Mobile / DTH Recharge </span>
                    </a>
                  </div>
                </div>
                @endif

                <!-- Bbps New -->
                @if( $user->bbps == 1)
                <div class="nav-item-wrapper">
                  <div class="nav-item w-100">
                    <a class="nav-link" href="{{route('bbps.index')}}">
                      <span class="hide-menu ">Bbps New</span>
                    </a>
                  </div>
                </div>
                @endif

                <!-- Credit Card Bill Pay -->
                @if( $user->credit_card == 1)
                <div class="nav-item-wrapper">
                  <div class="nav-item w-100">
                    <a class="nav-link" href="{{route('creditcardbillpay')}}">
                      <span class="hide-menu">Credit Card Bill Pay</span>
                    </a>
                  </div>
                </div>
                @endif

                <!-- New Aeps -->
                @if( $user->eko_aeps == 1)
                <div class="nav-item-wrapper">
                  <div class="nav-item w-100">
                    <a class="nav-link" href="{{route('ekaeps')}}">
                      <span class="hide-menu">New Aeps</span>
                    </a>
                  </div>
                </div>
                @endif

                <!-- Kyc Wallet -->
                @if( $user->kyc_xpress == 1)
                <div class="nav-item-wrapper">
                  <div class="nav-item w-100">
                    <a class="nav-link" href="{{route('kycwallet')}}">
                      <span class="hide-menu">Kyc Wallet</span>
                    </a>
                  </div>
                </div>
                @endif

                <!-- XPress Transfer -->
                @if( $user->xpress == 1)
                <div class="nav-item-wrapper">
                  <div class="nav-item w-100">
                    <a class="nav-link" href="/payout-mobile">
                      <span class="hide-menu">XPress Transfer</span>
                    </a>
                  </div>
                </div>
                @endif

                <!-- Adv Express Transfer -->
                @if( $user->adv_xpress == 1)
                <div class="nav-item-wrapper">
                  <div class="nav-item w-100">
                    <a class="nav-link" href="/adv-express-transfer">
                      <span class="hide-menu ">Adv Express Transfer</span>
                    </a>
                  </div>
                </div>
                @endif

                <!-- Electricity Bill -->
                @if( $user->offline_electricity == 1)
                <div class="nav-item-wrapper">
                  <div class="nav-item w-100">
                    <a class="nav-link" href="/electricitybill">
                      <span class="hide-menu">Electricity Bill</span>
                    </a>
                  </div>
                </div>
                @endif

                <!-- Money Transfer -->
                @if( $user->dmt == 1)
                <div class="nav-item-wrapper">
                  <div class="nav-item w-100">
                    <a class="nav-link" href="/p-money-transfer">
                      <span class="hide-menu">Money Transfer</span>
                    </a>
                  </div>
                </div>
                @endif

                <!-- Quick Transfer -->
                @if( $user->qtransfer == 1)
                <div class="nav-item-wrapper">
                  <div class="nav-item w-100">
                    <a class="nav-link" href="/quick-transfer">
                      <span class="hide-menu">Quick Transfer</span>
                    </a>
                  </div>
                </div>
                @endif

                <!-- Move To Bank -->
                @if( $user->payout == 1)
                <div class="nav-item-wrapper">
                  <div class="nav-item w-100">
                    <a class="nav-link" href="/payout">
                      <span class="hide-menu">Move To Bank</span>
                    </a>
                  </div>
                </div>
                @endif

                <!-- M-T-B -->
                @if( $user->mtb == 1)
                <div class="nav-item-wrapper">
                  <div class="nav-item w-100">
                    <a class="nav-link" href="/move-to-bank">
                      <span class="hide-menu">M-T-B</span>
                    </a>
                  </div>
                </div>
                @endif

                <!-- PPI Wallet -->
                @if( $user->ppi == 1)
                <div class="nav-item-wrapper">
                  <div class="nav-item w-100">
                    <a class="nav-link" href="{{route('ppiwallet')}}">
                      <span class="hide-menu">PPI Wallet</span>
                    </a>
                  </div>
                </div>
                @endif

                <!-- PPI Refund -->
                @if( $user->ppi == 1)
                <div class="nav-item-wrapper">
                  <div class="nav-item w-100">
                    <a class="nav-link" href="{{route('user.ppiwallet')}}">
                      <span class="hide-menu">PPI Refund</span>
                    </a>
                  </div>
                </div>
                @endif

               

                <!-- Transaction History Dropdown -->
                <div class="nav-item-wrapper">
                  <div class="nav-item dropdown w-100 ">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                      Transaction History
                    </a>
                    <ul class="dropdown-menu">
                      @if($user->aeps == 1)
                      <li><a class="dropdown-item" href="/transactions/aeps"><span class="side-icons"><i class="fa-solid fa-fingerprint"></i></span><span class="hide-menu">Aeps</span></a></li>
                      @endif
                      @if($user->dmt == 1)
                      <li><a class="dropdown-item" href="/transactions/money-transfer"><span class="side-icons"><i class="fa-solid fa-arrow-right-arrow-left"></i></span><span class="hide-menu">Money Transfer</span></a></li>
                      @endif
                      @if($user->qtransfer == 1)
                      <li><a class="dropdown-item" href="/transactions/qtransfer"><span class="side-icons"><i class="bi bi-bank2"></i></span><span class="hide-menu">Qtransfer</span></a></li>
                      @endif
                      @if($user->mtb == 1)
                      <li><a class="dropdown-item" href="/transactions/MTB"><span class="side-icons"><i class="bi bi-currency-rupee"></i></span><span class="hide-menu">MTB</span></a></li>
                      @endif
                      @if($user->adv_xpress == 1)
                      <li><a class="dropdown-item" href="/transactions/advexpress"><span class="side-icons"><i class="bi bi-currency-rupee"></i></span><span class="hide-menu">Adv Express Transfer History</span></a></li>
                      @endif
                      @if($user->credit_card == 1)
                      <li><a class="dropdown-item" href="/transactions/creditcard"><span class="side-icons"><i class="bi bi-currency-rupee"></i></span><span class="hide-menu">Credit Card History</span></a></li>
                      @endif
                      @if($user->offline_electricity == 1)
                      <li><a class="dropdown-item" href="/transactions/electricity"><span class="side-icons"><i class="bi bi-currency-rupee"></i></span><span class="hide-menu">Electricity Bill History</span></a></li>
                      @endif
                      @if($user->ppi == 1)
                      <li><a class="dropdown-item" href="/transactions/ppi"><span class="side-icons"><i class="bi bi-currency-rupee"></i></span><span class="hide-menu">PPI-Wallet</span></a></li>
                      @endif
                      @if($user->kyc_xpress == 1)
                      <li><a class="dropdown-item" href="/transactions/sreport"><span class="side-icons"><i class="bi bi-currency-rupee"></i></span><span class="hide-menu">Kyc Wallet</span></a></li>
                      @endif
                      @if($user->recharge == 1)
                      <li><a class="dropdown-item" href="/transactions/recharge"><span class="side-icons"><i class="fa-solid fa-mobile-button"></i></span><span class="hide-menu">Recharge</span></a></li>
                      @endif
                      @if($user->bbps == 1)
                      <li><a class="dropdown-item" href="/transactions/bbps"><span class="side-icons"><i class="bi bi-receipt-cutoff"></i></span><span class="hide-menu">Bbps</span></a></li>
                      @endif
                      @if($user->wallet_refill == 1)
                      <li><a class="dropdown-item" href="/transactions/Wallet-Refill-byPG"><span class="side-icons"><i class="bi bi-receipt-cutoff"></i></span><span class="hide-menu">Wallet-Refill-byPG</span></a></li>
                      @endif
                      <li><a class="dropdown-item" href="/transactions/wallet-credit"><span class="side-icons"><i class="fa-solid fa-wallet"></i></span><span class="hide-menu">Wallet-credit</span></a></li>
                      <li><a class="dropdown-item" href="/transactions/wallet-debit"><span class="side-icons"><i class="fa-solid fa-wallet"></i></span><span class="hide-menu">Wallet-debit</span></a></li>
                      <li><a class="dropdown-item" href="/transactions/wallet"><span class="side-icons"><i class="fa-solid fa-wallet"></i></span><span class="hide-menu">Wallet</span></a></li>
                    </ul>
                  </div>
                </div>
              <!-- </div> -->
            </div>

            <!-- MOBILE MENU TOGGLE -->
            <button class="navbar-toggler p-0 border-0 d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
              <span class="p-2">
                <i class="ti ti-dots fs-7"></i>
              </span>
            </button>
            <div class="collapse navbar-collapse justify-content-end d-lg-none" id="navbarNav">
              <div class="d-flex align-items-center justify-content-between me-2">
                <a href="javascript:void(0)" class="nav-link d-flex d-lg-none align-items-center justify-content-center" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobilenavbar" aria-controls="offcanvasWithBothOptions">
                </a>
                <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-center">
                  <li class="nav-item dropdown d-flex align-items-center preheader-wallet shadow-lg">
                    <i class="fa-solid fa-wallet"></i>
                    <p class="m-0 ms-2">Rs. {{ number_format((float) $walletBalance, 2) }}</p>
                  </li>
                  
                  <li class="nav-item dropdown">
                    <a class="nav-link pe-0" href="javascript:void(0)" id="drop1" data-bs-toggle="dropdown" aria-expanded="false">
                      <div class="d-flex align-items-center">
                        <div class="user-profile-img">
                          <img src="{{$profileImage}}" class="rounded-circle" width="35" height="35" alt="" />
                        </div>
                      </div>
                    </a>
                    <div class="dropdown-menu content-dd dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop1">
                      <div class="profile-dropdown position-relative" data-simplebar>
                        <div class="py-3 px-7 pb-0">
                          <h5 class="mb-0 fs-5 fw-semibold">User Profile</h5>
                        </div>
                        <div class="d-flex align-items-center py-9 mx-7 border-bottom">
                          <img src="{{$profileImage}}" class="rounded-circle" width="80" height="80" alt="" />
                          <div class="ms-3">
                            <h5 class="mb-1 fs-3">{{ucfirst($customerName)}}</h5>
                            <span class="mb-1 d-block text-dark">{{$customerRole}}</span>
                            <p class="mb-0 d-flex text-dark align-items-center gap-2">
                              <i class="ti ti-mail fs-4"></i> {{$customerEmail}}
                            </p>
                          </div>
                        </div>
                        <div class="message-body">
                          <a href="{{route('userProfileSettings')}}" class="py-8 px-7 mt-8 d-flex align-items-center">
                            <span class="d-flex align-items-center justify-content-center bg-light rounded-1 p-6">
                              <img src="https://demos.adminmart.com/premium/bootstrap/modernize-bootstrap/package/dist/images/svgs/icon-account.svg" alt="" width="24" height="24">
                            </span>
                            <div class="w-75 d-inline-block v-middle ps-3">
                              <h6 class="mb-1 bg-hover-primary fw-semibold"> My Profile </h6>
                              <span class="d-block text-dark">Account Settings</span>
                            </div>
                          </a>
                        </div>
                        <div class="d-grid py-4 px-7 pt-8">
                          <a href="/user-logout" class="btn btn-outline-primary">Log Out</a>
                        </div>
                      </div>
                    </div>
                  </li>
                </ul>
              </div>
            </div>
          </nav>
        </header>
        <!-- --------------------------------------------------- -->
        <!-- Header End -->
        <!-- --------------------------------------------------- -->

@if(session('success') || session('error'))
    <div class="modal fade" id="messageModal" tabindex="-1" aria-labelledby="messageModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                      <h5 class="modal-title" id="messageModalLabel">
                        @if(session('success'))
                            Success
                        @else
                            Failed
                        @endif
                    </h5>
                    
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @if(session('success'))
                       <h5 class="text-success">  {{ session('success') }}</h5>
                    @endif

                    @if(session('error'))
                      <h5 class="text-danger">  {{ session('error') }}</h5>
                          
                     
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var myModal = new bootstrap.Modal(document.getElementById('messageModal'), {
                keyboard: false
            });
            myModal.show();
        });
    </script>
@endif


<script>
    function toggleDropdown(event) {
        event.stopPropagation();

        const dropdown = document.getElementById('walletInput');
        if (dropdown) {
            if (dropdown.style.display === 'none' || dropdown.style.display === '') {
                dropdown.style.display = 'block';
            } else {
                dropdown.style.display = 'none';
            }
        }
    }

    // Close the dropdown when clicking outside
    document.addEventListener('click', () => {
        const dropdown = document.getElementById('walletInput');
        if (dropdown) {
            dropdown.style.display = 'none';
        }
    });
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    document.querySelectorAll('.dropdown-submenu > a').forEach(function (element) {
        element.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();

            let submenu = this.nextElementSibling;

            // Close other open submenus
            document.querySelectorAll('.dropdown-submenu .dropdown-menu').forEach(function (el) {
                if (el !== submenu) el.classList.remove('show');
            });

            // Toggle current submenu
            submenu.classList.toggle('show');
        });
    });

    // Close all on outside click
    document.addEventListener('click', function () {
        document.querySelectorAll('.dropdown-submenu .dropdown-menu')
            .forEach(el => el.classList.remove('show'));
    });

});
</script>        