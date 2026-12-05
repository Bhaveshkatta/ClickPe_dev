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
                <h4 class="card-title">PPI KYC Charges</h4>
            </div>
            <div class="card-body p-4">
                <div class="form-validation">
                         <form id="ppiForm" class="card-body" method="POST" enctype="multipart/form-data" action="{{ route('ppiuserChargeSave') }}">
    @csrf
    <input type="hidden" name="user_id" value="{{ $uid }}" /> 
    <div class="row g-6">
        <div class="col-md-4">
            <label>PPI Charges</label>
            <input type="text" name="ppi_kcharges" 
       class="form-control mb-3" 
       placeholder="PPI Charges"
       value="{{ $usercharges->charges ?? '' }}" />
        </div>

        <div class="col-md-3">
            <label>Charges Type</label>
            <select name="ppi_charges_type" class="form-select mb-3" required>
                <option value="">Select</option>
                <option value="flat" {{ isset($usercharges) && $usercharges->type == 'flat' ? 'selected' : '' }}>Flat</option>
                 <!--<option value="percentage" {{ isset($usercharges) && $usercharges->type == 'percentage' ? 'selected' : '' }}>%</option>-->

            </select>
        </div>

        <div class="col-md-3">
            <label>Status</label>
            <select name="ppi_status" class="form-select mb-3" required>
                <option value="">Select</option>
              <option value="0" {{ isset($usercharges) && $usercharges->status == 0 ? 'selected' : '' }}>Inactive</option>
             <option value="1" {{ isset($usercharges) && $usercharges->status == 1 ? 'selected' : '' }}>Active</option>

            </select>
        </div>
    </div>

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
 $('#ppiForm').submit(function(e) {
        e.preventDefault();

        let formData = new FormData(this);

$.ajax({
    url: "{{ route('ppiuserChargeSave') }}",
    type: "POST",
    data: $("#ppiForm").serialize(),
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



    $(document).ready(function() {
        $("#selectItem").change(function() {
            var selectedPG = $("#selectItem").val();  
            fetchPackageData(selectedPG);  
        });
    });
</script>
@include('admin.footer')