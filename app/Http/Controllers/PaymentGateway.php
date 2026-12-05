<?php

namespace App\Http\Controllers;

use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Http\Request;
use DB;
use Carbon\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;

class PaymentGateway extends Controller
{
    public function __construct()
    {
        if(session('uid') == null)
        {
            return redirect()->to('/');
        }
    }
    
    protected function generateQRCode()
    {
        $qrString = null;
        $user = DB::table('users')->where('id',session('uid'))->select('name','id')->get()[0];
        $api_key = DB::table('settings')->where('name','api_key')->first()->value;
        $headers = array('api-key' => $api_key);
        $url = 'https://neelpe.co.in/api/service/v1/pg/fetch_qr';
        $response = $this->callApiwithHeader($url,'GET','',$headers);
        $response = json_decode($response);
        if($response->status == 'SUCCESS')
        {
            $qrString="upi://pay?mc=".$response->mcc."&pa=".$response->vpa."&pn=".$user->name."&tr=USERID".$user->id;
            DB::table('users')->where('id',session('uid'))->update(['qrString'=>$qrString]);
        }
        return $qrString;
    }
    
    
    public function index()
    {
        $checkUserQr = DB::table('users')->where('id',session('uid'))->pluck('qrString')[0];
        if($checkUserQr == null || $checkUserQr == "")
        $checkUserQr = $this->generateQRCode();
        $title = DB::table('settings')->where('name', 'title')->first()->value;
        $logo = DB::table('settings')->where('name', 'logo')->first()->value;
        return view('paymentGateway.index',['logo'=>$logo,'title'=>$title,'string' => $checkUserQr]);
    }
    
    
    
    public function initiateTransaction(Request $res)
    {
        
        $validator = Validator::make($res->all(), [
            'amount' => 'required|numeric|gt:0',
            'name' => 'required|string',
            'upi' => 'required|string',
        ]);
        if ($validator->fails()) {
            return response()->json(['status'=>'ERROR','message' => $validator->errors()->first()], 200);
        }
        $uid = session('uid');
        
          $check = $this->checkservice('wallet_refill', $uid);
        if ($check->status == 'ERROR') {
            return response()->json(['status' => 'INFO', 'message' => $check->message]);
        }

        
        $amount = $res->amount;
        $name = $res->name;
        $upi = $res->upi;
        $sendingData = array(
            'payer_name' => $name,
            'payer_vpa' => $upi,
            'amount' => $amount,
            'expiry' => "1",
            'remark' => 'test'
            );
        $api_key = DB::table('settings')->where('name','api_key')->first()->value;
        $headers = array('api-key' => $api_key);
        $url = 'https://neelpe.co.in/api/service/v1/pg/raise_collect_request';
        $response = $this->callApiwithHeader($url,'POST',json_encode($sendingData),$headers);
        $response = json_decode($response);
        if($response->status == 'SUCCESS')
        {
            $insertdata = array(
                'uid' => $uid,
                'sid' => $response->data->sid,
                'txnid' => $response->data->txnid,
                'type' => $response->data->type,
                'amount' => $response->data->amount,
                'name' => $response->data->payer_name,
                'vpa' => $response->data->payer_vpa,
                'status' => $response->data->status,
                'message' => $response->msg,
                'response' => json_encode($response),
                );
            DB::table('pgTxn')->insert($insertdata);
            return response()->json(['status'=>'SUCCESS','message'=>$response->msg]);
        }
        else
        {
            return response()->json(['status'=>'ERROR','message'=>$response->msg]);
        }
    }
    
//-----------------------RUNPAISA-------------------pg----------------------//
    public function pgR()
    {
        return view('paymentGateway.index2');
    }
    
  /*public function pgIndex()
    {
        if(null !==(session()->get('uid')))
          {
            $user = DB::table('users')->where('id', session('uid'))->first();
            $pg_card = DB::table('pg_charges_users')
                        ->where('pg_charges_users.user_id',session('uid'))
                        ->where('pg_charges_users.status','1')
                        ->select('pg_charges','pg_id','card_name','charges_type')
                        ->get();
                        // DD($pg_card);
                        
             $data = [
            'wallet' => $user->wallet,
            'aepswalletBalance' => $user->aepsWallet,
            'usr' => $user,
            'pg_card' =>$pg_card
            
            ];
               return view('paymentGateway.pgIndex2',$data);
          }
          else
          {
              return redirect()->route('user.login');
          }
    
    }*/
    
    
    
  public function pgIndex()
{
    if(null !==(session()->get('uid')))
    {
        $user = DB::table('users')->where('id', session('uid'))->first();

        $pg_card = DB::table('pg_charges_users')
            ->join('pg_cardwise', 'pg_charges_users.card_name', '=', 'pg_cardwise.card_name') 
            ->where('pg_charges_users.user_id', session('uid'))
            ->where('pg_charges_users.status', '1')
            ->select(
                'pg_charges_users.pg_charges',
                'pg_cardwise.pg_id',
                'pg_charges_users.card_name',
                'pg_charges_users.charges_type'
            )
            ->get();
        $data = [
            'wallet' => $user->wallet,
            'aepswalletBalance' => $user->aepsWallet,
            'usr' => $user,
            'pg_card' => $pg_card
        ];
        
       
        return view('paymentGateway.pgIndex2', $data);
    }
    else
    {
        return redirect()->route('user.login');
    }
}

    
// public function getPgPartners(Request $request)
// {
//     $uid = session('uid');

//     if ($uid == 7) {
//         $cardTypeId = $request->card_type_id;
//         $pgPartners = DB::table('pg_list')
//                         ->where('pg_id', $cardTypeId)
//                         ->where('status', 0)
//                         ->get();
//         return response()->json($pgPartners);
//     }

//     // Agar UID 7 nahi hai to empty response ya error bhej sakte hain
//     return response()->json(['error' => 'Unauthorized'], 403);
// }


   /* public function getPgPartners(Request $request)
        {
            $cardTypeId = $request->card_type_id;
dd($cardTypeId);
            $pgPartners = DB::table('pg_list')
                            ->where('pg_id', $cardTypeId)
                            ->where('status', 0)
                            ->get();
            return response()->json($pgPartners);
        }*/
    
    // public function getPgPartners(Request $request)
    //     {
    //         $cardTypeId = is_array($request->card_type_id) 
            
    //             ? $request->card_type_id 
    //             : json_decode($request->card_type_id, true);
        
        
    //         $pgPartners = DB::table('pg_list')
    //                         ->whereIn('id', $cardTypeId)
    //                         ->where('status', 0)
    //                         ->get();
    //         return response()->json($pgPartners);
    //     }


       public function getPgPartners(Request $request)
            {
                $rawInput = $request->card_type_id;
            
                // Normalize the input into an array
                if (is_array($rawInput)) {
                    $cardTypeId = $rawInput;
                } elseif (is_string($rawInput)) {
                    $decoded = json_decode($rawInput, true);
                    // If valid JSON array
                    if (is_array($decoded)) {
                        $cardTypeId = $decoded;
                    } else {
                        // If it's a single ID in string form
                        $cardTypeId = [$rawInput];
                    }
                } elseif (!empty($rawInput)) {
                    // Single numeric value (e.g., from integer input)
                    $cardTypeId = [(string) $rawInput];
                } else {
                    // Empty or null
                    $cardTypeId = [];
                }
            
                if (empty($cardTypeId)) {
                    return response()->json([]);
                }
            
                $pgPartners = DB::table('pg_list')
                    ->whereIn('id', $cardTypeId)
                    ->where('status', 0)
                    ->get();
            
                return response()->json($pgPartners);
            }


 
        public function pgordercreate(Request $req){
                    $validator = Validator::make($req->all(), [
                        'amount' => 'required|numeric|gt:10|lte:149999',
                        'cccc' => 'required',
                        'excharg'=> 'required|numeric'
                    ]);
                
                    if ($validator->fails()) {
                        return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first()], 200);
                    }
                
                    $uid = session('uid');
                    $check = $this->checkservice('wallet_refill', $uid);
                    if ($check->status == 'ERROR') {
                        return response()->json(['status' => 'INFO', 'message' => $check->message]);
                    }
                
                    $user = DB::table('users')->where('id', $uid)->select('name', 'id')->first();
                    $ord_id = date('ym') . rand(1000, 9999) . date('dHis');
                
                           $raw_pg_ids = $req->cccc;
                               
                                
                                if (is_array($raw_pg_ids)) {
                                    $pg_ids = array_map('strval', $raw_pg_ids);
                                } elseif (is_string($raw_pg_ids)) {
                                    $decoded = json_decode($raw_pg_ids, true);
                                
                                    if (is_array($decoded)) {
                                        $pg_ids = array_map('strval', $decoded);
                                    } else {
                                        
                                        $pg_ids = [$raw_pg_ids];
                                    }
                                } else {
                                    
                                    $pg_ids = [$raw_pg_ids];
                                }
                                
                                
                                $pg_char = DB::table('pg_charges_users')
                                    ->where('user_id', $uid)
                                    ->whereIn('pg_id', $pg_ids)
                                    ->where('status',1)
                                    ->first();
                                
                               
                                $amount = floatval($req->amount); 
                                
                                if ($pg_char) {
                                    $pgCharges = floatval($req->excharg);
                                
                                    
                                    if ($pg_char->charges_type === 'percentage') {
                                        $chrAmt = ($amount * $pgCharges) / 100;
                                    } else { // flat
                                        $chrAmt = $pgCharges;
                                    }
                                } else {
                                    $pgCharges = floatval($req->excharg);
                                    
                                    $chrAmt = ($amount * $pgCharges) / 100;
                                    
                                }

                    
                    $cardTypeRaw = strtolower($req->card_name); 
                    $cardType = 'OTHER';
                    
                    if (str_contains($cardTypeRaw, 'corporate')) {
                        $cardType = 'CORPORATE_CREDIT_CARD';
                    } elseif (str_contains($cardTypeRaw, 'credit')) {
                        $cardType = 'CREDIT_CARD';
                    } elseif (str_contains($cardTypeRaw, 'debit')) {
                        $cardType = 'DEBIT_CARD';
                    } elseif (str_contains($cardTypeRaw, 'net')) {
                        $cardType = 'NET_BANKING';
                    } elseif (str_contains($cardTypeRaw, 'upi')) {
                        $cardType = 'UPI';
                    }

                
                    $userExists = DB::table('users')->where('id', $uid)->exists();  
                
                    if ($userExists) {
                        DB::table('wallet_Refill_runpaisa')->insert([
                            'UID' => $uid,
                            'ORDER_ID' => $ord_id,
                            'TXN_AMOUNT' => $req->amount,
                            'card_id' => $req->cccc,
                            'card_name' => $cardType, 
                            'chargeAmount' => $chrAmt,
                            'STATUS' => 'initiate',
                            'created_at' => Carbon::now()->toDateTimeString(),
                            'updated_at' => DB::raw("CONVERT_TZ(NOW(), '+00:00', '-05:30')"), 
                        ]);
                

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
                        'Cookie: ci_session=r8robqj5brf986ea3ndtt913hiqfpqli'
                      ),
                    ));
                    
                    $response = curl_exec($curl);
                    
                    curl_close($curl);
                    $data = json_decode($response, true);
                  
                    $token = $data['data']['token'];
                    
                    
                    
                    $curl = curl_init();
                    curl_setopt_array($curl, array(
                    CURLOPT_URL => 'https://neelpe.co.in/api/service/v1/order',
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => '',
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 0,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => 'POST',
                    CURLOPT_POSTFIELDS => array('callbackurl' => 'https://dhanshreepay.in/api/payr-gateway-callback', 'order_id' => $ord_id, 'amount' => $req->amount),
                    CURLOPT_HTTPHEADER => array(
                        'Content-Type: multipart/form-data',
                        'client_id:7a1X8T6I4liliDgIXDZQCWVjnNw2EGw',
                        'token:'.$token,
                        'Cookie:ci_session=q0224g61uc2o7to42gf2pvq0ju5qifsi'
                    ), 
                ));
            
                $response = curl_exec($curl);
                curl_close($curl);
                
                $responseData = json_decode($response, true);
                
               

                // Debug log for developers (optional)
                \Log::info('RunPaisa PG Response', ['response' => $responseData]);
                
                // Check if response is valid and contains paymentLink
                if (isset($responseData['paymentLink']) && isset($responseData['status']) && $responseData['status'] == 'SUCCESS') {
                    $paymentLink = $responseData['paymentLink'];
                
                    // Parse the payment token from the URL
                    $parsedUrl = parse_url($paymentLink);
                    $transactionToken = basename($parsedUrl['path']);
                
                    return response()->json([
                        'status' => 'SUCCESS',
                        'payment_link' => $transactionToken
                    ]);
                } else {
                    // Gracefully handle error
                    return response()->json([
                        'status' => 'ERROR',
                        'message' => $responseData['message'] ?? 'Invalid response from payment gateway.'
                    ]);
                }
                
                
                
            } else {
                
                return response()->json(['status' => 'error', 'message' => 'User not found or invalid transaction.'], 400);
            }

            
            
            
            
        }
        
        
        
        
        
        // ------------------------NEW PG CODE --------------------------------------------



    public function newpgIndex()
{
    if (session()->has('uid')) {
        $user = DB::table('users')->where('id', session('uid'))->first();

        $pg_list = DB::table('new_pg_list')
                    ->select('pg_id', 'pg_name')
                    ->get();

        $selected_pg_id = null; 

        $pg_card = [];
        
        $data = [
            'wallet' => $user->wallet,
            'aepswalletBalance' => $user->aepsWallet,
            'usr' => $user,
            'pg_list' => $pg_list,
            'pg_card' => $pg_card,
            'selected_pg_id' => $selected_pg_id
        ];
        return view('paymentGateway.newpg', $data);
    } else {
        return redirect()->route('user.login');
    }
}

    
public function getPgCharges(Request $request)
{
    $pg_id = $request->pg_id;

    $pgCharges = DB::table('new_pg_charges_users')
        ->where('pg_id', $pg_id)
        ->first();
    if ($pgCharges) {
        return response()->json(['success' => true, 'charges' => $pgCharges->charges]); 
    } else {
        return response()->json(['success' => false]);
    }
}


public function getPgCards(Request $request)
{
    $pg_id = $request->pg_id;

    $pg_cards = DB::table('new_pg_charges_users')
        ->where('pg_id', $pg_id)
        ->where('user_id', session('uid'))
        ->where('status', '1')
        ->select('pg_charges', 'pg_id', 'card_name', 'charges_type')
        ->get();

    return response()->json($pg_cards);
}




      public function getnewPgPartners()
{
    $pgPartners = DB::table('new_pg_list')
                    ->where('status', 0)
                    ->get();
    return response()->json($pgPartners);
}

   public function pgonewrdercreate(Request $req){
             $validator = Validator::make($req->all(), [
                'amount' => 'required|numeric|gt:10',
                'cccc' => 'required|numeric',
            ]);
        
            if ($validator->fails()) {
                return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first()], 200);
            }
                $uid=session('uid');
                $user = DB::table('users')->where('id',session('uid'))->select('name','id')->first();
                $ord_id = date('His').date('Ymd') . rand(100000, 999999);
                
                 $pg_char = DB::table('new_pg_charges_users')
                        ->where('user_id',$uid)
                        ->where('pg_id',$req->cccc)
                        ->first();
                        $amount = floatval($req->amount); 
                        $pgCharges = floatval($pg_char->pg_charges);
                        
                        if ($pg_char->charges_type == 'percentage') {
                            $chrAmt = ($amount * $pgCharges) / 100; 
                        } else {
                            $chrAmt = $pgCharges;
                        }     
                $userExists = DB::table('users')->where('id', $uid)->exists();  
                
                if ($userExists) {
                    DB::table('new_wallet_Refill_runpaisa')->insert([
                        'UID' => $uid,
                        'ORDER_ID' => $ord_id,
                        'TXN_AMOUNT' => $req->amount,
                        'card_id'=>$req->cccc,
                        'chargeAmount'=>$chrAmt,
                        'STATUS' => 'initiate',
                        'created_at' => Carbon::now()->toDateTimeString(),
                        'updated_at' => DB::raw("CONVERT_TZ(NOW(), '+00:00', '-05:30')"), 
                    ]);
                    
                    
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
                        'Cookie: ci_session=r8robqj5brf986ea3ndtt913hiqfpqli'
                      ),
                    ));
                    
                    $response = curl_exec($curl);
                    
                    curl_close($curl);
                    $data = json_decode($response, true);
                  
                    $token = $data['data']['token'];
                    
                    
                    
                    $curl = curl_init();
                curl_setopt_array($curl, array(
                    CURLOPT_URL => 'https://neelpe.co.in/api/service/v1/order',
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => '',
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 0,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => 'POST',
                    CURLOPT_POSTFIELDS => array('callbackurl' => 'https://dhanshreepay.in/api/new-payr-gateway-callback', 'order_id' => $ord_id, 'amount' => $req->amount),
                    CURLOPT_HTTPHEADER => array(
                        'Content-Type: multipart/form-data',
                        'client_id:7a1X8T6I4liliDgIXDZQCWVjnNw2EGw',
                        'token:'.$token,
                        'Cookie:ci_session=q0224g61uc2o7to42gf2pvq0ju5qifsi'
                    ), 
                ));
            
                $response = curl_exec($curl);
                curl_close($curl);
                
                $responseData = json_decode($response, true);
               
                $paymentLink = $responseData['paymentLink']; 
    
                $parsedUrl = parse_url($paymentLink);
                $transactionToken = basename($parsedUrl['path']);
                
                if ($responseData['status'] == 'SUCCESS') {
                    return response()->json([
                        'status' => 'SUCCESS',
                        'payment_link' => $transactionToken
                    ]);
                } else {
                    return response()->json([
                        'status' => 'ERROR',
                        'message' => $responseData['message']
                    ]);
                }
                
            } else {
                
                return response()->json(['status' => 'error', 'message' => 'User not found or invalid transaction.'], 400);
            }

            
            
            
        }

    
    
    
}
