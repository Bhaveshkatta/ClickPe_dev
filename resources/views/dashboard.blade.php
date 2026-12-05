@include('users/header')

<head>

</head>
<style>
  /* body {
    background: linear-gradient(
        135deg,
        #f5f7ff 0%,
        #eef2ff 50%,
        #2f68b2 100%
    );
} */
  /* body {
    background:
        radial-gradient(circle at top left,
            rgba(99,102,241,.12),
            transparent 35%),
        radial-gradient(circle at bottom right,
            rgba(59,130,246,.10),
            transparent 35%),
        #f8fafc;
} */

  /* body {
    background-color: #f8fafc;
    background-image:
        radial-gradient(#dbeafe 1px, transparent 1px);
    background-size: 20px 20px;
} */
  /* body{
    
    top:0;
    left:0;
    width:100%;
    height:100%;
    pointer-events:none;
    z-index:-1;

    background-image:
        radial-gradient(#5ecbff 2px, transparent 2px),
        radial-gradient(#5ecbff 1px, transparent 1px);

    background-size:200px 200px,120px 120px;
    background-position:0 0,60px 60px;
} */

  #particles {
    position: fixed;
    inset: 0;
    z-index: -1;
    overflow: hidden;
    pointer-events: none;
  }

  #particles span {
    position: absolute;
    border-radius: 50%;
    background: #6FA8FF;
    box-shadow: 0 0 18px rgba(111, 168, 255, .45);
    animation-name: floatParticle;
    animation-timing-function: ease-in-out;
    animation-iteration-count: infinite;
    will-change: transform;
  }

  @keyframes floatParticle {

    0% {
      transform: translate(0, 0) rotate(0deg);
    }

    25% {
      transform: translate(var(--x1), var(--y1)) rotate(90deg);
    }

    50% {
      transform: translate(var(--x2), var(--y2)) rotate(180deg);
    }

    75% {
      transform: translate(var(--x3), var(--y3)) rotate(270deg);
    }

    100% {
      transform: translate(0, 0) rotate(360deg);
    }

  }

  .bg-light-red {
    background: #88cbf82e ! IMPORTANT;
  }

  .bg-light-primary {
    --bs-bg-opacity: 1;
    background-color: rgb(243 187 147) !important;
  }

  .shop-name {
    font-size: 1.5em;
    /* Increase font size */
    color: #333;
    /* Dark color for text */
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
    /* Subtle shadow for depth */
    position: relative;
    overflow: hidden;
  }

  .shop-name span {
    color: white;
    /* Attractive color for the shop name */
    font-weight: bold;
    /* Bold text */
    position: relative;
  }

  .shop-name span::before {
    content: '';
    position: absolute;
    height: 100%;
    width: 100%;
    left: 0;
    top: 0;
    background: linear-gradient(90deg, rgba(255, 87, 34, 0.7), rgba(255, 235, 59, 0.7));
    z-index: -1;
    /* Behind the text */
    transform: skewX(-10deg);
    /* Skew effect */
  }

  /* Modern scrolling marquee animation */
  .scrolling-marquee {
    overflow: hidden;
    white-space: nowrap;
    position: relative;
    width: 100%;
    background: #ffff;
  }

  .scrolling-marquee span {
    display: inline-block;
    animation: scroll-left 20s linear infinite;
    padding-left: 100%;
    /* Start from right */
  }

  @keyframes scroll-left {
    0% {
      transform: translateX(100%);
    }

    100% {
      transform: translateX(-100%);
    }
  }

  .bbps-wrapper {
    background: #fff;
    border-radius: 14px;
    padding: 15px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, .08);
    margin-bottom: 10px;
  }

  .bbps-card {
    border-radius: 12px;
    border: 1px solid #edf0f5;
    background: #fff;
    cursor: pointer;
    transition: .3s;
    height: 85px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
  }

  .bbps-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, .10);
  }

  .bbps-icon-box {
    height: auto;
    padding: 0;
    margin-bottom: 6px;
  }

  .bbps-icon-box img {
    width: 30px;
    height: 30px;
  }

  .bbps-title {
    font-size: 15px;
    font-weight: 600;
    line-height: 16px;
    padding: 0 4px;
    min-height: auto;
  }

  #extraServices,
  .operator-extra {
    margin-top: 0 !important;
  }

  .more-btn,
  #bbpsMoreBtn,
  #operatorMoreBtn {
    height: 36px;
    border: none;
    border-radius: 30px;
    padding: 0 16px;
    font-size: 13px;
    font-weight: 600;
    color: #fff !important;
    background: linear-gradient(135deg, #4f46e5, #06b6d4);
    box-shadow: 0 4px 12px rgba(79, 70, 229, .25);
    transition: all .3s ease;
  }

  .more-btn:hover,
  #bbpsMoreBtn:hover,
  #operatorMoreBtn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(79, 70, 229, .35);
    color: #fff !important;
  }

  .operator-box .btn-outline-primary {
    height: 58px;
    border: 1px solid #e7eaf3;
    border-radius: 16px;

    background: linear-gradient(135deg, #4f46e5, #06b6d4);
    color: #1f2937;

    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;

    font-size: 14px;
    font-weight: 600;
    line-height: 18px;

    transition: all .25s ease;
    box-shadow: 0 5px 15px rgba(0, 0, 0, .04);
  }

  .operator-box .btn-outline-primary:hover {
    background: linear-gradient(135deg, #2906ED, #5B3BFF);
    color: #fff;
    border-color: transparent;

    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(41, 6, 237, .20);
  }

  .carousel-inner img {
    height: 420px;
    object-fit: cover;
    border-radius: 14px;
  }

  .carousel-control-prev-icon,
  .carousel-control-next-icon {
    filter: invert(1);
  }

  .report-badge {
    display: inline-flex;
     /* flex-direction:column; */
    align-items: center;
    gap: 4px;
    padding: 20px 20px;
    /* margin: 2px; */
    border-radius: 20px;
   background: linear-gradient(135deg, #4f46e5, #06b6d4);
    color: #fff;
    font-size: 17px;
    font-weight: 600;
    white-space: nowrap;
    line-height: 1.2;
  }

  .report-badge .amount {
    background: #fff;
    /* margin-top:3px; */
    color: #212529;
    border-radius: 20px;
    padding: 4px 4px;
    font-size: 15px;
    font-weight: 700;
  }

  @media (max-width:576px) {
    .report-badge {
      margin-bottom: 7px;
      padding: 10px 10px;
      /* flex-direction:column; */
      border-radius: 10px;
      font-size: 10px;
      gap: 3px;
    }

    .report-badge .amount {
      font-size: 9px;
      margin-top:1px;
      padding: 1px 4px;
    }
  }

  /*.bg-light-info {*/

  /*    background-color:  #88cbf82e ! IMPORTANT;;*/
  /*}*/
</style>

<div class="container-fluid pt-5 pb-0">
  <div class="mt-4" style="padding: 0 15px ; display: flex;">

    <div class="scrolling-marquee header-news mt-4" style="padding:4px 10px;
                    line-height:1.2;">

      <span>{{$news}}</span>

    </div>

  </div>
</div>
@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    {{session('success')}}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

@if(session('warning'))
  <div class="alert alert-warning alert-dismissible fade show" role="alert">
    {{session('warning')}}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif
@if(session('error'))
  <div class="alert alert-danger alert-dismissible fade show" role="alert">
    {{session('error')}}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<div class="modal fade" id="welcomeModal" tabindex="-1" aria-labelledby="welcomeModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="welcomeModalLabel">Welcome</h5>
        <!-- Close button (cross) -->
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <div class="rounded-circle overflow-hidden mb-3">
          <img src="{{url('assets')}}/dist/images/profile/user-1.jpg" alt="" width="40" height="40">
        </div>
        <h5 class="fw-semibold mb-0 fs-5">{{$offer}}!</h5>
      </div>
    </div>
  </div>
</div>

<div class="container-fluid pt-2">
  <div class="row">
    <div class="col-lg-12 d-flex align-items-stretch">
      <div class="card w-100 bg-light-info overflow-hidden shadow-none">
        <div class="card-body position-relative">
          <div class="row">
            <div class="col-sm-7">
              <div class="d-flex align-items-center mb-3 mt-0">


                <div class="rounded-circle overflow-hidden me-6">
                  <img src="{{$profileImage}}" alt="" width="40" height="40">
                </div>
                <h5 class="fw-semibold mb-0 fs-5 text-white">Welcome back <br/> <span>{{$name}} !</span></h5>
                <p class="shop" style="padding-left:  15% !important;"> </p>

              </div>

              <!-- <div class="d-flex align-items-center">
                <div class="border-end pe-4 border-muted border-opacity-10">
                  <p class="mb-0 text-white">Wallet Balance</p>
                  <h3 class="mb-1 fw-semibold fs-8 d-flex align-content-center text-white">
                    ₹{{ number_format((float) $walletBalance, 2) }}</h3>



                </div>
              </div> -->
              <div class="row g-2">

                <!-- Wallet Box -->
                <!-- <div class="col-auto operator-box rounded-0 mb-2 mt-0">
                  <button type="button" class=" btn btn-outline-primary border-0 w-100 position-relative"
                    style=" min-width:100px; height:40px; border-radius:10px;">

                    <span class="text-white" style="font-size:10px;">Wallet Balance <br> ₹{{ number_format((float) $walletBalance, 2) }}</span>

                  
                  </button>
                </div> -->

                <div class="d-flex flex-wrap align-items-center">

                  <span class="report-badge">
                    Wallet 
                    <!-- <br> -->
                    <span class="amount">
                      ₹{{ number_format((float) $walletBalance, 2) }}
                    </span>
                  </span>

                  @foreach($dayRep as $rep)
                    <span class="report-badge">
                      {{ $rep->type }}
                      <span class="amount">
                        ₹{{ number_format((float) $rep->total_amount, 2) }}
                      </span>
                    </span>
                  @endforeach

                </div>

                <!-- Daily Report Boxes -->
                <!-- @foreach ($dayRep as $rep)

                  <div class="col-auto ms-4 operator-box">
                    <button type="button" class="btn btn-outline-primary border-0 w-100 position-relative"
                      style=" min-width:170px; height:60px;">

                      
                      <span class="text-white" style="font-size:12px;">{{$rep->type}}</span>
                      <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success">
                        ₹{{ $rep->total_amount }}
                      </span>
                    </button>
                  </div>
                @endforeach -->

              </div>
            </div>
            <div class="col-sm-5">
              <div class="dashboard">
                <h5 class="shop-name text-white">Firm - {{ $shopname }}</h5>
              </div>
              <div class="welcome-bg-img mb-n7 text-end">

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>






  <!-- @foreach ($dayRep as $rep)
    <div class="col-2">
      <button type="button" style="background-color:#17bdf9;" class="btn btn-info  position-relative">
        <span style="font-size:10px;">{{ $rep->type }}</span>
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success">
          R.{{ $rep->total_amount }}
          <span class="visually-hidden"></span>
        </span>
      </button>
    </div>
  @endforeach -->
  <br>

  <div id="bbps-content" class="row g-4 align-items-stretch">
    <div id="particles"></div>

    <!-- LEFT -->
    <div class="col-lg-6">

      <!-- Recharge Operators -->
      @if($user->recharge == 1)
        <div class="bbps-wrapper p-3 bg-white rounded shadow-lg">

          <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0">Mobile Recharge</h4>
            <!-- <button class="btn btn-sm btn-outline-primary" id="operatorMoreBtn">
                            More
                          </button> -->
          </div>

          <!-- @php
                              $filteredOperators = $operators->where('api_mode', 2)->values();
                            @endphp -->
          @php
            $displayOperators = [];


            foreach ($operators as $op) {

              if ($op->operator_name == 'Bsnl') {
                $displayOperators['Bsnl'] = $op;
              }

              if ($op->operator_name == 'vodafone') {
                $displayOperators['VI'] = $op;
              }

              if ($op->operator_name == 'Airtel') {
                $displayOperators['Airtel'] = $op;
              }

              if ($op->operator_name == 'Jio') {
                $displayOperators['Jio'] = $op;
              }
            }
          @endphp


          <div class="row g-2">

            @foreach($displayOperators as $label => $operator)

              <div class="col-6 col-md-4 operator-box">
                <a href="{{ url('mobile-recharge') }}?operator={{ urlencode($operator->operator_name) }}"
                  class="btn btn-outline-primary w-100">

                  <div class="text-white">{{ $label }}</div>

                </a>

              </div>

            @endforeach

          </div>

        </div>
      @endif


      <!-- Banking -->
      <div class="bbps-wrapper p-3 bg-white rounded shadow-lg">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h4 class="fw-bold mb-0">DTH Recharge</h4>
        </div>

        @php
          $dthOperators = $operators->where('category', 'DTH');
        @endphp

        <div class="row g-2">
          @foreach($dthOperators as $operator)
            @if($operator->operator_name != 'Reliance Big Tv')
              <div class="col-6 col-md-4 operator-box">
                <a href="{{ url('mobile-recharge') }}?operator={{ urlencode($operator->operator_name) }}"
                  class="btn btn-outline-primary w-100">
                  <div class="text-white">
                    {{ $operator->operator_name }}
                  </div>
                </a>
              </div>
            @endif
          @endforeach
        </div>
      </div>


      <!-- BBPS -->
      @if($user->bbps == 1)
        <div class="bbps-wrapper p-3 bg-white rounded shadow-lg  mb-2">

          <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0">BBPS Services</h4>
            <button class="btn btn-sm btn-outline-primary" id="bbpsMoreBtn">
              More
            </button>
          </div>

          <div class="row g-2">
            @php
              $topServices = [
                'Electricity',
                'Loan EMI',
                'Water',
                'Gas Cylinder',
                'Insurance',
                'Broadband'
              ];
            @endphp

            @foreach($results as $result)

              <div
                class="col-6 col-md-4 col-lg-3 service-item
                                                          {{ !in_array($result->name, $topServices) ? 'bbps-extra d-none' : '' }}"
                data-key="{{$result->cat_key}}">

                <div class="card bbps-card h-100 shadow-lg">

                  <div class="bbps-icon-box">
                    <a href="{{route('bbps.fetch_by_cat', [$result->cat_key])}}">
                      <img src="{{$result->icon}}" class="card-img-top rounded-0" alt="{{$result->name}}">
                    </a>
                  </div>

                  <div class="bbps-title">
                    <h6 class="fw-semibold fs-4 font-weight-bold">
                      {{$result->name}}
                    </h6>
                  </div>

                </div>

              </div>

            @endforeach

            <!-- FASTAG MANUAL CARD -->
            <div class="col-6 col-md-4 col-lg-3 service-item">
              <a href="/subscription/fastag" style="text-decoration:none;color:inherit;">
                <div class="card bbps-card shadow-lg h-100">

                  <div class="bbps-icon-box">

                    <!-- <img src="{{$results[0]->icon ?? ''}}" alt="FASTag"> -->
                    <!-- <img src="{{$results->where('name','Electricity')->first()->icon ?? ''}}" alt="FASTag"> -->
                    <img src="https://static.instantpay.in/assets/logo/products/C10.svg" alt="FASTag">
                  </div>

                  <div class="bbps-title">
                    FASTag
                  </div>

                </div>
              </a>
            </div>

          </div>

        </div>

        <!-- Banking -->

        <div class="bbps-wrapper p-3 bg-white rounded shadow-lg  mb-2">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0">Banking Services</h4>

          </div>
          <!-- <img src="/assets/images/ComingSoon.jpg"  width="530px" height="400px" alt="Logo"> -->
          <!-- <img src="/assets/dist/images/new-folder/aeps-blue.png"> -->
          <div class="row">
            <div class="col-6 col-md-4 col-lg-3 service-item ">
              <div class="card bbps-card shadow-lg h-100 ">

                <div class="bbps-icon-box " style="text-decoration:none;color:inherit;">
                  <img src="/assets/dist/images/new-folder/aeps.png">
                </div>
                <div class="bbps-title">
                  AEPS
                </div>

              </div>
            </div>

            <div class="col-6 col-md-4 col-lg-3 service-item ">
              <div class="card bbps-card shadow-lg h-100">

                <div class="bbps-icon-box " style="text-decoration:none;color:inherit;">
                  <img src="/assets/dist/images/new-folder/Group 144.png">
                </div>
                <div class="bbps-title text-center">
                  Money Transfer
                </div>

              </div>
            </div>
          </div>
          <div class="row mt-2">
            <div class="col-6 col-md-4 col-lg-3 service-item ">
              <div class="card bbps-card shadow-lg h-100 ">

                <div class="bbps-icon-box my-1" style="text-decoration:none;color:inherit;">
                  <img src="/assets/dist/images/new-folder/payout-blue.png">
                </div>
                <div class="bbps-title text-center">
                  UPI Withdrawal
                </div>

              </div>
            </div>

            <div class="col-6 col-md-4 col-lg-3 service-item ">
              <div class="card bbps-card shadow-lg h-100">

                <div class="bbps-icon-box" style="text-decoration:none;color:inherit;">
                  <img src="/assets/dist/images/new-folder/emi-payment.png">
                </div>
                <div class="bbps-title">
                  Cash Deposit
                </div>

              </div>
            </div>
          </div>

        </div>
      @endif



    </div>


    <!-- RIGHT -->
    <div class="col-lg-6 d-flex">

      <div class="banner-wrapper w-100">

        <div id="imageCarousel" class="carousel slide" data-bs-ride="carousel">

          <div class="carousel-indicators">

            @foreach ($banner as $key => $item)

              <button type="button" data-bs-target="#imageCarousel" data-bs-slide-to="{{ $key }}"
                class="{{ $key == 0 ? 'active' : '' }}">
              </button>

            @endforeach

          </div>

          <div class="carousel-inner">

            @foreach ($banner as $key => $item)

              <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">

                <img src="{{ $item->image }}" class="w-100" alt="Banner {{ $key + 1 }}">

              </div>

            @endforeach

          </div>

          <!-- arrows -->
          <button class="carousel-control-prev" type="button" data-bs-target="#imageCarousel" data-bs-slide="prev">

            <span class="carousel-control-prev-icon"></span>

          </button>

          <button class="carousel-control-next" type="button" data-bs-target="#imageCarousel" data-bs-slide="next">

            <span class="carousel-control-next-icon"></span>

          </button>

        </div>

      </div>

    </div>

  </div>

  <div class="btnextraServices">

  </div>
</div>

</div>


<script>
  document.addEventListener('DOMContentLoaded', function () {
    // Show the modal when the page loads
    var welcomeModal = new bootstrap.Modal(document.getElementById('welcomeModal'), {
      keyboard: true
    });
    welcomeModal.show();

    // Auto close the modal after 3 seconds
    setTimeout(function () {
      welcomeModal.hide();
    }, 3000); // 3000 milliseconds = 3 seconds
  });
</script>

<script>

  $(document).ready(function () {

    // BBPS MORE / LESS
    $('#bbpsMoreBtn').click(function () {

      $('.bbps-extra').toggleClass('d-none');

      $(this).text(
        $('.bbps-extra:first').hasClass('d-none')
          ? 'More'
          : 'Less'
      );

    });

    // OPERATOR MORE / LESS
    $('#operatorMoreBtn').click(function () {

      $('.operator-extra').toggleClass('d-none');

      $(this).text(
        $('.operator-extra:first').hasClass('d-none')
          ? 'More'
          : 'Less'
      );

    });

  });

</script>
<script>
  const container = document.getElementById("particles");

  const total = 80;

  for (let i = 0; i < total; i++) {

    const dot = document.createElement("span");

    // Bigger dots
    // const size=Math.random()*10+6; // 6px - 16px
    const size = Math.random() * 18 + 14; // 14px - 32px

    dot.style.width = size + "px";
    dot.style.height = size + "px";

    dot.style.left = Math.random() * 100 + "%";
    dot.style.top = Math.random() * 100 + "%";

    dot.style.opacity = (Math.random() * 0.35 + 0.15);

    // Much slower
    dot.style.animationDuration = (45 + Math.random() * 35) + "s";

    dot.style.animationDelay = (-Math.random() * 50) + "s";

    // Random movement
    dot.style.setProperty("--x1", (Math.random() * 300 - 150) + "px");
    dot.style.setProperty("--y1", (Math.random() * 300 - 150) + "px");

    dot.style.setProperty("--x2", (Math.random() * 400 - 200) + "px");
    dot.style.setProperty("--y2", (Math.random() * 400 - 200) + "px");

    dot.style.setProperty("--x3", (Math.random() * 350 - 175) + "px");
    dot.style.setProperty("--y3", (Math.random() * 350 - 175) + "px");

    container.appendChild(dot);

  }
</script>

@include('users/footer');