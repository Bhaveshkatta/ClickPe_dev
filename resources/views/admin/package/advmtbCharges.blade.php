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
                <h4 class="card-title">Adv Express Transfer Charges</h4>
            </div>
            <div class="card-body p-4">
                  <form id="AppiForm" class="card-body" method="POST" enctype="multipart/form-data" action="{{ route('advmtbAccVerifyCharge') }}">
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
                         <form id="userForm" class="card-body" method="POST" enctype="multipart/form-data" action="{{ route('advmtbRateSave') }}">
                                @csrf
                                <input type="hidden" name="user_id" value="{{ $uid }}" /> <!-- Hidden field for user_id -->
                            
                            
                            
                            <div id="charges-container">
                        <!-- Check if there are charges data -->
                        @if ($userCharges->isEmpty())
                            <!-- If there are no charges, show one empty row -->
                            <div class="charge-row row" data-id="">
                                <div class="col-md-2 mb-2">
                                    <label>From:</label>
                                    <input type="text" name="form[]" class="form-control" required />
                                </div>
                                <div class="col-md-2 mb-2">
                                    <label>To:</label>
                                    <input type="text" name="to[]" class="form-control" required />
                                </div>
                                <div class="col-md-2 mb-2">
                                    <label>Charges:</label>
                                    <input type="text" name="charges[]" class="form-control" required />
                                </div>
                                <div class="col-md-2 mb-2">
                                    <label>Status:</label>
                                    <select name="status[]" class="form-control" required>
                                        <option value="">Select Status</option>
                                        <option value="active">Active</option>
                                        <option value="inactive">Inactive</option>
                                    </select>
                                </div>
                
                                <div class="col-md-2 mb-2">
                                    <label>Type:</label>
                                    <select name="type[]" class="form-control" required>
                                        <option value="">Select Type</option>
                                        <option value="flat">Flat</option>
                                        <option value="present">Present</option>
                                    </select>
                                </div>
                
                                <div class="col-md-2 mb-2">
                                    <!-- Hidden input for the charge ID (empty if no charge) -->
                                    <input type="hidden" name="charge_ids[]" value="" />
                                    <button type="button" class="remove-row btn btn-danger">Remove</button>
                                </div>
                            </div>
                        @else
                            <!-- Loop through the existing charges if there are any -->
                            @foreach ($userCharges as $charge)
                            
                             
                            @php
                            $rangeParts = explode('_', $charge->range);
                        @endphp
                                                    
                            <div class="charge-row row" data-id="{{ $charge->id }}">
                                <div class="col-md-2 mb-2">
                                    <label>From:</label>
                                    <input type="text" name="form[]" class="form-control" value="{{ $rangeParts[0] }}" required />
                                </div>
                                <div class="col-md-2 mb-2">
                                    <label>To:</label>
                                    <input type="text" name="to[]" class="form-control" value="{{ $rangeParts[1] }}" required />
                                </div>
                                <div class="col-md-2 mb-2">
                                    <label>Charges:</label>
                                    <input  type="text" name="charges[]" class="form-control" value="{{ $charge->mtb_charges }}" required />
                                </div>
                                <div class="col-md-2 mb-2">
                                    <label>Status:</label>
                                    <select name="status[]" class="form-control" required>
                                        <option value="">Select Status</option>
                                        <option value="1" {{ $charge->mtb_status == '1' ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ $charge->mtb_status == '0' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>
                
                                <div class="col-md-2 mb-2">
                                    <label>Type:</label>
                                    <select name="type[]" class="form-control" required>
                                        <option value="">Select Type</option>
                                        <option value="flat" {{ $charge->mtb_charges_type == 'flat' ? 'selected' : '' }}>Flat</option>
                                        <option value="present" {{ $charge->mtb_charges_type == 'present' ? 'selected' : '' }}>Present</option>
                                    </select>
                                </div>
                
                                <div class="col-md-2 mb-2">
                                    <!-- Hidden input for the charge ID -->
                                    <input type="hidden" name="charge_ids[]" value="{{ $charge->id }}" />
                                    <button type="button" id ="del" class="remove-row btn btn-danger">Remove</button>
                                </div>
                            </div>
                            @endforeach
                        @endif
                        
                        
                        
                        
                        
                        
                    </div>
                            
                            
                            
                            
                            
                            
                            
                            
                            
                            
                            
                            
                            
                          
                            
                                <div class="pt-2">
                                <button type="button" id="add-more-btn" class="btn btn-primary">Add More</button>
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
    url: "{{ route('advmtbAccVerifyCharge') }}",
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
            url: "{{ route('advmtbRateSave') }}",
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








$(document).ready(function() {
    // Handle the 'Remove' button click
    $(document).on('click', '.remove-row', function() {
        // Get the ID of the charge to be removed
        var chargeId = $(this).closest('.charge-row').data('id');

        // Remove the charge row from the form
        $(this).closest('.charge-row').remove();

        // Send AJAX request to delete this charge from the database
        if (chargeId) {
            $.ajax({
                url: "{{ route('deleteadvCharge') }}", // Route for deleting the charge
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: chargeId
                },
                success: function(response) {
                    if (response.status === 'SUCCESS') {
                        alert('Charge removed successfully!');
                    } else {
                        alert('Error removing charge: ' + response.message);
                    }
                },
                error: function(xhr, status, error) {
                    alert("An error occurred: " + error);
                }
            });
        }
    });

    // Handle the 'Add More' button click to dynamically add more rows
});


</script>

<script>
    document.getElementById('add-more-btn').addEventListener('click', function() {
        const container = document.getElementById('charges-container');
        const newRow = document.querySelector('.charge-row').cloneNode(true); // Clone the first row
        container.appendChild(newRow);
    });

    document.getElementById('charges-container').addEventListener('click', function(event) {
        if (event.target.classList.contains('remove-row')) {
            const row = event.target.closest('.charge-row');
            row.remove();
        }
    });
</script>



@include('admin.footer')