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
                        
                        <th>User Name</th>
                        <th>Limit</th>
                        <th>Txn Limit</th>
                        <th>Day </th>
                        <th>Month </th>
                       
                        <th>Action</th>
                    </tr>
                    </thead>
    
                    @php
                    $i=0;
                    @endphp
                    <tbody>
                        @foreach($moblimit as $account)
                        <tr>
                            <td>{{++$i}}</td>
                            <td id="user">{{$account->user_id}}
                            <input type="hidden" class="user_id" id="user_id" value="{{$account->user_id}}"></td>
                                <td><input type="text" id="limit" class="limit" value="{{$account->user_limit}}"></td>
                                    <td><input type="text" id="ptlimit" class="ptlimit" value="{{$account->ptxn_limit}}"></td>
                                <td><input type="text" id="day" class="day" value="{{$account->day_wise_limit}}"></td>
                                <td><input type="text" id="month" class="month" value="{{$account->month_wise_limit}}"></td>
                            
                            
                            <td>
                                <button type="button" class="btn btn-info addlimit" data-toggle="modal" data-target="#exampleModalCenter">Set Limit</button></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>        
            </div>
        </div>
    </div> 
</div>




<!-- Button trigger modal -->

<!-- Modal -->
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
          <form method="post" action="{{route('advxpresslimit')}}">
              @csrf
           <div class="mb-3 row">
                        <label class="col-lg-4 col-form-label" for="validationCustom03">User Name</label>
                            <div class="col-lg-8">
                                <input type="text" class="form-control numeric-input" name="user_id" id="user_id2" readonly required value="">
								<div class="invalid-feedback">
									User Name
								</div>
                            </div>
            </div>
            
            <div class="mb-3 row">
                        <label class="col-lg-4 col-form-label" for="validationCustom03">Day Limit</label>
                            <div class="col-lg-8">
                                <input type="text" class="form-control numeric-input" name="setlimit" id="limit2"  required value="">
								<div class="invalid-feedback">
									 Limit
								</div>
                            </div>
            </div>
                
        <div class="mb-3 row">
                        <label class="col-lg-4 col-form-label" for="validationCustom03">Txn Limit</label>
                            <div class="col-lg-8">
                                <input type="text" class="form-control numeric-input" name="txnLimit" id="ptlimit2"  required value="">
								<div class="invalid-feedback">
									 Limit
								</div>
                            </div>
            </div>
            <div class="mb-3 row">
                  <label class="col-lg-4 col-form-label" for="validationCustom03">Set By</label> 
                    <div class="col-lg-4">
                        <input class="form-check-input" type="radio" name="setby" id="day"  value="Day Wise" checked>
                        <label class="form-check-label" for="colorRed">
                            Day Wise
                        </label>
                     </div>
               <div class="col-lg-4">
                    <input class="form-check-input" type="radio" name="setby" id="month" value="Month Wise">
                    <label class="form-check-label" for="colorGreen">
                        Month Wise
                    </label>
                </div>    
                 
            </div>
     
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save changes</button>
      </div>
    </div>
  </div>
</div>
</form>

<script>
   
$(document).ready(function() {
    // Handle the button click
    $('.addlimit').on('click', function() {
        // Get the closest row
        var row = $(this).closest('tr');
        
        // Get the values from the row
        
        var user_id = row.find('.user_id').val();
        var limit = row.find('.limit').val(); // Use class instead of ID
        var setbydata = $('input[name="setby"]:checked').val();
        var ptlimit = row.find('.ptlimit').val();

        // Set the values in the modal
        $('#user_id2').val(user_id);
        $('#limit2').val(limit); 
        $('#ptlimit2').val(ptlimit); 
        
    });

    // Additional actions when the modal is shown (if needed)
    $('#exampleModalCenter').on('show.bs.modal', function (event) {
        // Any additional functionality you want when the modal shows
    });
});

        

    
    
    // $(".account-delete").click(function()
     $(document).on("click",'.account-delete', function()
    {
        var $button = $(this);
        var originalText = $button.text();
        $button.html("Waiting!!!");
        $button.prop("disabled", true);
        $.ajax({
            url : '/payout-account-delete/'+$button.data('id'),
            success:function(data)
            {
                if(data.status == 'SUCCESS')
                {
                    successReload(data.message);
                }
                else
                {
                    error(data.message);
                }
            }
        })
    })
</script>
@include('admin.footer')