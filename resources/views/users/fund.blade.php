@include('users.header')

<style>
    .modal-header.top {
    background-color: #0c5b78;
}

h6#backDropmodalTitle {
    font-size: 20px;
    font-weight: 500;
    color: white;
}
</style>
<div class="container-fluid">
   <div class="card bg-light-info shadow-none position-relative overflow-hidden">
      <div class="card-body px-4 py-3">
         <div class="row align-items-center">
            <div class="col-9">
               <h4 class="fw-semibold mb-8">Credit Fund</h4>
               <nav aria-label="breadcrumb">
                  <ol class="breadcrumb">
                     <li class="breadcrumb-item"><a class="text-muted" href="/">Dashboard</a></li>
                     <li class="breadcrumb-item" aria-current="page"> Credit Fund</li>
                  </ol>
               </nav>
               
            </div>
            <div class="col-3">
               <div class="text-center mb-n5">
                  <img src="{{ url('assets/images/qtransferlogo.png') }}" alt="logo" class="img-fluid mb-n4">
               </div>
            </div>
         </div>
      </div>
   </div>
   <div class="row">
      <div class="col-lg-12">
         <div class="card">
            <div class="card-header">
               <h4 class="card-title" id="card-title">Credit Fund</h4>
            </div>
            <div class="card-body p-4" id="txndata">
               <div class="table-responsive rounded-2 mb-4 overflow-scroll no-scrollbar">
                  <table class="table border text-nowrap customize-table mb-0 align-middle">
                     <thead class="text-dark fs-4">
                       <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>User Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Wallet</th>
                        <th>Action</th>
                    </tr>
                     </thead>
                         @php
                    $i=0;
                    @endphp
                    <tbody>
                        @foreach ($data['topup'] as $topup)
                         <tr>
                            <td>{{++$i}}</td>
                            <td>{{$topup->name}}</td>
                            <td>{{$topup->username}}</td>
                            <td>{{$topup->phone}}</td>
                            <td>{{$topup->email}}</td>
                            <td>{{$topup->wallet}}</td>
                            <td>
                                    <button class="btn btn-success fund-activity" style="background-color:  green;"data-id="{{$topup->id}}">Credit</button>
                            </td>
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
<div class="modal fade" id="backDropmodal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header top">
                <h6 class="modal-title font" id="backDropmodalTitle">Credit Wallet</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3 row">
                    <label class="col-sm-2 form-label align-self-center mb-lg-0 text-end">Amount</label>
                    <div class="col-sm-10">
                        <input type="number" class="form-control amount" placeholder="Enter amount">
                        <input type="hidden" id="userId">
                    </div>
                </div>
               <div class="mb-3 row">
                <label class="col-sm-2 form-label align-self-center mb-lg-0 text-end">Pin</label>
                <div class="col-sm-10">
                    <input type="number" id="userPin" class="form-control amount" placeholder="Enter Pin">
                    <input type="hidden" id="userId">
                </div>
            </div>
                
            </div>
          <div class="modal-footer">
                @if($data['type'] == 'credit')
                    <button type="button" class="btn btn-soft-success btn-sm text-dark fund">Credit</button>
                @else
                    <button type="button" class="btn btn-soft-danger btn-sm text-dark fund">Debit</button>
                @endif
                <button type="button" class="btn btn-soft-secondary btn-sm text-warning" data-bs-dismiss="modal">Close</button>
        </div>

        </div>
    </div>
</div>
<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script> -->

<script>
    $(document).on("click", '.fund', function () {
        var $button = $(this);
        var originalText = $button.text();
        var amount = $(".amount").val();
        var pin = $("#userPin").val();  // Get the pin entered by the user
        var userId = $("#userId").val(); // Get the user ID

        if (amount == "" || amount <= 1) {
            info('Please enter a valid amount!');
            return;
        }

        if (pin == "") {
            info('Please enter your pin!');
            return;
        }

        $button.html("Waiting!!!");
        $button.prop("disabled", true);

        $.ajax({
            url: '/walletsubmit/' + "{{$data['type']}}",
            method: 'post',
            data: {
                'id': userId,
                'amount': amount,
                'pin': pin,  // Send pin to the backend
                '_token': '{{csrf_token()}}'
            },
            success: function (data) {
                $button.html(originalText);
                $button.prop("disabled", false);
                if (data.status == 'SUCCESS') {
                    successReload(data.message);
                } else {
                    error(data.message);
                }
            }
        });
    });

    $(document).on("click", '.fund-activity', function () {
        var $button = $(this);
        $("#userId").val($button.data('id'));
        $("#backDropmodal").modal("show");
    });
</script>

@include('users.footer')
