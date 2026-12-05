<div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-body">
                    <div class="table-responsive table-txn">
                      <table id="file_export" class="table border table-striped table-bordered display text-nowrap">
                        <thead>
                          <tr>
                            <th>#</th>
                            <th>TXNID</th>
                            <th>ACCOUNT</th>
                            <th>IFSC</th>
                            <th>NAME</th>
                            <th>AMOUNT</th>
                            <th>STATUS</th>
                            <th>MODE</th>
                            <th>MESSAGE</th>
                            <th>UTR</th>
                            <th>DATE</th>
                            <th>RECEIPT</th>
                          </tr>
                        </thead>
                        <tbody>
                            @php
                            $i = 0;
                            @endphp
                            @foreach($txnData as $txn)
                            <tr>
                                <td>{{++$i}}</td>
                                <td>{{$txn->txnid}}</td>
                                <td>{{$txn->account}}</td>
                                <td>{{$txn->ifsc}}</td>
                                <td>{{$txn->bname}}</td>
                                <td>{{$txn->amount}}</td>
                                <td>{{$txn->status}}</td>
                                <td>{{$txn->mode}}</td>
                                <td>{{$txn->message}}</td>
                                <td>{{$txn->utr}}</td>
                                <td>{{$txn->date}}</td>
                                <td>
                                    @if($txn->txnid==null)
                                    
                                    @else
                                    <input type="hidden" id="rpid" value="{{$txn->txnid}}">
                                    <button id="downloadPdf" class="btn btn-primary">Receipt</button>
                                    @endif
                                </td>
                                    
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                          <tr>
                            <th>#</th>
                            <th>TXNID</th>
                            <th>ACCOUNT</th>
                            <th>IFSC</th>
                            <th>NAME</th>
                            <th>AMOUNT</th>
                            <th>STATUS</th>
                            <th>MODE</th>
                            <th>MESSAGE</th>
                            <th>UTR</th>
                            <th>DATE</th>
                            <th>RECEIPT</th>
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
<script>
  $(document).on("click", "#downloadPdf", function() {
    var rid = $(this).closest('tr').find('input#rpid').val();

    if (!rid) {
        info('Invalid Data!');
        return; 
    }

    $.ajax({
        url: '/dmtdownload-pdf', // Ensure this URL matches your route
        method: 'GET',
        data: { id: rid },
        xhrFields: {
            responseType: 'blob' // Important to handle binary data
        },
        success: function(data) {
            var blob = new Blob([data], { type: 'application/pdf' });
            var link = document.createElement('a');
            link.href = window.URL.createObjectURL(blob);
            link.download = 'receipt.pdf'; // Specify the filename
            link.click();

            $("#staticBackdrop").modal("hide");
        },
        error: function(xhr) {
            $("#staticBackdrop").modal("hide");
            info('An error occurred while downloading the PDF.');
        }
    });   
});


</script>                  
            
            
            
            
<script src="{{url('assets')}}/dist/libs/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="{{url('assets')}}/cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="{{url('assets')}}/cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="{{url('assets')}}/cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="{{url('assets')}}/cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="{{url('assets')}}/cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="{{url('assets')}}/cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="{{url('assets')}}/cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <script src="{{url('assets')}}/dist/js/datatable/datatable-advanced.init.js"></script>