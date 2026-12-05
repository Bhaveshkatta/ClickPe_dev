@include('users.header')
<style>
   
      /* Spinner styles */
    .spinner {
        border: 8px solid #f3f3f3;
        border-top: 8px solid #3498db;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        animation: spin 1.5s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* Overlay with background blur */
    .spinner-overlay {
        display: none; /* Hidden by default */
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5); /* Semi-transparent black background */
        z-index: 9999; /* Ensure it appears above other content */
        justify-content: center;
        align-items: center;
        display: flex;
        backdrop-filter: blur(5px); /* Apply background blur */
    }
   
   
.mb-6.contact-occupation.style\= {
    padding-left: 64px;
}

</style>
<div class="container-fluid">

    <div class="card bg-light-info shadow-none position-relative overflow-hidden">
      <div class="card-body px-4 py-3">
        <div class="row align-items-center">
          <div class="col-9">
            <h4 class="fw-semibold mb-8">PPI Money Transfer</h4>
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a class="text-muted" href="/">Dashboard</a></li>
                <li class="breadcrumb-item" aria-current="page">PPI</li>
              </ol>
            </nav>
          </div>
          <div class="col-3">
            <div class="text-center mb-n5">  
              <img src="{{url('assets')}}/images/dmtlogo.png" alt="" class="img-fluid mb-n4">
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
                
              @if(!$ppiUser)
                  <div class="card" id="ppiForm">
                      <div class="card-header">
                          <h5>File Match Details Using Aadhaar Card Only</h5>
                      </div>
                      <div class="card-body">
                          <form id="merchantForm" class="mt-3" action="{{ route('ppiwallet') }}" method="POST">
                              @csrf
                              <input type="hidden" name="user_id" value="{{ $userId }}">
                              <div class="row">
                                  <div class="col-md-6">
                                      <label for="name" class="form-label">Name</label>
                                      <input type="text" name="name" id="name" class="form-control" required>
                                  </div>
                                  <div class="col-md-6">
                                      <label for="mobile" class="form-label">Mobile</label>
                                      <input type="text" name="mobile" id="mobile" class="form-control" required>
                                  </div>
                                  <div class="col-md-6">
                                      <label for="email" class="form-label">Email</label>
                                      <input type="email" name="email" id="email" class="form-control" required>
                                  </div>
                                  <div class="col-md-6">
                                      <label for="pan_number" class="form-label">PAN Number</label>
                                      <input type="text" name="pan_number" id="pan_number" class="form-control" required>
                                  </div>
                                  <div class="col-md-6">
                                      <label for="firmname" class="form-label">Firm Name</label>
                                      <input type="text" name="firmname" id="firmname" class="form-control" required>
                                  </div>
                                  <div class="col-md-6">
                                      <label for="address" class="form-label">Address</label>
                                      <input type="text" name="address" id="address" class="form-control" required>
                                  </div>
                                  <div class="col-md-6">
                                      <label for="pincode" class="form-label">Pincode</label>
                                      <input type="text" name="pincode" id="pincode" class="form-control" required>
                                  </div>
                                  <div class="col-md-6">
                                      <label for="state" class="form-label">State</label>
                                      <input type="text" name="state" id="state" class="form-control" required>
                                  </div>
                              </div>
                              <button type="submit" class="btn btn-success mt-3">Submit</button>
                          </form>
                      </div>

                  </div>
              @endif
              <div class="card mt-3" id="secondForm" style="display:none;">
                  <div class="card-body">
                      <form method="post" action="{{ route('generateUrl') }}">
                          @csrf
                          <input type="hidden" name="merchant_code" value="{{ $merchantCode }}">
                          <input type="submit" class="btn btn-primary" value="Money Transfer">
                      </form>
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
<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script> -->

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Check if the first form is visible
        var ppiForm = document.getElementById('ppiForm');
        var secondForm = document.getElementById('secondForm');

        if (ppiForm) {
            secondForm.style.display = 'none';
        } else {
            secondForm.style.display = 'block';
        }
    });
</script>
<script>
    $(document).ready(function() {
        @if (session('status'))
            const modalMessage = "{{ session('message') }}"; 
            $('#modalMessage').text(modalMessage); 
            $('#successModal').modal('show'); 
        @endif
    });
</script>
<script>
    @if (isset($url) && isset($encdata))
        // Show the success modal
        $('#successModal').modal('show');

        setTimeout(function() {
            $('form').submit();
        }, 2000);  
    @endif
</script>

@include('users/footer')