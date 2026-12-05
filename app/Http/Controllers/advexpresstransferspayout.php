<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Carbon\Carbon;
use App\Mail\SendEmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class advexpresstransferspayout extends Controller
{
    public function __construct()
    {
        if(session('uid') == null)
        {
            return redirect()->to('/');
        }
    }
function index()
{
    
    
    $title = DB::table('settings')->where('name', 'title')->first()->value;
    $logo = DB::table('settings')->where('name', 'logo')->first()->value;
     $banklist = DB::table('dmtbanklist')->orderBy('bname', 'asc')->get();
	   
    $uid = session('uid');
    $userData = DB::table('users')->where('id',$uid)->first();
    $data = ['title' => $title, 'logo' => $logo, 'bankList' => $banklist,'aepswalletBalance' => $userData->aepsWallet];
	
    return view('spayout/express/index', $data);
}
    
	
 
	
	
	
	
	
	
    public function sotp(Request $ottp){
        
        $uid = session('uid');
       $userdetails = DB::table('users')->where('id',session('uid'))->first();
       
        $validator = Validator::make($ottp->all(), [
                'pin' => 'required|numeric',
                'phone' => 'required|numeric',
                'name' => 'required'
            ]);
        if ($validator->fails()) {
            $errors = $validator->errors();
            return response()->json(['status'=>'ERROR','data' => $errors], 200);
        }else{
                if($userdetails->pin==$ottp->pin){
                        $mobileNo=$ottp->phone;
                         $insdata = array(
                                        'user_id' => $userdetails->username,
                                        'name' => $ottp->name,
                                        'mobile' =>$mobileNo,
										'address' =>$ottp->address,
                                        
                                        );
                               
                                         try {
                                                $ssname = DB::table('adv_express_payout_username')->insert($insdata);
                                                // Success logic here
                                            } catch (\Illuminate\Database\QueryException $e) {
                                                if ($e->errorInfo[1] == 1062) { 
                                                     $mobusername = DB::table('adv_express_payout_username')->where('mobile', $mobileNo)->first();
                                                    
                                                    $currentDate = now()->toDateString();

                                                        // Execute the query
                                                           $todaytxnAmount = DB::table('adv_payout_txn_report')
                                                            ->whereDate('txn_date', $currentDate)
                                                            ->where ('mobileNo',$mobileNo)
                                                            ->where('txnStatus', 'SUCCESS')
                                                            ->sum('txnAmount');
                                                            
                                                            
 $limit = DB::table('adv_payout_set_limit')->where('user_id', $userdetails->username )->first();
     $accountdetails = DB::table('adv_spayout_account_details')->where('mobile_no', $mobileNo)->where('user_id',$userdetails->username)->get();
                                                                             
$data1=['accDetails'=>$accountdetails,'user1'=>$userdetails,'limit'=>$limit, 'mobuser'=>$mobusername,'DatatxnAmount'=>$todaytxnAmount];
                                                           
                                                            session()->put('mobile',  $ottp->phone);
                    
                                                            return view('spayout.advexpressdetails',$data1);
                                                   
                                                } else {
                                                    // Handle other database errors
                                                    return response()->json(['error' => 'Database error.'], 500);
                                                }
                                            }
                                            
                                                                                     
                                         
                                         
                                            $accountdetails = DB::table('adv_spayout_account_details')->where('mobile_no', $mobileNo)->where('user_id',$userdetails->username)->get();
                            
                                                 if ($accountdetails->isEmpty())
                                                {
                                            
                                                     
                                                     session()->put('mobile',  $ottp->phone);
                                                     $global = DB::table('global_ifsc_list')->select('name','ifscGlobal')->get();
													 
													 
								 $mobusername = DB::table('adv_express_payout_username')->where('mobile', $mobileNo)->first();
                                   $currentDate = now()->toDateString();
					 
		 // Execute the query
                                                           $todaytxnAmount = DB::table('adv_payout_txn_report')
                                                            ->whereDate('txn_date', $currentDate)
                                                            ->where ('mobileNo',$mobileNo)
                                                            ->where('txnStatus', 'SUCCESS')
                                                            ->sum('txnAmount');
                                                            
                                                            
 $limit = DB::table('adv_payout_set_limit')->where('user_id', $userdetails->username )->first();
     $accountdetails = DB::table('adv_spayout_account_details')->where('mobile_no', $mobileNo)->where('user_id',$userdetails->username)->get();
                                                                     
																	 
																	 											 
													 
return view('spayout.advexpressindex', ['mobile' => $ottp->phone,'global'=>$global,'userDetails'=>$userdetails,

'accDetails'=>$accountdetails,'user1'=>$userdetails,'limit'=>$limit, 'mobuser'=>$mobusername,'DatatxnAmount'=>$todaytxnAmount]);
                    
                                                }else{
                                                       
                                                    
                                                    $mobusername = DB::table('adv_express_payout_username')->where('mobile', $mobileNo)->first();
                                                    
                                                    $currentDate = now()->toDateString();

                                                        // Execute the query
                                                           $todaytxnAmount = DB::table('adv_payout_txn_report')
                                                            ->whereDate('txn_date', $currentDate)
                                                            ->where ('mobileNo',$mobileNo)
                                                             ->where('txnStatus', 'SUCCESS')
                                                            ->sum('txnAmount');
                                                            
                                                            
      $limit = DB::table('adv_payout_set_limit')->where('user_id', $userdetails->username)->first();
                                                    
           $data1=['accDetails'=>$accountdetails,'user1'=>$userdetails,'limit'=>$limit, 'mobuser'=>$mobusername,'DatatxnAmount'=>$todaytxnAmount];
                                                           
                                                            session()->put('mobile',  $ottp->phone);
                    
                                                            return view('spayout.advexpressdetails',$data1);
                                                }
                                            
                                           
                    
                                    }else{
                                        return redirect()->back()->with('error', 'Invaild Pin');
                                    }
             
            
        }
        
    }
    
public function accdash(Request $reqm)
{
    $validator = Validator::make($reqm->all(), [
        'phone' => 'required|numeric',
    ]);

    $uid = session('uid');

    if ($validator->fails()) {
        $errors = $validator->errors();
        return response()->json(['status' => 'ERROR', 'data' => $errors], 200);
    }

    $mobileNo = $reqm->phone;


    $userdetails = DB::table('users')->where('id', $uid)->first();
	
    $accountdetails = DB::table('adv_spayout_account_details')->where('mobile_no', $mobileNo)->get();
	
	$adv_express_payout_username = DB::table('adv_express_payout_username')->where('mobile', $mobileNo)->get();

    if ($adv_express_payout_username->isNotEmpty()) {
        
        $mobusername = DB::table('adv_express_payout_username')->where('mobile', $mobileNo)->first();
        $limit = DB::table('adv_payout_set_limit')->where('user_id', $userdetails->username)->first();

        session()->put('mobile', $reqm->phone);

       $currentDate = now()->toDateString();
       $todaytxnAmount = DB::table('adv_payout_txn_report')
                        ->whereDate('txn_date', $currentDate)
                        ->where ('mobileNo',$reqm->phone)
                         ->where('txnStatus', 'SUCCESS')
                        ->sum('txnAmount');



 $txndetails=DB::table('adv_payout_txn_report')->where('userId',$uid)->where('mobileNo',$mobileNo)->orderBy('txn_date', 'desc')->limit(5)->get();
			
            

        $data1 = [
            'accDetails' => $accountdetails,
            'user1' => $userdetails,
            'limit' => $limit,
            'mobuser' => $mobusername,
            'DatatxnAmount' => $todaytxnAmount,
			'txnDetails'=>$txndetails,
        ];

        return view('spayout.advexpressdetails', $data1);
    } 
	else {
        $check = $this->checkservice('xpress', $uid);
        if ($check->status == 'ERROR') {
            return redirect('https://dhanshreepay.in/adv-express-transfer')->with('error', $check->message);
        }

        $mobusername = DB::table('adv_express_payout_username')->where('mobile', $mobileNo)->first();
        $limit = DB::table('adv_payout_set_limit')->where('user_id', $userdetails->username)->first();

        session()->put('mobile', $reqm->phone);

        $currentDate = now()->toDateString();

        // Execute the query for today's transaction amount
         $todaytxnAmount = DB::table('adv_payout_txn_report')
                        ->whereDate('txn_date', $currentDate)
                        ->where ('mobileNo',$reqm->phone)
                         ->where('txnStatus', 'SUCCESS')
                        ->sum('txnAmount');

        $data1 = [
            'accDetails' => $accountdetails,
            'user1' => $userdetails,
            'limit' => $limit,
            'mobuser' => $mobusername,
            'DatatxnAmount' => $todaytxnAmount
        ];

        return view('spayout.advexpressdetails', $data1);
    }
}




    
    // public function accdash(Request $reqm){
    //     $uid = session('uid');
    //       $validator = Validator::make($reqm->all(), [
    //             'phone' => 'required|numeric',
                
    //         ]);
    //     if ($validator->fails()) {
    //         $errors = $validator->errors();
    //         return response()->json(['status'=>'ERROR','data' => $errors], 200);
    //     }else{
    //         $mobileNo=$reqm->phone;
    //         $userdetails = DB::table('users')->where('id', $uid)->first();
    //         $accountdetails = DB::table('adv_spayout_account_details')->where('mobile_no', $mobileNo)->get();
            
    //          if ($accountdetails->isNotEmpty()) {
            
    //         $mobusername = DB::table('adv_express_payout_username')->where('mobile', $mobileNo)->first();
                                                    
    //         $limit = DB::table('adv_payout_set_limit')->where('user_id', $userdetails->username)->first();
        
                
               
    //             session()->put('mobile',  $reqm->phone);

    //             $currentDate = now()->toDateString();

    //                               $todaytxnAmount = DB::table('adv_payout_txn_report')
    //                                                         ->whereDate('txn_date', $currentDate)
    //                                                         ->where ('mobileNo',$reqm->phone)
    //                                                         ->sum('txnAmount');
                   
               
    //             $data1=['accDetails'=>$accountdetails,'user1'=>$userdetails,'limit'=>$limit, 'mobuser'=>$mobusername, 'DatatxnAmount'=>$todaytxnAmount];
                
    //             return view('spayout.details',$data1);
    //          }
    //          else{
              
    //           $mobusername = DB::table('adv_express_payout_username')->where('mobile', $mobileNo)->first();
                                                    
    //                 $limit = DB::table('adv_payout_set_limit')->where('user_id', $userdetails->username)->first();
                
                        
                       
    //                     session()->put('mobile',  $reqm->phone);
        
    //                     $currentDate = now()->toDateString();
        
    //                         // Execute the query
    //                          $todaytxnAmount = DB::table('adv_payout_txn_report')
    //                                                         ->whereDate('txn_date', $currentDate)
    //                                                         ->where ('mobileNo',$reqm->phone)
    //                                                         ->sum('txnAmount');
                       
    //                   $data1=['accDetails'=>$accountdetails,'user1'=>$userdetails,'limit'=>$limit, 'mobuser'=>$mobusername, 'DatatxnAmount'=>$todaytxnAmount];
                        
    //                     return view('spayout.details',$data1);
    //          }
    //     }
    // }
  
    
    public function login(Request $res)
    {
        $phone = $res->phone;
        $uid = session('uid');
        
		
		
		 $check = $this->checkservice('adv_xpress', $uid);
        if ($check->status == 'ERROR') {
            return response()->json(['status' => 'ERROR', 'message' => $check->message]);
        }
		
		
		
		
		
            $exists = DB::table('adv_express_payout_username')->where('mobile', $phone)->exists();
           if ($exists) 
		   {
               $mobname=DB::table('adv_express_payout_username')->where('mobile', $phone)->get();
                  $vv=session()->put('uname',  $mobname[0]->name);
                    return response()->json(['status'=>'SUCCESS','message'=>'Mobile Data Found']);
                    
                } else {
                        return response()->json(['status'=>'ERROR2','message'=>'DXXDXXXXXXXXXXD']);
                    }
            
    }
    
    
    
    
    
    
    
    public function dmtData()
    {
        $phone = session('phone');
        $api_key = DB::table('settings')->where('name','api_key')->first()->value;
        $api_secret = DB::table('settings')->where('name','api_secret')->first()->value;
        $url = "https://neelpe.co.in/api/service/v1/fetch_bene";
        $headers = ['key: ' . $api_key,'secret: ' . $api_secret];
        $sendingData =  ["mobile" =>$phone];
        $response = $this->callApiwithHeader($url,'POST',$sendingData,$headers);
        $response = json_decode($response);
        if($response->status == 'SUCCESS')
        return response()->json(['status'=>'SUCCESS','view'=>view('dmt.accountData',['data'=>$response->data])->render(),'message'=>$response->msg]);
        else
        return response()->json(['status'=>$response->status,'message'=>$response->msg]);
    }
    
 
    public function dmtLogout()
    {
        session()->forget('phone');
        return redirect()->route('dmt');
    }
    public function deleteAccount($account)
    {
        $uid = session('uid');
        $check = $this->checkservice('dmt',$uid);
        if($check->status == 'ERROR')
        return response()->json(['status'=>'ERROR','message'=>$check->message]);
        $phone = session('phone');
        $api_key = DB::table('settings')->where('name','api_key')->first()->value;
        $api_secret = DB::table('settings')->where('name','api_secret')->first()->value;
        $url = "https://neelpe.co.in/api/service/v1/delete_bene";
        $headers = ['key: ' . $api_key,'secret: ' . $api_secret];
        $sendingData = [
            "mobile" => $phone,
            "bene_id" => $account,
        ];
        $response = $this->callApiwithHeader($url,'POST',$sendingData,$headers);
        
        $response = json_decode($response);
        if($response->status == 'SUCCESS')
        return response()->json(['status'=>'SUCCESS','message'=>$response->msg]);
        else
        return response()->json(['status'=>'ERROR','message'=>$response->msg]);
    }
    public function initiateTransaction(Request $res)
    {
        $validator = Validator::make($res->all(), [
                'mode' => 'required|string',
                'bene_id' => 'required|numeric',
                'amount' => 'required|numeric|gt:0',
            ]);
        if ($validator->fails()) {
            $errors = $validator->errors()->first();
            return response()->json(['status'=>'ERROR','data' => $errors], 200);
        }
        $uid = session('uid');
        $check = $this->checkservice('dmt',$uid);
        if($check->status == 'ERROR')
        return response()->json(['status'=>'ERROR','message'=>$check->message]);
        $mode = $res->mode;
        $bene_id = $res->bene_id;
        $amount= $res->amount;
        $wallet = $this->checkwallet($uid);
        if($wallet < $amount)
        return response()->json(['status'=>'INFO','message'=>'Insufficient fund in your wallet please recharge your wallet!!'],200);
        $user = DB::table('users')->where('id',$uid)->first();
        $charge = $this->checkcharge($amount,'dmtcharge',$user->package);
        if($charge != true)
        return response()->json(['status'=>'INFO','message'=>'Charges are not set for you please contact to admin!']);
        if($wallet < $charge+$amount)
        return response()->json(['status'=>'INFO','message'=>'Insufficient fund in your wallet. You need '.$charge+$amount.' to do this transaction']);
        $maxlimit = $this->checkmaxlimit('dmtcharge',$user->package);
        if($maxlimit != true)
        return response()->json(['status'=>'INFO','message'=>'Unable to get your maximum Transaction limit please contact to admin!!']);
        if($amount > $maxlimit)
        return response()->json(['status'=>'INFO','message'=>'Your maximum transaction limit is '.$maxlimit],200);
         $ifsc  =  $res->ifsc;
         $txnVia = DB::table('settings')->where('name', 'txnvia')->first()->value;
        if($txnVia != 'pin')
        {
            $otp = rand(100000,999999);
            $sms_api = DB::table('settings')->where('name','sms_api')->first()->value;
            $senderid = "ECZSPL";
            $message = "Welcome To B2B Software Dear " . $user->name . " Your OTP For Amount " . $amount . " Is " . $otp . "	";
            $link = "https://neelpe.co.in/api/service/v1/smsg/sendsms?APIKey=".urlencode($sms_api)."&senderid=".urlencode($senderid)."&number=".urlencode($user->phone)."&message=".urlencode($message)."";
            $res = $this->callApi($link,'POST','','');
            $res = json_decode($res);
            if($res->status != 'SUCCESS')
            return response()->json(['status'=>$res->status,'message'=>$res->message]);
        }
        else
        {
            $otp = $user->pin;
        }
        $data = array(
            "amount" => $amount,
            'mode' => $mode,
            'bene_id' => $bene_id,
            'otp' => $otp,
            'ifsc' =>  $ifsc,
            );
        
        session()->put('txndata',$data);
        if($txnVia != 'pin')
        return response()->json(['status'=>'SUCCESS','view'=>view('transaction.otpNew')->render(),'message'=>'OTP send to your register mobile number']);
        else
        return response()->json(['status'=>'SUCCESS','view'=>view('transaction.pinview')->render(),'message'=>'Enter your PIN']);
    }
    
    // public function doTransaction(Request $res)
    // {
    //     $validator = Validator::make($res->all(), [
    //             'otp' => 'required|numeric|digits_between:3,6',
    //         ]);
    //     if ($validator->fails()) {
    //         $errors = $validator->errors()->first();
    //         return response()->json(['status'=>'ERROR','data' => $errors], 200);
    //     }
    //     $uid = session('uid');
    //     $user = User::find($uid);
    //     $check = $this->checkservice('dmt',$uid);
    //     if($check->status == 'ERROR')
    //     return response()->json(['status'=>'ERROR','message'=>$check->message]);
    //     $txndata = session('txndata');
    //     $mode = $txndata['mode'];
    //     $bene_id = $txndata['bene_id'];
    //     $amount= $txndata['amount'];
    //     $otp = $res->otp;
    //     $sessionotp = $txndata['otp'];
    //     if($otp != $sessionotp)
    //     return response()->json(['status'=>'ERROR','message'=>'Invalid OTP']);
    //     $wallet = $this->checkwallet($uid);
    //     if($wallet < $amount)
    //     return response()->json(['status'=>'INFO','message'=>'Insufficient fund in your wallet please recharge your wallet!!'],200);
    //     $charge = $this->checkcharge($amount,'dmtcharge',$user->package);
    //     if($charge != true)
    //     return response()->json(['status'=>'INFO','message'=>'Charges are not set for you please contact to admin!']);
        
    //     $gst = DB::table('settings')->where('name','gst')->first()->value;
    //     if($gst > 0){
    //         $charge = ($charge * $gst) /100;
    //     }
        
    //     if($wallet < $charge+$amount)
    //     return response()->json(['status'=>'INFO','message'=>'Insufficient fund in your wallet. You need '.$charge+$amount.' to do this transaction']);
    //     $maxlimit = $this->checkmaxlimit('dmtcharge',$user->package);
    //     if($maxlimit != true)
    //     return response()->json(['status'=>'INFO','message'=>'Unable to get your maximum Transaction limit please contact to admin!!']);
    //     if($amount > $maxlimit)
    //     return response()->json(['status'=>'INFO','message'=>'Your maximum transaction limit is '.$maxlimit],200);
    //     $phone = session('phone');
    //     #Before transaction do entry
    //     $tempTxnid = 'DMT'.rand(1000000000,9999999999);
        
      
        
    //     $insdata = array(
    //             'uid' => $uid,
    //             'tempid' => $tempTxnid,
    //             'amount' =>$amount,
    //             'status' => 'PENDING',
    //             'mode' => $mode,
    //             'message' => 'NA',
    //             'response' => 'NA',
    //             'utr' => 'NA',
    //             'ifsc' => $txndata['ifsc'],
    //             );
    //     $this->insertdata('dmrtxn',$insdata);
    //     $this->debitEntry($uid,'DMT',$tempTxnid,$amount);
    //     $this->debitEntry($uid,'DMT-CHARGE',$tempTxnid,$charge);
        
    //     $api_key = DB::table('settings')->where('name','api_key')->first()->value;
    //     $api_secret = DB::table('settings')->where('name','api_secret')->first()->value;
    //     $url = "https://neelpe.co.in/api/service/v1/transfer";
    //     $headers = ['key: ' . $api_key,'secret: ' . $api_secret];
    //     $sendingData = array(
    //         "mobile"=>$phone,
    //         "bene_id"=>$bene_id,
    //         "amount"=>(double)$amount,
    //         "mode"=>$mode,
    //         "ref_key"=>$tempTxnid
    //         );
    //     $response = $this->callApiwithHeader($url,'POST',$sendingData,$headers);
        
    //     DB::table('test')->insert(['data' => $response]);
    //     $response = json_decode($response);
    //     if($response->status == 'SUCCESS' || $response->status == 'PENDING')
    //     {
            
    //         $txnData = json_decode($response->data);
    //         $updateData = array(
    //             'txnid' => $txnData->referenceid,
    //             'account' => $txnData->account_number,
    //             'bname' => $txnData->benename,
    //             'status' => $response->status,
    //             'message' => $response->msg,
    //             'utr' => $txnData->utr,
    //             'response' => json_encode($response)
    //             );
    //         $this->updateData('dmrtxn','tempid',$tempTxnid,$updateData);
    //         $this->updateData('wallet','txnid',$tempTxnid,['txnid'=>$txnData->referenceid]);
    //         $this->distributeCommission($uid,'DMT-Commission','dmtcharge',$amount,$txnData->referenceid);
    //         $data = array(
    //             'date' => Carbon::now()->format('Y-m-d H:i:s'),
    //             'name' => $txnData->benename,
    //             'txnid' => $txnData->referenceid,
    //             'account' => $txnData->account_number,
    //             'ifsc' => $txndata['ifsc'],
    //             'status' => $response->status,
    //             'item1' => 'DMT',
    //             'item2' => 'DMT-CHARGE',
    //             'amount1' => $amount,
    //             'amount2' => $charge,
    //             'total' => $amount+$charge,
    //             'support' => DB::table('settings')->where('name','cemail')->first()->value,
    //             );
    //         return response()->json(['status'=>'SUCCESS','view'=>view('receipt.dmt',$data)->render(),'closing'=>$wallet - $amount+$charge],200);
    //     }
    //     else
    //     {
           
    //         $insdata = array(
    //             'txnid' => $responseData->data->referenceid??$tempTxnid,
    //             'account' => $responseData->data->account_number??'NA',
    //             'ifsc' => $txndata['ifsc'],
    //             'bname' => $responseData->data->benename??'NA',
    //             'amount' =>$amount,
    //             'status' => $response->status,
    //             'message' => $response->msg,
    //             'response' => json_encode($response),
    //             'utr' => $responseData->data->utr??'NA',
    //             'mode' => $mode,
    //             );
    //         $this->updateData('dmrtxn','tempid',$tempTxnid,$insdata);
    //         $this->updateData('wallet','txnid',$tempTxnid,['txnid'=>$responseData->data->referenceid??$tempTxnid]);
    //         $this->creditEntry($uid,'DMT-REFUND',$responseData->data->referenceid??$tempTxnid,$amount+$charge);
    //         return response()->json(['status'=>'ERROR','message'=>$response->msg,'error'=>false]);
            
    //     }
    // }

        // public function doTransaction(Request $res)
        // {
        //     $validator = Validator::make($res->all(), [
        //         'otp' => 'required|numeric|digits_between:3,6',
        //     ]);
        //     if ($validator->fails()) {
        //         $errors = $validator->errors()->first();
        //         return response()->json(['status' => 'ERROR', 'data' => $errors], 200);
        //     }
            
        //     $uid = session('uid');
        //     $user = User::find($uid);
        //     $check = $this->checkservice('dmt', $uid);
        //     if ($check->status == 'ERROR')
        //         return response()->json(['status' => 'ERROR', 'message' => $check->message]);
        
        //     $txndata = session('txndata');
        //     $mode = $txndata['mode'];
        //     $bene_id = $txndata['bene_id'];
        //     $amount = $txndata['amount'];
        //     $otp = $res->otp;
        //     $sessionotp = $txndata['otp'];
        //     if ($otp != $sessionotp)
        //         return response()->json(['status' => 'ERROR', 'message' => 'Invalid OTP']);
            
        //     $wallet = $this->checkwallet($uid);
        //     if ($wallet < $amount)
        //         return response()->json(['status' => 'INFO', 'message' => 'Insufficient fund in your wallet, please recharge your wallet!!'], 200);
            
        //     $charge = $this->checkcharge($amount, 'dmtcharge', $user->package);
        //     if ($charge != true)
        //         return response()->json(['status' => 'INFO', 'message' => 'Charges are not set for you, please contact the admin!']);
            
        //     $gst = DB::table('settings')->where('name', 'gst')->first()->value;
        //     if ($gst > 0) {
        //         $charge = ($charge * $gst) / 100;
        //     }
            
        //     if ($wallet < $charge + $amount)
        //         return response()->json(['status' => 'INFO', 'message' => 'Insufficient fund in your wallet. You need ' . ($charge + $amount) . ' to do this transaction']);
            
        //     $maxlimit = $this->checkmaxlimit('dmtcharge', $user->package);
        //     if ($maxlimit != true)
        //         return response()->json(['status' => 'INFO', 'message' => 'Unable to get your maximum transaction limit, please contact the admin!!']);
            
        //     if ($amount > $maxlimit)
        //         return response()->json(['status' => 'INFO', 'message' => 'Your maximum transaction limit is ' . $maxlimit], 200);
            
        //     $phone = session('phone');
        //     $tempTxnid = 'DMT' . rand(1000000000, 9999999999);
        
        //     // Insert a temporary transaction record
        //     $insdata = array(
        //         'uid' => $uid,
        //         'tempid' => $tempTxnid,
        //         'amount' => $amount,
        //         'status' => 'PENDING',
        //         'mode' => $mode,
        //         'message' => 'NA',
        //         'response' => 'NA',
        //         'utr' => 'NA',
        //         'ifsc' => $txndata['ifsc'],
        //     );
        //     $this->insertdata('dmrtxn', $insdata);
        //     $this->debitEntry($uid, 'DMT', $tempTxnid, $amount);
        //     $this->debitEntry($uid, 'DMT-CHARGE', $tempTxnid, $charge);
        
        //     // Actual API call - commented out for testing
            
        //     $api_key = DB::table('settings')->where('name', 'api_key')->first()->value;
        //     $api_secret = DB::table('settings')->where('name', 'api_secret')->first()->value;
        //     $url = "https://neelpe.co.in/api/service/v1/transfer";
        //     $headers = ['key: ' . $api_key, 'secret: ' . $api_secret];
        //     $sendingData = array(
        //         "mobile" => $phone,
        //         "bene_id" => $bene_id,
        //         "amount" => (double) $amount,
        //         "mode" => $mode,
        //         "ref_key" => $tempTxnid
        //     );
        //     $response = $this->callApiwithHeader($url, 'POST', $sendingData, $headers);
        //     DB::table('test')->insert(['data' => $response]);
        //     $response = json_decode($response);
            
        
           
        
        //     if ($response->status == 'SUCCESS' || $response->status == 'PENDING') {
        //         $txnData = json_decode($response->data);
        //         $updateData = array(
        //             'txnid' => $txnData->referenceid,
        //             'account' => $txnData->account_number,
        //             'bname' => $txnData->benename,
        //             'status' => $response->status,
        //             'message' => $response->msg,
        //             'utr' => $txnData->utr,
        //             'response' => json_encode($response)
        //         );
        //         $this->updateData('dmrtxn', 'tempid', $tempTxnid, $updateData);
        //         $this->updateData('wallet', 'txnid', $tempTxnid, ['txnid' => $txnData->referenceid]);
        //         $this->distributeCommission($uid, 'DMT-Commission', 'dmtcharge', $amount, $txnData->referenceid);
                
        //          $userName = $user->name;
        //         $userPhone = $user->phone;
        //         $data = array(
        //             'date' => Carbon::now()->format('Y-m-d H:i:s'),
        //             'name' => $txnData->benename,
        //             'txnid' => $txnData->referenceid,
        //             'account' => $txnData->account_number,
        //             'ifsc' => $txndata['ifsc'],
        //             'status' => $response->status,
        //             'item1' => 'DMT',
        //             'item2' => 'DMT-CHARGE',
        //             'amount1' => $amount,
        //             'amount2' => $charge,
        //             'total' => $amount + $charge,
        
        //             'user_name' => $userName,  // Adding user's name
        //             'user_phone' => $userPhone, // Adding user's phone
            
        //             'support' => DB::table('settings')->where('name', 'cemail')->first()->value,
        //         );
        //         return response()->json(['status' => 'SUCCESS', 'view' => view('receipt.dmt', $data)->render(), 'closing' => $wallet - $amount + $charge], 200);
        //     } else {
        //         return response()->json(['status' => 'ERROR', 'message' => 'Transaction failed', 'error' => false]);
        //     }
        // }


public function doTransaction(Request $res)
{
    $validator = Validator::make($res->all(), [
        'otp' => 'required|numeric|digits_between:3,6',
    ]);
    if ($validator->fails()) {
        $errors = $validator->errors()->first();
        return response()->json(['status' => 'ERROR', 'data' => $errors], 200);
    }
    
    $uid = session('uid');
    $user = User::find($uid);
    $check = $this->checkservice('dmt', $uid);
    if ($check->status == 'ERROR')
        return response()->json(['status' => 'ERROR', 'message' => $check->message]);

    $txndata = session('txndata');
    $mode = $txndata['mode'];
    $bene_id = $txndata['bene_id'];
    $amount = $txndata['amount'];
    $otp = $res->otp;
    $sessionotp = $txndata['otp'];
    if ($otp != $sessionotp)
        return response()->json(['status' => 'ERROR', 'message' => 'Invalid OTP']);
    
    $wallet = $this->checkwallet($uid);
    if ($wallet < $amount)
        return response()->json(['status' => 'INFO', 'message' => 'Insufficient fund in your wallet, please recharge your wallet!!'], 200);
    
    $charge = $this->checkcharge($amount, 'dmtcharge', $user->package);
    if ($charge != true)
        return response()->json(['status' => 'INFO', 'message' => 'Charges are not set for you, please contact the admin!']);

    $gst = DB::table('settings')->where('name', 'gst')->first()->value;
    if ($gst > 0) {
        $charge = ($charge * $gst ) / 100 + $charge;
    }

    if ($wallet < $charge + $amount)
        return response()->json(['status' => 'INFO', 'message' => 'Insufficient fund in your wallet. You need ' . ($charge + $amount) . ' to do this transaction']);
    
    $maxlimit = $this->checkmaxlimit('dmtcharge', $user->package);
    if ($maxlimit != true)
        return response()->json(['status' => 'INFO', 'message' => 'Unable to get your maximum transaction limit, please contact the admin!!']);

    if ($amount > $maxlimit)
        return response()->json(['status' => 'INFO', 'message' => 'Your maximum transaction limit is ' . $maxlimit], 200);

    $phone = session('phone');
    $tempTxnid = 'DMT' . rand(1000000000, 9999999999);

    // Insert a temporary transaction record
    $insdata = array(
        'uid' => $uid,
        'tempid' => $tempTxnid,
        'amount' => $amount,
        'status' => 'PENDING',
        'mode' => $mode,
        'message' => 'NA',
        'response' => 'NA',
        'utr' => 'NA',
        'ifsc' => $txndata['ifsc'],
    );
    $this->insertdata('dmrtxn', $insdata);
    $this->debitEntry($uid, 'DMT', $tempTxnid, $amount);
    $this->debitEntry($uid, 'DMT-CHARGE', $tempTxnid, $charge);

    // Commenting out the API call for testing
  
    $api_key = DB::table('settings')->where('name', 'api_key')->first()->value;
    $api_secret = DB::table('settings')->where('name', 'api_secret')->first()->value;
    $url = "https://neelpe.co.in/api/service/v1/transfer";
    $headers = ['key: ' . $api_key, 'secret: ' . $api_secret];
    $sendingData = array(
        "mobile" => $phone,
        "bene_id" => $bene_id,
        "amount" => (double) $amount,
        "mode" => $mode,
        "ref_key" => $tempTxnid
    );
    $response = $this->callApiwithHeader($url, 'POST', $sendingData, $headers);
    DB::table('test')->insert(['data' => $response]);
    $response = json_decode($response);


    // Dummy response for testing purposes
    // $response = (object)[
    //     'status' => 'SUCCESS',
    //     'msg' => 'Transaction Successful',
    //     'data' => json_encode([
    //         'referenceid' => 'REF123456789',
    //         'account_number' => '0987654321',
    //         'benename' => 'test',
    //         'utr' => 'UTR987654321'
    //     ])
    // ];

    if ($response->status == 'SUCCESS' || $response->status == 'PENDING') {
        $txnData = json_decode($response->data);
        $updateData = array(
            'txnid' => $txnData->referenceid,
            'account' => $txnData->account_number,
            'bname' => $txnData->benename,
            'status' => $response->status,
            'message' => $response->msg,
            'utr' => $txnData->utr,
            'response' => json_encode($response)
        );
        $this->updateData('dmrtxn', 'tempid', $tempTxnid, $updateData);
        $this->updateData('wallet', 'txnid', $tempTxnid, ['txnid' => $txnData->referenceid]);
        $this->distributeCommission($uid, 'DMT-Commission', 'dmtcharge', $amount, $txnData->referenceid);
        
        $userName = $user->name;
        $userPhone = $user->phone;
        $data = array(
            'date' => Carbon::now()->format('Y-m-d H:i:s'),
            'name' => $txnData->benename,
            'txnid' => $txnData->referenceid,
            'account' => $txnData->account_number,
            'ifsc' => $txndata['ifsc'],
            'status' => $response->status,
            'item1' => 'DMT',
            'item2' => 'DMT-CHARGE',
            'amount1' => $amount,
            'amount2' => $charge,
            'total' => $amount + $charge,
            'user_name' => $userName,  
            'user_phone' => $userPhone, 

            'support' => DB::table('settings')->where('name', 'cemail')->first()->value,
        );
        return response()->json(['status' => 'SUCCESS', 'view' => view('receipt.dmt', $data)->render(), 'closing' => $wallet - $amount + $charge], 200);
    } else {
        return response()->json(['status' => 'ERROR', 'message' => 'Transaction failed', 'error' => false]);
    }
}


    public function dmtAccountVerify(Request $res)
    {
        $validator = Validator::make($res->all(), [
                'accno' => 'required|numeric',
                'bankid' => 'required|numeric',
                'bene_id' => 'required|numeric',
                'benename' => 'required|string',
            ]);
        if ($validator->fails()) {
            $errors = $validator->errors()->first();
            return response()->json(['status'=>'ERROR','data' => $errors], 200);
        }
        $uid = session('uid');
        $user = User::find($uid);
        $wallet = $this->checkwallet($uid);
        $charge = DB::table('accountVerify')->where('package',$user->package)->first()->amount;
        if($wallet < $charge)
        return response()->json(['status'=>'ERROR','message'=>'Insufficient fund in your wallet please recharge your wallet!!']);
        $accno = $res->accno;
        $bankid = $res->bankid;
        $bene_id = $res->bene_id;
        $benename = $res->benename;
        $phone = session('phone');
        $sendingData = array(
            "accno" => $accno,
            "mobile" => $phone,
            "bene_id" => $bene_id,
            "bankid" => $bankid,
            "benename" => $benename,
            );
        $api_key = DB::table('settings')->where('name','api_key')->first()->value;
        $callbackUrl = env('APP_URL').'/api/dmt-account-verify-callback';
        
        $url = 'https://neelpe.co.in/api/service/v1/dmt/penydrop';
        $headers = array('api-key' => $api_key,'callback-url'=>$callbackUrl);
        $response = $this->callApiwithHeader($url,'POST',json_encode($sendingData),$headers);
        // $response = '{"status":"SUCCESS","msg":"na","data":{"status":true,"response_code":1,"utr":"328911100371","ackno":74144905,"txn_status":1,"benename":"ECUZEN SOFTWARE PRIV","message":"Transaction Successful","balance":12462.59000000000014551915228366851806640625,"refid":"DMT345607824019"}}';
        $response = json_decode($response);
        if($response->status == 'SUCCESS')
        {
            $insertData = array(
                'uid' => $uid,
                'txnid' => $response->refid,
                'account' => $accno,
                'ifsc' => null,
                'name' => $response->benename, 
                'rrn' => $response->utr,
                'response' => json_encode($response)
                );
            $this->insertdata('accountVerifyTxn',$insertData);
            $this->debitEntry($uid,'ACC-VERIFY',$response->refid,$charge);
            return response()->json(['status'=>'SUCCESS','message'=>'Account verified successfully!!','name'=>$response->bname]);
        }
        else
        return response()->json(['status'=>'ERROR','message'=>$response->msg]);
    }
}
