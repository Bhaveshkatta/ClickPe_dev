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

<div class="row">
    <div class="col-lg-10">
        <div class="card ">
            <div class="card-header">
                <h4 class="card-title">PPI KYC Charges</h4>
            </div>
            <div class="card-body p-4">
                <div class="form-validation">
            <!--   <form id="userForm" class="card-body" method="POST" enctype="multipart/form-data" action="{{ route('chargesAdd') }}">-->
            <!--    @csrf-->
            <!--    <input type="hidden" name="user_id" value="{{ $charge->id }}" />-->
            
            <!--    <div class="mb-3">-->
            <!--        <label for="charge" class="form-label">Amount</label>-->

            <!--        <input type="number" class="form-control" id="charge" name="charge" value="{{ old('charge', $charge->charge ?? '') }}" required>-->
            <!--    </div>-->
            
            <!--    <div class="pt-2">-->
            <!--        <button type="submit" class="btn btn-primary me-4 add-user">Save Changes</button>-->
            <!--    </div>-->
            <!--</form>-->



                         <form id="userForm" class="card-body" method="POST" enctype="multipart/form-data" action="{{ route('chargesAdd') }}">
                            @csrf
                            <input type="hidden" name="user_id" value="{{ $charge->id }}" />
                            <div class="row g-6">
                                <div class="col-md-4">
                                    <label>PPI Charges</label>
                                    <input type="text" name="charge" 
                                           class="form-control mb-3" 
                                           placeholder="PPI Charges"
                                           value="{{ $charge->charge ?? '' }}" />
                                </div>
                        
                                <div class="col-md-3">
                                    <label>Charges Type</label>
                                    <select name="type" class="form-select mb-3" required>
                                        <option value="">Select</option>
                                        <option value="flat" {{ $charge->type == 'flat' ? 'selected' : '' }}>Flat</option>
                                        <option value="percentage" {{ $charge->type == 'percentage' ? 'selected' : '' }}>%</option>
                                    </select>
                                </div>
                        
                                <div class="col-md-3">
                                    <label>Status</label>
                                    <select name="status" class="form-select mb-3" required>
                                        <option value="">Select</option>
                                        <option value="0" {{ $charge->status == 0 ? 'selected' : '' }}>Inactive</option>
                                        <option value="1" {{ $charge->status == 1 ? 'selected' : '' }}>Active</option>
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
    // Hide loading spinner initially
    $('#cover-spin').hide();

    // Handle form submission with AJAX
    $('#userForm').submit(function(e) {
        e.preventDefault();  // Prevent the default form submission
        let formData = new FormData(this);  // Create a FormData object with form data

        // AJAX request
        $.ajax({
            url: "{{ route('chargesAdd') }}",  
            type: "POST",
            data: formData,  // The form data
            processData: false,  // Don't process the data (important for file uploads)
            contentType: false,  // Don't set the content type (important for file uploads)
            success: function(response) {
                if (response.status === 'SUCCESS') {
                    toastr.success(response.message, 'Success', {
                        closeButton: true,
                        progressBar: true,
                        timeOut: 2000
                    });
                    setTimeout(function() {
                        location.reload();  // Reload the page after success
                    }, 2000);
                } else {
                    toastr.error(response.message, 'Error', {
                        closeButton: true,
                        progressBar: true,
                        timeOut: 2000
                    });
                }
            },
            error: function(xhr) {
                // Handle validation errors or other error responses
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
@include('admin.footer')