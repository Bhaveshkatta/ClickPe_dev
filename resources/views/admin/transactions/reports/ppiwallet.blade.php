<div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-body">
                    <div class="table-responsive">
                       <div class="btn-group" role="group" aria-label="Transaction Status Buttons">
    @foreach($vdetails as $detail)
        @php
            $btnClass = 'secondary'; // default
            $text = 'UNKNOWN';

            if ($detail->txn_status == 1) {
                $btnClass = 'success';
                $text = 'SUCCESS';
            } elseif ($detail->txn_status == 2) {
                $btnClass = 'warning';
                $text = 'PENDING';
            } elseif ($detail->txn_status == 5) {
                $btnClass = 'danger';
                $text = 'FAILED';
            }
        @endphp

        <button type="button" class="btn btn-{{ $btnClass }} m-1">
            {{ $text }} <br>
            Amount: ₹{{ number_format($detail->total_amount, 2) }} <br>
            Charges: ₹{{ number_format($detail->total_charge, 2) }}
        </button>
    @endforeach
</div>


                        
                      <!--<table id="file_export" class="table border table-striped table-bordered display text-nowrap">-->
                    <div style="overflow-x: auto; overflow-y: auto; max-height: 600px;">
  <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
    <thead>
      <tr>
        <th>#</th>
        <th>USERNAME</th>
        <th>TXNID</th>
        <th>Amount</th>
        <th>Type</th>
        <th>Charges</th>
        <th>BeneBankname</th>
        <th>BeneName</th>
        <th>BeneAccno</th>
        <th>mobile</th>
        <th>UTR</th>
        <th>STATUS</th>
        <th>Loaded DATE</th>
        <th>Transfer DATE</th>
      </tr>
    </thead>
    <tbody>
                  @php $i = 0; @endphp
                  @foreach($txnData as $txn)
                    <tr>
                      <td>{{++$i}}</td>
                      <td>{{$txn->username}} | {{$txn->name}}</td>
                      <td>{{$txn->refid}}</td>
                       <td>
              {{ $txn->amount }}
           
          </td> 
                      <td>
              @if($txn->txn_wallet_refid != $txn->refid) 
                LOADED
              @else
                Transfer
              @endif
            </td>
            
          <td>{{$txn->charges}}</td>
          <td>{{$txn->bene_bankname}}</td>
          <td>{{$txn->bene_name}}</td>
          <td>{{$txn->bene_accno}}</td>
          <td>{{$txn->mobile}}</td>
          <td>{{$txn->utr}}</td>
          <td>
            @if(!empty($txn->ppi_txn_status))
              @php
                switch ($txn->ppi_txn_status) {
                  case 1:
                    $label = 'Success'; $color = 'bg-success'; break;
                  case 2:
                  case 3:
                    $label = 'Pending/In Process'; $color = 'bg-warning'; break;
                  case 4:
                    $label = 'HOLD'; $color = 'bg-info'; break;
                  case 5:
                    $label = 'Failed'; $color = 'bg-danger'; break;
                  case 0:
                    $label = 'Refunded'; $color = 'bg-secondary'; break;
                  default:
                    $label = 'Unknown'; $color = 'bg-dark'; break;
                }
              @endphp
              <span class="badge {{ $color }}">{{ $label }}</span>
            @endif
          </td>
          <td>{{$txn->created_at}}</td>
          <td>{{$txn->updated_at}}</td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>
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