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

        .service-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 15px;
            border: 1px solid #e9ecef;
            border-radius: 10px;
            margin-bottom: 12px;
            background: #fff;
        }

        .service-row label {
            margin: 0;
            font-weight: 600;
            color: #444;
        }

        .service-row .form-check-input {
            width: 22px;
            height: 22px;
            margin: 0;
        }

        @media(max-width:576px) {
            .service-row {
                padding: 10px 12px;
            }

            .card-body {
                padding: 15px !important;
            }

            .btn-save {
                width: 100%;
            }
        }

        .container {
            max-width: 500px;
            width: 100%;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 12px;
            background: #fff;
        }

        @media (max-width:576px) {

            .container {
                max-width: 100%;
                padding: 15px;
                border: none;
                border-radius: 0;
            }

            .service-row {
                padding: 12px;
            }

            .service-row label {
                font-size: 15px;
            }

            .btn-save {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="info">
            <div class="form-validation">
                <!-- <form class="needs-validation manage-service" novalidate >
                  <div class="row ">
                     <div class="col-xl-12">
                      <?php /*?>  <div class="mb-3 row">
                           <label class="col-lg-5 col-form-label" for="validationCustom03">AEPS
                           </label>
                           <div class="col-lg-7">
                                @if($aeps == 1)
                                    <input class="form-check-input form-control" type="checkbox" value="1" name="aeps" checked="">
                                @else
                                    <input class="form-check-input form-control" type="checkbox" value="1" name="aeps" >
                                @endif
                           </div>
                        </div>
 <div class="mb-3 row">
                           <label class="col-lg-5 col-form-label" for="validationCustom03">BBPS
                           </label>
                           <div class="col-lg-7">
                                @if($bbps == 1)
                                    <input class="form-check-input form-control" type="checkbox" value="1" name="bbps" checked="">
                                @else
                                    <input class="form-check-input form-control" type="checkbox" value="1" name="bbps" >
                                @endif
                           </div>
                        </div>
 <div class="mb-3 row">
                           <label class="col-lg-5 col-form-label" for="validationCustom03">UTI
                           </label>
                           <div class="col-lg-7">
                                @if($uti == 1)
                                    <input class="form-check-input form-control" type="checkbox" value="1" name="uti" checked="">
                                @else
                                    <input class="form-check-input form-control" type="checkbox" value="1" name="uti" >
                                @endif
                           </div>
                        </div>
                           <div class="mb-3 row">
                           <label class="col-lg-5 col-form-label" for="validationCustom03">Payout
                           </label>
                           <div class="col-lg-7">
                                @if($payout == 1)
                                    <input class="form-check-input form-control" type="checkbox" value="1" name="payout" checked="">
                                @else
                                    <input class="form-check-input form-control" type="checkbox" value="1" name="payout" >
                                @endif
                           </div>
                        </div>
  <div class="mb-3 row">
                           <label class="col-lg-5 col-form-label" for="validationCustom03">Q-Transfer
                           </label>
                           <div class="col-lg-7">
                                @if($qtransfer == 1)
                                    <input class="form-check-input form-control" type="checkbox" value="1" name="qtransfer" checked="">
                                @else
                                    <input class="form-check-input form-control" type="checkbox" value="1" name="qtransfer" >
                                @endif
                           </div>
                        </div>
 <div class="mb-3 row">
                           <label class="col-lg-5 col-form-label" for="validationCustom03">Wallet to Wallet
                           </label>
                           <div class="col-lg-7">
                                @if($wallettowallet == 1)
                                    <input class="form-check-input form-control" type="checkbox" value="1" name="wallettowallet" checked="">
                                @else
                                    <input class="form-check-input form-control" type="checkbox" value="1" name="wallettowallet" >
                                @endif
                           </div>

                        </div>

  <div class="mb-3 row">
                           <label class="col-lg-5 col-form-label" for="validationCustom03">xpress
                           </label>
                           <div class="col-lg-7">
                                @if($xpress == 1)
                                    <input class="form-check-input form-control" type="checkbox" value="1" name="xpress" checked="">
                                @else
                                    <input class="form-check-input form-control" type="checkbox" value="1" name="xpress" >
                                @endif
                           </div>

                        </div>
                        
                         <div class="mb-3 row">
                           <label class="col-lg-5 col-form-label" for="validationCustom03">KYC Wallet
                           </label>
                           <div class="col-lg-7">
                                @if($kyc_xpress == 1)
                                    <input class="form-check-input form-control" type="checkbox" value="1" name="kyc_xpress" checked="">
                                @else
                                    <input class="form-check-input form-control" type="checkbox" value="1" name="kyc_xpress" >
                                @endif
                           </div>

                        </div>
                        
                        <div class="mb-3 row">
                           <label class="col-lg-5 col-form-label" for="validationCustom03">M-T-B
                           </label>
                           <div class="col-lg-7">
                                @if($mtb == 1)
                                    <input class="form-check-input form-control" type="checkbox" value="1" name="mtb" checked="">
                                @else
                                    <input class="form-check-input form-control" type="checkbox" value="1" name="mtb" >
                                @endif
                           </div>

                        </div>
                        
                          
                        
                         <div class="mb-3 row">
                           <label class="col-lg-5 col-form-label" for="validationCustom03">New Wallet-Refill-by-PG
                           </label>
                           <div class="col-lg-7">
                                @if($New_wallet_refill == 1)
                                    <input class="form-check-input form-control" type="checkbox" value="1" name="New_wallet_refill" checked="">
                                @else
                                    <input class="form-check-input form-control" type="checkbox" value="1" name="New_wallet_refill" >
                                @endif
                           </div>
                           
                           
                          
                             <div class="mb-3 row">
                           <label class="col-lg-6 col-form-label" for="validationCustom03">Adv Express Transfer
                           </label>
                           <div class="col-lg-6">
                                @if($adv_xpress == 1)
                                    <input class="form-check-input form-control" type="checkbox" value="1" name="adv_xpress" checked="">
                                @else
                                    <input class="form-check-input form-control" type="checkbox" value="1" name="adv_xpress" >
                                @endif
                           </div>



                        </div>
                        
                         
                           
                           
                           
                           
                           
                           <div class="mb-3 row">
                           <label class="col-lg-5 col-form-label" for="validationCustom03">Eko Credit Card 
                           </label>
                           <div class="col-lg-7">
                                @if($credit_card == 1)
                                    <input class="form-check-input form-control" type="checkbox" value="1" name="credit_card" checked="">
                                @else
                                    <input class="form-check-input form-control" type="checkbox" value="1" name="credit_card" >
                                @endif
                           </div>
                        </div>
                        
                        
                        
                        <div class="mb-3 row">
                           <label class="col-lg-5 col-form-label" for="validationCustom03">Eko AEPS
                           </label>
                           <div class="col-lg-7">
                                @if($eko_aeps == 1)
                                    <input class="form-check-input form-control" type="checkbox" value="1" name="eko_aeps" checked="">
                                @else
                                    <input class="form-check-input form-control" type="checkbox" value="1" name="eko_aeps" >
                                @endif
                           </div>
                        </div>
                        
                        
                           <?php */?>
                           
                            <div class="mb-3 row">
                           <label class="col-lg-5 col-form-label" for="validationCustom03">PPI Wallet
                           </label>
                           <div class="col-lg-7">
                                @if($ppi == 1)
                                    <input class="form-check-input form-control" type="checkbox" value="1" name="ppi" checked="">
                                @else
                                    <input class="form-check-input form-control" type="checkbox" value="1" name="ppi" >
                                @endif
                           </div>

                        </div>

                       <?php /*?><div class="mb-3 row">
                           <label class="col-lg-5 col-form-label" for="validationCustom03">Wallet-Refill-by-PG
                           </label>
                           <div class="col-lg-7">
                                @if($wallet_refill == 1)
                                    <input class="form-check-input form-control" type="checkbox" value="1" name="wallet_refill" checked="">
                                @else
                                    <input class="form-check-input form-control" type="checkbox" value="1" name="wallet_refill" >
                                @endif
                           </div>

                        </div><?php */?>  
                       
                        <div class="mb-3 row">
                           <label class="col-lg-5 col-form-label" for="validationCustom03">Recharge
                           </label>
                           <div class="col-lg-7">
                                @if($recharge == 1)
                                    <input class="form-check-input form-control" type="checkbox" value="1" name="recharge" checked="">
                                @else
                                    <input class="form-check-input form-control" type="checkbox" value="1" name="recharge" >
                                @endif
                           </div>
                        </div>
                       
                     
                      
                        <div class="mb-3 row">
                           <label class="col-lg-5 col-form-label" for="validationCustom03">DMT
                           </label>
                           <div class="col-lg-7">
                                @if($dmt == 1)
                                    <input class="form-check-input form-control" type="checkbox" value="1" name="dmt" checked="">
                                @else
                                    <input class="form-check-input form-control" type="checkbox" value="1" name="dmt" >
                                @endif
                           </div>

                        </div>

                        <div class="mb-3 row">
                            <label class="col-lg-5 col-form-label text-start text-lg-end">
                               BBPS
                            </label>

                            <div class="col-lg-7">
                               @if($bbps == 1)
                                  <input class="form-check-input form-control"
                                         type="checkbox"
                                         value="1"
                                         name="bbps"
                                         checked="">
                               @else
                                  <input class="form-check-input form-control"
                                         type="checkbox"
                                         value="1"
                                         name="bbps">
                               @endif
                            </div>
                        </div>
                        
                       
                       
                        
                           
                           
                            
                   
                           
                           
                           
                        <input type="hidden" name="uid" value="{{$id}}">
                        <div class="mb-3 row">
                           <label class="col-lg-3 col-form-label" for="validationCustom02"></label>
                           <div class="col-lg-6">
                              <button class="btn btn-outline-primary w-10" type="submit">Save Changes</button>
                           </div>
                        </div>
                     </div>
                  </div>
               </form> -->


                <form class="needs-validation manage-service" novalidate>

                    <div class="service-row">
                        <label>PPI Wallet</label>
                        <input class="form-check-input" type="checkbox" value="1" name="ppi" {{ $ppi == 1 ? 'checked' : '' }}>
                    </div>

                    <div class="service-row">
                        <label>Recharge</label>
                        <input class="form-check-input" type="checkbox" value="1" name="recharge" {{ $recharge == 1
    ? 'checked' : '' }}>
                    </div>

                    <div class="service-row">
                        <label>DMT</label>
                        <input class="form-check-input" type="checkbox" value="1" name="dmt" {{ $dmt == 1 ? 'checked' : '' }}>
                    </div>

                    <div class="service-row">
                        <label>BBPS</label>
                        <input class="form-check-input" type="checkbox" value="1" name="bbps" {{ $bbps == 1 ? 'checked' : '' }}>
                    </div>

                    <input type="hidden" name="uid" value="{{ $id }}">

                    <div class="text-center mt-4">
                        <button class="btn btn-primary btn-save" type="submit">
                            Save Changes
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
    <script>
        $(".manage-service").on('submit', function (e) {
            e.preventDefault();
            var formData = new FormData(this);
            formData.append('_token', '{{ csrf_token() }}');
            $.ajax({
                url: '/admin-update-users-services',
                method: 'post',
                data: formData,
                processData: false,
                contentType: false,
                cache: false,
                success: function (data) {
                    if (data.status == 'SUCCESS')
                        successReload(data.message);
                    else
                        error(data.message);
                }
            })
        })
    </script>
</body>

</html>