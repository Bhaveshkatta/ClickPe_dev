<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Mail\SendEmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Session;
use App\Models\User;

class AepsControllerNew extends Controller
{
    public function __construct()
    {
        if(session('uid') == null)
        {
            return redirect()->route('user.login');
        }
        #check for aeps kyc 
        $checkKyc = DB::table('aepskyc')->where('uid', session('uid'))->count();
        if($checkKyc != 1)
        {
            return index();
        }
    }
    
    

    

public function index()
{
    $uid = session('uid');
    $settings = DB::table('settings')->whereIn('name', ['title', 'logo'])->pluck('value', 'name');
    $data = [
        'title' => $settings['title'] ?? '',
        'logo' => $settings['logo'] ?? '',
    ];

    $userData = DB::table('users')->where('id', $uid)->first();

    // Onboarding data
    $tbdata = DB::table('aeps_onboard_manage')->where('uid', $uid)->first();
    $details = DB::table('users as u')
        ->join('kyc', 'kyc.uid', '=', 'u.id')
        ->select('kyc.*', 'u.name', 'u.phone', 'u.email')
        ->where('u.id', $uid)
        ->first();
    $states = DB::table('icicstate')->get();
    $banks = DB::table('Aeps_BankList')->get();

    if (!$tbdata || $tbdata->onb_status === 'process' || $tbdata->onb_status === '0') {
        $data['states'] = $states;
        $data['banks'] = $banks;
        $data['details'] = $details;
        $data['username'] = $userData->username ?? '';

        return view('aeps-new.kyc', [
            'data' => $data,
            'tbdata' => $tbdata,
            'username' => $userData->username ?? '',
        ]);
    }

    $client_ip = request()->ip();
    $data['merchantcode'] = $tbdata->marchentid ?? '';
    $data['adhaar'] = $details->adhaar ?? '';
    $data['phone'] = $tbdata->mobile ?? '';
    $data['client_ip'] = $client_ip;

    // TFA Registration
    if ($tbdata->tfa_reg === '0' && $tbdata->onb_status === 'Accepted') {
        return view('aeps-new.tfaReg-auth', $data);
    }

    // TFA Authentication
    if ($tbdata->tfa_auth === '0' && $tbdata->onb_status === 'Accepted') {
        return view('aeps-new.tfadaily-auth', $data);
    }

    // Final Dashboard View
    if ($tbdata->tfa_auth === '1') {
        $data['states'] = $states;
        $data['banks'] = $banks;

        return view('aeps-new.index', $data);
    }

    return redirect()->back()->withErrors('Unexpected error in onboarding process.');
}

public function Aepslocation(Request $loc){
        
        $uid=session('uid');
        $validator = Validator::make($loc->all(), [
            'lat' => 'required',
            'long' => 'required',
            
        ]);
    
    
        if ($validator->fails()) {
            $errors = $validator->errors()->first();
            return response()->json(['status' => 'ERROR', 'message' => $errors], 200);
        }
        $tbdata = DB::table('aeps_onboard_manage')->where('uid', session('uid'))->first();
        
        $curl = curl_init();
        
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://neelpe.co.in/api/service/v1/aeps/aepsLocationUpdate',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30, 
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => array(
                'merchantcode' => $tbdata->marchentid,
                'mobile' => $tbdata->mobile,
                'lat' => $loc->lat,
                'long' => $loc->long,
                'pipe' => 'bank2'
            ),
            CURLOPT_HTTPHEADER => array(
                'ApiKey: 25edf575f86167f3dd9ec19bd259dda754f48d887b5c1bc0b4a40cf7fdc5c41b',
                'SecretKey: 018ce954ee2ff5ffdb1fdebb81500e7b673a9287f8ac5cd6bc66ce89b352c583f43c4ac04535ce5527015cbc40dce2a8',
                'UserId: 604103129'
            ),
        ));
        
        $response = curl_exec($curl);
        $responseData = json_decode($response,true);
        
        if ($responseData['status'] != 'false') {
             
             $updated = DB::table('aeps_onboard_manage')
                ->where('uid', $uid)
                ->update([
                    'newlocation' => $loc->lat . "," . $loc->long,
                    'updated_at' => now(),
                ]);
            
            return response()->json([
                'status' => 'SUCCESS',
                'message' => $responseData['message'] ?? 'Server Down 00BE001.'
            ]);
        } else {
            return response()->json([
                'status' => 'ERROR',
                'message' => $responseData['message'] ?? 'Server Down 00BE002'
            ]);
        }


}
/*    public function onboardAeps(Request $res) {
    $uid = session('uid');

    // Validation
    $validator = Validator::make($res->all(), [
        'mobile' => 'required|string',
        'email' => 'required',
        'firm' => 'required',
    ]);

    if ($validator->fails()) {
        $errors = $validator->errors()->first();
        return response()->json(['status' => 'ERROR', 'message' => $errors], 200);
    }

    $merchantcode = DB::table('users')->where('id', $uid)->value('username');
    if (!$merchantcode) {
        return response()->json(['status' => 'ERROR', 'message' => 'Merchant code not found'], 200);
    }

    $walletBalance = DB::table('users')->where('id', $uid)->value('wallet');
    $amount = 10;

    if ($walletBalance < $amount) {
        return response()->json([
            'status' => 'ERROR',
            'message' => 'Insufficient wallet balance.'
        ]);
    }

    $curl = curl_init();

    curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://neelpe.co.in/api/service/v1/aeps/AepsOnboard',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => array(
            'merchantcode' => $merchantcode,
            'mobile' => $res->mobile,
            'email' => $res->email,
            'firm' => $res->firm,
            'callback' => 'https://dhanshreepay.in/aeps-new'
        ),
        CURLOPT_HTTPHEADER => array(
            'ApiKey: 25edf575f86167f3dd9ec19bd259dda754f48d887b5c1bc0b4a40cf7fdc5c41b',
            'SecretKey: 018ce954ee2ff5ffdb1fdebb81500e7b673a9287f8ac5cd6bc66ce89b352c583f43c4ac04535ce5527015cbc40dce2a8',
            'UserId: 604103129'
        ),
    ));

    $response = curl_exec($curl);
    curl_close($curl);

    $responseData = json_decode($response, true);

    if ($responseData['status'] != false) {
        DB::table('aeps_onboard_manage')->insert([
            'uid' => $uid,
            'mobile' => $res->mobile,
            'marchentid' => $merchantcode,
            'onb_status' => 'process',
            'url' => $responseData['redirecturl'],
        ]);

        // $amount = 10;
        $txnid = date('ym') . rand(1000, 9999) . date('dHi');
        $this->debitEntry($uid, 'AEPS-KYC-CHARGES', $txnid, $amount);

        return response()->json([
            'status' => 'SUCCESS',
            'message' => $responseData['message'] ?? 'Bank Server Down',
            'redurl' => $responseData['redirecturl']
        ]);
    } else {
        return response()->json([
            'status' => 'ERROR',
            'message' => $responseData['message'] ?? 'Bank Server Down 001'
        ]);
    }
}

public function OnboardStauts(Request $Req){
        $uid=session('uid');

        $tbdata = DB::table('aeps_onboard_manage')->where('uid', session('uid'))
        ->first();
         
        if (!$tbdata) {
            return response()->json(['status' => 'ERROR', 'message' => 'Merchant code not found'], 200);
        }
        
        $payload = json_encode([
            "merchantcode" => $tbdata->marchentid,
            "mobile" => $tbdata->mobile,
            "pipe" => "bank2"
        ]);
        $token=$this->tokenGen();
        $curl = curl_init();
        
        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://neelpe.co.in/api/service/v1/service/onboard/onboard/getonboardstatus',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => [
                'Token: '.$token,
                'Authorisedkey: YjllZWYyNzBjYTE5YTFiNjM0M2NiN2NkNTJjNmYyMWY=',
                'Content-Type: application/json',
                'Cookie: ci_session=4fgis7avof401id4qr2j032clf6cp8e8'
            ],
        ]);
        
       // {"response_code":1,"status":true,"message":"Onboarding Rejected by bank.","is_approved":"Rejected"}
        //{"response_code":0,"status":false,"message":"Merchant not onboard.","is_approved":"Not-Onboarded"}
        $response = curl_exec($curl);
        $resdata=json_decode($response,true);
        
       if($resdata['message']=="Onboarding not completed,Please complete the onboarding process first.")
       {
           return response()->json(['status' => 'INFO', 'message' => $response, 'url' =>$tbdata->url], 200);
           
       }else{
           if($resdata['message']=="Onboarding complete")
           {
            $updated = DB::table('aeps_onboard_manage')
                ->where('uid', $uid)
                ->update([
                    'onb_status' =>"Accepted",
                    'updated_at' => now()
                ]);
           }elseif($resdata['is_approved']=="Not-Onboarded"){
               $updated = DB::table('aeps_onboard_manage')
                ->where('uid', $uid)
                ->update([
                    'onb_status' =>'0',
                    'updated_at' => now()
                ]);
           }
           return response()->json(['status' => 'INFO', 'message' => $response], 200);
           
       }
       
}*/

public function onboardAeps(Request $res) {
    $uid = session('uid');
    
    $validator = Validator::make($res->all(), [
        'mobile' => 'required|string',
        'email' => 'required',
        'firm' => 'required',
    ]);
    
    if ($validator->fails()) {
        $errors = $validator->errors()->first();
        return response()->json(['status' => 'ERROR', 'message' => $errors], 200);
    }

    $check = $this->checkservice('aeps', $uid);
    if ($check->status == 'ERROR') {
        return response()->json(['status' => 'INFO', 'message' => $check->message]);
    }

    $merchantcode = DB::table('users')->where('id', $uid)->value('username');
    
    if (!$merchantcode) {
        return response()->json(['status' => 'ERROR', 'message' => 'Merchant code not found'], 200);
    }

    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://neelpe.co.in/api/service/v1/aeps/AepsOnboard',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => array(
            'merchantcode' => $merchantcode,
            'mobile' => $res->mobile,
            'email' => $res->email,
            'firm' => $res->firm,
            'callback' => 'https://dhanshreepay.in/aeps-new',
        ),
        CURLOPT_HTTPHEADER => array(
            'ApiKey: 08cc74a8e46f21262c231bff4dbcb994d14889c0b1b592a2ba70fc27a73874de',
            'SecretKey: 533b1562ce2b95322ffa0e2d14f385fd4370d0801a3dcca25da4fce0748f0bc1875da386b72f2cfee0f725e1a8f5f055',
            'UserId: 0304335509',
        ),
    ));
    
    $response = curl_exec($curl);
    curl_close($curl);
    
    $responseData = json_decode($response, true);

    if ($responseData['status'] != false) {
        // Check if record already exists
        $exists = DB::table('aeps_onboard_manage')
            ->where('marchentid', $merchantcode)
            ->where('mobile', $res->mobile)
            ->first();

        if ($exists) {
            // Update only URL
            DB::table('aeps_onboard_manage')
                ->where('id', $exists->id)
                ->update([
                    'url' => $responseData['redirecturl'],
                    'onb_status' => 'process',
                    'updated_at' => now()
                ]);
        } else {
            // Insert new record
            DB::table('aeps_onboard_manage')->insert([
                'uid' => $uid,
                'mobile' => $res->mobile,
                'marchentid' => $merchantcode,
                'onb_status' => 'process',
                'url' => $responseData['redirecturl'],
                'created_at' => now()
            ]);

            // Debit Entry only in case of new record
            $amount = 10;
            $txnid = date('ym') . rand(1000, 9999) . date('dHi');
            $this->debitEntry($uid, 'AEPS-KYC-CHARGES', $txnid, $amount);
        }

        return response()->json([
            'status' => 'SUCCESS',
            'message' => $responseData['message'] ?? 'Bank Server Down',
            'redurl' => $responseData['redirecturl']
        ]);
    } else {
        return response()->json([
            'status' => 'ERROR',
            'message' => $responseData['message'] ?? 'Bank Server Down 001'
        ]);
    }
}


public function OnboardStauts(Request $Req)
{
    $uid = session('uid');

    $tbdata = DB::table('aeps_onboard_manage')->where('uid', $uid)->first();

    if (!$tbdata) {
        return response()->json(['status' => 'ERROR', 'message' => 'Merchant code not found'], 200);
    }

    // Prepare payload
    $payload = json_encode([
        "merchantcode" => $tbdata->marchentid,
        "mobile" => $tbdata->mobile,
        "pipe" => "bank2"
    ]);

    // Check AEPS service status
    $check = $this->checkservice('aeps', $uid);
    if ($check->status == 'ERROR') {
        return response()->json(['status' => 'INFO', 'message' => $check->message]);
    }

    // Generate token
    $token = $this->tokenGen();

    // Make CURL request
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => 'https://neelpe.co.in/api/service/v1/service/onboard/onboard/getonboardstatus',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => $payload,
        CURLOPT_HTTPHEADER => [
            'Token: ' . $token,
            'Authorisedkey: YjllZWYyNzBjYTE5YTFiNjM0M2NiN2NkNTJjNmYyMWY=',
            'Content-Type: application/json',
            'Cookie: ci_session=4fgis7avof401id4qr2j032clf6cp8e8'
        ],
    ]);
    $response = curl_exec($curl);
    curl_close($curl);

    $resdata = json_decode($response, true);

    if (!$resdata || !isset($resdata['message'])) {
        return response()->json(['status' => 'ERROR', 'message' => 'Invalid response from API'], 200);
    }

    // Handle various onboarding messages
    if ($resdata['message'] == "Onboarding not completed,Please complete the onboarding process first.") {
        DB::table('aeps_onboard_manage')
            ->where('uid', $uid)
            ->update([
                'onb_status' => 0,
                'updated_at' => now()
            ]);

        return response()->json(['status' => 'INFO', 'message' => $response, 'url' => $tbdata->url], 200);
    } elseif ($resdata['message'] == "Onboarding complete") {
        DB::table('aeps_onboard_manage')
            ->where('uid', $uid)
            ->update([
                'onb_status' => "Accepted",
                'updated_at' => now()
            ]);
    } elseif (isset($resdata['is_approved']) && $resdata['is_approved'] == "Not-Onboarded") {
        DB::table('aeps_onboard_manage')
            ->where('uid', $uid)
            ->update([
                'onb_status' => 0,
                'updated_at' => now()
            ]);
    }

    return response()->json(['status' => 'INFO', 'message' => $response], 200);
}
public function aepstfareg(Request $res) {
    
    $uid = session('uid');
    $aadhar = $res->input('aadhar');
    $mobilenumber = $res->input('mobile');
    $latitude = $res->input('lat');
    $longitude = $res->input('long');
    $submerchantid = $res->input('merchantcode');
    $data = $res->input('newFingerData'); 
    $ipaddress = $res->input('ipaddress'); 
    $referenceno = date('y') . rand(1000, 9999) . date('mdHi');
    $timestamp = now()->format('Y-m-d H:i:s');

    $curl = curl_init();
    
    curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://neelpe.co.in/api/service/v1/aeps/twofactorReg',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => array(
            'adhaarnumber' => $aadhar,
            'mobilenumber' => $mobilenumber,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'referenceno' => $referenceno,
            'submerchantid' => $submerchantid,
            'timestamp' => $timestamp,
            'data' => $data,
            'ipaddress' => $ipaddress
        ),
        CURLOPT_HTTPHEADER => array(
                'ApiKey: 25edf575f86167f3dd9ec19bd259dda754f48d887b5c1bc0b4a40cf7fdc5c41b',
                'SecretKey: 018ce954ee2ff5ffdb1fdebb81500e7b673a9287f8ac5cd6bc66ce89b352c583f43c4ac04535ce5527015cbc40dce2a8',
                'UserId: 604103129'
        ),
    ));

    $response = curl_exec($curl);
    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE); 
    curl_close($curl);

    $responseData = json_decode($response, true);
   
    if ($responseData['status'] !== false) {
         
        DB::table('aeps_onboard_manage')
            ->where('uid', $uid)
            ->update([
                'tfa_reg' => 1,
                'tfa_status' => $responseData['message'],
                'location' => $latitude.",".$longitude,
                'updated_at' => now(),
            ]);

        return response()->json([
            'status' => 'SUCCESS',
            'message' => $responseData['message'] ?? 'Server Down 00TFA001.'
        ]);
    } else {
        DB::table('aeps_onboard_manage')
            ->where('uid', $uid)
            ->update([
                'tfa_status' => $responseData['message'],
                'updated_at' => now(),
            ]);
        return response()->json([
            'status' => 'ERROR',
            'message' => $responseData['message'] ?? 'Server Down 00TFAE002'
        ]);
    }
}

public function aepstfaAuth(Request $res) {
    
    $uid = session('uid');
    $aadhar = $res->input('aadhar');
    $mobilenumber = $res->input('mobile');
    $latitude = $res->input('lat');
    $longitude = $res->input('long');
    $submerchantid = $res->input('merchantcode');
    $data = $res->input('newFingerData'); 
    $ipaddress = $res->input('ipaddress'); 
    $referenceno = date('y') . rand(1000, 9999) . date('mdHi');
    $timestamp = now()->format('Y-m-d H:i:s');

    $curl = curl_init();
    
    curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://neelpe.co.in/api/service/v1/aeps/twofactorauth',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => array(
            'adhaarnumber' => $aadhar,
            'mobilenumber' => $mobilenumber,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'referenceno' => $referenceno,
            'submerchantid' => $submerchantid,
            'timestamp' => $timestamp,
            'data' => $data,
            'ipaddress' => $ipaddress
        ),
        CURLOPT_HTTPHEADER => array(
                 'ApiKey: 25edf575f86167f3dd9ec19bd259dda754f48d887b5c1bc0b4a40cf7fdc5c41b',
                'SecretKey: 018ce954ee2ff5ffdb1fdebb81500e7b673a9287f8ac5cd6bc66ce89b352c583f43c4ac04535ce5527015cbc40dce2a8',
                'UserId: 604103129'
        ),
    ));

    $response = curl_exec($curl);
    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE); 
    curl_close($curl);
   // {"response_code":1,"status":true,"message":"Two Factor Verification Success","errorcode":"0"}

    $responseData = json_decode($response, true);
    if ($responseData['status'] !== false) {
         
        DB::table('aeps_onboard_manage')
                ->where('uid', $uid)
                ->update([
                    'tfa_auth' => 1,
                    'tfa_auth_status' => $responseData['message'],
                    'location' => $latitude.",".$longitude,
                    'updated_at' => now(),
                ]);
            
        return response()->json([
            'status' => 'SUCCESS',
            'message' => $responseData['message'] ?? 'Server Down 00TFA001.'
        ]);
    } else {
        DB::table('aeps_onboard_manage')
            ->where('uid', $uid)
            ->update([
                'tfa_auth_status' => $responseData['message'],
                'updated_at' => now(),
            ]);
        return response()->json([
            'status' => 'ERROR',
            'message' => $responseData['message'] ?? 'Server Down 00TFAE002'
        ]);
    }
}

 public function balanceenq(Request $res){
       
        $validator = Validator::make($res->all(), [
                'mobile' => 'required|numeric|digits:10',
                'aadhar' => 'required|numeric|digits:12',
                // 'dsrno' => 'required',
                'lat' => 'required',
                'log' => 'required',
            ]);
            if ($validator->fails()) {
                $errors = $validator->errors();
                $errors = $errors->first();
                return response()->json(['status'=>'ERROR','message' => $errors], 200);
            }
        $tbdata = DB::table('aeps_onboard_manage')->where('uid', session('uid'))->first();
        $client_ip = request()->ip();
        $uid = session('uid');
        $aadhar = $res->aadhar;
        $mobile = $res->mobile;
        $bank = $res->bank;
        $txnid="BE".strtoupper(uniqid());
       
        $curl = curl_init();
        $postData = [
            'latitude' => $res->lat,
            'longitude' => $res->log,
            'mobilenumber' => $res->mobile,
            'referenceno' => $txnid,
            'ipaddress' => $client_ip,
            'adhaarnumber' => $aadhar,
            'accessmodetype' => 'SITE',
            'nationalbankidentification' => $bank,
            'requestremarks' => '',
            'data' => $res->newFingerData,
            'pipe' => 'bank2',
            'timestamp' => date('Y-m-d H:i:s'),
            'transactiontype' => 'BE',
            'submerchantid' => $tbdata->marchentid,
            'is_iris' => 'No'
        ];
        
      
        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://neelpe.co.in/api/service/v1/aeps/balanceEnquiry',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($postData), 
            CURLOPT_HTTPHEADER => [
                'ApiKey: 25edf575f86167f3dd9ec19bd259dda754f48d887b5c1bc0b4a40cf7fdc5c41b',
                'SecretKey: 018ce954ee2ff5ffdb1fdebb81500e7b673a9287f8ac5cd6bc66ce89b352c583f43c4ac04535ce5527015cbc40dce2a8',
                'UserId: 604103129',
                'Content-Type: application/json' 
            ],
        ]);
        
       $response = curl_exec($curl);
        curl_close($curl);
        
        $responseData = json_decode($response, true); 
        $data = [
                'response_code' => $responseData['response_code'] ?? null,
                'status' => $responseData['status'] ?? false,
                'message' => $responseData['message'] ?? 'No message',
                'ackno' => $responseData['ackno'] ?? null,
                'amount' => $responseData['amount'] ?? 0,
                'balanceamount' => $responseData['balanceamount'] ?? '0.00',
                'bankrrn' => $responseData['bankrrn'] ?? '',
                'bankiin' => $responseData['bankiin'] ?? '',
                'mobile' => $responseData['mobile'] ?? '',
                'errorcode' => $responseData['errorcode'] ?? '',
                'clientrefno' => $responseData['clientrefno'] ?? '',
                'last_aadhar' => $responseData['last_aadhar'] ?? '',
            ];
            
        if ($responseData['status'] != false) {
            return response()->json([
                'status' => 'SUCCESS',
                'message' => $responseData['message'] ?? 'Server Down 00BE001.',
                'data'=>$data
            ]);
            
        } else {
            return response()->json([
                'status' => 'ERROR',
                'message' => $responseData['message'] ?? 'Server Down 00BE002'
            ]);
        }

    }

 public function miniStatement(Request $res){
        $validator = Validator::make($res->all(), [
                'mobile' => 'required|numeric|digits:10',
                'aadhar' => 'required|numeric|digits:12',
                'dsrno' => 'required',
                'lat' => 'required',
                'log' => 'required',
            ]);
            if ($validator->fails()) {
                $errors = $validator->errors();
                $errors = $errors->first();
                return response()->json(['status'=>'ERROR','message' => $errors], 200);
            }
        $uid = session('uid');
        $aadhar = $res->aadhar;
        $mobile = $res->mobile;
        $bank = $res->bank;
        $txnid="MS".strtoupper(uniqid());
        $tbdata = DB::table('aeps_onboard_manage')->where('uid', session('uid'))->first();
        $client_ip = request()->ip();
        $curl = curl_init();
        $postData = [
            'latitude' => $res->lat,
            'longitude' => $res->log,
            'mobilenumber' => $res->mobile,
            'referenceno' => $txnid,
            'ipaddress' => $client_ip,
            'adhaarnumber' => $aadhar,
            'accessmodetype' => 'SITE',
            'nationalbankidentification' => $bank,
            'requestremarks' => '',
            'data' => $res->newFingerData,
            'pipe' => 'bank2',
            'timestamp' => date('Y-m-d H:i:s'),
            'transactiontype' => 'MS',
            'submerchantid' => $tbdata->marchentid,
            'is_iris' => 'No'
        ];
        
      
        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://neelpe.co.in/api/service/v1/aeps/miniStatement',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($postData), 
            CURLOPT_HTTPHEADER => [
                 'ApiKey: 25edf575f86167f3dd9ec19bd259dda754f48d887b5c1bc0b4a40cf7fdc5c41b',
                'SecretKey: 018ce954ee2ff5ffdb1fdebb81500e7b673a9287f8ac5cd6bc66ce89b352c583f43c4ac04535ce5527015cbc40dce2a8',
                'UserId: 604103129',
                'Content-Type: application/json' 
            ],
        ]);
        
       $response = curl_exec($curl);
        curl_close($curl);
       $responseData = json_decode($response, true);
      $data = [
                'response_code' => $responseData['response_code'] ?? null,
                'status' => $responseData['status'] ?? false,
                'message' => $responseData['message'] ?? 'No message',
                'ackno' => $responseData['ackno'] ?? null,
                'amount' => $responseData['amount'] ?? 0,
                'balanceamount' => $responseData['balanceamount'] ?? '0.00',
                'bankrrn' => $responseData['bankrrn'] ?? '',
                'bankiin' => $responseData['bankiin'] ?? '',
                'mobile' => $responseData['mobile'] ?? '',
                'errorcode' => $responseData['errorcode'] ?? '',
                'clientrefno' => $responseData['clientrefno'] ?? '',
                'last_aadhar' => $responseData['last_aadhar'] ?? '',
            ];
            
        if (isset($responseData['status']) && $responseData['status'] !== false){
            
            $message = isset($responseData['message']) ? $responseData['message'] : 'No message available';
            return response()->json([
                'status' => 'SUCCESS',
                'message' => $message ?? 'Server Down 00BE001.',
                'data'=>$data
            ]);
        } else {
            return response()->json([
                'status' => 'ERROR',
                'message' => $message ?? 'Server Down 00MS002'
            ]);
        }
    }

 public function cashWithdrawal(Request $res){
        $validator = Validator::make($res->all(), [
                'mobile' => 'required|numeric|digits:10',
                'aadhar' => 'required|numeric|digits:12',
                'dsrno' => 'required',
                'lat' => 'required',
                'log' => 'required',
                'amount' => 'required|numeric|gt:99',
            ]);
            if ($validator->fails()) {
                $errors = $validator->errors();
                $errors = $errors->first();
                return response()->json(['status'=>'ERROR','message' => $errors], 200);
            }
        $uid = session('uid');
        $aadhar = $res->aadhar;
        $mobile = $res->mobile;
        $bank = $res->bank;
        $amount = $res->amount;
        $tbdata = DB::table('aeps_onboard_manage')->where('uid', session('uid'))->first();
        $client_ip = request()->ip();
        
        $txnid="CW".strtoupper(uniqid());
        
        $curl = curl_init();
        $postData = [
            'latitude' => $res->lat,
            'longitude' => $res->log,
            'mobilenumber' => $res->mobile,
            'referenceno' => $txnid,
            'ipaddress' => $client_ip,
            'adhaarnumber' => $aadhar,
            'accessmodetype' => 'SITE',
            'nationalbankidentification' => $bank,
            'requestremarks' => '',
            'data' => $res->newFingerData,
            'pipe' => 'bank2',
            'timestamp' => date('Y-m-d H:i:s'),
            'transactiontype' => 'CW',
            'submerchantid' => $tbdata->marchentid,
            'amount'=>$amount,
            'is_iris' => 'No'
        ];
        
      
        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://neelpe.co.in/api/service/v1/aeps/cashWithdrawal',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($postData), 
            CURLOPT_HTTPHEADER => [
                 'ApiKey: 25edf575f86167f3dd9ec19bd259dda754f48d887b5c1bc0b4a40cf7fdc5c41b',
                'SecretKey: 018ce954ee2ff5ffdb1fdebb81500e7b673a9287f8ac5cd6bc66ce89b352c583f43c4ac04535ce5527015cbc40dce2a8',
                'UserId: 604103129',
                'Content-Type: application/json' 
            ],
        ]);
        
       $response = curl_exec($curl);
        curl_close($curl);
        
        $responseData = json_decode($response, true);
        
       $data = [
                'response_code' => $responseData['response_code'] ?? null,
                'status' => $responseData['status'] ?? false,
                'message' => $responseData['message'] ?? 'No message',
                'ackno' => $responseData['ackno'] ?? null,
                'amount' => $responseData['amount'] ?? 0,
                'balanceamount' => $responseData['balanceamount'] ?? '0.00',
                'bankrrn' => $responseData['bankrrn'] ?? '',
                'bankiin' => $responseData['bankiin'] ?? '',
                'mobile' => $responseData['mobile'] ?? '',
                'errorcode' => $responseData['errorcode'] ?? '',
                'clientrefno' => $responseData['clientrefno'] ?? '',
                'last_aadhar' => $responseData['last_aadhar'] ?? '',
            ];
            
        if ($responseData['status'] != false) {
            $this->creditEntry($uid,'Aeps-Cash-withdrawal',$txnid,$amount);
            return response()->json([
                'status' => 'SUCCESS',
                'message' => $responseData['message'] ?? 'Server Down 00BE001.',
                'data'=>$data
            ]);
        } else {
            return response()->json([
                'status' => 'ERROR',
                'message' => $responseData['message'] ?? 'Server Down 00CW002'
            ]);
        }
        
    }

 public function aadharPay(Request $res){
        $validator = Validator::make($res->all(), [
                'mobile' => 'required|numeric|digits:10',
                'aadhar' => 'required|numeric|digits:12',
                'dsrno' => 'required',
                'lat' => 'required',
                'log' => 'required',
                'amount' => 'required|numeric|gt:0'
            ]);
            if ($validator->fails()) {
                $errors = $validator->errors();
                $errors = $errors->first();
                return response()->json(['status'=>'ERROR','message' => $errors], 200);
            }
        $uid = session('uid');
        $user = User::find($uid);
        $aadhar = $res->aadhar;
        $mobile = $res->mobile;
        $bank = $res->bank;
        $amount = $res->amount;
        $tbdata = DB::table('aeps_onboard_manage')->where('uid', session('uid'))->first();
        $client_ip = request()->ip();
        
        $txnid="AP".strtoupper(uniqid());
        $curl = curl_init();
        $postData = [
            'latitude' => $res->lat,
            'longitude' => $res->log,
            'mobilenumber' => $res->mobile,
            'referenceno' => $txnid,
            'ipaddress' => $client_ip,
            'adhaarnumber' => $aadhar,
            'accessmodetype' => 'SITE',
            'nationalbankidentification' => $bank,
            'requestremarks' => '',
            'data' => $res->newFingerData,
            'pipe' => 'bank2',
            'timestamp' => date('Y-m-d H:i:s'),
            'transactiontype' => 'M',
            'submerchantid' => $tbdata->marchentid,
            'amount'=>$amount,
            'is_iris' => 'No'
        ];
        
      
        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://neelpe.co.in/api/service/v1/aeps/cashWithdrawal',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($postData), 
            CURLOPT_HTTPHEADER => [
                'ApiKey: 25edf575f86167f3dd9ec19bd259dda754f48d887b5c1bc0b4a40cf7fdc5c41b',
                'SecretKey: 018ce954ee2ff5ffdb1fdebb81500e7b673a9287f8ac5cd6bc66ce89b352c583f43c4ac04535ce5527015cbc40dce2a8',
                'UserId: 604103129',
                'Content-Type: application/json' 
            ],
        ]);
        
       $response = curl_exec($curl);
        curl_close($curl);
        
       
        $response = json_decode($response);
        if($response->status == 'SUCCESS')
        {
            $insertData = array(
                'uid' => $uid,
                'type' => 'AP',
                'txnid' => $response->txnid,
                'amount' => round($response->Remaining_balance,2),
                'status' => $response->status,
                'message' => $response->msg,
                'aadhar' => 'XXXXXXXX'.substr($aadhar,-4),
                'rrn' => $response->bank_ref,
                'bank' => $bank,
                'mobile' => $mobile,
                'txnamount' => $response->txnamount,
                'response' => json_encode($response)
                );
            $this->insertdata('iaepstxn',$insertData);
            #wallet entry
            $this->creditEntry($uid,'AADHAR-PAY',$response->txnid,$response->txnamount);
            $this->debitEntry($uid,'AP-CHARGE',$response->txnid,$charge);
            $this->distributeCommission($uid,'AP-Commission','adhaarpaycharge',$response->txnamount,$response->txnid);
            $insertData['bank'] = DB::table('banks')->where('id',$insertData['bank'])->first()->name;
            $insertData['date'] = Carbon::now()->format('Y-m-d H:i:s');
            $insertData['support'] = DB::table('settings')->where('name','cemail')->first()->value;
            return response()->json(['status'=>'SUCCESS','view'=>view('receipt.aeps.ap',$insertData)->render()]);
        }
        else
        {
            $insertData = array(
                'uid' => $uid,
                'type' => 'AP',
                'txnid' => isset($response->txnid)?$response->txnid:'CWTEMP'.rand(1000000000,9999999999),
                'amount' => isset($response->Remaining_balance)?$response->Remaining_balance:'NA',
                'status' => $response->status,
                'message' => $response->msg,
                'aadhar' => 'XXXXXXXX'.substr($aadhar,-4),
                'rrn' => isset($response->bank_ref)?$response->bank_ref:'TEMP'.rand(1000000000,9999999999),
                'bank' => $bank,
                'mobile' => $mobile,
                'txnamount' => isset($response->txnamount)?$response->txnamount:$amount,
                'response' => json_encode($response)
                );
            $this->insertdata('iaepstxn',$insertData);
            $insertData['bank'] = DB::table('banks')->where('id',$insertData['bank'])->first()->name;
            $insertData['date'] = Carbon::now()->format('Y-m-d H:i:s');
            $insertData['support'] = DB::table('settings')->where('name','cemail')->first()->value;
            return response()->json(['status'=>'SUCCESS','view'=>view('receipt.aeps.ap',$insertData)->render()]);
        }
    }

 public function oNactivate(){
         
         $tbdata = DB::table('aeps_onboard_manage')->where('uid', session('uid'))
        ->first();
         $details = DB::table('users as u')->join('kyc','kyc.uid' ,'=','u.id')->select('kyc.*','u.name','u.phone','u.email')->where('u.id',session('uid'))->get();
         
         $client_ip = request()->ip(); 
         
         $data['merchantcode'] = $tbdata->marchentid;
         $data['adhaar'] = $details[0]->adhaar;
         $data['phone'] = $tbdata->mobile;
         $data['client_ip'] = $client_ip; 
            
         return view('aeps-new.Onboard-Activate',$data);
    }

 public function onboardActivation(Request $request)
        {
            $validator = Validator::make($request->all(), [
                'merchantcode' => 'required',
                'aadhar' => 'required|numeric|digits:12',
                'newFingerData' => 'required',
                'dob' => 'required'
            ]);
             
            if ($validator->fails()) {
                $errors = $validator->errors();
                $errors = $errors->first();
                return response()->json(['status'=>'ERROR','message' => $errors], 200);
            }
            
            $uid = session('uid');
            
            $dob = $request->dob;
            $formattedDob = str_replace('-', '/', $dob); 
        
            $postData = [
                'aadhaar' => $request->aadhar,
                'merchantcode' => $request->merchantcode,
                'dob' => $formattedDob,
                'data' => $request->newFingerData,
            ];
            
            
            $curl = curl_init();
        
            curl_setopt_array($curl, [
                CURLOPT_URL => 'https://neelpe.co.in/api/service/v1/aeps/onboardActivate',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => json_encode($postData),
                CURLOPT_HTTPHEADER => [
                 'ApiKey: 25edf575f86167f3dd9ec19bd259dda754f48d887b5c1bc0b4a40cf7fdc5c41b',
                'SecretKey: 018ce954ee2ff5ffdb1fdebb81500e7b673a9287f8ac5cd6bc66ce89b352c583f43c4ac04535ce5527015cbc40dce2a8',
                'UserId: 604103129',
                'Content-Type: application/json',
                ],
            ]);
        
            $response = curl_exec($curl);
            curl_close($curl);
            
            $responseData=json_decode($response,true);
      
        if ($responseData['status'] != false) {
            
            $updated = DB::table('aeps_onboard_manage')
                ->where('uid', $uid)
                ->update([
                    'onb_status' => "Accepted",
                    'updated_at' => now(),
                ]);
            
            return response()->json([
                'status' => 'SUCCESS',
                'message' => $responseData['message'] ?? 'Server Down 00AC001.',
                
            ]);
        } else {
            return response()->json([
                'status' => 'ERROR',
                'message' => $responseData['message'] ?? 'Server Down 00AC002'
            ]);
        }
        }

    
    
    
    
}
