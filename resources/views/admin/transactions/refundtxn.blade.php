<div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-body">
                    <div class="table-responsive">
                      <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                        <thead>
                          <tr>
                            <th>#</th>
                            <th>DATE</th>
                            <th>TXNID</th>
                            <th>USERNAME</th>
                            <th>ACCOUNT</th>
                            <th>NAME</th>
                            <th>AMOUNT</th>
                            <th>STATUS</th>
                            <th>CHARGE</th>
                            <th>Action</th>
                          </tr>
                        </thead>
                        <tbody>
                            @php
                            $i = 0;
                            @endphp
                            @foreach($txnData as $txn)
                            <tr>
                                <td>{{++$i}}
                                <input type="hidden" id="tb" class="tb" value="1">
                                </td>
                                <td>{{$txn->txn_date}}</td>
                                <td>{{$txn->orderRefNo}} </td>
                                <td>{{$txn->user_id}}</td>
                                <td>{{$txn->accountNo}}</td>
                                <td>{{$txn->accountHolderName}}</td>
                                <td>{{$txn->txnAmount}}</td>
                                <td>{{$txn->txnStatus}}</td>
                                <td>{{$txn->txncharge}}</td>
                                <td><input type="hidden" id="refid" class="refid" value="{{$txn->orderRefNo}}">
                                <button class="btn btn-success btn-lg refundbtn" data-ref-id="{{$txn->orderRefNo}}">Refund</button></td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                          <tr>
                           <th>#</th>
                           <th>DATE</th>
                            <th>TXNID</th>
                            <th>USERNAME</th>
                            <th>ACCOUNT</th>
                            <th>NAME</th>
                            <th>AMOUNT</th>
                            <th>STATUS</th>
                            <th>CHARGE</th>
                            <th>Action</th>
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>


<script>
    $(".spinner-overlay").hide();

    $(document).on("click", '.refundbtn', function() {
        var row = $(this).closest('tr'); // Define the row first
        var refid = row.find('.refid').val(); // Get the refid from the row
        var tb = row.find('.tb').val(); // Get the tb from the row
        
        var $button = $(this); // Reference the button
        var originalText = $button.text(); // Store the original button text
        $button.html("Waiting..."); // Change button text
        $button.prop("disabled", true); // Disable the button
        
        // Check if refid or tb is empty
        if (refid === "" || tb === "") {
            alert('Data Invalid');
            $(".spinner-overlay").hide();
            $button.html(originalText); // Restore button text
            $button.prop("disabled", false); // Re-enable the button
            return;
        } else {
            Swal.fire({
                title: "Are you sure?",
                text: "You Refund This Amount!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "Cancel",
            }).then((result) => {
                if (result.isConfirmed) {
                    // Send AJAX request to refund
                    $.ajax({
                        url: "{{ route('refundAmount') }}", // Your route for refund
                        method: 'POST',
                        data: {
                            "tb": tb,
                            "refid": refid,
                            "_token": "{{ csrf_token() }}"
                        },
                        success: function(data) {
                            if (data.status === 'SUCCESS') {
                                Swal.fire('Success!', data.message, 'success');
                                // Optionally refresh or redirect
                            } else {
                                Swal.fire('Error!', data.message, 'error');
                            }
                        },
                        error: function() {
                            Swal.fire('Error!', 'There was a problem with the request.', 'error');
                        },
                        complete: function() {
                            $button.html(originalText); // Restore button text
                            $button.prop("disabled", false); // Re-enable the button
                        }
                    });
                } else {
                    // If cancelled, restore the button state
                    $button.html(originalText);
                    $button.prop("disabled", false);
                }
            });
        }
    });
</script>










        <!--Datatables-->
        <script src="{{url('assets')}}/dashboard/plugins/datatables/jquery.dataTables.min.js"></script>
        <script src="{{url('assets')}}/dashboard/plugins/datatables/dataTables.bootstrap5.min.js"></script>
        <!-- Buttons examples -->
        <script src="{{url('assets')}}/dashboard/plugins/datatables/dataTables.buttons.min.js"></script>
        <script src="{{url('assets')}}/dashboard/plugins/datatables/buttons.bootstrap5.min.js"></script>
        <script src="{{url('assets')}}/dashboard/plugins/datatables/jszip.min.js"></script>
        <script src="{{url('assets')}}/dashboard/plugins/datatables/pdfmake.min.js"></script>
        <script src="{{url('assets')}}/dashboard/plugins/datatables/vfs_fonts.js"></script>
        <script src="{{url('assets')}}/dashboard/plugins/datatables/buttons.html5.min.js"></script>
        <script src="{{url('assets')}}/dashboard/plugins/datatables/buttons.print.min.js"></script>
        <script src="{{url('assets')}}/dashboard/plugins/datatables/buttons.colVis.min.js"></script>
        <!-- Responsive examples -->
        <script src="{{url('assets')}}/dashboard/plugins/datatables/dataTables.responsive.min.js"></script>
        <script src="{{url('assets')}}/dashboard/plugins/datatables/responsive.bootstrap4.min.js"></script>
        <script src="{{url('assets')}}/dashboard/assets/pages/jquery.datatable.init.js"></script>
        