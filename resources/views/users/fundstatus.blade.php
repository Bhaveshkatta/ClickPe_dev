@include('users.header')

<div class="container-fluid">
   <div class="card bg-light-info shadow-none position-relative overflow-hidden">
      <div class="card-body px-4 py-3">
         <div class="row align-items-center">
            <div class="col-9">
               <h4 class="fw-semibold mb-8">Fund Request Status</h4>
               <nav aria-label="breadcrumb">
                  <ol class="breadcrumb">
                     <li class="breadcrumb-item"><a class="text-muted" href="/">Dashboard</a></li>
                     <li class="breadcrumb-item" aria-current="page"> Fund Request Status</li>
                  </ol>
               </nav>
            </div>
            <div class="col-3">
               <div class="text-center mb-n5">
                  <img src="{{ url('assets/images/download-removebg-preview.png') }}" alt="logo" class="img-fluid mb-n4">
               </div>
            </div>
         </div>
      </div>
   </div>

   <div class="row">
      <div class="col-lg-12">
         <div class="card">
            <div class="card-header">
               <h4 class="card-title" id="card-title">Last Recent Transactions</h4>
            </div>
            <div class="card-body p-4" id="txndata">
               <div class="table-responsive rounded-2 mb-4 overflow-scroll no-scrollbar">
                  <table class="table border text-nowrap customize-table mb-0 align-middle">
                     <thead class="text-dark fs-4">
                        <tr>
                           <th><h6 class="fs-4 fw-semibold mb-0"></h6>Transaction ID</th>
                           <th><h6 class="fs-4 fw-semibold mb-0">Amount</h6></th>
                           <th><h6 class="fs-4 fw-semibold mb-0">Status</h6></th>
                           <th><h6 class="fs-4 fw-semibold mb-0">RRN/UTR</h6></th>
                           <th><h6 class="fs-4 fw-semibold mb-0">Date</h6></th>
                          
                           
                        </tr>
                     </thead>
                     <tbody>
                        @foreach ($data['topup'] as $topup) <!-- Accessing the 'topup' from the 'data' array -->
                        <tr class="search-items">
                           <td>
                              <div class="d-flex align-items-center">
                                 <div class="ms-3">
                                    <div class="user-meta-info">
                                       <h6 class="user-name mb-0">{{ $topup->txnid }}</h6> <!-- Sender field -->
                                    </div>
                                 </div>
                              </div>
                           </td>
                           <td>
                              <div class="d-flex align-items-center">
                                 <div class="ms-3">
                                    <div class="user-meta-info">
                                       <h6 class="user-name mb-0">{{ $topup->amount }}</h6> <!-- Receiver field -->
                                    </div>
                                 </div>
                              </div>
                           </td>
                           <td><span class="usr-email-addr">{{ $topup->status }}</span></td> <!-- Txn Id -->
                           <td><span class="usr-location">{{ $topup->rrn }}</span></td> <!-- Amount -->
                           <td><span class="usr-ph-no">{{ $topup->date }}</span></td> <!-- Date -->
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

@include('users.footer')
