<div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-body">
                    <div class="report-table-wrapper">
                         <div class="btn-group" role="group" aria-label="Basic example">
                             @foreach($vdetails as $index => $detail)
                                    <button type="button" class="btn btn-{{ $index % 3 == 0 ? 'primary' : ($index % 3 == 1 ? 'secondary' : 'success') }}">
                                        {{ $detail->txntype }}: (Rs. {{ $detail->total_amount }})
                                    </button>
                                @endforeach
                            
                        </div>
                      <!-- <table id="file_export" class="table border table-striped table-bordered display text-nowrap"> -->
                      <!-- <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;"> -->
                        <table id="datatable-buttons"
        class="table table-striped table-bordered nowrap"
        style="width: 100%; white-space: nowrap;">
                        <thead>
                          <tr>
                            <th>#</th>
                            <th>USERNAME</th>
                            <th>TYPE</th>
                            <th>TXN TYPE</th>
                            <th>REMARK</th>
                            <th>TXNID</th>
                            <th>AMOUNT</th>
                            <th>OPENING</th>
                            <th>CLOSING</th>
                            <th>DATE</th>
                          </tr>
                        </thead>
                        <tbody>
                            @php
                            $i = 0;
                            @endphp
                            @foreach($txnData as $txn)
                            <tr>
                                <td>{{++$i}}</td>
                                <td>{{$txn->username}}</td>
                                <td>{{$txn->type}}</td>
                               <td>
                                @if($txn->txntype == 'CREDIT')
                                    <span class="badge bg-success">CREDIT</span>
                                @elseif($txn->txntype == 'DEBIT')
                                    <span class="badge bg-danger">DEBIT</span>
                                @else
                                    <span class="badge bg-secondary">Unknown</span> <!-- Optional for other types -->
                                @endif
                            </td>
                                <td>{{$txn->remark}}</td>
                                <td>{{$txn->txnid}}</td>
                                <td>{{$txn->amount}}</td>
                                <td>{{$txn->opening}}</td>
                                <td>{{$txn->closing}}</td>
                                <td>{{$txn->date}}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <!-- <tfoot>
                          <tr>
                            <th>#</th>
                            <th>USERNAME</th>
                            <th>TYPE</th>
                            <th>TXN TYPE</th>
                            <th>REMARK</th>
                            <th>TXNID</th>
                            <th>AMOUNT</th>
                            <th>OPENING</th>
                            <th>CLOSING</th>
                            <th>DATE</th>
                          </tr>
                        </tfoot> -->
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>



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

       <script>
    $(document).ready(function () {

        if ($.fn.DataTable.isDataTable('#datatable-buttons')) {
            $('#datatable-buttons').DataTable().destroy();
        }

        $('#datatable-buttons').DataTable({

            pageLength: 10,

            lengthMenu: [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, "All"]
            ],

            scrollX: true,
            autoWidth: false,
            responsive: false,
            ordering: true,

            language: {
                lengthMenu: "Show _MENU_ entries",
                search: "Search:",
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                infoEmpty: "No records available",
                zeroRecords: "No matching records found",
                paginate: {
                    previous: "‹",
                    next: "›"
                }
            },

            dom:
                '<"row align-items-center mb-3"<"col-md-6"l><"col-md-6"f>>' +
                't' +
                '<"row align-items-center mt-3"<"col-md-6"i><"col-md-6"p>>'

        });

    });
</script>
<style>
    .report-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    #datatable-buttons {
        width: 100% !important;
        white-space: nowrap;
    }

    .dataTables_wrapper {
        width: 100%;
    }

    .dataTables_scroll {
        width: 100%;
    }

    .dataTables_scrollBody {
        overflow-x: auto !important;
    }
</style>