<?php

namespace App\Http\Controllers;
use Carbon\Carbon;
use App\Mail\SendEmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;


class advspayoutController extends Controller
{
    public function __construct()
    {
        if(session('uid') == null)
        {
            return redirect()->to('/');
        }
    }
   public function addaccountindex(Request $mob)
            {
                if (is_null($mob->phone)) {
                    return redirect('/')->withErrors(['msg' => 'Phone number is required.']);
                }
            
                if (!session()->has('uid')) {
                    return redirect('/');
                }
            
            
                $userdetails = DB::table('users')->where('id', session('uid'))->first();
                if (!$userdetails) {
                    return redirect('/')->withErrors(['msg' => 'User not found.']);
                }
            
                $title = DB::table('settings')->where('name', 'title')->first()->value ?? 'Default Title';
                $logo = DB::table('settings')->where('name', 'logo')->first()->value ?? 'Default Logo';
                $global = DB::table('global_ifsc_list')->select('name', 'ifscGlobal')->get();
            
                $spayaddaccount = DB::table('adv_spayout_account_details')
                                    ->orderBy('id', 'desc')
                                    ->where('mobile_no', $mob->phone)
                                    ->get();





// new code

$mobileNo = session('mobile');
			
		$accountdetails = DB::table('adv_spayout_account_details')->where('mobile_no', $mobileNo)->get();
	 $mobusername = DB::table('adv_express_payout_username')->where('mobile', $mobileNo)->first();
        $limit = DB::table('adv_payout_set_limit')->where('user_id', $userdetails->username)->first();

        
       $currentDate = now()->toDateString();
       $todaytxnAmount = DB::table('adv_payout_txn_report')
                        ->whereDate('txn_date', $currentDate)
                        ->where ('mobileNo',$mobileNo)
                         ->where('txnStatus', 'SUCCESS')
                        ->sum('txnAmount');
			
			
			
			
		 
			



// new code









                $data = [
                    'title' => $title,
                    'logo' => $logo,
                    'global' => $global,
                    'spayaddaccount' => $spayaddaccount,
                    'userDetails' => $userdetails,
					'accDetails' => $accountdetails,
            'user1' => $userdetails,
            'limit' => $limit,
            'mobuser' => $mobusername,
            'DatatxnAmount' => $todaytxnAmount
			
                ];
                return view("spayout/advexpressindex", $data);
            }

    
   public function deleteAccount($accountId)
    {
        if(null !==(session()->get('uid'))){
                     $userdetails = DB::table('users')->where('id',session('uid'))->first();
                     
                     if($accountId==null)
                        {
                            return response()->json(['status' => 'ERROR', 'message' => 'Invaild Data.']);
                            
                        }else{
                            
                           /* $updated = DB::table('adv_spayout_account_details')
                                                        ->where('id', $accountId)
                                                        ->where('user_id', $userdetails->username)
                                                        ->update([
                                                            'delete_at' => '1'
                                                        ]);*/

                            $updated = DB::table('adv_spayout_account_details')
											->where('id', $accountId)
											->where('user_id', $userdetails->username)
											->delete();
																	
							
							
							
                                // Check if any rows were deleted
                                if ($updated) {
                                    return response()->json(['status' => 'SUCCESS', 'message' => 'Account deleted successfully.']);
                                } else {
                                    return response()->json(['status' => 'ERROR', 'message' => 'Account not found or could not be deleted.']);
                                }
                        }
                     
        }else{
             return redirect('/');
        }
      
        
        
    }

     public function addAccountpayout(Request $res)
    {
   
   
        $validator = Validator::make($res->all(), [
            
            'name'=> 'required|string',
            'email_id'=> 'required|email',
            'mobile_no'=> 'required|numeric',
            'account_no'=> 'required|numeric',
            'ifsc_code'=> 'required|string',
            'account_holder_name' => 'required|string',
            'bank_name' => 'required|string',
        ]);
        if ($validator->fails()) {
            return response()->json(['status'=>'ERROR','message' => $validator->errors()->first()], 200);
        }
        
        $text = json_encode([
                "contact_type" => "Vendor",
                "name" =>$res->name,
                "org_name" => "Neelpe",
                "email_id" =>$res->email_id,
                "mobile_no" =>$res->mobile_no,
                "me_id" => "AGEN2080063198",
                "banks" => [
                    [
                        "account_no" =>$res->account_no,
                        "ifsc_code" =>$res->ifsc_code,
                        "category_type" => "BANK",
                        "account_holder_name" =>$res->account_holder_name,
                        "code" => ""
                    ]
                ],
                "pan_no" => "",
                "registration_type" => "Consumer",
                "gst_no" => "",
                "notes" => "testing"
        ]);
        
        $uid = session('uid');
        $userdetails = DB::table('users')->where('id',$uid)->first();
        
       //encrypt function 
       //I9GEKefOec+jaZuUUV+/ym5yViDfeK4JAn0HDlqPiUc=
       $key = "PM5l8e55Y/qI8fYrzZOYjY9Sagji7Pg1UX3jKDK9D7U=";
       $type="";
      
      function encrypt($text, $key, $type)
    	{ 
    	$iv = "0123456789abcdef"; 
    	$size =16;
    	$pad = $size - (strlen($text) % $size);
    	$padtext = $text . str_repeat(chr($pad) , $pad);
    	$crypt = openssl_encrypt($padtext,"AES-256-CBC", base64_decode($key), OPENSSL_RAW_DATA|OPENSSL_ZERO_PADDING,$iv); 
    	return base64_encode($crypt);
    	}
        $encrptData=encrypt($text, $key, $type);   
    
    //dd($encrptData);
    
    //API Call 
   
        $url = "https://neelpe.co.in/api/service/v1/createContactAPI";
        $headers = [
            'Content-Type: application/json',
        ];
        $sendingData = json_encode([
            'payload' => $encrptData,
            'uId' => "AGEN2080063198",
        ]);
        // Function to make the API call
        $response = $this->callApiwithHeader($url, 'POST', $sendingData, $headers);
        $respData=json_decode($response);
       //print_r($respData);
        
        if($respData->userMessage=="Beneficiary added Successfully")
        {
            $responseData=$respData->responseData;
                // Trim quotes and replace Unicode escape sequence
                $text = trim($responseData, '"');
                $crypt = str_replace('\u003d', '=', $text);
             
              function decrypt($crypt, $key, $iv = "0123456789abcdef") {
                    $crypt = base64_decode($crypt);
                    $padtext = openssl_decrypt($crypt, "AES-256-CBC", base64_decode($key), OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING, $iv);
                    
                    if ($padtext === false) {
                        return "Decryption failed";
                    }
                    $pad = ord($padtext[strlen($padtext) - 1]);
                    
                    // Verify the padding
                    if ($pad > strlen($padtext) || strspn($padtext, $padtext[strlen($padtext) - 1], strlen($padtext) - $pad) != $pad) {
                        return "Padding error";
                    }
                    // Return the decrypted text without padding
                    return substr($padtext, 0, -1 * $pad);
                }
           $fnlresponse = json_decode(decrypt($crypt, $key),true);
           
           
            
            $mobileNo = $res->mobile_no;
            
            $exists = DB::table('adv_payout_set_limit')->where('mobile_no', $mobileNo)->exists();
          
            if (!$exists) {
                
                $insertdataMOB = array(
                    'mobile_no' => $mobileNo,
                    'day_wise_limit' => 50000,
                    'month_wise_limit' => 500000,
                    'user_id' => $userdetails->username,
                    'updated_at' => now(),
                );
                
                DB::table('adv_payout_set_limit')->insert($insertdataMOB);
                
                 $insertdata = array(
                'user_id' => $userdetails->username,
                'name' => $res->name,
                'email_id' => $res->email_id,
                'mobile_no' => $res->mobile_no,
                'acc_no' => $res->account_no,
                'acc_name' =>$res->account_holder_name,
                'ifsc' =>$res->ifsc_code,
                'bank_name'=>$res->bank_name,
                'contact_id' =>$fnlresponse['contact_id'],
                'bene_id' =>$fnlresponse['beneficiaryAPIResponseBean'][0]['bene_id'],
                'encrpt_data' =>$encrptData
                );
                DB::table('adv_spayout_account_details')->insert($insertdata);
                
                 return response()->json(['status'=>'SUCCESS','message'=>"$respData->userMessage"],200);
                
            } else {
                
                 $insertdata = array(
                'user_id' => $userdetails->username,
                'name' => $res->name,
                'email_id' => $res->email_id,
                'mobile_no' => $res->mobile_no,
                'acc_no' => $res->account_no,
                'acc_name' =>$res->account_holder_name,
                'ifsc' =>$res->ifsc_code,
                'bank_name'=>$res->bank_name,
                'contact_id' =>$fnlresponse['contact_id'],
                'bene_id' =>$fnlresponse['beneficiaryAPIResponseBean'][0]['bene_id'],
                'encrpt_data' =>$encrptData
                );
                DB::table('adv_spayout_account_details')->insert($insertdata);
                 return response()->json(['status'=>'SUCCESS','message'=>"$respData->userMessage"],200);
            }
            
        }else
        {
            
           return response()->JSON(['status' => 'ERROR', 'message' => "$respData->userMessage"]);
           
        }
        
    
    }
    
    public function payOutTxn(Request $reqBeneid)
    {
            if(null !==(session()->get('uid'))){
             $userdetails = DB::table('users')->where('id',session('uid'))->first();
            $title = DB::table('settings')->where('name', 'title')->first()->value;
            $logo = DB::table('settings')->where('name', 'logo')->first()->value;
            $global = DB::table('global_ifsc_list')->select('name','ifscGlobal')->get();
           
            $userName=$userdetails->username;
            $spayaddaccount= DB::table('adv_spayout_account_details')->where('id',$reqBeneid->accID)->limit(1)->get();
           
           
			
			
			$mobileNo = session('mobile');
			
			 $txndetails=DB::table('adv_payout_txn_report')->where('user_id',$userdetails->username)->where('mobileNo',$mobileNo)->orderBy('txn_date', 'desc')->limit(5)->get();
			
			
			
			
			
			
		$accountdetails = DB::table('adv_spayout_account_details')->where('mobile_no', $mobileNo)->get();
	 $mobusername = DB::table('adv_express_payout_username')->where('mobile', $mobileNo)->first();
        $limit = DB::table('adv_payout_set_limit')->where('user_id', $userdetails->username)->first();

        
       $currentDate = now()->toDateString();
       $todaytxnAmount = DB::table('adv_payout_txn_report')
                        ->whereDate('txn_date', $currentDate)
                        ->where ('mobileNo',$mobileNo)
                         ->where('txnStatus', 'SUCCESS')
                        ->sum('txnAmount');
			
			
			
			
			
            $data = ['title' => $title,'logo' => $logo,'global'=>$global,'spayaddaccount'=>$spayaddaccount,
			'txnDetails'=>$txndetails,
			'accDetails' => $accountdetails,
            'user1' => $userdetails,
            'limit' => $limit,
            'mobuser' => $mobusername,
            'DatatxnAmount' => $todaytxnAmount
			
			
			
			];
            
            //dd($spayaddaccount);
            return view("spayout/advexpresspayOut",$data);
        }else{
            return redirect('/');
        }
        
    }

    public function Payoutwithoutbene(Request $Paytxn){
        
                             if(null !==(session()->get('uid'))){
                                $userdetails = DB::table('users')->where('id',session('uid'))->first();
                                $title = DB::table('settings')->where('name', 'title')->first()->value;
                                $logo = DB::table('settings')->where('name', 'logo')->first()->value;
                                $global = DB::table('global_ifsc_list')->select('name','ifscGlobal')->get();
                                $userName=$userdetails->username;
                                $uid=session()->get('uid');
                                            $data = ['title' => $title,'logo' => $logo,'global'=>$global];
                                           
                                           
                                            $validator = Validator::make($Paytxn->all(), [
                                              "mobile" =>'required|numeric',
											  "beneficiarymobile" =>'required|numeric',
                                              "bank" => 'required|string',
                                              "accno" => 'required|numeric',
                                              "accname" => 'required|string',
                                              "ifsc" => 'required',
                                              "actype" => 'required|string',
                                              "vrf" => 'nullable|numeric'
                                        ]);
                                        if ($validator->fails()) {
                                            return response()->json(['status'=>'ERROR','message' => $validator->errors()->first()], 200);
                                        }
                            
                                            $duplicateCheck = DB::table('adv_spayout_account_details')
                                                ->where('mobile_no', $Paytxn->mobile)
                                                ->where('acc_no', $Paytxn->accno)
                                                ->exists();
                                            
                                            if ($duplicateCheck) {
                                                return response()->json(['status' => 'ERROR', 'message' => 'Record already exists for this mobile number and account number.']);
                                            }else{
                                                
         $exists = DB::table('adv_payout_set_limit')->where('user_id', $userName)->exists();
                                              
                                                if (!$exists) {
                                                    
                                                            $insertdataMOB = array(
                                                                'user_limit' => 25000,
                                                                'day_wise_limit'=>"1",
                                                                'user_id' => $userdetails->username,
                                                                'ptxn_limit' => 25000,
                                                                'updated_at' => now(),
                                                            );
                                                            
                                                            DB::table('adv_payout_set_limit')->insert($insertdataMOB);
                                                            
                                                             $insertdata = array(
                                                            'user_id' => $userdetails->username,
                                                            'name' => $userdetails->name,
                                                            'mobile_no' => $Paytxn->mobile,
															'beneficiarymobile' => $Paytxn->beneficiarymobile,
                                                            'acc_no' => $Paytxn->accno,
                                                            'acc_name' =>$Paytxn->accname,
                                                            'ifsc' =>$Paytxn->ifsc,
                                                            'bank_name'=>$Paytxn->bank,
                                                            'acc_type'=>$Paytxn->actype,
                                                            'acc_vrfy'=>$Paytxn->vrf,
															'uid'=>session('uid'),
															
															
															
                                                            );
                                                            DB::table('adv_spayout_account_details')->insert($insertdata);
         return response()->json(['status'=>'SUCCESS','message'=>"Duplicate mobileNo & Account No"],200);
                                                            
                                                        } else {
                                                            
                                                             $insertdata = array(
                                                            'user_id' => $userdetails->username,
                                                            'name' => $userdetails->name,
                                                            'mobile_no' => $Paytxn->mobile,
															'beneficiarymobile' => $Paytxn->beneficiarymobile,
                                                            'acc_no' => $Paytxn->accno,
                                                            'acc_name' =>$Paytxn->accname,
                                                            'ifsc' =>$Paytxn->ifsc,
                                                            'bank_name'=>$Paytxn->bank,
                                                            'acc_type'=>$Paytxn->actype,
                                                            'acc_vrfy'=>$Paytxn->vrf,
															'uid'=>session('uid'),
                                                            );
                                                            
                                                            try {
                                                                    DB::table('adv_spayout_account_details')->insert($insertdata);
                                                                     return response()->json(['status'=>'SUCCESS','message'=>"Account Added Successfully"],200);
                                                                    
                                                                } catch (QueryException $e) {
                                                                   return response()->json(['status'=>'ERROR','message'=>$e->getMessage()]);
                                                                }
                                                                                                            
                                                            
                                                            
                                                        }
                                                
                                                
                                            }   
                                   
                                }
                        
                }

   
   
   
   
   
 public function Payoutfundtransfer(Request $Paytxn)
   {
                
if(null !==(session()->get('uid'))){
     $userdetails = DB::table('users')->where('id',session('uid'))->first();
 
      if ($Paytxn->pin !== $userdetails->pin) {
         return response()->json(['status' => 'ERROR', 'message' => 'Please enter the correct pin.'], 200);
        }
     
     $title = DB::table('settings')->where('name', 'title')->first()->value;
     $logo = DB::table('settings')->where('name', 'logo')->first()->value;
     $global = DB::table('global_ifsc_list')->select('name','ifscGlobal')->get();
    
     $userName=$userdetails->username;
     $spayaddaccount= DB::table('adv_spayout_account_details')->where('mobile_no',$Paytxn->mobile)->limit(1)->get();
                
      $xpaylimit=DB::table('adv_payout_set_limit')->where('user_id', $userName)->first();
          
        
 $xpayoutsum = DB::table('adv_payout_txn_report')
          ->select('mobileNo', DB::raw('SUM(txnAmount) as total_txn_amount'))
          ->where('user_id', $userdetails->username)
          ->where('mobileNo', $Paytxn->mobile)
          ->where('txnStatus', 'SUCCESS')
          ->groupBy('mobileNo')
          ->first();
      
      if (!$xpayoutsum) {
          
          $total_txn_amount = 0; // or whatever default value you want
          
      } else {
          
          $total_txn_amount = $xpayoutsum->total_txn_amount;
        
      }
      
      
         
                 
              if($xpaylimit->user_limit>$total_txn_amount)
			  
			  {
              
                  $data = ['title' => $title,'logo' => $logo,'global'=>$global];
          
          
           $validator = Validator::make($Paytxn->all(), [
             "mobile" =>'required|numeric',
             "bank" => 'required|string',
             "accno" => 'required|numeric',
             "accname" => 'required|string',
             "ifsc" => 'required',
             "actype" => 'required|string',
             "txntype" => 'required|string',
             "amount" => 'required|numeric',
            "pin" => 'required'
       ]);
       if ($validator->fails()) {
           return response()->json(['status'=>'ERROR','message' => $validator->errors()->first()], 200);
       }
       
     
	 
	 
	$amount =  $Paytxn->amount;
	
	$uid = session('uid');
	
	
        //dd($userdetails->package);
        //charges function 
         switch($Paytxn->txntype)
         {
             case 'IMPS':
 $chargemtb = DB::table('advmtb_charges')
                        ->where('user_id', $uid)
                        ->whereRaw('? BETWEEN CAST(SUBSTRING_INDEX(`range`, "_", 1) AS UNSIGNED) 
                                         AND CAST(SUBSTRING_INDEX(`range`, "_", -1) AS UNSIGNED)', [$amount])
                        ->first();

                    if (!$chargemtb) {
                        return response()->json([
                            'status' => 'error',
                            'message' => ' Charges Not Set Please Contact Admin.'
                        ]);
                    } else {
                        $charge = ($chargemtb->mtb_charges_type == 'flat') ? $chargemtb->mtb_charges : 
                                  ($amount * $chargemtb->mtb_charges) / 100;
                               $famount = $amount + $charge;
                               
                       
                    }





                  	    
     
                  	                
 
               
          
         }
       
      $ptxnlimit= DB::table('adv_payout_set_limit')->where('user_id', $userName)->get();
	  
	  
      if($ptxnlimit[0]->ptxn_limit>=$famount){    
        
        

         if ($userdetails->wallet < $famount) {
            return response()->json([
                'status' => 'ERROR',
                'message' => 'Insufficient balance in Wallet.'.$famount
            ]);
        }
 


      
               if($userdetails->pgWallet>=$famount)
			   {
 
     
				//API Call 
				$curl = curl_init();
                                
                                curl_setopt_array($curl, array(
                                  CURLOPT_URL => 'https://neelpe.co.in/api/service/v1/token',
                                  CURLOPT_RETURNTRANSFER => true,
                                  CURLOPT_ENCODING => '',
                                  CURLOPT_MAXREDIRS => 10,
                                  CURLOPT_TIMEOUT => 0,
                                  CURLOPT_FOLLOWLOCATION => true,
                                  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                                  CURLOPT_CUSTOMREQUEST => 'POST',
                                  CURLOPT_HTTPHEADER => array(
                                    'Content-Type: application/json',
                                    'client_id: ',
                                    'username: ',
                                    'password: ',
                                    'Cookie: '
                                  ),
                                ));
                                
                                $response = curl_exec($curl);
                                curl_close($curl);
            
                                $data = json_decode($response, true);
                            
                                $token = $data['data']['token'] ?? null;
            
                                if (!$token) {
                                    return response()->json([
                                        'status' => 'ERROR',
                                        'message' => 'Failed to get API token. Please try again later.'
                                    ]);
                                } 
								
				else {
                                    $ord_id = $uid . date('ymhs') . rand(10000, 99999);
            
                                    $curl = curl_init();
                                    curl_setopt_array($curl, [
                                        CURLOPT_URL => 'https://neelpe.co.in/api/service/v1/payment',
                                        CURLOPT_RETURNTRANSFER => true,
                                        CURLOPT_POST => true,
                                        CURLOPT_POSTFIELDS => [
                                            'callbackurl' => 'https://dhanshreepay.in/api/mtb-payout-gateway-callback',
                                            'orderId' => $ord_id,
                                            'amount' => $amount,
                                            'beneficiaryName' => $Paytxn->accname,
                                            'beneficiaryAccountNumber' => $Paytxn->accno,
                                            'beneficiaryIfscCode' => $Paytxn->ifsc,
                                            'paymentMode' => $Paytxn->txntype,
                                        ],
                                        CURLOPT_HTTPHEADER => [
                                            'Content-Type: multipart/form-data',
                                            'client_id:7a1X8T6I4liliDgIXDZQCWVjnNw2EGw',
                                            'token:' . $token
                                        ],
                                    ]);
            
                                    $response = curl_exec($curl);
                                    curl_close($curl);
            
                                    $responseData = json_decode($response, true);
            
                                    if ($responseData['message'] == "INSUFFICIENT BALANCE")
									 {
                                        return response()->json([
                                            'status' => 'error',
                                            'message' => "Bank Server Down. Please try after 15 min."
                                        ]);
                                    } else {
                                        
                                        if ($responseData['status'] != 'FAIL')
										 { 
                                           $this->debitEntry($uid, 'Adv-Express-Transfer', $ord_id, $famount);
                                            
                                            $currentBalance = (float) $userdetails->pgWallet;
                                            $deductionAmount = (float) $famount;
                                            
                                            $newBalance = $currentBalance - $deductionAmount;

                                            $updated = DB::table('users')->where('id', $uid)->update(['pgWallet' => $newBalance]);
                                            
											
											
											
									 $insertdata = array(
									 'user_id' => $userdetails->username,
									 'last_wallet_bal' => $userdetails->pgWallet,
									 'payoutId' => $ord_id,
									 'mobileNo' => $Paytxn->mobile,
									 'customerId' => $Paytxn->beneficiarymobile,
									 'userId' => $uid,
									 'txnAmount' => $amount,
									 'accountNo' => $Paytxn->accno,
									 'ifscCode'=>$Paytxn->ifsc,
									 'accountHolderName' =>$Paytxn->accname,
									 'txnType' => $Paytxn->txntype,
									 'aggregatorId' =>$ord_id,
									 'txnStatus' => 'PENDING',
									 'bankRefNo' => 0,
									 'spkRefNo' => 0,
									 'bankStatus' => 0,
									'statusCode' => $responseData['code'],
									 'statusDesc' =>$responseData['message'],
									 'orderRefNo' =>$ord_id,
									 'customerName' => 0,
									 'aggregtorName' => 0,
									 'emailId' => 0,
									 'txncharge' =>$charge,
									 'bankname' =>$Paytxn->bank
									 );
								 DB::table('adv_payout_txn_report')->insert($insertdata);
											
													
											
											
											
											
											
											
											
											
											
											
											
											
											/*
                                            DB::table('movetobanktxn')->insert([
                                                'uid' => $uid,
                                                'txnid' => $ord_id,
                                                'bname' => $beq->beneficiaryName,
                                                'account' => $beq->accno,
                                                'ifsc' => $beq->beneficiaryIfscCode,
                                                'amount' => $amount,
                                                'status' => "PENDING",
                                                'charge' => $charge
                                            ]);*/
            
                              return response()->json([
                                                'status' => 'SUCCESS',
                                                'message' => 'Transfer Successfully...'
                                            ]);
											
											
									//return response()->json(['status'=>'SUCCESS','message'=>"Txn Id".$fnlres['payOutBean']['orderRefNo']],200);		
											
											
											
                                        } 
										
										
										
										
										
										
										else {
											
											
											 $insertdata = array(
									 'user_id' => $userdetails->username,
									 'last_wallet_bal' => $userdetails->pgWallet,
									 'payoutId' => $ord_id,
									 'mobileNo' => $Paytxn->mobile,
									 'customerId' => $Paytxn->beneficiarymobile,
									 'userId' => $uid,
									 'txnAmount' => $amount,
									 'accountNo' => $Paytxn->accno,
									 'ifscCode'=>$Paytxn->ifsc,
									 'accountHolderName' =>$Paytxn->accname,
									 'txnType' => $Paytxn->txntype,
									 'aggregatorId' =>$ord_id,
									 'txnStatus' => $responseData['status'],
									 'bankRefNo' => 0,
									 'spkRefNo' => 0,
									 'bankStatus' => 0,
									 'statusCode' => $responseData['code'],
									 'statusDesc' =>$responseData['message'],
									 'orderRefNo' =>$ord_id,
									 'customerName' => 0,
									 'aggregtorName' => 0,
									 'emailId' => 0,
									 'txncharge' =>0,
									 'bankname' =>$Paytxn->bank
									 );
								 DB::table('adv_payout_txn_report')->insert($insertdata);
											
											
											
                                            
                                            return response()->json([
                                                'status' => 'ERROR',
                                                'message' => $responseData['message']
                                            ]);
                                        }
                                    }
                                }
								
				
				
				//API Call 
				
				
				
				
 
			
			
			
     
			}
			
			else{
    return response()->JSON(['status' => 'ERROR', 'message' => "Insufficient balance in PG Wallet ! Please Refill Wallet."]);
}
			
 
}else{
    return response()->JSON(['status' => 'ERROR', 'message' => "Your limit is excited ! Please update your limit ."]);
}
    
}else{
        return response()->JSON(['status' => 'ERROR', 'message' => "Your Per Txn Limit" .($ptxnlimit[0]->ptxn_limit).  "! Contact to Admin"]);
    }   
      
	  
	  
	  
	  
	  
	  
	  
             
              
                 }else{
  
 return response()->JSON(['status' => 'ERROR', 'message'=>"Mobile Limit"]);
              }
           
          
       
       
            }
			

   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
   
 
}