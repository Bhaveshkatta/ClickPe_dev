@include('admin.header')

<head>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet" />

</head>
<style>
.select2-container--default .select2-selection--multiple .select2-selection__choice {
    color: black !important;
}

.select2-container--default .select2-results__option {
    color: black !important;
}
</style>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                  Pg-Switching
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
<!--                 <form id="formdata" method="POST">
                        <input type="hidden" name="user_id" id="uuid">
                        @csrf
                        <table id="file_export" class="table border table-striped table-bordered display text-nowrap">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Card Name</th>
                                    <th> Select Pg </th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                                    @foreach ($card as $key => $item)
                                    <tr>
                                           <td>{{++$key}}</td>
                                        <td>
                                           {{$item->card_name}}
                                        </td>
                                             <td>
                                        <select name="card_id[]" class="form-control" multiple>
                                            <option value="">-- Select PG(s) --</option>
                                            @foreach ($pglist as $key => $item)
                                                <option value="{{ $item->id }}">{{ $item->pg_name }}</option>
                                            @endforeach
                                        </select>
                                        </td>
                                        <td>
                                    <button type="submit" class="btn btn-primary float-end">Save Charges</button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </form>
-->    
<form id="formdata" method="POST" action="">
    @csrf
    <input type="hidden" name="user_id" id="uuid">

    <table id="file_export" class="table border table-striped table-bordered display text-nowrap">
        <thead>
            <tr>
                <th>#</th>
                <th>Card Name</th>
                <th>Select PG(s)</th>
                <th>Action</th>
            </tr>
        </thead>
    <tbody>
    @foreach ($card as $key => $item)
        @php
            $selectedPgIds = json_decode($item->pg_id, true);
            if (!is_array($selectedPgIds)) {
                $selectedPgIds = $item->pg_id ? [$item->pg_id] : [];
            }
        @endphp
        <tr>
            <td>{{ ++$key }}</td>
            <td>{{ $item->card_name }}</td>
            <td>
                <select name="pg_ids[{{ $item->id }}][]" class="form-control select2" multiple>
                    <option value="">-- Select PG(s) --</option>
                    @foreach ($pglist as $pg)
                        <option value="{{ $pg->id }}" {{ in_array($pg->id, $selectedPgIds) ? 'selected' : '' }}>
                            {{ $pg->pg_name }}
                        </option>
                    @endforeach
                </select>
            </td>
            <td>
                <button type="submit" class="btn btn-primary">Save Charges</button>
            </td>
        </tr>
    @endforeach
</tbody>




    </table>
</form>

</div>
            </div>
        </div>
    </div>
</div>

<!-- Include jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        $('.select2').select2({
            placeholder: "Select PG(s)",
            allowClear: true
        });
    });
</script>

<script>
    $(document).ready(function() {
        
        $('#uuid').val($('#uidd').val());

        
        $('#formdata').submit(function(e) {
            e.preventDefault();  

            var formData = $(this).serialize();

            $.ajax({
                url: '{{ route('update-pg') }}',  
                method: 'POST',
                data: formData,
                success: function(response) {
                    alert('Data updated successfully!');
                },
                error: function(xhr, status, error) {
                    alert('Error updating data: ' + error);
                }
            });
        });
    });
</script>



@include('admin.footer')