@include('users.header')

<div class="container-fluid">

    <div class="card bg-light-info shadow-none position-relative overflow-hidden">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Refund</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted" href="/">Dashboard</a></li>
                            <li class="breadcrumb-item" aria-current="page">PPI</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3">
                    <div class="text-center mb-n5">
                        <img src="{{ url('assets/images/dmtlogo.png') }}" alt="" class="img-fluid mb-n4">
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    @if (session('status'))
        <div class="alert alert-{{ session('status') }}">
            {{ session('message') }}
        </div>
    @endif
    
    <div id="content">
        <div class="row">
            <div class="col-lg-3"></div>
            <div class="col-lg-6">
                <div class="card" id="ppiForm">
                    <div class="card-header">
                        <h5>PPI Refund</h5>
                    </div>
    
                     <div class="card-body">
    
                       <div class="row mt-4">
                          <div class="col-12">
                            <div class="card">
                              <div class="card-body">
                                @if(!empty($txnData) && count($txnData) > 0)
                                  <div class="table-txn">
                                    <table id="file_export" class="table border table-striped table-bordered display text-nowrap">
                                      <thead>
                                          <tr>
                                            <th>#</th>
                                            <th>UTR</th>
                                            <th>BeneBankname</th>
                                            <th>BeneName</th>
                                            <th>BeneAccno</th>
                                            <th>mobile</th>
                                            <th>amount</th>
                                            <th>Action</th>
                                          </tr>
                                        </thead>
                                        <tbody>
                                          @php $i = 0; @endphp
                                          @foreach($txnData as $txn)
                                          <tr>
                                            <td>{{ ++$i }}</td>
                                            <td>{{ $txn->utr }}</td>
                                            <td>{{ $txn->bene_bankname }}</td>
                                            <td>{{ $txn->bene_name }}</td>
                                            <td>{{ $txn->bene_accno }}</td>
                                            <td>{{ $txn->txn_mobile }}</td>
                                            <td>{{ $txn->txn_amount }}</td>
                                            <td>
                                              <form id="ppiForm" action="{{ url('refund-process') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="merchant_code" value="{{ $txn->txn_merchant_code }}">
                                                <input type="hidden" name="txn_wallet_refid" value="{{ $txn->txn_wallet_refid }}">
                                                <button type="submit" class="btn btn-sm btn-danger">Refund</button>
                                              </form>
                                            </td>
                                          </tr>
                                          @endforeach
                                        </tbody>
                                    </table>
                                  </div>
                                @else
                                  <div class="alert alert-info text-center">
                                    <strong>Alert</strong>  Sorry, No Refund Transactions Are Available For Your Account.
                                  </div>
                                @endif
                              </div>
                            </div>
                          </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p id="modalMessage"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script> -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    // Handle form submission via AJAX
 $('#ppiForm').on('submit', function (e) {
    e.preventDefault();

    // Get the form data
    var merchant_code = $('input[name="merchant_code"]').val();
    var txn_wallet_refid = $('input[name="txn_wallet_refid"]').val();

    // Validate if the required fields are not empty
    if (!merchant_code || !txn_wallet_refid) {
        alert('Please fill in all required fields.');
        return;
    }

    $.ajax({
        type: 'POST',
        url: '{{ url('refund-process') }}', // Adjust this URL based on your routing
        data: {
            _token: '{{ csrf_token() }}',
            merchant_code: merchant_code,
            txn_wallet_refid: txn_wallet_refid
        },
        success: function(response) {
            $('#modalMessage').text(response.message || 'Refund process completed.');
            $('#successModal').modal('show');

            if (response.showOtp) {
                $('#otpField').show();
            } else {
                $('#otpField').hide();
            }
        },
        error: function(xhr) {
            // Check if there's a message in the API response
            let errorMsg = 'Something went wrong.';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMsg = xhr.responseJSON.message;
            } else if (xhr.responseJSON && xhr.responseJSON.error) {
                // If the error is in 'error' key
                errorMsg = xhr.responseJSON.error;
            }
            $('#modalMessage').text(errorMsg);
            $('#successModal').modal('show');
        }
    });
});


@include('users/footer')
