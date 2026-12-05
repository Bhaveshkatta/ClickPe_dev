@include('users.header')
<head>
  <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<style>
.loader-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.1); 
  backdrop-filter: blur(2px); 
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 9999;
}

.loader {
  width: 50px;
  padding: 8px;
  aspect-ratio: 1;
  border-radius: 50%;
  background: #25b09b;
  --_m: 
    conic-gradient(#0000 10%,#000),
    linear-gradient(#000 0 0) content-box;
  -webkit-mask: var(--_m);
          mask: var(--_m);
  -webkit-mask-composite: source-out;
          mask-composite: subtract;
  animation: l3 1s infinite linear;
}

@keyframes l3 {
  to {
    transform: rotate(1turn);
  }
}
</style>


        <div class="loader-overlay">
          <div class="loader"></div>
        </div>
<div class="container-fluid">
          <div class="card bg-light-info shadow-none position-relative overflow-hidden">
            <div class="card-body px-4 py-3">
              <div class="row align-items-center">
                <div class="col-9">
                  <h4 class="fw-semibold mb-8">Aadhar Enabled Payment System</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item"><a class="text-muted" href="/">Dashboard</a></li>
                      <li class="breadcrumb-item" aria-current="page">AEPS</li>
                    </ol>
                  </nav>
                </div>
                <div class="col-3">
                  <div class="text-center mb-n5">  
                    <img src="{{url('assets')}}/images/aeps-logo.png" alt="" class="img-fluid mb-n4">
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
        <div class="col-lg-3"></div>
        <div class="col-lg-6">
            <div class="card">
                 <div class="card-body">
                    <h5>OnBoard-Activation</h5>
                    <form class="" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                             <div class="col-6 d-none">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" value="{{ $merchantcode }}" id="merchantcode" name="merchantcode" placeholder="Merchant Code">
                                    <label>Sub Merchant ID</label>
                                </div>
                            </div>
                             <div class="col-6">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control border border-success numeric-input"  value="{{ $adhaar }}" placeholder="Aadhar Number"name="aadhar" id="aadhar" maxlength="12"/>
                                    <label>Aadhar Number</label>
                                </div>
                            </div>
                             <div class="col-6">
                                <div class="form-floating mb-3">
                                    <input type="date" class="form-control border border-success numeric-input"  name="dob" id="dob" />
                                    <label>DOB</label>
                                </div>
                            </div>
                        </div>
                         <div class="row">
                            
                        </div>
                        <div class="row">
                            
                          <div class="col-6 d-none">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control border border-success" value="{{$client_ip}}" placeholder="ipaddress" name="ipaddress" id="ipaddress" />
                                <label>ipAddress</label>
                            </div>
                        </div>

                        </div>
                        <div class="d-md-flex align-items-center">
                            <div class="mt-3 mt-md-0 ms-auto">
                                <button type="button" class="btn btn-success font-medium rounded-pill px-4 aeps-tfa-Reg" >
                            <div class="d-flex align-items-center"><i class="ti ti-send me-2 fs-4"></i>fingerprint</div>
                          </button>
                            </div>
                        </div>
                    </form>
                  </div>
                </div>
              </div>
          </div>
</div>

<script>
$(document).ready(function () {
    // Get today's date
    var today = new Date();
    
    // Subtract 18 years
    var maxDate = new Date(today.getFullYear() - 18, today.getMonth(), today.getDate());

    // Format it as yyyy-mm-dd
    var formattedDate = maxDate.toISOString().split('T')[0];

    // Set max attribute on the input
    $("#dob").attr("max", formattedDate);
});



$('.loader-overlay').hide();
$(document).ready(function() {
    $(".aeps-tfa-Reg").on("click", function(event) {
        event.preventDefault(); 
$('.loader-overlay').show();
        var isValid = true;
         var formattedDOB = "";
        $(".invalid-feedback").remove(); 
        $(".form-control").removeClass("is-invalid");

        // Get form values
        var aadhar = $("#aadhar").val();
        
        var ipaddress = $("#ipaddress").val();

       
        if (aadhar === "" || !/^\d{12}$/.test(aadhar)) {
            $("#aadhar").addClass("is-invalid")
                .after('<div class="invalid-feedback">Enter a valid 12-digit Aadhar Number.</div>');
            isValid = false;
            $('.loader-overlay').hide();
        }
        
        var dob = $("#dob").val();  
        var formattedDOB = convertDOBFormat(dob);
      
        if (formattedDOB === "") {
            $("#dob").addClass("is-invalid");
            $("#dob").siblings(".invalid-feedback").remove();
            $("#dob").after('<div class="invalid-feedback">Please enter a valid date of birth.</div>');
            isValid = false;
        } else {
            console.log("Formatted DOB: ", formattedDOB); // For debugging
        }
        
        // Validate IP Address (if necessary)
        if (ipaddress === "") {
            $("#ipaddress").addClass("is-invalid")
                .after('<div class="invalid-feedback">IP Address is required.</div>');
            isValid = false;
            $('.loader-overlay').hide();
        }

        // If all validations pass, call captureFingerd function
        if (isValid) {
            var url = '/aepstfareg';
            var calldata = {
                ttfa: 'someValue' 
            };
            captureFingerd(url, calldata); // Call the function
        } else {
            $('.loader-overlay').hide();
            Swal.fire({
                icon: 'error',
                title: 'Validation Error',
                text: 'Please correct the errors before submitting.',
                confirmButtonColor: '#d33',
            });
        }
    });
});
function convertDOBFormat(dob) {
        const parts = dob.split(/[-\/]/); 
        if (parts.length !== 3) return ''; 
        
        const [day, month, year] = parts; 
        return `${year}/${month}/${day}`; 
    }

var transactiondata,DemoFinalString= '',sendingdata,dataSendurl;



function captureFingerd(url,calldata)
{   
    $('.loader-overlay').show();
    var type = calldata.ttfa;
    sendingdata = calldata;
    dataSendurl = url;
    $('#txtPidData').val('');
    var SuccessFlag = 0;
        primaryUrl = "http://127.0.0.1:";
    url = "";
    for (var i = 11100; i <= 11120; i++) {
        $("#lblstatus").text("Discovering RD service on port : " + i.toString());
        var verb = "RDSERVICE";
        var err = "";
        SuccessFlag = 0;
        var res;
        $.support.cors = true;
        var httpStaus = false;
        var jsonstr = "";
        var data = new Object();
        var obj = new Object();
        $.ajax({
            type: "RDSERVICE",
            async: false,
            crossDomain: true,
            dataType: "xml",
            url: primaryUrl + i.toString(),
            contentType: "text/xml; charset=\"utf-8\"",
            processData: false,
            cache: false,

            success: function (data) {
                httpStaus = true;
                res = { httpStaus: httpStaus, data: data };

                finalUrl = primaryUrl + i.toString();

                var $doc = data;//$.parseXML(data);
                var CmbData1 = $($doc).find('RDService').attr('status');
                var CmbData2 = $($doc).find('RDService').attr('info');

                if (RegExp('\\b' + 'Mantra' + '\\b').test(CmbData2) == true || RegExp('\\b' + 'Morpho_RD_Service' + '\\b').test(CmbData2) == true || RegExp('\\b' + 'SecuGen India Registered device Level 0' + '\\b').test(CmbData2) == true || RegExp('\\b' + 'Precision - Biometric Device is ready for capture' + '\\b').test(CmbData2) == true || RegExp('\\b' + 'RD service for Startek FM220 provided by Access Computech' + '\\b').test(CmbData2) == true || RegExp('\\b' + 'NEXT' + '\\b').test(CmbData2) == true) {
                    /*console.log($($doc).find('Interface').eq(0).attr('path'));*/

                    if (RegExp('\\b' + 'Mantra' + '\\b').test(CmbData2) == true) { 

                        if ($($doc).find('Interface').eq(0).attr('path') == "/rd/capture") {
                            MethodCapture = $($doc).find('Interface').eq(0).attr('path');
                        }
                        if ($($doc).find('Interface').eq(1).attr('path') == "/rd/capture") {
                            MethodCapture = $($doc).find('Interface').eq(1).attr('path');
                        }
                        if ($($doc).find('Interface').eq(0).attr('path') == "/rd/info") {
                            MethodInfo = $($doc).find('Interface').eq(0).attr('path');
                        }
                        if ($($doc).find('Interface').eq(1).attr('path') == "/rd/info") {
                            MethodInfo = $($doc).find('Interface').eq(1).attr('path');
                        }
                        $("#hdnDevice").val('mantra');
                        var usernamett = $("#hdnDevice").val();
                        
                    } else if (RegExp('\\b' + 'Morpho_RD_Service' + '\\b').test(CmbData2) == true) {
                        MethodCapture = $($doc).find('Interface').eq(0).attr('path');
                        MethodInfo = $($doc).find('Interface').eq(1).attr('path');
                        $("#hdnDevice").val('morpho');
                        var usernamett = $("#hdnDevice").val();
                        
                    } else if (RegExp('\\b' + 'SecuGen India Registered device Level 0' + '\\b').test(CmbData2) == true) {
                        MethodCapture = $($doc).find('Interface').eq(0).attr('path');
                        MethodInfo = $($doc).find('Interface').eq(1).attr('path');
                        $("#hdnDevice").val('secugen');
                    } else if (RegExp('\\b' + 'Precision - Biometric Device is ready for capture' + '\\b').test(CmbData2) == true) {
                        MethodCapture = $($doc).find('Interface').eq(0).attr('path');
                        MethodInfo = $($doc).find('Interface').eq(1).attr('path');
                        $("#hdnDevice").val('precision');
                    } else if (RegExp('\\b' + 'RD service for Startek FM220 provided by Access Computech' + '\\b').test(CmbData2) == true) {
                        MethodCapture = $($doc).find('Interface').eq(0).attr('path');
                        MethodInfo = $($doc).find('Interface').eq(1).attr('path');
                        $("#hdnDevice").val('startek');
                        var usernamett = $("#hdnDevice").val();
                        
                    } else if (RegExp('\\b' + 'NEXT' + '\\b').test(CmbData2) == true) {
                        MethodCapture = $($doc).find('Interface').eq(0).attr('path');
                        MethodInfo = $($doc).find('Interface').eq(1).attr('path');
                        $("#hdnDevice").val('nextrd');
                    }
                    
                    if (CmbData1 == 'READY') {
                        SuccessFlag = 1;

                        $('#method').val(finalUrl + MethodCapture);
                        $('#datasubmit').prop('disabled', false);
                        $('#btnBalance').prop('disabled', false);
                        takeFinferprintro(type);
                        return;
                    }
                    else if (CmbData1 == 'NOTREADY') {
                       /*error('No RD Device are attached or check properly!');*/
                        return false;
                    }
                }
            },
            error: function (jqXHR, ajaxOptions, thrownError) {
                //res = { httpStaus: httpStaus, err: getHttpError(jqXHR) };
            },
        });

        if (SuccessFlag == 1) {
            break;
        }
    }
    if (SuccessFlag == 0) {
        error("Connection failed Please try again or device not connected.");
    }
    return res;
}

function takeFinferprintro(type) {
 //var wadh = "18f4CEiXeXcfGXvgWA/blxD+w2pw7hfQPY45JMytkPw=", wadh="' + wadh + '";
    var devicetype = false;
    var run = "mantra";//  $("input[name='capdata']:checked"). val();
    if (run == "iris") {
        var devicetype = true;
        var XML = ' <PidOptions ver="1.0"> <Opts fCount="0" fType="2" iCount="1" pCount="0" format="0" pidVer="2.0" timeout="10000" posh="UNKNOWN" env="P" /> ' + DemoFinalString + '<CustOpts><Param name="mantrakey" value="" /></CustOpts> </PidOptions>';
    } else {
        var devicetype = false;
        if ($("#txtWadh").val().trim() != "") {
            var XML = ' <PidOptions ver="1.0"> <Opts fCount="1" fType="2" iCount="0" pCount="0" format="0" pidVer="2.0" timeout="10000"  posh="UNKNOWN" env="P" /> ' + DemoFinalString + '<CustOpts><Param name="mantrakey" value="" /></CustOpts> </PidOptions>';
        }
        else {
            var XML = ' <PidOptions ver="1.0"> <Opts fCount="1" fType="2" iCount="0" pCount="0" format="0" pidVer="2.0" timeout="10000" posh="UNKNOWN" env="P" /> ' + DemoFinalString + '<CustOpts><Param name="mantrakey" value="" /></CustOpts> </PidOptions>';
        }
        
        
    }
    var finUrl = $('#method').val();
    var verb = "CAPTURE";
    var err = "";
    var res;
    $.support.cors = true;
    var httpStaus = false;
    var baseURL = $('head base').attr('href');
    var jsonstr = "";
     
    $.ajax({
        type: "CAPTURE",
        async: false,
        crossDomain: true,
        url: finUrl,
        data: XML,
        contentType: "text/xml; charset=utf-8",
        processData: false,
        success: function (data) {
            // debugger;
            run = $("#hdnDevice").val();
            if (run == "morpho") {
                var xmlString = (new XMLSerializer()).serializeToString(data);  //morpho
            } else if (run == "mantra") {
                var xmlString = data;  //mantra
            } else if (run == "secugen") {
                var xmlString = (new XMLSerializer()).serializeToString(data);  //secugen
            } else if (run == "precision") {
                var xmlString = (new XMLSerializer()).serializeToString(data);
            } else if (run == "startek") {
                var xmlString = (new XMLSerializer()).serializeToString(data);  //startek
            } else if (run == "nextrd") {
                var xmlString = (new XMLSerializer()).serializeToString(data);  //next rd
            } else if (run == "iris") {
                var xmlString = data;   //MANTRA IRIS
            }
            
         
            
                // CallApi(xmlString,siteUrl+'/aeps-verify-finger',run);
            /*console.log(xmlString);
            return;*/
            httpStaus = true;
            $("#ddlAVDM").val(xmlString);
            httpStaus = true;
                    res = { httpStaus: httpStaus, data: data };

                    var $doc = xmlString;
                        $("#divMsg").append("<div> - Capture : <img style='width:25px' src='true.png'/></div>");
                        $(".overlay").hide();
                        $("#divDvc").css("display", "none");
                        var errorcode = $($doc).find("Resp").attr("errCode");
                        var errorinfo = $($doc).find("Resp").attr("errInfo");
                        var fcount = $($doc).find("Resp").attr("fCount");
                        var ftype = $($doc).find("Resp").attr("fType");
                        var nmpoints = $($doc).find("Resp").attr("nmPoints");
                        var qscore = $($doc).find("Resp").attr("qScore");
                        
                        var dpid = $($doc).find("DeviceInfo").attr("dpId");
                        var rdsid = $($doc).find("DeviceInfo").attr("rdsId");
                        var rdsver = $($doc).find("DeviceInfo").attr("rdsVer");
                        var mi = $($doc).find("DeviceInfo").attr("mi");
                        var mc = $($doc).find("DeviceInfo").attr("mc");
                        var dc = $($doc).find("DeviceInfo").attr("dc");
                        
                        var dsrno = $($doc).find('[name="srno"]').attr('value');
                        var ci = $($doc).find("Skey").attr("ci");
                        var sessionkey = $($doc).find("Skey").text().trim();
                        var hmac = $($doc).find("Hmac").text().trim();
                        
                        var pidtype = $($doc).find('Data').attr('type');
                        var piddata = $($doc).find('Data').text();
                        var dataObject = {
                              'errorCode': errorcode,
                              'errorInfo': 'Success',
                              'fCount': fcount,
                              'fType': ftype,
                              'nmPoints': nmpoints,
                              'qScore': qscore,
                              'dpId': dpid,
                              'rdsId': rdsid,
                              'rdsVer': rdsver,
                              'mi': mi,
                              'mc': mc,
                              'dc': dc,
                              'dsrno': dsrno,
                              'ci': ci,
                              'sessionKey': sessionkey,
                              'hmac': hmac,
                              'pidType': pidtype,
                              'pidData': piddata,
                              'newFingerData' : xmlString,
                            };
                            dataObject = { ...dataObject, ...sendingdata };
                            
            $('.loader-overlay').show();
            return new Promise((resolve, reject) => {
                var csrfToken = $('meta[name="csrf-token"]').attr('content'); 
                
                var postData = {
                    dob: $("#dob").val(),
                    aadhar: $('#aadhar').val(),
                    merchantcode: $('#merchantcode').val(),
                    ipaddress: $('#ipaddress').val(),
                    lat: $('#latitude').val(),
                    long: $('#longitude').val(),
                    newFingerData:dataObject.newFingerData,
                    _token: csrfToken
                };
                
                $.ajax({
                    url: "/aeps-onboardActivation",  
                    type: "POST",
                    data: postData,
                    beforeSend: function() {
                        $(".pre").addClass("preloader");
                        $(".statu").addClass("status");
                    },
                    success: function(response) {
            $('#cover-spin').hide();

            if (response.status === "SUCCESS") {
                $('.loader-overlay').hide();
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: response.message,
                    confirmButtonColor: '#28a745',
                }).then(() => {
                    // Reload the page after the user closes the alert
                    location.reload();
                });
                
            } else {
                 $('.loader-overlay').hide();
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: response.message,
                    confirmButtonColor: '#d33',
                });
            }
        },
       
    });
            });
            
            discoverRDService()
            .then(finalUrl => {
                return captureFingerprint(finalUrl);  
            })
            .then(pdata => {
                return postFingerprintData(pdata);  
            })
            .then(response => {
                resolve(response); 
            })
            .catch(error => {
                reject(error);  
            });
            
            
        },
    });
}
</script>


@include('users.footer')