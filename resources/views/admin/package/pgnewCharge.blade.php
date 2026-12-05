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
    <div class="col-lg-3"></div>
    <div class="col-lg-10">
        <div class="card ">
            <div class="card-header">
                <h4 class="card-title">Pg Charges</h4>
            </div>
            
           
            <div class="card-body p-4">
                <div class="form-validation">
                    
                  <form id="selectPGForm">
                <label>Select PG</label>
                <select id="pgSelect" class="form-select mb-3">
                    <option value="">Select PG</option>
                    @foreach($labeles as $pg)
                        <option value="{{ $pg->id }}">{{ $pg->pg_name }}</option>
                    @endforeach
                </select>
            </form>

                <form id="userForm" class="card-body" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="user_id" value="{{ $uid }}" />
                    <input type="hidden" name="pg_id" id="selectedPgId" /> 
                
                    @foreach($card as $index => $cardItem)
                    <div class="row g-6">
                        <div class="col-md-6">
                            <input type="text" class="form-control mb-3" value="{{ $cardItem->card_name }}" disabled />
                            <input type="hidden" name="card_name[]" value="{{ $cardItem->card_name }}" />
                        </div>
                        <div class="col-md-2">
                            <input type="text" name="pg_charges[]" class="form-control mb-3" placeholder="PG Charges" />
                        </div>
                        <div class="col-md-2">
                            <select name="charges_type[]" class="form-select mb-3" required>
                                <option value="">Select</option>
                                
                                <option value="flat">Flat</option>
                                <option value="percentage">%</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="status[]" class="form-select mb-3" required>
                                 <option value="">Select</option>
                                <option value="0">Inactive</option>
                                <option value="1">Active</option>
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
    
  $(document).ready(function() {
    $("#pgSelect").change(function() {
        var selectedPgId = $(this).val();
        if (selectedPgId) {
            $("#selectedPgId").val(selectedPgId);  
            $("#chargeFormContainer").show();
        } else {
            $("#selectedPgId").val(''); 
            $("#chargeFormContainer").hide(); 
        }
    });
});

</script>

<script>
    $('#cover-spin').hide();  
 $('#userForm').submit(function(e) {
        e.preventDefault();

        let formData = new FormData(this);

        $.ajax({
            url: "{{ route('newpgRateSave') }}",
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

</script>

<script>
$(document).ready(function () {
    // Function to fetch charges from the backend
    function fetchCharges(selectedPgId, userId) {
        if (selectedPgId) {
            $("#selectedPgId").val(selectedPgId); 
            $("#chargeFormContainer").show(); 
            $.ajax({
                url: "{{ route('fetchnewPgCharges') }}", 
                method: "GET",
                data: { 
                    pg_id: selectedPgId, 
                    user_id: userId 
                },
                success: function (response) {
                    // Clear existing values
                    $('[name^="pg_charges"]').val('');
                    $('[name^="charges_type"]').val('');
                    $('[name^="status"]').val('');

                    if (response.status === 'success' && response.charges.length > 0) {
                        response.charges.forEach(function (charge, index) {
                            // Update the corresponding fields with the fetched charges
                            $('[name="pg_charges[]"]').eq(index).val(charge.pg_charges);
                            $('[name="charges_type[]"]').eq(index).val(charge.charges_type);
                            $('[name="status[]"]').eq(index).val(charge.status);
                        });
                    } else {
                        alert('No charges found for this PG ID.');
                    }
                },
                error: function () {
                    alert('Error fetching charges.');
                }
            });
        } else {
            $("#chargeFormContainer").hide(); 
        }
    }

    $("#pgSelect").change(function () {
        var selectedPgId = $(this).val();
        var userId = $("input[name='user_id']").val();
        fetchCharges(selectedPgId, userId); 
    });

    $("#userForm").submit(function () {
        var selectedPgId = $("#pgSelect").val();
        var userId = $("input[name='user_id']").val();
        $("#selectedPgId").val(selectedPgId);
        fetchCharges(selectedPgId, userId); 
    });
});

  

</script>
@include('admin.footer')