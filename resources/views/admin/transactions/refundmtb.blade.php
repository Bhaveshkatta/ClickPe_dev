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
                <th>API STATUS</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @php $i = 0; @endphp
              @foreach($txnData as $txn)
              <tr>
                <td>{{ ++$i }}</td>
                <td>{{ $txn->date }}</td>
                <td>{{ $txn->txnid }}</td>
                <td>{{ $txn->username }}</td>
                <td>{{ $txn->account }}</td>
                <td>{{ $txn->bname }}</td>
                <td>{{ $txn->amount }}</td>
                <td>{{ $txn->status == 'FAIL' ? 'PENDING' : $txn->status }}</td>
                <td>{{ $txn->f_status }}</td>
                <td>
                  <!-- Hidden fields must NOT have duplicate IDs -->
                  <input type="hidden" class="refid" value="{{ $txn->txnid }}">
                  <input type="hidden" class="tb" value="5">
                  <button type="button" class="btn btn-success btn-lg refundbtn">Check Status</button>
                </td>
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
                <th>API STATUS</th>
                <th>Action</th>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Add CSRF token in meta if not already in layout -->
<meta name="csrf-token" content="{{ csrf_token() }}">

<script>
$(document).ready(function () {
    // Ensure CSRF token is sent in all AJAX requests
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Refund button click
    $(document).on("click", ".refundbtn", function (e) {
        e.preventDefault();

        var row = $(this).closest('tr');
        var refid = row.find('.refid').val();
        var tb = row.find('.tb').val();

        var $button = $(this);
        var originalText = $button.text();
        $button.html("Waiting...");
        $button.prop("disabled", true);

        if (!refid || !tb) {
            alert('Data Invalid');
            $button.html(originalText);
            $button.prop("disabled", false);
            return;
        }

        Swal.fire({
            title: "Are you sure?",
            text: "You are about to refund this amount.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Yes, refund it!",
            cancelButtonText: "Cancel"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('refundAmount') }}",
                    method: 'POST',
                    data: {
                        tb: tb,
                        refid: refid
                    },
                    success: function (data) {
                        if (data.status === 'SUCCESS') {
                            Swal.fire('Success!', data.message, 'success');
                        } else {
                            Swal.fire('Error!', data.message || 'Refund failed', 'error');
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error("Refund Error", xhr.responseText);
                        Swal.fire('Error!', 'There was a problem with the request.', 'error');
                    },
                    complete: function () {
                        $button.html(originalText);
                        $button.prop("disabled", false);
                    }
                });
            } else {
                $button.html(originalText);
                $button.prop("disabled", false);
            }
        });
    });
});
</script>

<!-- DataTables JS (unchanged) -->
<script src="{{url('assets')}}/dashboard/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="{{url('assets')}}/dashboard/plugins/datatables/dataTables.bootstrap5.min.js"></script>
<script src="{{url('assets')}}/dashboard/plugins/datatables/dataTables.buttons.min.js"></script>
<script src="{{url('assets')}}/dashboard/plugins/datatables/buttons.bootstrap5.min.js"></script>
<script src="{{url('assets')}}/dashboard/plugins/datatables/jszip.min.js"></script>
<script src="{{url('assets')}}/dashboard/plugins/datatables/pdfmake.min.js"></script>
<script src="{{url('assets')}}/dashboard/plugins/datatables/vfs_fonts.js"></script>
<script src="{{url('assets')}}/dashboard/plugins/datatables/buttons.html5.min.js"></script>
<script src="{{url('assets')}}/dashboard/plugins/datatables/buttons.print.min.js"></script>
<script src="{{url('assets')}}/dashboard/plugins/datatables/buttons.colVis.min.js"></script>
<script src="{{url('assets')}}/dashboard/plugins/datatables/dataTables.responsive.min.js"></script>
<script src="{{url('assets')}}/dashboard/plugins/datatables/responsive.bootstrap4.min.js"></script>
<script src="{{url('assets')}}/dashboard/assets/pages/jquery.datatable.init.js"></script>
