<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Callback extends Controller
{
    
    
//     public function ppicallback(Request $request)
// {
//     $response = file_get_contents('php://input');
//      DB::table('ppi_callback')->insert(['data'=>$response]);
// }
    
    
    public function xpresspay(){
        $res = file_get_contents('php://input');
        $response = json_decode($res,true);
     
        
         $key = "PM5l8e55Y/qI8fYrzZOYjY9Sagji7Pg1UX3jKDK9D7U=";
        
            $crypt=$response['payload'];
            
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
                                    
                                $fnlres = decrypt($crypt, $key);
                                
                                
                            $resfnl=json_decode($fnlres,true);          
                                 DB::table('all_call_back_data')->insert([
                                'call_type' =>'xPressPayout',
                                'call_data' => $fnlres,
                                
                            ]); 
                            
                            sleep(2);
        
           $checkTxn = DB::table('payout_txn_report')->where('orderRefNo', $resfnl['transactionDetails']['orderRefNo'])->update([
                                                        'bankRefNo' => $resfnl['transactionDetails']['bankRefNo'],
                                                        'spkRefNo' => $resfnl['transactionDetails']['spkRefNo'],
                                                        'txnStatus' => $resfnl['transactionDetails']['txnStatus'],
                                                        'statusDesc' => $resfnl['transactionDetails']['statusDesc'],
                                                    ]);

            }
			
		
			
 public function ekocallback(Request $request)
{
    // Step 1: Get raw input
    $cryptedText = file_get_contents('php://input');
    $requestArray = json_decode($cryptedText, true);

    // Step 2: Log raw input to a file
    $logFile = storage_path('logs/raj.txt');
    $log = "===== AEPS Callback Received at " . now() . " =====\n";
    $log .= "Raw JSON: " . $cryptedText . "\n\n";
    file_put_contents($logFile, $log, FILE_APPEND | LOCK_EX);

    // Step 3: Log to Laravel log
    Log::info('AEPS Callback Received', ['payload' => $requestArray]);

    // Step 4: Insert into DB log table
    DB::table('all_call_back_data')->insert([
        'call_type' => 'EKO-App',
        'call_data' => $cryptedText,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    // Step 5: Custom AEPS Signature Logic
    if (isset($requestArray['param1']) && $requestArray['param1'])
	 {
        $cus_id = base64_decode($requestArray['param1']);
        $action = $requestArray['action'];

        switch ($action) {
            case 'debit-hook':
                $type = $requestArray['detail']['data']['type'];
                $customer_id = $requestArray['detail']['data']['customer_id'] ?? '';
                $user_code = $requestArray['detail']['data']['user_code'] ?? '';
                $amount = $requestArray['detail']['data']['amount'] ?? '';

                $key = "97f22054-124f-4e6f-b734-9610305a5e41";
                $encodedKey = base64_encode($key);
                $secret_key_timestamp = (string) round(microtime(true) * 1000);
                $signature = hash_hmac('SHA256', $secret_key_timestamp, $encodedKey, true);
                $secret_key = base64_encode($signature);

                if ($type == 2) { // Cash Withdrawal
                    $data = $secret_key_timestamp . $customer_id . $amount . $user_code;
                } else { // Balance Inquiry or Mini Statement
                    $data = $secret_key_timestamp . $customer_id . $user_code;
                }

                $signature_hash = hash_hmac('SHA256', $data, $encodedKey, true);
                $request_hash = base64_encode($signature_hash);

                return response()->json([
                    'action' => 'go',
                    'allow' => true,
                    'secret_key_timestamp' => $secret_key_timestamp,
                    'request_hash' => $request_hash,
                    'secret_key' => $secret_key,
                ]);

            case 'eko-response':
                $status = $requestArray['detail']['response']['status'] ?? null;
                $message = $requestArray['detail']['response']['message'] ?? '';

                if ($status === 0 && $message === 'Transaction Successful') {
                    $client_ref_id = $requestArray['detail']['client_ref_id'] ?? '';
                    $record = DB::table('tbl_validate_aeps_api')->where('agent_id', $client_ref_id)->first();
                    if ($record && in_array($record->status, [1, 2])) {
                        DB::table('tbl_validate_aeps_api')
                            ->where('agent_id', $client_ref_id)
                            ->update(['status' => 0]);
                    }
                }

                return response()->json([
                    'action' => 'go',
                    'allow' => false,
                    'message' => 'Your reason to cancel the transaction. It will be shown to your user/merchant'
                ]);

            default:
                return response()->json([
                    'allow' => false,
                    'action' => 'go',
                    'message' => 'Please reinitiate AEPS Gateway'
                ]);
        }
    }

    return response()->json([
        'allow' => false,
        'action' => 'go',
        'message' => 'Please Login to Main Website'
    ]);
}
		
			

      public function dmt()
    {
        $response = file_get_contents('php://input');
        $resDMT = json_decode($response,true);
         DB::table('all_call_back_data')->insert([
            'call_type' =>'DMT',
            'call_data' => $response,
        ]);
     
    $updated = DB::table('dmrtxn')
        ->where('txnid', $resDMT['transaction_id'])
        ->update(['status' => $resDMT['txn_status']]);
    
    if ($updated) {
        echo "Update successful!";
    } else {
        echo "Update failed or no rows affected.";
    }
    }
   
    
    public function rechargeCall()
    {
        $resRch = file_get_contents('php://input');
        
        $fnres = json_decode($resRch,true);
        
        DB::table('all_call_back_data')->insert([
            'call_type' =>'Recharge',
            'call_data' => $resRch,
        ]);
       
         DB::table('rechargetxn')->where('txnid', $fnres['transaction_id'])->update([
                                                'status' => $fnres['txn_status'],
                                                
                                            ]);
                                            
       if($fnres['txn_status']=="FAILED"){
           
          echo "amount refunded successfully in the wallet"; 
       }else{
           
           echo "dsjhfkj";
       }
        
      
    }
   
    public function dmtAccountVerify()
    {
        $response = file_get_contents('php://input');
        DB::table('test')->insert(['data'=>$response]);
    }
    
    
    
    public function quickTransferCallBack()
    {
        $res = file_get_contents('php://input');
        $resQT = json_decode($res);
         DB::table('all_call_back_data')->insert([
            'call_type' =>'quickTransfer',
            'call_data' => $res
        ]);
        
        DB::table('qtransfertxn')->where('txnid', $resQT->txnid)->update([
                                                'status' => $resQT->status,
                                                'rrn' => $resQT->rrn,
                                            ]);
                                            
                                            if($resQT->status=='FAILED'){
                                                echo "Amount Refunded Successfully in the wallet";
                                            }
                                             
        
        
    }
    




    
  /*  public function payoutCallback()
    {
        $res = file_get_contents('php://input');
        // $response = '{"status":"FAILED","txnid":"PYOT329187252749337","amount":15000,"rrn":"NA","msg":"Transaction Failed","mode":"IMPS"}';
        //{"account_id":1,"txnid":"PYT3062087","rrn":null,"mode":"NEFT","amount":10,"status":"FAILED","updated_at":"2023-04-27T14:04:22.000000Z"}
        $response = json_decode($res);
        
         DB::table('all_call_back_data')->insert([
            'call_type' =>'Payout',
            'call_data' => $res
        ]);
        
        $checkTxn = DB::table('payouttxn')->where('txnid', $response->txnid)->update([
                                                'rrn' => $response->rrn,
                                                'status' => $response->status,
                                                
                                            ]);
       
        if($response->status=="FAILED"){
            echo "failed amount refunded in the wallet";
            
        }elseif($response->status=="SUCCESS")
        {
            echo "successfully ";
        }else{
            echo "vvvvvvvvvv";
        }

    }*/
    //-------------------------runpaisa pg------------------------------------//
    
    
public function PgCallback()
{
    $res = file_get_contents('php://input');
    $resp = json_decode($res, true);
    $ord_id = $resp['ORDER_ID'];

    DB::table('walletRefill_log')->insert([
        'txn_id' => $ord_id,
        'call_data' => $res
    ]);

    $existingRecord = DB::table('wallet_Refill_runpaisa')->where('ORDER_ID', $ord_id)->first();
    if ($existingRecord) {
        if ($resp['TXN_MODE'] !== $existingRecord->card_name) {
            $cardCharge = DB::table('Card_pg_Charges')
                ->where('card', $resp['TXN_MODE']) 
                ->first();

            if ($cardCharge) {
                $percentValue = $cardCharge->charges; 

                $walletAmount = $existingRecord->TXN_AMOUNT;

                $chargeAmount = ($walletAmount * $percentValue) / 100;
                
                DB::table('wallet_Refill_runpaisa')
                    ->where('ORDER_ID', $ord_id)
                    ->update(['chargeAmount' => $chargeAmount]);
                    }
                    
                $updrecord = DB::table('wallet_Refill_runpaisa')->where('ORDER_ID', $ord_id)->first();
                  $v = DB::table('wallet_Refill_runpaisa')
                            ->where('ORDER_ID', $ord_id)
                            ->update([
                                'STATUS' => $resp['STATUS'],
                                'TXN_MODE' => $resp['TXN_MODE'],
                                'CARD_CATEGORY' => $resp['CARD_CATEGORY'],
                                'TXN_INFO' => $resp['TXN_INFO'],
                                'CUSTOMER_NAME' => $resp['CUSTOMER_NAME'],
                                'CUSTOMER_EMAIL' => $resp['CUSTOMER_EMAIL'],
                                'CUSTOMER_PHONE' => $resp['CUSTOMER_PHONE'],
                                'BANK_TXNID' => $resp['BANK_TXNID'],
                                'BANK_CODE' => $resp['BANK_CODE'],
                                'CARD_TYPE' => $resp['CARD_TYPE'],
                                'ERROR_DESC' => $resp['ERROR_DESC'],
                                'CARD_NUMBER' => $resp['CARD_NUMBER'],
                                'PG_PARTNER' => $resp['PG_PARTNER'],
                                'MERC_UNQ_REF' => $resp['MERC_UNQ_REF']
                            ]);
                
                        if ($v > 0) {
                            if ($resp['STATUS'] == 'SUCCESS') {
                                $amount = $updrecord->credit_amount;
                                $uidd = $updrecord->UID;
                                $txnid = $updrecord->ORDER_ID;
                
                                $this->creditEntry($uidd, 'Wallet-Refill-byPG', $txnid, $amount);
                
                                DB::table('users')
                                    ->where('id', $uidd)
                                    ->update([
                                        'pgWallet' => DB::raw("pgWallet + $amount")
                                    ]);
                
                         

                                try {
                                  $pg_id = $existingRecord ->card_id;
                                  $test = $this->pgdistributeCommission($uidd, 'pg-Commission', $amount, $txnid ,$pg_id);
                                } catch (\Exception $e) {
                                    DB::table('error_logs')->insert([
                                        'txn_id' => $txnid,
                                        'error_message' => $e->getMessage(),
                                        'created_at' => now()
                                    ]);
                                }
                
                                return redirect('https://dhanshreepay.in/wRefill')
                                    ->with('status', 'success')
                                    ->with('message', 'Transaction updated successfully.');
                            } else {
                                return redirect('https://dhanshreepay.in/wRefill')
                                    ->with('status', 'failed')
                                    ->with('message', 'Transaction failed.');
                            }
                    } 
            
            
            }elseif($resp['TXN_MODE'] == $existingRecord->card_name){
                
                    $v = DB::table('wallet_Refill_runpaisa')
                                ->where('ORDER_ID', $ord_id)
                                ->update([
                                    'STATUS' => $resp['STATUS'],
                                    'TXN_MODE' => $resp['TXN_MODE'],
                                    'CARD_CATEGORY' => $resp['CARD_CATEGORY'],
                                    'TXN_INFO' => $resp['TXN_INFO'],
                                    'CUSTOMER_NAME' => $resp['CUSTOMER_NAME'],
                                    'CUSTOMER_EMAIL' => $resp['CUSTOMER_EMAIL'],
                                    'CUSTOMER_PHONE' => $resp['CUSTOMER_PHONE'],
                                    'BANK_TXNID' => $resp['BANK_TXNID'],
                                    'BANK_CODE' => $resp['BANK_CODE'],
                                    'CARD_TYPE' => $resp['CARD_TYPE'],
                                    'ERROR_DESC' => $resp['ERROR_DESC'],
                                    'CARD_NUMBER' => $resp['CARD_NUMBER'],
                                    'PG_PARTNER' => $resp['PG_PARTNER'],
                                    'MERC_UNQ_REF' => $resp['MERC_UNQ_REF']
                                ]);
                    
                            if ($v > 0) {
                                if ($resp['STATUS'] == 'SUCCESS') {
                                    $amount = $existingRecord->credit_amount;
                                    $uidd = $existingRecord->UID;
                                    $txnid = $existingRecord->ORDER_ID;
                    
                                    $this->creditEntry($uidd, 'Wallet-Refill-byPG', $txnid, $amount);
                    
                                    DB::table('users')
                                        ->where('id', $uidd)
                                        ->update([
                                            'pgWallet' => DB::raw("pgWallet + $amount")
                                        ]);
                    
                                    try {
                                        $pg_id=$existingRecord->card_id;
                                        $demo = $this->pgdistributeCommission($uidd, 'pg-Commission', $amount, $txnid,$pg_id);
                                    } catch (\Exception $e) {
                                        DB::table('error_logs')->insert([
                                            'txn_id' => $txnid,
                                            'error_message' => $e->getMessage(),
                                            'created_at' => now()
                                        ]);
                                    }
                    
                                    return redirect('https://dhanshreepay.in/wRefill')
                                        ->with('status', 'success')
                                        ->with('message', 'Transaction updated successfully.');
                                } else {
                                    return redirect('https://dhanshreepay.in/wRefill')
                                        ->with('status', 'failed')
                                        ->with('message', 'Transaction failed.');
                                }
                        } 
                
                
            }

        
    }
}    
    
    
//----------------------------------------------------dddddddd-------------------------//    

// public function mtbPayoutCallback()
// {
//     $res = file_get_contents('php://input'); 
//     $resp = json_decode($res, true);  
    
//     DB::table('all_call_back_data')->insert([
//         'call_type' => 'MTB-Payout',
//         'call_data' => $res
//     ]);
//     sleep(2);
//     if (isset($resp['STATUS'])) {
//         $orderId = $resp['ORDERID']; 

//         if ($resp['STATUS'] === 'SUCCESS') {
//             $utrNo = $resp['UTRNO'];  
//             $status = $resp['STATUS']; 

//             DB::table('movetobanktxn')
//                 ->where('txnid', $orderId)  
//                 ->update(['rrn' => $utrNo, 'status' => $status]);
//         }

//         if ($resp['STATUS'] === 'REFUND') {
//             // Update transaction table
//             DB::table('movetobanktxn')
//                 ->where('txnid', $orderId)  
//                 ->update([
//                     'status' => 'PROCESS',  
//                     'f_status' => 'REFUND'  
//                 ]);

//             // Fetch transaction and user info for wallet credit
//             $txnData = DB::table('movetobanktxn')->where('txnid', $orderId)->first();
//             if ($txnData) {
//                 $userId = $txnData->uid; 
//                 $amount = $txnData->amount; 

//                 $this->creditEntry($userId, 'MTB Refunded', $orderId, $amount);
//             }
//         }

//         if ($resp['STATUS'] === 'FAIL') {
//             DB::table('movetobanktxn')
//                 ->where('txnid', $orderId)  
//                 ->update([
//                     'status' => 'FAIL' 
//                 ]);
//         }
//     }
// }

public function mtbPayoutCallback()
{
    $res = file_get_contents('php://input'); 
    $resp = json_decode($res, true);  
    
    DB::table('all_call_back_data')->insert([
        'call_type' => 'MTB-Payout',
        'call_data' => $res
    ]);
                            sleep(2);

    if (isset($resp['STATUS'])) {
        $orderId = $resp['ORDERID']; 

        if ($resp['STATUS'] === 'SUCCESS') {
            $utrNo = $resp['UTRNO'];  
            $status = $resp['STATUS']; 

            DB::table('movetobanktxn')
                ->where('txnid', $orderId)  
                ->update(['rrn' => $utrNo,'status' => $status]);
				
				// my code 
			
			$record = DB::table('adv_payout_txn_report')->where('orderRefNo', $orderId)->first();

			if ($record) {
				
				
				
				
				
				DB::table('adv_payout_txn_report')
					->where('orderRefNo', $orderId)
					->update([
						'bankRefNo' => $utrNo,
						'txnStatus' => $status,
						 
					]);
					
					
			
						// comision
						$uuid  = $record->userId;
						$refid = $orderId;
						//$amount = $record->txnAmount-$record->txncharge;
						
						$amount = $record->txnAmount;
						
						 $this->ppidistributeCommission($uuid, 'Adv-express-Commission', $amount, $refid);
				
						//comissin	
					
					
					
					
}
			// my code	 
				
				
                
        }
        
        if ($resp['STATUS'] === 'REFUND') {
            DB::table('movetobanktxn')
                ->where('txnid', $orderId)  
                ->update([
                    'status' => 'PROCESS',  
                    'f_status' => 'REFUND'  
                ]);
				
				
			// my code 
			
			$record = DB::table('adv_payout_txn_report')->where('orderRefNo', $orderId)->first();

if ($record) {
    DB::table('adv_payout_txn_report')
        ->where('orderRefNo', $orderId)
        ->update([
            
            'txnStatus' => 'PROCESS',   
             
        ]);
}
			// my code		
				
				
				
				
				
        }
        if ($resp['STATUS'] === 'FAIL') {
			
			
            DB::table('movetobanktxn')
                ->where('txnid', $orderId)  
                ->update([
                    'status' => 'FAIL' 
                ]);
				
				
			// my code 
			
			$record = DB::table('adv_payout_txn_report')->where('orderRefNo', $orderId)->first();

			if ($record) {
				DB::table('adv_payout_txn_report')
					->where('orderRefNo', $orderId)
					->update([
						
						'txnStatus' => 'PENDING', 
						 
					]);
			}
		 // my code			
				
				
				
				
				
				
        }
    }
}

// {"ORDERID":"72503064216509","UTRNO":"508726187861","STATUS":"SUCCESS","STATUS_CODE":"RPP000"}
public function kycPayoutCallback(Request $request)
{
    $rawData = file_get_contents('php://input'); 
    Log::info('Webhook Raw Data:', ['data' => $rawData]); 
    
    $resp = json_decode($rawData, true);

    if (!$resp) {
        Log::error('Invalid JSON Received:', ['rawData' => $rawData]);
        return response()->json(['message' => 'Invalid JSON'], 400);
    }

    DB::table('all_call_back_data')->insert([
        'call_type' => 'Kyc-Payout',
        'call_data' => $rawData
    ]);
                            sleep(2);

    if (isset($resp['STATUS']) && isset($resp['ORDERID'])) {
        $orderId = $resp['ORDERID']; 
        Log::info('Processing Order:', ['orderId' => $orderId, 'status' => $resp['STATUS']]);

        if ($resp['STATUS'] === 'SUCCESS' && isset($resp['UTRNO'])) {
            $utrNo = $resp['UTRNO'];  

            // UTRNO update karo
            $updateCount = DB::table('kycmovetobanktxn')
                ->where('txnid', $orderId)  
                ->update(['rrn' => $utrNo]);

            Log::info('UTRNO Update Result:', ['orderId' => $orderId, 'updated' => $updateCount]);
        }

        if ($resp['STATUS'] === 'REFUND') {
            $updateCount = DB::table('kycmovetobanktxn')
                ->where('txnid', $orderId)  
                ->update([
                    'status' => 'PROCESS',  
                    'f_status' => 'REFUND'  
                ]);
            Log::info('Refund Status Updated:', ['orderId' => $orderId, 'updated' => $updateCount]);
        }

        if ($resp['STATUS'] === 'FAIL') {
            $updateCount = DB::table('kycmovetobanktxn')
                ->where('txnid', $orderId)  
                ->update(['status' => 'FAIL']);

            Log::info('Failed Status Updated:', ['orderId' => $orderId, 'updated' => $updateCount]);
        }
    } else {
        Log::error('Missing ORDERID or STATUS in Webhook Response:', ['response' => $resp]);
    }

    return response()->json(['message' => 'Callback Processed'], 200);
}

    
    
    
//     public function mtbPayoutCallback()
// {
//     $res = file_get_contents('php://input');
//     $resp = json_decode($res, true);

//      DB::table('all_call_back_data')->insert([
//             'call_type' =>'MTB-Payout',
//             'call_data' => $res
//         ]);

   
// }
    
    
    
    
    //--------------------------------------------------------------------------------------------------------------------------------------------------------//
    
    public function ecuzenPgCallback()
    {
        $response = file_get_contents('php://input');
       
        $response = json_decode($response);
        if(!isset($response->status))
        return false;
        if($response->status == 'SUCCESS')
        {
            $txnData = $response->data;
            // return $txnData->txnid;
            if($txnData->type == 'COLLECT-REQ')
            {
                #find txnid 
                $getTxnRow = DB::table('pgTxn')->where('txnid',$txnData->txnid)->first();
                if($getTxnRow == "" || $getTxnRow == null)
                return false;
                if($getTxnRow->status != 'PENDING')
                return false;
                # data to be updated 
                $this->updateData('pgTxn','txnid',$txnData->txnid,['status'=>$txnData->status,'callback'=>json_encode($response)]);
                $user = DB::table('users')->where('id',$getTxnRow->uid)->first();
                $charge = $this->checkcharge($txnData->amount,'pg_charges',$user->package);
                if($charge != true)
                $charge = 0;
                if($txnData->status == 'SUCCESS')
                {
                    $this->creditEntry($getTxnRow->uid,'UPI-TXN',$txnData->txnid,$txnData->amount);
                    $this->debitEntry($userId,'UPI-TXN-CHARGE',$txnData->txnid,$charge);
                }
                return true;
            }
            elseif ($txnData->type == 'UPI-QR') {
                $userId = str_replace('USERID','',$txnData->qrid);
                $user = DB::table('users')->where('id',$userId)->first();
                $charge = $this->checkcharge($txnData->amount,'pg_charges',$user->package);
                if($charge != true)
                $charge = 0;
                #check txnid already exist
                $checkTxn = DB::table('pgTxn')->where('txnid',$txnData->txnid)->count();
                if($checkTxn > 0)
                return false;
                $insertdata = array(
                    'uid' => $user->id,
                    'sid' => $txnData->sid,
                    'txnid' => $txnData->txnid,
                    'type' => $txnData->type,
                    'amount' => $txnData->amount,
                    'name' => $txnData->payer_name,
                    'vpa' => $txnData->payer_vpa,
                    'status' => $txnData->status,
                    'message' => $response->msg,
                    'response' => null,
                    'callback' => json_encode($response),
                );
                DB::table('pgTxn')->insert($insertdata);
                if($txnData->status == 'SUCCESS')
                {
                    $this->creditEntry($userId,'UPI-TXN',$txnData->txnid,$txnData->amount);
                    $this->debitEntry($userId,'UPI-TXN-CHARGE',$txnData->txnid,$charge);
                }
                return true;
            }
        }
        else
        return false;
    }
    
    public function ecuzenPg()
    {
      
        $response = file_get_contents('php://input');
         DB::table('test')->insert(['data'=>json_encode($response)]);
        
       
        
    }
    
    
    
}
