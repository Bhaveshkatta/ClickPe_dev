<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    sdfsdfsd
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                 <form id="formdata" method="POST">
                        <input type="hidden" name="user_id" id="uuid">
                        @csrf
                        <table id="file_export" class="table border table-striped table-bordered display text-nowrap">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>From</th>
                                    <th>To</th>
                                    <th>Amount</th>
                                    <th>Percent</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($tableData as $item)
                                    <tr>
                                        <td>
                                            <input type="text" name="cty[]" value="{{ $item->card_id }}" hidden>
                                            <input type="text" name="id[]" value="{{ $item->id }}" hidden>
                                        </td>
                                        <td>
                                            <input type="text" name="froma[]" value="{{ $item->froma }}" class="form-control">
                                        </td>
                                        <td>
                                            <input type="text" name="toa[]" value="{{ $item->toa }}" class="form-control">
                                        </td>
                                        <td>
                                            <input type="text" name="amount[]" value="{{ $item->amount }}" class="form-control">
                                        </td>
                                        <td>
                                            {{ $item->percent }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div>
                            <button type="submit" class="btn btn-primary float-end">Save Charges</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Include jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function() {
        
        $('#uuid').val($('#uidd').val());

        
        $('#formdata').submit(function(e) {
            e.preventDefault();  

            var formData = $(this).serialize();

            $.ajax({
                url: '{{ route('updateCharges') }}',  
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

