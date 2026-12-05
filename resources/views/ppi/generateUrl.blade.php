@include('users/header')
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
 <head>


</head>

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
          <div id="content">
            <div class="row">
                  <div class="col-lg-3"></div>
                  <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h5>Money Transfer Login</h5>
                    @if (isset($url) && isset($encdata))
                       <form method="post" action="{{ $url }}" target="_blank">
                        @csrf
                        <textarea name="encdata" style="display:none">{{ $encdata }}</textarea>
                        <input type="submit" class="btn btn-primary" value="Proceed with Money Transfer">
                    </form>
                    @endif
                </div>
            </div>
       </div>
   </div>
          </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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

        // Automatically submit the form after a delay of 2 seconds (for showing modal)
        setTimeout(function() {
            $('form').submit();  // Submit the form to the generated URL
        }, 2000);  
    @endif
</script>

@include('users/footer')