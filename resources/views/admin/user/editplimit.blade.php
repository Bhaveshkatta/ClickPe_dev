<!DOCTYPE html>
<html>
   <head>
      <style>
         body {
         font-family: Arial, sans-serif;
         }
         .container {
         max-width: 500px;
         margin: 0 auto;
         padding: 20px;
         border: 1px solid #ccc;
         border-radius: 5px;
         }
         h1 {
         text-align: center;
         }
         .info {
         margin-top: 20px;
         }
         .info p {
         margin: 5px 0;
         }
      </style>
   </head>
   <body>
      <div class="container">
         <div class="info">
            <form id="userEditSubmit">
               <div class="form-group">
                  <label for="exampleInputPassword1">Payout Limit</label>
                  <input type="text" class="form-control" id="exampleInputPassword1" placeholder="Enter Limit" name="payout_limit" value="{{$plimit}}">
               </div>
               <div class="form-group">
                  <label for="exampleInputPassword1">Quick Transfer  Limit</label>
                  <input type="text" class="form-control" id="exampleInputPassword1" placeholder="Enter Limit" name="qt_limit" value="{{$qtlimit}}">
               </div>
               <div class="form-group">
                  <label for="exampleInputPassword1">Payout Account  Limit</label>
                  <input type="text" class="form-control" id="exampleInputPassword1" placeholder="Enter Limit" name="payout_acc_limit" value="{{$p_acc_limit}}">
               </div>
               
                <div class="form-group">
                  <label for="exampleInputPassword1">MTB Account  Limit</label>
                  <input type="text" class="form-control" id="exampleInputPassword1" placeholder="Enter Limit" name="mtb_account_limt" value="{{$mtb_account_limt}}">
               </div>
               <input type="hidden" value="{{$id}}" name="uid">
               <button type="submit" class="btn btn-primary">Submit</button>
            </form>
         </div>
      </div>
   </body>
</html>
<script>
    $("#userEditSubmit").on('submit',function(e){
        e.preventDefault();
        var formData = new FormData(this);
        formData.append('_token', '{{ csrf_token() }}');
        $.ajax({
            url : '{{route("admin.update.user.plimit")}}',
            method :'post',
            data:formData,
                processData:false,
                contentType:false,
                cache:false,
                success:function(data)
                {
                    if(data.status == 'SUCCESS')
                    successReload(data.message);
                    else
                    error(data.message);
                }
            })
    })
</script>