<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive table-txn">
                    <table id="file_export" class="table border table-striped table-bordered display text-nowrap">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>TXN DATE</th>
                                <th>USERNAME</th>
                                <th>ACCOUNT NO</th>
                                <th>A/C HOLDER NAME</th>
                                <th>TXNID</th>
                                 <th>RRN NO</th>
                                <th>AMOUNT</th>
                                <th>TXN CHARGE</th>
                                <th>STATUS</th>
                                <th>#</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                            $i = 0;
                            @endphp
                            @foreach($txnData as $txn)
                            <tr>
                                <td>{{++$i}}</td>
                                <td>{{$txn->date}}</td>
                                <td>{{$txn->username}}</td>
                                <td>{{$txn->account}}</td>
                                <td>{{$txn->bname}}</td>
                                <td>{{$txn->txnid}}</td>
                                <td>{{$txn->rrn}}</td>
                                <td>{{$txn->amount}}</td>
                                <td>{{$txn->charge}}</td>
                                <td>{{$txn->status}}</td>
                                <td>
                                    <!-- The button now calls the printReceipt function with the txnid -->
                                    <button id="printReceipt" class="btn btn-primary" onclick="printReceipt('{{$txn->txnid}}')">Print</button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <th>#</th>
                            <th>TXN DATE</th>
                            <th>USERNAME</th>
                            <th>ACCOUNT NO</th>
                            <th>A/C HOLDER NAME</th>
                            <th>TXNID</th>
                            <th>rrn</th>
                            <th>AMOUNT</th>
                            <th>TXN CHARGE</th>
                            <th>STATUS</th>
                            <th>#</th>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
            
<script>
 function printReceipt(txnid) {
    // Create a new window or tab with the printable content
    var printWindow = window.open('/print-receipt/' + txnid, '_blank');

    // Wait for the new window to load and then trigger the print dialog
    printWindow.onload = function() {
        printWindow.print();  // This will open the print dialog
    };
}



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