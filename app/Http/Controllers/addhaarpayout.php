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
use Illuminate\Support\Facades\Log;
 
class addhaarpayout extends Controller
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
                $settings = DB::table('settings')->whereIn('name', ['title', 'logo'])->pluck('value', 'name');
            
                $title = $settings['title'] ?? 'Default Title';
                $logo  = $settings['logo'] ?? 'default-logo.png';
                $bankList = DB::table('dmtbanklist')->orderBy('bname', 'asc')->get();
                $uid = session('uid');
                $userData = DB::table('users')->where('id', $uid)->first();
                $data = [
                    'title'             => $title,
                    'logo'              => $logo,
                    'bankList'          => $bankList,
                    'aepswalletBalance' => $userData->aepsWallet ?? 0
                ];
            
                return view('xpayout.index', $data);
            }

      function aadhaarcheck(Request $reeq){
        
        $validator = Validator::make($reeq->all(), [
          'aadhaarno'=> 'required|numeric',
        ]);
              if ($validator->fails()) {
                  return response()->json(['status'=>'ERROR','message' => $validator->errors()->first()], 200);
              }
  
          $mobilee=session('phone');
          $aadhaarno=$reeq->aadhaarno;
          $aadhaarData = DB::table('kycAaadhaar_details')->where('aadhaar', $aadhaarno)->exists();
           if ($aadhaarData) {
                  return response()->json(['status' => 'error','message' => 'Aadhaar Kyc already registered.','m' => session('phone')], 400);
      }else{
          return response()->json(['status' => 'error','message' => 'Aadhaar not registered.',], 400);
      }
    }
      function kycxpressotp(Request $mob) {
        $uid = session('uid');
        
        $check = $this->checkservice('kyc_xpress', $uid);
        if ($check->status == 'ERROR') {
            return response()->json(['status' => 'INFO', 'message' => $check->message]);
        }

        
        $phoneNumber = $mob->input('phone');
        
        $mobileExists = DB::table('kyc_mobile_otp')->where('mobile', $phoneNumber)->exists();
        $mob_aadhaar_Exists = DB::table('kyc_mobile_otp')
            ->join('kycAaadhaar_details', 'kyc_mobile_otp.mobile', '=', 'kycAaadhaar_details.mobile')
            ->where('kyc_mobile_otp.mobile', $phoneNumber)->exists();

        if ($mob_aadhaar_Exists) {
            session()->put('phone', $phoneNumber);return response()->json(['status' => 'error','message' => 'Kyc is already registered.','mdata' => $phoneNumber
                    ], 400);

         }
        
        if ($mobileExists) {
            session()->put('phone', $phoneNumber);
                    return response()->json(['status' => 'error','message' => 'Mobile number is already registered.','vdata' => $phoneNumber], 400); 
                }else {
        
                        $otp = mt_rand(100000, 999999);
                        $message = "Dear Customer, Your One Time Verification Code is ".$otp." Neelam Enterprises. Thanks";  
                       
                        if (empty($phoneNumber) || empty($message)) {
                            return response()->json(['error' => 'Phone number and message are required.'], 400);
                        }
                        
                        $encodedMessage = urlencode($message);
                        $url = 'https://neelpe.co.in/api/service/v1/index.php/sms/urlsms?sender=NEELPY&numbers=' . $phoneNumber . '&messagetype=TXT&message=' . $encodedMessage . '&response=Y&apikey=b33d98-e5a9a6-38deec-8563fd-ce14bb&dlttempid=1207169055817906249&dltentityid=1201168736780473092';
                    
                        $curl = curl_init();
                    
                        curl_setopt_array($curl, array(
                            CURLOPT_URL => $url,
                            CURLOPT_RETURNTRANSFER => true,
                            CURLOPT_ENCODING => '',
                            CURLOPT_MAXREDIRS => 10,
                            CURLOPT_TIMEOUT => 0,
                            CURLOPT_FOLLOWLOCATION => true,
                            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                            CURLOPT_CUSTOMREQUEST => 'GET',
                            CURLOPT_HTTPHEADER => array(
                                'Cookie: PHPSESSID=5ti40sttsog267fjnm2q3lnq6n' 
                            ),
                        ));
                        
                        $response = curl_exec($curl);
                        curl_close($curl);
                       $response=json_decode($response,true);
                        
                       
                        if($response['status']=="success"){
                            session()->put('phone', $phoneNumber);
                            session()->put('otp', $otp);
                              return response()->json(['status' => 'success', 'message' => 'OTP Successfully Sent on This Mobile No'.$phoneNumber]);
                        }else{
                           return response()->json(['status' => 'error', 'message' => 'Please enter your PIN.']);
                        }
                    }   
            }
          function kycxpressverify(Request $otp) {
                $uid = session('uid');
                $enteredOtp = $otp->input('otp');
                $enteredMob = $otp->input('phone');
                
                $storedPhoneNumber = session('phone');
                $storedOtp = 112233; //session('otp')
                $otpkyc = 112233;
                
                                   /* if (!$storedPhoneNumber || !$otpkyc) {
                                        return response()->json(['status' => 'error','message' => 'Session expired or OTP not generated.'], 400);
                                    }*/
                            // && $enteredMob==$storedPhoneNumber
                    if ($enteredOtp == $otpkyc) {
        
                            $insertdata = array(
                                    'uid' => $uid,
                                    'mobile'=>$enteredMob,
                                    'otp'=>$otpkyc
                                    );
                                 $inserted = DB::table('kyc_mobile_otp')->insert($insertdata);
                                                    
                        if ($inserted) {
                             return response()->json(['status' => 'success','message' => 'OTP verified successfully.','phone'=> $storedPhoneNumber], 200); 
                                } else {
                                    
                                    return response()->json([
                                        'status' => 'error',
                                        'message' => 'Mobile No Already Verify'
                                    ], 500); 
                                }
                    } else {
                        return response()->json(['status' => 'error','message' => 'Invalid OTP. Please try again.'], 400);
                    }
                        }
      function aadhaarOOTP(Request $aadhaar)  {   
             $uid = session('uid');
               $check = $this->checkservice('kyc_xpress', $uid);
                if ($check->status == 'ERROR') {
                    return response()->json(['status' => 'INFO', 'message' => $check->message]);
                }

             $userData = DB::table('users')->where('id',$uid)->first();
             
             $validator = Validator::make($aadhaar->all(), [
                    'aadhaarno'=> 'required|numeric',
                    
                ]);
                if ($validator->fails()) {
                    return response()->json(['status'=>'ERROR','message' => $validator->errors()->first()], 200);
                }
                 $aadhaarno=$aadhaar->aadhaarno;
                $aadhaarData = DB::table('kycAaadhaar_details')
                                ->where('aadhaar', $aadhaarno)
                                ->exists();
                
                if ($aadhaarData) {
                            return response()->json([
                                'status' => 'error',
                                'message' => 'Aadhaar Kyc Already Registered.',
                                'mdata' => session('phone')
                            ], 400);
                            
                }else{
                    
                     $otpdata=$this->callAadhaarOTP($aadhaarno);
                    $repAdata=json_decode($otpdata,true);
                   if($repAdata["status"] === false || $repAdata["status"] === "false"){
                       return response()->json(['status' => 'error','message' => 'Aadhaar Server Down. Please try again.'.$otpdata], 400);
                    }else{
                         session(['client_id' => $repAdata['data']['client_id']]);
                          $insertdata = array(
                        'user_id' => $userData->username,
                        'aadhaarNo'=>$aadhaarno,
                        'client_id' => session('client_id'),
                        'before_data' =>$aadhaarno,
                        'after_data' => $otpdata,
                        'status' => "1",
                        );
                         DB::table('kycAaadhaar_OTP')->insert($insertdata); 
                            return response()->json([
                            'status' => 'success',
                            'message' => 'OTP Sent Aadhaar Registered Mobile No.',
                        ]);
                    }
            
                }
                
        }
/*      function aadhaarVerifyOtp(Request $Adata){
    
    $uid = session('uid');
    
    $userWallet = DB::table('users')->where('id',$uid)->select('wallet','aadhaarkyc_price')->first();
    
    if($userWallet->wallet>=$userWallet->aadhaarkyc_price){
       
       $validator = Validator::make($Adata->all(), [
            'aotp'=> 'required|numeric',
            'client_id'=>session('client_id'),
            
        ]);
        if ($validator->fails()) {
            return response()->json(['status'=>'ERROR','message' => $validator->errors()->first()], 200);
        }else{
            
            $Aotp=$Adata->aotp;
            $client_id=session('client_id');
            $mobile=session('phone');
            $otpdata=$this->callAadhaarOTPVerify($Aotp,$client_id);
             $aadhaarNo = DB::table('kycAaadhaar_OTP')
             ->where('client_id', $client_id)
             ->pluck('aadhaarNo') 
             ->first();
             
             $data = json_decode($otpdata, true);
               
               $insertData = [
              'uid' => $uid,
              'ref_id' => $data['reference_id'],
              'client_id' => $data["data"]["client_id"],  
              'aadhaar' => $aadhaarNo,
              'mobile' => $mobile,
              'aadhaar_number' => $data["data"]["aadhaar_number"],
              'full_name' => $data["data"]["full_name"],
              'dob' => $data["data"]["dob"],
              'gender' => $data["data"]["gender"],
              'country' => $data["data"]["address"]["country"],
              'dist' => $data["data"]["address"]["dist"],
              'state' => $data["data"]["address"]["state"],
              'po' => $data["data"]["address"]["po"],
              'loc' => $data["data"]["address"]["loc"],
              'vtc' => $data["data"]["address"]["vtc"],
              'subdist' => $data["data"]["address"]["subdist"],
              'street' => $data["data"]["address"]["street"],
              'house' => $data["data"]["address"]["house"],
              'landmark' => $data["data"]["address"]["landmark"],
              'zip' => $data["data"]["zip"],
              'raw_xml' => $data["data"]["raw_xml"],
              'zip_data' => $data["data"]["zip_data"],
              'care_of' => $data["data"]["care_of"],
              'share_code' => $data["data"]["share_code"],
              'mobile_verified' => ($data["data"]["mobile_verified"] ? 'True' : 'False'), 
              'face_status' => ($data["data"]["face_status"] ? 'True' : 'False'),  
              'face_score' => $data["data"]["face_score"],  
              'profile_image' => $data["data"]["profile_image"],
              'aadhaarPDF'=>($data["data"]["aadhaar_pdf"] ? $data["data"]["aadhaar_pdf"] : 'Not Available'),
             
          ];
                DB::table('kycAaadhaar_details')->insert($insertData);
                $this->debitEntry($uid,'AadhaarKyc-Charges',$client_id,$userWallet->aadhaarkyc_price);
                
            if($otpdata==null){
                session()->forget(['phone', 'otp', 'client_id']);
               return response()->json(['status' => 'error','message' => 'Aadhaar Server Down. Please try again.'], 400);
                
            }else{
                
                    return response()->json([
                    'status' => 'success',
                    'message' => 'Aadhaar Verification Successfully.',
                    'mob' => session('phone')
                ]);
            }
             
              
           }
            
        
    }else{
        
        return response()->json(['status' => 'error','message' => 'Insufficient Funds in Your Wallet. Please Refill Before Your Wallet.'], 400);
        
        
    }
    
            
        
}
*/   

public function aadhaarVerifyOtp(Request $Adata)
{
    $uid = session('uid');

    $userWallet = DB::table('users')->where('id', $uid)->select('wallet', 'aadhaarkyc_price')->first();

    if ($userWallet->wallet >= $userWallet->aadhaarkyc_price) {

        $validator = Validator::make($Adata->all(), [
            'aotp' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first()], 200);
        } else {

            $Aotp = $Adata->aotp;
            $client_id = session('client_id');
            $mobile = session('phone');

            $otpdata = $this->callAadhaarOTPVerify($Aotp, $client_id);
            $data = json_decode($otpdata, true);

            $aadhaarNo = DB::table('kycAaadhaar_OTP')
                ->where('client_id', $client_id)
                ->pluck('aadhaarNo')
                ->first();

            if ($data && isset($data['status']) && $data['status'] === true) {

                $insertData = [
                    'uid' => $uid,
                    'ref_id' => $data['reference_id'] ?? null,
                    'client_id' => $data["data"]["client_id"] ?? null,
                    'aadhaar' => $aadhaarNo,
                    'mobile' => $mobile,
                    'aadhaar_number' => $data["data"]["aadhaar_number"] ?? null,
                    'full_name' => $data["data"]["full_name"] ?? null,
                    'dob' => $data["data"]["dob"] ?? null,
                    'gender' => $data["data"]["gender"] ?? null,
                    'country' => $data["data"]["address"]["country"] ?? null,
                    'dist' => $data["data"]["address"]["dist"] ?? null,
                    'state' => $data["data"]["address"]["state"] ?? null,
                    'po' => $data["data"]["address"]["po"] ?? null,
                    'loc' => $data["data"]["address"]["loc"] ?? null,
                    'vtc' => $data["data"]["address"]["vtc"] ?? null,
                    'subdist' => $data["data"]["address"]["subdist"] ?? null,
                    'street' => $data["data"]["address"]["street"] ?? null,
                    'house' => $data["data"]["address"]["house"] ?? null,
                    'landmark' => $data["data"]["address"]["landmark"] ?? null,
                    'zip' => $data["data"]["zip"] ?? null,
                    'raw_xml' => $data["data"]["raw_xml"] ?? null,
                    'zip_data' => $data["data"]["zip_data"] ?? null,
                    'care_of' => $data["data"]["care_of"] ?? null,
                    'share_code' => $data["data"]["share_code"] ?? null,
                    'mobile_verified' => isset($data["data"]["mobile_verified"]) && $data["data"]["mobile_verified"] ? 'True' : 'False',
                    'face_status' => isset($data["data"]["face_status"]) && $data["data"]["face_status"] ? 'True' : 'False',
                    'face_score' => $data["data"]["face_score"] ?? null,
                    'profile_image' => $data["data"]["profile_image"] ?? null,
                    'aadhaarPDF' => $data["data"]["aadhaar_pdf"] ?? 'Not Available',
                ];

                DB::table('kycAaadhaar_details')->insert($insertData);

                $this->debitEntry($uid, 'AadhaarKyc-Charges', $client_id, $userWallet->aadhaarkyc_price);

                return response()->json([
                    'status' => 'success',
                    'message' => 'Aadhaar Verification Successfully.',
                    'mob' => $mobile
                ]);
            } else {
                // If server returns error or invalid OTP
                $errorMessage = 'Aadhaar Server Down. Please try again.';

                session()->forget(['phone', 'otp', 'client_id']);

                return response()->json([
                    'status' => 'error',
                    'message' => $errorMessage
                ], 400);
            }
        }
    } else {
        return response()->json([
            'status' => 'error',
            'message' => 'Insufficient Funds in Your Wallet. Please Refill Before Your Wallet.'
        ], 400);
    }
}



public function addAccount(Request $request){
        $uid = session('uid');
          $check = $this->checkservice('kyc_xpress', $uid);
        if ($check->status == 'ERROR') {
            return response()->json(['status' => 'INFO', 'message' => $check->message]);
        }

        $userData = DB::table('users')->where('id',$uid)->first();
        $validatedData = $request->validate([
            'mobile' => 'required|max:10',
            'bank' => 'required',
            'ifsc' => 'required',
            'account' => 'required',
            'acc_name' => 'required',
            'actype' => 'required',
            'vryf'  => 'required'
        ]);

       
        $insertData = [
            'mobile_no' => $request->mobile,
            'bank_name'=> $request->bank,
            'ifsc' => $request->ifsc,
            'acc_no' => $request->account,
            'acc_name' => $request->acc_name,
            'acc_type' => $request->actype,
            'acc_vrfy' => $request->vryf,
            'email_id' => $userData->email,
            'name' => $userData->name,
            'user_id' =>$userData->username
            ];
      
        DB::table('spayout_account_details')->insert($insertData);

         return response()->json([
                                'status' => 'success',
                                'message' => 'Account added successfully.'
                            ], 200);
        
    }
    
        public function xaddaccount($m)
            {
                $m=base64_decode($m);
        
                $uid = session('uid');
                  $check = $this->checkservice('kyc_xpress', $uid);
        if ($check->status == 'ERROR') {
            return response()->json(['status' => 'INFO', 'message' => $check->message]);
        }

                if($m==null){
                    
                    return redirect()->to('/');
                }
                
                $userdetails = DB::table('users')->where('id', session('uid'))->first();
                if (!$userdetails) {
                    return redirect('/')->withErrors(['msg' => 'User not found.']);
                }
            
                $title = DB::table('settings')->where('name', 'title')->first()->value ?? 'Default Title';
                $logo = DB::table('settings')->where('name', 'logo')->first()->value ?? 'Default Logo';
                $global = DB::table('global_ifsc_list')->select('name', 'ifscGlobal')->get();
        
                                    
                        $subquery = DB::table('mtb_acc_v')
                            ->select('account', DB::raw('MAX(fetch_acc) as fetch_acc'))
                            ->groupBy('account');
                        
                        $spayaddaccount = DB::table('spayout_account_details as s')
                            ->leftJoinSub($subquery, 'k', function ($join) {
                                $join->on('s.acc_no', '=', 'k.account');
                            })
                            ->where('s.mobile_no', $m)
                            ->where('s.delete_at', '0')
                            ->orderBy('s.id', 'desc')
                            ->select('s.*', 'k.fetch_acc')
                            ->get();

                                    
                $aadhardata = DB::table('kycAaadhaar_details')
                            ->where('mobile', $m)
                            ->first();
              $xpaylimit = DB::table('spayout_set_limit')->where('user_id', $userdetails->username)->first();
                // $xpaylimit = DB::table('spayout_set_limit')
                //     ->where('user_id', $userdetails->username)
                //     ->value('user_limit') ?? 25000;
                 $startOfMonth = Carbon::now()->startOfMonth()->toDateString();

                            $ulimit = DB::table('payout_txn_report')
                                ->select('mobileNo', DB::raw('SUM(txnAmount) as total_txn_amount'))
                                ->where('user_id', $userdetails->username)
                                ->where('mobileNo', $m)
                                ->where('txnStatus', 'SUCCESS')
                                ->whereDate('txn_date', '>=', $startOfMonth) 
                                ->groupBy('mobileNo')
                                ->first();
                                            
                             
                                $data = [
                                    'title' => $title,
                                    'logo' => $logo,
                                    'global' => $global,
                                    'spayaddaccount' => $spayaddaccount,
                                    'userDetails' => $userdetails,
                                    'mobile_nno' => $m,
                                    'aadhaar'=>$aadhardata,
                                    'limit' =>$xpaylimit,
                                    'uselimit' =>$ulimit
                                ];
                                return view("xpayout/details", $data);
                            }
    
         public function getaccount(Request $reqid)
        {
                
                $paccount = DB::table('spayout_account_details')->where('id', $reqid->account_id)->limit(1)->get();
    
                            if ($paccount->isEmpty()) {
                                // If no record is found
                                return response()->json([
                                    'status' => 'error',
                                    'message' => 'Account not found.',
                                ], 404);
                            } else {
                                // If a record is found
                                return response()->json([
                                    'status' => 'success',
                                    'message' => 'Successfully retrieved account details.',
                                    'pdata' => $paccount
                                ], 200);
                            }
    
               
            
        }

       public function deleteAccount($accountId)
        {
            if(null !==(session()->get('uid'))){
                 $userdetails = DB::table('users')->where('id',session('uid'))->first();
                 
                 if($accountId==null)
                    {
                        return response()->json(['status' => 'ERROR', 'message' => 'Invaild Data.']);
                        
                    }else{
                        
                         $deleted = DB::table('spayout_account_details')->where('id', $accountId)->where('user_id', $userdetails->username)->delete();
                
                            // Check if any rows were deleted
                            if ($deleted) {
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
                    "org_name" => "Paydotin",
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

         public function Payoutwithoutbene2(Request $Paytxn){
                
                   if(null !==(session()->get('uid'))){
                        $userdetails = DB::table('users')->where('id',session('uid'))->first();
                    
                        //  if ($Paytxn->pin !== $userdetails->pin) {
                        //     return response()->json(['status' => 'ERROR', 'message' => 'Please enter the correct pin.'], 200);
                        //   }
                        
                        $title = DB::table('settings')->where('name', 'title')->first()->value;
                        $logo = DB::table('settings')->where('name', 'logo')->first()->value;
                        $global = DB::table('global_ifsc_list')->select('name','ifscGlobal')->get();
                       
                        $userName=$userdetails->username;
                        $spayaddaccount= DB::table('spayout_account_details')->where('mobile_no',$Paytxn->mobile)->limit(1)->get();
                                   
                         $xpaylimit=DB::table('spayout_set_limit')->where('user_id', $userName)->first();
                                                
                                              $startOfMonth = Carbon::now()->startOfMonth()->toDateString();

                                       $xpayoutsum = DB::table('payout_txn_report')
                                                ->select('mobileNo', DB::raw('SUM(txnAmount) as total_txn_amount'))
                                                ->where('user_id', $userdetails->username)
                                                ->where('mobileNo', $Paytxn->mobile)
                                                ->where('txnStatus', 'SUCCESS')
                                                 ->whereDate('txn_date', '>=', $startOfMonth) 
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
                                                                                            "emailId"=>"Info.Paydotin@Gmail.com",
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
   
/*         public function movetobankyc(Request $beq) {
    $uid = session('uid');
    
    $validatedData = $beq->validate([
        'beneficiaryName' => 'required|string',
        'beneficiaryAccountNumber' => 'required|numeric',
        'beneficiaryIfscCode' => 'required|regex:/^[A-Z]{4}0[A-Z0-9]{6}$/',
        'paymentMode' => 'required|in:IMPS,NEFT',
        'amount' => 'required|numeric|min:1',
        'pmobile' => 'required|digits:10', 
    ]);

    $amount = $beq->amount;

    $userData = DB::table('users')->where('id', $uid)->select('wallet', 'pgWallet')->first();
    
    if (!$userData) {
        return response()->json([
            'status' => 'error',
            'message' => 'User not found. Please contact admin.'
        ]);
    }
      $chargemtb = DB::table('KycPayoutCharges')
                    ->where('user_id', $uid)
                    ->where('from', '<=', $amount)
                    ->where('to', '>=', $amount)
                     ->where('status', 'active')
                    ->first();
    if (!$chargemtb) {
        return response()->json([
            'status' => 'error',
            'message' => 'Charges Not Set Please Contact Admin.'
        ]);
    }

    $charge = ($chargemtb->type == 'flat') ? $chargemtb->charges : 
              ($amount * $chargemtb->charges) / 100;
    $famout = $amount + $charge;
    if ($userData->wallet < $famout) {
        return response()->json([
            'status' => 'error',
            'message' => 'Insufficient balance in Wallet. '.$famout
        ]);
    }

    if ($userData->pgWallet <= $amount) {
        return response()->json([
            'status' => 'error',
            'message' => 'Insufficient balance in PG Wallet'
        ]);
    }

    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => 'https://neelpe.co.in/api/service/v1/token',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'client_id: 7a1X8T6I4liliDgIXDZQCWVjnNw2EGw',
            'username: 9828595961',
            'password: Raj@9414421203'
        ],
    ]);

    $response = curl_exec($curl);
    curl_close($curl);
    $data = json_decode($response, true);
    $token = $data['data']['token'] ?? null;

    if (!$token) {
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to get API token. Please try again later.'
        ]);
    }

    $ord_id = $uid . date('ymhs') . rand(10000, 99999);

    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => 'https://neelpe.co.in/api/service/v1/payment',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => [
            'callbackurl' => 'https://dhanshreepay.in/api/kyc-payr-gateway-callback',
            'orderId' => $ord_id,
            'amount' => $amount,
            'beneficiaryName' => $beq->beneficiaryName,
            'beneficiaryAccountNumber' => $beq->beneficiaryAccountNumber,
            'beneficiaryIfscCode' => $beq->beneficiaryIfscCode,
            'paymentMode' => $beq->paymentMode,
            'mobile' => $beq->pmobile,
        ],
        CURLOPT_HTTPHEADER => [
            'Content-Type: multipart/form-data',
            'client_id: 7a1X8T6I4liliDgIXDZQCWVjnNw2EGw',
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
    }

        if ($responseData['status'] != 'FAIL') { 
        $this->debitEntry($uid, 'Kyc-Wallet', $ord_id, $famout);

        $newBalance = $userData->pgWallet - $famout;
        DB::table('users')->where('id', $uid)->update(['pgWallet' => $newBalance]);

        DB::table('kycmovetobanktxn')->insert([
            'uid' => $uid,
            'txnid' => $ord_id,
            'bname' => $beq->beneficiaryName,
            'account' => $beq->beneficiaryAccountNumber,
            'ifsc' => $beq->beneficiaryIfscCode,
            'amount' => $amount,
            'status' => $responseData['status'],
            'charge' => $charge,
            'mobile' => $beq->pmobile 
        ]);

        return response()->json([
            'status' => 'SUCCESS',
            'message' => 'Transfer Successfully...'
        ]);
    }

    DB::table('kycmovetobanktxn')->insert([
        'uid' => $uid,
        'txnid' => $ord_id,
        'bname' => $beq->beneficiaryName,
        'account' => $beq->beneficiaryAccountNumber,
        'ifsc' => $beq->beneficiaryIfscCode,
        'amount' => $amount,
        'status' => $responseData['status'],
        'charge' => 0,
        'mobile' => $beq->pmobile
    ]);

    return response()->json([
        'status' => 'error',
        'message' => $responseData['message']
    ]);
}
*/


public function movetobankyc(Request $beq) {
    $uid = session('uid');
    
    $validatedData = $beq->validate([
        'beneficiaryName' => 'required|string',
        'beneficiaryAccountNumber' => 'required|numeric',
        'beneficiaryIfscCode' => 'required|regex:/^[A-Z]{4}0[A-Z0-9]{6}$/',
        'paymentMode' => 'required|in:IMPS,NEFT',
        'amount' => 'required|numeric|min:1',
        'pmobile' => 'required|digits:10', 
    ]);

    $amount = $beq->amount;

    $userData = DB::table('users')->where('id', $uid)->select('wallet', 'pgWallet')->first();
    
    if (!$userData) {
        return response()->json([
            'status' => 'error',
            'message' => 'User not found. Please contact admin.'
        ]);
    }
      $chargemtb = DB::table('KycPayoutCharges')
                    ->where('user_id', $uid)
                    ->where('from', '<=', $amount)
                    ->where('to', '>=', $amount)
                     ->where('status', 'active')
                    ->first();
    if (!$chargemtb) {
        return response()->json([
            'status' => 'error',
            'message' => 'Charges Not Set Please Contact Admin.'
        ]);
    }

    $charge = ($chargemtb->type == 'flat') ? $chargemtb->charges : 
              ($amount * $chargemtb->charges) / 100;
    $famout = $amount + $charge;
    if ($userData->wallet < $famout) {
        return response()->json([
            'status' => 'error',
            'message' => 'Insufficient balance in Wallet. '.$famout
        ]);
    }

    if ($userData->pgWallet <= $amount) {
        return response()->json([
            'status' => 'error',
            'message' => 'Insufficient balance in PG Wallet'
        ]);
    }

    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => 'https://neelpe.co.in/api/service/v1/token',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'client_id: 7a1X8T6I4liliDgIXDZQCWVjnNw2EGw',
            'username: 9828595961',
            'password: Raj@9414421203'
        ],
    ]);

    $response = curl_exec($curl);
    curl_close($curl);
    $data = json_decode($response, true);
    $token = $data['data']['token'] ?? null;

    if (!$token) {
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to get API token. Please try again later.'
        ]);
    }

    $ord_id = $uid . date('ymhs') . rand(10000, 99999);

    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => 'https://neelpe.co.in/api/service/v1/payment',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => [
            'callbackurl' => 'https://dhanshreepay.in/api/kyc-payr-gateway-callback',
            'orderId' => $ord_id,
            'amount' => $amount,
            'beneficiaryName' => $beq->beneficiaryName,
            'beneficiaryAccountNumber' => $beq->beneficiaryAccountNumber,
            'beneficiaryIfscCode' => $beq->beneficiaryIfscCode,
            'paymentMode' => $beq->paymentMode,
            'mobile' => $beq->pmobile,
        ],
        CURLOPT_HTTPHEADER => [
            'Content-Type: multipart/form-data',
            'client_id: 7a1X8T6I4liliDgIXDZQCWVjnNw2EGw',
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
    }

    if ($responseData['status'] != 'FAIL') {
        
                    $this->debitEntry($uid, 'Kyc-Wallet', $ord_id, $famout);
                    
                $this->KycwalletdistributeCommission($uid, 'Kyc-Wallet-Commission', $amount, $ord_id);
            
                    $newBalance = $userData->pgWallet - $famout;
                    DB::table('users')->where('id', $uid)->update(['pgWallet' => $newBalance]);
            
                    DB::table('kycmovetobanktxn')->insert([
                        'uid' => $uid,
                        'txnid' => $ord_id,
                        'bname' => $beq->beneficiaryName,
                        'account' => $beq->beneficiaryAccountNumber,
                        'ifsc' => $beq->beneficiaryIfscCode,
                        'amount' => $amount,
                        'status' => $responseData['status'],
                        'charge' => $charge,
                        'mobile' => $beq->pmobile
                    ]);
            
            
                    return response()->json([
                        'status' => 'SUCCESS',
                        'message' => 'Transfer Successfully...',
                    ]);
            }else{
            
                DB::table('kycmovetobanktxn')->insert([
                    'uid' => $uid,
                    'txnid' => $ord_id,
                    'bname' => $beq->beneficiaryName,
                    'account' => $beq->beneficiaryAccountNumber,
                    'ifsc' => $beq->beneficiaryIfscCode,
                    'amount' => $amount,
                    'status' => $responseData['status'],
                    'charge' => 0,
                    'mobile' => $beq->pmobile
                ]);
            
                return response()->json([
                    'status' => 'error',
                    'message' => $responseData['message']
                ]);
             }
}


          public function kycaccountVerify(Request $res)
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
    
            $this->debitEntry($uid, 'ACC-VERIFY', $refid, $charge);
    
            return response()->json([
                'status' => 'SUCCESS',
                'message' => $decoded['message'] ?? 'Success',
                'c_name' => $decoded['data']['c_name'] ?? null,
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