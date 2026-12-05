@include('website.header')
<style>
/* *{
    outline:1px solid red;
} */
  .carousel-item img {
    width: 100%;
    /* Full width */
    height: 250px;
    /* Adjust height */
    object-fit: cover;
    /* Ensures images don't get stretched */
  }

  .product-card {
    border-radius: 18px;
    transition: .3s;
    overflow: hidden;
  }

  .product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, .18) !important;
  }

  .product-card img {
    transition: .3s;
  }

  .product-card:hover img {
    transform: scale(1.08);
  }

  .product-card .btn {
    font-weight: 600;
  }

  /* ================= WHY CHOOSE ================= */

  .why-section {
    background: #f7fbff;
    position: relative;
  }

  /* .why-section:before {
    content: "";
    position: absolute;
    top: -120px;
    right: -120px;
    width: 300px;
    height: 300px;
    background: #0d6efd10;
    border-radius: 50%;
  } */

  .why-image {
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 20px 45px rgba(0, 0, 0, .12);
  }

  .why-image img {
    width: 100%;
    height: 620px;
    object-fit: cover;
  }

 
  .section-badge {
    display: inline-block;
    background: #eaf4ff;
    color: #0d6efd;
    padding: 8px 18px;
    border-radius: 30px;
    font-weight: 600;
    margin-bottom: 15px;
  }

  .why-heading {
    font-size: 44px;
    font-weight: 700;
  }

  .why-desc {
    color: #666;
    line-height: 30px;
  }

  @media(max-width:991px) {

    .why-heading {
      font-size: 32px;
    }

    .why-image img {
      height: 320px;
      margin-bottom: 30px;
    }

    .payment-solutions__button {
      display: none;
    }

    .payment-solutions__content {
      width: 100% !important;
      max-width: 100% !important;
      margin-bottom: 20px;
      padding: 25px !important;
    }

    .one-platform__title {
      display: block !important;
    }

  }

  /*==================================================
        PREMIUM OUR SERVICES SECTION
==================================================*/

  .our-services-three {
    background: linear-gradient(180deg, #f8fbff 0%, #eef7ff 100%);
    padding: 100px 0;
    position: relative;
  }

  .our-services-three::before {
    content: '';
    position: absolute;
    width: 350px;
    height: 350px;
    border-radius: 50%;
    background: #0d6efd15;
    left: -120px;
    top: -80px;
    filter: blur(40px);
  }

  .our-services-three::after {
    content: '';
    position: absolute;
    width: 320px;
    height: 320px;
    border-radius: 50%;
    background: #00d4ff18;
    right: -100px;
    bottom: -120px;
    filter: blur(40px);
  }


  /*==========================
TOP SECTION
==========================*/

  .services-top {
    margin-bottom: 70px;
  }

  .section-badge {
    display: inline-block;
    padding: 8px 22px;
    border-radius: 50px;
    background: #e9f3ff;
    color: #0d6efd;
    font-size: 14px;
    font-weight: 700;
    letter-spacing: 1px;
    margin-bottom: 20px;
  }

  .services-title {
    font-size: 48px;
    font-weight: 800;
    color: #132238;
    line-height: 1.2;
    margin-bottom: 20px;
  }

  .services-desc {
    font-size: 17px;
    color: #666;
    line-height: 30px;
    margin-bottom: 35px;
  }

  .services-btn {
    background: linear-gradient(135deg, #0d6efd, #00c6ff);
    color: #fff;
    padding: 14px 34px;
    border-radius: 50px;
    font-weight: 700;
    transition: .35s;
    box-shadow: 0 10px 25px rgba(13, 110, 253, .25);
  }

  .services-btn:hover {
    color: #fff;
    transform: translateY(-3px);
    box-shadow: 0 15px 35px rgba(13, 110, 253, .35);
  }


  /*==========================
STAT CARDS
==========================*/

  .stat-card {
    background: #fff;
    border-radius: 18px;
    padding: 30px 20px;
    text-align: center;
    transition: .35s;
    box-shadow: 0 10px 30px rgba(0, 0, 0, .05);
    height: 100%;
  }

  .stat-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, .12);
  }

  .stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 26px;
    margin: auto;
    margin-bottom: 18px;
  }

  .stat-card h3 {
    font-size: 28px;
    font-weight: 800;
    margin-bottom: 6px;
    color: #132238;
  }

  .stat-card span {
    color: #666;
    font-size: 14px;
  }


  /*==========================
SLIDER
==========================*/

  .services-wrapper {
    margin-top: 30px;
  }

  .service-box {
    background: #fff;
    border-radius: 22px;
    overflow: hidden;
    transition: .35s;
    box-shadow: 0 12px 30px rgba(0, 0, 0, .05);
    border: 1px solid #eef3f9;
    height: 100%;
  }

  .service-box:hover {
    transform: translateY(-10px);
    box-shadow: 0 22px 45px rgba(0, 0, 0, .12);
  }

  .service-box::before {
    content: "";
    display: block;
    height: 5px;
    width: 100%;
    background: linear-gradient(90deg, #0d6efd, #00d4ff, #00c851);
  }

  .service-icon {
    width: 70px;
    height: 70px;
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 30px;
    margin-bottom: 20px;
  }

  .blue {
    background: linear-gradient(135deg, #0d6efd, #42a5ff);
  }

  .green {
    background: linear-gradient(135deg, #00c851, #7be495);
  }

  .orange {
    background: linear-gradient(135deg, #ff9800, #ffcc80);
  }

  .purple {
    background: linear-gradient(135deg, #8e24aa, #ba68c8);
  }

  .cyan {
    background: linear-gradient(135deg, #00bcd4, #80deea);
  }

  .red {
    background: linear-gradient(135deg, #ff5252, #ff8a80);
  }

  .service-box h4 {
    font-size: 22px;
    font-weight: 700;
    color: #132238;
    margin-bottom: 12px;
  }

  .service-box p {
    color: #666;
    line-height: 28px;
  }

  .our-services-button{
    width:54px !important;
    height:54px !important;
    top:18px !important;
    right:18px !important;
    z-index:5;
}

  .service-box:hover .our-services-button {
    background: #0d6efd !important;
    color: #fff !important;
    transform: rotate(45deg);
  }

  .service-box:hover .service-icon {
    transform: scale(1.08) rotate(5deg);
  }


  /*==========================
BUTTON
==========================*/

  .our-services-three-link {
    border-radius: 50px !important;
    background: linear-gradient(135deg, #0d6efd, #00c6ff) !important;
    color: #fff !important;
    transition: .35s;
  }

  .our-services-three-link:hover {
    transform: translateY(-3px);
  }


  /*==========================
SWIPER
==========================*/

  .servics-slider {
    padding-bottom: 20px;
  }

  .swiper-slide {
    height: auto;
  }


  /*==========================
RESPONSIVE
==========================*/

  @media(max-width:991px) {

    .services-title {
      font-size: 34px;
      text-align: center;
    }

    .services-desc {
      text-align: center;
    }

    .services-btn {
      display: block;
      width: 230px;
      margin: auto;
    }

    .services-top {
      text-align: center;
    }

    .stat-card {
      padding: 20px 10px;
    }

    .stat-card h3 {
      font-size: 22px;
    }

    .service-box {
      margin-bottom: 15px;
    }

  }

  @media(max-width:576px) {

    .services-title {
      font-size: 28px;
    }

    .services-desc {
      font-size: 15px;
      line-height: 26px;
    }

    .section-badge {
      font-size: 12px;
    }

    .service-box h4 {
      font-size: 18px;
    }

    .service-box p {
      font-size: 14px;
      line-height: 24px;
    }

    .stat-icon {
      width: 50px;
      height: 50px;
      font-size: 22px;
    }

  }
  .service-box{
    position: relative;
    padding:30px;
    display:flex;
    flex-direction:column;
    justify-content:flex-start;
    min-height:320px;
}

.service-box .tw-px-8,
.service-box .tw-pb-10{
    padding:0 !important;
}

.service-box h4{
    margin-top:15px;
}

.service-box p{
    margin-bottom:0;
}

.service-icon{
    flex-shrink:0;
    transition:.35s;
}

.service-box:hover .service-icon{
    transform:scale(1.08);
}
</style>
<!-- </style> -->
<!-- ==================== Header End Here ==================== -->

@if(!empty($banners) && $banners->count())

  <div id="carouselExampleIndicators" class="carousel" data-bs-ride="carousel">

    {{-- === Indicators (dots) === --}}
    <div class="carousel-indicators">
      @foreach($banners as $key => $banner)
        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="{{ $key }}"
          class="{{ $key == 0 ? 'active' : '' }}" aria-current="{{ $key == 0 ? 'true' : 'false' }}"
          aria-label="Slide {{ $key + 1 }}">
        </button>
      @endforeach
    </div>

    {{-- === Carousel Images === --}}
    <div class="carousel-inner">
      @forelse($banners as $key => $banner)
        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
          <img src="{{ asset($banner->img) }}" class="d-block w-100" style="height: 600px; object-fit: cover;"
            alt="Banner {{ $key + 1 }}">
        </div>
      @empty
        {{-- Fallback (if no banners in DB) --}}
        <div class="carousel-item active">
          <img src="https://via.placeholder.com/1600x600?text=No+Banners+Available" class="d-block w-100"
            style="height: 600px; object-fit: cover;" alt="No banners">
        </div>
      @endforelse
    </div>

    {{-- === Controls === --}}
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>
@endif



<!-- ==================== Banner Three Section Start ================== -->
<!--<section class="pt-120 z-1 position-relative overflow-hidden" style="background-image: url(newassets/images/bg/banner-three-bg1.png);">-->
<!--  <div class="tw-mb-96px"> <img src="newassets/images/shape/banner-three-scroll-shape1.png" alt="Image" class="position-absolute tw-end-0 bottom-0 tw-me-15 tw-mb-182-px z-n1 d-xl-block d-none animation-Updowm__two"> <img src="newassets/images/shape/banner-three-circle-shape1.png" alt="Image" class="position-absolute z-n1 tw-end-23 tw-block-start-200-px  d-xl-block d-none animation-rotation__two">-->
<!--    <div class="d-xl-block d-none"> <a href="javascript:void(0)" class="tw-w-140px tw-h-140-px border-neutral-35-6px bg-neutral-40 rounded-circle d-flex align-items-center justify-content-center z-n1 position-absolute tw-end-0 bottom-0 tw-mb-214-px tw-me-290-px "> <span class="tw-w-80-px tw-h-80-px bg-base-two-600 rounded-circle tw-text-6 text-white d-flex align-items-center justify-content-center"> <i class="ph-fill ph-play"></i> </span> </a> </div>-->
<!--    <div class="container max-w-1640">-->
<!--      <div class="position-relative">-->
<!--        <div class="row flex-wrap gy-4">-->
<!--          <div class="col-xl-6">-->
<!--            <div class="max-w-667">-->
<!--              <div class="tw-mb-120-px position-relative">-->
<!--                <div>-->
<!--                  <div class="tw-mb-10">-->
<!--                    <div class="d-flex align-items-center gap-1 tw-mb-3" data-aos="fade-up" data-aos-duration="600"> <img src="newassets/images/icon/star-icon3.png" alt="star">-->
<!--                      <h5 class="fw-normal text-base-two-600 cursor-big">Banking Platform</h5>-->
<!--                    </div>-->
<!--                    <div class="position-relative" data-aos="fade-up" data-aos-duration="800">-->
<!--                      <h2 class="banner-item-title h1 text-dark-600 fw-normal tw-mb-3 tw-text-15 cursor-big">Revolutionize Your Banking with <span class="text-base-two-600">Next-Gen</span> Digital Solutions </h2>-->
<!--                      <img src="newassets/images/shape/banner-three-shape1.png" alt="Image" class="banner-shape-three-one position-absolute z-n1 tw-block-start-130-px tw-start-58 d-lg-block d-none"> </div>-->
<!--                    <P class="banner-item-text text-dark-500 fw-normal tw-text-xl line-clamp-2" data-aos="fade-up" data-aos-duration="1000">Transform your banking experience with our innovative, next-generation digital solutions that empower secure, smart financial transactions.</P>-->
<!--                  </div>-->
<!--                  <div class="d-flex align-items-center tw-gap-6 flex-wrap" data-aos="fade-up" data-aos-duration="1200">-->
<!--                    <div class="position-relative"> <a href="/contact" class="banner-three-item-link bg-main-600 text-dark-600 fw-semibold tw-text-lg tw-px-5 tw-py-3 border-two-px-solid rounded-3 hover-text-dark-600">GET STARTED</a> </div>-->
<!--                    <div class="position-relative"> <a href="/about" class="banner-three-item-2-link bg-warning-500 text-dark-600 fw-semibold tw-text-lg tw-px-5 tw-py-3 border-two-px-solid rounded-3 hover-text-dark-600">ABOUT US</a> </div>-->
<!--                  </div>-->
<!--                </div>-->
<!--                <img src="newassets/images/shape/banner-three-start-shape1.png" alt="Image" class="position-absolute bottom-0 tw-end-100-px tw-mb--30px z-n1 d-xl-block d-none animation-rotation__two"> <img src="newassets/images/shape/banne-three-arrow-shape1.png" alt="Image" class="position-absolute z-n1 tw-end--110-px tw-block-start--9 tw-rotate--7deg d-xl-block d-none animate-wobble__two"> </div>-->
<!--<div class="d-flex align-items-center tw-gap-12 tw-mb-15 flex-wrap">-->
<!--  <div class="d-flex align-items-center tw-gap-5 flex-wrap" data-aos="fade-up" data-aos-duration="1300"> <img src="newassets/images/thumbs/banner-three-img2.png" alt="Image">-->
<!--    <div class=""> <span class="fw-normal tw-text-lg text-dark-500 tw-mb-205 d-block">Award Winning Bank</span> <span class="fw-normal tw-text-lg text-dark-500 d-flex align-items-center"> <span class="fw-bold tw-text-2xl text-base-two-600">14M+</span> Active Clients </span> </div>-->
<!--  </div>-->
<!--  <div data-aos="fade-up" data-aos-duration="1400">-->
<!--    <div class="d-flex align-items-center tw-mb-2"> <img src="newassets/images/thumbs/banner-img4.png" alt="Image" class="tw-hover-z-2 tw-duration-400"> <img src="newassets/images/thumbs/banner-img3.png" alt="Image" class="margin-left--12px tw-hover-z-2 tw-duration-400"> <img src="newassets/images/thumbs/banner-img2.png" alt="Image" class="margin-left--12px tw-hover-z-2 tw-duration-400"> <img src="newassets/images/thumbs/banner-three-img3.png" alt="Image" class="margin-left--12px"> </div>-->
<!--    <span class="fw-normal tw-text-lg text-dark-500"> OVER 20.8k+ <span class="fw-semibold border-bottom-dark-500"> Reviews </span> </span> </div>-->
<!--</div>-->
<!--            </div>-->
<!--          </div>-->
<!--          <div class="col-xl-3 col-lg-6">-->
<!--            <div class="d-xl-block d-none text-end"> <img src="https://www.madhym.com/images/pagebanner/2_featured.jpg" alt="img" class="margin-top--40px" data-aos="zoom-in" data-aos-duration="1500"> </div>-->
<!--          </div>-->
<!--<div class="col-xl-3 col-lg-6">-->
<!--  <div class="banner-three-item margin-left-200px d-xl-block d-none">-->
<!--    <div class="max-w-185 tw-mb-12">-->
<!--      <h2 class="fw-normal h1 cursor-big tw-mb-1 counter">7M+</h2>-->
<!--      <span class="fw-normal tw-text-lg text-dark-500">Active users around-->
<!--      the India</span> </div>-->
<!--    <div class="max-w-185">-->
<!--      <h2 class="fw-normal h1 cursor-big tw-mb-1 counter">35+</h2>-->
<!--      <span class="fw-normal tw-text-lg text-dark-500">Total dolly transections</span> </div>-->
<!--  </div>-->
<!--</div>-->
<!--        </div>-->
<!--      </div>p-->
<!--    </div>-->

<!-- ================================= Marquee Section Start =============================== -->
<!--<div class="slider__marquee style2 bg-base-two-600 tw-py-8">-->
<!--  <div class="marquee_mode">-->
<!--    <div class="item tw-gap-10"> <img src="newassets/images/icon/banner-three-marque-icon1.png" alt="img">-->
<!--      <h3 class="fw-normal text-white hover-text-main-600 tw-duration-500"> Digital Banking</h3>-->
<!--    </div>-->
<!--    <div class="item tw-gap-10"> <img src="newassets/images/icon/banner-three-marque-icon1.png" alt="img">-->
<!--      <h3 class="fw-normal text-white hover-text-main-600 tw-duration-500">Instant Online Debit</h3>-->
<!--    </div>-->
<!--    <div class="item tw-gap-10"> <img src="newassets/images/icon/banner-three-marque-icon1.png" alt="img">-->
<!--      <h3 class="fw-normal text-white hover-text-main-600 tw-duration-500"> Cash Back & Perks</h3>-->
<!--    </div>-->
<!--    <div class="item tw-gap-10"> <img src="newassets/images/icon/banner-three-marque-icon1.png" alt="img">-->
<!--      <h3 class="fw-normal text-white hover-text-main-600 tw-duration-500">Instant Online Debit</h3>-->
<!--    </div>-->
<!--  </div>-->
<!--</div>-->
<!--  </div>-->
<!--</section>-->
<!-- ==================== Banner Three Section End ================== -->

<!-- =================== why choose us section start ======================= -->

<section class="why-section py-140">
  <div class="container">

    <div class="row align-items-center mb-5">

      <div class="col-lg-6">

        <span class="section-tag">
          ⭐ Why Choose Us
        </span>

        <h2 class="section-title mt-3">
          Why Choose
          <span>Paydotin</span>
        </h2>

        <p class="section-text mt-4">
          Paydotin is your trusted digital payment partner offering
          Recharge, BBPS, AEPS, DMT, Payout, PAN Services and many more.
          We focus on fast, secure and reliable financial solutions with
          highest uptime and best commissions.
        </p>

        <a href="/about" class="btn btn-primary btn-lg  mt-3">
          Explore More →
        </a>
      </div>
      <div class="col-lg-6 mt-4 mt-lg-0">

        <div class="why-image">

          <img
            src="https://5.imimg.com/data5/SELLER/Default/2025/8/534736728/JU/XF/MG/119975982/aadhaar-enabled-payment-services-500x500.png">

        </div>

      </div>

    </div>
    <div class="row g-4">
      <div class="col-md-6">
        <div class="feature-card">
          <div class="feature-icon">
            🛡️
          </div>
          <div>
            <h4>100% Secure Platform</h4>
            <p>
              Advanced security and encrypted transactions keep your
              business safe.
            </p>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="feature-card">
          <div class="feature-icon">
            ⚡
          </div>
          <div>
            <h4>Instant Services</h4>
            <p>
              Fast Recharge, BBPS, DMT and AEPS with real-time
              processing.
            </p>

          </div>

        </div>

      </div>
      <div class="col-md-6">
        <div class="feature-card">
          <div class="feature-icon">
            💰
          </div>
          <div>
            <h4>Best Commission</h4>
            <p>
              Higher earnings with transparent commission system and
              lowest service charges.
            </p>

          </div>

        </div>
      </div>
      <div class="col-md-6">
        <div class="feature-card">
          <div class="feature-icon">
            🎧
          </div>
          <div>
            <h4>24×7 Support</h4>
            <p>
              Our dedicated support team is always available to help
              your business.
            </p>

          </div>

        </div>

      </div>

    </div>

  </div>
</section>
<!-- =================== why choose us section end ======================= -->

<!-- ========================== Our Features Three Section Start ========================== -->
<!--<section class="py-140 bg-neutral-10 overflow-hidden">-->
<!--  <div class="container">-->
<!--    <div class="text-center tw-mb-80-px">-->
<!--      <div class="d-flex align-items-center justify-content-center tw-gap-1 tw-mb-3" data-aos="fade-up" data-aos-duration="600"> <img src="newassets/images/icon/star-icon2.png" alt="Image">-->
<!--        <h5 class="fw-normal text-primary-600">Our Features</h5>-->
<!--      </div>-->
<!--      <h2 class="fw-normal text-dark-600 tw-mb-3 cursor-big" data-aos="fade-up" data-aos-duration="800">Our Main Features</h2>-->
<!--      <p class="fw-normal tw-text-lg text-dark-500" data-aos="fade-up" data-aos-duration="1000">Our online banking platform offers these main features</p>-->
<!--    </div>-->
<!--    <div class="row gy-4">-->
<!--      <div class="col-lg-3 col-md-5">-->
<!--        <div class="group group-item tw-mb-10" data-aos="fade-up" data-aos-duration="600">-->
<!--          <div class="tw-px-6 tw-py-6 rounded-3 border-bottom-black-2px group-hover-bg-base-two-600 tw-duration-400"> <span class="tw-w-72px tw-h-72-px bg-base-two-600 rounded-circle d-flex align-items-center justify-content-center tw-mb-10 group-hover-bg-main-600 tw-duration-400"> <img src="newassets/images/icon/our-features-three-img1.png" alt="Image" class="group-hover-item-text-invert-black tw-duration-400"> </span>-->
<!--            <h5 class="fw-normal text-dark-600 tw-mb-2 group-hover-text-white tw-duration-400">Secure Transactions</h5>-->
<!--            <p class="fw-normal tw-text-lg text-dark-500 group-hover-text-white tw-duration-400">We prioritize your financial safety with advanced encryption & multi-factor authentication.</p>-->
<!--          </div>-->
<!--        </div>-->
<!--        <div class="group group-item" data-aos="fade-up" data-aos-duration="800">-->
<!--          <div class="tw-px-6 tw-py-6 rounded-3 border-bottom-black-2px group-hover-bg-base-two-600 tw-duration-400"> <span class="tw-w-72px tw-h-72-px bg-base-two-600 rounded-circle d-flex align-items-center justify-content-center tw-mb-10 group-hover-bg-main-600 tw-duration-400"> <img src="newassets/images/icon/our-features-three-img2.png" alt="Image" class="group-hover-item-text-invert-black tw-duration-400"> </span>-->
<!--            <h5 class="fw-normal text-dark-600 tw-mb-2 group-hover-text-white tw-duration-400">Real-Time Alerts</h5>-->
<!--            <p class="fw-normal tw-text-lg text-dark-500 group-hover-text-white tw-duration-400">Stay informed with instant notifications & account activities and balance updates.</p>-->
<!--          </div>-->
<!--        </div>-->
<!--      </div>-->
<!--      <div class="col-lg-6 col-md-7">-->
<!--        <div class="d-flex justify-content-center w-100 h-100" data-aos="zoom-in" data-aos-duration="1500"> <img src="newassets/images/thumbs/our-features-three-img1.png" alt="Image"> </div>-->
<!--      </div>-->
<!--      <div class="col-lg-3 ">-->
<!--        <div class="group group-item tw-mb-10"  data-aos="fade-up" data-aos-duration="1000">-->
<!--          <div class="tw-px-6 tw-py-6 rounded-3 border-bottom-black-2px group-hover-bg-base-two-600 tw-duration-400"> <span class="tw-w-72px tw-h-72-px bg-base-two-600 rounded-circle d-flex align-items-center justify-content-center tw-mb-10 group-hover-bg-main-600 tw-duration-400"> <img src="newassets/images/icon/our-features-three-img3.png" alt="Image" class="group-hover-item-text-invert-black tw-duration-400"> </span>-->
<!--            <h5 class="fw-normal text-dark-600 tw-mb-2 group-hover-text-white tw-duration-400">24/7 Account Access</h5>-->
<!--            <p class="fw-normal tw-text-lg text-dark-500 group-hover-text-white tw-duration-400">Manage your finances anytime, anywhere, with our user-friendly mobile and web interfaces.</p>-->
<!--          </div>-->
<!--        </div>-->
<!--        <div class="group group-item"  data-aos="fade-up" data-aos-duration="1200">-->
<!--          <div class="tw-px-6 tw-py-6 rounded-3 border-bottom-black-2px group-hover-bg-base-two-600 tw-duration-400"> <span class="tw-w-72px tw-h-72-px bg-base-two-600 rounded-circle d-flex align-items-center justify-content-center tw-mb-10 group-hover-bg-main-600 tw-duration-400"> <img src="newassets/images/icon/our-features-three-img4.png" alt="Image" class="group-hover-item-text-invert-black tw-duration-400"> </span>-->
<!--            <h5 class="fw-normal text-dark-600 tw-mb-2 group-hover-text-white tw-duration-400">Customer Support</h5>-->
<!--            <p class="fw-normal tw-text-lg text-dark-500 group-hover-text-white tw-duration-400">Access dedicated assistance through multiple channe address your banking needs.</p>-->
<!--          </div>-->
<!--        </div>-->
<!--      </div>-->
<!--    </div>-->
<!--  </div>-->
<!--</section>-->
<!-- ========================== Our Features Three Section End ========================== -->

<!-- ================== our bank card section start =================== -->
<div class="position-relative overflow-hidden">
  <section class="our-services-three position-relative overflow-hidden z-1"> 
    <img
      src="newassets/images/shape/our-services-three-shape2.png" alt="Image"
      class="position-absolute tw-end-100-px tw-mt-104-px d-lg-block d-none animation-pulse__two"> <img
      src="newassets/images/shape/banner-shape2.png" alt="Image"
      class="position-absolute inset-inline-start-130px inset-block-start-130px z-n1 d-lg-block d-none animation-rotation__two">
    <img src="newassets/images/shape/our-services-three-shape1.png" alt="Image"
      class="position-absolute inset-inline-start-0 inset-block-end-0 d-lg-block d-none animation-Updowm__two">

    <div class="container">
      <div class="services-top">

        <div class="row align-items-center g-4">

          <div class="col-lg-5">

            <span class="section-badge">
              OUR SERVICES
            </span>

            <h2 class="services-title">
              Everything You Need
              For Digital Business
            </h2>

            <p class="services-desc">
              Grow your digital business with India's trusted B2B platform.
              Recharge, BBPS, AEPS, DMT, Payout, PAN Card, Fastag and many
              more services from one powerful dashboard.
            </p>

            <a href="/service" class="btn services-btn">
              Explore All Services
              <i class="ph-bold ph-arrow-right ms-2"></i>
            </a>

          </div>

          <div class="col-lg-7">

            <div class="row g-4">

              <div class="col-6 col-md-3">
                <div class="stat-card">

                  <div class="stat-icon bg-primary">
                    <i class="ph-fill ph-users"></i>
                  </div>

                  <h3>850+</h3>

                  <span>Retailers</span>

                </div>
              </div>

              <div class="col-6 col-md-3">

                <div class="stat-card">

                  <div class="stat-icon bg-success">
                    <i class="ph-fill ph-star"></i>
                  </div>

                  <h3>3+</h3>

                  <span>Years</span>

                </div>

              </div>

              <div class="col-6 col-md-3">

                <div class="stat-card">

                  <div class="stat-icon bg-warning">
                    <i class="ph-fill ph-lightning"></i>
                  </div>

                  <h3>99.9%</h3>

                  <span>Success</span>

                </div>

              </div>

              <div class="col-6 col-md-3">

                <div class="stat-card">

                  <div class="stat-icon bg-danger">
                    <i class="ph-fill ph-headset"></i>
                  </div>

                  <h3>24×7</h3>

                  <span>Support</span>

                </div>

              </div>

            </div>

          </div>

        </div>

      </div>

      <div class="services-wrapper">
        <div class=" our-services-three-slider tw-pt-140px tw-p-left-120-px d-flex tw-gap-94-px tw-pb-140px">
          <div class="our-services-text max-w-446">
            <div class="d-flex align-items-center tw-gap-1 tw-mb-3" data-aos="fade-up" data-aos-duration="600"> <img
                src="newassets/images/icon/star-icon2.png" alt="Image">
              <h5 class="fw-normal text-primary-600">Our Services</h5>
            </div>
            <h2 class="fw-normal text-dark-600 tw-mb-3 cursor-big" data-aos="fade-up" data-aos-duration="800">Get Your
              Paydotin online Banking</h2>
            <p class="fw-normal tw-text-lg text-dark-500 tw-mb-8" data-aos="fade-up" data-aos-duration="1000">Our
              services include secure online banking, mobile app access, bill payments, fund transfers,</p>
            <div class="position-relative z-1 max-w-152-px w-100" data-aos="fade-up" data-aos-duration="1200"> <a
                href="/service"
                class="btn services-btn">ALL
                SERVICES</a> </div>
          </div>
          <!-- ================= Our Services section start==================== -->

          <div class="swiper servics-slider overflow-hidden">
            <div class="swiper-wrapper d-flex">
              <div class="swiper-slide">
                <div class="service-card">
                  <div class="service-icon blue">
                    <i class="ph ph-device-mobile"></i>
                  </div>
                  <h4>Mobile Recharge</h4>
                  <p>
                    Recharge all operators instantly with best commission and fastest API.
                  </p>
                  <a href="/service" class="service-arrow">
                    <i class="ph-bold ph-arrow-up-right"></i>
                  </a>
                </div>
              </div>

              <div class="swiper-slide">
                <div class="service-card">
                  <div class="service-icon green">
                    <i class="ph ph-fingerprint"></i>
                  </div>
                  <h4>AEPS</h4>
                  <p>
                    Cash Withdrawal, Balance Enquiry, Mini Statement and Aadhaar Banking.
                  </p>
                  <a href="/service" class="service-arrow">
                    <i class="ph-bold ph-arrow-up-right"></i>
                  </a>
                </div>
              </div>

              <div class="swiper-slide">
                <div class="service-card">
                  <div class="service-icon orange">
                    <i class="ph ph-lightning"></i>
                  </div>
                  <h4>BBPS</h4>
                  <p>
                    Electricity, Gas, Water, Broadband, FASTag and many more bill payments.
                  </p>
                  <a href="/service" class="service-arrow">
                    <i class="ph-bold ph-arrow-up-right"></i>
                  </a>
                </div>
              </div>

              <div class="swiper-slide">
                <div class="service-card">
                  <div class="service-icon purple">
                    <i class="ph ph-bank"></i>
                  </div>
                  <h4>Payout</h4>
                  <p>
                    Instant settlement to any bank account with secure API.
                  </p>
                  <a href="/service" class="service-arrow">
                    <i class="ph-bold ph-arrow-up-right"></i>
                  </a>
                </div>
              </div>

              <div class="swiper-slide">
                <div class="service-card">
                  <div class="service-icon cyan">
                    <i class="ph ph-paper-plane-right"></i>
                  </div>
                  <h4>Money Transfer</h4>
                  <p>
                    Fast and secure domestic money transfer with real-time processing.
                  </p>
                  <a href="/service" class="service-arrow">
                    <i class="ph-bold ph-arrow-up-right"></i>
                  </a>
                </div>
              </div>
            </div>
            <!-- ================= Our Services section end==================== -->

          </div>
        </div>
      </div>
  </section>
</div>
<!-- ================== our bank card section end =================== -->

<!-- ====================== about us therr section start ==================== -->
<section class="py-5" style="background:#f8fbff;">

    <div class="container">

        <div class="row align-items-center mb-5">

            <div class="col-lg-7">

                <span
                    style="display:inline-block;
                    background:#eaf4ff;
                    color:#1677ff;
                    padding:8px 20px;
                    border-radius:30px;
                    font-weight:600;
                    font-size:14px;
                    letter-spacing:1px;">
                    ABOUT CLICKPE
                </span>

                <h2
                    style="font-size:48px;
                    font-weight:800;
                    line-height:1.2;
                    color:#1b2b52;
                    margin-top:20px;">

                    India's Trusted

                    <span
                        style="background:linear-gradient(90deg,#1677ff,#00c6ff);
                        -webkit-background-clip:text;
                        -webkit-text-fill-color:transparent;">
                        Digital Financial Platform
                    </span>

                </h2>

                <p
                    style="font-size:17px;
                    color:#667085;
                    line-height:31px;
                    margin-top:25px;
                    max-width:650px;">

                    ClickPe provides complete B2B Digital Services including Recharge,
                    BBPS, AEPS, Money Transfer, Payout, PAN Card,
                    Fastag and many more.

                    We empower retailers and distributors with secure,
                    reliable and high commission financial solutions.

                </p>

            </div>

            <div class="col-lg-5 text-lg-end mt-4 mt-lg-0">

                <a href="/about"

                    style="display:inline-flex;
                    align-items:center;
                    justify-content:center;
                    padding:15px 35px;
                    border-radius:50px;
                    background:linear-gradient(135deg,#1677ff,#00c6ff);
                    color:#fff;
                    font-weight:700;
                    text-decoration:none;
                    box-shadow:0 12px 30px rgba(22,119,255,.25);">

                    Learn More

                    <i class="ph-bold ph-arrow-right ms-2"></i>

                </a>

            </div>

        </div>

        <div class="text-center mb-5">

            <span
                style="display:inline-block;
                background:#eaf4ff;
                color:#1677ff;
                padding:8px 20px;
                border-radius:30px;
                font-weight:600;
                font-size:14px;
                letter-spacing:1px;">
                OUR PRODUCTS
            </span>

            <h2
                style="font-size:42px;
                font-weight:800;
                color:#1b2b52;
                margin-top:20px;">

                Products That Grow

                <span
                    style="background:linear-gradient(90deg,#1677ff,#00c6ff);
                    -webkit-background-clip:text;
                    -webkit-text-fill-color:transparent;">

                    Your Business

                </span>

            </h2>

            <p
                style="max-width:700px;
                margin:auto;
                margin-top:18px;
                color:#667085;
                font-size:16px;
                line-height:30px;">

                High quality devices, accessories and digital products
                specially selected for Retailers & Distributors.

            </p>

        </div>

        <div class="row g-4">

            @foreach($products as $product)

            <div class="col-xl-3 col-lg-4 col-md-6">

                <div
                    style="background:#fff;
                    border-radius:22px;
                    overflow:hidden;
                    height:100%;
                    transition:.35s;
                    box-shadow:0 15px 40px rgba(0,0,0,.08);">

                    <div
                        style="height:240px;
                        background:#f6f9fc;
                        display:flex;
                        align-items:center;
                        justify-content:center;
                        padding:25px;">

                        <img src="{{ asset($product->image) }}"
                            style="max-width:100%;
                            max-height:100%;
                            object-fit:contain;">

                    </div>

                    <div style="padding:25px;">

                        <h4
                            style="font-size:22px;
                            font-weight:700;
                            color:#1b2b52;">

                            {{ $product->name }}

                        </h4>

                        <p
                            style="color:#666;
                            line-height:28px;
                            margin-top:12px;
                            min-height:80px;">

                            {{ Str::limit($product->description,80) }}

                        </p>

                        <div
                            style="display:flex;
                            justify-content:space-between;
                            align-items:center;
                            margin-top:20px;">

                            <h3
                                style="color:#1677ff;
                                font-size:28px;
                                font-weight:800;">

                                ₹{{ number_format($product->price,2) }}

                            </h3>

                            <a href="/about"

                                style="padding:10px 22px;
                                border-radius:30px;
                                background:#1677ff;
                                color:#fff;
                                text-decoration:none;
                                font-weight:600;">

                                View

                            </a>

                        </div>

                    </div>

                </div>

            </div>

            @endforeach

        </div>

    </div>

</section>
<div class="row mt-5 align-items-center">

    <!-- ================= Left Card ================= -->

    <div class="col-lg-4 mb-4">

        <div style="
        background:#fff;
        border-radius:25px;
        padding:35px;
        box-shadow:0 20px 50px rgba(0,0,0,.08);
        height:100%;">

            <span style="
            display:inline-flex;
            width:70px;
            height:70px;
            border-radius:20px;
            align-items:center;
            justify-content:center;
            background:linear-gradient(135deg,#1677ff,#00c6ff);
            color:#fff;
            font-size:32px;
            margin-bottom:25px;">

                <i class="ph-fill ph-target"></i>

            </span>

            <h3 style="
            font-weight:700;
            color:#1d3557;
            margin-bottom:20px;">

                Our Mission

            </h3>

            <p style="
            color:#667085;
            line-height:30px;
            margin-bottom:25px;">

                We empower Retailers and Distributors with secure,
                reliable and profitable digital financial services
                through innovative technology.

            </p>

            <div style="margin-bottom:18px;">
                ✅ Highest Commission
            </div>

            <div style="margin-bottom:18px;">
                ✅ Secure Transactions
            </div>

            <div style="margin-bottom:18px;">
                ✅ Instant Settlement
            </div>

            <div style="margin-bottom:30px;">
                ✅ 24×7 Support
            </div>

            <a href="/about"
                style="
                display:inline-block;
                background:linear-gradient(135deg,#1677ff,#00c6ff);
                color:#fff;
                padding:13px 30px;
                border-radius:40px;
                text-decoration:none;
                font-weight:600;">

                Learn More →

            </a>

        </div>

    </div>

    <!-- ================= Center Image ================= -->

    <div class="col-lg-4 mb-4">

        <div style="
        overflow:hidden;
        border-radius:25px;
        box-shadow:0 25px 55px rgba(0,0,0,.12);">

            <img
                src="newassets/images/thumbs/our-feature-img1.png"
                style="
                width:100%;
                height:620px;
                object-fit:cover;">

        </div>

    </div>

    <!-- ================= Accordion ================= -->

    <div class="col-lg-4">

        <div class="accordion" id="aboutAccordion">

            <div class="accordion-item border-0 mb-3"
                style="
                border-radius:18px;
                overflow:hidden;
                box-shadow:0 15px 35px rgba(0,0,0,.08);">

                <h2 class="accordion-header">

                    <button class="accordion-button"

                        type="button"

                        data-bs-toggle="collapse"

                        data-bs-target="#a1"

                        style="
                        font-weight:700;
                        padding:22px;
                        background:#1677ff;
                        color:#fff;">

                        Our Story

                    </button>

                </h2>

                <div id="a1"

                    class="accordion-collapse collapse show"

                    data-bs-parent="#aboutAccordion">

                    <div class="accordion-body"

                        style="
                        line-height:30px;
                        color:#666;">

                        ClickPe is dedicated to simplifying digital
                        financial services by offering a reliable,
                        secure and profitable platform for retailers
                        across India.

                    </div>

                </div>

            </div>

            <div class="accordion-item border-0 mb-3"
                style="
                border-radius:18px;
                overflow:hidden;
                box-shadow:0 15px 35px rgba(0,0,0,.08);">

                <h2 class="accordion-header">

                    <button

                        class="accordion-button collapsed"

                        type="button"

                        data-bs-toggle="collapse"

                        data-bs-target="#a2"

                        style="
                        font-weight:700;
                        padding:22px;
                        background:#fff;">

                        Who We Are

                    </button>

                </h2>

                <div id="a2"

                    class="accordion-collapse collapse"

                    data-bs-parent="#aboutAccordion">

                    <div class="accordion-body"
                        style="
                        color:#666;
                        line-height:30px;">

                        We provide Recharge,
                        BBPS, AEPS,
                        DMT,
                        Payout,
                        PAN Card,
                        Fastag
                        and many more services
                        from a single dashboard.

                    </div>

                </div>

            </div>

            <div class="accordion-item border-0"

                style="
                border-radius:18px;
                overflow:hidden;
                box-shadow:0 15px 35px rgba(0,0,0,.08);">

                <h2 class="accordion-header">

                    <button

                        class="accordion-button collapsed"

                        type="button"

                        data-bs-toggle="collapse"

                        data-bs-target="#a3"

                        style="
                        font-weight:700;
                        padding:22px;
                        background:#fff;">

                        Why Choose ClickPe

                    </button>

                </h2>

                <div id="a3"

                    class="accordion-collapse collapse"

                    data-bs-parent="#aboutAccordion">

                    <div class="accordion-body"

                        style="
                        color:#666;
                        line-height:30px;">

                        Trusted by hundreds of retailers,
                        secure platform,
                        instant settlement,
                        excellent support,
                        highest uptime and
                        best commission structure.

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
<!-- ====================== about us therr section end ==================== -->

<!-- ================ Mobile Three Section Start ==================== -->
<!--<section class="py-140 bg-neutral-10 z-1 overflow-hidden">-->
<!--  <div class="container">-->
<!--    <div class="row gy-4">-->
<!--      <div class="col-lg-6"> <img src="newassets/images/thumbs/mobile-app-three-img-1.png" alt="Image" data-aos="zoom-in" data-aos-duration="1500"> </div>-->
<!--      <div class="col-lg-6">-->
<!--        <div class="mobile-three-card max-w-535-px margin-left-100px">-->
<!--          <div class="d-flex align-items-center tw-gap-1 tw-mb-3" data-aos="fade-up" data-aos-duration="600"> <span class=""> <img src="newassets/images/icon/star-icon2.png" alt="Image"> </span>-->
<!--            <h5 class="text-primary-600 fw-normal">Mobile App 2.0 NEW</h5>-->
<!--          </div>-->
<!--          <h2 class="fw-normal h1 cursor-big tw-mb-3" data-aos="fade-up" data-aos-duration="800">Download Our Mobile App Today For Best</h2>-->
<!--          <p class="fw-normal text-dark-500 tw-text-lg tw-mb-8" data-aos="fade-up" data-aos-duration="1000">Don't miss out! Download now for seamless functionalities and endless possibilities.</p>-->
<!--          <div class="tw-mb-12">-->
<!--            <div class="d-flex align-items-center tw-gap-2 tw-mb-4" data-aos="fade-up" data-aos-duration="1100"> <span class="tw-text-xl text-dark-600"><i class="ph ph-check-circle"></i></span> <span class="text-dark-600 fw-medium tw-text-lg">Instant Mobile Access</span> </div>-->
<!--            <div class="d-flex align-items-center tw-gap-2 tw-mb-4" data-aos="fade-up" data-aos-duration="1200"> <span class="tw-text-xl text-dark-600"><i class="ph ph-check-circle"></i></span> <span class="text-dark-600 fw-medium tw-text-lg">Effortless Transactions</span> </div>-->
<!--            <div class="d-flex align-items-center tw-gap-2 tw-mb-4" data-aos="fade-up" data-aos-duration="1300"> <span class="tw-text-xl text-dark-600"><i class="ph ph-check-circle"></i></span> <span class="text-dark-600 fw-medium tw-text-lg">Personalized Insights</span> </div>-->
<!--          </div>-->
<!--          <div class="d-flex align-items-center tw-gap-3 flex-wrap" data-aos="fade-up" data-aos-duration="1400"> <img src="newassets/images/logo/mobile-img1.png" alt="Image"> <img src="newassets/images/logo/mobile-img2.png" alt="Image"> </div>-->
<!--        </div>-->
<!--      </div>-->
<!--    </div>-->
<!--  </div>-->
<!--</section>-->
<!-- ================ Mobile Three Section End ==================== -->

<!-- =================== pricing plan section start ==================== -->

<!-- =================== pricing plan section end ==================== -->

<!-- ==================== Testimonials Section Start ================ -->

<!-- ==================== Testimonials Section end ================ -->

<!-- =============== FAQ Section Start ================ -->
<!--<section class="py-140 z-1 overflow-hidden">-->
<!--  <div class="container">-->
<!--    <div class="max-w-856 justify-content-center mx-auto">-->
<!--      <div class="tw-mb-12">-->
<!--        <div class="d-flex align-items-center justify-content-center text-center tw-mb-3" data-aos="fade-up" data-aos-duration="600"> <span><img src="newassets/images/icon/star-icon2.png" alt="Image"></span>-->
<!--          <h5 class="text-primary-600 fw-normal cursor-big">Faq</h5>-->
<!--        </div>-->
<!--        <div class="max-w-560 text-center justify-content-center align-items-center mx-auto">-->
<!--          <h2 class="fw-normal text-dark-600 tw-mb-4 cursor-big" data-aos="fade-up" data-aos-duration="800">Frequently Asked Questions</h2>-->
<!--          <p class="fw-normal tw-text-lg text-dark-500" data-aos="fade-up" data-aos-duration="1000">Browse our comprehensive FAQ section for clear, concise answers to your most common banking queries.</p>-->
<!--        </div>-->
<!--      </div>-->
<!--      <div class="tw-mb-80-px">-->
<!--        <ul class="nav nav-pills nav-faq mb-3 align-items-center tw-gap-6" id="pills-tab-two" role="tablist">-->
<!--          <li class="nav-item" role="presentation">-->
<!--            <button class="nav-link nav-link-three w-100 tw-px-5 tw-py-6 text-center rounded-3 active"-->
<!--                                id="pills-homeeee-tab" data-bs-toggle="pill" data-bs-target="#pills-homeeee"-->
<!--                                type="button" role="tab" aria-controls="pills-homeeee" aria-selected="true"> <span class="tw-mb-5 group-hover-item-text-invert tw-transition-04-secend d-block"> <img src="newassets/images/icon/faq-img1.png" alt="Image" class="faq-img"> </span> <span class="faq-text fw-medium tw-text-lg text-dark-500 group-hover-text-white tw-transition-04-secend d-block">General Questions</span> </button>-->
<!--          </li>-->
<!--          <li class="nav-item" role="presentation">-->
<!--            <button class="nav-link nav-link-three w-100 tw-px-5 tw-py-6 text-center rounded-3"-->
<!--                                id="pills-mobileeee-tab" data-bs-toggle="pill" data-bs-target="#pills-mobileeee"-->
<!--                                type="button" role="tab" aria-controls="pills-mobileeee" aria-selected="false"> <span class="tw-mb-5 group-hover-item-text-invert tw-transition-04-secend d-block"> <img src="newassets/images/icon/faq-img2.png" alt="Image" class="faq-img"> </span> <span class="faq-text fw-medium tw-text-lg text-dark-500 group-hover-text-white tw-transition-04-secend d-block">Mobile Banking</span> </button>-->
<!--          </li>-->
<!--          <li class="nav-item" role="presentation">-->
<!--            <button class="nav-link nav-link-three w-100 tw-px-5 tw-py-6 text-center rounded-3"-->
<!--                                id="pills-transferrrr-tab" data-bs-toggle="pill" data-bs-target="#pills-transferrrr"-->
<!--                                type="button" role="tab" aria-controls="pills-transferrrr" aria-selected="false"> <span class="tw-mb-5 group-hover-item-text-invert tw-transition-04-secend d-block"> <img src="newassets/images/icon/faq-img3.png" alt="Image" class="faq-img"> </span> <span class="faq-text fw-medium tw-text-lg text-dark-500 group-hover-text-white tw-transition-04-secend d-block">Money Transfer</span> </button>-->
<!--          </li>-->
<!--          <li class="nav-item" role="presentation">-->
<!--            <button class="nav-link nav-link-three w-100 tw-px-5 tw-py-6 text-center rounded-3"-->
<!--                                id="pills-feessss-tab" data-bs-toggle="pill" data-bs-target="#pills-feessss"-->
<!--                                type="button" role="tab" aria-controls="pills-feessss" aria-selected="false"> <span class="tw-mb-5 group-hover-item-text-invert tw-transition-04-secend d-block"> <img src="newassets/images/icon/faq-img4.png" alt="Image" class="faq-img"> </span> <span class="faq-text fw-medium tw-text-lg text-dark-500 group-hover-text-white tw-transition-04-secend d-block">Fees and Charges</span> </button>-->
<!--          </li>-->
<!--        </ul>-->
<!--      </div>-->
<!--      <div class="tab-content" id="pills-tabContent-two">-->
<!--        <div class="tab-pane fade show active" id="pills-homeeee" role="tabpanel" aria-labelledby="pills-homeeee-tab" tabindex="0">-->
<!--          <div class="accordion" id="accordionExample-one">-->
<!--            <div class="accordion-item tw-mb-6 rounded-3 bg-neutral-10 border-neutral-1px-solid"  data-aos="fade-up" data-aos-duration="600">-->
<!--              <h2 class="accordion-header cursor-big position-relative z-2">-->
<!--                <button class="accordion-button bg-neutral-10 rounded-3 tw-text-xl tw-gap-1" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne"> What services do you offer? </button>-->
<!--              </h2>-->
<!--              <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample-one">-->
<!--                <div class="accordion-body">-->
<!--                  <p class="fw-normal tw-text-lg text-dark-600">To access online and mobile banking, simply log in using your registered email or phone number along with your secure password. You can use our website via any browser or download our mobile app from the App Store or Google Play.</p>-->
<!--                </div>-->
<!--              </div>-->
<!--            </div>-->
<!--            <div class="accordion-item tw-mb-6 rounded-3 bg-neutral-10 border-neutral-1px-solid"  data-aos="fade-up" data-aos-duration="800">-->
<!--              <h2 class="accordion-header cursor-big position-relative z-2">-->
<!--                <button class="accordion-button collapsed bg-neutral-10 rounded-3 tw-text-xl tw-gap-1" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo"> How do I access online and mobile banking? </button>-->
<!--              </h2>-->
<!--              <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample-one">-->
<!--                <div class="accordion-body">-->
<!--                  <p class="fw-normal tw-text-lg text-dark-600">To access online and mobile banking, simply log in using your registered email or phone number along with your secure password. You can use our website via any browser or download our mobile app from the App Store or Google Play.</p>-->
<!--                </div>-->
<!--              </div>-->
<!--            </div>-->
<!--            <div class="accordion-item tw-mb-6 rounded-3 bg-neutral-10 border-neutral-1px-solid"  data-aos="fade-up" data-aos-duration="1000">-->
<!--              <h2 class="accordion-header cursor-big position-relative z-2">-->
<!--                <button class="accordion-button collapsed bg-neutral-10 rounded-3 tw-text-xl tw-gap-1" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree1" aria-expanded="false" aria-controls="collapseThree1"> What fees should I expect? </button>-->
<!--              </h2>-->
<!--              <div id="collapseThree1" class="accordion-collapse collapse" data-bs-parent="#accordionExample-one">-->
<!--                <div class="accordion-body">-->
<!--                  <p class="fw-normal tw-text-lg text-dark-600">To access online and mobile banking, simply log in using your registered email or phone number along with your secure password. You can use our website via any browser or download our mobile app from the App Store or Google Play.</p>-->
<!--                </div>-->
<!--              </div>-->
<!--            </div>-->
<!--            <div class="accordion-item tw-mb-6 rounded-3 bg-neutral-10 border-neutral-1px-solid"  data-aos="fade-up" data-aos-duration="1200">-->
<!--              <h2 class="accordion-header cursor-big position-relative z-2">-->
<!--                <button class="accordion-button collapsed bg-neutral-10 rounded-3 tw-text-xl tw-gap-1" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour1" aria-expanded="false" aria-controls="collapseFour1"> What security measures protect my information? </button>-->
<!--              </h2>-->
<!--              <div id="collapseFour1" class="accordion-collapse collapse" data-bs-parent="#accordionExample-one">-->
<!--                <div class="accordion-body">-->
<!--                  <p class="fw-normal tw-text-lg text-dark-600">To access online and mobile banking, simply log in using your registered email or phone number along with your secure password. You can use our website via any browser or download our mobile app from the App Store or Google Play.</p>-->
<!--                </div>-->
<!--              </div>-->
<!--            </div>-->
<!--          </div>-->
<!--        </div>-->
<!--        <div class="tab-pane fade" id="pills-mobileeee" role="tabpanel" aria-labelledby="pills-mobileeee-tab" tabindex="0">-->
<!--          <div class="accordion" id="accordionExample-two">-->
<!--            <div class="accordion-item tw-mb-6 rounded-3 bg-neutral-10 border-neutral-1px-solid"  data-aos="fade-up" data-aos-duration="600">-->
<!--              <h2 class="accordion-header cursor-big position-relative z-2">-->
<!--                <button class="accordion-button bg-neutral-10 rounded-3 tw-text-xl tw-gap-1" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOnee" aria-expanded="true" aria-controls="collapseOnee"> What services do you offer? </button>-->
<!--              </h2>-->
<!--              <div id="collapseOnee" class="accordion-collapse collapse show" data-bs-parent="#accordionExample-two">-->
<!--                <div class="accordion-body">-->
<!--                  <p class="fw-normal tw-text-lg text-dark-600">To access online and mobile banking, simply log in using your registered email or phone number along with your secure password. You can use our website via any browser or download our mobile app from the App Store or Google Play.</p>-->
<!--                </div>-->
<!--              </div>-->
<!--            </div>-->
<!--            <div class="accordion-item tw-mb-6 rounded-3 bg-neutral-10 border-neutral-1px-solid"  data-aos="fade-up" data-aos-duration="800">-->
<!--              <h2 class="accordion-header cursor-big position-relative z-2">-->
<!--                <button class="accordion-button collapsed bg-neutral-10 rounded-3 tw-text-xl tw-gap-1" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwoo" aria-expanded="false" aria-controls="collapseTwoo"> How do I access online and mobile banking? </button>-->
<!--              </h2>-->
<!--              <div id="collapseTwoo" class="accordion-collapse collapse" data-bs-parent="#accordionExample-two">-->
<!--                <div class="accordion-body">-->
<!--                  <p class="fw-normal tw-text-lg text-dark-600">To access online and mobile banking, simply log in using your registered email or phone number along with your secure password. You can use our website via any browser or download our mobile app from the App Store or Google Play.</p>-->
<!--                </div>-->
<!--              </div>-->
<!--            </div>-->
<!--            <div class="accordion-item tw-mb-6 rounded-3 bg-neutral-10 border-neutral-1px-solid"  data-aos="fade-up" data-aos-duration="1000">-->
<!--              <h2 class="accordion-header cursor-big position-relative z-2">-->
<!--                <button class="accordion-button collapsed bg-neutral-10 rounded-3 tw-text-xl tw-gap-1" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree2" aria-expanded="false" aria-controls="collapseThree2"> What fees should I expect? </button>-->
<!--              </h2>-->
<!--              <div id="collapseThree2" class="accordion-collapse collapse" data-bs-parent="#accordionExample-two">-->
<!--                <div class="accordion-body">-->
<!--                  <p class="fw-normal tw-text-lg text-dark-600">To access online and mobile banking, simply log in using your registered email or phone number along with your secure password. You can use our website via any browser or download our mobile app from the App Store or Google Play.</p>-->
<!--                </div>-->
<!--              </div>-->
<!--            </div>-->
<!--            <div class="accordion-item tw-mb-6 rounded-3 bg-neutral-10 border-neutral-1px-solid"  data-aos="fade-up" data-aos-duration="1200">-->
<!--              <h2 class="accordion-header cursor-big position-relative z-2">-->
<!--                <button class="accordion-button collapsed bg-neutral-10 rounded-3 tw-text-xl tw-gap-1" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour2" aria-expanded="false" aria-controls="collapseFour2"> What security measures protect my information? </button>-->
<!--              </h2>-->
<!--              <div id="collapseFour2" class="accordion-collapse collapse" data-bs-parent="#accordionExample-two">-->
<!--                <div class="accordion-body">-->
<!--                  <p class="fw-normal tw-text-lg text-dark-600">To access online and mobile banking, simply log in using your registered email or phone number along with your secure password. You can use our website via any browser or download our mobile app from the App Store or Google Play.</p>-->
<!--                </div>-->
<!--              </div>-->
<!--            </div>-->
<!--          </div>-->
<!--        </div>-->
<!--        <div class="tab-pane fade" id="pills-transferrrr" role="tabpanel" aria-labelledby="pills-transferrrr-tab" tabindex="0">-->
<!--          <div class="accordion" id="accordionExample-three">-->
<!--            <div class="accordion-item tw-mb-6 rounded-3 bg-neutral-10 border-neutral-1px-solid"  data-aos="fade-up" data-aos-duration="600">-->
<!--              <h2 class="accordion-header cursor-big position-relative z-2">-->
<!--                <button class="accordion-button bg-neutral-10 rounded-3 tw-text-xl tw-gap-1" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOneee" aria-expanded="true" aria-controls="collapseOneee"> What services do you offer? </button>-->
<!--              </h2>-->
<!--              <div id="collapseOneee" class="accordion-collapse collapse show" data-bs-parent="#accordionExample-three">-->
<!--                <div class="accordion-body">-->
<!--                  <p class="fw-normal tw-text-lg text-dark-600">To access online and mobile banking, simply log in using your registered email or phone number along with your secure password. You can use our website via any browser or download our mobile app from the App Store or Google Play.</p>-->
<!--                </div>-->
<!--              </div>-->
<!--            </div>-->
<!--            <div class="accordion-item tw-mb-6 rounded-3 bg-neutral-10 border-neutral-1px-solid"  data-aos="fade-up" data-aos-duration="800">-->
<!--              <h2 class="accordion-header cursor-big position-relative z-2">-->
<!--                <button class="accordion-button collapsed bg-neutral-10 rounded-3 tw-text-xl tw-gap-1" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwooo" aria-expanded="false" aria-controls="collapseTwooo"> How do I access online and mobile banking? </button>-->
<!--              </h2>-->
<!--              <div id="collapseTwooo" class="accordion-collapse collapse" data-bs-parent="#accordionExample-three">-->
<!--                <div class="accordion-body">-->
<!--                  <p class="fw-normal tw-text-lg text-dark-600">To access online and mobile banking, simply log in using your registered email or phone number along with your secure password. You can use our website via any browser or download our mobile app from the App Store or Google Play.</p>-->
<!--                </div>-->
<!--              </div>-->
<!--            </div>-->
<!--            <div class="accordion-item tw-mb-6 rounded-3 bg-neutral-10 border-neutral-1px-solid"  data-aos="fade-up" data-aos-duration="1000">-->
<!--              <h2 class="accordion-header cursor-big position-relative z-2">-->
<!--                <button class="accordion-button collapsed bg-neutral-10 rounded-3 tw-text-xl tw-gap-1" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree3" aria-expanded="false" aria-controls="collapseThree3"> What fees should I expect? </button>-->
<!--              </h2>-->
<!--              <div id="collapseThree3" class="accordion-collapse collapse" data-bs-parent="#accordionExample-three">-->
<!--                <div class="accordion-body">-->
<!--                  <p class="fw-normal tw-text-lg text-dark-600">To access online and mobile banking, simply log in using your registered email or phone number along with your secure password. You can use our website via any browser or download our mobile app from the App Store or Google Play.</p>-->
<!--                </div>-->
<!--              </div>-->
<!--            </div>-->
<!--            <div class="accordion-item tw-mb-6 rounded-3 bg-neutral-10 border-neutral-1px-solid"  data-aos="fade-up" data-aos-duration="1200">-->
<!--              <h2 class="accordion-header cursor-big position-relative z-2">-->
<!--                <button class="accordion-button collapsed bg-neutral-10 rounded-3 tw-text-xl tw-gap-1" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour3" aria-expanded="false" aria-controls="collapseFour3"> What security measures protect my information? </button>-->
<!--              </h2>-->
<!--              <div id="collapseFour3" class="accordion-collapse collapse" data-bs-parent="#accordionExample-three">-->
<!--                <div class="accordion-body">-->
<!--                  <p class="fw-normal tw-text-lg text-dark-600">To access online and mobile banking, simply log in using your registered email or phone number along with your secure password. You can use our website via any browser or download our mobile app from the App Store or Google Play.</p>-->
<!--                </div>-->
<!--              </div>-->
<!--            </div>-->
<!--          </div>-->
<!--        </div>-->
<!--        <div class="tab-pane fade" id="pills-feessss" role="tabpanel" aria-labelledby="pills-feessss-tab" tabindex="0">-->
<!--          <div class="accordion" id="accordionExample-four">-->
<!--            <div class="accordion-item tw-mb-6 rounded-3 bg-neutral-10 border-neutral-1px-solid"  data-aos="fade-up" data-aos-duration="600">-->
<!--              <h2 class="accordion-header cursor-big position-relative z-2">-->
<!--                <button class="accordion-button bg-neutral-10 rounded-3 tw-text-xl tw-gap-1" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOneeee" aria-expanded="true" aria-controls="collapseOneeee"> What services do you offer? </button>-->
<!--              </h2>-->
<!--              <div id="collapseOneeee" class="accordion-collapse collapse show" data-bs-parent="#accordionExample-four">-->
<!--                <div class="accordion-body">-->
<!--                  <p class="fw-normal tw-text-lg text-dark-600">To access online and mobile banking, simply log in using your registered email or phone number along with your secure password. You can use our website via any browser or download our mobile app from the App Store or Google Play.</p>-->
<!--                </div>-->
<!--              </div>-->
<!--            </div>-->
<!--            <div class="accordion-item tw-mb-6 rounded-3 bg-neutral-10 border-neutral-1px-solid"  data-aos="fade-up" data-aos-duration="800">-->
<!--              <h2 class="accordion-header cursor-big position-relative z-2">-->
<!--                <button class="accordion-button collapsed bg-neutral-10 rounded-3 tw-text-xl tw-gap-1" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwoooo" aria-expanded="false" aria-controls="collapseTwooooo"> How do I access online and mobile banking? </button>-->
<!--              </h2>-->
<!--              <div id="collapseTwooooo" class="accordion-collapse collapse" data-bs-parent="#accordionExample-four">-->
<!--                <div class="accordion-body">-->
<!--                  <p class="fw-normal tw-text-lg text-dark-600">To access online and mobile banking, simply log in using your registered email or phone number along with your secure password. You can use our website via any browser or download our mobile app from the App Store or Google Play.</p>-->
<!--                </div>-->
<!--              </div>-->
<!--            </div>-->
<!--            <div class="accordion-item tw-mb-6 rounded-3 bg-neutral-10 border-neutral-1px-solid"  data-aos="fade-up" data-aos-duration="1000">-->
<!--              <h2 class="accordion-header cursor-big position-relative z-2">-->
<!--                <button class="accordion-button collapsed bg-neutral-10 rounded-3 tw-text-xl tw-gap-1" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree4" aria-expanded="false" aria-controls="collapseThree4"> What fees should I expect? </button>-->
<!--              </h2>-->
<!--              <div id="collapseThree4" class="accordion-collapse collapse" data-bs-parent="#accordionExample-four">-->
<!--                <div class="accordion-body">-->
<!--                  <p class="fw-normal tw-text-lg text-dark-600">To access online and mobile banking, simply log in using your registered email or phone number along with your secure password. You can use our website via any browser or download our mobile app from the App Store or Google Play.</p>-->
<!--                </div>-->
<!--              </div>-->
<!--            </div>-->
<!--            <div class="accordion-item tw-mb-6 rounded-3 bg-neutral-10 border-neutral-1px-solid"  data-aos="fade-up" data-aos-duration="1200">-->
<!--              <h2 class="accordion-header cursor-big position-relative z-2">-->
<!--                <button class="accordion-button collapsed bg-neutral-10 rounded-3 tw-text-xl tw-gap-1" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour4" aria-expanded="false" aria-controls="collapseFour4"> What security measures protect my information? </button>-->
<!--              </h2>-->
<!--              <div id="collapseFour4" class="accordion-collapse collapse" data-bs-parent="#accordionExample-four">-->
<!--                <div class="accordion-body">-->
<!--                  <p class="fw-normal tw-text-lg text-dark-600">To access online and mobile banking, simply log in using your registered email or phone number along with your secure password. You can use our website via any browser or download our mobile app from the App Store or Google Play.</p>-->
<!--                </div>-->
<!--              </div>-->
<!--            </div>-->
<!--          </div>-->
<!--        </div>-->
<!--      </div>-->
<!--    </div>-->
<!--  </div>-->
<!--</section>-->
<!-- =============== FAQ Section End ================ -->
<!--<section class="bg-neutral-10 py-140 z-1 overflow-hidden">-->
<!--  <div class="container">-->
<!--    <div class="d-flex align-items-center tw-gap-3 justify-content-between flex-wrap tw-mb-80-px">-->
<!--      <div class="max-w-522">-->
<!--        <div class="d-flex align-items-center tw-gap-1 tw-mb-3" data-aos="fade-up" data-aos-duration="600"> <span class=""> <img src="newassets/images/icon/star-icon2.png" alt="Image" class=""> </span>-->
<!--          <h5 class="text-primary-600 fw-normal">Testimonials</h5>-->
<!--        </div>-->
<!--        <h2 class="fw-normal h1 cursor-big" data-aos="fade-up" data-aos-duration="800">What Our Clients Say About us</h2>-->
<!--      </div>-->
<!--      <div class="max-w-340">-->
<!--        <p class="fw-normal tw-text-lg text-dark-500 tw-mb-8" data-aos="fade-up" data-aos-duration="800">245m+ happy clients all around the India. Don’t just take our word for it</p>-->
<!--        <div class="d-flex align-items-center tw-gap-1" data-aos="fade-up" data-aos-duration="1000">-->
<!--          <button type="button" class="testimonial-button-prev w-12 h-12 border-base-two-600 border rounded-circle d-flex align-items-center justify-content-center tw-text-6 hover-bg-base-two-600 tw-transition-04-secend hover-text-white"> <i class="ph ph-caret-left"></i> </button>-->
<!--          <button type="button" class="testimonial-button-next w-12 h-12 border-base-two-600 border rounded-circle d-flex align-items-center justify-content-center tw-text-6 hover-bg-base-two-600 tw-transition-04-secend hover-text-white"> <i class="ph ph-caret-right"></i> </button>-->
<!--        </div>-->
<!--      </div>-->
<!--    </div>-->
<!--    <div class="swiper testimonial-slider">-->
<!--      <div class="swiper-wrapper d-flex">-->
<!--        <div class="swiper-slide" data-aos="fade-up" data-aos-duration="600">-->
<!--          <div class="bg-white tw-px-8 tw-py-8 tw-rounded-xl w-100 h-100">-->
<!--            <div class="">-->
<!--              <div class="d-flex align-items-center justify-content-between tw-gap-3 flex-wrap tw-mb-6"> <img src="newassets/images/thumbs/testimonial-img1.png" alt="Darlene Robertson">-->
<!--                <div class="">-->
<!--                  <h5 class="fw-medium text-dark-600 tw-mb-05">Darlene Robertson</h5>-->
<!--                  <span class="fw-normal text-dark-500 tw-text-lg">Software Tester</span> </div>-->
<!--                <img src="newassets/images/icon/testimonial-icon1.png" alt="Quote Icon"> </div>-->
<!--            </div>-->
<!--            <p class="fw-normal text-dark-500 tw-text-lg tw-mb-6"> Our customers love the seamless, Reliable service,  and 24/7 support make transferring money  Trust us for your global payment needs! </p>-->
<!--            <span class="w-100 bg-neutral-05 h-005 d-block"></span>-->
<!--            <div class="d-flex align-items-center tw-gap-5 justify-content-between flex-wrap tw-mt-8">-->
<!--              <h4 class="fw-medium text-dark-600">4.5 - Excellent</h4>-->
<!--              <ul class="d-flex align-items-center tw-gap-1">-->
<!--                <li class="tw-text-6 text-warning-500"><i class="ph-fill ph-star"></i></li>-->
<!--                <li class="tw-text-6 text-warning-500"><i class="ph-fill ph-star"></i></li>-->
<!--                <li class="tw-text-6 text-warning-500"><i class="ph-fill ph-star"></i></li>-->
<!--                <li class="tw-text-6 text-warning-500"><i class="ph-fill ph-star"></i></li>-->
<!--                <li class="tw-text-6 text-warning-500"><i class="ph-fill ph-star-half"></i></li>-->
<!--              </ul>-->
<!--            </div>-->
<!--          </div>-->
<!--        </div>-->
<!--        <div class="swiper-slide" data-aos="fade-up" data-aos-duration="800">-->
<!--          <div class="bg-white tw-px-8 tw-py-8 tw-rounded-xl w-100 h-100">-->
<!--            <div class="">-->
<!--              <div class="d-flex align-items-center justify-content-between tw-gap-3 flex-wrap tw-mb-6"> <img src="newassets/images/thumbs/testimonial-img2.png" alt="Darlene Robertson">-->
<!--                <div class="">-->
<!--                  <h5 class="fw-medium text-dark-600 tw-mb-05">Jenny Wilson</h5>-->
<!--                  <span class="fw-normal text-dark-500 tw-text-lg">Software Tester</span> </div>-->
<!--                <img src="newassets/images/icon/testimonial-icon1.png" alt="Quote Icon"> </div>-->
<!--            </div>-->
<!--            <p class="fw-normal text-dark-500 tw-text-lg tw-mb-6"> Our customers love the seamless, Reliable service,  and 24/7 support make transferring money  Trust us for your global payment needs! </p>-->
<!--            <span class="w-100 bg-neutral-05 h-005 d-block"></span>-->
<!--            <div class="d-flex align-items-center tw-gap-5 justify-content-between flex-wrap tw-mt-8">-->
<!--              <h4 class="fw-medium text-dark-600">4.5 - Excellent</h4>-->
<!--              <ul class="d-flex align-items-center tw-gap-1">-->
<!--                <li class="tw-text-6 text-warning-500"><i class="ph-fill ph-star"></i></li>-->
<!--                <li class="tw-text-6 text-warning-500"><i class="ph-fill ph-star"></i></li>-->
<!--                <li class="tw-text-6 text-warning-500"><i class="ph-fill ph-star"></i></li>-->
<!--                <li class="tw-text-6 text-warning-500"><i class="ph-fill ph-star"></i></li>-->
<!--                <li class="tw-text-6 text-warning-500"><i class="ph-fill ph-star-half"></i></li>-->
<!--              </ul>-->
<!--            </div>-->
<!--          </div>-->
<!--        </div>-->
<!--        <div class="swiper-slide" data-aos="fade-up" data-aos-duration="1000">-->
<!--          <div class="bg-white tw-px-8 tw-py-8 tw-rounded-xl w-100 h-100">-->
<!--            <div class="">-->
<!--              <div class="d-flex align-items-center justify-content-between tw-gap-3 flex-wrap tw-mb-6"> <img src="newassets/images/thumbs/testimonial-img3.png" alt="Darlene Robertson">-->
<!--                <div class="">-->
<!--                  <h5 class="fw-medium text-dark-600 tw-mb-05">Kathryn Murphy</h5>-->
<!--                  <span class="fw-normal text-dark-500 tw-text-lg">Software Tester</span> </div>-->
<!--                <img src="newassets/images/icon/testimonial-icon1.png" alt="Quote Icon"> </div>-->
<!--            </div>-->
<!--            <p class="fw-normal text-dark-500 tw-text-lg tw-mb-6"> Our customers love the seamless, Reliable service,  and 24/7 support make transferring money  Trust us for your global payment needs! </p>-->
<!--            <span class="w-100 bg-neutral-05 h-005 d-block"></span>-->
<!--            <div class="d-flex align-items-center tw-gap-5 justify-content-between flex-wrap tw-mt-8">-->
<!--              <h4 class="fw-medium text-dark-600">4.5 - Excellent</h4>-->
<!--              <ul class="d-flex align-items-center tw-gap-1">-->
<!--                <li class="tw-text-6 text-warning-500"><i class="ph-fill ph-star"></i></li>-->
<!--                <li class="tw-text-6 text-warning-500"><i class="ph-fill ph-star"></i></li>-->
<!--                <li class="tw-text-6 text-warning-500"><i class="ph-fill ph-star"></i></li>-->
<!--                <li class="tw-text-6 text-warning-500"><i class="ph-fill ph-star"></i></li>-->
<!--                <li class="tw-text-6 text-warning-500"><i class="ph-fill ph-star-half"></i></li>-->
<!--              </ul>-->
<!--            </div>-->
<!--          </div>-->
<!--        </div>-->
<!--        <div class="swiper-slide" data-aos="fade-up" data-aos-duration="1200">-->
<!--          <div class="bg-white tw-px-8 tw-py-8 tw-rounded-xl w-100 h-100">-->
<!--            <div class="">-->
<!--              <div class="d-flex align-items-center justify-content-between tw-gap-3 flex-wrap tw-mb-6"> <img src="newassets/images/thumbs/testimonial-img2.png" alt="Darlene Robertson">-->
<!--                <div class="">-->
<!--                  <h5 class="fw-medium text-dark-600 tw-mb-05">Jenny Wilson</h5>-->
<!--                  <span class="fw-normal text-dark-500 tw-text-lg">Software Tester</span> </div>-->
<!--                <img src="newassets/images/icon/testimonial-icon1.png" alt="Quote Icon"> </div>-->
<!--            </div>-->
<!--            <p class="fw-normal text-dark-500 tw-text-lg tw-mb-6"> Our customers love the seamless, Reliable service,  and 24/7 support make transferring money  Trust us for your global payment needs! </p>-->
<!--            <span class="w-100 bg-neutral-05 h-005 d-block"></span>-->
<!--            <div class="d-flex align-items-center tw-gap-5 justify-content-between flex-wrap tw-mt-8">-->
<!--              <h4 class="fw-medium text-dark-600">4.5 - Excellent</h4>-->
<!--              <ul class="d-flex align-items-center tw-gap-1">-->
<!--                <li class="tw-text-6 text-warning-500"><i class="ph-fill ph-star"></i></li>-->
<!--                <li class="tw-text-6 text-warning-500"><i class="ph-fill ph-star"></i></li>-->
<!--                <li class="tw-text-6 text-warning-500"><i class="ph-fill ph-star"></i></li>-->
<!--                <li class="tw-text-6 text-warning-500"><i class="ph-fill ph-star"></i></li>-->
<!--                <li class="tw-text-6 text-warning-500"><i class="ph-fill ph-star-half"></i></li>-->
<!--              </ul>-->
<!--            </div>-->
<!--          </div>-->
<!--        </div>-->
<!--      </div>-->
<!--    </div>-->
<!--  </div>-->
<!--</section>-->



<!-- ======================= articles section end ===================== -->

<!-- ==================== Newsletter Two Section Start ====================== -->
<!--<div class="margin-block-end--162px z-2 overflow-hidden"  data-aos="fade-up" data-aos-duration="1000">-->
<!--  <div class="container">-->
<!--    <div class="bg-base-two-600 px-80 py-80 rounded-2">-->
<!--      <div class="d-flex align-items-center justify-content-between tw-gap-4 flex-wrap">-->
<!--        <div class="max-w-500">-->
<!--          <h5 class="text-white tw-mb-5">Newsletter</h5>-->
<!--          <h1 class="text-white cursor-big fw-normal">Subscribe To Our <br>-->
<!--            Newsletter</h1>-->
<!--        </div>-->
<!--        <div class="max-w-430 w-100">-->
<!--          <form action="#" class="tw-mb-8 position-relative w-100">-->
<!--            <input type="email" class="form-control bg-neutral-800 shadow-none border border-neutral-700 text-dark-600 rounded-pill tw-ps-6 tw-pe-13 focus-border-main-600 tw-h-12 text-dark-600 tw-placeholder-text-neutral-300 focus-tw-placeholder-text-hidden tw-placeholder-transition-2 w-100" placeholder="Enter Your Email">-->
<!--            <button type="submit" class="tw-w-9 tw-h-9 flex-center rounded-circle bg-base-two-600 text--white hover-bg-main-800 position-absolute top-50 tw--translate-y-50 tw-end-0 tw-me-2 tw-transition-04-secend"> <i class="ph ph-paper-plane-tilt"></i> </button>-->
<!--          </form>-->
<!--          <div class="d-flex align-items-center tw-gap-6 flex-wrap">-->
<!--            <div class="d-flex align-items-center"> <img src="newassets/images/thumbs/newsletter-img1.png" alt="Image" class="flex-shrink-0"> <img src="newassets/images/thumbs/newsletter-img2.png" alt="Image" class="margin-inline-start--20px flex-shrink-0"> <span class="bg-main-600 w-15 h-15 rounded-circle text-dark-600 d-flex align-items-center justify-content-center border-white margin-inline-start--20px flex-shrink-0">+15K</span> </div>-->
<!--            <div>-->
<!--              <h5 class="fw-normal text-white tw-mb-2">More than 15k active users!</h5>-->
<!--              <a href="contact" class="tw-text-lg fw-medium text-white d-flex align-items-center tw-gap-105"> Join them now <span><i class="ph-bold ph-caret-right"></i></span> </a> </div>-->
<!--          </div>-->
<!--        </div>-->
<!--      </div>-->
<!--    </div>-->
<!--  </div>-->
<!--</div>-->
<!-- ==================== Newsletter Two Section End ====================== -->
@include('website.footer')