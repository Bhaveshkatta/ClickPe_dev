<div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-body">
                    <div class="table-responsive table-txn">
                      <table id="file_export" class="table border table-striped table-bordered display text-nowrap">
                       <thead>
                            <tr>
                                <th>#</th>
                                 <th>Date</th>
                                 <th>Txnid</th>
                                 <th>Narration</th>
                                  
                                 <th>Card-No</th>
                                   <th>Amount</th>
                                    <th>ChargeAmount</th>
                                    <th>Credit</th>
                                     <th>Status</th>
                               
                            </tr>
                        </thead>
                       <tbody>
                            @php $i = 0; @endphp
                            @foreach($txnData as $txn)
                            <tr>
                                <td>{{ ++$i }}</td>
                                <td>{{ \Carbon\Carbon::parse($txn->created_at)->format('d M. Y h:i A') }}</td> <!-- Corrected 'date' -->
                                
                                <td>{{ $txn->ORDER_ID }}</td> <!-- Corrected 'txnid' -->
                                <td>{{ $txn->TXN_INFO }} <br>{{ $txn->TXN_MODE }}</td> <!-- Corrected 'remark' and 'type' -->
                                
                            
                                 <td>
                                    @if($txn->PG_PARTNER == 'RAZORPAY')
                                        XXXXXXXXXXXX{{ $txn->CARD_NUMBER }}
                                    @else
                                        {{ $txn->CARD_NUMBER }}
                                    @endif
                                </td>
                                <td>{{ $txn->TXN_AMOUNT }}</td>
                                <td>{{ $txn->chargeAmount }}</td>
                                <td>@if($txn->STATUS == "FAILED")
                                    {{ 0 }}
                                    @else
                                    {{ $txn->TXN_AMOUNT-$txn->chargeAmount }}
                                    @endif
                                    </td>
                                <td>{{ $txn->STATUS }}</td>
                               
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