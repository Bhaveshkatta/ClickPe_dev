@include('admin.header')
 <style>

 </style>
<div class="row">
   <div class="col-lg-12 ">
      <div class="card ">
         <div class="card-header" style="width: 100%; display: block;">
             <div class="row" style="align-items: center;">
                 <div class="col-md-6 col-sm-12">
                      <h4 class="card-title">Pg List</h4>
                 </div>
               
             </div>
         </div>
         
<div class="card-body p-4">
    <!-- Scrollable table wrapper -->
    <div data-bs-spy="scroll" data-bs-target="#navbar-example2" data-bs-offset="0" class="scrollspy-example" tabindex="0">
  <table datatable id="pgListTable" class="table border table-striped table-bordered display text-nowrap">
    <thead>
        <tr>
            <th>#</th>
            <th>PG NAME</th>
            <th>Status</th> <!-- Column for On/Off button -->
        </tr>
    </thead>
    @php
        $i = 0;
    @endphp
    <tbody>
        @foreach($pg_list as $dataa)
        <tr>
            <td>{{ ++$i }}</td>
            <td>{{ $dataa->pg_name }}</td>
            <td>
                <!-- On/Off Button -->
                <button 
                    class="btn btn-sm {{ $dataa->status ? 'btn-success' : 'btn-danger' }}" 
                    onclick="updateStatus({{ $dataa->id }}, this)">
                    {{ $dataa->status ? 'On' : 'Off' }}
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
</div>



<div class="row">
   <div class="col-lg-12 ">
      <div class="card ">
         <div class="card-header" style="width: 100%; display: block;">
             <div class="row" style="align-items: center;">
                 <div class="col-md-6 col-sm-12">
                      <h4 class="card-title">Pg List</h4>
                 </div>
               
             </div>
         </div>
         
<div class="card-body p-4">
    <!-- Scrollable table wrapper -->
    <div data-bs-spy="scroll" data-bs-target="#navbar-example2" data-bs-offset="0" class="scrollspy-example" tabindex="0">
  <table datatable id="pgListTable" class="table border table-striped table-bordered display text-nowrap">
    <thead>
        <tr>
            <th>#</th>
            <th>PG NAME</th>
            <th>Status</th> <!-- Column for On/Off button -->
        </tr>
    </thead>
    @php
        $i = 0;
    @endphp
    <tbody>
        @foreach($pg_list as $dataa)
        <tr>
            <td>{{ ++$i }}</td>
            <td>{{ $dataa->pg_name }}</td>
            <td>
                <!-- On/Off Button -->
                <button 
                    class="btn btn-sm {{ $dataa->status ? 'btn-success' : 'btn-danger' }}" 
                    onclick="updateStatus({{ $dataa->id }}, this)">
                    {{ $dataa->status ? 'On' : 'Off' }}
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
</div>


<script>
    // Function to handle status update
   function updateStatus(id, button) {
    fetch(`/update-status/${id}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}' // CSRF token for security
        }
    })
    .then(response => response.json())
    .then(data => {
        console.log(data); // Debugging line
        if (data.success) {
            // Update button UI based on the new status
            const isOn = data.new_status;
            button.className = isOn ? 'btn btn-sm btn-success' : 'btn btn-sm btn-danger';
            button.innerText = isOn ? 'On' : 'Off';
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