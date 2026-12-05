@include('admin.header')
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
<style>
td input {
    margin-bottom: 10px; /* Space between inputs */
    width: 100%; /* Makes inputs full-width */
    border: none; /* Disable border */
    outline: none; /* Remove outline on focus */
    background-color: transparent; /* Optional: set background to transparent */
}

</style>

<div class="row">
    <div class="col-12">
        <div class="card">
               

            <div class="card-body"> 
             @if (session('status'))
                    <div class="alert alert-{{ session('status') === 'SUCCESS' ? 'success' : 'danger' }}">
                        {{ session('message') }}
                    </div>
                @endif
                <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>PG NAME</th>
                            <th>Action</th> 
                        </tr>
                    </thead>
                    @php
                        $i = 0;
                    @endphp
                    <tbody>
                        @foreach($pg_list as $dataa)
                        <tr data-pg-id="{{ $dataa->id }}">
                            <td>{{ ++$i }}</td>
                            <td>{{ $dataa->pg_name }}</td>
 
                            </td>
                            <td>
                                <button type="button" class="btn btn-info setcharge" data-toggle="modal" data-target="#exampleModalCenter">Set charges</button></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>        
            </div>
        </div>
    </div> 
</div>

          <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Update Limit</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">
                  
                 <form method="post" action="#" id="setChargesForm">
            @csrf
            <div class="mb-3 row">
                <label class="col-lg-3 col-form-label" for="fromRange">From</label>
                <div class="col-lg-3">
                    <input type="number" class="form-control" name="from_range" id="fromRange" required>
                    <div class="invalid-feedback">Enter From Value</div>
                </div>
        
                <label class="col-lg-2 col-form-label" for="toRange">To</label>
                <div class="col-lg-3">
                    <input type="number" class="form-control" name="to_range" id="toRange" required>
                    <div class="invalid-feedback">Enter To Value</div>
                </div>
            </div>
            <div class="mb-3 row">
                <label class="col-lg-3 col-form-label" for="limit2">Set Limit</label>
                <div class="col-lg-7">
                    <input type="number" class="form-control" name="setlimit" id="limit2" required>
                    <div class="invalid-feedback">Enter Limit Value</div>
                </div>
            </div>
        
            <div class="mb-3 row">
                <label class="col-lg-3 col-form-label" for="chargeType">Charge Type</label>
                <div class="col-lg-7">
                    <select class="form-control" name="charge_type" id="chargeType">
                        <option value="flat">Flat</option>
                        <option value="percentage">Percentage</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
        
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary" id="saveChangesBtn">Save changes</button>
              </div>
            </div>
          </div>
        </div>

<script>
    
  $(document).ready(function() {
    $('#typech').val($('#typech').prop('checked') ? '1' : '0');
    
    $('#typech').change(function() {
        if ($(this).prop('checked')) {
            $(this).val('1');  
        } else {
            $(this).val('0'); 
        }
    });
});
// $(document).ready(function() {
//     let pg_id; 

//     $('.setcharge').on('click', function() {
//         var row = $(this).closest('tr'); 
//         pg_id = row.data('pg-id'); 
        
       
//         $.ajax({
//             url: '/get-pg-charges/' + pg_id,  
//             method: 'GET',
//             success: function(data) {
               
//                 $('#user_id2').val(data.user_id);  
//                 $('#limit2').val(data.limit);      
//             },
//             error: function() {
//                 alert('Error fetching data.');
//             }
//         });
//     });

    // Handle form submission inside the modal (if needed for saving data)
    $('#saveChangesBtn').on('click', function(e) {
        e.preventDefault();

        var user_id = $('#user_id2').val();
        var limit = $('#limit2').val();
        var chty = $('#typech').val();
        // Send the updated data to the server (adjust URL as needed)
        $.ajax({
            url: '/update-pg-charges',  // Define a route to handle this update
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                pg_id: pg_id,
                chty: chty,
                charges: limit
            },
            success: function(response) {
                if(response.success) {
                    alert('Charges updated successfully!');
                    $('#exampleModalCenter').modal('hide');  // Close the modal
                } else {
                    alert('Failed to update charges.');
                }
            },
            error: function() {
                alert('Error updating charges.');
            }
        });
    });
});

// Function to update status
function updateStatus(id, button) {
    fetch(`/update-status/${id}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}' 
        },
        body: JSON.stringify({})
    })
    .then(response => response.json())
    .then(data => {
        console.log(data); 

        if (data.success) {
            const isActive = data.new_status == "0"; 
            button.className = isActive ? 'btn btn-sm btn-success' : 'btn btn-sm btn-danger';
            button.innerText = isActive ? 'Active' : 'Inactive';

            setTimeout(() => {
                location.reload();
            }, 1000); 
        } else {
            alert('Failed to update status.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
}
</script>

@include('admin.footer')