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
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
class MoveToBankController extends Controller
{
    public function __construct()
    { 
        if(session('uid') == null)
        {
            return redirect()->to('/');
        }
    }
    
    
         

    
     public function index()
    {
        // Check if user session exists
        if (null !== (session()->get('uid'))) {
            // Get current user ID from session
            $userid = session('uid');
            
    
            // Fetch site settings (title, logo)
            $title = DB::table('settings')->where('name', 'title')->first()->value;
            $logo = DB::table('settings')->where('name', 'logo')->first()->value;
    
            // Fetch accounts of the user
            $accounts = DB::table('movetobankaccount')->where('uid', $userid)->get();
            // Get payout limit and phone number from the user's account
            
            $user = DB::table('users')->where('id', $userid)->select('mtb_account_limt', 'phone','pgWallet')->first();
           if ($user && in_array($userid, [90, 124])) {
                    unset($user->pgWallet);
                }

            
            $payoutLimit = $user->mtb_account_limt ?? 0;
                // dd($payoutLimit);
            $phone = $user->phone ?? '';
    
            // Count current accounts for the user
            $currentCount = DB::table('movetobankaccount')->where('uid', $userid)->count();
               $userData = DB::table('users')->where('id',$userid)->first();
               $banklist = DB::table('global_ifsc_list')->orderBy('name', 'asc')->get();
               $mtbCharge = DB::table('mtb_charges')->where('user_id', $userid)->where('mtb_status', 1)->get();
                 foreach ($mtbCharge as $charge) {
                        $range = explode('_', $charge->range); 
                        $charge->range_start = $range[0];
                        $charge->range_end = $range[1];
                    }
            $data = [
                'title' => $title,
                'logo' => $logo,
                'accounts' => $accounts,
                'payoutLimit' => $payoutLimit,
                'phone' => $phone,
                'currentCount' => $currentCount,
                'aepswalletBalance'=>$userData->aepsWallet,
                'uid' => $userid,
                'pgWallet' => $user,
                'banklist' => $banklist,
                'mtbCharge' => $mtbCharge
            ];
            return view('moveToBank/panel', $data);
            
        } else {
            // Redirect to home if the user is not logged in
            return redirect('/');
        }
    }
    public function saveAccountFundRequest(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            'mobile_number' => 'required',
            'account_number' => 'required',
            'payment_mode' => 'required',
            'amount' => 'required',
        ], [
            'mobile_number.required' => 'Please Enter Mobile Number',
            'account_number.required' => 'Please Select Account',
            'payment_mode.required' => 'Please Select Mode',
            'amount.required' => 'Please Enter Amount',
        ]);
    
        // Insert data into the database
        DB::table('movetobankfundrequest')->insert([
            'uid'            => $request->uid, // Saving UID
            'mobile_number'  => $request->mobile_number,
            'account_number' => $request->account_number,
            'payment_mode'   => $request->payment_mode, 
            'amount'         => $request->amount,
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);
    
        // Return success response
        return response()->json([
            'success' => true,
            'message' => 'Fund Transfer successfully',
        ]);
    }
    

         public function movetobank(Request $beq)
            {
                
                $uid = session('uid');
                 $check = $this->checkservice('mtb',$uid);
                     if($check->status == 'ERROR')
                     return response()->json(['status'=>'INFO','message'=>$check->message]);
        
                $validatedData = $beq->validate([
                    'beneficiaryName' => 'required|string',
                    'beneficiaryAccountNumber' => 'required|numeric',
                    'beneficiaryIfscCode' => 'required|regex:/^[A-Z]{4}0[A-Z0-9]{6}$/',
                    'paymentMode' => 'required|in:IMPS,NEFT',
                   'amount' => 'required|numeric|gt:0|lte:199999',
                ]);
            
                $amount = $beq->amount;
            
                $userData = DB::table('users')->where('id', $uid)->select('wallet', 'pgWallet')->first();
                
                // $timeThreshold = Carbon::now()->subMinutes(15);
                // $walletRefills = DB::table('wallet_Refill_runpaisa') 
                //                 ->where('UID', $uid)
                //                 ->where('created_at', '>=', $timeThreshold) 
                //                 ->orderBy('created_at', 'desc')
                //                 ->first();
                // if ($walletRefills) { 
                //     return response()->json([
                //         'status' => 'error',
                //         'message' => 'Please try again after 15 minutes!'
                //     ]);
                // }
            
               
                if (!$userData) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'User not found. Please contact admin.'
                    ]);
                } else {
                   $chargemtb = DB::table('mtb_charges')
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
                               $famout = $amount + $charge;
                               
                        if ($userData->wallet < $famout) {
                            return response()->json([
                                'status' => 'error',
                                'message' => 'Insufficient balance in Wallet.'.$famout
                            ]);
                        } else {
                            if ($userData->pgWallet <= $amount) {
                                return response()->json([
                                    'status' => 'error',
                                    'message' => 'Insufficient balance in PG Wallet'
                                ]);
                            } else {
                                       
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
                                    'client_id: 7a1X8T6I4liliDgIXDZQCWVjnNw2EGw',
                                    'username: 9828595961',
                                    'password: Raj@9414421203',
                                    'Cookie: ci_session=e5pv37dt5s99th4n1ch1u30vr1rv6j50'
                                  ),
                                ));
                                
                                $response = curl_exec($curl);
                                curl_close($curl);
            
                                $data = json_decode($response, true);
                            
                                $token = $data['data']['token'] ?? null;
            
                                if (!$token) {
                                    return response()->json([
                                        'status' => 'error',
                                        'message' => 'Failed to get API token. Please try again later.'
                                    ]);
                                } else {
                                    $ord_id = $uid . date('ymhs') . rand(10000, 99999);
            
                                    $curl = curl_init();
                                    curl_setopt_array($curl, [
                                        CURLOPT_URL => 'https://neelpe.co.in/api/service/v1/payment',
                                        CURLOPT_RETURNTRANSFER => true,
                                        CURLOPT_POST => true,
                                        CURLOPT_POSTFIELDS => [
                                            'callbackurl' => 'https://dhanshreepay.in/mtb-payout-gateway-callback',
                                            'orderId' => $ord_id,
                                            'amount' => $amount,
                                            'beneficiaryName' => $beq->beneficiaryName,
                                            'beneficiaryAccountNumber' => $beq->beneficiaryAccountNumber,
                                            'beneficiaryIfscCode' => $beq->beneficiaryIfscCode,
                                            'paymentMode' => $beq->paymentMode,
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
            
                                    if ($responseData['message'] == "INSUFFICIENT BALANCE") {
                                        return response()->json([
                                            'status' => 'error',
                                            'message' => "Bank Server Down. Please try after 15 min."
                                        ]);
                                    } else {
                                        
                                        if ($responseData['status'] != 'FAIL') { 
                                            $this->debitEntry($uid, 'Move-to-bank', $ord_id, $famout);
                                            
                                            $currentBalance = (float) $userData->pgWallet;
                                            $deductionAmount = (float) $famout;
                                            
                                            $newBalance = $currentBalance - $deductionAmount;

                                            $updated = DB::table('users')->where('id', $uid)->update(['pgWallet' => $newBalance]);
                                            
                                            DB::table('movetobanktxn')->insert([
                                                'uid' => $uid,
                                                'txnid' => $ord_id,
                                                'bname' => $beq->beneficiaryName,
                                                'account' => $beq->beneficiaryAccountNumber,
                                                'ifsc' => $beq->beneficiaryIfscCode,
                                                'amount' => $amount,
                                                'status' => "PENDING",
                                                'charge' => $charge
                                            ]);
            
                                            return response()->json([
                                                'status' => 'SUCCESS',
                                                'message' => 'Transfer Successfully...'
                                            ]);
                                        } else {
                                            DB::table('movetobanktxn')->insert([
                                                'uid' => $uid,
                                                'txnid' => $ord_id,
                                                'bname' => $beq->beneficiaryName,
                                                'account' => $beq->beneficiaryAccountNumber,
                                                'ifsc' => $beq->beneficiaryIfscCode,
                                                'amount' => $amount,
                                                'status' => $responseData['status'],
                                                'charge' => 0
                                            ]);
            
                                            return response()->json([
                                                'status' => 'error',
                                                'message' => $responseData['message']
                                            ]);
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }
    public function addaccount(Request $res)
    {
     
        $validator = Validator::make($res->all(), [
                'name' => 'required|string',
                'account' => 'required|numeric|digits_between:10,20',
                'ifsc' => 'required|string|min:10',
                 'monumber' => 'required|min:10',
                'bankname' => 'required|string',
                // 'passbook' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);
            if ($validator->fails()) {
                $errors = $validator->errors();
                return response()->json(['status'=>'ERROR','data' => $errors], 200);
            }
           $check = $this->checkservice('mtb', session('uid'));
         if ($check->status == 'ERROR') {
    return response()->json(['status' => 'INFO', 'message' => $check->message]);
}

        #check for account 
        //  $payout_account_limit = DB::table('settings')->where('name', 'payout_account_limit')->first()->value??0;
         $payout_account_limit = DB::table('users')->where('id',session('uid'))->first()->mtb_account_limt??0;
        //  dd($payout_account_limit);
        $account = $res->account;
        // $check = DB::table('movetobankaccount')->where('account',$account)->count();
        // if($check > 0)
        // return response()->json(['status'=>'ERROR','data'=>['msg'=>['Account already exists']]]);
         $plimitcheck = DB::table('movetobankaccount')->where('uid',session('uid'))->count();
        //   return $plimitcheck;
        if($plimitcheck >= $payout_account_limit)
        return response()->json(['status'=>'ERROR','data'=>['msg'=>['Accounts limit Exceeded. To increase the limit, please contact the admin.' ]]]);
        
        // $filePath = $this->fileUpload("passbook", $res->file('passbook'));
  
            $name = $res->name;
            $ifsc = $res->ifsc;
           $bankname = $res->bankname;
            $mobilenumber = $res->monumber;
           
        $data = array(
            "uid" => session('uid'),
            "name" => $name,
            "account" => $account,
             "bankname" => $bankname,
            "ifsc" => $ifsc,
            "mobile" => $mobilenumber,
            "status" => 'APPROVED',
            );

        $res = $this->insertdata('movetobankaccount',$data);
        if($res != true)
        return response()->json(['status'=>'ERROR','data'=>['msg'=>['Database error']]],500);
        $accounts = DB::table('movetobankaccount')->where('uid',session('uid'))->get();
        return response()->json(['status'=>'SUCCESS','message'=>'Account added successfully!! Please wait untill admin approve your account!!','view'=>view('payout.refresh',['accounts'=>$accounts])->render()],200);
    }
    public function delaccount(Request $res)
    {
        $id = $res->id;
        #time to delete existing image
        $imageUrl = DB::table('payoutaccount')->where('id',$id)->first()->passbook;
        $filename = basename($imageUrl);
        $filePath = '/storage/images/' . $filename;
        if (Storage::disk('public')->exists($filePath))
        Storage::disk('public')->delete($filePath);
        $res = DB::table('payoutaccount')->where('id',$id)->delete();
        if($res)
        return response()->json(['status'=>'SUCCESS','message'=>'Account deleted successfully!! Please refresh page to see latest data'],200);
        return response()->json(['status'=>'ERROR','Database error'],500);
    }
    public function initiate(Request $res)
    {
        $validator = Validator::make($res->all(), [
                'mode' => [
                Rule::in(['IMPS', 'NEFT']),
                ],
                'mobile' => 'required|numeric|digits:10',
                'bid' => 'required|numeric|gt:0',
                 'amount' => 'required|numeric|gt:0|lte:199999',
            ]);
            if ($validator->fails()) {
                $errors = $validator->errors();
                return response()->json(['status'=>'ERROR','data' => $errors], 200);
            }
        $uid = session('uid');
        $check = $this->checkservice('payout',$uid);
        if($check->status == 'ERROR')
        return $check;
        $bid = $res->bid;
        $mode = $res->mode;
        $amount = $res->amount;
        $mobile = $res->mobile;
        #check account is approved or not
        $accCheck = DB::table('payoutaccount')->where('id',$bid)->first()->status;
        if($accCheck != 'APPROVED')
        return response()->json(['status'=>'ERROR','data'=>['message'=>['The account you are using is not approved']]]);
        $wallet = $this->checkwallet($uid);
        if($wallet < $amount)
        return response()->json(['status'=>'INFO','message'=>'Insufficient fund in your wallet please recharge your wallet!!'],200);
        $user = DB::table('users')->where('id',$uid)->first();
        $table = $mode == 'IMPS'?'payoutchargeimps':'payoutchargeneft';
        $charge = $this->checkcharge($amount,$table,$user->package);
        if($charge != true)
        return response()->json(['status'=>'INFO','message'=>'Charges are not set for you please contact to admin!']);
        if($wallet < $charge+$amount)
        return response()->json(['status'=>'INFO','message'=>'Insufficient fund in your wallet. You need '.$charge+$amount.' to do this transaction']);
         $maxlimit = $this->checkmaxlimit($table,$user->package);
        if($maxlimit != true)
        return response()->json(['status'=>'INFO','message'=>'Unable to get your maximum Transaction limit please contact to admin!!']);
        $peruserlimit =  $this->checkmaxlimit2('payouttxn',$uid,$amount);
        //  return $peruserlimit;
        if($peruserlimit != true)
          return response()->json(['status'=>'INFO','message'=>'Transaction limit exceeded please contact to admin !!']);
        if($amount > $maxlimit)
        return response()->json(['status'=>'INFO','message'=>'Your maximum transaction limit is '.$maxlimit],200);
        $txnVia = DB::table('settings')->where('name', 'txnvia')->first()->value;
        if($txnVia != 'pin')
         {
            $otp = rand(100000,999999);
            $sms_api = DB::table('settings')->where('name','sms_api')->first()->value;
            $senderid = "ECZSPL";
            $message = "Welcome To B2B Software Dear " . $user->name . " Your OTP For Amount " . $amount . " Is " . $otp . "	";
            $link = "https://india1sms.com/api/smsg/sendsms?APIKey=".urlencode($sms_api)."&senderid=".urlencode($senderid)."&number=".urlencode($user->phone)."&message=".urlencode($message)."";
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
            'otp' => $otp,
            'mobile' => $mobile,
            'bid' => $bid,
            'mode' => $mode,
            );
        session()->put('txndata',$data);
        if($txnVia != 'pin')
        return response()->json(['status'=>'SUCCESS','view'=>view('transaction.otpNew')->render(),'message'=>'OTP send to your register mobile number']);
        else
        return response()->json(['status'=>'SUCCESS','view'=>view('transaction.pinview')->render(),'message'=>'Enter your PIN']);
    }
    public function transaction(Request $res)
    {
        $otp = $res->otp;
        $txnData = session('txndata');
        if($txnData['otp'] != $otp)
        return response()->json(['status'=>'INFO','message'=>'Invalid OTP']);
        $uid = session('uid');
          $user = User::find($uid);
        $check = $this->checkservice('payout',$uid);
        if($check->status == 'ERROR')
        return $check;
        $amount = $txnData['amount'];
        $bid = $txnData['bid'];
        $mode = $txnData['mode'];
        $mobile = $txnData['mobile'];
        $wallet = $this->checkwallet($uid);
        if($wallet < $amount)
        return response()->json(['status'=>'ERROR','message'=>'Insufficient fund in your wallet please recharge your wallet!!']);
        
        $user = DB::table('users')->where('id',$uid)->first();
        
        $table = $mode == 'IMPS'?'payoutchargeimps':'payoutchargeneft';
        $charge = $this->checkcharge($amount,$table,$user->package);
        if($charge != true)
        return response()->json(['status'=>'ERROR','message'=>'Charges are not set for you please contact to admin!']);
        
        $gst = DB::table('settings')->where('name','gst')->first()->value;
        if($gst > 0){
        $charge = ($charge * $gst ) / 100 + $charge;
        }
        
        if($wallet < $charge+$amount)
        return response()->json(['status'=>'ERROR','message'=>'Insufficient fund in your wallet. You need '.$charge+$amount.' to do this transaction']);
        $accountDetails = DB::table('payoutaccount')->where('id',$bid)->count();
        if($accountDetails != 1)
        return response()->json(['status'=>'ERROR','data'=>['message'=>['Accounts details are incorrect!!']]]);
        $accountDetails = DB::table('payoutaccount')->where('id',$bid)->first();
        $account = $accountDetails->account;
        $ifsc = $accountDetails->ifsc;
        $name = $accountDetails->name;
        
        #Before transaction do entry
        $tempTxnid = 'PYOT'.rand(1000000000,9999999999);
        $insdata = array(
                'uid' => $uid,
                'txnid' => $tempTxnid,
                'account' => $account,
                'ifsc' => $ifsc,
                'bname' => $name,
                'amount' =>$amount,
                'status' => 'PENDING',
                'message' => 'NA',
                'response' => 'NA',
                'rrn' => 'NA',
                'mode' => $mode,
                );
            $this->insertdata('payouttxn',$insdata);
            $this->debitEntry(session('uid'),'Payout',$tempTxnid,$amount);
            $this->debitEntry(session('uid'),'Payout-charge',$tempTxnid,$charge);
        
    
        $api_key = DB::table('settings')->where('name','api_key')->first()->value;
        $api_secret = DB::table('settings')->where('name','api_secret')->first()->value;
        
            $sendingData = array(
                "account_no" => $account,
                "ifsc" => $ifsc,
                "name" => $name,
                "mode" => $mode,
                "amount" => $amount,
                "txnid" => $tempTxnid
                );
    
        $url = "https://neelpe.co.in/api/service/v1/payout/do";
        $callbackUrl = env('APP_URL').'/api/payout-callback';
        $headers = ['key: ' . $api_key,'secret: ' . $api_secret, 'callback-url'=>$callbackUrl];
        $response = $this->callApiwithHeader($url,'POST',$sendingData,$headers);
      /*  return $response;*/
        DB::table('test')->insert(['data' => $response]);
        $response = json_decode($response,true);
        
        $status =  $response['status'];
        if($status=="SUCCESS" || $status=="success" || $status=="PENDING" || $status=="IN_PROCESS" || $status == "accepted" || $status == "ACCEPTED")
        {
            $insdata = array(
                'uid' => session('uid'),
                'txnid' => $response['txnid'],
                'account' => $response['account']??$account,
                'ifsc' => $response['ifsc']??$account,
                'bname' => $response['name']??$name,
                'amount' =>$response['amount'],
                'status' => $status,
                'message' => $response['msg'],
                'response' => json_encode($response),
                'rrn' => $response['rrn'],
                'mode' => $response['mode'],
                );
            $this->updateData('payouttxn','txnid',$tempTxnid,$insdata);
            $this->updateData('wallet','txnid',$tempTxnid,['txnid'=>$response['txnid']]);
            $this->distributeCommission($uid,'PYT-Commission',$table,$amount,$response['txnid']);
            #check for existance account
            $data = array(
                'date' => Carbon::now()->format('Y-m-d H:i:s'),
                'name' => $name,
                'txnid' => $response['txnid'],
                'account' => $account,
                'ifsc' => $ifsc,
                'status' => $status,
                'item1' => 'Payout',
                'item2' => 'Payout Charge',
                'amount1' => $amount,
                'amount2' => $charge,
                'total' => $amount+$charge,
                 'user_name' => $userName,  // Adding user's name
               'user_phone' => $userPhone, // Adding user's phone
                
                'support' => DB::table('settings')->where('name','cemail')->first()->value,
                'mode' => $response['mode']
                );
            return response()->json(['status'=>'SUCCESS','view'=>view('receipt.payout',$data)->render(),'closing'=>$wallet - $amount+$charge],200);
        }
        else
        {
            $txnid = isset($response['txnid']) ? $response['txnid'] : $tempTxnid;
            $insdata = array(
                'uid' => session('uid'),
                'txnid' => $txnid,
                'account' => $account,
                'ifsc' => $ifsc,
                'bname' => $name,
                'amount' =>$amount,
                'status' => $status,
                'message' => $response['msg'],
                'response' => json_encode($response),
                'rrn' => isset($response['rrn']) ? $response['rrn'] : "NA",
                'mode' => isset($response['mode']) ? $response['mode'] : "NA"
                );
            // $this->insertdata('payouttxn',$insdata);
            $this->updateData('payouttxn','txnid',$tempTxnid,$insdata);
            $this->updateData('wallet','txnid',$tempTxnid,['txnid'=>$txnid]);
            $this->creditEntry($uid,'PAYOUT-REFUND',$txnid,$amount+$charge);
            return response()->json(['status'=>'ERROR','message'=>$response['msg']]);
        }
    }
    


  public function MtbaccountVerify(Request $res)
{
    // Validate request input
    $validator = Validator::make($res->all(), [
        'account' => 'required|numeric',
        'ifsc' => 'required|string',
    ]);

    if ($validator->fails()) {
        return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first()], 200);
    }

    $uid = session('uid');
    
    $check = $this->checkservice('mtb', $uid);
if ($check->status == 'ERROR') {
    return response()->json(['status' => 'INFO', 'message' => $check->message]);
}

    
    $user = User::find($uid);
    $username = $user->username ?? '';
    $wallet = $this->checkwallet($uid);

    // Check charges
    $record = DB::table('mtbAverify')->where('user_id', $uid)->first();
    if (!$record) {
        return response()->json(['status' => 'ERROR', 'message' => 'Charges not set, please contact admin.'], 200);
    }

    $charge = $record->charges;
    if ($wallet < $charge) {
        return response()->json(['status' => 'ERROR', 'message' => 'Insufficient funds in your wallet. Please recharge your wallet!'], 200);
    }

    $account = $res->account;
    $ifsc = $res->ifsc;
    $refid = strtoupper(uniqid('REF', true));

    // API Call
    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://neelpe.co.in/api/service/v1/bank/accountVerify',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => array(
            'account' => $account,
            'ifsc' => $ifsc
        ),
        CURLOPT_HTTPHEADER => array(
            'ApiKey: c4a1920cd4842cccb77caed87f08473589a3339a6e315e4b67cdea924c1e7305',
            'SecretKey: 792646320baa5a59d75b5a07f8944a00e4e11e2b16bea1840cf9b00446b491941bc67130594f63e566988e0226968d2a',
            'UserId: 606081243'
        ),
    ));

    $response = curl_exec($curl);
    curl_close($curl);

    Log::info('API Raw Response: ' . $response);

    // Decode API response
    $decoded = json_decode($response, true);
    if (!is_array($decoded)) {
        Log::error('API Decoding Failed', ['response' => $response]);
        return response()->json(['status' => 'ERROR', 'message' => 'Invalid API response format'], 422);
    }

    Log::info('API Decoded Response:', $decoded);

if (isset($decoded['status']) && ($decoded['status'] === true || $decoded['status'] === "true")) {
    $c_name = $decoded['data']['c_name'] ?? null; // get c_name from API response

    DB::table('mtb_acc_v')->insert([
        'account' => $account,
        'ifsc' => $ifsc,
        'uid' => $uid,
        'charge' => $charge,
        'fetch_acc' => 1,
        'name' => $c_name, 
        'date' => now(),
    ]);

    $this->debitEntry($uid, 'MTB-ACC-VERIFY', $refid, $charge);

    return response()->json([
        'status' => 'SUCCESS',
        'message' => $decoded['message'] ?? 'Success',
        'c_name' => $c_name,
        'transaction_ref' => $decoded['data']['txnrefno'] ?? null,
        'network_txn_ref' => $decoded['data']['nwtxnrefid'] ?? null,
        'response_code' => $decoded['data']['nwrespcode'] ?? null,
    ], 200);


    } else {
        return response()->json([
            'status' => 'ERROR',
            'message' => $decoded['message'] ?? 'Something went wrong!',
        ], 422);
    }
}

	public function advaccountVerify(Request $res)
		{
			// Validate request input
			$validator = Validator::make($res->all(), [
				'account' => 'required|numeric',
				'ifsc' => 'required|string',
			]);
		
			if ($validator->fails()) {
				return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first()], 200);
			}
		
			$uid = session('uid');
			
			$check = $this->checkservice('mtb', $uid);
		if ($check->status == 'ERROR') {
			return response()->json(['status' => 'INFO', 'message' => $check->message]);
		}
		
			
			$user = User::find($uid);
			$username = $user->username ?? '';
			$wallet = $this->checkwallet($uid);
		
			// Check charges
			$record = DB::table('mtbAverify')->where('user_id', $uid)->first();
			if (!$record) {
				return response()->json(['status' => 'ERROR', 'message' => 'Charges not set, please contact admin.'], 200);
			}
		
			$charge = $record->charges;
			if ($wallet < $charge) {
				return response()->json(['status' => 'ERROR', 'message' => 'Insufficient funds in your wallet. Please recharge your wallet!'], 200);
			}
		
			$account = $res->account;
			$ifsc = $res->ifsc;
			$refid = strtoupper(uniqid('REF', true));
		
			// API Call
			$curl = curl_init();
			curl_setopt_array($curl, array(
				CURLOPT_URL => 'https://neelpe.co.in/api/service/v1/bank/accountVerify',
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_ENCODING => '',
				CURLOPT_MAXREDIRS => 10,
				CURLOPT_TIMEOUT => 0,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				CURLOPT_CUSTOMREQUEST => 'POST',
				CURLOPT_POSTFIELDS => array(
					'account' => $account,
					'ifsc' => $ifsc
				),
				CURLOPT_HTTPHEADER => array(
					'ApiKey: c4a1920cd4842cccb77caed87f08473589a3339a6e315e4b67cdea924c1e7305',
					'SecretKey: 792646320baa5a59d75b5a07f8944a00e4e11e2b16bea1840cf9b00446b491941bc67130594f63e566988e0226968d2a',
					'UserId: 606081243'
				),
			));
		
			$response = curl_exec($curl);
			curl_close($curl);
		
			Log::info('API Raw Response: ' . $response);
		
			// Decode API response
			$decoded = json_decode($response, true);
			if (!is_array($decoded)) {
				Log::error('API Decoding Failed', ['response' => $response]);
				return response()->json(['status' => 'ERROR', 'message' => 'Invalid API response format'], 422);
			}
		
			Log::info('API Decoded Response:', $decoded);
		
		if (isset($decoded['status']) && ($decoded['status'] === true || $decoded['status'] === "true")) {
			$c_name = $decoded['data']['c_name'] ?? null; // get c_name from API response
		
			DB::table('mtb_acc_v')->insert([
				'account' => $account,
				'ifsc' => $ifsc,
				'uid' => $uid,
				'charge' => $charge,
				'fetch_acc' => 1,
				'name' => $c_name, 
				'date' => now(),
			]);
		
			$this->debitEntry($uid, 'ADV-ACC-VERIFY', $refid, $charge);
			
			 
			
			
			
			
			
			
		
			return response()->json([
				'status' => 'SUCCESS',
				'message' => $decoded['message'] ?? 'Success',
				'name' => $c_name,
				'transaction_ref' => $decoded['data']['txnrefno'] ?? null,
				'network_txn_ref' => $decoded['data']['nwtxnrefid'] ?? null,
				'response_code' => $decoded['data']['nwrespcode'] ?? null,
			], 200);
		
		
			} else {
				return response()->json([
					'status' => 'ERROR',
					'message' => $decoded['message'] ?? 'Something went wrong!',
				], 422);
			}
		}

public function advaccountVerifyexpress(Request $res)
		{
			// Validate request input
			$validator = Validator::make($res->all(), [
				'account' => 'required|numeric',
				'ifsc' => 'required|string',
			]);
		
			if ($validator->fails()) {
				return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first()], 200);
			}
		
			$uid = session('uid');
			
			$check = $this->checkservice('adv_xpress', $uid);
		if ($check->status == 'ERROR') {
			return response()->json(['status' => 'INFO', 'message' => $check->message]);
		}
		
			
			$user = User::find($uid);
			$username = $user->username ?? '';
			$wallet = $this->checkwallet($uid);
		
			// Check charges
			$record = DB::table('advmtbAverify')->where('user_id', $uid)->first();
			if (!$record) {
				return response()->json(['status' => 'ERROR', 'message' => 'Charges not set, please contact admin.'], 200);
			}
		
			$charge = $record->charges;
			if ($wallet < $charge) {
				return response()->json(['status' => 'ERROR', 'message' => 'Insufficient funds in your wallet. Please recharge your wallet!'], 200);
			}
		
			$account = $res->account;
			$ifsc = $res->ifsc;
			$refid = strtoupper(uniqid('REF', true));
		
			// API Call
			$curl = curl_init();
			curl_setopt_array($curl, array(
				CURLOPT_URL => 'https://neelpe.co.in/api/service/v1/bank/accountVerify',
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_ENCODING => '',
				CURLOPT_MAXREDIRS => 10,
				CURLOPT_TIMEOUT => 0,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				CURLOPT_CUSTOMREQUEST => 'POST',
				CURLOPT_POSTFIELDS => array(
					'account' => $account,
					'ifsc' => $ifsc
				),
				CURLOPT_HTTPHEADER => array(
					'ApiKey: c4a1920cd4842cccb77caed87f08473589a3339a6e315e4b67cdea924c1e7305',
					'SecretKey: 792646320baa5a59d75b5a07f8944a00e4e11e2b16bea1840cf9b00446b491941bc67130594f63e566988e0226968d2a',
					'UserId: 606081243'
				),
			));
		
			$response = curl_exec($curl);
			curl_close($curl);
		
			Log::info('API Raw Response: ' . $response);
		
			// Decode API response
			$decoded = json_decode($response, true);
			if (!is_array($decoded)) {
				Log::error('API Decoding Failed', ['response' => $response]);
				return response()->json(['status' => 'ERROR', 'message' => 'Invalid API response format'], 422);
			}
		
			Log::info('API Decoded Response:', $decoded);
		
		if (isset($decoded['status']) && ($decoded['status'] === true || $decoded['status'] === "true")) {
			$c_name = $decoded['data']['c_name'] ?? null; // get c_name from API response
		
			DB::table('mtb_acc_v')->insert([
				'account' => $account,
				'ifsc' => $ifsc,
				'uid' => $uid,
				'charge' => $charge,
				'fetch_acc' => 1,
				'name' => $c_name, 
				'date' => now(),
			]);
		
			$this->debitEntry($uid, 'ADV-ACC-VERIFY', $refid, $charge);
			
			 
			
			
			
			
			
			
		
			return response()->json([
				'status' => 'SUCCESS',
				'message' => $decoded['message'] ?? 'Success',
				'name' => $c_name,
				'transaction_ref' => $decoded['data']['txnrefno'] ?? null,
				'network_txn_ref' => $decoded['data']['nwtxnrefid'] ?? null,
				'response_code' => $decoded['data']['nwrespcode'] ?? null,
			], 200);
		
		
			} else {
				return response()->json([
					'status' => 'ERROR',
					'message' => $decoded['message'] ?? 'Something went wrong!',
				], 422);
			}
		}

    
}
