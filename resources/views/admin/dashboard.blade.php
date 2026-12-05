@include('admin.header')


<style>
    .page-wrapper .page-content {
        background: linear-gradient(135deg, #fdfbfb, #ebedee) !important;
    }
    


    /* Common Card */
    .report-card.BG {

        border: none !important;
        border-radius: 20px;

        color: white;

        overflow: hidden;

        position: relative;

        box-shadow:
            0 12px 30px rgba(0, 0, 0, .15);

        transition: .35s ease;

    }


    /* Hover */

    .report-card.BG:hover {

        transform: translateY(-8px);

        box-shadow:
            0 20px 40px rgba(0, 0, 0, .25);

    }



    /* Different Color Cards */

    /* BBPS */
    .report-card:nth-child(1) .BG,
    .col-lg-3:nth-child(1) .report-card {

        background: linear-gradient(135deg, #667eea, #764ba2) !important;

    }


    /* DMT */
    .col-lg-3:nth-child(2) .report-card {

        background: linear-gradient(135deg, #11998e, #38ef7d) !important;

    }


    /* Recharge */
    .col-lg-3:nth-child(3) .report-card {

        background: linear-gradient(135deg, #f7971e, #ffd200) !important;

    }


    /* Commission */
    .col-lg-3:nth-child(4) .report-card {

        background: linear-gradient(135deg, #fc466b, #3f5efb) !important;

    }


    /* Users */
    .col-lg-3:nth-child(5) .report-card {

        background: linear-gradient(135deg, #00c6ff, #0072ff) !important;

    }

    /* .col-lg-3:nth-child(6) .report-card{
    background: linear-gradient(135deg, #4facfe, #0061ff) !important;
}
.col-lg-3:nth-child(7) .report-card{
    background: linear-gradient(135deg, #00c853, #64dd17) !important;
} */

    /* Wallet */
    .col-md-3 .report-card {

        background: linear-gradient(135deg, #ee0979, #ff6a00) !important;

    }



    /* Text */

    .report-card p,
    .report-card h5,
    .report-card h3 {

        color: white !important;

    }



    /* Icon Box */

    .report-main-icon {

        width: 70px;
        height: 70px;

        border-radius: 50%;

        background: rgba(255, 255, 255, .25) !important;

        backdrop-filter: blur(10px);

        display: flex;

        align-items: center;

        justify-content: center;

        box-shadow:
            0 8px 20px rgba(0, 0, 0, .2);

    }



    /* Icon */

    .report-main-icon img {

        width: 40px;
        height: 40px;

        filter: brightness(0) invert(1);

    }



    /* Card Shine Effect */

    .report-card.BG::after {

        content: "";

        position: absolute;

        width: 120px;
        height: 120px;

        right: -40px;
        top: -40px;

        background: rgba(255, 255, 255, .18);

        border-radius: 50%;

    }





    /* Table Main Card */
    .card.h-100,
    .table-responsive {

        border-radius: 20px;

    }


    /* Table Header Card */
    .card-header {

        background: linear-gradient(135deg, #667eea, #764ba2) !important;

        color: #fff;

        border: none;

        padding: 18px 25px;

    }


    .card-header h4 {

        font-size: 20px;

        font-weight: 700;

    }



    /* Table */

    .table {

        border-collapse: separate;

        border-spacing: 0 8px;

        margin-bottom: 0;

    }





    /* Buttons */

    .btn-info {

        background:
            linear-gradient(135deg, #06b6d4, #2563eb) !important;

        border: none;

        border-radius: 25px;

        padding: 7px 18px;

        font-weight: 600;

    }



    .btn-info:hover {

        transform: scale(1.05);

    }



    /* Status Badge */

    .badge.bg-warning {

        background:
            linear-gradient(135deg, #f59e0b, #f97316) !important;

        color: #fff !important;

        padding: 7px 15px;

        border-radius: 20px;

    }



    /* Mobile */

    @media(max-width:768px) {

        .table {
            min-width: 900px;
        }
    }

    .row,
.card{
    position:relative;
    z-index:2;
}

#particles{
    position: fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    overflow:hidden;
    z-index:0;
    pointer-events:none;
}

#particles span{
    position:absolute;
    border-radius:50%;
    background:rgba(255,255,255,.25);
    animation: floatParticle linear infinite;
}

@keyframes floatParticle{
    0%{
        transform:translate(0,0);
    }
    33%{
        transform:translate(var(--x1),var(--y1));
    }
    66%{
        transform:translate(var(--x2),var(--y2));
    }
    100%{
        transform:translate(var(--x3),var(--y3));
    }
}
</style>

<div id="particles"></div>
<div class="row">
     <div class="col-lg-12">
        <div class="row justify-content-center shadow-lg p-3">
            <div class="col-md-6 col-lg-3">
                <div class="card report-card BG ">
                    <div class="card-body">
                        <div class="row d-flex justify-content-center">
                            <div class="col">
                                <p class="text-dark mb-0 fw-semibold" style="font-size: 15px;">BBPS</p>
                                <h5 style="font-size: 15px; font-weight: bold;">
                                    Today ₹ {{$todayBbps}} | Monthly ₹ {{$monthBbps}} | Yearly ₹ {{$yearBbps}}
                                </h5>


                            </div>
                            <div class="col-auto align-self-center">
                                <div class="report-main-icon bg-light-alt">
                                    <img src="{{url('assets')}}/dist/images/admin-icon/bbps_report.png">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="col-md-6 col-lg-3">
                <div class="card report-card BG">
                    <div class="card-body">
                        <div class="row d-flex justify-content-center">
                            <div class="col">
                                <p class="text-dark mb-0 fw-semibold" style="font-size: 15px;">DMT</p>
                                <h5 style="font-size: 15px; font-weight: bold;">
                                    Today ₹ {{$todayDmt}} | Monthly ₹ {{$monthDmt}} | Yearly ₹ {{$yearDmt}}
                                </h5>
                            </div>
                            <div class="col-auto align-self-center">
                                <div class="report-main-icon bg-light-alt">
                                    <img src="{{url('assets')}}/dist/images/admin-icon/dmt.png">
                                </div>
                            </div>
                        </div>
                    </div><!--end card-body-->
                </div><!--end card-->
            </div> <!--end col-->

            <div class="col-md-6 col-lg-3">
                <div class="card report-card BG">
                    <div class="card-body">
                        <div class="row d-flex justify-content-center">
                            <div class="col">
                                <p class="text-dark mb-0 fw-semibold" style="font-size: 15px;">Recharge</p>
                                <h5 style="font-size: 15px; font-weight: bold;">
                                    MOBILE ₹ {{$todayMobile}} | DTH ₹ {{$todayDth}}
                                </h5>
                            </div>

                            <div class="col-auto align-self-center">
                                <div class="report-main-icon bg-light-alt">
                                    <img src="{{url('assets')}}/dist/images/admin-icon/mobile-prepaid.png">
                                </div>
                            </div>
                        </div>
                    </div><!--end card-body-->
                </div><!--end card-->
            </div> <!--end col-->





            <div class="col-md-6 col-lg-3">
                <div class="card report-card BG">
                    <div class="card-body">
                        <div class="row d-flex justify-content-center">
                            <div class="col">

                                <p class="text-dark mb-0 fw-semibold" style="font-size: 15px;">Commission</p>
                                <h5 style="font-size: 15px; font-weight: bold;">
                                    Today ₹ {{$todayCommission}} | Monthly ₹ {{$monthlyCommission}}
                                </h5>

                            </div>
                            <div class="col-auto align-self-center">
                                <div class="report-main-icon bg-light-alt">
                                    <img src="{{url('assets')}}/dist/images/admin-icon/comission.png">
                                </div>
                            </div>
                        </div>
                    </div><!--end card-body-->
                </div><!--end card-->
            </div> <!--end col-->

            <div class="col-md-6 col-lg-3">
                <div class="card report-card BG">
                    <div class="card-body">
                        <div class="row d-flex justify-content-center">
                            <div class="col">
                                <p class="text-dark mb-0 fw-semibold" style="font-size: 15px;">Total Users
                                    {{$totalUsers}}
                                </p>
                                <h5 style="font-size: 15px; font-weight: bold;">
                                    Active <i class="fa-solid fa-user"></i> {{$activeUsers}} | Deactive <i
                                        class="fa-solid fa-user"></i> {{$deactiveUsers}}
                                </h5>
                            </div>

                            <div class="col-auto align-self-center">
                                <div class="report-main-icon bg-light-alt">
                                    <img src="{{url('assets')}}/dist/images/admin-icon/user-02.png">
                                </div>
                            </div>
                        </div>
                    </div><!--end card-body-->
                </div><!--end card-->
            </div> <!--end col-->

            <div class="col-md-3">
                <div class="card report-card BG">
                    <div class="card-body">
                        <div class="row d-flex justify-content-center">
                            <div class="col">
                                <p class="text-dark mb-0 fw-semibold">Total Wallet</p>
                                <h3 class="m-0">&#8377; {{$totalUserWallet}}</h3>
                            </div>
                            <div class="col-auto align-self-center">
                                <div class="report-main-icon bg-light-alt">
                                    <img src="{{url('assets')}}/dist/images/admin-icon/wallet.png">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!--end col-->



        </div><!--end row-->

    </div>

   
    <div class="row justify-content-center g-4 my-4">

        <!-- Pending KYC -->
        <div class="col-md-6 col-lg-4 mb-4 my-4">
            <a href="{{ url('user-pending-kyc/pending') }}" class="text-decoration-none">
                <div class="card BG shadow-lg h-100"
                    style="cursor:pointer;  background: linear-gradient(135deg, #00c853, #64dd17); border-radius:18px;">
                    <div class="card-body">
                        <div class="row d-flex justify-content-between align-items-center">

                            <div class="col">
                                <p class="text-white mb-1 fw-semibold" style="font-size:15px;">
                                    Pending KYC
                                </p>

                                <h2 class="fw-bold text-danger mb-0">
                                    {{ $pendingKyc->count() }}
                                </h2>

                                <small class="text-white">
                                    Request{{ $pendingKyc->count() != 1 ? 's' : '' }}
                                </small>
                            </div>

                            <div class="col-auto">
                                <div class="report-main-icon bg-light-alt rounded-circle p-2">
                                    <img src="{{ url('assets') }}/dist/images/admin-icon/kyc.png" alt="KYC" width="40">
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Pending Fund Request -->
        <div class="col-md-6 col-lg-4 mb-4 my-4">
            <a href="{{ url('topup-requests/pending') }}" class="text-decoration-none">
                <div class="card BG shadow-lg h-100"
                    style="cursor:pointer;  background: linear-gradient(135deg, #621e07, #e14b4b);border-radius:18px; ">
                    <div class="card-body">
                        <div class="row d-flex justify-content-between align-items-center">

                            <div class="col">
                                <p class="text-white mb-1 fw-semibold" style="font-size:15px;">
                                    Pending Fund Requests
                                </p>

                                <h2 class="fw-bold text-warning mb-0">
                                    {{ $topups->count() }}
                                </h2>

                                <small class="text-white">
                                    Request{{ $topups->count() != 1 ? 's' : '' }}
                                </small>
                            </div>

                            <div class="col-auto">
                                <div class="report-main-icon bg-light-alt rounded-circle p-2">
                                    <img src="{{ url('assets') }}/dist/images/admin-icon/wallet.png" alt="Wallet"
                                        width="40">
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-4 mb-4 my-4">
            <a href="{{ url('user-tickets/pending') }}" class="text-decoration-none">
                <div class="card BG shadow-lg h-100"
                    style="cursor:pointer; background: linear-gradient(135deg, #dbde16, #302b4b); border-radius:18px;">

                    <div class="card-body">
                        <div class="row d-flex justify-content-between align-items-center">

                            <div class="col">
                                <p class="text-white mb-1 fw-semibold" style="font-size:15px;">
                                    Pending Tickets
                                </p>

                                <h2 class="fw-bold text-white mb-0">
                                    {{ $pendingTickets }}
                                </h2>

                                <small class="text-white">
                                    Ticket{{ $pendingTickets != 1 ? 's' : '' }}
                                </small>
                            </div>

                            <div class="col-auto">
                                <div class="report-main-icon bg-light-alt rounded-circle p-2">
                                    <img src="{{ url('assets') }}/dist/images/admin-icon/support.png" alt="Tickets"
                                        width="40">
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </a>
        </div>
    </div>
</div>

<script>
  const container = document.getElementById("particles");
  
  const total = 80;
  console.log(container);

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
@include('admin.footer')