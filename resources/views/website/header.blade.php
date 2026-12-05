<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="description" content="Paydotin HTML Template">
  <meta name="keywords" content="Paydotin HTML Template">
  <meta name="robots" content="INDEX,FOLLOW">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Title -->
  <link rel="icon" title="Favicon" sizes="16x16" type="image/png" href="webassets/images/favicon.png">
  <title>Clickpe - B2B Services Provider</title>
  <!-- slider -->
  <link rel="stylesheet" href="newassets/css/swiper-bundle.min.css">
  <!-- magnfic popup -->
  <link rel="stylesheet" href="newassets/css/magnific-popup.css">
  <!-- aos animation -->
  <link rel="stylesheet" href="newassets/css/aos-animation.css">
  <!-- Bootstrap -->
  <link rel="stylesheet" href="newassets/css/bootstrap.min.css">
  <!-- Main css -->
  <link rel="stylesheet" href="newassets/css/main.css">

  <style>
    .bg-base-two-600 {
      background-color: #18324e !important;
    }

/*==================================================
                TOP HEADER
==================================================*/
/* .bg-warning-500{
    background:linear-gradient(90deg,#0b0a66,#1b1595);
    padding:10px 0 !important;
    border-bottom:1px solid rgba(255,255,255,.08);
} */

.bg-warning-500 .text-white{
    color:#fff !important;
    font-size:14px;
    font-weight:500;
}

/*==================================================
                MAIN HEADER
==================================================*/
.header{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    z-index:9999;
    background:transparent !important;
    box-shadow:none !important;
    padding:14px 0;
    transition:.35s ease;
}

/*==================================================
           ROUNDED CONTAINER
==================================================*/
.header .container{
    position:relative;
    overflow:hidden;

    max-width:1640px;

    background:linear-gradient(
        135deg,
        #010557 0%,
        #242c9f 45%,
        #575fbb 100%
    );

    border-radius:22px;

    /* padding:14px 28px; */

    box-shadow:
    0 18px 40px rgba(9,15,80,.35),
    inset 0 1px rgba(255,255,255,.25);

    transition:.35s;
}

/* Glass Effect */
.header .container:before{
    content:"";
    position:absolute;
    inset:0;

    background:linear-gradient(
        135deg,
        rgba(255,255,255,.12),
        rgba(255,255,255,.02)
    );

    pointer-events:none;
}

/* Upper Light Strip */
.header .container:after{
    content:"";
    position:absolute;
    left:0;
    top:0;

    width:100%;
    height:48%;

    background:rgba(255,255,255,.06);

    pointer-events:none;
}

/*==================================================
                    LOGO
==================================================*/
.logo img{

    height:60px;

    background:#fff;

    border-radius:16px;

    padding:6px 12px;

    box-shadow:
    0 5px 15px rgba(0,0,0,.10);
}

/*==================================================
                  NAVIGATION
==================================================*/
.nav-menu{

    gap:34px;
}

.nav-menu__link{

    color:#fff !important;

    font-size:17px;

    font-weight:700;

    letter-spacing:.3px;

    position:relative;

    transition:.3s;
}

.nav-menu__link:after{

    content:"";

    position:absolute;

    left:0;

    bottom:8px;

    width:0;

    height:2px;

    background:#fff;

    transition:.3s;
}

.nav-menu__link:hover{

    color:#fff !important;

    transform:translateY(-1px);
}

.nav-menu__link:hover:after{

    width:100%;
}

/*==================================================
                  LOGIN BUTTON
==================================================*/
.header-three-item-link{

    background:#fff !important;

    color:#363cb5 !important;

    border:none !important;

    border-radius:12px;

    padding:11px 26px !important;

    font-size:15px;

    font-weight:700;

    transition:.3s;
}

/* .header-three-item-link:hover{

    transform:translateY(-2px);

    box-shadow:0 12px 25px rgba(0,0,0,.18);

    color:#1d2085 !important;
} */

/*==================================================
                MOBILE BUTTON
==================================================*/
.toggle-mobileMenu{

    color:#fff !important;

    font-size:34px;

    transition:.3s;
}

.toggle-mobileMenu:hover{

    transform:rotate(90deg);
}

/*==================================================
                MOBILE MENU
==================================================*/
.mobile-menu{

    background:linear-gradient(
        180deg,
        #1a1687,
        #3227a4
    ) !important;
}

.mobile-menu .nav-menu__link{

    color:#fff !important;

    border-bottom:1px solid rgba(255,255,255,.08);
}

/*==================================================
              STICKY HEADER
==================================================*/
.header.sticky{

    padding:10px 0;
}

.header.sticky .container{

    background:linear-gradient(
        135deg,
        #6f75d5,
        #7c82dc,
        #8d95e5
    );

    box-shadow:
    0 20px 45px rgba(0,0,0,.28);
}

/*==================================================
              DROPDOWN
==================================================*/
.nav-menu .dropdown-menu{

    border:none;

    border-radius:16px;

    overflow:hidden;

    box-shadow:
    0 20px 40px rgba(0,0,0,.15);
}

/*==================================================
            ACTIVE MENU
==================================================*/
.activePage .nav-menu__link{

    color:#fff !important;
}

.activePage .nav-menu__link:after{

    width:100%;
}

/*==================================================
          RESPONSIVE
==================================================*/
@media(max-width:1200px){

.header .container{

padding:12px 22px;

border-radius:24px;

}
}

@media(max-width:992px){

.header{

padding:10px 0;

}

.header .container{

padding:10px 16px;

border-radius:18px;

}

.logo img{

height:48px;

padding:5px 10px;

}

.toggle-mobileMenu{

font-size:30px;

}

.bg-warning-500{

display:none;

}
}

@media(max-width:576px){

.header{

padding:8px 0;

}

.header .container{

padding:8px 14px;

border-radius:14px;

margin:0 10px;

}

.logo img{

height:42px;

}

.toggle-mobileMenu{

font-size:28px;

}
}

/*==================================================
        BODY SPACE FOR FIXED HEADER
==================================================*/
body{

padding-top:120px;
}
  </style>
</head>

<body class="position-relative">

  <!--==================== Preloader Start ====================-->
  <div class="preloder">
    <div class="position-relative tw-w-76-px tw-h-76-px d-flex justify-content-center align-items-center"> <img
        src="newassets/images/icon/preloder-img1.png" alt="Img" class="tw-w-8">
      <div class="preloder__exchange__img w-100 h-100"> <img src="newassets/images/icon/preloder-img2.png" alt="Img"
          class="w-100 h-100 animation-rotation"> </div>
    </div>
  </div>
  <!--==================== Preloader End ====================-->

  <!--==================== Overlay Start ====================-->
  <div class="overlay"></div>
  <!--==================== Overlay End ====================-->
  <!-- ========================== Settings Panel start ==================================== -->

  <!-- ========================== Settings Panel end ==================================== -->

  <!--==================== Sidebar Overlay End ====================-->
  <div class="side-overlay"></div>
  <!--==================== Sidebar Overlay End ====================-->

  <!-- Custom Toast Message start -->
  <div id="toast-container"></div>
  <!-- Custom Toast Message End -->

  <!-- ==================== Scroll to Top End Here ==================== -->
  <div class="progress-wrap cursor-big"> <svg class="progress-circle svg-content" width="100%" height="100%"
      viewBox="-1 -1 102 102">
      <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
    </svg> </div>
  <!-- ==================== Scroll to Top End Here ==================== -->

  <!-- Custom Cursor Start -->
  <div class="cursor"></div>
  <span class="dot"></span>
  <!-- Custom Cursor End -->

  <!-- ==================== Mobile Menu Start Here ==================== -->
  <div
    class="mobile-menu d-lg-none d-block scroll-sm position-fixed bg-base-two-600 tw-w-300-px tw-h-screen overflow-y-auto tw-p-6 tw-z-999 tw--translate-x-full tw-pb-68 ">
    <button type="button"
      class="close-button position-absolute tw-end-0 top-0 tw-me-2 tw-mt-2 tw-w-605 tw-h-605 rounded-circle d-flex justify-content-center align-items-center text-white bg-neutral-200 hover-bg-neutral-900 hover-text-white">
      <i class="ph ph-x"></i> </button>
    <div class="mobile-menu__inner"> <a href="/" class="logo"> <img src="webassets/images/logo(2) - Copy.jpg" alt=""
          style="margin-bottom: 20px;background-color: #fdfdfd;padding: 6px;border-radius: 15px;"> </a>
      <div class="mobile-menu__menu">
        <!-- Nav menu Start -->
        <ul class="nav-menu d-lg-flex align-items-center nav-menu--mobile d-block tw-mt-8">
          <li class="nav-menu__item  position-relative activePage"><a href="/"
              class="nav-menu__link tw-pe-5 text-white tw-py-9 fw-semibold w-100">HOME</a></li>
          <li class="nav-menu__item  position-relative"><a href="{{route('about')}}"
              class="nav-menu__link text-heading tw-py-9 fw-semibold w-100 text-white">ABOUT US</a></li>
          <li class="nav-menu__item  position-relative"><a href="{{route('service')}}"
              class="nav-menu__link text-heading tw-py-9 fw-semibold w-100 text-white">SERVICE</a></li>
          <li class="nav-menu__item  position-relative"><a href="{{route('contact')}}"
              class="nav-menu__link text-heading tw-py-9 fw-semibold w-100 text-white">CONTACT</a></li>

        </ul>
        <!-- Nav menu End  -->

      </div>
    </div>
  </div>
  <!-- ==================== Mobile Menu End Here ==================== -->

  <!-- ============ Top Header Section Start ================== -->
  <!-- <div class="bg-warning-500 py-3 z-1 " style="background-color:#2AB0E3 !important">
    <div class="container max-w-1640">
      <div class="d-flex align-items-center tw-gap-3 justify-content-between flex-wrap"> -->
        <!-- <div class="d-md-block d-none">
          <div class="d-flex align-items-center tw-gap-6 flex-wrap ">
            <div class="d-flex align-items-center gap-2 flex-wrap"> <span class="tw-text-xl text-white fw-medium"> <i
                  class="ph-bold ph-headset"></i> </span> <span class="text-white fw-semibold tw-text-lg">24/7 hours
                support</span> </div>
          </div>
        </div> -->
        <!-- <div class="top-header-item d-flex align-items-center tw-gap-15 flex-wrap"> -->
          <?php /*?>
          <div>
            <ul class="d-flex align-items-center tw-gap-5 flex-wrap">
              <li>
                <a href="https://twitter-cl.vercel.app/login" class="tw-text-xl text-dark-600">
                  <i class="ph-fill ph-twitter-logo"></i>
                </a>
              </li>
              <li>
                <a href="https://www.facebook.com/" class="tw-text-xl text-dark-600">
                  <i class="ph-bold ph-facebook-logo"></i>
                </a>
              </li>
              <li>
                <a href="https://www.linkedin.com/login" class="tw-text-xl text-dark-600">
                  <i class="ph-bold ph-linkedin-logo"></i>
                </a>
              </li>
              <li>
                <a href="https://www.behance.net/" class="tw-text-xl text-dark-600">
                  <i class="ph-bold ph-behance-logo"></i>
                </a>
              </li>
            </ul>
          </div><?php */?>
          <!-- <div>
            <div class="d-flex align-items-center gap-2 flex-wrap"> <span
                class="tw-text-xl text-white fw-medium d-flex"> <i class="ph-bold ph-envelope-simple"></i> </span> <span
                class="text-white fw-semibold">Clickpay@Gmail.com</span> </div>
          </div> -->
        <!-- </div> -->
      <!-- </div>
    </div>
  </div> -->
  <!-- ============ Top Header Section End ================== -->

  <!-- ==================== Header Start Here (WEB)==================== -->
  <!--<header class="header transition-all header-three position-absolute tw-mt-15 tw-start-0 w-100 tw-z-9">-->
  <!-- <header class="header transition-all header-three position-fixed top-0 start-0 w-100 tw-z-9 bg-white shadow-sm"> -->
    <header class="header header-three">

    <div class="container  max-w-1640">
      <nav class="d-flex align-items-center justify-content-between">
        <!-- Logo Start -->
        <div class="logo"> 
          <a href="/" class="logo">
           <!-- <img src="app/public/images/logo3.jpg" alt="" class="tw-h-10"> -->
            <img src="{{ $logo }}" alt="logo-large" class="logo-lg logo-light">
                  

              

           </a>
        </div>
        <!-- Logo End  -->

        <!-- Menu Start  -->
        <div class="header-menu d-lg-block d-none">
          <!-- Nav menu Start (web)-->
          <ul class="nav-menu d-lg-flex align-items-center tw-gap-6">
            <li class="nav-menu__item"><a href="/"
                class="nav-menu__link text-heading tw-py-9 fw-semibold w-100 text-dark-600">HOME</a></li>
            <li class="nav-menu__item"><a href="{{route('about')}}"
                class="nav-menu__link text-heading tw-py-9 fw-semibold w-100 text-dark-600">ABOUT US</a></li>
            <li class="nav-menu__item"><a href="{{route('service')}}"
                class="nav-menu__link text-heading tw-py-9 fw-semibold w-100 text-dark-600">SERVICE</a></li>
            <li class="nav-menu__item"><a href="{{route('contact')}}"
                class="nav-menu__link text-heading tw-py-9 fw-semibold w-100 text-dark-600">CONTACT</a></li>

            <!--  <li class="nav-menu__item">
        <a href="contact-us-other.html" class="nav-menu__link text-heading tw-py-9 fw-semibold w-100 text-dark-600">CONTACT</a>
    </li>-->
          </ul>
          <!-- Nav menu End  -->

        </div>
        <!-- Menu End  -->

        <!-- Header Right start -->
        <div class="d-flex align-items-center tw-gap-3">
          <div class="d-sm-block d-none">
            <div class="d-flex align-items-center tw-gap-605 flex-wrap ">
              <?php /*?><a href="/login"
                class="text-dark-600 fw-semibold tw-text-lg hover-text hover-text-main-600 tw-duration-500">LOGIN</a><?php */?>
              <div class="position-relative z-1"> <a href="/login"
                  class="header-three-item-link text-white fw-semibold tw-text-lg tw-px-4 tw-py-2 bg-main-600 border-two-px-solid rounded-2 text-dark-600 ">LOGIN</a>
              </div>
            </div>
          </div>
          <button type="button" class="toggle-mobileMenu leading-none d-lg-none ms-3 text-dark-600 tw-text-9"> <i
              class="ph ph-list"></i> </button>
        </div>
        <!-- Header Right End  -->
      </nav>
    </div>
  </header>
  <!-- ==================== Header End Here ==================== -->

  <!-- ==================== Banner Three Section Start ================== -->