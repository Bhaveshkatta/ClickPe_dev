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
 


class creditcardController extends Controller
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
		
        
        $results = DB::table('credit_card_bank')->get();
        // return $results;
        $data = [ 'results'=>$results,'status'=>$status,'message'=>$message];
		
		
		
        return view('creditcard.index',$data);
		
		
		
		
		
    }
     
    public function fetchBill(Request $res)
    {
        
        $data = $res->all();
        $getDetails = DB::table('bbpsnewop')->where('id',$data['billerId'])->first();
        $rules = [
        'baseparam' => [],
        'param1' => [],
        'param2' => [],
        'param3' => [],
    ];
    $rules['baseparam'][] = 'required';
    $rules['baseparam'][] = 'regex:' . '/'.$getDetails->regex.'/';
    
    if ($getDetails->ad1_name != null) {
        $rules['param1'][] = 'required';
        $rules['param1'][] = 'regex:' . '/'.$getDetails->ad1_regex.'/';
    }
    if ($getDetails->ad2_name != null) {
        $rules['param2'][] = 'required';
        $rules['param2'][] = 'regex:' . '/'.$getDetails->ad2_regex.'/';
    }
    if ($getDetails->ad3_name != null) {
        $rules['param3'][] = 'required';
        $rules['param3'][] = 'regex:' . '/'.$getDetails->ad3_regex.'/';
    }
    $messages = [
        'baseparam.required' => $getDetails->displayname.' is required.',
        'baseparam.regex' => $getDetails->displayname.' does not match the required pattern.',
        'param1.required' => $getDetails->ad1_d_name.' is required.',
        'param1.regex' => $getDetails->ad1_d_name.' does not match the required pattern.',
        'param2.required' => $getDetails->ad2_d_name.' is required.',
        'param2.regex' => $getDetails->ad2_d_name.' does not match the required pattern.',
        'param3.required' => $getDetails->ad3_d_name.' is required.',
        'param3.regex' => $getDetails->ad3_d_name.' does not match the required pattern.',
    ];
    $validator = Validator::make($data, $rules,$messages);
    if ($validator->fails()) {
            $errors = $validator->errors();
            return response()->json(['status'=>'ERROR','data' => $errors], 200);
        }
    $uid = session('uid');
    $check = $this->checkservice('bbps',$uid);
    if($check->status == 'ERROR')
    return response()->json(['status'=>'INFO','message'=>$check->message]);
    $api_key = DB::table('settings')->where('name','api_key')->first()->value;
    $url = 'https://neelpe.co.in/api/service/v1/bbps/fetchbill';
    $hash = $api_key.",".$data['baseparam'].",".$data['billerId'];
    $hash = hash('sha512',$hash);
    $sendingdata = [
        "api_key" => $api_key,
        "canumber" => $data['baseparam'],
        "opid" => $data['billerId'],
        $getDetails->ad1_name => $data['param1'],
        $getDetails->ad2_name => $data['param2'],
        $getDetails->ad3_name => $data['param3'],
        "hash" => $hash
        ];
      
        // return json_encode($sendingdata);
    $response = $this->callApi($url,'POST',json_encode($sendingdata),'p');
   /* return $response;*/
    $response = json_decode($response);
    if($response->status == 'ERROR')
    {
        return response()->json(['status'=>'INFO','message'=>$response->msg]);
    }
    $billdata = $response->billdata;
    session()->put('fetchData',$billdata);
    $fetchdata = array(
        'message' =>$response->msg,
        'name' => $billdata->name,
        'paramname' => $getDetails->displayname,
        'paramvalue' => $data['baseparam'],
        'item1' => 'Bill Date',
        'item1value' => $billdata->billdate,
        'item2' => 'Due Date',
        'item2value' => $billdata->duedate,
        'item3' => 'Amount',
        'item3value' => $billdata->amount,
        'support' => DB::table('settings')->where('name','cemail')->first()->value,
        );
    return response()->json(['status'=>'SUCCESS','view'=>view('receipt.bbpsFetch',$fetchdata)->render()]);
    
    }
    
    public function payBill(Request $res)
    {
        $uid = session('uid');
        $amount = $res->amount;
        $billerbank = $res->bank;
		
       $cardno = preg_replace('/\s+/', '', $res->cardno);
	   
        $check = $this->checkservice('credit_card',$uid);
        if($check->status == 'ERROR')
        return response()->json(['status'=>'INFO','message'=>$check->message]);
		
		
		$chargemtb = DB::table('creditcard_charges')
                        ->where('user_id', $uid)
                        ->whereRaw('? BETWEEN CAST(SUBSTRING_INDEX(`range`, "_", 1) AS UNSIGNED) 
                                         AND CAST(SUBSTRING_INDEX(`range`, "_", -1) AS UNSIGNED)', [$amount])
                        ->first();

                    if (!$chargemtb) {
                        return response()->json([
                            'status' => 'error',
                            'message' => ' Charges Not Set Please Contact Admin .'
                        ]);
                    } else {
                        $charge = ($chargemtb->mtb_charges_type == 'flat') ? $chargemtb->mtb_charges : 
                                  ($amount * $chargemtb->mtb_charges) / 100;
                               $famount = $amount + $charge;
                               
                       
                    }
		
		
		
		
		
		
		
		
		
        $wallet = $this->checkwallet($uid);
        if($wallet < $famount)
        return response()->json(['status'=>'ERROR','message'=>'Insufficient fund in your wallet please recharge your wallet!!'],200);
        
       // $temptxnid = 'CC'.rand(1000000000,9999999999);
		
		 $temptxnid = $ord_id = $uid . date('ymhs') . rand(10000, 99999);
		
		
        #Transaction entry
		
	 $userdetails = DB::table('users')->where('id',session('uid'))->first();	
		
		//dd($billerbank);
		
		
		
		$data = DB::table('credit_card_bank')->where('bank_id', $billerbank)->first();

		$staticIfsc = $data->static_ifsc;
		$bank_name = $data->bank_name;

		//credit_card_bank
		
		
		 $insertdata = array(
									 'user_id' => $userdetails->username,
									 'last_wallet_bal' => $userdetails->wallet,
									 'payoutId' => $ord_id,
									 'mobileNo' => $userdetails->phone,
									 'customerId' => $billerbank,
									 'userId' => $uid,
									 'txnAmount' => $amount,
									 'accountNo' => $cardno,
									 'ifscCode'=>$staticIfsc,
									 'accountHolderName' =>$bank_name,
									 'txnType' => 'IMPS',
									 'aggregatorId' =>$ord_id,
									 'txnStatus' => 'PENDING',
									 'bankRefNo' => 0,
									 'spkRefNo' => 0,
									 'bankStatus' => 0,
									'statusCode' => 0,
									 'statusDesc' =>'PENDING',
									 'orderRefNo' =>$ord_id,
									 'customerName' => 0,
									 'aggregtorName' => 0,
									 'emailId' => 0,
									 'txncharge' =>$charge,
									 'bankname' =>$bank_name
									 );
								 DB::table('adv_credit_card_txn_report')->insert($insertdata);
		
		
		
	/*	
        $txnEntry = array(
            'uid' => session('uid'),
            'txnid' => $temptxnid,
            'status' => 'PENDING',
            'amount' => $amount,
            'response' => '',
            'canumber' => $baseparam,
            'boperator' => $billerId,
            );
        $this->insertdata('bbpstxn',$txnEntry);
		
		
		*/
		
		
		$temptxnid = $ord_id;
		
        #debit section
        $this->debitEntry($uid,'Credit Card',$temptxnid,$famount);
		
		
		 	// Initializing key in some variable. You will receive this key from Eko via email
$key = "fdf639b8-412b-4ecd-87f9-bdf1fd1c1189";

// Encode it using base64
$encodedKey = base64_encode($key);

// Get current timestamp in milliseconds since UNIX epoch as STRING
// Check out https://currentmillis.com to understand the timestamp format
$secret_key_timestamp = (int)(round(microtime(true) * 1000));

// Computes the signature by hashing the salt with the encoded key 
$signature = hash_hmac('SHA256', $secret_key_timestamp, $encodedKey, true);

// Encode it using base64
$secret_key = base64_encode($signature);

//Display
// echo "secret-key: " . $secret_key. "\n";
// echo "secret-key-timestamp: " . $secret_key_timestamp . "\n";
 
 
 
		
        #api call
		//https://neelpe.co.in/api/service/v1/user/service/activate
		
		
		 $curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://neelpe.co.in/api/service/v1/settlement',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS => 'initiator_id=9828595961&amount='.$amount.'&payment_mode=5&client_ref_id='.$ord_id.'&recipient_name=neepal&ifsc='.$staticIfsc.'&account='.$cardno.'&service_code=45&sender_name=neelpe&source=NEWCONNECT&tag=Logistic&beneficiary_account_type=1',
  CURLOPT_HTTPHEADER => array(
     "developer_key: b56cc47ac93dcb946ba7611d3c9da8a8",
											"secret-key: ".$secret_key."",
											"secret-key-timestamp: ".$secret_key_timestamp."",
											"Content-Type: application/x-www-form-urlencoded" 
  ),
));

$response_result = curl_exec($curl);

curl_close($curl);
		
		     
  $response = json_decode($response_result);
  
		
/* return response()->json([
    'status' => 'SUCCESS',
    'eko_response' => $response
]);
		 */
         
         
 if ($response->status == 0 && $response->response_status_id == 0) 
        {  
            $txnid = $ord_id;
            $txnEntry = array(
                
                
				  'orderRefNo' => $response->data->client_ref_id,
				   'statusDesc' => $response->message,
				  
                'txnStatus' => $response->data->txstatus_desc,
				
				
                'response' => json_encode($response),
                );
            $this->updateData('adv_credit_card_txn_report','payoutId',$temptxnid,$txnEntry);
			
			
			
            $this->updateData('wallet','txnid',$temptxnid,['txnid'=>$txnid]);
			
            #for giving commission
            $commissionAmount = 0;
            if($amount >= 100)
            {
                $getCommrow = DB::table('bbps')->where('package',$userdetails->package)->where('opid',22)->first();
				
				$getDetails = DB::table('bbpsincat')->where('id',22)->first();
				
				
				
                if($getCommrow == '' || $getCommrow == null)
                return;
                if($getCommrow->percent == 1)
                {
					
					 
                    $commissionAmount = ($famount * $getCommrow->amount) /100;
                    
					
					
					
					
                }
                else
                {
                    
                        $commissionAmount = $getCommrow->amount;
                     
					
                }
                $this->creditEntry($uid,'Creditcard-COMMISSION',$txnid,$commissionAmount);
            }
			
			
			
			
            $getCommrow = DB::table('bbpsincat')->where('cat_key','C22')->first();
			
			
            $this->distributeComm($uid,'Creditcard-COMMISSION','bbps',$amount,$txnid,$getCommrow->id);
            $data = array(
                'date' => Carbon::now()->format('Y-m-d H:i:s'),
                'name' => $userdetails->username,
                'txnid' => $txnid,
                'status' => $response->message,
                'item1' => 'Creditcard',
                'item2' => 'Creditcard-COMMISSION',
                'amount1' => $amount,
                'amount2' => $commissionAmount,
                'total' => $amount - $commissionAmount,
                'support' => DB::table('settings')->where('name','cemail')->first()->value,
                );
            return response()->json(['status'=>'SUCCESS','view'=>view('receipt.bbps',$data)->render(),'closing'=>$wallet+$commissionAmount - $amount],200);
        }
        else
        {
            if(isset($response->data->client_ref_id))
            {
                $txnid = $ord_id;
				
                $txnEntry = array(
                    'user_id' => session('uid'),
                    'payoutId' => $txnid,
                    'statusDesc' =>$response->message,
                    'response' => json_encode($response),
                    );
                $this->updateData('adv_credit_card_txn_report','payoutId',$temptxnid,$txnEntry);
				
                $this->updateData('wallet','txnid',$temptxnid,['txnid'=>$txnid]);
				
                $this->creditEntry($uid,'Creditcard-REFUND',$txnid,$famount);
				
            }
            else
            {
				$temptxnid=$ord_id;
				$status = $response->message;
                $this->updateData('adv_credit_card_txn_report','payoutId',$temptxnid,['response' => json_encode($response),'statusDesc'=>$status]);
                $this->creditEntry($uid,'Creditcard-REFUND',$temptxnid,$famount);
            }
            return response()->json(['status'=>'ERROR','message'=>$response->message]);
        }
    }
	
	
	
	
	
	
	
}
