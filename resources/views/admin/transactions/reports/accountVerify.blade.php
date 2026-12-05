<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">

                    {{-- Charges Buttons --}}
                    <div class="btn-group mb-3" role="group" aria-label="Total Charges">
                        @foreach($vdetails as $index => $detail)
                            <button type="button" class="btn btn-{{ $index % 3 == 0 ? 'success' : ($index % 3 == 1 ? 'secondary' : 'success') }}">
                                Total Charges (Rs. {{ number_format($detail->total_charge, 2) }})
                            </button>
                        @endforeach
                    </div>

                    {{-- Main Transaction Table --}}
                    <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%;">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>USERNAME</th>
                                <th>Account</th>
                                <th>IFSC</th>
                                <th>Charge</th>
                                <th>Name</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $i = 0; @endphp
                            @foreach($txnData as $txn)
                                <tr>
                                    <td>{{ ++$i }}</td>
                                    <td>{{ $txn->username }}</td>
                                    <td>{{ $txn->account }}</td>
                                    <td>{{ $txn->ifsc }}</td>
                                    <td>{{ $txn->charge }}</td>
                                    <td>{{ $txn->name }}</td>
                                    <td>{{ $txn->date }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    {{-- PPI Account Verify Section --}}
                    @if(isset($vdetails[0]->joined_data) && count($vdetails[0]->joined_data))
                        @php
                            $totalPvAmount = $vdetails[0]->joined_data->sum('pvamount');
                            $totalWalletAmount = $vdetails[0]->joined_data->sum('wallet_amount');
                        @endphp

                        <h4 class="mt-5 mb-3">PPI Account Verify</h4>

                        <button class="btn btn-primary mb-3" type="button" data-bs-toggle="collapse" data-bs-target="#totalSection">
                            Show Totals
                        </button>

                        <div class="collapse mb-4" id="totalSection">
                            <div class="card card-body">
                                <strong>Total Transfer Amount:</strong> ₹{{ $totalPvAmount }} <br>
                                <strong>Total Charges Amount:</strong> ₹{{ $totalWalletAmount }}
                            </div>
                        </div>

                          <table id="ppi-verify-table" class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Username</th>
                                    <th>Ref ID</th>
                                    <th>benename</th>
                                    <th>bankname</th>
                                    <th>account</th>
                                    <th>UTR</th>
                                    <th>Transfer</th>
                                    <th>Charges</th>
                                    <th>Transaction Type</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $j = 0; @endphp
                                @foreach($vdetails[0]->joined_data as $item)
                                    <tr>
                                        <td>{{ ++$j }}</td>
                                        <td>{{$item->username }}</td>
                                        <td>{{ $item->refid }}</td>
                                         <td>{{ $item->benename }}</td>
                                         <td>{{ $item->bankname }}</td>
                                         <td>{{ $item->account }}</td>
                                         <td>{{ $item->utr }}</td>
                                        <td>{{ $item->pvamount }}</td>
                                        <td>{{ $item->wallet_amount }}</td>
                                        <td>{{ $item->type }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>

{{-- Scripts --}}
<script src="{{url('assets')}}/dashboard/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="{{url('assets')}}/dashboard/plugins/datatables/dataTables.bootstrap5.min.js"></script>
<script src="{{url('assets')}}/dashboard/plugins/datatables/dataTables.buttons.min.js"></script>
<script src="{{url('assets')}}/dashboard/plugins/datatables/buttons.bootstrap5.min.js"></script>
<script src="{{url('assets')}}/dashboard/plugins/datatables/jszip.min.js"></script>
<script src="{{url('assets')}}/dashboard/plugins/datatables/pdfmake.min.js"></script>
<script src="{{url('assets')}}/dashboard/plugins/datatables/vfs_fonts.js"></script>
<script src="{{url('assets')}}/dashboard/plugins/datatables/buttons.html5.min.js"></script>
<script src="{{url('assets')}}/dashboard/plugins/datatables/buttons.print.min.js"></script>
<script src="{{url('assets')}}/dashboard/plugins/datatables/buttons.colVis.min.js"></script>
<script src="{{url('assets')}}/dashboard/plugins/datatables/dataTables.responsive.min.js"></script>
<script src="{{url('assets')}}/dashboard/plugins/datatables/responsive.bootstrap4.min.js"></script>

{{-- Initialize the DataTable --}}
<script>
    $(document).ready(function () {
        $('#datatable-buttons').DataTable({
            dom: 'Bfrtip',
            buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
        });
    });
    
    $(document).ready(function() {
    $('#datatable-buttons').DataTable(); // already applied
    $('#ppi-verify-table').DataTable();   // now apply to second table
});
    
</script>
