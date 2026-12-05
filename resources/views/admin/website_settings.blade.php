@include('admin.header')

<div class="row">
   <div class="col-lg-6">
      <div class="card">
         <div class="card-header">
            <h4 class="card-title">Add Website Banner</h4>
         </div>
         <div class="card-body p-4">
            <form id="bannerForm" enctype="multipart/form-data">
               @csrf
               <div class="mb-3">
                  <label class="form-label">Banner Image</label>
                  <input type="file" name="img" id="bannerImage" class="form-control" accept="image/*" required>
               </div>
               <button type="submit" class="btn btn-primary w-100">Upload Banner</button>
            </form>
         </div>
      </div>
   </div>
</div>

{{-- === Banner List === --}}
<div class="row mt-4">
   <div class="col-lg-12">
      <div class="card">
         <div class="card-header">
            <h4 class="card-title">Uploaded Banners</h4>
         </div>
         <div class="card-body">
            @if(session('success'))
               <div class="alert alert-success">{{ session('success') }}</div>
            @elseif(session('error'))
               <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="table-responsive">
               <table class="table table-bordered align-middle text-nowrap">
   <thead class="table-light">
      <tr>
         <th width="10%">#</th>
         <th width="50%">Banner Image</th> 
         <th  >Created At</th>
          <th>Status</th> 
         <th  >Action</th>
      </tr>
   </thead>
   <tbody>
      @forelse($banners as $key => $banner)
         <tr>
            <td>{{ $key + 1 }}</td>
            <td>
               <img src="{{ asset($banner->img) }}" 
                    alt="Banner" 
                    class="img-thumbnail rounded shadow-sm" 
                    style="max-width: 180px; height: auto; object-fit: cover;">
            </td>
            <td class="text-center"> 
              {{ \Carbon\Carbon::parse($banner->created_at)->format('d-M-Y h:i A')}}
            </td>
            <td style="text-align:center">
              <!--switch toggle-->
                 <div class="form-check form-switch d-flex justify-content-center">
                  <input class="form-check-input toggle-status" 
                         type="checkbox" 
                         data-id="{{ $banner->id }}" 
                         {{ $banner->is_active ? 'checked' : '' }}>
               </div>
            </td> 
            
            <td class="text-center"> 
               
               <button type="button" 
                       class="btn btn-danger btn-sm deleteBanner" 
                       data-id="{{ $banner->id }}">
                  <i class="fa fa-trash"></i> Delete
               </button>
            </td>
         </tr>
      @empty
         <tr>
            <td colspan="4" class="text-center text-muted">No banners uploaded yet.</td>
         </tr>
      @endforelse
   </tbody>
</table>

            </div>
         </div>
      </div>
   </div>
</div>

@include('admin.footer')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function () {

    // === Upload Banner (same as before) ===
    $('#bannerForm').on('submit', function (e) {
        e.preventDefault();
        let formData = new FormData(this);

        Swal.fire({
            title: 'Uploading...',
            text: 'Please wait while we save your banner.',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });
        $.ajax({
            url: "{{ route('admin.banner.store') }}",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                Swal.close();
                if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Uploaded!',
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('Error!', response.message, 'error');
                }
            },
            error: function () {
                Swal.close();
                Swal.fire('Error!', 'Something went wrong. Try again.', 'error');
            }
        });
    });

    // === SweetAlert Delete Confirmation ===
    $('.deleteBanner').on('click', function () {
        let bannerId = $(this).data('id');
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Deleting...',
                    text: 'Please wait...',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });

                $.ajax({
                    url: "{{ url('/admin/banner/delete') }}/" + bannerId,
                    type: 'GET',
                    success: function (response) {
                        Swal.close();
                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: response.message,
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Error!', response.message, 'error');
                        }
                    },
                    error: function () {
                        Swal.close();
                        Swal.fire('Error!', 'Something went wrong while deleting.', 'error');
                    }
                });
            }
        });
    });
    
      // 🔹 Toggle Active / Inactive
    $('.toggle-status').on('change', function () {
        let bannerId = $(this).data('id');
        let status = $(this).is(':checked') ? 1 : 0;

        $.ajax({
            url: "{{ route('admin.banner.status') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                id: bannerId,
                status: status
            },
            success: function (response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Updated!',
                        text: response.message,
                        timer: 1000,
                        showConfirmButton: false
                    });
                }
            },
            error: function () {
                Swal.fire('Error!', 'Something went wrong. Try again.', 'error');
            }
        });
    });
});
</script>
