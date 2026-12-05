<div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-body">
                    <div class="table-responsive">
                          <div class="btn-group" role="group" aria-label="Transaction Summary">
                                @foreach($vdetails as $detail)
                                    @php
                                        $btnClass = 'secondary';
                                        $text = 'UNKNOWN';
                                        if ($detail->status == 'SUCCESS') {
                                            $btnClass = 'success';
                                            $text = 'SUCCESS';
                                        } elseif ($detail->status == 'FAILED') {
                                            $btnClass = 'danger';
                                            $text = 'FAILED';
                                        }
                                    @endphp
                            
                                    <button type="button" class="btn btn-{{ $btnClass }} m-1">
                                        {{ $text }} <br>
                                        Amount: ₹{{ number_format($detail->total_amount, 2) }} <br>
                                        Charge: ₹{{ number_format($detail->total_charge, 2) }}
                                    </button>
                                @endforeach
                            </div>
                      <!--<table id="file_export" class="table border table-striped table-bordered display text-nowrap">-->
                      <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                        <thead>
                          <tr>
                            <th>#</th>
                            <th>USERNAME</th>
                            <th>MOBILE</th>
                            <th>ORDERID</th>
                            <th>AMOUNT</th>
                            <th>TXN MODE</th>
                            <th>BANK TXNID</th>
                            <th>BANK CODE</th>
                             <th>PG PARTNER</th>
                            <th>STATUS</th>
                            <th>CHARGE</th>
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
                                 <td>{{$txn->username}} | {{$txn->name}}</td>
                                <td>{{$txn->CUSTOMER_PHONE}}</td>
                                <td>{{$txn->ORDER_ID}}</td>
                                <td>{{$txn->TXN_AMOUNT}}</td>
                                <td>{{$txn->TXN_MODE}}</td>
                                <td>{{$txn->BANK_TXNID}}</td>
                                <td>{{$txn->BANK_CODE}}</td>
                                <td>{{$txn->PG_PARTNER}}</td>
                                <td>{{$txn->STATUS}}</td>
                                <td>{{$txn->chargeAmount}}</td>
                                <td>{{$txn->created_at}}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                          <tr>
                             <th>#</th>
                            <th>USERNAME</th>
                            <th>MOBILE</th>
                            <th>ORDERID</th>
                            <th>AMOUNT</th>
                            <th>TXN MODE</th>
                            <th>BANK TXNID</th>
                            <th>BANK CODE</th>
                             <th>PG PARTNER</th>
                            <th>STATUS</th>
                            <th>CHARGE</th>
                            <th>DATE</th>
                          </tr>
                        </tfoot>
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