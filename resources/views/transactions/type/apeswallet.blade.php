<div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-body">
                    <div class="table-responsive table-txn">
                      <table id="file_export" class="table border table-striped table-bordered display text-nowrap">
                       <thead>
                            <tr>
                                <th>#</th>
                                <th>User Id</th>
                                 <th>Date</th>
                                  <th>Type</th>
                                <th>Narration</th>
                                 <th>Amount</th>
                                <th>Opening</th>
                                <th>Closing</th>
                               
                               
                            </tr>
                        </thead>
                        <tbody>
                            @php $i = 0; @endphp
                            @foreach($txnData as $txn)
                            <tr>
                                <td>{{ ++$i }}</td>
                                <td>{{ $txn->username }}</td>
                                 <td>{{ \Carbon\Carbon::parse($txn->date)->format('d M. Y h:i A') }}</td>
                                 <td>{{ $txn->txntype }}</td>
                                <td>{{ $txn->remark }} <br>{{ $txn->type }}</td>
                                 <td>{{ $txn->amount }}</td>
                                  <td>{{ $txn->opening }}</td>
                                  <td>{{ $txn->closing }}</td>
                                
                            </tr>
                            @endforeach
                        </tbody>


                        
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
<script src="{{url('assets')}}/dist/libs/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="{{url('assets')}}/cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
    <script src="{{url('assets')}}/cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
    <script src="{{url('assets')}}/cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="{{url('assets')}}/cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="{{url('assets')}}/cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="{{url('assets')}}/cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
    <script src="{{url('assets')}}/cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
    <script src="{{url('assets')}}/dist/js/datatable/datatable-advanced.init.js"></script>