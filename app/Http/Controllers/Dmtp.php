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
use Illuminate\Support\Facades\Session;

class Dmtp extends Controller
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
            return view('dmtp/index');
    }
    
    function newkyc()
    {
            return view('dmtp/newkyc');
    }
   public function remitterekyc()
		{
			if (session('Ekyc') == 1) {
				// Get session values
				$dmobile   = session('dmobile');
				$ekyc_id   = session('ekyc_id');
				$stateresp = session('stateresp');
		
				// Pass them to Blade
				return view('dmtp.remitterekyc', compact('dmobile', 'ekyc_id', 'stateresp'));
			} else {
				return redirect()->route('dmtp');
			}
		}
 /* public function dmtkyc(Request $req)
    {
		//dd($req);
		
        $validator = Validator::make($req->all(), [
            'mobile' => 'required|numeric',
            'lat' => 'required|numeric',
            'long' => 'required|numeric',
            'aadhaar' => 'required|numeric',
            'newFingerData' => 'required'
        ]);
       
       
        
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'msg' => $validator->errors()->first()
            ]);
        }

             $bearerToken = DB::table('tbl_api_settinga')->where('name','bearer_token')->first()->tokens;
 
            $url = "https://neelpe.co.in/api/service/v1/ekycremitter";
    
            $headers = [
               'Authorization: Bearer ' . $bearerToken
            ];
    
        $datapost = $req->newFingerData;
        $key = "4c98cff6debc0251";
        $iv = "8a73c68bb9a8631a";
               
        // $cipher = openssl_encrypt(json_encode($datapost, true), 'AES-128-CBC', $key, $options = OPENSSL_RAW_DATA, $iv);
        // $body = base64_encode($cipher);
       
        $ciphertext_raw = openssl_encrypt($datapost, "AES-128-CBC", $key, $options=OPENSSL_RAW_DATA, $iv);
        $body = base64_encode($ciphertext_raw);
        
        
        $sendingData = [
            "mobile" => $req->mobile,
            "lat" => $req->lat,
            "long" => $req->long,
            "aadhaar_number" => $req->aadhaar,
            "data" => $body,
            "is_iris"=>2
        ];
        
       
    	 $response = $this->callApiwithHeader($url,'POST',$sendingData,$headers);
        $kycdata =json_decode($response,true);

    // 7️⃣ Handle error responses from API
    if (isset($kycdata['status']) && $kycdata['status'] === false) {
        $errorMsg = $kycdata['message'] ?? 'Something went wrong';

        if (isset($kycdata['errors']) && is_array($kycdata['errors'])) {
            $validationErrors = [];
            foreach ($kycdata['errors'] as $key => $errs) {
                $validationErrors[] = implode(', ', $errs);
            }
            $errorMsg .= ': ' . implode(' | ', $validationErrors);
        }

        return response()->json([
            'status' => false,
            'msg'    => $errorMsg
        ]);
    }
	
	 if (isset($kycdata['details']) && isset($kycdata['details']['status']) && $kycdata['details']['status'] === true)
	  {
        $details = $kycdata['details'];

        // Store remitter KYC info in session
        session()->put('dmobile', $details['data']['mobile'] ?? null);
        session()->put('ekyc_id', $details['data']['ekyc_id'] ?? null);
        session()->put('stateresp', $details['data']['stateresp'] ?? null);

        return response()->json([
            'status' => 'SUCCESS',
            'msg'    => $details['message'] ?? 'KYC completed successfully'
        ]);
    }

	 return response()->json([
        'status' => false,
        'msg' => 'Unexpected API response',
        'data' => $kycdata
    ]);
	
        
      if (isset($kycdata['details']['status']) && $kycdata['details']['status'] == false) {
				return response()->json([
					'status' => false,
					'msg' => $kycdata['details']['message'] ?? 'Unknown error'
				]);
			} else {
				// ✅ Store remitter KYC info in session
				$details = $kycdata['details'];
				session()->put('dmobile', $details['data']['mobile'] ?? null);
				session()->put('ekyc_id', $details['data']['ekyc_id'] ?? null);
				session()->put('stateresp', $details['data']['stateresp'] ?? null);
			
				return response()->json([
					'status' => 'SUCCESS',
					'msg'    => $details['message'] ?? 'KYC completed successfully'
				]);
			} 

    }
	*/
	
 public function dmtkyc(Request $req)
{
    $validator = Validator::make($req->all(), [
        'mobile' => 'required|numeric',
        'lat' => 'required|numeric',
        'long' => 'required|numeric',
        'aadhaar' => 'required|numeric|digits:12',
        'newFingerData' => 'required|string'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'msg' => $validator->errors()->first()
        ]);
    }

    $bearerToken = DB::table('tbl_api_settinga')->where('name','bearer_token')->first()->tokens;
    $url = "https://neelpe.co.in/api/service/v1/ekycremitter";
    $headers = ['Authorization: Bearer ' . $bearerToken];

    $ciphertext_raw = openssl_encrypt($req->newFingerData, "AES-128-CBC", "4c98cff6debc0251", OPENSSL_RAW_DATA, "8a73c68bb9a8631a");
    $body = base64_encode($ciphertext_raw);

    $sendingData = [
        "mobile" => $req->mobile,
        "lat" => $req->lat,
        "long" => $req->long,
        "aadhaar_number" => $req->aadhaar,
        "data" => $body,
        "is_iris" => 2
    ];

    $response = $this->callApiwithHeader($url, 'POST', $sendingData, $headers);
    $kycdata = json_decode($response, true);

    // Handle top-level status errors
    if (isset($kycdata['status']) && $kycdata['status'] === false) {
        $errorMsg = $kycdata['message'] ?? 'Something went wrong';
        if (isset($kycdata['errors']) && is_array($kycdata['errors'])) {
            $validationErrors = [];
            foreach ($kycdata['errors'] as $errs) {
                $validationErrors[] = implode(', ', $errs);
            }
            $errorMsg .= ': ' . implode(' | ', $validationErrors);
        }
        return response()->json(['status' => false, 'msg' => $errorMsg]);
    }

    // Handle details-level status errors
    if (isset($kycdata['details']['status']) && $kycdata['details']['status'] === false) {
        return response()->json([
            'status' => false,
            'msg' => $kycdata['details']['message'] ?? 'Unknown error'
        ]);
    }

    // Success
    if (isset($kycdata['details']['status']) && $kycdata['details']['status'] === true) {
        $details = $kycdata['details'];
        session()->put('dmobile', $details['data']['mobile'] ?? null);
        session()->put('ekyc_id', $details['data']['ekyc_id'] ?? null);
        session()->put('stateresp', $details['data']['stateresp'] ?? null);

        return response()->json([
            'status' => 'SUCCESS',
            'msg' => $details['message'] ?? 'KYC completed successfully'
        ]);
    }

    return response()->json([
        'status' => false,
        'msg' => 'Unexpected API response',
        'data' => $kycdata
    ]);
}

	
	
    
public function dmtremmitercheck(Request $req)
{
    $validator = Validator::make($req->all(), [
        'mobileNo' => 'required|numeric',
        'lat'      => 'required',
        'long'     => 'required'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 'ERROR',
            'msg' => $validator->errors()->first()
        ]);
    }

    // ✅ Fetch Bearer Token from settings
    $bearerToken = DB::table('tbl_api_settinga')->where('name','bearer_token')->first()->tokens;
 

    $url = "https://neelpe.co.in/api/service/v1/queryremitter";

    $headers = [
        'Authorization: Bearer ' . $bearerToken
    ];

    $sendingData = [
        "mobile" => $req->mobileNo,
        "lat"    => $req->lat,
        "long"   => $req->long
    ];

    $response = $this->callApiwithHeader($url, 'POST', $sendingData, $headers);

    $decodedResponse = json_decode($response, true);
	 //dd($decodedResponse);
	

    if (!$decodedResponse || !isset($decodedResponse['status'])) {
        return response()->json([
            'status' => 'ERROR',
            'msg' => 'Invalid API response'
        ]);
    }

    if (isset($decodedResponse['details'])) {
        $details = $decodedResponse['details'];

 				 //session()->put('Rmobile', '9983763968');
                // session()->put('limit', '25000');
              //  return response()->json(['status' => 'SUCCESS', 'msg' => "code1102"]);



        if ($details['status'] == true) {
			
			 //Please do remitter e-kyc.
            if ($details['response_code'] == "2") 
			{
                session()->put('Rumobile', $req->mobileNo);
                return response()->json(['status' => 'SUCCESS', 'msg' => "code1101"]);
            }
			 elseif ($details['response_code'] == "1") 
			 {
				 //Remitter account details fetched.
                session()->put('Rmobile', $details['data']['mobile']);
                session()->put('limit', $details['data']['limit'] ?? null);
                return response()->json(['status' => 'SUCCESS', 'msg' => "code1102"]);
            }
			 elseif ($details['response_code'] == "3")
			  {
				//Kindly register the remitter. OTP has been sent to the remitter mobile number.
				  
                session()->put('dmobile', $details['data']['mobile']);
                session()->put('ekyc_id', $details['data']['ekyc_id']);
                session()->put('stateresp', $details['data']['stateresp']);
                return response()->json(['status' => 'SUCCESS', 'msg' => "code1103"]);
            }
        }
    }

    return response()->json([
        'status' => 'ERROR',
        'msg' => $decodedResponse['message'] ?? 'Unexpected API response'
    ]);
}


   function remitDetails(Request $req)
   {
		
		 $allSessions = Session::all();
		 //dd( $allSessions);
		
		$banks = DB::table('dmtbanks')
						->select('bank_name', 'bankid')
						->orderBy('bank_name', 'ASC')
						->get();

		return view('dmtp/remitter_details', ['banks' => $banks]);
		
	}
	
   public function fetch_bene(Request $req)
    {
              // ✅ Fetch Bearer Token from settings
    $bearerToken = DB::table('tbl_api_settinga')->where('name','bearer_token')->first()->tokens;
 
        $url = "https://neelpe.co.in/api/service/v1/fetchbeneficiary";

        $headers = [
            'Authorization: Bearer ' . $bearerToken
        ];

        $sendingData = ["mobile" => $req->mobile];
        $response = $this->callApiwithHeader($url, 'POST', $sendingData, $headers);

       $resObj = $decodedResponse = json_decode($response, true);
		
		//dd($decodedResponse);
		
		
        
  
		
		//dd($resObj);

        if (!isset($resObj['details']['status'])) {
            return response()->json([
                'status' => false,
                'msg' => 'Unexpected API response format'
            ]);
        }

        if ($resObj['details']['status'] == true) {
            if (isset($resObj['details']['data']) && !empty($resObj['details']['data'])) {
                return response()->json([
                    'status' => true,
                    'msg' => $resObj['details']['message'],
                    'beneficiaries' => $resObj['details']['data']
                ]);
            } else {
                return response()->json([
                    'status' => false,
                    'msg' => 'No remitter records found for this mobile number.'
                ]);
            }
        } else {
            return response()->json([
                'status' => false,
                'msg' => $resObj['details']['message']
            ]);
        }
    }

  public function addbene(Request $req)
   {
    

    // Validation
    $validator = Validator::make($req->all(), [
        'benename' => 'required',
        'bankid' => 'required|numeric',
        'mobile' => 'required|numeric',
        'ifsc' => 'required',
        'accno' => 'required|numeric', 'address' => 'required',
        'pincode' => 'required|numeric',
        'dob' => 'required|date'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'msg' => $validator->errors()->first(),
            'info' => $validator->errors()
        ], $errorCode);
    }

      $bearerToken = DB::table('tbl_api_settinga')->where('name','bearer_token')->first()->tokens;
     
    $url = "https://neelpe.co.in/api/service/v1/registerbeneficiary";
    
    $headers = [
        'Authorization: Bearer ' . $bearerToken
    ];
    
    $sendingData = [
        "mobile" => $req->mobile,
        "benename" => $req->benename,
        "bankid" => $req->bankid,
        "accno" => $req->accno,
        "pincode" => $req->pincode,
        "dob" => $req->dob,
         "verified" => $req->verified,
          "gst_state" => $req->gst_state,
           "address" => $req->address,
        "ifsccode" => $req->ifsc
    ];

    $response = $this->callApiwithHeader($url, 'POST', $sendingData, $headers);
  
    $resObj = json_decode($response, true);

    if (isset($resObj['details']['status']) && strtoupper($resObj['details']['status']) === 'SUCCESS') {
        $resObj['details']['status'] = true;
         return response()->json(['status'=>'true','msg'=>"Account Add Successfully"]);  
    } else {
        $resObj['details']['status'] = false;
         return response()->json(['status'=>'false','msg'=>$resObj['details']['message']]);  
    }

    return response()->json($resObj);
}



   function test_dotxn(Request $request){
	   
           $validator=Validator::make($request->all(),[
            'amount'=>'required|numeric',
            'confirmed'=>'required|in:1',
            'method'=>'required|in:neft,imps',
            'mobile'=>'required|numeric',
            'beneid'=>'required'
            ]);
            

	    // fetch beni feci
		
		 
$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://neelpe.co.in/api/service/v1/fetchbeneficiarybybeneid',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS => array('mobile' => $request->mobile,'beneid' => $request->beneid),
  CURLOPT_HTTPHEADER => array(
    'Authorization: Bearer 6beec666c6ff3df4052f21e558b7d431'
  ),
));

$response = curl_exec($curl);
$benifi=json_decode($response,true);

curl_close($curl);
 
       // dd($benifi);
		
		$request->session()->put('lat', $request->lat);
	$request->session()->put('long', $request->long);

		
        $RTXN="DMT".date('Ymd').rand(1000,9999);
        
	 $sendingData = [
        "mobile"  => $request->mobile,
        "bene_id"  => $request->beneid,
        "txntype" => strtoupper($request->method),
        "amount"  => $request->amount,
        "lat"     => $request->lat,
        "long"    => $request->long,
        "referenceid"=>$RTXN,
		 "accno"=>$benifi['details']['data'][0]['accno'],
		 "bankid"=>$benifi['details']['data'][0]['bankid'],
		 "benename"=>$benifi['details']['data'][0]['name'],
		 "gst_state"=>"07",
		 "dob"=>"1990-03-02",
		 "address"=>"Rajasthan",
		 "pincode"=>"369369",
    ];
		 
		 
		 
		$uid = session('uid');
		$user = DB::table('users')->where('id',$uid)->first();
		if($request->amount>=$user->wallet){
          return response()->json(['status'=>'false','msg'=>"Insufficient Wallet Balance ! Refill Your Wallet"]);  
       }else{
           
		 $bearerToken = DB::table('tbl_api_settinga')->where('name','bearer_token')->first()->tokens;
 
           
		   
		   
		   
            $curl = curl_init();
 curl_setopt_array($curl, array(
                  CURLOPT_URL => 'https://neelpe.co.in/api/service/v1/transactsend_otp',
                  CURLOPT_RETURNTRANSFER => true,
                  CURLOPT_ENCODING => '',
                  CURLOPT_MAXREDIRS => 10,
                  CURLOPT_TIMEOUT => 0,
                  CURLOPT_FOLLOWLOCATION => true,
                  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                  CURLOPT_CUSTOMREQUEST => 'POST',
                  CURLOPT_POSTFIELDS => $sendingData,
                  CURLOPT_HTTPHEADER => array(
                    'Authorization: Bearer ' . $bearerToken
                  ),
                ));
                
            $response = curl_exec($curl);
               
  	    	$vnn=json_decode($response,true);
			//dd($vnn);
  	      
    		if($vnn['details']['status']===true){
    		    $insertData = array(
                    'uid' => $uid,
                    'txnid' => $RTXN,
                    'bene_id' => $request->beneid,
                    'txntype' => strtoupper($request->method),
                    'mobile' => $request->mobile,
                    'amount' => $request->amount,
                    'status' => "initiated"
                    );
    		     DB::table('dmrtxn')->insert($insertData);
    		     $authType="OTP";
    			 $vvn=$vnn['details']['stateresp'];
      return response()->json(['status'=>'SUCCESS','msg'=>"Please verify the transaction",'vmethod'=>$authType,'skey'=>$vvn,'txn'=>$RTXN]);
    			
    		}else{
    		     if($vnn['message']=="Insufficient fund in your account. Please topup user wallet before posting any transaction."){
    		        return response()->json(['status'=>'false','msg'=>"Server Down Please Wait 15-20 Min"]);
    		    }else{
    		        return response()->json(['status'=>'false','msg'=>$vnn['message']]);
    		    }
    		   
    		}
           
       }
        
	
    }
    
   public function charges(Request $chargeA)
    {
       
        $uid = session('uid');
        
        $user = DB::table('users')->where('id', $uid)->first();
        
        $table = "dmtcharge";
        
        $amount = $chargeA->input('amount'); 
        
        if (!is_numeric($amount)) {
            return response()->json(['status' => 'ERROR', 'msg' => 'Invalid amount']);
        }
    
        $charge = $this->checkcharge($amount, $table, $user->package);
        
        if($charge==0)
        {
            return response()->json(['status' => 'SUCCESS', 'msg' => "charges not set"]);
        }else{
            return response()->json(['status' => 'SUCCESS', 'msg' => $charge]);
        }
        
    }
	
  public function dotxn(Request $req){
    
            $validator=Validator::make($req->all(),[
               'skey'=>'required',
                'otp'=>'required'
                
                ]);
                
            if($validator->fails()){
                return response()->json(['status'=>'ERROR','msg'=>$validator->errors()->first(),'info'=>$validator->errors()],$errorCode);
            }
            
            $uid = session('uid');
            $user = DB::table('users')->where('id',$uid)->first();
            $uidata=DB::table('dmrtxn')->where('txnid',$req->ftxnid)->first();
           
			
            $amountt1=$uidata->amount;
            $table="dmtcharge";
            
            $charge = $this->checkcharge($amountt1,$table,$user->package);
         
            $amountt=$amountt1+$charge;   
            
           if($amountt>=$user->wallet){
              
              return response()->json(['status'=>'ERROR','msg'=>"Insufficient Wallet Balance ! Refill Your Wallet"]);  
               
           }else{
 
             
		  // fetch beni feci
		
		 
$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://neelpe.co.in/api/service/v1/fetchbeneficiarybybeneid',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS => array('mobile' => $uidata->mobile,'beneid' => $uidata->bene_id),
  CURLOPT_HTTPHEADER => array(
    'Authorization: Bearer 6beec666c6ff3df4052f21e558b7d431'
  ),
));

$response = curl_exec($curl);
$benifi=json_decode($response,true);

curl_close($curl);
 
       // dd($benifi);	 
		$lat = session('lat');
$long = session('long');

if (empty($lat)) {
    $lat = 28.7041; // default latitude
}

if (empty($long)) {
    $long = 77.1025; // default longitude
}	 
			 
	  $bearerToken = DB::table('tbl_api_settinga')->where('name','bearer_token')->first()->tokens;
 
         $sendingData = array(
                "mobile"=>$uidata->mobile,
                "bene_id"=>$uidata->bene_id,
                "dob" => '1995-02-02',
                "amount"=>(double)$uidata->amount,
                "txntype"=>$uidata->txntype,
                "gst_state"=>"rajasthan",
                "address"=>"jaipur",
                "referenceid"=>$uidata->txnid,
                "stateresp"=>$req->skey,
                "otp"=>$req->otp,
 				 "accno"=>$benifi['details']['data'][0]['accno'],
			 "bankid"=>$benifi['details']['data'][0]['bankid'],
			 "benename"=>$benifi['details']['data'][0]['name'],
			 "gst_state"=>"07",
			 "dob"=>"1990-03-02",
			 "address"=>"Rajasthan",
			 "pincode"=>"369369",
			  "lat"     => $lat,
			"long"    => $long,
				
                );
                
				
			 
				
		   
		        
        $curl = curl_init();
        
        curl_setopt_array($curl, array(
          CURLOPT_URL => 'https://neelpe.co.in/api/service/v1/transact',
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS =>$sendingData,
          CURLOPT_HTTPHEADER => array(
           'Authorization: Bearer ' . $bearerToken
          ),
        ));
    
    $response = curl_exec($curl);
    
    curl_close($curl);

        $resp=json_decode($response,true);
		//dd($resp);
       
        if ($resp['details']['status'] === true) {
                   
                    $ackno = $resp['details']['ackno'];
                    $txnid =  $uidata->txnid;
                    $utr = $resp['details']['utr']; 
                    $status = $resp['details']['status']; 
                    $benename = $resp['details']['benename'];
                    $account_number = $resp['details']['account_number'];
                    $remarks = $resp['details']['remarks']; 
                
                   $this->debitEntry($uid, 'DMT', $txnid, $amountt);
                    
                  $query =  DB::table('dmrtxn')
                        ->where('txnid', $txnid)
                        ->update([
                            'refno' => $ackno,
                            'utrno' => $utr,
                            'status' => $status,
                            'accountname' => $benename,
                            'accountno' => $account_number,
                            'charges' => $charge, 
                            'response' => $remarks 
                        ]);
                    
               
					
                    $rrdata = [
                        'refno' => $ackno,
                        'mobile' => $uidata->mobile, 
                        'accountname' => $benename,
                        'accountno' => $account_number,
                        'mode' => $uidata->txntype, 
                        'amount' => $amountt1, 
                        'charges' => $charge,
                        'utrno' => $utr,
                        'status' => 'SUCCESS'
                    ];
                
                    return response()->json([
                        'status' => 'SUCCESS',
                        'msg' => $status,  
                        'rdata' => $rrdata
                    ]);
                } else {
                    
                   
                    DB::table('dmrtxn')
                        ->where('txnid', $uidata->txnid) 
                        ->update([
                            'status' => $resp['details']['status'],  
                            'charges' => 0,  
                            'response' => $response 
                        ]);
                
                    return response()->json([
                        'status' => 'ERROR',
                        'msg' =>  $resp['details']['message'] ?? 'Unknown error' 
                    ]);
                }

       
    }
	
	}
        
    
   public function dltbene(Request $req)
    {
        $validator = Validator::make($req->all(), [
            'beneid' => 'required',
            'mobile' => 'required|numeric',
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'status' => 'ERROR',
                'msg' => $validator->errors()->first(),
                'info' => $validator->errors()
            ], 400);
        }
            
			
$bearerToken = DB::table('tbl_api_settinga')->where('name','bearer_token')->first()->tokens;
     
        $url = "https://neelpe.co.in/api/service/v1/deletebeneficiary";
        $headers = [
            'Authorization: Bearer ' . $bearerToken
        ];
    
        
        $sendingData = [
            "mobile" => $req->mobile,
            "bene_id" => $req->beneid,
        ];
        $response = $this->callApiwithHeader($url, 'POST', $sendingData, $headers);
        return response()->json($response);
    }

  
	
	function dmtkycsb(Request $req){
     	
         
         
        $bearerToken = DB::table('tbl_api_settinga')->where('name','bearer_token')->first()->tokens;
 

    $url = "https://neelpe.co.in/api/service/v1/registerremitter";

    $headers = [
        'Authorization: Bearer ' . $bearerToken
    ];

        
        $sendingData = [
            "mobile" => $req->mobile,
            'stateresp' => $req->stateresp,
            "firstname" => $req->firstname,
            "lastname" => $req->lastname,
            "pincode" => $req->pincode,
            "otp" => $req->otp,
            "dob" => $req->dob,
            "address" => $req->address,
			"ekyc_id"=>$req->ekyc_id,
        ];
        $response = $this->callApiwithHeader($url,'POST',$sendingData,$headers);
        $rps =json_decode($response,true);
 //dd($rps);
	
		if ($rps['details']['status'] == true) {
			
			  session()->put('Rmobile', $rps['details']['data']['mobile']);
			   session()->put('limit', $rps['details']['data']['limit']);
			  
			  
			    
                //return response()->json(['status' => 'SUCCESS', 'msg' => "code1102"]);
               /// session()->put('ekyc_id', $rps['details']['data']['ekyc_id']);
                //session()->put('stateresp', $rps['details']['data']['stateresp']);
				  //session()->put('Ekyc', 1);
				
			return response()->json(['status' => 'SUCCESS', 'msg' => $rps['message']]);
			
		} else {
		    return response()->json(['status' => 'ERROR', 'msg' => $rps['message']]);
			
			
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


//---------------------------------old code--------------------------------------------------------------------//
	
	
   
}
