<style>
    .smaller-image { max-width: 150px; max-height: 120px; }
    .scrollable-row { overflow-x: auto; white-space: nowrap; max-width: 100%; }
</style>

<div class="col-md-12">
    <div class="card">
        <div class="card-body">
            <div class="mb-2"></div>
            <center>
                <img src="{{ $logo }}" alt="" class="img-fluid smaller-image"/>
            </center>
            <div class="container-fluid mt-3 mb-3">
                <div class="row d-flex justify-content-center align-items-center">
                    <div class="col-md-12">
                        <input id="search" type="text" class="form-control" placeholder="Search Recharge Price">
                    </div>
                </div>
            </div>
            <!-- Recharge Plans -->
            <div class="row row-class mt-3">
                @forelse($plans as $plan)
                <div class="col-md-12 inn-class">
                    <div class="card inner" data-damount="{{ $plan['amount'] }}">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <p><b>Validity:</b> {{ $plan['validity'] }}</p>
                                    <p><b>Details:</b> {{ $plan['description'] }}</p>
                                </div>
                                <div class="col-md-4 text-end">
                                    <button class="btn btn-danger select-plan" data-amount="{{ $plan['amount'] }}">
                                        ₹ {{ $plan['amount'] }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <p>No Recharge Plans Available</p>
                        </div>
                    </div>
                </div>
                @endforelse
            </div>

            <!-- Search -->
            
        </div>
    </div>
</div>

<script>
$(document).ready(function () {
    $('#search').on('input', function () {
        var searchTerm = $(this).val();
        $('.inner').each(function () {
            $(this).toggle($(this).data('damount').toString().includes(searchTerm));
        });
    });

    $(document).on('click', '.select-plan', function () {
        $('#amount').val($(this).data('amount'));
        $('#plansModal').modal('hide');
        $(".recharge").show();
    });
});
</script>
