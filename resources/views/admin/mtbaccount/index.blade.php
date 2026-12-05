@include('admin.header')
<div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">  
                                    <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap bt" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Account</th>
											<th>ifsc</th>
                                            <th>status</th>
                                            <th>date</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
    
                                        @php
                                        $i=0;
                                        @endphp
                                        <tbody>
                                            @foreach($mtbaccount as $account)
                                            <tr>
                                                <td>{{++$i}}</td>
                                                <td>{{$account->name}}</td>
                                                <td>{{$account->account}}</td>
												<td>{{$account->ifsc}}</td>
                                                <td>{{$account->status}}</td>
                                                <td>{{$account->date}}</td>
                                                <td> <button class="btn btn-danger delete-account" data-id="{{ $account->id }}">
                                                    Delete
                                                </button>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>        
                                </div>
                            </div>
                        </div> 
                    </div>
                    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {
    $(".delete-account").click(function () {
        let accountId = $(this).data("id");

        if (confirm("Are you sure you want to delete this account?")) {
            $.ajax({
                url: "{{ route('mtbaccountdelect') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: accountId
                },
                success: function (response) {
                    if (response.status === "success") {
                        alert("Account deleted successfully!");
                        location.reload(); 
                    } else {
                        alert("Error: " + response.message);
                    }
                },
                error: function () {
                    alert("Something went wrong!");
                }
            });
        }
    });
});
</script>
                    @include('admin.footer')