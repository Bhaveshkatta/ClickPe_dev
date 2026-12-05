

<form id="send-for-reset">
    <div class="mb-5">
        <h2 class="fw-bolder fs-7 mb-3">Forgot your {{$type}}?</h2>
            <p class="mb-0 ">   
                Please enter the email address associated with your account and We will email you a link to reset your password.                
            </p>
    </div>
    @csrf

    <div class="input-box">
        <input type="email" class="form-control" id="femailid" aria-describedby="emailHelp">
    </div>
    <button type="submit" class="btn btn-primary w-100 py-8 mb-3">Forgot {{ucfirst($type)}}</button>
    <a href="/" class="btn btn-primary w-100 py-8 mb-3" style="display: block; margin-top: 10px; padding: 12px;">Back to Login</a>
</form>
   
<script>
    $(document).ready(function(){
        $("#send-for-reset").on('submit',function(e){
            e.preventDefault();
            var email = $("#femailid").val();
            var check = validateEmail(email);
            if(!check)
            {
                error('Please enter valid email');
                return;
            }
            $.ajax({
                url : '/forgot-pass-mail',
                method : 'POST',
                data : {
                    '_token' : '{{ csrf_token() }}',
                    'email' : email,
                    'type' : '{{$type}}'
                },
                success:function(data)
                {
                    if(data.status == 'SUCCESS')
                    {
                        successReload(data.message);
                    }
                    else
                    {
                        error(data.message);
                    }
                }
            })
        })
        function validateEmail(email) {
          var emailPattern = /^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/;
          return emailPattern.test(email);
        }
    })
</script>