@include('admin.header')
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>


<div class="row">
    
    
       @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                  <strong>{{ session('status')}}</strong>  {{ session('message') }}
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                    
                @endif
    <div class="col-12">
        <div class="card">
           
            <div class="card-body">
                <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap bt" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Username</th>
                            <th>Parent</th>
                            <th>Phone</th>
                            <th>Role</th>
                            <th>Wallet</th>
                            <th>Aadhar Kyc Price</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    @php
                    $i = 0;
                    @endphp
                    <tbody>
                        @foreach($listMember as $member)
                        <tr>
                            <td>{{ ++$i }}<input type="text" class="userid" value="{{ $member->id }}" hidden>
                            <input type="text" class="username" value="{{ $member->username }}" hidden>
                                <input type="text" class="kycp" value="{{ $member->aadhaarkyc_price }}" hidden>
                            </td>
                            <td>{{ $member->name }}</td>
                            <td>{{ $member->username }}</td>
                            <td>{{ $member->ownerName }}</td>
                            <td>{{ $member->phone }}</td>
                            <td>{{ $member->roleName }}</td>
                            <td>{{ $member->wallet }}</td>
                            <td>{{ $member->aadhaarkyc_price }}</td>
                            <td>
                                <button type="button" class="btn btn-info addlimit" data-toggle="modal" data-target="#exampleModalCenter">Set Limit</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Update Limit</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="post" action="{{ route('kycprice') }}">
                    @csrf
                    <input type="hidden" name="userid" id="userid" required>
                    <div class="mb-3 row">
                        <label class="col-lg-4 col-form-label" for="user_id2">User Name</label>
                        <div class="col-lg-8">
                            <input type="text" class="form-control" name="user_id" id="user_id2" readonly required value="">
                            <div class="invalid-feedback">
                                User Name
                            </div>
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label class="col-lg-4 col-form-label" for="limit2">Aadhaar Kyc price</label>
                        <div class="col-lg-8">
                            <input type="number" class="form-control" name="kycprice" id="limit2" required value="">
                            <div class="invalid-feedback">
                               kyc Price
                            </div>
                        </div>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save changes</button>
            </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Handle the button click
        $('.addlimit').on('click', function() {
            var row = $(this).closest('tr');
            var user_id = row.find('.userid').val();
            var limit = row.find('.kycp').val();
            var user = row.find('.username').val();
            
            
            $('#user_id2').val(user);
            $('#userid').val(user_id);
            $('#limit2').val(limit);
        });
    });
</script>


@include('admin.footer')