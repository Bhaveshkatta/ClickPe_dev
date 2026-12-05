<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Mail\SendEmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Arr;
use Illuminate\Database\QueryException as Qx;
use Illuminate\Support\Facades\Log;
use \Firebase\JWT\JWT;

class walletppiController extends Controller
{
public function ppiwallet() {
    if (null !== session()->get('uid')) {
        $userId = session()->get('uid');
    } else {
        $userId = null; 
    }
    $ppiUser = DB::table('ppi_user')
                ->where('user_id', $userId) 
                ->first();
     $ppiUserKycCharge = DB::table('ppiuserkyccharges')->where('user_id', $userId)->first();
     
    $merchantCode = $ppiUser ? $ppiUser->merchant_code : null;
    $dataa = DB::table('users')->get();

    return view('ppi/index', compact('userId', 'merchantCode', 'dataa', 'ppiUser','ppiUserKycCharge'));
}

public function ppirefund() {
    if (null !== session()->get('uid')) {
        $userId = session()->get('uid');
    } else {
        $userId = null; 
    }
 
    $txnData = DB::table('ppi_wallet_transactions')
                ->where('user_id', $userId) 
                 ->where('txn_status', 5)
                ->get();
    return view('ppi/ppiRefundIndex',compact('txnData'));
}



protected function WalletppiTokenGen(){
                
        
            function base64url_encode($data){
                    return rtrim(strtr(base64_encode($data),'+/','-'),'=');
                }
                    $key = "UFMw mYjE3NDI1NDkxMTc=";
                    $date = Carbon::now();
                    // Header
                    $header = [
                        'typ' => 'JWT',
                        'alg' => 'HS256'
                    ];
                    $rrid=rand(100000,999999);
                    $payload = [
                        'timestamp' => $date->timestamp, 
                        'partnerId' => 'PS006019',
                        'reqid' => $rrid
                    ];
                
                    $header = json_encode($header);
                    $payload = json_encode($payload);
                
                    $header = base64url_encode($header);
                    $payload = base64url_encode($payload);
                
                    $sign = hash_hmac('SHA256', $header . '.' . $payload, $key, true);
                    $sign = base64url_encode($sign);
                
                    $token = $header . '.' . $payload . '.' . $sign;
                    return $token;
     }


		
		
public function agentadd(Request $request)
{
    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'mobile' => 'required|digits:10',
        'email' => 'required|email',
        'pan_number' => 'required|string|max:10|min:10',
        'firmname' => 'required|string|max:255',
        'address' => 'required|string|max:255',
        'pincode' => 'required|digits:6',
        'state' => 'required|string|max:255',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 'error',
            'message' => 'Validation failed.',
            'errors' => $validator->errors()
        ], 400);
    }

    $user = DB::table('users')->where('id', $request->user_id)->first();

    if (!$user) {
        return response()->json([
            'status' => 'error',
            'message' => 'User not found.',
        ], 404);
    }

    $ppiUserKycCharge = DB::table('ppiuserkyccharges')->where('user_id', $request->user_id)->first();

    if (!$ppiUserKycCharge) {
        return response()->json([
            'status' => 'error',
            'message' => 'No KYC charge found for the user.',
        ], 400);
    }

    if ($user->wallet < $ppiUserKycCharge->charges) {
        return redirect()->route('ppiwallet')->with([
            'status' => 'error',
            'message' => 'Insufficient wallet balance. Please top up your wallet.'
        ]);
    }

    $postData = [
        'name' => $request->name,
        'mobile' => $request->mobile,
        'email' => $request->email,
        'pan_number' => $request->pan_number,
        'firmname' => $request->firmname,
        'address' => $request->address,
        'pincode' => $request->pincode,
        'state' => $request->state
    ];

    \Log::info('Post Data to API:', $postData);

    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://neelpe.co.in/api/service/v1/agentadd',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => $postData,
        CURLOPT_HTTPHEADER => array(
            'Authorization: Bearer 6beec666c6ff3df4052f21e558b7d431',
            'Accept: application/json'
        ),
    ));

    $response = curl_exec($curl);
    if (curl_errno($curl)) {
        \Log::error('CURL Error:', ['error' => curl_error($curl)]);
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to connect to external API.',
            'error' => curl_error($curl)
        ], 500);
    }

    curl_close($curl);

    $responseData = json_decode($response, true);
    \Log::info('API Response:', $responseData);

    if (isset($responseData['details']['status']) && $responseData['details']['status'] === true) {
        try {
            DB::beginTransaction();

            $inserted = DB::table('ppi_user')->insert([
                'user_id' => $request->user_id,
                'name' => $request->name,
                'mobile' => $request->mobile,
                'email' => $request->email,
                'pan_number' => $request->pan_number,
                'firmname' => $request->firmname,
                'address' => $request->address,
                'pincode' => $request->pincode,
                'state' => $request->state,
				 'merchant_code' =>$responseData['merchant_code'],
				
            ]);

            if (!$inserted) {
                throw new \Exception('Failed to insert data into the database.');
            }

            DB::commit();

            \Log::info('Agent added to database:', $postData);

            return redirect()->route('ppiwallet')->with([
                'status' => 'success',
                'message' => 'Agent added successfully!'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            \Log::error('Database Insert Failed:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->route('ppiwallet')->with([
                'status' => 'error',
                'message' => 'Failed to add agent to the database. ' . $e->getMessage()
            ]);
        }
    } else {
        \Log::error('API Response Failed:', $responseData);

        return redirect()->route('ppiwallet')->with([
            'status' => 'error',
            'message' => $responseData['message'] ?? 'API response failed.'
        ]);
    }
}

		
		
public function generateUrl(Request $request)
{
    $userId = session()->get('uid');
    $check = $this->checkservice('ppi', $userId);

    if ($check->status == 'ERROR') {
        return redirect()->back()->with('error', $check->message);
    }

    $merchantCode = $request->merchant_code;
    $refid = strtoupper(uniqid('REF', true));

    // ✅ Instead of calling WalletppiTokenGen(), directly use Bearer token here
    $token = '6beec666c6ff3df4052f21e558b7d431';

    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://neelpe.co.in/api/service/v1/generateurlppi',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => array(
            'merchant_code' => $merchantCode,
           
        ),
        CURLOPT_HTTPHEADER => array(
            'Authorization: Bearer ' . $token
        ),
    ));

    $response = curl_exec($curl);
    curl_close($curl);

    $decodedResponse = json_decode($response, true);

   
	
	if (json_last_error() === JSON_ERROR_NONE) {
    $details = $decodedResponse['details'] ?? null;
    $url = $details['url'] ?? null;
    $encdata = $details['encdata'] ?? null;
    $merchantCode = $details['merchantCode'] ?? $merchantCode;
    $refid = $details['refid'] ?? $refid;

    if ($url) {
        DB::table('ppi_user')
            ->where('merchant_code', $merchantCode)
            ->update([
                'url' => $url,
                'refid' => $refid
            ]);

        return view('ppi.generateUrl', compact('url', 'encdata', 'merchantCode'));
    		} else {
        return view('ppi.generateUrl', [
            'error' => 'No URL returned from the API.',
            'response' => $decodedResponse
        ]);
    }
	 } 
	else 
		{
			return view('ppi.generateUrl', [
				'error' => 'Failed to decode JSON response',
				'message' => json_last_error_msg(),
				'raw' => $response
			]);
		}

	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
}
		
		

 

public function ppicallback(Request $request)
{
    
           $response = file_get_contents('php://input');
           $data = json_decode($response, true);

            DB::table('ppi_callback')->insert(['data' => $response]);
            
 if (isset($data['event']) && $data['event'] === 'DMT-WALLET-MONEY-REMITTER-EKYC') {
    $merchant_code = $data['param']['data']['merchant_code'] ?? null;
    $mobile = $data['param']['data']['mobile'] ?? null;
    $amount = $data['param']['data']['amount'] ?? null;
    $txn_status = $data['param']['data']['txn_status'] ?? null;
    $is_kyc = $data['param']['data']['is_kyc'] ?? null;
    $ackno = $data['param']['data']['ackno'] ?? null;
    $esign_ackno = $data['param']['data']['esign_ackno'] ?? null;
    $refid = strtoupper(date('YmdHis')) . rand(1000, 9999);
    $kyc_remarks = $data['param']['data']['kyc_remarks'] ?? null;

    DB::table('ppi_kyc')->insert([
        'merchant_code' => $merchant_code,
        'mobile' => $mobile,
        'amount' => $amount,
        'txn_status' => $txn_status,
        'is_kyc' => $is_kyc,
        'ackno' => $ackno,
        'esign_ackno' => $esign_ackno,
        'refid' => $refid,
        'kyc_remarks' => $kyc_remarks,
    ]);

    $ppi_user = DB::table('ppi_user')->where('merchant_code', $merchant_code)->first();

    if ($ppi_user) {
        $uid = $ppi_user->user_id;

        if ($txn_status == 2) {
            // Full amount for status 2
            $this->debitEntry($uid, 'PPI-WALLET-MONEY-REMITTER-EKYC', $refid, $amount);
        } elseif ($txn_status == 1) {
            // Half amount for status 1
           // $half_amount = $amount / 2;
			 $half_amount = $amount;
            $this->debitEntry($uid, 'PPI-WALLET-MONEY-REMITTER-EKYC', $refid, $half_amount);
        }
    }

    return response()->json([
        'status' => 200,
        'refid' => $refid,
        'message' => 'Transaction data saved and processed successfully.'
    ], 200);
}


            if (isset($data['event']) && $data['event'] == 'DMT-WALLET-MONEY-BENE-VERIFY') {

    $merchant_code = $data['param']['data']['merchant_code'] ?? null;
    $mobile = $data['param']['data']['mobile'] ?? null;
    $refid = $data['param']['data']['refid'] ?? null;
    $bankname = $data['param']['data']['bankname'] ?? null;
    $benename = $data['param']['data']['benename'] ?? null;
    $account = $data['param']['data']['account'] ?? null;
    $ifsccode = $data['param']['data']['ifsccode'] ?? null;
    $amount = $data['param']['data']['amount'] ?? null;
    $txn_status = $data['param']['data']['txn_status'] ?? null;
    $utr = $data['param']['data']['utr'] ?? null;
    $remarks = $data['param']['data']['remarks'] ?? null;

    // Get user details using merchant_code
    $user = DB::table('ppi_user')->where('merchant_code', $merchant_code)->first();

    if ($user) {
        $user_id = $user->user_id;

  $refid = strtoupper(date('YmdHis')) . rand(1000, 9999);

        $ppiAverify = DB::table('ppiaverify')->where('user_id', $user_id)->first();

        if ($ppiAverify && ($txn_status == 1 || $txn_status == 2)) {
            $charges = $ppiAverify->charges;

            // Get wallet balance
            $wallet_balance = DB::table('users')->where('id', $user_id)->value('wallet');

            // Check if balance is sufficient
            if ($wallet_balance >= $charges) {

                // Only deduct and insert when txn_status == 1
                if ($txn_status == 1) {
                    $this->debitEntry($user_id, 'PPI Account Verify-Charges', $refid, $charges);

                    // Insert into verification table only here
                    DB::table('ppi_bene_verify')->insert([
                        'merchant_code' => $merchant_code,
                        'mobile' => $mobile,
                        'refid' => $refid,
                        'bankname' => $bankname,
                        'benename' => $benename,
                        'account' => $account,
                        'ifsccode' => $ifsccode,
                        'amount' => $amount,
                        'txn_status' => $txn_status,
                        'utr' => $utr,
                        'message' => $remarks,
                    ]);
                }

                return response()->json([
                    'status' => 200,
                    'refid' => $refid,
                    'message' => 'Success'
                ], 200);
            } else {
                return response()->json([
                    'status' => 400,
                    'refid' => $refid,
                    'message' => 'Insufficient wallet balance'
                ], 400);
            }

        } else {
            // No charges found or status not eligible for deduction
            return response()->json([
                'status' => 200,
                'refid' => $refid,
                'message' => 'Success (No charge deduction)'
            ], 200);
        }

    } else {
        return response()->json([
            'status' => 404, 
            'refid' => $refid,
            'message' => 'User not found 123'
        ], 404);
    }
}
       
            if (isset($data['event']) && $data['event'] === 'DMT-WALLET-MONEY-WALLET-LOAD') {
                    $params = $data['param']['data'] ?? [];
            
                    // Extract parameters
                    $merchant_code     = $params['merchant_code'] ?? null;
                    $mobile            = $params['mobile'] ?? null;
                    $amount            = (float) ($params['amount'] ?? 0);
                    $ackno             = $params['ackno'] ?? null;
                    $api_charges       = $params['api_charges'] ?? null;
                    $refid             = $params['refid'] ?? null;
                    $txn_status        = $params['txn_status'] ?? null;
                    $charges           = (float) ($params['charges'] ?? 0);
                    $gst               = (float) ($params['gst'] ?? 0);
                    $opening_balance   = (float) ($params['opening'] ?? 0);
                    $closing_balance   = (float) ($params['closing'] ?? 0);
                    $comm              = (float) ($params['comm'] ?? 0);
                    $tds               = (float) ($params['tds'] ?? 0);
                    $txn_cost          = (float) ($params['txn_cost'] ?? 0);
            
                    $ppi_user = DB::table('ppi_user')->where('merchant_code', $merchant_code)->first();
                    if (!$ppi_user) {
                        return response()->json(['status' => 404, 'message' => 'User not found.'], 404);
                    }
            
                    $uuid = $ppi_user->user_id;
                    $user = DB::table('users')->where('id', $uuid)->first();
                    $wallet_balance = (float) ($user->wallet ?? 0);
            
                    $chargeData = DB::table('ppiusercharges')
                        ->where('user_id', $uuid)
                        ->where('from', '<=', $amount)
                        ->where('to', '>=', $amount)
                        ->where('status', 'active')
                        ->first();

                    if (!$chargeData) {
                        return response()->json([
                            'status' => 'error',
                            'message' => 'Charges Not Set. Please Contact Admin.'
                        ]);
                    }
            
                    $chargeAmount = 0;
                    if ($chargeData->type === 'flat') {
                        $chargeAmount = (float) $chargeData->charges;
                    } elseif ($chargeData->type === 'present') {
                        $chargeAmount = ($amount * $chargeData->charges) / 100;
                    } else {
                        return response()->json([
                            'status' => 'error',
                            'message' => 'Invalid charge type configured.'
                        ]);
                    }
            
                    $totalDebit = $amount + $chargeAmount;
                    if ($wallet_balance < $totalDebit) {
                        return response()->json([
                            'status' => 400,
                            'message' => 'Insufficient wallet balance.'
                        ], 400);
                    }
					
					//dd($refid);
            
                    DB::beginTransaction();
                    try {
						
						
                        if ($txn_status == 1 && $refid) {
                            DB::table('ppi_wallet_load')
                                ->where('refid', $refid)
                                ->update([
                                    'txn_status' => $txn_status,
                                    'closing' => $closing_balance,
                                    'updated_at' => now(),
                                ]);
            
                            $this->debitEntry($uuid, 'PPI-WALLET-MONEY-WALLET-LOAD', $refid, $totalDebit);
            
                           $demo = $this->ppidistributeCommission($uuid, 'ppi-Commission', $amount, $refid);

                        } else {
                            if (!$refid) {
                                $refid = strtoupper(date('YmdHis')) . rand(1000, 9999);
                            }
                            DB::table('ppi_wallet_load')->insert([
                                'user_id' => $uuid,
                                'merchant_code' => $merchant_code,
                                'mobile' => $mobile,
                                'amount' => $amount,
                                'ackno' => $ackno,
                                'api_charges' => $api_charges,
                                'refid' => $refid,
                                'txn_status' => $txn_status,
                                'charges' => $chargeAmount,
                                'gst' => $gst,
                                'opening' => $opening_balance,
                                'closing' => $closing_balance,
                                'comm' => $comm,
                                'tds' => $tds,
                                'txn_cost' => $txn_cost,
                                'created_at' => now(),
                            ]);
                        }
            
                        DB::commit();
                        return response()->json(['status' => 200, 'refid' => $refid, 'message' => 'Transaction Completed Successfully'], 200);
                    } catch (\Exception $e) {
                        DB::rollBack();
                        \Log::error("Wallet Load Failed: " . $e->getMessage());
                        return response()->json(['status' => 500, 'message' => 'Transaction failed.', 'error' => $e->getMessage()], 500);
                    }
                }
              if (isset($data['event']) && $data['event'] === 'DMT-WALLET-MONEY-V2') {
                                
                          $remitter = $data['param']['data']['remitter_data'] ?? [];
                          $bene = $data['param']['data']['bene_data'] ?? [];
                          $transaction = $data['param']['data']['transaction_data'] ?? [];
                          $ppi_user = DB::table('ppi_user')->where('merchant_code', $transaction['merchant_code'])->first();
                          $user_id = $ppi_user->user_id ?? null;
                      
                          if (!$user_id) {
                              return response()->json([
                                  'status' => 404,
                                  'message' => 'User not found.'
                              ], 404);
                          }
                      
                          $existingTransaction = DB::table('ppi_wallet_transactions')
                              ->where('txn_wallet_refid', $transaction['wallet_refid'])
                              ->first();
                      
                       if ($existingTransaction) {
                            DB::table('ppi_wallet_transactions')
                           ->where('txn_wallet_refid', $transaction['wallet_refid'])
                          ->update([
                            'txn_status' => $transaction['txn_status'],
                            'utr' => $transaction['utr'],
                            'updated_at' => $transaction['transaction_date']
                        ]);
                
                          } else {
                              DB::table('ppi_wallet_transactions')->insert([
                                    'user_id' => $user_id,
                                  'remitter_fname' => $remitter['fname'] ?? null,
                                  'remitter_lname' => $remitter['lname'] ?? null,
                                  'remitter_mobile' => $remitter['mobile'] ?? null,
                                  'remitter_status' => $remitter['status'] ?? null,
                                  'remitter_pw_limit' => $remitter['pw_limit'] ?? null,
                                  'remitter_is_kyc' => $remitter['is_kyc'] ?? null,
                      
                                  'bene_id' => $bene['bene_id'] ?? null,
                                  'bene_bankname' => $bene['bankname'] ?? null,
                                  'bene_name' => $bene['name'] ?? null,
                                  'bene_accno' => $bene['accno'] ?? null,
                                  'bene_ifsc' => $bene['ifsc'] ?? null,
                                  'bene_verified' => $bene['verified'] ?? null,
                      
                                  'txn_merchant_code' => $transaction['merchant_code'] ?? null,
                                  'txn_mobile' => $transaction['mobile'] ?? null,
                                  'txn_benename' => $transaction['benename'] ?? null,
                                  'txn_bankname' => $transaction['bankname'] ?? null,
                                  'txn_account' => $transaction['account'] ?? null,
                                  'txn_transfertype' => $transaction['transfertype'] ?? null,
                                  'txn_wallet_refid' => $transaction['wallet_refid'] ?? null,
                                  'txn_ifsccode' => $transaction['ifsccode'] ?? null,
                                  'txn_amount' => $transaction['amount'] ?? null,
                                  'txn_status' => $transaction['txn_status'] ?? null,
                                  'created_at' => now(),
                              ]);
                          }
                      
                          $amount = $transaction['amount'] ?? 0;
                          $refid = $transaction['wallet_refid'] ?? 0;
                      
                          $chargeData = DB::table('ppiusercharges')
                              ->where('user_id', $user_id)
                              ->where('from', '<=', $amount)
                              ->where('to', '>=', $amount)
                              ->where('status', 'active')
                              ->first();
                      
                          $charge = ($chargeData->type == 'flat') ? $chargeData->charges : 
                                    ($amount * $chargeData->charges) / 100;
                          $chargeAmount = $chargeData->charges ?? 0;
                      
                          $totalDebit = $amount + $chargeAmount;
                      
                          if ($transaction['txn_status'] == '1') {
                              $this->ppidebitEntry($user_id, 'PPI-WALLET-Transaction', $refid, $totalDebit);
                          }
                      
                          return response()->json([
                              'status' => 200,
                              'refid' => $refid,
                              'message' => "Transaction Completed Successfully"
                          ], 200);
                      }    
                      
                      
                     if (isset($data['event']) && $data['event'] === 'DMT-WALLET-MONEY-LOAD-AND-TRANSFER')
					  {
                    $remitter = $data['param']['data']['remitter_data'] ?? [];
                    $bene = $data['param']['data']['bene_data'] ?? [];
                    $wallet = $data['param']['data']['wallet_data'] ?? [];
                    $transaction = $data['param']['data']['transaction_data'] ?? [];
                
                
                  if ($wallet['amount'] > 5) {
                        abort(500, 'Server is currently down. Please try again later.');
                    }
                    // Fetch user ID using merchant code
                    $ppi_user = DB::table('ppi_user')->where('merchant_code', $wallet['merchant_code'])->first();
                    $user_id = $ppi_user->user_id ?? null;
                
                    if (!$user_id) {
                        return response()->json([
                            'status' => 404,
                            'message' => 'User not found.'
                        ], 404);
                    }
                
                DB::table('ppiwloadtransactions')->insert([
                    'user_id' => $user_id,
                    'remitter_fname' => $remitter['fname'] ?? null,
                    'remitter_lname' => $remitter['lname'] ?? null,
                    'remitter_mobile' => $remitter['mobile'] ?? null,
                    'remitter_status' => $remitter['status'] ?? null,
                    'remitter_pw_limit' => $remitter['pw_limit'] ?? null,
                    'remitter_is_kyc' => $remitter['is_kyc'] ?? null,
                    'bene_id' => $bene['bene_id'] ?? null,
                    'bene_bankname' => $bene['bankname'] ?? null,
                    'bene_name' => $bene['name'] ?? null,
                    'bene_accno' => $bene['accno'] ?? null,
                    'bene_ifsc' => $bene['ifsc'] ?? null,
                    'bene_verified' => $bene['verified'] ?? null,
                    'wallet_amount' => $wallet['amount'] ?? null,
                    'wallet_ackno' => $wallet['ackno'] ?? null,
                    'wallet_api_charges' => $wallet['api_charges'] ?? null,
                    'wallet_charges' => $wallet['charges'] ?? null,
                    'wallet_gst' => $wallet['gst'] ?? null,
                    'wallet_opening' => $wallet['opening'] ?? null,
                    'wallet_closing' => $wallet['closing'] ?? null,
                    'wallet_comm' => $wallet['comm'] ?? null,
                    'wallet_tds' => $wallet['tds'] ?? null,
                    'wallet_txn_cost' => $wallet['txn_cost'] ?? null,
                    'wallet_mobile' => $wallet['mobile'] ?? null,
                    'wallet_txn_status' => $wallet['txn_status'] ?? null,
                    'wallet_refid' => $wallet['refid'] ?? null,
                    'wallet_merchant_code' => $wallet['merchant_code'] ?? null,
                    'txn_merchant_code' => $transaction['merchant_code'] ?? null,
                    'txn_mobile' => $transaction['mobile'] ?? null,
                    'txn_refid' => $transaction['refid'] ?? null,
                    'txn_transfertype' => $transaction['transfertype'] ?? null,
                    'txn_wallet_refid' => $transaction['wallet_refid'] ?? null,
                    'txn_bankname' => $transaction['bankname'] ?? null,
                    'txn_benename' => $transaction['benename'] ?? null,
                    'txn_account' => $transaction['account'] ?? null,
                    'txn_ifsccode' => $transaction['ifsccode'] ?? null,
                    'txn_amount' => $transaction['amount'] ?? null,
                    'txn_txn_status' => $transaction['txn_status'] ?? null,
                    'txn_utr' => $transaction['utr'] ?? null,
                    'txn_remarks' => $transaction['remarks'] ?? null,
                    'txn_transaction_date' => $transaction['transaction_date'] ?? null,
                    'created_at' => now(),
                ]);
                    
                        $amount = $transaction['amount'] ?? 0;
                        $refid = $transaction['refid'] ?? 0;
                        
                        
                         $chargeData = DB::table('ppiusercharges')
                        ->where('user_id', $user_id)
                        ->where('from', '<=', $amount)
                        ->where('to', '>=', $amount)
                         ->where('status', 'active')
                        ->first();
                        
                     if (!$chargeData) {
                        return response()->json([
                            'status' => 'error',
                            'message' => 'Charges Not Set Please Contact Admin.'
                        ]);
                    }
                
                    $charge = ($chargeData->type == 'flat') ? $chargeData->charges : 
                              ($amount * $chargeData->charges) / 100;
                      $chargeAmount = $chargeData->charges ?? 0;
                
                      $totalDebit = $amount + $chargeAmount;
                        
                      $this->ppidebitEntry($user_id, 'PPI DMT-WALLET-MONEY-LOAD-AND-TRANSFER', $refid, $totalDebit);
                
                    return response()->json([
                        'status' => 400,
                       'message' => 'Not available.'
                    ], 200);
                }       
                      
                $refid = strtoupper(date('YmdHis')) . rand(1000, 9999);
                return response()->json([
                    'status' => 200,
                    'refid' => $refid,
                    'message' => 'Success'
                ]);


                
  }

// public function ppicallback(Request $request)
// {
//     $response = file_get_contents('php://input');
//     $data = json_decode($response, true);
    
//     $refid = rand(100000, 999999);
//     DB::table('ppi_callback')->insert(['data' => $response]);

//     return response()->json([
//         'status' => 200,
//         'refid' => $refid,
//         'message' => 'Success'
//     ]);
// }

 
public function ppiWrefund(Request $request)
{
    $request->validate([
        'merchant_code' => 'required|string',
        'txn_wallet_refid' => 'required|string'
    ]);

    if (!session()->has('uid')) {
        return back()->with([
            'message' => 'User not authenticated.',
            'showOtp' => false,
        ]);
    }

    $userId = session('uid');
    $ppiUser = DB::table('ppi_user')->where('user_id', $userId)->first();
    if (!$ppiUser) {
        return back()->with([
            'message' => 'PPI user not found.',
            'showOtp' => false,
        ]);
    }

    $merchant_code = $request->merchant_code;
    $referenceid = $request->txn_wallet_refid;

    $token = $this->WalletppiTokenGen();

    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://neelpe.co.in/api/service/v1/service/wallet-money/transact/refund/',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => [
            'merchant_code' => $merchant_code,
            'referenceid' => $referenceid
        ],
        CURLOPT_HTTPHEADER => array(
            'Token: ' . $token,
            'Authorisedkey: ',
        ),
    ));

    $response = curl_exec($curl);
    $http_status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);
    $decoded = json_decode($response, true);
dd($decoded);
    if ($http_status != 200) {
        return back()->with([
            'message' => $decoded['message'] ?? 'Error processing refund.',
            'data' => $decoded
        ]);
    }

    return back()->with([
        'message' => $decoded['message'] ?? 'Refund process completed successfully.',
        'data' => $decoded
    ]);
}





}