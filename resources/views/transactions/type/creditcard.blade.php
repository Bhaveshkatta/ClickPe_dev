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
                            <th>Mobile Number</th>
                            <th>IFSC</th>
                            <th>NAME</th>
                            <th>AMOUNT</th>
                            <th>STATUS</th>
                            <th>Charge</th>
                            <th>DATE</th>
                            <th>Action</th>
                          </tr>
                        </thead>
                        <tbody>
                            @php
                            $i = 0;
                            @endphp
                            @foreach($txnData as $txn)
                            <tr>
                                <td>{{++$i}}</td>
                                <td>{{$txn->orderRefNo}}</td>
                                <td>{{$txn->accountNo}}</td>
                                  <td>{{$txn->mobileNo}}</td>
                                <td>{{$txn->ifscCode}}</td>
                                <td>{{$txn->bankname}}</td>
                                <td>{{$txn->txnAmount}}</td>
                                <td>{{$txn->txnStatus}}</td>
                                <td>{{$txn->txncharge}}</td>
                                <td>{{$txn->txn_date}}</td>
                                
                   <td>
                 <a href="{{ route('creditcardtransaction.print', $txn->id) }}" target="_blank" class="btn btn-sm btn-primary">Print</a>
                            </td>             
                                
                                
                                
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                          <tr>
                            <th>#</th>
                            <th>TXNID</th>
                            <th>ACCOUNT</th>
                            <th>Mobile Number</th>
                            <th>IFSC</th>
                            <th>NAME</th>
                            <th>AMOUNT</th>
                            <th>STATUS</th>
                            <th>Charge</th>
                            <th>DATE</th>
                            <th>Action</th>
                          </tr>
                        </tfoot>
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