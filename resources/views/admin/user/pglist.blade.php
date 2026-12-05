@include('admin.header')
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
<style>
td input {
    margin-bottom: 10px; /* Space between inputs */
    width: 100%; /* Makes inputs full-width */
    border: none; /* Disable border */
    outline: none; /* Remove outline on focus */
    background-color: transparent; /* Optional: set background to transparent */
}

</style>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body"> 
            <a href="{{ route('admin.new-create') }}" class="btn btn-sm btn-primary">Add New PG</a>

                @if (session('status'))
                    <div class="alert alert-{{ session('status') === 'SUCCESS' ? 'success' : 'danger' }}">
                        {{ session('message') }}
                    </div>
                @endif
                <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>PG NAME</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    @php $i = 0; @endphp
                    <tbody>
                        @foreach($pg_list as $dataa)
                        <tr data-pg-id="{{ $dataa->id }}">
                            <td>{{ ++$i }}</td>
                            <td>{{ $dataa->pg_name }}</td>
                            <td>
                              <button 
                                class="btn btn-sm {{ $dataa->status == 0 ? 'btn-success' : 'btn-danger' }}" 
                                onclick="updateStatus({{ $dataa->id }}, this)"
                                data-pg-id="{{ $dataa->id }}">
                                {{ $dataa->status == 0 ? 'Active' : 'Inactive' }}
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

<!-- Duplicate Table with Different Data -->
<!--<div class="row mt-4"> -->
<!--    <div class="col-12">-->
<!--        <div class="card">-->
<!--            <div class="card-body"> -->
<!--                <h4 class="card-title">New PG List</h4>-->
<!--                <table id="datatable-buttons-2" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">-->
<!--                    <thead>-->
<!--                        <tr>-->
<!--                            <th>#</th>-->
<!--                            <th>PG NAME</th>-->
<!--                            <th>Status</th>-->
<!--                        </tr>-->
<!--                    </thead>-->
<!--                    @php $j = 0; @endphp-->
<!--                    <tbody>-->
<!--                        @foreach($pg_list_2 as $dataa)-->
<!--                        <tr data-pg-id="{{ $dataa->id }}">-->
<!--                            <td>{{ ++$j }}</td>-->
<!--                            <td>{{ $dataa->pg_name }}</td>-->
<!--                            <td>-->
<!--                               <button -->
<!--                                    class="btn btn-sm {{ $dataa->status == 0 ? 'btn-success' : 'btn-danger' }}" -->
<!--                                    onclick="updateStatuss({{ $dataa->id }}, this)">-->
<!--                                    {{ $dataa->status == 0 ? 'Active' : 'Inactive' }}-->
<!--                                </button>-->
<!--                            </td>-->
<!--                        </tr>-->
<!--                        @endforeach-->
<!--                    </tbody>-->
<!--                </table>        -->
<!--            </div>-->
<!--        </div>-->
<!--    </div> -->
<!--</div>-->
<script>
    
  $(document).ready(function() {
    $('#typech').val($('#typech').prop('checked') ? '1' : '0');
    
    $('#typech').change(function() {
        if ($(this).prop('checked')) {
            $(this).val('1');  
        } else {
            $(this).val('0'); 
        }
    });
});


$(document).ready(function() {
    $("#a-bank").change(function() {
        // Get the selected option
        var selectedOption = $(this).find("option:selected");
        var ifscCode = selectedOption.data("ifsc"); 
        $("#a-ifsc").val(ifscCode); // Example: assuming you have an input field with ID 'ifsc-input'
    });
});



  $(document).ready(function() {
    $('#searchable-select').select2({
      placeholder: 'Search for an option',
      allowClear: true
    });
  });

    

// Function to update status
function updateStatus(id, button) {
    fetch(`/update-status/${id}`, {  
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}' 
        },
        body: JSON.stringify({}) 
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const isActive = data.new_status == "0"; 
            button.className = isActive ? 'btn btn-sm btn-success' : 'btn btn-sm btn-danger';
            button.innerText = isActive ? 'Active' : 'Inactive';

            setTimeout(() => {
                location.reload();  
            }, 1000); 
        } else {
            alert('Failed to update status.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
}


function updateStatuss(id, button) {
    fetch(`/new-update-status/${id}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}' 
        },
        body: JSON.stringify({})
    })
    .then(response => response.json())
    .then(data => {
        console.log(data); 

        if (data.success) {
            const isActive = data.new_status == "0"; 
            button.className = isActive ? 'btn btn-sm btn-success' : 'btn btn-sm btn-danger';
            button.innerText = isActive ? 'Active' : 'Inactive';

            setTimeout(() => {
                location.reload();
            }, 1000); 
        } else {
            alert('Failed to update status.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
}


</script>

@include('admin.footer')