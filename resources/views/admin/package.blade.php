@include('admin.header')
<style>
    #loader {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(255,255,255,0.7);
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
}

.simple-loader {
    width: 45px;
    height: 45px;
    border: 5px solid #ddd;
    border-top: 5px solid #4c86f9;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    100% {
        transform: rotate(360deg);
    }
}


    @keyframes scale {

        0%,
        40%,
        100% {
            transform: scaleY(0.05);
        }

        20% {
            transform: scaleY(1);
        }
    }
</style>
<div class="row">
            <div class="col-lg-6 ">
              <div class="card ">
                   <div class="card-header">
                        <h4 class="card-title">Create Package</h4>
                    </div>
                <div class="card-body p-4">
                    <div class="form-validation">
                                         <form class="needs-validation" novalidate >
                                <div class="row">
                                    <div class="col-xl-12">
                                        
                                        <div class="mb-3 row">
                                            <label class="col-lg-4 col-form-label text-start text-lg-end" for="validationCustom02">Select Role<!--<span
                                                    class="text-danger">(optional)</span>-->
                                            </label>
                                            <div class="col-lg-8">
                                                <select class="form-control text-start text-lg-end" id="selectRole">
                                                    @foreach($roles as $role)
                                                        <option value="{{$role->id}}">{{$role->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3 row">
                                            <label class="col-lg-4 col-form-label text-start text-lg-end" for="validationCustom03">Package Name
                                            </label>
                                            <div class="col-lg-8">
                                                <input type="text" class="form-control " id="createPackage" placeholder="Enter package name" required>
												<div class="invalid-feedback">
													Enter package name
												</div>
                                            </div>
                                        </div>
                                        
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="mb-3 row">
                                            <label class="col-lg-3 col-form-label" for="validationCustom02"></label>
                                            <div class="col-lg-6">
                                                <button class="btn btn-outline-primary w-10 create-package">Create Package</button>
                                            </div>
                                        </div>
                </div>
              </div> 
            </div>
            <div class="col-lg-6 ">
              <div class="card ">
                   <div class="card-header">
                        <h4 class="card-title">Packages List</h4>
                    </div>
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table id="" class="table border table-striped table-bordered display text-nowrap">
                            <thead>
                              <tr>
                                <th>#</th>
                                <th>Package Name</th>
                                <th>Role Name</th>
                                <th>Package Charge</th>
                                <th>Action</th>
                              </tr>
                            </thead>
                            @php
                            $i=0
                            @endphp
                            <tbody>
                                @foreach($packages as $package)
                                    <tr>
                                        <td>{{++$i}}</td>
                                        <td>{{$package->name}}</td>
                                        <td>{{$package->roleName}}</td>
                                        <td>{{$package->packageamt}}</td>
                                        <td><button class="btn btn-warning update"  data-name="{{$package->name}}" data-charge="{{$package->packageamt}}" data-id="{{$package->id}}">Update</button> <button class="btn btn-danger delete" data-id="{{$package->id}}">Delete</button></td>
                                    </tr>
                                @endforeach
                            </tbody>
                          </table>
                    </div>
                </div>
              </div> 
            </div>
          </div>

<div class="modal fade" id="backDropmodal" data-bs-backdrop="static"  data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title m-0" id="backDropmodalTitle">Update Package</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div><!--end modal-header-->
            <div class="modal-body backDropmodal-body">
                  <div class="mb-3 row">
                        <label class="col-lg-4 col-form-label" for="validationCustom03">Package new name</label>
                            <div class="col-lg-8">
                                <input type="text" class="form-control numeric-input" id="newPackage" placeholder="Package new name" required value="">
								<div class="invalid-feedback">
									Package new name
								</div>
                            </div>
                            </div>
                      <div class="mb-3 row">
                        <label class="col-lg-4 col-form-label" for="validationCustom03">Package new Charge</label>
                            <div class="col-lg-8">
                                <input type="text" class="form-control numeric-input" id="newPackageCharge" placeholder="Package new Charge" required value="">
								<div class="invalid-feedback">
									Package Charge
								</div>
                            </div>
                    </div>
            </div>
            <input type="hidden" id="pkg">
            <div class="modal-footer">
                <button type="button" class="btn btn-warning btn-sm newPackage">Update</button>
                <button type="button" class="btn btn-soft-secondary btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
 <div id="loader" style="display:none;">
    <div class="simple-loader"></div>
</div>
<script>
    $(".update").click(function(){
        $("#backDropmodal").modal('show');
        var $button = $(this);
        $("#pkg").val($button.data('id'));
        $("#newPackage").val($button.data('name'));
        $("#newPackageCharge").val($button.data('charge'));
    })
    $(".newPackage").click(function(){
        var newpackage = $("#newPackage").val();
        var newPackageCharge = $("#newPackageCharge").val();
        var pkgid = $("#pkg").val();
        if(newpackage == "" )
        {
            info('Please send valid name');
            return;
        }
        var $button = $(this);
        var originalText = $button.text();
        $button.text("Loading...");
        $button.prop('disabled',true);
        $.ajax({
            url : '/admin-package-action/update/'+pkgid,
            method : 'post',
            data : {
                "name" : newpackage,
                "newPackageCharge" : newPackageCharge,
                '_token' : '{{csrf_token()}}'
            },
            success:function(data)
            {
                $button.text(originalText);
                $button.prop('disabled',false);
                if(data.status == 'SUCCESS')
                {
                    successReload(data.message);
                }
                else
                {
                    error(data.message);
                }
            }
        })
    })
   $(".delete").click(function () {
    var $button = $(this);
    var originalText = $button.text();

    $button.text("Loading...");
    $button.prop("disabled", true);

    $.ajax({
        url: '/admin-package-action/delete/' + $button.data('id'),
        type: 'GET',

        beforeSend: function () {
            $("#loader").show();
        },

        success: function (data) {

            $button.text(originalText);
            $button.prop("disabled", false);

            if (data.status == "SUCCESS") {
                successReload(data.message);
            } else {
                error(data.message);
            }
        },

        error: function (xhr) {

            $button.text(originalText);
            $button.prop("disabled", false);

            error("Something went wrong. Please try again.");
        },

        complete: function () {
            $("#loader").hide();
        }
    });
});
$(".create-package").click(function(){
    var pkg = $("#createPackage").val();
    if(pkg == "" )
    {
        info('Please send valid name');
        return;
    }
    var $button = $(this);
    var originalText = $button.text();
    $button.text("Loading...");
    $button.prop('disabled',true);
    $.ajax({
        url : '/admin-create-package',
        method : 'post',
        data : {
            "role" : $("#selectRole").val(),
            'package' : pkg,
            '_token' : '{{csrf_token()}}'
        },

        // beforeSend: function () {
        //     $("#loader").show();
        // },

        success:function(data)
        {
            $button.text(originalText);
            $button.prop('disabled',false);
            if(data.status == 'SUCCESS')
            {
                successReload(data.message);
            }
            else
            {
                error(data.message);
                // $("#loader").hide();
            }
        }
//         complete: function () {
//        $("#loader").hide();
//    }
        
    })
})
</script>
@include('admin.footer')