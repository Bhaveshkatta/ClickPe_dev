@include('admin.header')
<div class="row">
                        <div class="col-12">
                            <div class="card" style="overflow-x: scroll;width:96%;background: #fff;">
                                <div class="card-body">  
                                    <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive  nowarap bt" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Username</th>
											<th>Parent</th>
                                            <th>Phone</th>
                                            <th>Email</th>
                                            <th>Role</th>
                                            <th>Hold Amount</th>
                                            <th>Wallet</th>
                                           
                                            <?php /*?>  <th>Payout ACC Limit</th>
                                            <th>Payout Limit</th>
                                          <th>Quick transfer Limit</th>
                                            <th>MtB Account Limit</th><?php */?>
                                            

                                            <th>Action</th>
                                        </tr>
                                        </thead>
    
                                        @php
                                        $i=0;
                                        @endphp
                                        <tbody>
                                            @foreach($listMember as $member)
                                            <tr>
                                                <td>{{++$i}}</td>
                                                <td>{{$member->name}}</td>
                                                <td>{{$member->username}}</td>
												<td>{{$member->ownerName}}</td>
                                                <td>{{$member->phone}}</td>
                                                <td>{{$member->email}}</td>
                                                <td>{{$member->roleName}}</td>
                                                <td>{{$member->hold_amount}}</td>
                                                <td>{{$member->wallet}}</td>
                                               <?php /*?> <td>{{$member->p_acc_limit}}</td>
                                                <td>{{$member->plimit}}</td>
                                                <td>{{$member->qtlimit}}</td>
                                                <td>{{$member->mtb_account_limt}}</td><?php */?>
                                                <td>
                                                
                                                <button class="btn btn-info member-service" data-member = "{{$member->id}}">Service</button>
                                                <button class="btn btn-success member-view" data-member = "{{$member->id}}">View</button> 
                                                <button class="btn btn-primary member-edit" data-member = "{{$member->id}}">Edit</button>
                                                
                                                
                                                 <button class="btn btn-dark mt-1   ppi-kyc-charge" data-member="{{$member->id}}">PPI KYC Charge</button>
                         <button class="btn btn-dark  ppi-user-charge mt-1" data-member="{{$member->id}}">PPI  Charge</button>
                                                 
                           <button class="btn btn-dark  dmt-user-charge mt-1" data-member="{{$member->id}}">DMT  Charge</button>

                                               
                                                              
                                                 
                                                 
                                                 
                                                 
                                               <?php /*?> <button class="btn btn-dark  payoutlimit-edit" data-member="{{$member->id}}">Limits</button>
                                                <button class="btn btn-dark  pg-charge" data-member="{{$member->id}}">PG Charge</button>
                                                <button class="btn btn-dark  new-pg" data-member="{{$member->id}}">New PG Charge</button>
                                                <button class="btn btn-dark  mtb-charge" data-member="{{$member->id}}">MTB Charge</button>
                                                 <button class="btn btn-dark  mtb-account" data-member="{{$member->id}}">MTB Account</button>
                                               
                                                 <button class="btn btn-dark  kyc-payout-charge" data-member="{{$member->id}}">Kyc Payout Charge</button>
 <button class="btn btn-dark  advmtb-charge" data-member="{{$member->id}}">Adv Ex Transfer Charge</button>
 <button class="btn btn-dark  advmtb-account" data-member="{{$member->id}}">Adv ExTransfer Account</button>
 
<button class="btn btn-dark  creditcard-charge" data-member="{{$member->id}}">Cedit Card Charge</button>
<?php */?>




                                                @if($member->active == 1)
                                                    <button class="btn btn-danger change-user-status mt-1" data-member = "{{$member->id}}" data-type = 'deactivate'>Deactivate</button>
                                                @else
                                                    <button class="btn btn-success change-user-status mt-1" data-member = "{{$member->id}}" data-type = "activate">Activate</button>
                                                @endif
                                                
                                                <button class="btn btn-warning mt-1" onclick="openHoldModal({{ $member->id }}, 
                                                    {{ $member->hold_amount ?? 0 }})">
                                                     Hold Wallet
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
<div class="modal fade" id="backDropmodal" data-bs-backdrop="static"  data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title m-0" id="backDropmodalTitle">Center Modal</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div><!--end modal-header-->
            <div class="modal-body backDropmodal-body">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-soft-secondary btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
  $(document).ready(function() {
    $(document).on("click",'.member-login', function() {
      var $button = $(this);
      var memberId = $button.data("member");
      var originalText = $button.text();
      $button.text("Loading...");
      $button.prop('disabled',true);
      $.ajax({
          url : '/admin-member-login/'+memberId,
          success:function(data)
          {
                $button.text(originalText);
                $button.prop('disabled',false);
              if(data.status == 'SUCCESS')
              {
                    successRedir(data.message,"{{route('home')}}");
              }
              else
              {
                  error(data.message);
              }
          }
      })
    });
    
    $(document).on("click",'.member-service', function() {
      var $button = $(this);
      var memberId = $button.data("member");
      var originalText = $button.text();
      $button.text("Loading...");
      $button.prop('disabled',true);
      $.ajax({
          url : '/admin-member-service/'+memberId,
          success:function(data)
          {
                $button.text(originalText);
                $button.prop('disabled',false);
              if(data.status == 'SUCCESS')
              {
                   $("#backDropmodal").modal("show"); 
                   $("#backDropmodalTitle").html('Service List'); 
                   $(".backDropmodal-body").html(data.view); 
              }
              else
              {
                  error(data.message);
              }
          }
      })
    });
    
    $(document).on("click",'.member-view', function() {
      var $button = $(this);
      var memberId = $button.data("member");
      var originalText = $button.text();
      $button.text("Loading...");
      $button.prop('disabled',true);
      $.ajax({
          url : '/admin-member-view/'+memberId,
          success:function(data)
          {
                $button.text(originalText);
                $button.prop('disabled',false);
              if(data.status == 'SUCCESS')
              {
                    $("#backDropmodal").modal("show"); 
                    $("#backDropmodalTitle").html('View Member'); 
                    $(".backDropmodal-body").html(data.view);
              }
              else
              {
                  error(data.message);
              }
          }
      })
    });
    
    
    
    
    $(document).on("click",'.member-edit', function() {
        var $button = $(this);
        var memberId = $button.data("member");
        var originalText = $button.text();
        $button.text("Loading...");
        $button.prop('disabled',true);
        $.ajax({
            url : '/admin-member-edit/'+memberId,
            success:function(data)
            {
                $button.text(originalText);
                $button.prop('disabled',false);
                if(data.status == 'SUCCESS')
                {
                    $("#backDropmodal").modal("show"); 
                    $("#backDropmodalTitle").html('Edit Member'); 
                    $(".backDropmodal-body").html(data.view);
                }
                else
                {
                  error(data.message);
                }
          }
      })
    })
    
    
    
      $(document).on("click",'.payoutlimit-edit', function() {
        var $button = $(this);
        var memberId = $button.data("member");
        var originalText = $button.text();
        $button.text("Loading...");
        $button.prop('disabled',true);
        $.ajax({
            url : '/admin-Userplimit-edit/'+memberId,
            success:function(data)
            {
                $button.text(originalText);
                $button.prop('disabled',false);
                if(data.status == 'SUCCESS')
                {
                    $("#backDropmodal").modal("show"); 
                    $("#backDropmodalTitle").html('Member Payout Limit'); 
                    $(".backDropmodal-body").html(data.view);
                }
                else
                {
                  error(data.message);
                }
          }
      })
    })
    
    $(document).on("click",'.change-user-status', function() {
        var $button = $(this);
        var memberId = $button.data("member");
        var originalText = $button.text();
        $button.text("Loading...");
        $button.prop('disabled',true);
        var type = $button.data("type");
        $.ajax({
            url : '/change-user-status/'+type+'/'+memberId,
            success:function(data)
            {
                $button.text(originalText);
                $button.prop('disabled',false);
                if(data.status == 'SUCCESS')
                successReload(data.message);
                else
                error(data.message);
            }
        })
        
  })
  
  
$(document).on("click", ".pg-charge", function() {
    var memberId = $(this).data("member");
    window.location.href = '/admin-pgcharge/' + memberId;  
});

  $(document).on("click", ".new-pg", function() {
    var memberId = $(this).data("member");
    window.location.href = '/new-pgcharge/' + memberId;  
});
    
$(document).on("click", ".mtb-charge", function() {
    var memberId = $(this).data("member");
    window.location.href = '/admin-mtbcharge/' + memberId;  
});
  
  $(document).on("click", ".mtb-account", function() {
    var memberId = $(this).data("member");
    window.location.href = '/mtb-account/' + memberId;  
});


//  my code 


$(document).on("click", ".advmtb-charge", function() {
    var memberId = $(this).data("member");
    window.location.href = '/admin-advmtbcharge/' + memberId;  
});

$(document).on("click", ".creditcard-charge", function() {
    var memberId = $(this).data("member");
    window.location.href = '/admin-creditcard-charge/' + memberId;  
});





  
  $(document).on("click", ".advmtb-account", function() {
    var memberId = $(this).data("member");
    window.location.href = '/advmtb-account/' + memberId;  
});

//  my code






  
  });
  
$(document).on("click", ".ppi-kyc-charge", function() {
    var memberId = $(this).data("member");
    window.location.href = '/ppicharge/' + memberId;  
});

$(document).on("click", ".ppi-user-charge", function() {
    var memberId = $(this).data("member");
    window.location.href = '/ppi-user-charge/' + memberId;  
});


$(document).on("click", ".dmt-user-charge", function() {
    var memberId = $(this).data("member");
    window.location.href = '/dmt-user-charge/' + memberId;  
});




$(document).on("click", ".kyc-payout-charge", function() {
    var memberId = $(this).data("member");
    window.location.href = '/kyc-payout-charge/' + memberId;  
});

</script>
<script>

function openHoldModal(uid, holdAmount)
{
    $("#backDropmodal").modal("show");

    $("#backDropmodalTitle").html("Hold Wallet");

    $(".backDropmodal-body").html(`
        <div class="mb-3">
            <label class="form-label">Hold Amount</label>
            <input type="number" 
                   class="form-control"
                   id="hold_amount"
                   value="${holdAmount}">
        </div>

        <input type="hidden" id="hold_uid" value="${uid}">
        <div class="text-center">
            <button class="btn btn-success" onclick="saveHoldWallet()">
                Save
            </button>
        </div>
    `);
}

</script>
<script>
    function saveHoldWallet()
{
    let uid = $("#hold_uid").val();
    let amount = $("#hold_amount").val();

    $.ajax({

        url: "{{ route('hold.wallet') }}",

        type: "POST",

        data: {
            _token: "{{ csrf_token() }}",
            uid: uid,
            hold_amount: amount
        },

        success:function(res){

            alert(res.message);

            location.reload();

        },

        error:function(){
            alert("Error");
        }

    });
}
</script>

@include('admin.footer')