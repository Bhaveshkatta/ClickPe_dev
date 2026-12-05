@include('admin.header')
<div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">  
                                    <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Date</th>
                                            <th>User Name</th>
											<th>Mobile</th>
                                            <th>Aadhaar</th>
                                            <th>Aadhaar Name</th>
                                            <th>Care Of</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
    
                                        @php
                                        $i=0;
                                        @endphp
                                        <tbody>
                                            @foreach($aadhaarkyc as $kyc)
                                            <tr>
                                                <td>{{++$i}}</td>
                                                <td>{{$kyc->create_at}}</td>
                                                <td>{{$kyc->username}}({{$kyc->name}})</td>
												<td><span class="badge bg-primary">{{$kyc->mobile}}</span></td>
                                                <td>XXXX-XXXX-{{substr($kyc->aadhaar_number,8)}}</td>
                                                <td>{{$kyc->full_name}}</td>
                                                <td>{{$kyc->care_of}}</td>
                                                <td>
                                                     <input type="hidden" id="rpid" value="{{$kyc->id}}">
                                                    <button id="downloadPdf" class="btn btn-primary">KYC View</button> 
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>        
                                </div>
                            </div>
                        </div> 
                    </div>


<script>
   $(document).on("click", "#downloadPdf", function() {
    var rid = $(this).closest('tr').find('input#rpid').val();
    if (!rid) {
        info('Invalid Data!');
        return; 
    }

    $.ajax({
        url: '/kyc-pdf', // Ensure this URL matches your route
        method: 'GET',
        data: { id: rid },
        xhrFields: {
            responseType: 'blob' // Important to handle binary data
        },
        success: function(data) {
            var blob = new Blob([data], { type: 'application/pdf' });
            var link = document.createElement('a');
            link.href = window.URL.createObjectURL(blob);
            link.download = 'receipt.pdf'; // Specify the filename
            link.click();

            $("#staticBackdrop").modal("hide");
        },
        error: function(xhr) {
            $("#staticBackdrop").modal("hide");
            info('An error occurred while downloading the PDF.');
        }
    });   
});
</script>

@include('admin.footer')