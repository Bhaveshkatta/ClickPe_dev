<div class="form-group clearfix">
    <div class="form-box">
        <input name="username" type="text" class="form-control" id="login" placeholder="Enter OTP" aria-label="Enter OTP" oninput="this.value = this.value.replace(/[^0-9.+]/g, ''); this.value = this.value.replace(/(\..*)\./g, '$1');">
        <i class="flaticon-password"></i>
    </div>
</div>           
<div class="form-group mb-0 row">
    <div class="col-12">
        <button type="button" class="btn btn-primary btn-lg btn-theme w-100 admin-login-verify" >Verify OTP</button>
    </div>
</div>                           

<script>
   <?php /*?> $(".admin-login-verify").click(function() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(showPosition, showError);
        } else {
            toastr.error("GeoLocation is not supported by your browser.");
        }
    });<?php */?>

   <?php /*?> function showPosition(position) {
        var lat = position.coords.latitude;
        var log = position.coords.longitude;
        login(lat, log);
    }

    function showError(error) {
        switch(error.code) {
            case error.PERMISSION_DENIED:
                toastr.error("Please Allow Location. Please Try again Later ");
                break;
            case error.POSITION_UNAVAILABLE:
                toastr.error("Location Error. Please Try again Later");
                break;
            case error.TIMEOUT:
                toastr.error("Location Timeout Error. Please Try again Later");
                break;
            case error.UNKNOWN_ERROR:
                toastr.error("Error in Location. Please try again later");
                break;
        }
    }<?php */?>

    function login(lat, log) {
		
		var  lat = '75.76657668159756';
		var log = '26.854218625294205';
		
        var previous = $(".admin-login-verify").html();
        $(".admin-login-verify").html("Waiting!!!");
        $(".admin-login-verify").prop("disabled", true);
        var otp = $("#login").val(); // ID matches the input ID
        if (otp == "") {
            toastr.error('Please enter 6 digit OTP!', 'Error', {
                "closeButton": true,
                "positionClass": "toast-top-right",
                "timeOut": "5000", // Show for 5 seconds
                "progressBar": true,
                "backgroundColor": "#d9534f", // Red background
            });
            $(".admin-login-verify").html(previous);
            $(".admin-login-verify").prop("disabled", false);
            return;
        }
        $.ajax({
            url: '/admin-login-verify',
            method: 'post',
            data: {
                'otp': otp,
                'lat': lat,
                'log': log,
                '_token': "{{csrf_token()}}"
            },
            success: function(data) {
                $(".admin-login-verify").html(previous);
                $(".admin-login-verify").prop("disabled", false);
                if (data.status == 'SUCCESS') {
                    successReload(data.message);
                } else {
                    toastr.error(data.message, 'Error', {
                        "closeButton": true,
                        "positionClass": "toast-top-right",
                        "timeOut": "5000", // Show for 5 seconds
                        "progressBar": true,
                        "backgroundColor": "#d9534f", // Red background
                    });
                }
            }
        });
    }

    function successReload(text) {
        toastr.success(text, 'Success!', {
            "closeButton": true,
            "positionClass": "toast-top-right",
            "timeOut": "800", // Show for 0.5 seconds
            "progressBar": true,
        });
        setTimeout(function() {
            location.reload(); // Reload after 2 seconds
        }, 800);
    }
</script>
