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


class spayoutController extends Controller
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
            
                $spayaddaccount = DB::table('spayout_account_details')
                                    ->orderBy('id', 'desc')
                                    ->where('mobile_no', $mob->phone)
                                    ->get();

                $data = [
                    'title' => $title,
                    'logo' => $logo,
                    'global' => $global,
                    'spayaddaccount' => $spayaddaccount,
                    'userDetails' => $userdetails
                ];
                return view("spayout/index", $data);
            }

    
   public function deleteAccount($accountId)
    {
        if(null !==(session()->get('uid'))){
                     $userdetails = DB::table('users')->where('id',session('uid'))->first();
                     
                     if($accountId==null)
                        {
                            return response()->json(['status' => 'ERROR', 'message' => 'Invaild Data.']);
                            
                        }else{
                            
                            $updated = DB::table('spayout_account_details')
                                                        ->where('id', $accountId)
                                                        ->where('user_id', $userdetails->username)
                                                        ->update([
                                                            'delete_at' => '1'
                                                        ]);

                            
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
            
            $exists = DB::table('spayout_set_limit')->where('mobile_no', $mobileNo)->exists();
          
            if (!$exists) {
                
                $insertdataMOB = array(
                    'mobile_no' => $mobileNo,
                    'day_wise_limit' => 50000,
                    'month_wise_limit' => 500000,
                    'user_id' => $userdetails->username,
                    'updated_at' => now(),
                );
                
                DB::table('spayout_set_limit')->insert($insertdataMOB);
                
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
                DB::table('spayout_account_details')->insert($insertdata);
                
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
                DB::table('spayout_account_details')->insert($insertdata);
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
            $spayaddaccount= DB::table('spayout_account_details')->where('id',$reqBeneid->accID)->limit(1)->get();
           
            $txndetails=DB::table('payout_txn_report')->where('user_id',$userdetails->username)->orderBy('txn_date', 'desc')->limit(5)->get();
            $data = ['title' => $title,'logo' => $logo,'global'=>$global,'spayaddaccount'=>$spayaddaccount,'txnDetails'=>$txndetails];
            
            //dd($spayaddaccount);
            return view("spayout/payOut",$data);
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
                            
                                            $duplicateCheck = DB::table('spayout_account_details')
                                                ->where('mobile_no', $Paytxn->mobile)
                                                ->where('acc_no', $Paytxn->accno)
                                                ->exists();
                                            
                                            if ($duplicateCheck) {
                                                return response()->json(['status' => 'ERROR', 'message' => 'Record already exists for this mobile number and account number.']);
                                            }else{
                                                
                                                 $exists = DB::table('spayout_set_limit')->where('user_id', $userName)->exists();
                                              
                                                if (!$exists) {
                                                    
                                                            $insertdataMOB = array(
                                                                'user_limit' => 25000,
                                                                'day_wise_limit'=>"1",
                                                                'user_id' => $userdetails->username,
                                                                'ptxn_limit' => 25000,
                                                                'updated_at' => now(),
                                                            );
                                                            
                                                            DB::table('spayout_set_limit')->insert($insertdataMOB);
                                                            
                                                             $insertdata = array(
                                                            'user_id' => $userdetails->username,
                                                            'name' => $userdetails->name,
                                                            'mobile_no' => $Paytxn->mobile,
                                                            'acc_no' => $Paytxn->accno,
                                                            'acc_name' =>$Paytxn->accname,
                                                            'ifsc' =>$Paytxn->ifsc,
                                                            'bank_name'=>$Paytxn->bank,
                                                            'acc_type'=>$Paytxn->actype,
                                                            'acc_vrfy'=>$Paytxn->vrf
                                                            );
                                                            DB::table('spayout_account_details')->insert($insertdata);
                                                            
                                                             return response()->json(['status'=>'SUCCESS','message'=>"Duplicate mobileNo & Account No"],200);
                                                            
                                                        } else {
                                                            
                                                             $insertdata = array(
                                                            'user_id' => $userdetails->username,
                                                            'name' => $userdetails->name,
                                                            'mobile_no' => $Paytxn->mobile,
                                                            'acc_no' => $Paytxn->accno,
                                                            'acc_name' =>$Paytxn->accname,
                                                            'ifsc' =>$Paytxn->ifsc,
                                                            'bank_name'=>$Paytxn->bank,
                                                            'acc_type'=>$Paytxn->actype,
                                                            'acc_vrfy'=>$Paytxn->vrf
                                                            );
                                                            
                                                            try {
                                                                    DB::table('spayout_account_details')->insert($insertdata);
                                                                     return response()->json(['status'=>'SUCCESS','message'=>"Account Added Successfully"],200);
                                                                    
                                                                } catch (QueryException $e) {
                                                                   return response()->json(['status'=>'ERROR','message'=>$e->getMessage()]);
                                                                }
                                                                                                            
                                                            
                                                            
                                                        }
                                                
                                                
                                            }   
                                   
                                }
                        
                }

   public function Payoutwithoutbene2(Request $Paytxn){
                
                   if(null !==(session()->get('uid'))){
                        $userdetails = DB::table('users')->where('id',session('uid'))->first();
                    
                         if ($Paytxn->pin !== $userdetails->pin) {
                            return response()->json(['status' => 'ERROR', 'message' => 'Please enter the correct pin.'], 200);
                           }
                        
                        $title = DB::table('settings')->where('name', 'title')->first()->value;
                        $logo = DB::table('settings')->where('name', 'logo')->first()->value;
                        $global = DB::table('global_ifsc_list')->select('name','ifscGlobal')->get();
                       
                        $userName=$userdetails->username;
                        $spayaddaccount= DB::table('spayout_account_details')->where('mobile_no',$Paytxn->mobile)->limit(1)->get();
                                   
                         $xpaylimit=DB::table('spayout_set_limit')->where('user_id', $userName)->first();
                                                
                                              
                                       $xpayoutsum = DB::table('payout_txn_report')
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
                                            
                                            
                            
                                    
                                 if($xpaylimit->user_limit>$total_txn_amount){
                                                                       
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
                                                                
                                                              
                                                                 //dd($userdetails->package);
                                                                 //charges function 
                                                                  switch($Paytxn->txntype)
                                                                  {
                                                                      case 'IMPS':
                                                                            $impstable = DB::table('xpresspayoutchargeimps')->where('package',$userdetails->package)->where('froma', '<=', $Paytxn->amount)->where('toa', '>=', $Paytxn->amount)->first();
                                                        	                  $gst = DB::table('settings')->where('name', 'gst')->first()->value;
                                                                                 
                                                        	                if($impstable->percent==0)
                                                        	                {   $charges=$impstable->amount;
                                                        	                    $charges1=($gst*$charges/100)+$charges;
                                                        	                    $famount=$Paytxn->amount+$charges1;
                                                        	                   $tbb="xpresspayoutchargeimps";     
                                                        	                   break;
                                                        	                }elseif($impstable->percent==1){
                                                        	                    $charges=$Paytxn->amount*$impstable->amount/100;
                                                        	                    $charges1=($gst*$charges/100)+$charges;
                                                        	                    $famount=$Paytxn->amount+$charges1;
                                                        	                    $tbb="xpresspayoutchargeimps";
                                                        	                    break;
                                                        	                }
                                                        	                
                                                                      case 'NEFT':
                                                                      $impstable1 = DB::table('xpresspayoutchargeneft')->where('package',$userdetails->package)->where('froma', '<=', $Paytxn->amount)->where('toa', '>=', $Paytxn->amount)->first();
                                                        	                $gst = DB::table('settings')->where('name', 'gst')->first()->value;
                                                                                        
                                                        	                if($impstable->percent==0)
                                                        	                {   $charges=$impstable->amount;
                                                        	                    $charges1=($gst*$charges/100)+$charges;
                                                        	                    $famount=$Paytxn->amount+$charges1;
                                                        	                    $tbb="xpresspayoutchargeneft";
                                                        	                   break;
                                                        	                }elseif($impstable->percent==1){
                                                        	                    $charges=$Paytxn->amount*$impstable->amount/100;
                                                        	                    $charges1=($gst*$charges/100)+$charges;
                                                        	                    $famount=$Paytxn->amount+$charges1;
                                                        	                    $tbb="xpresspayoutchargeneft";
                                                        	                    break;
                                                        	                }
                                                                        
                                                                   
                                                                  }
                                                                
                                            $ptxnlimit= DB::table('spayout_set_limit')->where('user_id', $userName)->get();
                                            if($ptxnlimit[0]->ptxn_limit>=$famount){                  
                                                               
                                                                        if($userdetails->wallet>=$famount){
                                                                                $orderRef=date('ymdh').rand(100000,999999);
                                                                                    $text = json_encode([
                                                                                        "header" => [
                                                                                            "operatingSystem" => "WEB",
                                                                                            "sessionId" => "AGEN2080063198",
                                                                                            "version" => "1.0.0"
                                                                                        ],
                                                                                        "userInfo" => [[]], // Empty object
                                                                                        "transaction" => [
                                                                                            "requestType" => "WTW",
                                                                                            "requestSubType" => "PWTB",
                                                                                            "tranCode" => 0,
                                                                                            "txnAmt" => $Paytxn->amount,
                                                                                            "id"=> "AGEN2080063198",
                                                                                            "surChargeAmount" => 0.0,
                                                                                            "txnCode" => 0,
                                                                                            "userType" => 0
                                                                                        ],
                                                                                        "payOutBean" => [
                                                                                            "mobileNo" => "8560090999",
                                                                                            "txnAmount" => $Paytxn->amount,
                                                                                            "accountNo"=>$Paytxn->accno,
                                                                                            "ifscCode" => $Paytxn->ifsc,
                                                                                            "bankName" => $Paytxn->bank,
                                                                                            "accountHolderName" =>$Paytxn->accname,
                                                                                            "txnType" =>$Paytxn->txntype,
                                                                                            "accountType"=>$Paytxn->actype,
                                                                                            "emailId"=>"neelpe23@gmail.com",
                                                                                            "orderRefNo" => $orderRef,
                                                                                            "count" => 0,
                                                                                        ]
                                                                                    ]);
                                                        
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
                                                                                 
                                                                                $encData=encrypt($text, $key, $type);
                                                                                
                                                                                $insertdata = array(
                                                                                        'user_id' => $userdetails->username,
                                                                                        'req_data' => $text,
                                                                                        );
                                                                                    DB::table('payout_before')->insert($insertdata);
                                                                                
                                                                                
                                                                            //API Call 
                                                                                $url = "https://remittance.safexpay.com/agWalletAPI/v2/agg";
                                                                                $headers = [
                                                                                    'Content-Type: application/json',
                                                                                ];
                                                                                $sendingData = json_encode([
                                                                                    'payload' => $encData,
                                                                                    'uId' => "AGEN2080063198",
                                                                                ]);
                                                                                // Function to make the API call
                                                                                $response = $this->callApiwithHeader($url, 'POST', $sendingData, $headers);
                                                                                $respData=json_decode($response,true);
                                                                                
                                                                               
                                                                                if($respData['payload']==null)
                                                                                {
                                                                                     return response()->JSON(['status' => 'ERROR', 'message'=>"server down "]);
                                                                                    
                                                                                }else{
                                                                                                $crypt=$respData['payload'];  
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
                                                                                            
                                                                                        $fnlres = json_decode(decrypt($crypt, $key),true);
                                                                                        //dd($fnlres);
                                                                                        $insertdata = array(
                                                                                                    'user_id' => $userdetails->username,
                                                                                                    'req_data' => json_encode($fnlres),
                                                                                                    );
                                                                                                DB::table('payout_after')->insert($insertdata);
                                                                                                
                                                                                        if($fnlres['response']['description']=="503 SERVICE_UNAVAILABLE"){
                                                                                            return response()->JSON(['status' => 'ERROR', 'message'=>$fnlres['response']['description']]);
                                                                                        }else{
                                                                                                $insertdata = array(
                                                                                                    'user_id' => $userdetails->username,
                                                                                                    'last_wallet_bal' => $userdetails->wallet,
                                                                                                    'payoutId' => $fnlres['payOutBean']['payoutId'],
                                                                                                    'mobileNo' => $Paytxn->mobile,
                                                                                                    'customerId' => $fnlres['payOutBean']['customerId'],
                                                                                                    'userId' => $fnlres['payOutBean']['userId'],
                                                                                                    'txnAmount' =>$fnlres['payOutBean']['txnAmount'],
                                                                                                    'accountNo' =>$fnlres['payOutBean']['accountNo'],
                                                                                                    'ifscCode'=>$fnlres['payOutBean']['ifscCode'],
                                                                                                    'accountHolderName' =>$fnlres['payOutBean']['accountHolderName'],
                                                                                                    'txnType' =>$fnlres['payOutBean']['txnType'],
                                                                                                    'aggregatorId' =>$fnlres['payOutBean']['aggregatorId'],
                                                                                                    'txnStatus' => $fnlres['payOutBean']['txnStatus'],
                                                                                                    'bankRefNo' => $fnlres['payOutBean']['bankRefNo'],
                                                                                                    'spkRefNo' => $fnlres['payOutBean']['spkRefNo'],
                                                                                                    'bankStatus' => $fnlres['payOutBean']['bankStatus'],
                                                                                                    'statusCode' => $fnlres['payOutBean']['statusCode'],
                                                                                                    'statusDesc' =>$fnlres['payOutBean']['statusDesc'],
                                                                                                    'orderRefNo' =>$fnlres['payOutBean']['orderRefNo'],
                                                                                                    'customerName' => $fnlres['payOutBean']['customerName'],
                                                                                                    'aggregtorName' => $fnlres['payOutBean']['aggregtorName'],
                                                                                                    'emailId' => $fnlres['payOutBean']['emailId'],
                                                                                                    'txncharge' =>$charges,
                                                                                                    'bankname' =>$Paytxn->bank
                                                                                                    );
                                                                                                DB::table('payout_txn_report')->insert($insertdata);
                                                                                                
                                                                                             if($fnlres['payOutBean']['txnStatus']=="REJECTED") {
                                                                                                 
                                                                                                 return response()->JSON(['status' => 'ERROR', 'message'=>"Transation REJECTED  ".$fnlres['response']['description']]);
                                                                                                 
                                                                                             } elseif($fnlres['payOutBean']['txnStatus']=="PENDING"|| $fnlres['payOutBean']['txnStatus']=="SUCCESS"){
                                                                                                       
                                                                                                       
                                                                                                        $uid=$userdetails->id;
                                                                                                    
                                                                                                        $this->debitEntry($uid,'Xpress-Payout',$orderRef,$Paytxn->amount);
                                                                                                        $this->debitEntry($uid, 'XPRESS-CHARGE', $orderRef, $charges);
                                                                                                       $this->distributeCommission($uid, 'Xpress Commission', $tbb, $famount, $orderRef);
                                                                                                    
                                                                                                    return response()->json(['status'=>'SUCCESS','message'=>"Txn Id".$fnlres['payOutBean']['orderRefNo']],200);
                                                                                                    
                                                                                                     
                                                                                             }else{
                                                                                                 return response()->JSON(['status' => 'ERROR', 'message'=>$fnlres->message]);
                                                                                             }
                                                                                        }
                                                                            }
                                                                             
                                                                            }else{
                                                                                return response()->JSON(['status' => 'ERROR', 'message' => "Insufficient fund in your wallet ! Please Refill Wallet."]);
                                                                            }
                                          
                                                                            }else{
                                                                 return response()->JSON(['status' => 'ERROR', 'message' => "Your Per Txn Limit" .($ptxnlimit[0]->ptxn_limit).  "! Contact to Admin"]);
                                                             }   
                                                                                  
                                                   
                                                    
                                                       }else{
                                                           
                                                          return response()->JSON(['status' => 'ERROR', 'message'=>"Mobile Limit"]);
                                                    }
                              
                             
       
       
            }
   }
 
}