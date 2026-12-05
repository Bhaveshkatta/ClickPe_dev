<?php

namespace App\Http\Controllers;

use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Arr;
use Carbon\Carbon;

class Recharge extends Controller
{
    public function __construct()
    {
        if(session('uid') == null)
        {
            return redirect()->to('/');
        }
    }
    
   
    protected function getPlans($mobile)
    {
    //    dd($mobile);
        $api_key = DB::table('settings')->where('name','api_key')->first()->value;
        $api_secret = DB::table('settings')->where('name','api_secret')->first()->value;
            $sendingData = array(
               'mobile'=>$mobile
                );
        $url = "https://neelpe.co.in/api/service/v1/recharge/fetchop";
        $headers = ['key: ' . $api_key,'secret: ' . $api_secret];
        $response = $this->callApiwithHeader($url,'POST',$sendingData,$headers);
       
        $data = json_decode($response);
        $sendingdata = array(
            'circle' => $data->circle,
            'opid' => $data->opid,
            );
        $url = "https://neelpe.co.in/api/service/v1/recharge/fetchplans";
        $headers = ['key: ' . $api_key,'secret: ' . $api_secret];
        $response = $this->callApiwithHeader($url,'POST',$sendingdata,$headers);
        return $response;
    }

    public function mobile()
    {
        $title = DB::table('settings')->where('name', 'title')->first()->value;
        $logo = DB::table('settings')->where('name', 'logo')->first()->value;
        $transactions = DB::table('rechargetxn')->orderBy('id', 'desc')->where('uid',session('uid'))->limit(5)->get();
        foreach ($transactions as $tData)
        {
            $tData->operator = DB::table('rechargeop')->where('id',$tData->operator)->first()->name;
        }
        $operators = DB::table('rechargeop')->where('type',1)->get();
         $uid = session('uid');
         $userData = DB::table('users')->where('id',$uid)->first();
        
        $data = ['title' => $title,'logo' => $logo,'transactions'=>$transactions,'operators'=>$operators,'aepswalletBalance'=>$userData->aepsWallet];
        return view("recharge.mobile",$data);
    }
    
    public function fetchoperator(Request $res)
    {
        $mobile = $res->mobile;
        $api_key = DB::table('settings')->where('name','api_key')->first()->value;
        $api_secret = DB::table('settings')->where('name','api_secret')->first()->value;
            $sendingData = array(
               'mobile'=>$mobile
                );
        $url = "https://neelpe.co.in/api/service/v1/recharge/fetchop";
        $headers = ['key: ' . $api_key,'secret: ' . $api_secret];
        $response = $this->callApiwithHeader($url,'POST',$sendingData,$headers);
     
        $resData = json_decode($response);
     
        if(!isset($resData->status)){
            return response()->json(['status'=>'INFO','message'=>'Invalid number!!']);
        }
  
        if($resData->status != 'SUCCESS')
        return response()->json(['status'=>'INFO','message'=>'You entered is a postpaid number!!']);
        $operator =  strtoupper($resData->op_name);
        if($operator == 'VODAFONE IDEA')
        $operator = 'VI';
        #get data by op name
        $data = DB::table('rechargeop')->where('name', 'like', '%' . $operator . '%')->get();
        $id = $data->pluck('code');
       
        $plans = $this->getPlans($mobile);
      
        $plans = json_decode($plans);
        session()->put('plans',$plans);
        $fKey = "";
        foreach ($plans->data as $key=>$val)
        { 
            $fKey = $key;
            break;
        }
       
        $logo = $data->pluck('image');
        return response()->json(['status'=>'SUCCESS','id'=>$id[0],'plans'=>view('recharge.plans',['fKey'=>$fKey,'plans'=>$plans->data,'logo'=>$logo[0]])->render()]);
    }
   
    public function doRecharge(Request $res) {
    $validator = Validator::make($res->all(), [
        'mobile' => 'required|numeric|digits:10',
        'amount' => 'required|numeric|gt:9',
        'operator' => 'required|numeric|gt:0'
    ]);

    if ($validator->fails()) {
        $errors = $validator->errors();
        return response()->json(['status' => 'ERROR', 'message' => $errors->first()], 200);
    }

    $mobile = $res->mobile;
    $operator = $res->operator;
    $amount = $res->amount;
    $uid = session('uid');

    // Fetch user details
    $user = DB::table('users')->where('id', $uid)->first();
    if (!$user) {
        return response()->json(['status' => 'ERROR', 'message' => 'User not found']);
    }

    $check = $this->checkservice('recharge', $uid);
    if ($check->status == 'ERROR') {
        return $check;
    }
    $wallet = $this->checkwallet($uid);
    if ($wallet < $amount) {
        return response()->json(['status' => 'ERROR', 'message' => 'Insufficient funds in your wallet, please recharge your wallet!!']);
    }

    // Commission calculation
    $commission = DB::table('comissionv2')->where('package', $user->package)->where('operator', $operator)->first();
    if ($commission == null) {
        return response()->json(['status' => 'ERROR', 'message' => 'Commission not set for you, please contact admin!']);
    }
    if ($commission->percent == 1) {
        $commissionAmount = ($amount * $commission->amount) / 100;
    } else {
        $commissionAmount = $commission->amount;
    }

    $tds = DB::table('settings')->where('name', 'tds')->first()->value;
    if ($tds > 0) {
        $commissionAmount = ($commissionAmount * $tds) / 100;
    }

    // Before transaction entry
    $tempTxnid = 'REC' . rand(1000000000, 9999999999);
    $insdata = [
        'uid' => $uid,
        'txnid' => $tempTxnid,
        'mobile' => $mobile,
        'type' => 'RECHARGE',
        'operator' => $operator,
        'amount' => $amount,
        'status' => 'PENDING',
        'message' => 'NA',
        'response' => 'NA',
    ];
    $this->insertdata('rechargetxn', $insdata);
    $this->debitEntry($uid, 'RECHARGE', $tempTxnid, $amount);
    $this->creditEntry($uid, 'RECHARGE-COMMISSION', $tempTxnid, round($commissionAmount, 2));

    // API call
    $api_key = DB::table('settings')->where('name', 'api_key')->first()->value;
    $api_secret = DB::table('settings')->where('name', 'api_secret')->first()->value;
    $sendingData = [
        "mobile" => $mobile,
        "opid" => $operator,
        "amount" => $amount,
        "txnid" => $tempTxnid
    ];
    $url = "https://neelpe.co.in/api/service/v1/recharge/do";
    $callbackUrl = env('APP_URL') . '/api/recharge-callback';
    $headers = ['key: ' . $api_key, 'secret: ' . $api_secret, 'callback-url' => $callbackUrl];
    $response = $this->callApiwithHeader($url, 'POST', $sendingData, $headers);
    DB::table('test')->insert(['data' => $response]);
    $response = json_decode($response);
    $status = $response->status;

    // Update transaction based on response
    if ($status == "success" || $status == "SUCCESS" || $status == "PENDING" || $status == "pending") {
        $insdata = [
            'uid' => $uid,
            'txnid' => $response->txnid,
            'mobile' => $mobile,
            'type' => 'RECHARGE',
            'operator' => $operator,
            'amount' => $amount,
            'status' => $status,
            'message' => $response->msg,
            'response' => json_encode($response),
        ];
        $this->updateData('rechargetxn', 'txnid', $tempTxnid, $insdata);
        $this->updateData('wallet', 'txnid', $tempTxnid, ['txnid' => $response->txnid]);

        $this->distributeComm($uid, 'RECHARGE-COMMISSION', 'comissionv2', $amount, $response->txnid, $operator);

        $data = [
            'date' => Carbon::now()->format('Y-m-d H:i:s'),
            'txnid' => $response->txnid,
            'mobile' => $mobile,
            'operator' => DB::table('rechargeop')->where('id', $operator)->first()->name,
            'status' => $status,
            'item1' => 'Recharge',
            'item2' => 'Recharge Commission',
            'amount1' => $amount,
            'amount2' => $commissionAmount,
            'total' => $amount - $commissionAmount,
            'support' => DB::table('settings')->where('name', 'cemail')->first()->value,
            'user_name' => $user->name, 
            'user_mobile' => $user->phone 
        ];
        return response()->json(['status' => 'SUCCESS', 'view' => view('receipt.recharge', $data)->render(), 'closing' => $wallet - $amount - $commissionAmount], 200);
    } else {
        $insdata = [
            'uid' => $uid,
            'txnid' => isset($response->txnid) ? $response->txnid : $tempTxnid,
            'mobile' => $mobile,
            'type' => 'RECHARGE',
            'operator' => $operator,
            'amount' => $amount,
            'status' => $status,
            'message' => $response->msg,
            'response' => json_encode($response),
        ];
        $this->updateData('rechargetxn', 'txnid', $tempTxnid, $insdata);
        $this->updateData('wallet', 'txnid', $tempTxnid, ['txnid' => isset($response->txnid) ? $response->txnid : $tempTxnid]);
        $this->creditEntry($uid, 'RECHARGE-REFUND', isset($response->txnid) ? $response->txnid : $tempTxnid, $amount);
        $this->debitEntry($uid, 'RECHARGE-COMMISSION-R', isset($response->txnid) ? $response->txnid : $tempTxnid, $commissionAmount);
        return response()->json(['status' => 'ERROR', 'message' => $response->msg]);
    }
}

}
