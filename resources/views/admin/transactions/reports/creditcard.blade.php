<div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-body">
                    <div class="table-responsive">
                          <div class="btn-group" role="group" aria-label="Basic example">
                             @foreach($vdetails as $index => $detail)
                                    <button type="button" class="btn btn-{{ $index % 3 == 0 ? 'primary' : ($index % 3 == 1 ? 'secondary' : 'success') }}">
                                        {{ $detail->txnStatus }}: (Rs. {{ $detail->total_amount }}) <br/>
                                         Charge: Rs. {{ number_format($detail->total_charge, 2) }})
                                    </button>
                                @endforeach
                            
                        </div> 
                        
                      <!--<table id="file_export" class="table border table-striped table-bordered display text-nowrap">-->
                      <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                        <thead>
                          <tr>
                            <th>#</th>
                            <th>USERNAME</th>
                            <th>TXNID</th>
                            <th>ACCOUNT</th>
                            <th>IFSC</th>
                            <th>NAME</th>
                            <th>AMOUNT</th>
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
                                 <td>{{$txn->name}} | {{$txn->user_id}}</td>
                                <td>{{$txn->orderRefNo}}</td>
                                <td>{{$txn->accountNo}}</td>
                                <td>{{$txn->ifscCode}}</td>
                                <td>{{$txn->bankname}}</td>
                                <td>{{$txn->txnAmount}}</td>
                                <td>{{$txn->txnStatus}}</td>
                                <td>{{$txn->txncharge}}</td>
                                <td>{{$txn->txn_date}}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                          <tr>
                            <th>#</th>
                            <th>USERNAME</th>
                            <th>TXNID</th>
                            <th>ACCOUNT</th>
                            <th>IFSC</th>
                            <th>NAME</th>
                            <th>AMOUNT</th>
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