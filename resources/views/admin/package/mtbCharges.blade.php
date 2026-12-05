@include('admin.header')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css" rel="stylesheet">
<style>
#cover-spin {
    position: fixed;
    width: 100%;
    left: 0;
    right: 0;
    top: 0;
    bottom: 0;
    background-color: rgba(255, 255, 255, 0.7);
    z-index: 9999;
    display: none;
    justify-content: center;
    align-items: center;
    display: flex; /* Added to center the spinner */ 
}

@keyframes spin {
    from {
        transform: rotate(0deg);
    }
    to {
        transform: rotate(360deg);
    }
}

#cover-spin::after {
    content: '';
    box-sizing: border-box;
    position: absolute;
    width: 48px;
    height: 48px;
    border-radius: 50%;
    border-left: 4px solid #FF3D00;
    border-bottom: 4px solid transparent;
    animation: rotation 0.5s linear infinite reverse;
}

@keyframes rotation {
    0% {
        transform: rotate(0deg);
    }
    100% {
        transform: rotate(360deg);
    }
}
</style>

<div id="cover-spin"></div>
<div class="row">
    <div class="col-lg-10">
        <div class="card ">
            <div class="card-header">
                <h4 class="card-title">MTB Charges</h4>
            </div>
            <div class="card-body p-4">
                  <form id="AppiForm" class="card-body" method="POST" enctype="multipart/form-data" action="{{ route('mtbAccVerifyCharge') }}">
                                         @csrf
                                    <input type="hidden" name="user_id" value="{{ $uid }}" />
                                            <div class="row">
                                                <div class="col-md-4 mb-2">
                                                    <label>Account Verify Charges:</label>
                                                      <input type="text" name="acharges"class="form-control "placeholder="Account Verify Charges"value="{{ $acountverifyC->charges ?? '' }}" />
                                                </div>
                                                <div class="col-md-2 mb-2 d-flex align-items-end">
                                                    <button type="submit" class="btn btn-success w-100">Save</button>
                                                </div>
                                            </div>
                                </form>
                <div class="form-validation">
                         <form id="userForm" class="card-body" method="POST" enctype="multipart/form-data" action="{{ route('mtbRateSave') }}">
                                @csrf
                                <input type="hidden" name="user_id" value="{{ $uid }}" /> <!-- Hidden field for user_id -->
                            
                                @php
                                    $ranges = [
                                        ['min' => 1, 'max' => 25000],
                                        ['min' => 25001, 'max' => 50000],
                                        ['min' => 50001, 'max' => 75000],
                                        ['min' => 75001, 'max' => 100000],
                                        ['min' => 100001, 'max' => 199999],
                                    ];
                                @endphp
                            
                                @foreach($ranges as $range)
                                    @php
                                        $rangeKey = $range['min'] . '_' . $range['max'];
                                        $existingCharge = $userCharges[$rangeKey] ?? null;
                                    @endphp
                                    <div class="row g-6">
                                        <div class="col-md-4">
                                            <label>MTB Charges ({{ $range['min'] }} - {{ $range['max'] }})</label>
                                            <input type="text" name="mtb_charges[{{ $rangeKey }}]" 
                                                   class="form-control mb-3" 
                                                   placeholder="MTB Charges"
                                                   value="{{ old('mtb_charges.'.$rangeKey, $existingCharge->mtb_charges ?? '0') }}" />
                                        </div>
                            
                                        <div class="col-md-3">
                                            <label><label>Charges Type</label></label>
                                            <select name="mtb_charges_type[{{ $rangeKey }}]" class="form-select mb-3" required>
                                                <option value="">Select</option>
                                                <option value="flat" {{ old('mtb_charges_type.'.$rangeKey, $existingCharge->mtb_charges_type ?? '') == 'flat' ? 'selected' : '' }}>Flat</option>
                                                <option value="percentage" {{ old('mtb_charges_type.'.$rangeKey, $existingCharge->mtb_charges_type ?? '') == 'percentage' ? 'selected' : '' }}>%</option>
                                            </select>
                                        </div>
                            
                                        <div class="col-md-3">
                                            <label>Status</label>
                                            <select name="mtb_status[{{ $rangeKey }}]" class="form-select mb-3" required>
                                                <option value="">Select</option>
                                                <option value="0" {{ old('mtb_status.'.$rangeKey, $existingCharge->mtb_status ?? '') == '0' ? 'selected' : '' }}>Inactive</option>
                                                <option value="1" {{ old('mtb_status.'.$rangeKey, $existingCharge->mtb_status ?? '') == '1' ? 'selected' : '' }}>Active</option>
                                            </select>
                                        </div>
                                    </div>
                                @endforeach
                            
                                <div class="pt-2">
                                    <button type="submit" class="btn btn-primary me-4 add-user">Save Changes</button>
                                    <button type="reset" class="btn btn-outline-secondary">Cancel</button>
                                </div>
                            </form>

                </div>
            </div>
        </div> 
    </div>
</div>

<section id="transactions">
   
            
</section>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
<script>
    
    $('#cover-spin').hide();  
     $('#AppiForm').submit(function(e) {
        e.preventDefault();

        let formData = new FormData(this);

$.ajax({
    url: "{{ route('mtbAccVerifyCharge') }}",
    type: "POST",
    data: $("#AppiForm").serialize(),
    success: function(response) {
        if (response.status === 'SUCCESS') {
            alert(response.message);  
        } else {
            alert(response.message);
        }
    },
    error: function(xhr, status, error) {
        alert("An error occurred: " + error);
    }
});
    });

 $('#userForm').submit(function(e) {
        e.preventDefault();

        let formData = new FormData(this);

        $.ajax({
            url: "{{ route('mtbRateSave') }}",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message, 'Success', {
                        closeButton: true,
                        progressBar: true,
                        timeOut: 2000
                    });
                    setTimeout(function() {
                        location.reload();
                    }, 2000);
                }
            },
            error: function(xhr) {
                if (xhr.responseJSON.errors) {
                    $.each(xhr.responseJSON.errors, function(key, value) {
                        toastr.error(value, 'Error', {
                            closeButton: true,
                            progressBar: true,
                            timeOut: 2000
                        });
                    });
                } else if (xhr.responseJSON.message) {
                    toastr.error(xhr.responseJSON.message, 'Error', {
                        closeButton: true,
                        progressBar: true,
                        timeOut: 2000
                    });
                }
            },
        });
    });


    function fetchPackageData(pgcode) {
        if (!pgcode) {
            alert('Please select a valid PG!');
            return; 
        }
        $('#cover-spin').show(); 

        $.ajax({
            url: '/admin-fetch-packages/' + pgcode,  
            success: function(data) {
                $('#cover-spin').hide();  

                if (data.status == 'SUCCESS') {
                    
                    var options = '<option value="">--Select Card Type--</option>';  
                    data.packages.forEach(function(pkg) {
                        options += '<option value="' + pkg.card_id + '">' + pkg.cardtype + '</option>';
                    });
                    $("#selectPackage").html(options);  
                } else {
                    alert('Error: ' + data.message);  
                }
            },
            error: function() {
                $('#cover-spin').hide();  // Hide the spinner if the request fails.
                alert('An error occurred while fetching the packages!');
            }
        });
    }

    $(document).ready(function() {
        $("#selectItem").change(function() {
            var selectedPG = $("#selectItem").val();  
            fetchPackageData(selectedPG);  
        });
    });
</script>

<script>
    $('#cover-spin').hide();
    function fetch(item,pkg)
    {
        $.ajax({
            url : '/admin-fetch-pgcharge/'+item+'/'+pkg,
            success:function(data)
            {
                if(data.status == 'SUCCESS')
                {
                    $("#transactions").html(data.view);
                }
                else
                {
                    $("#transactions").html(data.message);
                }
            }
        })
    }
    /*$(document).ready(function(){
        fetch($("#selectItem").val(),$("#selectPackage").val());
    })*/
    
    $(document).ready(function() {
      $("#selectPackage").change(function() {
        var selectedItem = $("#selectItem").val();
        var selectedPackage = $("#selectPackage").val();
        fetch(selectedItem, selectedPackage);
      });
    });

</script>
@include('admin.footer')