<style>
  .btn-blue {
    background: #151747 !important;
  }
</style>
<form id="submit-pin">

  @csrf
  <div class="input-box">
    <input type="text" class="form-control numeric-input'" id="pin" placeholder="Enter PIN">
  </div>

  <div class="d-flex align-items-center justify-content-between mb-4">
    <div class="form-check">

    </div>
    <div class="d-flex align-items-center justify-content-between mb-4" style="margin-bottom:15px; text-align: left;">
      <div class="text-primary fw-medium forget-pin cursor-pointer mt-4">Forgot PIN ?</div>
    </div>

  </div>
  <div class="form-footer mt-1 d-flex ">
    <button class="btn btn-primary w-100 py-8 mb-4 rounded-2" type="submit">Sign In</button>
  </div>
</form>
<!-- <div class="change-for-pin"></div> -->
<script>
  $("#submit-pin").on('submit', function (e) {
    e.preventDefault();
    verify();
  })
  function verify() {
    if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition(showPosition, showError);
    } else {
      alert("GeoLocation is not supported by your browser.");
    }
  }

  function showPosition(position) {
    var lat = position.coords.latitude;
    var log = position.coords.longitude;
    gotforlogin(lat, log);
  }

  function showError(error) {
    switch (error.code) {
      case error.PERMISSION_DENIED:
        alert("Please Allow Location. Please Try again Later");
        break;
      case error.POSITION_UNAVAILABLE:
        alert("Location Error. Please Try again Later");
        break;
      case error.TIMEOUT:
        alert("Location Timeout Error. Please Try again Later");
        break;
      case error.UNKNOWN_ERROR:
        alert("Error in Location. Please try again later");
        break;
    }
  }
  function gotforlogin(lat, log) {
    var pin = $("#pin").val();

    $.ajax({

      url: "/loginverify",
      method: "POST",
      data: {
        "_token": "{{ csrf_token() }}",
        "pin": pin,
        "lat": lat,
        "log": log

      },
      // success:function(data,status)
      // {
      // 	if (data == 1)
      // 	{
      // 	    success('Login Successfully');
      //               location.href="{{route('home')}}";
      // 	}

      // 	if(data != 1)
      // 	{
      //              error(data);
      // 	}
      // }


      // if(data.status == "SUCCESS")
      // {
      //     $(".change-for-pin").html(data.view);
      // }
      // else
      // {
      //     error(data);
      // }
      success: function (data) {

        console.log(data);

        // OTP Required
        if (typeof data === "object" && data.status === "OTP") {

          $(".change-for-pin").html(data.view);
          return;
        }

        // Direct Login
        if (data == 1 || data == "1") {

          success("Login Successfully");
          location.href = "{{ route('home') }}";
          return;
        }

        // Error
        if (typeof data === "object") {
          error(data.message ?? "Something went wrong");
        } else {
          error(data);
        }
      }
    });
  }
  $(".forget-pin").click(function () {
    $.ajax({
      url: '/forgot-pass/pin',
      success: function (data) {
        $("errormsg").hide();
        data = JSON.parse(data);
        if (data.status == 'SUCCESS') {
          $(".head-title").hide();
          $(".change-for-pin").html(data.view);
        }
        else {
          error(data.msg);
        }
      }
    })
  });
</script>

<script>
  $(document).on('click', '.verify-otp-btn', function () {

    let otp = $("#otp").val();

    $.ajax({
      url: "{{ url('/otpverify') }}",
      type: "POST",
      data: {
        otp: otp,
        _token: "{{ csrf_token() }}"
      },

      success: function (res) {

        if (res == 1) {
          window.location.href = "{{ route('home') }}";
        }
        else {
          $("#msg").html(res);
        }

      }

    });

  });
</script>