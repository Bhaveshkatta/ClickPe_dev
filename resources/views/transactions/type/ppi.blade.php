<div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-body">
                    <div class="table-responsive table-txn">
                      <table id="file_export" class="table border table-striped table-bordered display text-nowrap">
                        <thead>
                          <tr>
                            <th>#</th>
                            <th>RemitterName</th>
                            <th>UTR</th>
                            <th>BeneBankname</th>
                            <th>BeneName</th>
                            <th>BeneAccno</th>
                            <th>mobile</th>
                            <th>amount</th>
                            <th>Charges</th>
                              <th>Status</th>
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
                                 <td>{{$txn->remitter_fname}} {{$txn->remitter_lname}}</td>
                                <td>{{$txn->utr}}</td>
                                <td>{{$txn->bene_bankname}}</td>
                                <td>{{$txn->bene_name}}</td>
                                <td>{{$txn->bene_accno}}</td>
                                <td>{{$txn->txn_mobile}}</td>
                                 <td>{{$txn->txn_amount}}</td>
                                  <td>{{$txn->charges}}</td>
                                 <td>
                                    @php
                                        switch($txn->txn_status) {
                                            case 1:
                                                $statusText = 'Success';
                                                $badgeClass = 'color: green; font-weight: bold;';
                                                break;
                                            case 2:
                                            case 3:
                                                $statusText = 'Pending/In Process';
                                                $badgeClass = 'color: orange; font-weight: bold;';
                                                break;
                                            case 4:
                                                $statusText = 'HOLD';
                                                $badgeClass = 'color: blue; font-weight: bold;';
                                                break;
                                            case 5:
                                                $statusText = 'Failed';
                                                $badgeClass = 'color: red; font-weight: bold;';
                                                break;
                                            case 0:
                                                $statusText = 'Refunded';
                                                $badgeClass = 'color: gray; font-weight: bold;';
                                                break;
                                            default:
                                                $statusText = 'Unknown';
                                                $badgeClass = 'color: black; font-weight: bold;';
                                        }
                                    @endphp
                                    <span style="{{ $badgeClass }}">{{ $statusText }}</span>
                                </td>

                                <td>{{$txn->created_at}}</td>
                            <td>
                                <a href="{{ route('transaction.print', $txn->id) }}" target="_blank" class="btn btn-sm btn-primary">Print</a>
                            </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                          <tr>
                            <th>#</th>
                            <th>RemitterName</th>
                            <th>UTR</th>
                            <th>BeneBankname</th>
                            <th>BeneName</th>
                            <th>BeneAccno</th>
                            <th>mobile</th>
                            <th>amount</th>
                            <th>Charges</th>
                             <th>Status</th>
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