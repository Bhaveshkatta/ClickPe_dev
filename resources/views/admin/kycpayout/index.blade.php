@include('admin.header')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css" rel="stylesheet">
<style>

button#del {
    margin-top: 11%;
}
label {
    font-size: 15px;
    font-weight: bold;
}
</style>

<div id="cover-spin"></div>
<div class="row">
    <div class="col-lg-10">
        <div class="card ">
            <div class="card-header">
                <h4 class="card-title">kyc Payout Charges </h4>
            </div>
             <form id="AppiForm" class="card-body" method="POST" enctype="multipart/form-data" action="{{ route('kycpAccountCharge') }}">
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
            
            
            <div class="card-body p-4">
                <div class="form-validation">
                 <form id="ppiForm" class="card-body" method="POST" enctype="multipart/form-data" action="{{ route('kycpayoutCharges') }}">
                    @csrf
                    <input type="hidden" name="user_id" value="{{ $uid }}" />
                
                    <div id="charges-container">
                        @if ($ppiuserCharges->isEmpty())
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
                                    <input type="number" name="charges[]" class="form-control" required />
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
                            @foreach ($ppiuserCharges as $charge)
                            <div class="charge-row row" data-id="{{ $charge->id }}">
                                <div class="col-md-2 mb-2">
                                    <label>From:</label>
                                    <input type="text" name="form[]" class="form-control" value="{{ $charge->from }}" required />
                                </div>
                                <div class="col-md-2 mb-2">
                                    <label>To:</label>
                                    <input type="text" name="to[]" class="form-control" value="{{ $charge->to }}" required />
                                </div>
                                <div class="col-md-2 mb-2">
                                    <label>Charges:</label>
                                    <input type="text" name="charges[]" class="form-control" value="{{ $charge->charges }}" required />
                                </div>
                                <div class="col-md-2 mb-2">
                                    <label>Status:</label>
                                    <select name="status[]" class="form-control" required>
                                        <option value="">Select Status</option>
                                        <option value="active" {{ $charge->status == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ $charge->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>
                
                                <div class="col-md-2 mb-2">
                                    <label>Type:</label>
                                    <select name="type[]" class="form-control" required>
                                        <option value="">Select Type</option>
                                        <option value="flat" {{ $charge->type == 'flat' ? 'selected' : '' }}>Flat</option>
                                        <option value="present" {{ $charge->type == 'present' ? 'selected' : '' }}>Present</option>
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
                
                    <button type="button" id="add-more-btn" class="btn btn-primary">Add More</button>
                    <button type="submit" class="btn btn-success">Save</button>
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
    url: "{{ route('kycpAccountCharge') }}",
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
    
 $('#ppiForm').submit(function(e) {
        e.preventDefault();

        let formData = new FormData(this);

$.ajax({
    url: "{{ route('kycpayoutCharges') }}",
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
    $(document).on('click', '.remove-row', function() {
        var chargeId = $(this).closest('.charge-row').data('id');

        $(this).closest('.charge-row').remove();

        if (chargeId) {
            $.ajax({
                url: "{{ route('delete-kycPayout-charge') }}", 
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