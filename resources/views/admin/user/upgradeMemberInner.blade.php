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

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.10.0/js/bootstrap-select.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.10.0/css/bootstrap-select.min.css"
        rel="stylesheet" />

    <style>
        body {
            background: #F8F8F8;
        }

        .page-wrapper .page-content {
            background: #F8F8F8;
        }

        .left-sidenav-menu li>a {
            color: #000;
            font-weight: bold;
        }

        .navbar-custom {
            background: #00aff0 !important;
        }

        .navbar-custom .nav-link {
            color: #fff !important;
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
            color: #000 !important;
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
                width: 120px;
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
                                <h4 class="card-title">Upgrade Member</h4>
                            </div>
                            <div class="card-body p-6">
                                <div class="form-validation">
                                    <form class="needs-validation" novalidate>
                                        <div class="row">
                                            <div class="col-xl-12">
                                                <div class="mb-3 row">
                                                    <label class="col-lg-3 col-form-label text-start text-lg-end"
                                                        for="validationCustom02">
                                                        Select User
                                                    </label>
                                                    <div class="col-lg-9">
                                                        <select class="form-control selectpicker" id="user"
                                                            data-live-search="true">
                                                            <option value="">Select User</option>
                                                            @foreach($userDetails as $user)
                                                                <option value="{{$user->userId}}"> {{ $user->userName }} /
                                                                    {{ $user->phone }} / {{ $user->userabc }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <!--Date Picker for custom date-->
                                                <div class="mb-3 row" id="dateDiv">
                                                    <label
                                                        class="col-lg-3 col-form-label datepicker text-start text-lg-end"
                                                        for="validationCustom03">Package</label>
                                                    <div class="col-lg-3">
                                                        <input type="text" class="form-control" id="packageName"
                                                            required readonly="">
                                                    </div>
                                                    <label
                                                        class="col-lg-3 col-form-label datepicker text-start text-lg-end"
                                                        for="validationCustom03">Role</label>
                                                    <div class="col-lg-3">
                                                        <input type="text" class="form-control" id="roleName" required
                                                            readonly="">
                                                    </div>
                                                </div>
                                                <div class="mb-3 row">
                                                    <label class="col-lg-3 col-form-label text-start text-lg-end"
                                                        for="validationCustom03">Upgrade Package
                                                    </label>
                                                    <div class="col-lg-3">
                                                        <select class="form-control" id="upPackage">

                                                        </select>
                                                    </div>
                                                    <label class="col-lg-3 col-form-label text-start text-lg-end"
                                                        for="validationCustom03">Upgrade Role
                                                    </label>
                                                    <div class="col-lg-3">
                                                        <select class="form-control" id="upRole">

                                                        </select>
                                                    </div>
                                                </div>
                                                <!-- <div class="row">
                                           <label class="col-lg-3 col-form-label" for="validationCustom03">
                                           </label>
                                           <div class="col-lg-3">
                                              <button type="button" class="btn btn-primary upgradePackage">Upgrade Package</button>
                                           </div>
                                           <label class="col-lg-3 col-form-label" for="validationCustom03">
                                           </label>
                                           <div class="col-lg-3">
                                              <button type="button" class="btn btn-info upgradeRole">Upgrade Role</button>
                                           </div>
                                        </div> -->

                                                <div class="row justify-content-center">

                                                    <div class="col-12 col-md-6 col-lg-4 mb-2 mb-md-0">
                                                        <button type="button"
                                                            class="btn btn-primary upgradePackage w-100">
                                                            Upgrade Package
                                                        </button>
                                                    </div>

                                                    <div class="col-12 col-md-6 col-lg-4">
                                                        <button type="button" class="btn btn-info upgradeRole w-100">
                                                            Upgrade Role
                                                        </button>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

<script>
    $(function () {
        $('.selectpicker').selectpicker();
    });

    var allUser = @json($userDetails);
    var allPackage = @json($allPackage);
    var allRole = @json($allRole);
    // console.log("allUser",allUser)
    // console.log("allPackage",allPackage)
    // console.log("allRole",allRole)
    $("#user").on('change', function () {
        var userId = $("#user").val();
        // console.log("Selected User:", userId);
        $.each(allUser, function (index, allUser) {
            if (userId == allUser.userId) {
                // console.log("User Data:", user);
                $("#packageName").val(allUser.Package);
                $("#roleName").val(allUser.roleName);
                /*Upgrade details*/
                var roleId;
                $.each(allRole, function (index, allRole) {
                    if (allUser.roleName == allRole.name) {
                        roleId = allRole.id;
                    }
                    // console.log("Role ID:", roleId);
                })
                $("#upRole").empty();
                $("#upPackage").empty();

                //                 console.log($("#upRole").html());
                // console.log($("#upPackage").html());

                // console.log("Packages:", allPackage);
                // console.log("Roles:", allRole);
                // $.each(allRole, function (index, allRole) {
                //     if (roleId > allRole.id) {
                //         var newOption = $("<option>", {
                //             value: allRole.id,
                //             text: allRole.name
                //         });
                //         $("#upRole").append(newOption);
                //     }
                // })
                $.each(allRole, function (index, role) {

                    if (role.id != roleId) {

                        var newOption = $("<option>", {
                            value: role.id,
                            text: role.name
                        });

                        $("#upRole").append(newOption);
                    }

                });
                $.each(allPackage, function (index, allPackage) {
                    if (roleId == allPackage.role) {
                        var newOption = $("<option>", {
                            value: allPackage.id,
                            text: allPackage.name
                        });
                        $("#upPackage").append(newOption);
                    }
                })
            }
        });
    })
    $(".upgradeRole").click(function () {
        var user = $("#user").val();
        var role = $("#upRole").val();
        if (user == "" || user == null || role == "" || role == null) {
            info('Please send valid data');
            return;
        }
        var $button = $(this);
        var previous = $button.html();
        $button.html('Waiting!!');
        $button.prop('disabled', true);
        $.ajax({
            url: '/admin-submit-upgrade-member/role',
            method: 'post',
            data: {
                "user": user,
                "data": role,
                "_token": "{{csrf_token()}}"
            },
            success: function (data) {
                $button.html(previous);
                $button.prop('disabled', false);
                if (data.status == 'SUCCESS') {
                    successReload(data.message);
                }
                else {
                    error(data.message);
                }
            }
        })
    })
    $(".upgradePackage").click(function () {
        var user = $("#user").val();
        var pkg = $("#upPackage").val();
        if (user == "" || user == null || pkg == "" || pkg == null) {
            info('Please send valid data');
            return;
        }
        var $button = $(this);
        var previous = $button.html();
        $button.html('Waiting!!');
        $button.prop('disabled', true);
        $.ajax({
            url: '/admin-submit-upgrade-member/package',
            method: 'post',
            data: {
                "user": user,
                "data": pkg,
                "_token": "{{csrf_token()}}"
            },
            success: function (data) {
                $button.html(previous);
                $button.prop('disabled', false);
                if (data.status == 'SUCCESS') {
                    successReload(data.message);
                }
                else {
                    error(data.message);
                }
            }
        })
    })
</script>


</head>