<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Carbon\Carbon;
use App\Mail\SendEmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

use Illuminate\Support\Facades\Http;
 
use App\Models\User;
 


class ekaepsController extends Controller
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
		
		$uid = session('uid');
		
		
		 $check = $this->checkservice('credit_card', $uid);
		 
		 $status = '';
		 $message ='';
		 
        if ($check->status == 'ERROR') {
			
			$status = 'ERROR';
			$message = $check->message;
			
            //return response()->json(['status' => 'ERROR', 'message' => $check->message]);
        }
		
        
        $state = DB::table('tbl_eko_state')->get();
		 $tbl_eko_category = DB::table('tbl_eko_category')->get();
		 
		$tbl_eko_useronboad = DB::table('tbl_eko_useronboad')
    ->where('user_id', session('uid'))
    ->first(); //   return single record or null	
		 
		 if ($tbl_eko_useronboad && !empty($tbl_eko_useronboad->user_code) && $tbl_eko_useronboad->step==1 ) {
			return redirect()->route('activateaeps');
		}
		 
		 
		  if ($tbl_eko_useronboad && !empty($tbl_eko_useronboad->user_code) && $tbl_eko_useronboad->step==2 ) {
			return redirect()->route('ekoaeps.aepsekyc');
		}
		 
		 
        // return $results;
        $data = [ 'state'=>$state,'category'=>$tbl_eko_category,'status'=>$status,'message'=>$message,'useronboad'=>$tbl_eko_useronboad];
		
		
		
		
		
        return view('ekoaeps.index',$data);
		
		
		
		
		
    }
	
	
	
	
	
public function Ekoaepsekyc()
    {
		
		$uid = session('uid');
		
		 
		
		 $check = $this->checkservice('credit_card', $uid);
		 
		 $status = '';
		 $message ='';
		 
        if ($check->status == 'ERROR') {
			
			$status = 'ERROR';
			$message = $check->message;
			
            //return response()->json(['status' => 'ERROR', 'message' => $check->message]);
        }
		
        
        $state = DB::table('tbl_eko_state')->get();
		 $tbl_eko_category = DB::table('tbl_eko_category')->get();
		 
		$tbl_eko_useronboad = DB::table('tbl_eko_useronboad')
    ->where('user_id', session('uid'))
    ->first(); //   return single record or null	
		 
		 if ($tbl_eko_useronboad && !empty($tbl_eko_useronboad->user_code) && $tbl_eko_useronboad->step!=2 ) {
			return redirect()->route('ekaeps');
		}
		 
	
	
	
	
	
	
 $raw_key =  "MIGfMA0GCSqGSIb3DQEBAQUAA4GNADCBiQKBgQCaFyrzeDhMaFLx+LZUNOOO14Pj9aPfr+1WOanDgDHxo9NekENYcWUftM9Y17ul2pXr3bqw0GCh4uxNoTQ5cTH4buI42LI8ibMaf7Kppq9MzdzI9/7pOffgdSn+P8J64CJAk3VrVswVgfy8lABt7fL8R6XReI9x8ewwKHhCRTwBgQIDAQAB";

// Add PEM headers
$public_key_pem = "-----BEGIN PUBLIC KEY-----\n" . chunk_split(trim($raw_key), 64, "\n") . "-----END PUBLIC KEY-----";

// Load the key
$public_key_obj = openssl_pkey_get_public($public_key_pem);

if (!$public_key_obj) {
    die('❌ Failed to load public key');
}

 $aadhar_no = $tbl_eko_useronboad->aadhar;

$encrypted = null;
$success = openssl_public_encrypt($aadhar_no, $encrypted, $public_key_obj);

if (!$success) {
    die("❌ Encryption failed");
}

$encoded_encrypted_aadhar = base64_encode($encrypted);
//echo "✅ Encrypted Aadhaar: $encoded_encrypted_aadhar";
	
	
	
	
	
	
		 
		  
 $key = "fdf639b8-412b-4ecd-87f9-bdf1fd1c1189";
    $encodedKey = base64_encode($key);
      $secret_key_timestamp = (int)(round(microtime(true) * 1000));
    $signature = hash_hmac('SHA256', $secret_key_timestamp, $encodedKey, true);
     $secret_key = base64_encode($signature);


/*echo 'initiator_id='.$tbl_eko_useronboad->initiator_id.'&customer_id='.$tbl_eko_useronboad->mobile.'&aadhar='.$encoded_encrypted_aadhar.'&user_code='.$tbl_eko_useronboad->user_code.'&latlong='.$tbl_eko_useronboad->latitute.','.$tbl_eko_useronboad->longitute.'';


		  */
		  
		
		
		
		
		$response = Http::withHeaders([
    'developer_key' => $key,
    'secret-key' => $secret_key,
    'secret-key-timestamp' =>$secret_key_timestamp,
    'Content-Type' => 'application/x-www-form-urlencoded',
])->withBody(
    http_build_query([
        'initiator_id' => $tbl_eko_useronboad->initiator_id,
        'customer_id' => $tbl_eko_useronboad->mobile,
        'aadhar' => $encoded_encrypted_aadhar,
        'user_code' => $tbl_eko_useronboad->user_code,
        'latlong' => $tbl_eko_useronboad->latitute.','.$tbl_eko_useronboad->longitute,
    ]),
    'application/x-www-form-urlencoded'
)->get('https://neelpe.co.in/api/service/v1/aeps/otp');

$response = $response->json(); // If you want array format
// OR
// $data = json_decode($response); // If you want object

//sdd($data); // Dump response

		
		
		
		  
		  

		  
		  
		 
		 
        // return $results;
        $data = [ 'state'=>$state,'category'=>$tbl_eko_category,'status'=>$status,'message'=>$message,'useronboad'=>$tbl_eko_useronboad,
		'apiresponse'=>$response];
		
		
		
		
		
        return view('ekoaeps.ekyc',$data);
		
		
		
		
		
    }
	
	
	
	public function Aepsotpverify(Request $request)
    {
		
		$uid = session('uid');
		
		 
		
		 $check = $this->checkservice('credit_card', $uid);
		 
		 $status = '';
		 $message ='';
		 
        if ($check->status == 'ERROR') {
			
			$status = 'ERROR';
			$message = $check->message;
			
            //return response()->json(['status' => 'ERROR', 'message' => $check->message]);
        }
		
        
      
		$tbl_eko_useronboad = DB::table('tbl_eko_useronboad')
    ->where('user_id', session('uid'))
    ->first(); //   return single record or null	
		 
		 
	
	
	
	
	
 $raw_key =  "MIGfMA0GCSqGSIb3DQEBAQUAA4GNADCBiQKBgQCaFyrzeDhMaFLx+LZUNOOO14Pj9aPfr+1WOanDgDHxo9NekENYcWUftM9Y17ul2pXr3bqw0GCh4uxNoTQ5cTH4buI42LI8ibMaf7Kppq9MzdzI9/7pOffgdSn+P8J64CJAk3VrVswVgfy8lABt7fL8R6XReI9x8ewwKHhCRTwBgQIDAQAB";

// Add PEM headers
$public_key_pem = "-----BEGIN PUBLIC KEY-----\n" . chunk_split(trim($raw_key), 64, "\n") . "-----END PUBLIC KEY-----";

// Load the key
$public_key_obj = openssl_pkey_get_public($public_key_pem);

if (!$public_key_obj) {
    
	 return response()->json([
        'status' => 'ERROR',
        'msg'    => 'Failed to load public key'
    ]);
	
}

 $aadhar_no = $tbl_eko_useronboad->aadhar;

$encrypted = null;
$success = openssl_public_encrypt($aadhar_no, $encrypted, $public_key_obj);

if (!$success) {
   
	
	  return response()->json([
        'status' => 'ERROR',
        'msg'    => 'Encryption failed'
    ]);
	 return response()->json([
        'status' => 'ERROR',
         'message'    => $errorMsg,
   			 'eko_response' => $data,
		 'redurl' => null
    ]);
	
	
	
	
}

$encoded_encrypted_aadhar = base64_encode($encrypted);
//echo "✅ Encrypted Aadhaar: $encoded_encrypted_aadhar";
	
	
	
	
	
	
		 
		  
 $key = "fdf639b8-412b-4ecd-87f9-bdf1fd1c1189";
    $encodedKey = base64_encode($key);
      $secret_key_timestamp = (int)(round(microtime(true) * 1000));
    $signature = hash_hmac('SHA256', $secret_key_timestamp, $encodedKey, true);
     $secret_key = base64_encode($signature);


/*echo 'initiator_id='.$tbl_eko_useronboad->initiator_id.'&customer_id='.$tbl_eko_useronboad->mobile.'&aadhar='.$encoded_encrypted_aadhar.'&user_code='.$tbl_eko_useronboad->user_code.'&latlong='.$tbl_eko_useronboad->latitute.','.$tbl_eko_useronboad->longitute.'';


		  */
		  
		
		
		
		
		$response = Http::withHeaders([
    'developer_key' => $key,
    'secret-key' => $secret_key,
    'secret-key-timestamp' =>$secret_key_timestamp,
    'Content-Type' => 'application/x-www-form-urlencoded',
])->withBody(
    http_build_query([
        'initiator_id' => $tbl_eko_useronboad->initiator_id,
        'customer_id' => $tbl_eko_useronboad->mobile,
        'aadhar' => $encoded_encrypted_aadhar,
        'user_code' => $tbl_eko_useronboad->user_code,
        'otp' => $request->otp, 
		'otp_ref_id' => $request->otp_ref_id,
		'reference_tid' => $request->reference_tid,
		
    ]),
    'application/x-www-form-urlencoded'
)->get('https://neelpe.co.in/api/service/v1/aeps/otp/verify');

$response = $response->json(); // If you want array format
// OR
// $data = json_decode($response); // If you want object

//sdd($data); // Dump response

		
		
		
if (
    isset($data['status'], $data['response_status_id']) &&
    $data['status'] === 0 &&
    $data['response_status_id'] === 0
) {
    return response()->json([
        'status' => 'SUCCESS',
        'msg'    => 'User Validation successful',
        'eko_response' => $data,
        'redurl' => route('ekoaeps.Biometricverify')
    ]);
} else {
    return response()->json([
        'status' => 'FAILED',
        'msg'    => $data['message'] ?? 'Validation failed',
        'eko_response' => $data
    ]);
}
		  
 
		
		
		
		
    }
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
public function getCurlValue($filename, $contentType, $postname)
{
    // PHP 5.5 introduced a CurlFile object that deprecates the old @filename syntax
    // See: https://wiki.php.net/rfc/curl-file-upload
    if (function_exists('curl_file_create')) {
        return curl_file_create($filename, $contentType, $postname);
    }

    // Use the old style if using an older version of PHP
    $value = "@{$filename};filename=" . $postname;
    if ($contentType) {
        $value .= ';type=' . $contentType;
    }

    return $value;
}
	
public function onboardAeps(Request $request)
{
    $validated = $request->validate([
        'shop_type' => 'required|not_in:0',
        //'modelname' => 'required|not_in:0',
        //'devicenumber' => 'required',
       // 'aadhar' => 'required',
        'state_id' => 'required|not_in:0',
        'city' => 'required',
        'line' => 'required',
        'pincode' => 'required',

        //'office_state_id' => 'required|not_in:0',
        //'office_city' => 'required',
       // 'office_line' => 'required',
        //'office_pincode' => 'required',

        //'pan_card' => 'required|file|mimes:jpeg,jpg,png,pdf|max:2048',
        //'aadhar_front' => 'required|file|mimes:jpeg,jpg,png,pdf|max:2048',
        //'aadhar_back' => 'required|file|mimes:jpeg,jpg,png,pdf|max:2048',
    ]);

$uid = session('uid');

 $state = DB::table('tbl_eko_state')->where('id', session('uid'))
    ->first(); //   return single record or null

 

$tbl_eko_category = DB::table('tbl_eko_category')->where('shop_id', $request->shop_type) ->first(); //   return single record or null
		 
$tbl_eko_state = DB::table('tbl_eko_state')->where('stateid', $request->state_id) ->first(); //   return single record or null
			 
 $shopName = $tbl_eko_category ? $tbl_eko_category->name : null;
$stateName = $tbl_eko_state ? $tbl_eko_state->name : null;

 

$tbl_user = DB::table('users')->where('id', $uid)->first();

$username = $tbl_user ? $tbl_user->username : null;








    
	$uploadPath = public_path('uploads/aeps');

// Ensure the directory exists
if (!file_exists($uploadPath)) {
    mkdir($uploadPath, 0755, true);
}

// Get original filenames with timestamps to avoid conflict
//$panCardName = time() . '_pan.' . $request->file('pan_card')->getClientOriginalExtension();
//$aadharFrontName = time() . '_aadhar_front.' . $request->file('aadhar_front')->getClientOriginalExtension();
//$aadharBackName = time() . '_aadhar_back.' . $request->file('aadhar_back')->getClientOriginalExtension();

// Move the files
//$request->file('pan_card')->move($uploadPath, $panCardName);
//$request->file('aadhar_front')->move($uploadPath, $aadharFrontName);
//$request->file('aadhar_back')->move($uploadPath, $aadharBackName);


	//$cfile1 = $this->getCurlValue($panCardName,'image/jpeg','pen_01.jpg');
	//$cfile2 = $this->getCurlValue($aadharFrontName,'image/jpeg','ad_front_01.jpg');
//$cfile3 = $this->getCurlValue($aadharBackName,'image/jpeg','addhar_back_01.jpg');
	
 
	
	
	
	// Paths you can save to DB
//$panCardPath = 'uploads/' . $panCardName;
//$aadharFrontPath = 'uploads/' . $aadharFrontName;
//$aadharBackPath = 'uploads/' . $aadharBackName;
	
	
 

  // Encode the address array as JSON
    $addressArray = [
        'pincode'   => $request->pincode,
        //'state_id'  => $stateName,
        'city'      => $request->city,
        'line'      => $request->line,
        'state'     => $stateName,
        'district'  => $request->district,
        'area'      => $request->area,
    ];
    $myaddress = json_encode($addressArray);
	//dd( $myaddress);

	

    // Prepare authentication values
    $key = "fdf639b8-412b-4ecd-87f9-bdf1fd1c1189";
    $encodedKey = base64_encode($key);
    $secret_key_timestamp = (int)(round(microtime(true) * 1000));
    $signature = hash_hmac('SHA256', $secret_key_timestamp, $encodedKey, true);
    $secret_key = base64_encode($signature);

    // Prepare POST data (URL-encoded)
    $postFields = http_build_query([
        'initiator_id'      => '9828595961',
        'pan_number'        => $request->pan_number,
        'mobile'            => $request->mobile,
        'first_name'        => $request->first_name,
        'last_name'         => $request->last_name,
        'email'             => $request->email,
        'residence_address' => $myaddress,
        'dob'               => $request->dob,
        'shop_name'         => $request->shop_type ?? 'My Shop',
    ]);
	
	
	//echo dd($postFields);

    // Initialize cURL
    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_URL            => 'https://neelpe.co.in/api/service/v1/user/onboard',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING       => '',
        CURLOPT_MAXREDIRS      => 10,
        CURLOPT_TIMEOUT        => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST  => 'PUT',
        CURLOPT_POSTFIELDS     => $postFields,
        CURLOPT_HTTPHEADER     => [
            'Content-Type: application/x-www-form-urlencoded',
            'developer_key: ' . $key,
            'secret-key: ' . $secret_key,
            'secret-key-timestamp: ' . $secret_key_timestamp,
        ],
    ]);

    // Execute cURL and capture response
    $response = curl_exec($curl);

    // Handle cURL errors
    if (curl_errno($curl)) {
        return response()->json([
            'status' => 'ERROR',
            'msg'    => 'cURL Error: ' . curl_error($curl),
        ], 500);
    }

    curl_close($curl);

    $data = json_decode($response, true);
	//dd($data );

   // Check for success conditions
if (isset($data['status']) && $data['status'] === 0 && ($data['message'] === 'User onboarding successfull' || $data['message'] === 'This user already exist'))
 {
	 
	 
	 // First, check if Aadhaar already exists
$existing = DB::table('tbl_eko_useronboad')
    ->where('aadhar', $request->aadhar)
    ->first();

if ($existing) {
    return response()->json([
        'status' => 'ERROR',
        'msg'    => 'Aadhaar already used by another user.'
    ]);
}
	 

    // Insert into database
       // Insert data directly into tbl_eko_category
   DB::table('tbl_eko_useronboad')->insert([
        'user_id'            => $uid,
		 'username'            => $username,
        'shop_type'          => $request->shop_type,
		'pan_number'          => $request->pan_number,
		'mobile'          => $request->mobile,
		
        'modelname'          => $request->modelname,
        'devicenumber'       => $request->devicenumber,
        'aadhar'             => $request->aadhar,
        'state_id'           => $request->state_id,
        'city'               => $request->city,
        'line'               => $request->line,
        'pincode'            => $request->pincode,
		
		
		
		
       /// 'office_state_id'    => $request->office_state_id,
       // 'office_city'        => $request->office_city,
        //'office_line'        => $request->office_line,
        //'office_pincode'     => $request->office_pincode,
       // 'pan_card_image'      => $panCardPath,
       // 'aadhar_front_image'  => $aadharFrontPath,
        //'aadhar_back_image'   => $aadharBackPath,
        'created_at'         => now(),
        'updated_at'         => now(),
		 'shop_name'         => $request->shop_type,
		'state_name'         => $stateName,
		
		'pan_number'         => $request->pan_number,
		'mobile'         => $request->mobile,
		'first_name'         => $request->first_name,
		'middle_name'         => $request->middle_name,
		'last_name'         => $request->last_name,
		'email'         => $request->email,
		'dob'         => $request->dob,
		'district'         => $request->district,
		'area'         => $request->area,
		
		'user_code'         => $data['data']['user_code'],
		'initiator_id'         => $data['data']['initiator_id'],
		
		'step'         => 1,
		
		'api_response'         => json_encode($data),
		
		
		
    ]);
	
	
	
	
	
	
    return response()->json([
        'status' => 'SUCCESS',
        'msg'    => 'User onboarded and saved successfully',
        'eko_response' => $data,
		 'redurl' => route('activateaeps')
    ]);
} else {
    // Handle failed response
    return response()->json([
        'status' => 'ERROR',
        'msg'    => $data['message'] ?? 'Unknown error occurred',
        'eko_response' => $data,
		 'redurl' => null
    ]);
}

  
	
	
	
	
	
	
	
	
	
	
 ;
}
	
	
	
  public function activateaeps()
    {
		
		$uid = session('uid');
		
		
		 $check = $this->checkservice('credit_card', $uid);
		 
		 $status = '';
		 $message ='';
		 
        if ($check->status == 'ERROR') {
			
			$status = 'ERROR';
			$message = $check->message;
			
            //return response()->json(['status' => 'ERROR', 'message' => $check->message]);
        }
		
        
        $state = DB::table('tbl_eko_state')->get();
	  $tbl_eko_category = DB::table('tbl_eko_category')->get();
		 
		$tbl_eko_useronboad = DB::table('tbl_eko_useronboad')
    ->where('user_id', session('uid'))
    ->first(); //   return single record or null	
		 
		 
		 
        // return $results;
        $data = [ 'state'=>$state,'category'=>$tbl_eko_category,'status'=>$status,'message'=>$message,'useronboad'=>$tbl_eko_useronboad];
		
		if ($tbl_eko_useronboad) {
			
			$user_code = $tbl_eko_useronboad->user_code;
			if($user_code!="")
			{
				 return view('ekoaeps.activateservice',$data);
				
			}
			else { route('ekaeps'); }
			
			 
			 
			 
		} else {
			
			
			 
			 route('ekaeps');
			 
			 
		}
		
       
		
		
		
		
		
    }
	


public function EkoActivateAeps(Request $request)
{
    $validated = $request->validate([
        'shop_type' => 'required|not_in:0',
        'modelname' => 'required|not_in:0',
         'devicenumber' => 'required',
       // 'aadhar' => 'required',
       // 'state_id' => 'required|not_in:0',
       // 'city' => 'required',
       // 'line' => 'required',
       // 'pincode' => 'required',

        //'office_state_id' => 'required|not_in:0',
        //'office_city' => 'required',
       // 'office_line' => 'required',
        //'office_pincode' => 'required',

      'pan_card' => 'required|file|mimes:jpeg,jpg,png,pdf|max:2048',
      'aadhar_front' => 'required|file|mimes:jpeg,jpg,png,pdf|max:2048',
       'aadhar_back' => 'required|file|mimes:jpeg,jpg,png,pdf|max:2048',
    ]);

$uid = session('uid');


$tbl_eko_useronboad = DB::table('tbl_eko_useronboad')
    ->where('user_id', session('uid'))
	  
    ->first(); //   return single record or null	


if (!$tbl_eko_useronboad) {
    return response()->json([
        'status' => 'ERROR',
        'msg'    => 'Sorry User is not found.'
    ]);
}
	 








 $state = DB::table('tbl_eko_state')->where('id', session('uid'))
    ->first(); //   return single record or null

 

$tbl_eko_category = DB::table('tbl_eko_category')->where('shop_id', $request->shop_type) ->first(); //   return single record or null
		 
$tbl_eko_state = DB::table('tbl_eko_state')->where('stateid', $request->state_id) ->first(); //   return single record or null
			 
 $shopName = $tbl_eko_category ? $tbl_eko_category->name : null;
$stateName = $tbl_eko_state ? $tbl_eko_state->name : null;

 

$tbl_user = DB::table('users')->where('id', $uid)->first();

$username = $tbl_user ? $tbl_user->username : null;








    
	$uploadPath = public_path('uploads/aeps');

// Ensure the directory exists
if (!file_exists($uploadPath)) {
    mkdir($uploadPath, 0755, true);
}

 $uploadPath = public_path('uploads'); // Absolute path

// Get unique filenames
$timestamp = time();
$panCardName = $timestamp . '_pan.' . $request->file('pan_card')->getClientOriginalExtension();
$aadharFrontName = $timestamp . '_aadhar_front.' . $request->file('aadhar_front')->getClientOriginalExtension();
$aadharBackName = $timestamp . '_aadhar_back.' . $request->file('aadhar_back')->getClientOriginalExtension();

// Move files to destination
$request->file('pan_card')->move($uploadPath, $panCardName);
$request->file('aadhar_front')->move($uploadPath, $aadharFrontName);
$request->file('aadhar_back')->move($uploadPath, $aadharBackName);

// Absolute file paths
$panCardFullPath = $uploadPath . '/' . $panCardName;
$aadharFrontFullPath = $uploadPath . '/' . $aadharFrontName;
$aadharBackFullPath = $uploadPath . '/' . $aadharBackName;

// Create CURLFile objects
$cfile1 = new \CURLFile($panCardFullPath, 'image/jpeg', 'pen_01.jpg');
$cfile2 = new \CURLFile($aadharFrontFullPath, 'image/jpeg', 'ad_front_01.jpg');
$cfile3 = new \CURLFile($aadharBackFullPath, 'image/jpeg', 'addhar_back_01.jpg');

// Optionally save relative paths to DB
$panCardPath = 'uploads/' . $panCardName;
$aadharFrontPath = 'uploads/' . $aadharFrontName;
$aadharBackPath = 'uploads/' . $aadharBackName;
	
	
 

  // Encode the address array as JSON
    $addressArray = [
	 'line'      =>$tbl_eko_useronboad->line,
	  'city'      => $tbl_eko_useronboad->city,
		'state_id'  => $tbl_eko_useronboad->state_id,
		 'state'     => $tbl_eko_useronboad->state_name,
        'pincode'   =>$tbl_eko_useronboad->pincode,
        
       
       
        
    ];
    $myaddress = json_encode($addressArray);
	//dd( $myaddress);

	

    // Prepare authentication values
    $key = "fdf639b8-412b-4ecd-87f9-bdf1fd1c1189";
    $encodedKey = base64_encode($key);
    $secret_key_timestamp = (int)(round(microtime(true) * 1000));
    $signature = hash_hmac('SHA256', $secret_key_timestamp, $encodedKey, true);
    $secret_key = base64_encode($signature);

    // Prepare POST data (URL-encoded)
   
	
	//echo dd($postFields);


$latitude = $request->query('latitude');
$longitude = $request->query('longitude');


    // Initialize cURL
      $post = array (
              'pan_card' => $cfile1,
			  'aadhar_front' => $cfile2,
			  'aadhar_back' => $cfile3,
			  'form-data' => 'service_code=43&initiator_id='.$tbl_eko_useronboad->initiator_id.'&user_code='.$tbl_eko_useronboad->user_code.'&devicenumber=123234234234234&modelname=Morpho&latlong='.$latitude.','.$longitude.'&aadhar='.$tbl_eko_useronboad->aadhar.'&account=10152197601&ifsc=IDFB0043415&office_address='.$myaddress.'&address_as_per_proof='.$myaddress,
			  ); 
			  
			  
			  
	 //	dd($post )	;
		//exit;
		  
			  
	
 

$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://neelpe.co.in/api/service/v1/user/service/activate',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'PUT',
  CURLOPT_POSTFIELDS => array('form-data' => 'initiator_id='.$tbl_eko_useronboad->initiator_id.'&user_code='.$tbl_eko_useronboad->user_code.'&devicenumber='.$request->devicenumber.'&modelname='.$request->modelname.'&account=10152197601&ifsc=IDFB0043415&aadhar='.$request->aadhar.'&shop_type='.$request->shop_type.'&service_code=43&latlong='.$request->latitude.','.$request->longitude.'&address_as_per_proof='.$myaddress.'&office_address='.$myaddress.'','pan_card'=>$cfile1,'aadhar_front'=> $cfile2,'aadhar_back'=> $cfile3),
  CURLOPT_HTTPHEADER => array(
    'Cache-Control: no-cache',
    'developer_key:'.$key,
    'secret-key:'.$secret_key,
    'secret-key-timestamp:'.$secret_key_timestamp,
    'Cookie: JSESSIONID=6985B1E66B2E848D8F1CF0BDC1A566E1'
  ),
));

$response = curl_exec($curl);
// ✅ cURL error handling
if (curl_errno($curl)) {
    $error_message = curl_error($curl);
    curl_close($curl); // Close the handle before returning
    return response()->json([
        'status' => 'ERROR',
        'msg'    => 'cURL Error: ' . $error_message,
    ], 500);
}



$data = json_decode($response, TRUE);

 

 







   // Check for success conditions
if (isset($data['status']) && $data['status'] === 0 )
 {
	 
	 
	 // First, check if Aadhaar already exists
 

    // Insert into database
       // Insert data directly into tbl_eko_category
 DB::table('tbl_eko_useronboad')
    ->where('user_id', session('uid'))
    ->update([
        'modelname'             => $request->modelname,
		
		'latitute'             => $request->latitude,
		
		'longitute'             => $request->longitude,
		'aadhar'             => $request->aadhar,
		
        'devicenumber'          => $request->devicenumber,
        'pan_card_image'        => $panCardPath,
        'aadhar_front_image'    => $aadharFrontPath,
        'aadhar_back_image'     => $aadharBackPath,
        'updated_at'            => now(),
        'step'                  => 2,
        'activate_api_response' => json_encode($data),
    ]);

	
	
	
	
	
	
    return response()->json([
        'status' => 'SUCCESS',
        'msg'    => 'User AEPS Service Activate',
        'eko_response' => $data,
		 'redurl' =>  route('ekoaeps.aepsekyc')
		 
		  
    ]);
} else {
	
	// Extract error message
$errorMsg = $data['message'] ?? 'Unknown error occurred';

// Check for validation error
if (!empty($data['invalid_params']) && is_array($data['invalid_params'])) {
    // Join all validation errors into one string
    $validationErrors = implode(' ', array_values($data['invalid_params']));
    $errorMsg .= ' - ' . $validationErrors;
}

	
    // Handle failed response
    return response()->json([
        'status' => 'ERROR',
         'message'    => $errorMsg,
   			 'eko_response' => $data,
		 'redurl' => null
    ]);
}

  
	
	
	
	
	
	
	
	
	
	
 ;
}
	
   
	
	
	
	
	
	
}
