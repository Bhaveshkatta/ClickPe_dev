<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Routing\Controller as BaseController;
use DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use App\Mail\SendEmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use DateTime;
#models 
use App\Models\User;
class Controller extends BaseController
{
    protected $txnCharge;
    protected $txnUserId;
    use AuthorizesRequests, ValidatesRequests;


    protected function checkservice($service, $uid)
    {
        #service from admin
        $check = DB::table('service')->where('id', 1)->first()->$service;
        if ($check != 1)
            return (object) ['status' => 'ERROR', 'message' => 'Service provider down please contact to admin!!'];
        $check = DB::table('users')->where('id', $uid)->first()->$service;
        if ($check != 1)
            return (object) ['status' => 'ERROR', 'message' => 'Service is disabled for you please contact to admin!!'];
        return (object) ['status' => 'SUCCESS'];
    }

    protected function checkwallet($uid)
    {
        return DB::table('users')->where('id', $uid)->first()->wallet;
    }

    protected function checkcharge($amount, $table, $package)
    {
        $amount = (int) $amount;
        $package = (int) $package;
        $charge = DB::table($table)->where('froma', '<=', $amount)->where('toa', '>=', $amount)->where('package', $package)->first();
        if ($charge == "")
            return false;
        if ($charge->percent == 1) {
            $this->txnCharge = $amount * ($charge->amount) / 100;
        } else {
            $this->txnCharge = $charge->amount;
        }
        return $this->txnCharge;
    }
    protected function checkmaxlimit($table, $package)
    {

        $maxlimit = DB::table($table)->where('package', $package)->max('toa');
        if ($maxlimit == "")
            return false;
        return $maxlimit;
    }

    protected function checkmaxlimit2($table, $uid, $amount) // manvendra 
    {
        $l = $table == 'payouttxn' ? 'plimit' : 'qtlimit';
        $perusermaxlimit = DB::table('users')->where('id', $uid)->first()->$l ?? 0;
        //  return $perusermaxlimit;
        $totaltxns = DB::table($table)->where('uid', $uid)->whereIn('status', ['PENDING', 'SUCCESS'])->sum('amount');
        $finalamount = $totaltxns + $amount;
        //  return $perusermaxlimit;
        if ($finalamount > $perusermaxlimit) {
            return false;
        } else {
            return $perusermaxlimit;
        }
    }




    protected function aadhaarkycTokenGen()
    {

        function base64url_encode($data)
        {
            return rtrim(strtr(base64_encode($data), '+/', '-'), '=');

        }

        $key = "UTA5U1VEQXdNREF4TmpFMVQwUlZNazFFUVRWTlJHczFUMUU5UFE9PQ==";

        // Using Carbon to get the current timestamp
        $date = Carbon::now();

        // Header
        $header = [
            'typ' => 'JWT',
            'alg' => 'HS256'
        ];

        $rrid = rand(100000, 999999);
        // Payload
        $payload = [
            'timestamp' => $date->timestamp,  // Get current timestamp
            'partnerId' => 'CORP00001615',
            'reqid' => $rrid
        ];

        // JSON encode the header and payload
        $header = json_encode($header);
        $payload = json_encode($payload);

        // Base64url encode the header and payload
        $header = base64url_encode($header);
        $payload = base64url_encode($payload);

        // Create the signature using HMAC SHA256
        $sign = hash_hmac('SHA256', $header . '.' . $payload, $key, true);
        $sign = base64url_encode($sign);

        // Create the JWT token
        $token = $header . '.' . $payload . '.' . $sign;
        return $token;



    }



    protected function callAadhaarOTP($aadhaarno)
    {

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://neelpe.co.in/api/service/v1/bank/aadhaarkycotp',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => array('Aadhaarno' => $aadhaarno),
            CURLOPT_HTTPHEADER => array(
                'ApiKey: c4a1920cd4842cccb77caed87f08473589a3339a6e315e4b67cdea924c1e7305',
                'SecretKey: 792646320baa5a59d75b5a07f8944a00e4e11e2b16bea1840cf9b00446b491941bc67130594f63e566988e0226968d2a',
                'UserId: 606081243'
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        return $response;

    }



    //  protected function callAadhaarOTPVerify($Aotp,$client_id){

    //         $keyt="TVRJek5EVTJOelUwTnpKRFQxSlFNREF3TURFPQ==";
    //          $token=$this->aadhaarkycTokenGen();
    //         $curl = curl_init();
    //         curl_setopt_array($curl, array(
    //           CURLOPT_URL => 'https://neelpe.co.in/api/service/v1/bank/verifyOtp',
    //           CURLOPT_RETURNTRANSFER => true,
    //           CURLOPT_ENCODING => '',
    //           CURLOPT_MAXREDIRS => 10,
    //           CURLOPT_TIMEOUT => 0,
    //           CURLOPT_FOLLOWLOCATION => true,
    //           CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    //           CURLOPT_CUSTOMREQUEST => 'POST',
    //           CURLOPT_POSTFIELDS => json_encode([
    //             "otp" => $Aotp,
    //             "client_id"=>$client_id 
    //           ]),
    //           CURLOPT_HTTPHEADER => array(
    //             'Content-Type: application/json',
    //             //'authorisedkey:'.$keyt, 
    //             'Token: '.$token  
    //           ),
    //         ));

    //         $response = curl_exec($curl);

    //         curl_close($curl);
    //         return $response;

    //  }
    protected function callAadhaarOTPVerify($Aotp, $client_id)
    {


        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://neelpe.co.in/api/service/v1/bank/verifyOtp',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => array('client_id' => $client_id, 'aotp' => $Aotp),
            CURLOPT_HTTPHEADER => array(
                'ApiKey: c4a1920cd4842cccb77caed87f08473589a3339a6e315e4b67cdea924c1e7305',
                'SecretKey: 792646320baa5a59d75b5a07f8944a00e4e11e2b16bea1840cf9b00446b491941bc67130594f63e566988e0226968d2a',
                'UserId: 606081243'
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        return $response;



    }


    protected function tokenGen()
    {

        function base64url_encode($data)
        {
            return rtrim(strtr(base64_encode($data), '+/', '-'), '=');
        }
        $key = "UFMwMDU3NDZmNjIyNTI3NGQ5ODA3NTBjMjE4MWFmOTg4OTA1ZDEzMDE3MzMyMjE0OTg=";

        $date = Carbon::now();

        $header = [
            'typ' => 'JWT',
            'alg' => 'HS256'
        ];

        $payload = [
            'timestamp' => $date->timestamp,
            'partnerId' => 'PS005746',
            'reqid' => rand(1111111, 9999999),
        ];

        //json

        $header = json_encode($header, true);
        $payload = json_encode($payload, true);

        // function 
        $header = base64url_encode($header);
        $payload = base64url_encode($payload);

        // sign
        $sign = hash_hmac('SHA256', $header . '.' . $payload, $key, true);
        $sign = base64url_encode($sign);
        //token 
        $token = $header . '.' . $payload . '.' . $sign;

        return $token;

    }


    protected function callApiwithHeaderRech($url, $method, $sendingData, $newHeader)
    {

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_POSTFIELDS => $sendingData,
            CURLOPT_HTTPHEADER => $newHeader,
        ));
        $response = curl_exec($curl);
        curl_close($curl);

        /* if (!Str::contains($response, "\"status\":") && !Str::contains($response, "\"postpaid\":") && !Str::contains($response, "\"success\":")) {
             $rData = array(
                 'status' => 'ERROR',
                 'msg' => 'Server timeout!!'
                 );
             return json_encode($rData);
         }*/
        return $response;

    }

    //     protected function callNoHeaderApi($url, $method, $sendingData, $newHeader = [])
//     {
//         $curl = curl_init();

    //         $options = [
//             CURLOPT_URL => $url,
//             CURLOPT_RETURNTRANSFER => true,
//             CURLOPT_ENCODING => '',
//             CURLOPT_MAXREDIRS => 10,
//             CURLOPT_TIMEOUT => 0,
//             CURLOPT_FOLLOWLOCATION => true,
//             CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
//             CURLOPT_CUSTOMREQUEST => $method,
//             CURLOPT_POSTFIELDS => $sendingData,
//         ];

    //         if (!empty($newHeader)) {
//             $options[CURLOPT_HTTPHEADER] = $newHeader;
//         }

    //         curl_setopt_array($curl, $options);

    //         curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
// curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);

    //         $response = curl_exec($curl);
// //         if ($response === false) {
// //     dd(curl_error($curl));
// // }

    //         curl_close($curl);

    //         return $response;
//     }



    //    protected public function callNoHeaderApi($url)
//     {
//         $curl = curl_init();

    //         curl_setopt_array($curl, [

    //             CURLOPT_URL => $url,

    //             CURLOPT_RETURNTRANSFER => true,

    //             CURLOPT_POST => true,

    //             CURLOPT_SSL_VERIFYPEER => false,
//             CURLOPT_SSL_VERIFYHOST => false,
//         ]);

    //         $response = curl_exec($curl);

    //         if ($response === false) {

    //             $curlError = curl_error($curl);

    //             curl_close($curl);

    //             return json_encode([
//                 'status' => 'ERROR',
//                 'message' => $curlError
//             ]);
//         }

    //         curl_close($curl);

    //         return $response;
//     }
    protected function callApi($url, $method, $data, $header)
    {
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_POSTFIELDS => $data,
        ));
        if ($header != '') {
            curl_setopt($curl, CURLOPT_HTTPHEADER, array(
                'Content-Type: application/json',
            ));
        }
        $response = curl_exec($curl);
        curl_close($curl);

        if (!Str::contains($response, "\"status\":") && !Str::contains($response, "\"postpaid\":")) {
            $rData = array(
                'status' => 'ERROR',
                'msg' => 'Server timeout!!'
            );
            return json_encode($rData);
        }
        return $response;
    }
    protected function callApiwithHeader($url, $method, $sendingData, $newHeader)
    {
        /*$nh=[];
        foreach($newHeader as $k=>$v){
            $nh[]="$k:$v";
        }
        $headers=array_merge($nh,array(
            'Content-Type: application/json'
            ));*/
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_POSTFIELDS => $sendingData,
            CURLOPT_HTTPHEADER => $newHeader,
        ));
        $response = curl_exec($curl);
        curl_close($curl);

        /* if (!Str::contains($response, "\"status\":") && !Str::contains($response, "\"postpaid\":") && !Str::contains($response, "\"success\":")) {
             $rData = array(
                 'status' => 'ERROR',
                 'msg' => 'Server timeout!!'
                 );
             return json_encode($rData);
         }*/
        return $response;
    }
    protected function insertdata($table, $data)
    {
        $res = DB::table($table)->insert($data);
        if (!$res)
            return false;
        return true;
    }
    protected function updatewallet($uid, $amount)
    {
        DB::table('users')->where('id', $uid)->update(['wallet' => $amount]);
    }

    // Check wallet hold or not
    public function checkAvailableWallet($uid, $amount)
    {
        $user = DB::table('users')
            ->where('id', $uid)
            ->first();

        if (!$user) {
            return false;
        }

        $hold = $user->hold_amount ?? 0;

        $available = $user->wallet - $hold;

        if ($amount > $available) {

            throw new \Exception(
                "Wallet amount is locked. Available balance: " . $available
            );
        }

        return true;
    }
    public function debitEntry($uid, $type, $txnid, $amount, $remark = null)
    {
        $uuser = DB::table('users')->where('id', $uid)->first();

        // Hold Check
        $availableWallet = $this->checkAvailableWallet($uid, $amount);

        if (!$availableWallet) {
            return false;
        }
        $wallet = $this->checkwallet($uid);
        $walletentry = array(
            'uid' => $uid,
            'type' => $type,
            'txntype' => 'DEBIT',
            // 'remark' => $type . "-" . $uuser->username,
            'remark' => !empty($remark)
                ? $remark
                : $type . "-" . $uuser->username,
            'txnid' => $txnid,
            'amount' => $amount,
            'opening' => $wallet,
            'closing' => $wallet - $amount,
        );
        DB::table('wallet')->insert($walletentry);
        $this->updatewallet($uid, $wallet - $amount);
        $data = [
            'date' => Carbon::now('Asia/Kolkata')->format('Y-m-d H:i:s'),
            'txnid' => $txnid,
            'amount' => $amount,
            'view' => 'mail.transaction.debit',
            'subject' => 'Debit alert',
            'logo' => DB::table('settings')->where('name', 'logo')->first()->value,
            'name' => DB::table('users')->where('id', $uid)->get()->pluck('name'),
            'message' => 'Your wallet has been debited the sum of ' . $amount . ' towards ' . $type,
        ];
        $usermail = DB::table('users')->where('id', $uid)->get()->pluck('email');
        Mail::to($usermail)->send(new SendEmail($data));
    }

    // protected function upliadFile($file) # do not correct spel mistake
    // {
    //     $imagePath = "";
    //     if ($file->isValid()) {
    //         $imageName = uniqid() . time() . '.' . $file->getClientOriginalExtension();
    //         $relativePath = $file->storeAs('images', $imageName, 'public');

    //         $pathWithPrefix = 'public/app/public/' . $relativePath;
    //         $imagePath = url($pathWithPrefix);

    //     }
    //     return $imagePath;
    // }
//     protected function upliadFile($file)
// {
//     $imagePath = "";

    //     if ($file->isValid()) {

    //         $imageName = uniqid() . time() . '.' . $file->getClientOriginalExtension();

    //         // save in public/assets/images
//         $file->move(base_path('storage/app/images'), $imageName);

    //         // save full url in DB
//         $imagePath = url('storage/app/images/' . $imageName);
//     }

    //     return $imagePath;
// }
    // protected function upliadFile($file)
    // {
    //     $imagePath = "";

    //     if ($file->isValid()) {

    //         $imageName = uniqid() . time() . '.' . $file->getClientOriginalExtension();

    //         // Save file
    //         $file->move(base_path('app/public/images'), $imageName);
    //         // dd($file);
    //         // dd(base_path('app/public/images'));

    //         // Save URL in DB
    //         $imagePath = url('app/public/images/' . $imageName);
    //         // dd($imagePath);
    //     }

    //     return $imagePath;

    // }
    protected function upliadFile($file)
    {
        // dd([
        //     'base_path' => base_path(),
        //     'public_path' => public_path(),
        //     'app_path' => app_path(),
        // ]);
        $imagePath = "";

        if ($file->isValid()) {

            $imageName = uniqid() . time() . '.' . $file->getClientOriginalExtension();

            // Create folder if not exists
            $destination = public_path('app/public/images');

            if (!file_exists($destination)) {
                mkdir($destination, 0755, true);
            }

            // Save image
            $file->move($destination, $imageName);

            // Save URL in DB
            $imagePath = url('app/public/images/' . $imageName);
        }

        return $imagePath;
    }

    function fileUpload($path = "uploads", $file)
    {
        return $file->move($path, uniqid() . "." . $file->extension());

    }

    function fileUploadpdf($path = "uploads", $file)
    {
        if ($file->getClientOriginalExtension() !== 'pdf') {
            throw new \Exception("Only PDF files are allowed.");
        }

        $filename = uniqid() . '.' . $file->extension();

        $file->move($path, $filename);

        return $path . '/' . $filename;
    }



    protected function updateData($table, $primary, $pvalue, $data)
    {
        DB::table($table)->where($primary, $pvalue)->update($data);
    }
    public function creditEntry($uid, $type, $txnid, $amount, $remark = null)
    {

        $uuser = DB::table('users')->where('id', $uid)->first();
        $wallet = $this->checkwallet($uid);
        $walletentry = array(
            'uid' => $uid,
            'txn_uid' => $this->txnUserId ?? null,
            'type' => $type,
            'txntype' => 'CREDIT',
            // 'remark' => $type . "-" . $uuser->username,
            'remark' => !empty($remark)
                ? $remark
                : $type . "-" . $uuser->username,
            'txnid' => $txnid,
            'amount' => $amount,
            'opening' => $wallet,
            'closing' => $wallet + $amount,
        );
        DB::table('wallet')->insert($walletentry);
        $this->updatewallet($uid, $wallet + $amount);
        $data = [
            'date' => Carbon::now()->format('Y-m-d H:i:s'),
            'txnid' => $txnid,
            'amount' => $amount,
            'view' => 'mail.transaction.credit',
            'subject' => 'Credit alert',
            'logo' => DB::table('settings')->where('name', 'logo')->first()->value,
            'name' => DB::table('users')->where('id', $uid)->get()->pluck('name'),
            'message' => 'Your wallet has been credited the sum of ' . $amount . ' towards ' . $type,
        ];
        $usermail = DB::table('users')->where('id', $uid)->get()->pluck('email');
        Mail::to($usermail)->send(new SendEmail($data));
    }
    protected function txnvia()
    {
        return $getMode = DB::table('settings')->where('name', 'txnvia')->first()->value;
    }
    private function tableToBeTruncate()
    {
        $tableToBeTruncate = ['app', 'aepskyc', 'bank', 'app_dmt', 'bbpstxn', 'bbps_data', 'dmrtxn', 'iaepstxn', 'kyc', 'loginlog', 'otherservices', 'pancoupontxn', 'payoutaccount', 'psa', 'qtransfertxn', 'qtra_acc', 'qtra_otp', 'rechargetxn', 'register', 'test', 'ticket', 'topup', 'transaction', 'users', 'wallet', 'wallet_to_wallet'];
    }
    protected function distributeCommission($uid, $type, $table, $amount, $txnid)
    {
        $ownerRow = "";
        $txnUser = User::where('id', $uid)->select('id', 'package', 'owner', 'wallet')->get();
        $txnUser = $txnUser[0];

        $userCharge = $this->checkcharge($amount, $table, $txnUser->package);
        while ($txnUser->owner != 0 && $txnUser->owner != "" && $txnUser->owner != null) {
            $this->txnUserId = $uid;
            $ownerRow = User::where('id', $txnUser->owner)->select('id', 'package', 'owner', 'wallet')->get();
            $ownerRow = $ownerRow[0];
            $txnuserCharge = $this->checkcharge($amount, $table, $ownerRow->package);
            $netCommission = (double) $userCharge - (double) $txnuserCharge;
            $this->creditEntry($ownerRow->id, $type, $txnid, round($netCommission, 2));
            $userCharge = $txnuserCharge;
            $txnUser = $ownerRow;
        }
        return true;
    }

    protected function aepscheckwallet($uid)
    {
        return DB::table('users')->where('id', $uid)->first()->aepsWallet;
    }
    protected function aepsupdatewallet($uid, $amount)
    {
        DB::table('users')->where('id', $uid)->update(['aepsWallet' => $amount]);
    }

    protected function aepscreditEntry($uid, $type, $txnid, $amount)
    {
        $uuser = DB::table('users')->where('id', $uid)->first();
        $wallet = $this->aepscheckwallet($uid);
        $walletentry = array(
            'uid' => $uid,
            'txn_uid' => $this->txnUserId ?? null,
            'type' => $type,
            'txntype' => 'CREDIT',
            'remark' => $type . "-" . $uuser->username,
            'txnid' => $txnid,
            'amount' => $amount,
            'opening' => $wallet,
            'closing' => $wallet + $amount,
        );
        DB::table('wallet')->insert($walletentry);
        $this->aepsupdatewallet($uid, $wallet + $amount);
        $data = [
            'date' => Carbon::now()->format('Y-m-d H:i:s'),
            'txnid' => $txnid,
            'amount' => $amount,
            'view' => 'mail.transaction.credit',
            'subject' => 'Credit alert',
            'logo' => DB::table('settings')->where('name', 'logo')->first()->value,
            'name' => DB::table('users')->where('id', $uid)->get()->pluck('name'),
            'message' => 'Your wallet has been credited the sum of ' . $amount . ' towards ' . $type,
        ];
        $usermail = DB::table('users')->where('id', $uid)->get()->pluck('email');
        Mail::to($usermail)->send(new SendEmail($data));
    }

    protected function aepsdebitEntry($uid, $type, $txnid, $amount)
    {
        $uuser = DB::table('users')->where('id', $uid)->first();
        $wallet = $this->aepscheckwallet($uid);
        $walletentry = array(
            'uid' => $uid,
            'type' => $type,
            'txntype' => 'DEBIT',
            'remark' => $type . "-" . $uuser->username,
            'txnid' => $txnid,
            'amount' => $amount,
            'opening' => $wallet,
            'closing' => $wallet - $amount,
        );
        DB::table('wallet')->insert($walletentry);
        $this->aepsupdatewallet($uid, $wallet - $amount);
        $data = [
            'date' => Carbon::now()->format('Y-m-d H:i:s'),
            'txnid' => $txnid,
            'amount' => $amount,
            'view' => 'mail.transaction.debit',
            'subject' => 'Debit alert',
            'logo' => DB::table('settings')->where('name', 'logo')->first()->value,
            'name' => DB::table('users')->where('id', $uid)->get()->pluck('name'),
            'message' => 'Your wallet has been debited the sum of' . $amount . ' towards ' . $type,
        ];
        $usermail = DB::table('users')->where('id', $uid)->get()->pluck('email');
        Mail::to($usermail)->send(new SendEmail($data));
    }

    protected function distributeComm($uid, $type, $table, $amount, $txnid, $operatorId)
    {
        $ownerRow = "";
        $txnUser = User::where('id', $uid)->select('id', 'package', 'owner', 'wallet')->get();


        $txnUser = $txnUser[0];
        $majorTable = ['comissionv2', 'bbps'];
        $minorTable = ['coponcharge', 'mscom', 'accountVerify'];

        if (in_array($table, $majorTable)) {
            if ($table == 'comissionv2')
                $operator = 'operator';
            else
                $operator = 'opid';

            $userCommissionRow = DB::table($table)->where($operator, $operatorId)->where('package', $txnUser->package)->first();
            // dd($userCommissionRow);
            if ($userCommissionRow->percent == 1)
                $userCommission = $amount * ($userCommissionRow->amount / 100);
            else
                $userCommission = $userCommissionRow->amount;

            //dd($txnUser->owner);

            while ($txnUser->owner != 0 && $txnUser->owner != "" && $txnUser->owner != null) {

                $this->txnUserId = $uid;
                $ownerRow = User::where('id', $txnUser->owner)->select('id', 'package', 'owner', 'wallet')->get();
                $ownerRow = $ownerRow[0];
                $userCommissionRow = DB::table($table)->where($operator, $operatorId)->where('package', $ownerRow->package)->first();
                if ($userCommissionRow->percent == 1)
                    $commission = $amount * ($userCommissionRow->amount / 100);
                else
                    $commission = $userCommissionRow->amount;
                $netCommission = (double) $commission - (double) $userCommission;
                $this->creditEntry($ownerRow->id, $type, $txnid, round($netCommission, 2));
                $userCommission = $commission;
                $txnUser = $ownerRow;
            }


        } else if (in_array($table, $minorTable)) {
            $userCommissionRow = DB::table($table)->where('package', $txnUser->package)->first();
            if ($userCommissionRow->percent == 1)
                $userCommission = $amount * ($userCommissionRow->amount / 100);
            else
                $userCommission = $userCommissionRow->amount;
            while ($txnUser->owner != 0 && $txnUser->owner != "" && $txnUser->owner != null) {
                $this->txnUserId = $uid;
                $ownerRow = User::where('id', $txnUser->owner)->select('id', 'package', 'owner', 'wallet')->get();
                $ownerRow = $ownerRow[0];
                $userCommissionRow = DB::table($table)->where('package', $ownerRow->package)->first();
                if ($userCommissionRow->percent == 1)
                    $commission = $amount * ($userCommissionRow->amount / 100);
                else
                    $commission = $userCommissionRow->amount;
                if ($table == 'mscom')
                    $netCommission = (double) $commission - (double) $userCommission;
                else
                    $netCommission = (double) $userCommission - (double) $commission;
                $this->creditEntry($ownerRow->id, $type, $txnid, round($netCommission, 2));
                $userCommission = $commission;
                $txnUser = $ownerRow;
            }
        }
        return true;
    }


    protected function retailordistributeComm($uid, $type, $table, $amount, $txnid, $operatorId)
    {
        $ownerRow = "";
        $txnUser = User::where('id', $uid)->select('id', 'package', 'owner', 'wallet')->get();


        $txnUser = $txnUser[0];
        $majorTable = ['comissionv2', 'bbps'];
        $minorTable = ['coponcharge', 'mscom', 'accountVerify'];

        if (in_array($table, $majorTable)) {
            if ($table == 'comissionv2')
                $operator = 'operator';
            else
                $operator = 'opid';

            $userCommissionRow = DB::table($table)->where($operator, $operatorId)->where('package', $txnUser->package)->first();
            // dd($userCommissionRow);
            if ($userCommissionRow->percent == 1)
                $userCommission = $amount * ($userCommissionRow->amount / 100);
            else
                $userCommission = $userCommissionRow->amount;





            $this->txnUserId = $uid;
            $ownerRow = User::where('id', $uid)->select('id', 'package', 'owner', 'wallet')->get();


            $ownerRow = $ownerRow[0];



            $userCommissionRow = DB::table($table)->where($operator, $operatorId)->where('package', $ownerRow->package)->first();


            if ($userCommissionRow->percent == 1)
                $commission = $amount * ($userCommissionRow->amount / 100);
            else
                $commission = $userCommissionRow->amount;



            //$netCommission = (double)$commission - (double) $userCommission;
            $netCommission = (double) $commission;


            $this->creditEntry($ownerRow->id, $type, $txnid, round($netCommission, 2));
            $userCommission = $commission;
            $txnUser = $ownerRow;


            //dd('fsdf');



        }

        return true;
    }







    protected function pushAndroid($registration_id = null, $data = null)
    {
        $url = 'https://fcm.googleapis.com/fcm/send';
        if (is_array($registration_id)) {
            $fields = array(
                'registration_ids' => $registration_id,
                'data' => $data,
                'time_to_live' => 9000,
                'delay_while_idle' => true,
                'priority' => 'high',
                'ttl' => 3600,
                'timestamp' => 3600,
                'sound' => 'default'
            );
        } else {
            $fields = array(
                'to' => $registration_id,
                'data' => $data,
                'ttl' => 3600,
                'timestamp' => 3600,
                'sound' => 'default'
            );
        }

        $headers = array('Authorization' => 'key=AAAAWZoa1A8:APA91bGZaJBf4GB1b024xbKfO7iQHmoLgSD4aex66eCNUjR-n2_ecaEYt-8kywA5dSiHC1fKQAlnvwBQzkR6XHNQ_MzLgM71G4hfHK0YI2NACMWXlP5m5WG8Dy00RBfoSX6oJJgidSTw');
        $response = $this->callApiwithHeader($url, 'POST', json_encode($fields), $headers);
        dd($response);
    }
    protected function makeCurlRequest($url, $method, $data, $headers = [])
    {
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_POSTFIELDS => $data,
            CURLOPT_HTTPHEADER => $headers,
        ]);
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);
        return $response;
    }



    protected function checkchargepg($amount, $uuid, $pg_id)
    {
        $amount = (float) $amount;

        $user = User::where('id', $uuid)->select('id')->first();
        if (!$user) {
            return 0;
        }

        $charge = DB::table('pg_charges_users')
            ->where('user_id', $uuid)
            ->where('pg_id', $pg_id)
            ->select('pg_charges', 'charges_type')
            ->first();
        if (!$charge) {
            return 0;
        }


        $txnCharge = 0;
        if ($charge->charges_type === 'percentage') {
            $txnCharge = ($amount * $charge->pg_charges) / 100;
        } else {
            $txnCharge = (float) $charge->pg_charges;
        }

        return $txnCharge;
    }

    protected function kycwalletcheckchargepg($amount, $uuid)
    {
        $amount = (float) $amount;
        $user = User::where('id', $uuid)->select('id')->first();
        if (!$user) {
            return 0;
        }

        $charge = DB::table('KycPayoutCharges')
            ->where('user_id', $uuid)
            ->select('charges', 'type')
            ->first();

        if (!$charge) {
            return 0;
        }

        $txnCharge = 0;
        if ($charge->type === 'present') {
            $txnCharge = ($amount * $charge->charges) / 100;
        } else {
            $txnCharge = (float) $charge->charges;
        }
        return $txnCharge;
    }



    protected function pgdistributeCommission($uuid, $type, $amount, $txnid, $pg_id)
    {
        $txnUser = User::where('id', $uuid)->select('id', 'role', 'owner', 'wallet')->first();
        if (!$txnUser) {
            return false;
        }

        $userCharge = $this->checkchargepg($amount, $uuid, $pg_id);
        while (!empty($txnUser->owner)) {
            $ownerRow = User::where('id', $txnUser->owner)->select('id', 'role', 'owner', 'wallet')->first();

            if (!$ownerRow) {
                break;
            }
            $txnuserCharge = $this->checkchargepg($amount, $ownerRow->id, $pg_id);
            $netCommission = (double) $userCharge - (double) $txnuserCharge;
            if ($netCommission > 0) {
                $this->creditEntry($ownerRow->id, $type, $txnid, round($netCommission, 2));
            }
            $userCharge = $txnuserCharge;
            $txnUser = $ownerRow;
        }

        return true;
    }


    protected function KycwalletdistributeCommission($uuid, $type, $amount, $txnid)
    {

        $txnUser = User::where('id', $uuid)->select('id', 'role', 'owner', 'wallet')->first();
        if (!$txnUser) {
            return false;
        }

        $userCharge = $this->kycwalletcheckchargepg($amount, $uuid);

        while (!empty($txnUser->owner)) {
            $ownerRow = User::where('id', $txnUser->owner)->select('id', 'role', 'owner', 'wallet')->first();
            if (!$ownerRow) {
                break;
            }

            $txnuserCharge = $this->kycwalletcheckchargepg($amount, $ownerRow->id);
            $netCommission = (double) $userCharge - (double) $txnuserCharge;

            if ($netCommission < 0) {

                $this->creditEntry($ownerRow->id, $type, $txnid, 0);
            } else {
                // If commission is positive or zero, credit normally
                $this->creditEntry($ownerRow->id, $type, $txnid, round($netCommission, 2));
            }

            $userCharge = $txnuserCharge;
            $txnUser = $ownerRow;
        }

        return true;
    }

    protected function WalletppiTokenGen()
    {

        function base64url_encode($data)
        {
            return rtrim(strtr(base64_encode($data), '+/', '-'), '=');

        }

        $key = "UFMwMDE4NTVjMTRhNjhhM2Q0MjBmNjQ3ODI2OThiZGZlZjY0YzgwMA==";

        // Using Carbon to get the current timestamp
        $date = Carbon::now();

        // Header
        $header = [
            'typ' => 'JWT',
            'alg' => 'HS256'
        ];

        $rrid = rand(100000, 999999);
        // Payload
        $payload = [
            'timestamp' => $date->timestamp,  // Get current timestamp
            'partnerId' => 'PS001855',
            'reqid' => $rrid
        ];

        // JSON encode the header and payload
        $header = json_encode($header);
        $payload = json_encode($payload);

        // Base64url encode the header and payload
        $header = base64url_encode($header);
        $payload = base64url_encode($payload);

        // Create the signature using HMAC SHA256
        $sign = hash_hmac('SHA256', $header . '.' . $payload, $key, true);
        $sign = base64url_encode($sign);

        // Create the JWT token
        $token = $header . '.' . $payload . '.' . $sign;
        return $token;

    }
    protected function ppidebitEntry($uid, $type, $txnid, $amount)
    {
        $uuser = DB::table('users')->where('id', $uid)->first();
        $wallet = $this->checkwallet($uid);
        $walletentry = array(
            'uid' => $uid,
            'type' => $type,
            'txntype' => 'DEBIT',
            'remark' => $type . "-" . $uuser->username,
            'txnid' => $txnid,
            'amount' => $amount,
            'opening' => $wallet,
            'closing' => $wallet,
        );
        DB::table('wallet')->insert($walletentry);
        $data = [
            'date' => Carbon::now('Asia/Kolkata')->format('Y-m-d H:i:s'),
            'txnid' => $txnid,
            'amount' => $amount,
            'view' => 'mail.transaction.debit',
            'subject' => 'Debit alert',
            'logo' => DB::table('settings')->where('name', 'logo')->first()->value,
            'name' => DB::table('users')->where('id', $uid)->get()->pluck('name'),
            'message' => 'Your wallet has been debited the sum of ' . $amount . ' towards ' . $type,
        ];
        $usermail = DB::table('users')->where('id', $uid)->get()->pluck('email');
        Mail::to($usermail)->send(new SendEmail($data));
    }
    protected function uatAccounttockanGen()
    {

        function base64url_encode($data)
        {
            return rtrim(strtr(base64_encode($data), '+/', '-'), '=');

        }

        $key = "UTA5U1VEQXdNREF4VFZSSmVrNUVWVEpPZWxVd1RuYzlQUT09";

        // Using Carbon to get the current timestamp

        $date = new Datetime();
        $header = [
            'typ' => 'JWT',
            'alg' => 'HS256'
        ];

        $rrid = rand(100000, 999999);
        // Payload
        $payload = [
            'timestamp' => $date->getTimestamp(),
            'partnerId' => 'CORP00001',
            'reqid' => $rrid
        ];

        // JSON encode the header and payload
        $header = json_encode($header);
        $payload = json_encode($payload);

        // Base64url encode the header and payload
        $header = base64url_encode($header);
        $payload = base64url_encode($payload);

        // Create the signature using HMAC SHA256
        $sign = hash_hmac('SHA256', $header . '.' . $payload, $key, true);
        $sign = base64url_encode($sign);

        // Create the JWT token
        $token = $header . '.' . $payload . '.' . $sign;
        return $token;

    }
    function accountVerifymtb($account, $ifsc, $refid)
    {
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
            CURLOPT_POSTFIELDS => array('account' => $account, 'ifsc' => $ifsc, 'refid' => $refid),
            CURLOPT_HTTPHEADER => array(
                'ApiKey: c4a1920cd4842cccb77caed87f08473589a3339a6e315e4b67cdea924c1e7305',
                'SecretKey: 792646320baa5a59d75b5a07f8944a00e4e11e2b16bea1840cf9b00446b491941bc67130594f63e566988e0226968d2a',
                'UserId: 606081243',
                ': '
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        echo $response;
    }

    /*     protected function checkchargeppi($amount, $uuid)
         {
             $amount = (int)$amount;

             // Get user by UUID
             $user = DB::table('users')->where('id', $uuid)->first();

             if (!$user) {
                 return false; // User not found
             }

             $package = (int)($user->role ?? 0); // or default to 0 if null

             $charge = DB::table('ppiCommCharges')
                 ->where('froma', '<=', $amount)
                 ->where('toa', '>=', $amount)
                 ->where('package', $package)
                 ->first();

             if (!$charge) {
                 return false;
             }

             if ($charge->percent == 1) {
                 $this->txnCharge = $amount * ($charge->amount) / 100;
             } else {
                 $this->txnCharge = $charge->amount;
             }

             return $this->txnCharge;
         }*/


    protected function checkchargeppi($amount, $uuid)
    {
        $amount = (float) $amount;
        $user = User::where('id', $uuid)->select('id')->first();
        if (!$user) {
            return 0;
        }

        $charge = DB::table('ppiusercharges')
            ->where('user_id', $uuid)
            ->where('from', '<=', $amount)
            ->where('to', '>=', $amount)
            ->select('charges', 'type')
            ->first();

        if (!$charge) {
            return 0;
        }

        $txnCharge = 0;
        if ($charge->type === 'present') {
            $txnCharge = ($amount * $charge->charges) / 100;
        } else {
            $txnCharge = (float) $charge->charges;
        }
        return $txnCharge;
    }

    protected function ppidistributeCommission($uuid, $type, $amount, $txnid)
    {
        $txnUser = User::where('id', $uuid)->select('id', 'role', 'owner', 'wallet')->first();

        if (!$txnUser) {
            return false;
        }

        $userCharge = $this->checkchargeppi($amount, $uuid);
        while (!empty($txnUser->owner)) {
            $ownerRow = User::where('id', $txnUser->owner)->select('id', 'role', 'owner', 'wallet')->first();

            if (!$ownerRow) {
                break;
            }

            $txnuserCharge = $this->checkchargeppi($amount, $ownerRow->id);

            $netCommission = (double) $userCharge - (double) $txnuserCharge;
            if ($netCommission > 0) {
                $this->creditEntry($ownerRow->id, $type, $txnid, round($netCommission, 2));
            }

            $userCharge = $txnuserCharge;
            $txnUser = $ownerRow;
        }
        return true;
    }


}