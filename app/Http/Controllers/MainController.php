<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Mail\SendEmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use DB;
use Carbon\Carbon;
use PDF;
use Mpdf\Mpdf;
use App\Models\User;
use App\Models\AadharKycDetail as AadharKyc;
use Illuminate\Support\Str;
use App\Mail\OtpMail;


class MainController extends Controller
{
    protected function compareWallet($from, $to)
    {
        $total = DB::table('wallet')->whereBetween('date', [$from, $to])->where(['txntype' => 'CREDIT', 'uid' => session('uid'), 'type' => ['MSI-COMMISSION', 'CW-COMMISSION', 'RECHARGE-COMMISSION', 'DMT-Commission']])->sum('amount');
        return $total;

    }

    public function kycPending()
    {
        $logo = DB::table('settings')->where('name', 'logo')->first()->value;
        $title = DB::table('settings')->where('name', 'title')->first()->value;
        $supportEmail = DB::table('settings')->where('name', 'cemail')->first()->value;
        $supportContact = DB::table('settings')->where('name', 'cnumber')->first()->value;
        return view('kyc.pending', ['logo' => $logo, 'title' => $title, 'supportEmail' => $supportEmail, 'supportContact' => $supportContact]);
    }

    protected function previousTransactions()
    {
        $yesterDayStart = date('Y-m-d H:i:s', strtotime(Carbon::now()->startOfDay()->subDay()));
        $yesterDayend = date('Y-m-d H:i:s', strtotime(Carbon::now()->endOfDay()->subDay()));
        $todayStart = date('Y-m-d H:i:s', strtotime(Carbon::now()->startOfDay()));
        $todayCurrent = date('Y-m-d H:i:s', strtotime(Carbon::now()));
        #AEPS
        $yseterDayAeps = DB::table('iaepstxn')->whereBetween('date', [$yesterDayStart, $yesterDayend])->where(['status' => 'SUCCESS', 'uid' => session('uid')])->sum('txnamount');
        $todayDayAeps = DB::table('iaepstxn')->whereBetween('date', [$todayStart, $todayCurrent])->where(['status' => 'SUCCESS', 'uid' => session('uid')])->sum('txnamount');
        #DMT
        $yseterDayDmt = DB::table('dmrtxn')->whereBetween('date', [$yesterDayStart, $yesterDayend])->where(['status' => 'SUCCESS', 'uid' => session('uid')])->sum('amount');
        $todayDayDmt = DB::table('dmrtxn')->whereBetween('date', [$todayStart, $todayCurrent])->where(['status' => 'SUCCESS', 'uid' => session('uid')])->sum('amount');
        #UTI
        $yseterDayUti = DB::table('pancoupontxn')->whereBetween('date', [$yesterDayStart, $yesterDayend])->where(['status' => 'SUCCESS', 'uid' => session('uid')])->sum('amount');
        $todayDayUti = DB::table('pancoupontxn')->whereBetween('date', [$todayStart, $todayCurrent])->where(['status' => 'SUCCESS', 'uid' => session('uid')])->sum('amount');
        #quick transfer
        $yseterDayQt = DB::table('qtransfertxn')->whereBetween('date', [$yesterDayStart, $yesterDayend])->where(['status' => 'SUCCESS', 'uid' => session('uid')])->sum('amount');
        $todayDayQt = DB::table('qtransfertxn')->whereBetween('date', [$todayStart, $todayCurrent])->where(['status' => 'SUCCESS', 'uid' => session('uid')])->sum('amount');
        #payout
        $yseterDayPayout = DB::table('payouttxn')->whereBetween('date', [$yesterDayStart, $yesterDayend])->where(['status' => 'SUCCESS', 'uid' => session('uid')])->sum('amount');
        $todayDayPayout = DB::table('payouttxn')->whereBetween('date', [$todayStart, $todayCurrent])->where(['status' => 'SUCCESS', 'uid' => session('uid')])->sum('amount');
        #bbps
        $yseterDayBbps = DB::table('bbpstxn')->whereBetween('date', [$yesterDayStart, $yesterDayend])->where(['status' => 'SUCCESS', 'uid' => session('uid')])->sum('amount');
        $todayDayBbps = DB::table('bbpstxn')->whereBetween('date', [$todayStart, $todayCurrent])->where(['status' => 'SUCCESS', 'uid' => session('uid')])->sum('amount');
        #Recharge mobile
        $yseterDayMobile = DB::table('rechargetxn')->whereBetween('date', [$yesterDayStart, $yesterDayend])->where(['status' => 'SUCCESS', 'uid' => session('uid')])->where('operator', '<=', 5)->sum('amount');
        $todayDayMobile = DB::table('rechargetxn')->whereBetween('date', [$todayStart, $todayCurrent])->where(['status' => 'SUCCESS', 'uid' => session('uid')])->where('operator', '<=', 5)->sum('amount');
        $shopStatus = DB::table('kyc')->where('uid', session('uid'))->first(['shopname']);

        #Recharge Dth
        $yseterDayDth = DB::table('rechargetxn')->whereBetween('date', [$yesterDayStart, $yesterDayend])->where(['status' => 'SUCCESS', 'uid' => session('uid')])->where('operator', '>', 5)->sum('amount');
        $todayDayDth = DB::table('rechargetxn')->whereBetween('date', [$todayStart, $todayCurrent])->where(['status' => 'SUCCESS', 'uid' => session('uid')])->where('operator', '>', 5)->sum('amount');

        $data = array(
            'yesterDayAeps' => $yseterDayAeps,
            'todayDayAeps' => $todayDayAeps,
            'aepsProfit' => $yseterDayAeps * ($todayDayAeps / 100),
            'yesterDayDmt' => $yseterDayDmt,
            'todayDayDmt' => $todayDayDmt,
            'dmtProfit' => $yseterDayDmt * ($todayDayDmt / 100),
            'yesterDayQt' => $yseterDayQt,
            'todayDayQt' => $todayDayQt,
            'qtProfit' => $yseterDayQt * ($todayDayQt / 100),
            'yesterDayPayout' => $yseterDayPayout,
            'todayDayPayout' => $todayDayPayout,
            'payoutProfit' => $yseterDayPayout * ($todayDayPayout / 100),
            'yesterDayBbps' => $yseterDayBbps,
            'todayDayBbps' => $todayDayBbps,
            'bbpsProfit' => $yseterDayBbps * ($todayDayBbps / 100),
            'yesterDayMobile' => $yseterDayMobile,
            'todayDayMobile' => $todayDayMobile,
            'mobileProfit' => $yseterDayMobile * ($todayDayMobile / 100),
            'yesterDayDth' => $yseterDayDth,
            'todayDayDth' => $todayDayDth,
            'dthProfit' => $yseterDayDth * ($todayDayDth / 100),
            'yesterDayUti' => $yseterDayUti,
            'todayDayUti' => $todayDayUti,
            'shopname' => $shopStatus->shopname,
            'utiProfit' => $yseterDayUti * ($todayDayUti / 100),
        );
        return $data;
    }

    protected function overalCommission($from, $to, $uid)
    {

        $commissionTypes = ['MSI-COMMISSION', 'CW-COMMISSION', 'AP-COMMISSION', 'BBPS-COMMISSION', 'DMT-Commission', 'PYT-Commission', 'PYT-COMMISSION', 'QT-Commission', 'Xpress Commission', 'QT-COMMISSION', 'RECHARGE-COMMISSION', 'AP-Commission'];
        $chargesTypes = ['AP-CHARGE', 'DMT-CHARGE', 'DMT-CHARGE-R', 'Payout-charge', 'PAYOUT-CHARGE', 'PAYOUT-CHARGE-REFUND', 'QT-Charge', 'QT-CHARGE', 'QT-CHARGE-R', 'RECHARGE-COMMISSION-R', 'QT-COMM-R', 'PAYOUT-COMMISSION-R'];

        $totalCommissionAmount = DB::table('wallet')
            ->whereBetween('date', [$from, $to])
            ->where('txntype', 'CREDIT')
            ->whereIn('type', $commissionTypes)
            ->where('uid', $uid)
            ->sum('amount');

        return $totalCommissionAmount;

    }



    public function index()
    {

        if (null !== (session()->get('uid'))) {
            #check for kyc
            $checkKyc = DB::table('kyc')->where('uid', session('uid'))->count();
            if ($checkKyc != 1)
                return $this->kyc_form();
            #check for pending or approved
            $checkStatus = DB::table('kyc')->where('uid', session('uid'))->first();
            $title = DB::table('settings')->where('name', 'title')->first()->value;
            $logo = DB::table('settings')->where('name', 'logo')->first()->value;
            $fav = DB::table('settings')->where('name', 'favicon')->first()->value;
            $supportEmail = DB::table('settings')->where('name', 'cemail')->first()->value;
            $supportContact = DB::table('settings')->where('name', 'cnumber')->first()->value;
            if ($checkStatus->active != 1)
                return view('kyc.pending', ['logo' => $logo, 'title' => $title, 'supportEmail' => $supportEmail, 'supportContact' => $supportContact]);
            $user = DB::table('users')->where('id', session('uid'))->first();
            #check previous day credit txn
            $news = DB::table('settings')->where('name', 'news')->first()->value;
            $offer = DB::table('settings')->where('name', 'offer')->first()->value;

            $banner = DB::table('settings')->whereIn('name', ['banner1', 'banner2', 'banner3'])->select('value as image')->get();

            $uid = session('uid');
            $todayStart = date('Y-m-d H:i:s', strtotime(Carbon::now()->startOfDay()));
            $todayCurrent = date('Y-m-d H:i:s', strtotime(Carbon::now()));
            $currentDaytotal = $this->overalCommission($todayStart, $todayCurrent, $uid);

            $commissionTypes = ['MSI-COMMISSION', 'CW-COMMISSION', 'AP-COMMISSION', 'BBPS COMMISSION', 'DMT-Commission', 'PYT-Commission', 'PYT-COMMISSION', 'QT-Commission', 'QT-COMMISSION', 'RECHARGE-COMMISSION', 'AP-Commission'];
            $chargesTypes = ['AP-CHARGE', 'DMT-CHARGE', 'DMT-CHARGE-R', 'Payout-charge', 'PAYOUT-CHARGE', 'PAYOUT-CHARGE-REFUND', 'QT-Charge', 'QT-CHARGE', 'QT-CHARGE-R', 'RECHARGE-COMMISSION-R', 'QT-COMM-R', 'PAYOUT-COMMISSION-R'];

            $todayQtCharge = DB::table('wallet')
                ->select('type', DB::raw('SUM(amount) as total_amount')) // Select type and sum of amount
                ->whereBetween('date', [$todayStart, $todayCurrent])
                ->whereIn('type', $commissionTypes)
                ->where('uid', $uid)
                ->groupBy('type') // Group by the commission type
                ->get(); // Fetch the results

            $service = DB::table('service')->first();
            $operators = DB::table('tbl_operator')
                ->where(function ($query) {
                    $query->where('category', 'Prepaid')
                        ->orWhere('category', 'Prepaid-Mobile')
                        ->orWhere('category', 'DTH');
                    ;
                })
                ->get();

            $results = DB::table('bbps_categories')->get();

            $data = [
                'service' => $service,
                'user' => $user,
                'title' => $title,
                'logo' => $logo,
                'fav' => $fav,
                'name' => $user->name,
                'wallet' => $user->wallet,
                'dayRep' => $todayQtCharge,
                'income' => $currentDaytotal,
                'userRole' => $user->role,
                'walletBalance' => $user->wallet,
                'customerName' => $user->name,
                'customerEmail' => $user->email,
                'aepswalletBalance' => $user->aepsWallet,
                'customerRole' => DB::table('role')->where('id', $user->role)->first()->name,
                'news' => $news,
                'offer' => $offer,
                'banner' => $banner,
                'profileImage' => $user->profile,
                'results' => $results,
                'operators' => $operators,
            ];
            view()->share($this->previousTransactions());
            return view("dashboard", $data);
        } else {
            return redirect()->route('user.login');
        }
    }




    private function distanceInMeters($lat1, $lng1, $lat2, $lng2)
    {
        if (
            empty($lat1) || empty($lng1) ||
            empty($lat2) || empty($lng2)
        ) {
            return 999999; // Force OTP
        }

        $earthRadius = 6371000;

        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLng / 2) * sin($dLng / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
    public function userLogin()
    {
        if (session()->has('uid'))
            return redirect()->route('home');
        $title = DB::table('settings')->where('name', 'title')->first()->value;
        $logo = DB::table('settings')->where('name', 'logo')->first()->value;
        $fav = DB::table('settings')->where('name', 'favicon')->first()->value;
        $data = ['title' => $title, 'logo' => $logo, 'fav' => $fav];
        // dd($data);
        return view("login1", $data);
    }
    // public function login(Request $res)


    // {

    //     $username = $res->username;
    //     $password = $res->password;
    //     if($username == "" || $password == "")
    //     {
    //         echo "Please Send Proper Username And Password";
    //     }
    //     else
    //     {
    //         $uc = DB::table('users')->where('username', $username)->count();
    //         if($uc == 1)
    //         {
    //             $user = DB::table('users')->where('username', $username)->first();
    //             if($user->password == $password)
    //             {
    //                 if($user->active != 1)
    //                 {
    //                     echo "User Inactive Please Contact To Administrator";
    //                     exit();
    //                 }
    //                 session()->put('tid', $user->id);
    //                 return view("loginpin");
    //             }
    //             else
    //             {
    //                 echo "Wrong Password";
    //             }
    //         }
    //         else
    //         {
    //             echo "Invalid Username";
    //         }
    //     }
    // }

    // public function login(Request $res)
    // {
    //     $phone = $res->phone;
    //     $password = $res->password;
    //     // dd($phone);

    //     if ($phone == "" || $password == "") {
    //         echo "Please provide both Phone Number and Password";
    //     } else {
    //         $uc = DB::table('users')->where('phone', $phone)->count();
    //         if ($uc == 1) {
    //             $user = DB::table('users')->where('phone', $phone)->first();
    //             if ($user->password == $password) {
    //                 if ($user->active != 1) {
    //                     echo "User Inactive. Please contact the administrator.";
    //                     exit();
    //                 }
    //                 session()->put('tid', $user->id);
    //                 return view("loginpin");
    //             } else {
    //                 echo "Incorrect Password";
    //             }
    //         } else {
    //             echo "Invalid Phone Number";
    //         }
    //     }
    // }


    public function login(Request $res)
    {
        $phone = $res->phone;
        $password = $res->password;

        if ($phone == "" || $password == "") {
            echo "Please provide both Phone Number and Password";
            exit();
        }

        $user = DB::table('users')
            ->where('phone', $phone)
            ->first();

        if (!$user) {
            echo "Invalid Phone Number";
            exit();
        }


        if ($user->password != $password) {
            echo "Incorrect Password";
            exit();
        }


        if ($user->active != 1) {
            echo "User Inactive. Please contact the administrator.";
            exit();
        }


        // Temporary user id for PIN verification
        session()->put('tid', $user->id);
        session()->put('old_login_token', $user->login_token);


        return view("loginpin");
    }
    public function loginverify(Request $res)
    {
        // dd($res->all());
        $pin = $res->pin;

        if ($pin == "") {
            echo "Please Send Proper Data";
            exit();
        }

        $tid = session()->get('tid');

        $user = DB::table('users')
            ->where('id', $tid)
            ->first();

        if (!$user) {
            echo "User Not Found";
            exit();
        }

        if ($pin != $user->pin) {
            echo "Invalid Pin";
            exit();
        }

        // Save location for login log
        session()->put('login_lat', $res->lat);
        session()->put('login_log', $res->log);

        $today = date('Y-m-d');
        $needOtp = false;
        // $currentIp = $res->ip();

        // Day First Login
        // if ($user->last_otp_date != $today) {

        //     $needOtp = true;

        // } else {

        //     $distance = $this->distanceInMeters(
        //         $user->last_login_lat,
        //         $user->last_login_lng,
        //         $res->lat,
        //         $res->log
        //     );

        //     if ($distance > 100) {     // 100 Meter
        //         $needOtp = true;
        //     }
        // }
        $today = date('Y-m-d');

        $distance = $this->distanceInMeters(
            $user->last_login_lat,
            $user->last_login_lng,
            $res->lat,
            $res->log
        );


        $needOtp = false;


        // New calendar day
        if ($user->last_otp_date != $today) {

            $needOtp = true;

        }


        // Location changed
        elseif ($distance > 100) {

            $needOtp = true;

        }


        // Same location but different device
        elseif ($user->login_token != session('old_login_token')) {

            $needOtp = true;

        }

        if ($needOtp) {

            $otp = rand(1000, 9999);
            // $otp = 1111;

            session()->put('user_otp', $otp);
            session()->put('otp_uid', $user->id);

            if (!empty($user->email)) {
                Mail::to($user->email)
                    ->send(new OtpMail($otp, $user->name));
            }

            return response()->json([
                'status' => 'OTP',
                'view' => view('admin.UserLoginOtp')->render()
            ]);
        }

        // Login Log
        DB::table('loginlog')->insert([
            'username' => $user->username,
            // 'ip' => $currentIp,
            'ip' => $res->ip(),
            'log' => session('login_log'),
            'lat' => session('login_lat'),
            'type' => 'USER',
        ]);

        DB::table('users')
            ->where('id', $user->id)
            ->update([
                'last_otp_date' => date('Y-m-d'),
                'last_login_lat' => session('login_lat'),
                'last_login_lng' => session('login_log'),
                'last_login_ip' => $res->ip(),
            ]);


        // Login Session
        session()->put('uid', $user->id);

        session()->put([
            'customerName' => $user->name,
            'customerEmail' => $user->email,
            'customerRole' => DB::table('role')
                ->where('id', $user->role)
                ->value('name')
        ]);

        $loginToken = Str::random(80);

        DB::table('users')
            ->where('id', $user->id)
            ->update([
                'login_token' => $loginToken,
                'last_login_lat' => session('login_lat'),
                'last_login_lng' => session('login_log'),
                'last_login_ip' => $res->ip(),
                'last_otp_date' => date('Y-m-d')
            ]);

        session()->put('login_token', $loginToken);

        echo 1;
    }
    public function otpverify(Request $res)
    {
        // dd($res);
        $otp = $res->otp;
        // dd($otp);

        if ($otp == "") {
            echo "Please Enter OTP";
            exit();
        }

        if ($otp != session('user_otp')) {
            echo "Invalid OTP";
            exit();
        }

        $uid = session('otp_uid');

        $user = DB::table('users')->where('id', $uid)->first();
        // dd($user);

        if (!$user) {
            echo "User Not Found";
            exit();
        }

        // Update OTP Date & Login IP
        DB::table('users')
            ->where('id', $user->id)
            ->update([
                'last_otp_date' => date('Y-m-d'),
                'last_login_lat' => session('login_lat'),
                'last_login_lng' => session('login_log'),
                'last_login_ip' => $res->ip(),
            ]);


        // Login Log
        DB::table('loginlog')->insert([
            'username' => $user->username,
            'ip' => $res->ip(),
            'log' => session('login_log'),
            'lat' => session('login_lat'),
            'type' => 'USER',
        ]);

        $loginToken = Str::random(80);

        DB::table('users')
            ->where('id', $user->id)
            ->update([
                'login_token' => $loginToken,
                'last_otp_date' => date('Y-m-d'),
                'last_login_lat' => session('login_lat'),
                'last_login_lng' => session('login_log'),
                'last_login_ip' => $res->ip()
            ]);

        session()->put('login_token', $loginToken);

        // Login Session
        session()->put('uid', $user->id);

        session()->put([
            'customerName' => $user->name,
            'customerEmail' => $user->email,
            'customerRole' => DB::table('role')
                ->where('id', $user->role)
                ->value('name')
        ]);

        // Clear Session
        session()->forget('user_otp');
        session()->forget('otp_uid');
        session()->forget('login_lat');
        session()->forget('login_log');

        echo 1;
    }


    // public function loginverify(Request $res)
    // {
    //     $pin = $res->pin;

    //     if ($pin == "") {
    //         echo "Please Send Proper Data";
    //         exit();
    //     }


    //     $tid = session()->get('tid');

    //     $user = DB::table('users')
    //         ->where('id', $tid)
    //         ->first();
    //     // dd($user);


    //     if (!$user) {
    //         echo "User Not Found";
    //         exit();
    //     }
    //     if ($pin == $user->pin) {
    //         // Save login location in session
    //         session()->put('login_lat', $res->lat);
    //         session()->put('login_log', $res->log);
    //         // Generate OTP
    //         $otp = rand(1000, 9999);


    //         session()->put('user_otp', $otp);
    //         session()->put('otp_uid', $user->id);


    //         if (!empty($user->email)) {
    //             Mail::to($user->email)
    //                 ->send(new OtpMail($otp, $user->name));
    //         }
    //         return response()->json([
    //             'status' => 'SUCCESS',
    //             'view' => view('admin.UserLoginOtp')->render()
    //         ]);

    //     } else {
    //         echo "Invalid Pin";
    //         exit();

    //     }

    // }

    // public function otpverify(Request $res)
    // {
    //     $otp = $res->otp;
    //     if ($otp == "") {
    //         echo "Please Enter OTP";
    //         exit();
    //     }

    //     $sessionOtp = session()->get('user_otp');

    //     if ($otp != $sessionOtp) {
    //         echo "Invalid OTP";
    //         exit();
    //     }

    //     $uid = session()->get('otp_uid');
    //     $user = DB::table('users')
    //         ->where('id', $uid)
    //         ->first();

    //     if (!$user) {
    //         echo "User Not Found";
    //         exit();
    //     }
    //     // Login Logs Insert
    //     $insertData = array(
    //         'username' => $user->username,
    //         'ip' => $res->ip(),
    //         'log' => session('login_log'),
    //         'lat' => session('login_lat'),
    //         'type' => 'USER',
    //     );
    //     DB::table('loginlog')->insert($insertData);

    //     // Final Login Session
    //     session()->put('uid', $user->id);
    //     $data = [
    //         'customerName' => $user->name,
    //         'customerEmail' => $user->email,
    //         'customerRole' => DB::table('role')
    //             ->where('id', $user->role)
    //             ->first()
    //             ->name
    //     ];
    //     session()->put($data);
    //     // Remove OTP
    //     session()->forget('user_otp');
    //     session()->forget('otp_uid');
    //     session()->forget('login_lat');
    //     session()->forget('login_log');

    //     echo 1;

    // }
    // public function loginverify(Request $res)
    // {
    //     $pin = $res->pin;
    //     if ($pin == "") {
    //         echo "Please Send Proper Data";
    //         exit();
    //     }

    //     $tid = session()->get('tid');
    //     $user = DB::table('users')->where('id', $tid)->first();

    //     if ($pin == $user->pin) {
    //         #insert login logs
    //         $insertData = array(
    //             'username' => $user->username,
    //             'ip' => $res->ip(),
    //             'log' => $res->log,
    //             'lat' => $res->lat,
    //             'type' => 'USER',
    //         );
    //         DB::table('loginlog')->insert($insertData);
    //         session()->put('uid', $user->id);
    //         $data = [
    //             'customerName' => $user->name,
    //             'customerEmail' => $user->email,
    //             'customerRole' => DB::table('role')->where('id', $user->role)->first()->name
    //         ];
    //         session()->put($data);
    //         echo 1;
    //     } else {
    //         echo "Invalid Pin";
    //     }

    // }



    public function logout()
    {
        session()->forget('uid');
        return redirect()->route('user.login');
    }


    public function kyc()
    {
        if (null !== (session()->get('uid'))) {
            $uid = session()->get('uid');
            $count = DB::table('kyc')->where('uid', $uid)->count();
            if ($count == "1") {
                $kyc = DB::table('kyc')->where('uid', $uid)->first();
                if ($kyc->active == "1") {
                    return redirect()->route('user.login');
                } else {
                    $title = DB::table('settings')->where('name', 'title')->first()->value;
                    $logo = DB::table('settings')->where('name', 'logo')->first()->value;
                    $data = ['title' => $title, 'logo' => $logo];
                    return view("pendingkyc", $data);
                }
            } else {
                $title = DB::table('settings')->where('name', 'title')->first()->value;
                $logo = DB::table('settings')->where('name', 'logo')->first()->value;
                $data = ['title' => $title, 'logo' => $logo];
                return view("kyc", $data);
            }
        } else {
            return redirect()->route('user.login');
        }
    }


    public function profile()
    {
        try {
            if (null !== (session()->get('uid'))) {

                $title = DB::table('settings')->where('name', 'title')->first()->value;
                $logo = DB::table('settings')->where('name', 'logo')->first()->value;
                $data = ['title' => $title, 'logo' => $logo];
                return view("profile", $data);
            } else {
                return redirect()->route('user.login');
            }
        } catch (\PDOException $e) {
            return back()->with('error', $e->getMessage());
            ;
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
            ;
        }

    }

    function forgotpass($type)
    {
        $view = view('forgotpass', ['type' => $type]);
        $html = $view->render();
        $data = array(
            'status' => 'SUCCESS',
            'view' => $html,
            'res_code' => 200
        );
        return json_encode($data);
    }
    public function forgotsend(Request $res)
    {
        $validator = Validator::make($res->all(), [
            'email' => 'required|email|unique:users,email',
        ]);
        $type = $res->type;
        $blockedUsers = ['password', 'pin'];
        if (!in_array($type, $blockedUsers)) {
            return abort(404);
        }
        if ($validator->fails()) {
            $email = $res->email;
            $userRow = User::where('email', $email)->first();
            $token = Str::random(60);
            #check if email exist 
            $checkExistance = DB::table('password_reset_tokens')->where('email', $email)->count();
            if ($checkExistance <= 0) {
                $insertData = array(
                    'email' => $email,
                    'token' => $token
                );
                DB::table('password_reset_tokens')->insert($insertData);
            } else {
                DB::table('password_reset_tokens')->where('email', $email)->update(['token' => $token]);
            }
            if ($type == 'password')
                $resetLink = url('/reset/password/' . $token);
            else
                $resetLink = url('/reset/pin/' . $token);
            
            // dd($resetLink);
            $data = [
                'view' => 'mail.password.forget',
                'subject' => ucfirst($type) . ' reset request',
                'logo' => DB::table('settings')->where('name', 'logo')->first()->value,
                'company' => DB::table('settings')->where('name', 'title')->first()->value,
                'type' => ucfirst($type),
                'reset_link' => $resetLink
            ];
            // dd($data);
            Mail::to($email)->send(new SendEmail($data));
            return response()->json(['status' => 'SUCCESS', 'message' => ucfirst($type) . ' reset link send to your registered email address', 'error' => false]);
        } else {
            return response()->json(['status' => 'ERROR', 'message' => 'This email id is not associated with any user!', 'error' => false], 400);
        }
    }

    function addmembercharges(Request $res)
    {
        $role = $res->role;
        $charge = DB::table('package')->where('role', $role)->first()->packageamt ?? 0;
        return response()->json(['status' => 'SUCCESS', 'msg' => "The charge for this package is $charge rupees. If you want to purchase it, please proceed. !!", 'res_code' => 422]);

    }
    function addmember()
    {
        if (!null == session('uid')) {
            $title = DB::table('settings')->where('name', 'title')->first()->value;
            $logo = DB::table('settings')->where('name', 'logo')->first()->value;
            $user = DB::table('users')->where('id', session('uid'))->first();
            $role = DB::table('role')->where('id', '>', $user->role)->get();

            $reqmembers = DB::table('register as r')->join('role', 'role.id', '=', 'r.role')->select('r.*', 'role.name as role_name')->where('ref_by', session('uid'))->get();
            $members = DB::table('users as u')->join('role', 'role.id', '=', 'u.role')->select('u.*', 'role.name as role_name')->where('owner', session('uid'))->get();
            $list = array_merge(json_decode(json_encode($reqmembers)), json_decode(json_encode($members)));

            $uid = session('uid');
            $userData = DB::table('users')->where('id', $uid)->first();

            $data = ['title' => $title, 'logo' => $logo, 'role' => $role, 'list' => $list, 'allData' => $list, 'aepswalletBalance' => $userData->aepsWallet];
            return view("users/addmember", $data);
        } else {
            return redirect()->route('user.login');
        }
    }



    function memberreg(Request $res)
    {
        if (session('uid') !== null) {
            $phone = $res->phone;
            $name = $res->name;
            $email = $res->email;
            $uid = session('uid');
            $role = $res->role;

            // Check if user already exists
            $checkUser = DB::table('users')
                ->where('phone', $phone)
                ->orWhere('email', $email)
                ->exists();

            // Check if user already registered
            $checkRegister = DB::table('register')
                ->where('mobile', $phone)
                ->orWhere('email', $email)
                ->exists();

            if ($checkUser || $checkRegister) {
                return response()->json([
                    'status' => 'ERROR',
                    'msg' => 'An account already exists with the same phone or email!',
                    'res_code' => 422
                ]);
            }

            // Check wallet balance
            $wallet = $this->checkwallet($uid);
            $amount = DB::table('package')->where('role', $role)->value('packageamt') ?? 0;

            if ($wallet < $amount) {
                return response()->json([
                    'status' => 'ERROR',
                    'msg' => 'Insufficient funds in your wallet. Please recharge to purchase this role.',
                    'res_code' => 422
                ]);
            }

            // Generate transaction ID, username, pin, password
            $tempTxnid = 'PROLE' . rand(1000000000, 9999999999);
            // $username = 'SDG/paydotin' . rand(100000, 999999);
            // $pin = rand(1000, 9999);
            // $password = rand(100000, 999999);


            $randomNumber = rand(100000, 999999);
            $pin = rand(1000, 9999);
            $password = rand(100000, 999999);

            // Assign prefix based on role
            $prefix = '';
            if ($role == 1) {
                $prefix = 'SH'; // State Head
            } elseif ($role == 2) {
                $prefix = 'MD'; // Master Distributor
            } elseif ($role == 3) {
                $prefix = 'DT'; // Distributor
            } elseif ($role == 4) {
                $prefix = 'RT'; // Retailer
            }

            // Generate username with prefix
            $username = $prefix . '-' . $randomNumber;




            // Prepare data for inserting the user
            $data = [
                'name' => $name,
                'phone' => $phone,
                'email' => $email,
                'username' => $username,
                'pin' => $pin,
                'password' => $password,
                'role' => $role,
                'package' => $role,
                'owner' => $uid
            ];

            // Fetch company settings and support email
            $companyData = DB::table('settings')->whereIn('name', ['title', 'logo'])->pluck('value', 'name');
            $supportEmail = DB::table('settings')->where('name', 'cemail')->value('value');

            // Prepare email data
            $emailData = [
                'name' => $name,
                'company' => $companyData['title'] ?? 'Your Company',
                'logo' => $companyData['logo'] ?? '',
                'username' => $username,
                'pin' => $pin,
                'password' => $password,
                'view' => 'mail.onboard',
                'subject' => 'User Onboarding Credentials',
                'support' => $supportEmail,
                'loginUrl' => env('APP_URL'),
            ];

            // Send email with exception handling
            try {
                Mail::to($email)->send(new SendEmail($emailData));
            } catch (\Exception $e) {
                return response()->json([
                    'status' => 'ERROR',
                    'msg' => 'Failed to send email: ' . $e->getMessage(),
                    'res_code' => 500
                ]);
            }

            // Insert user into the database
            $insert = DB::table('users')->insert($data);

            if ($insert) {
                // Fetch the package name for the role
                $packageName = DB::table('package')->where('id', $role)->value('name');

                // Create a remark for the debit entry
                $remark = 'PURCHAGE-ROLE ' . $packageName . ' CHARGE - ' . $amount;
                $this->debitEntry($uid, $remark, $tempTxnid, $amount);

                return response()->json([
                    'status' => 'SUCCESS',
                    'msg' => 'Member added successfully with the correct charges.',
                    'res_code' => 200
                ]);
            } else {
                return response()->json([
                    'status' => 'ERROR',
                    'msg' => 'A database error occurred!',
                    'res_code' => 500
                ]);
            }
        } else {
            return redirect()->route('user.login');
        }
    }


    function addfund()
    {
        if (session('uid') == null)
            return redirect()->to('/');
        $title = DB::table('settings')->where('name', 'title')->first()->value;
        $logo = DB::table('settings')->where('name', 'logo')->first()->value;
        $bank = DB::table('bank')->get();
        $bankcharge = DB::table('cash_deposit_charge')->get();
        $uid = session('uid');
        $userData = DB::table('users')->where('id', $uid)->first();
        $data = ['title' => $title, 'logo' => $logo, 'bank' => $bank, 'bankcharge' => $bankcharge, 'aepswalletBalance' => $userData->aepsWallet, 'date' => Carbon::now()->format('Y-m-d')];
        return view("users/addfund", $data);

    }

    function numberToWords($number)
    {
        $words = [
            0 => 'zero',
            1 => 'one',
            2 => 'two',
            3 => 'three',
            4 => 'four',
            5 => 'five',
            6 => 'six',
            7 => 'seven',
            8 => 'eight',
            9 => 'nine',
            10 => 'ten',
            11 => 'eleven',
            12 => 'twelve',
            13 => 'thirteen',
            14 => 'fourteen',
            15 => 'fifteen',
            16 => 'sixteen',
            17 => 'seventeen',
            18 => 'eighteen',
            19 => 'nineteen',
            20 => 'twenty',
            30 => 'thirty',
            40 => 'forty',
            50 => 'fifty',
            60 => 'sixty',
            70 => 'seventy',
            80 => 'eighty',
            90 => 'ninety',
            100 => 'hundred',
            1000 => 'thousand',
        ];

        if ($number < 0) {
            return 'minus ' . numberToWords(-$number);
        } elseif ($number < 21) {
            return $words[$number];
        } elseif ($number < 100) {
            return $words[floor($number / 10) * 10] . ($number % 10 ? ' ' . $words[$number % 10] : '');
        } elseif ($number < 1000) {
            return $words[floor($number / 100)] . ' hundred' . ($number % 100 ? ' and ' . numberToWords($number % 100) : '');
        } elseif ($number < 1000000) {
            return numberToWords(floor($number / 1000)) . ' thousand' . ($number % 1000 ? ' ' . numberToWords($number % 1000) : '');
        }

        return '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['number'])) {
            $number = (int) $_POST['number'];
            $words = numberToWords($number);
            echo json_encode(['words' => $words]);
        } else {
            echo json_encode(['words' => 'Invalid request.']);
        }
    }


    function addfundsubmit(Request $res)
    {
        if (session('uid') != null) {
            $validator = Validator::make($res->all(), [
                'amount' => 'required|numeric|gt:0',
                'utr' => 'required|numeric',
                'paymode' => 'required',
                'date' => 'required|date',
                'proof' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);
            if ($validator->fails()) {
                $errors = $validator->errors();
                return response()->json(['status' => 'ERROR', 'data' => $errors], 200);
            }
            #check duplicate utr
            $check = DB::table('topup')->where('rrn', $res->utr)->count();
            if ($check > 0)
                return response()->json(['status' => 'ERROR', 'data' => array('msg' => array('Duplicate UTR'))]);

            $imagePath = $this->fileUpload("public", $res->file('proof'));

            $txnid = "SDG/paydotin" . rand(1000000000, 9999999999) . 'T';
            $amount = $res->amount;
            $utr = $res->utr;
            $data = array(
                'amount' => $amount,
                'txnid' => $txnid,
                'proof' => $imagePath,
                'status' => 'PENDING',
                'bank' => $res->bid,
                'uid' => session('uid'),
                'rrn' => $utr,
                'paymode' => $res->paymode,
                'transaction_date' => $res->date,
            );
            $res = DB::table('topup')->insert($data);
            if (!$res) {
                $data = array(
                    'msg' => 'Database error'
                );
                return response()->json(['status' => 'ERROR', 'data' => $data], 500);
            }
            $data = [
                'txnid' => $txnid,
                'amount' => $amount,
                'username' => DB::table('users')->where('id', session('uid'))->get()->pluck('username'),
                'rrn' => $utr,
                'view' => 'mail.admin.addfund',
                'subject' => 'Wallet fund request'
            ];
            $adminmail = DB::table('admin')->where('id', 1)->get()->pluck('email');
            Mail::to($adminmail)->send(new SendEmail($data));
            return response()->json(['status' => 'SUCCESS', 'msg' => 'Request submitted successfully Wait for admin response and Please keep your txnid for further use ' . $txnid], 200);
        } else {
            return redirect()->route('user.login');
        }
    }
    function fundstatus()
    {
        if (session('uid') == null) {
            return redirect()->to('/');
        }

        $topup = DB::table('topup')->where('uid', session('uid'))->orderBy('id', 'desc')->limit(10)->get();

        $title = DB::table('settings')->where('name', 'title')->first()->value;
        $logo = DB::table('settings')->where('name', 'logo')->first()->value;
        $uid = session('uid');
        $userData = DB::table('users')->where('id', $uid)->first();
        $data = ['title' => $title, 'logo' => $logo, 'topup' => $topup, 'aepswalletBalance' => $userData->aepsWallet, 'date' => Carbon::now()->format('Y-m-d')];

        return view("users/fundstatus", compact('data'));
    }




    function kyc_form()
    {
        $title = DB::table('settings')->where('name', 'title')->first()->value;
        $logo = DB::table('settings')->where('name', 'logo')->first()->value;

        $user = DB::table('users')->where('id', session('uid'))->get()->first();
        $string = $user->name;
        $length = strlen($string);
        $splitPosition = floor($length / 2) + 1;
        $firstname = substr($string, 0, $splitPosition);
        $lastname = substr($string, $splitPosition);
        $states = DB::table('icicstate')->get();
        $data = ['title' => $title, 'logo' => $logo, 'firstname' => $firstname, 'lastname' => $lastname, 'phone' => $user->phone, 'email' => $user->email, 'states' => $states];

        $findKycType = DB::table('settings')->where('name', 'kyc_type')->first()->value;
        // if($findKycType == 'aadhar')
        // return view('kyc.aadhar',$data);
        return view('kyc2', $data);
    }



    public function submitkyc(Request $res)
    {
        $validator = Validator::make($res->all(), [
            'firstname' => 'required|string',
            'lastname' => 'required|string',
            'emailaddress' => 'required|email',
            'aadharNumber' => 'required|numeric|digits:12',
            'aadharFront' => 'required|file|mimes:jpeg,png,jpg,gif,pdf|max:2048',
            'aadharBack' => 'required|file|mimes:jpeg,png,jpg,gif,pdf|max:2048',
            'backgroundImageOfShop' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'panImage' => 'required|file|mimes:jpeg,png,jpg,gif,pdf|max:2048',
            'panNumber' => 'required|string',

            'dob' => 'required|date',
            'shopName' => 'required|string',
            'pinCode' => 'required|numeric|digits:6',
            'district' => 'required|string',
            'shopAddress' => 'required|string',
            'fatherName' => 'required|string',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors();
            return response()->json(['status' => 'ERROR', 'message' => 'Some fields are missing: ' . $errors], 200);
        }

        // Check for existing KYC
        $aadhar = $res->aadharNumber;
        $check = DB::table('kyc')->where('adhaar', $aadhar)->where('uid', session('uid'))->count();
        if ($check == 0) {
            $uid = session('uid');
            $pincode = $res->pinCode;
            $pan = $res->panNumber;

            // Handle file uploads
            $adhaarimg = $this->upliadFile($res->file('aadharFront'));
            $panimg = $this->upliadFile($res->file('panImage'));
            $adhaarback = $this->upliadFile($res->file('aadharBack'));
            $shopimage = $this->upliadFile($res->file('backgroundImageOfShop'));
            $shopname = $res->shopName;
            $shopaddress = $res->shopAddress;
            $state = $res->state;
            $district = $res->district;
            $fname = $res->fatherName;
            $dob = $res->dob;
            $firstname = $res->firstname;
            $lastname = $res->lastname;
            $emailaddress = $res->emailaddress;

            // Prepare data for insertion
            $sendingData = [
                'uid' => $uid,
                'pincode' => $pincode,
                'pan' => strtoupper($pan),
                'adhaar' => $aadhar,
                'adhaarimg' => $adhaarimg,
                'panimg' => $panimg,
                'backgroundImageOfShop' => $shopimage,
                'shopname' => $shopname,
                'shopaddress' => $shopaddress,
                'active' => 0,
                'state' => $state,
                'district' => $district,
                'adhaarback' => $adhaarback,
                'fname' => $fname,
                'dob' => $dob,
                'email' => $emailaddress,
                'f_name' => $firstname,
                'l_name' => $lastname,
            ];

            // Insert data into database
            $res = $this->insertdata('kyc', $sendingData);
            if ($res) {
                return response()->json(['status' => 'SUCCESS', 'message' => 'Your KYC has been completed. Please wait for admin to approve your KYC request!']);
            }
            return response()->json(['status' => 'ERROR', 'message' => 'Database errors']);
        } else {
            return response()->json(['status' => 'INFO', 'message' => 'You already filled your KYC. Please wait until admin approves your KYC!']);
        }
    }
    public function sendEmail()
    {
        $data = [
            'username' => 'John Doe',
            'password' => '1234567',
            'pin' => 1234,
            'view' => 'mail.credential',
            'subject' => 'User credentials'
        ];
        Mail::to('manas@ecuzen.com')->send(new SendEmail($data));

        return "Email sent successfully!";
    }

    public function commCharge()
    {
        try {
            $user = DB::table('users')->where('id', session('uid'))->first();

            $title = DB::table('settings')->where('name', 'title')->first()->value;
            $logo = DB::table('settings')->where('name', 'logo')->first()->value;

            $data = ['title' => $title, 'logo' => $logo];
            //$data['labeles'] = DB::table('commtables')->select('id','label')->get();

            $data['labeles'] = DB::table('commtables')->select('id', 'label')->whereIn('id', [4, 10])->get();

            $data['packages'] = DB::table('package')->select('name', 'id')->where('id', $user->package)->get();
            return view("users.commCharge", $data);
        } catch (\PDOException $e) {
            return redirect()->route('home')->with('error', $e->getMessage());
        } catch (Exception $e) {
            return redirect()->route('home')->with('error', $e->getMessage());
        }

    }

    public function fetchCommCharge($item, $package)
    {
        #check item 
        $checkItem = DB::table('commtables')->where('id', $item)->count();
        if ($checkItem != 1)
            return response()->json(['status' => 'ERROR', 'message' => 'Invalid type!']);
        #check package 
        $checkPackage = DB::table('package')->where('id', $package)->count();
        if ($checkPackage != 1)
            return response()->json(['status' => 'ERROR', 'message' => 'Invalid Package!']);
        #get table name 
        $tableData = DB::table('commtables')->where('id', $item)->select('table_name', 'bracket', 'label')->get()[0];
        $getDetails = DB::table($tableData->table_name)->where('package', $package)->get();
        if ($item == 10)
            $getDetails = DB::table('comissionv2')->join('rechargeop', 'rechargeop.code', '=', 'comissionv2.operator')->where('comissionv2.package', '=', $package)->select("comissionv2.*", "rechargeop.name as operator")->get();
        if ($item == 13)
            $getDetails = DB::table('bbps')->join('bbpsincat', 'bbpsincat.id', '=', 'bbps.opid')->where('bbps.package', '=', $package)->select("bbps.*", "bbpsincat.name as opid")->get();
        if (Schema::hasTable($tableData->table_name)) {
            $columns = Schema::getColumnListing($tableData->table_name);
        }
        $elementsToRemove = ["id", "commission", "package"];
        $newColumn = array_diff($columns, $elementsToRemove);
        $newColumn = array_values($newColumn);
        $data = array(
            'tableData' => $getDetails,
            'bracket' => $tableData->bracket,
            'label' => $tableData->label,
            'previlage' => 'user',
            'table' => $tableData->table_name,
            'package' => $package,
            'column' => $newColumn
        );
        return response()->json(['status' => 'SUCCESS', 'view' => view('admin.package.fetch', $data)->render()]);
        return view('admin.package.fetch', $data);
    }

    public function raiseTicket()
    {
        try {
            $myTicket = DB::table('ticket')->where('uid', session('uid'))->orderBy('id', 'desc')->limit(5)->get();
            // $supportType = DB::table('support')->get();
            $supportType = DB::table('support')->where('status', 1)->get();

            $title = DB::table('settings')->where('name', 'title')->first()->value;
            $logo = DB::table('settings')->where('name', 'logo')->first()->value;
            $data = ['title' => $title, 'logo' => $logo, 'tickets' => $myTicket, 'supportType' => $supportType];
            return view("users.supportTicket", $data);
        } catch (\PDOException $e) {
            return redirect()->route('home')->with('error', $e->getMessage());
        } catch (Exception $e) {
            return redirect()->route('home')->with('error', $e->getMessage());
        }

    }

    public function submitComplain(Request $res)
    {
        $validator = Validator::make($res->all(), [
            'service' => 'required|string',
            'txnid' => 'required|string',
            'message' => 'required|string',
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first()], 200);
        }
        $service = $res->service;
        $txnid = $res->txnid;
        $message = $res->message;
        $ticketId = 'TKT' . uniqid();
        $insertData = array(
            'uid' => session('uid'),
            'ticketid' => $ticketId,
            'service' => $service,
            'txnid' => $txnid,
            'message' => $message,
            'status' => 'PENDING'
        );
        $res = DB::table('ticket')->insert($insertData);
        if ($res)
            return response()->json(['status' => 'SUCCESS', 'message' => 'Ticket raised successfully!!']);
        return response()->json(['status' => 'ERROR', 'message' => 'Internal server error']);
    }



    public function userProfileSettings()
    {
        $user = User::find(session('uid'));
        $title = DB::table('settings')->where('name', 'title')->first()->value;
        $logo = DB::table('settings')->where('name', 'logo')->first()->value;
        $data = ['title' => $title, 'logo' => $logo, 'name' => $user->name, 'username' => $user->username, 'pin' => $user->pin, 'password' => $user->password, 'username' => $user->username, 'phone' => $user->phone, 'email' => $user->email, 'profile' => $user->profile];
        return view("users.profile", $data);
    }
    public function updateProfileSettings(Request $res, $type)
    {
        $allowedType = ['profile', 'details', 'pin', 'password'];
        if (!in_array($type, $allowedType))
            return response()->json(['status' => 'ERROR', 'message' => 'Invalid request!!']);
        $uid = session('uid');
        switch ($type) {
            case 'profile':
                $validator = Validator::make($res->all(), [
                    'profile' => 'required|image|mimes:jpeg,png,jpg,gif|max:1024',
                ]);
                if ($validator->fails()) {
                    return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first()], 200);
                }
                User::where('id', $uid)->update(['profile' => $this->upliadFile($res->file('profile'))]);
                return response()->json(['status' => 'SUCCESS', 'message' => 'Profile Picture updated successfully']);
                break;
            case 'details':
                $validator = Validator::make($res->all(), [
                    'name' => 'required|string',
                    'phone' => 'required|numeric|digits:10',
                    'email' => 'required|email',
                ]);
                if ($validator->fails()) {
                    return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first()], 200);
                }
                User::where('id', $uid)->update(['name' => $res->name, 'phone' => $res->phone, 'email' => $res->email]);
                return response()->json(['status' => 'SUCCESS', 'message' => 'Profile details updated successfully']);
                break;
            case 'pin':
            case 'password':
                $validator = Validator::make($res->all(), [
                    'current' . $type => 'required|string',
                    'new' . $type => 'required|string',
                ]);
                if ($validator->fails()) {
                    return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first()], 200);
                }
                $user = User::find($uid);
                $getnew = "new" . $type;
                $getcurrent = "current" . $type;
                $currentValue = $res->$getcurrent;
                $newValue = $res->$getnew;
                if ($user->$type != $currentValue)
                    return response()->json(['status' => 'ERROR', 'message' => 'Invalid current ' . $type]);
                User::where('id', $uid)->update([$type => $newValue]);
                return response()->json(['status' => 'SUCCESS', 'message' => ucfirst($type) . ' updated successfully']);
                break;
            default:
                return view('errors.404');
                break;
        }
    }
    #wallet to wallet
    public function walletTowallet()
    {
        try {
            $title = DB::table('settings')->where('name', 'title')->first()->value;
            $logo = DB::table('settings')->where('name', 'logo')->first()->value;
            $latestTxns = DB::table('wallet_to_wallet')->where('sender', session('uid'))->orWhere('receiver', session('uid'))->orderBy('id', 'desc')->limit(5)->get();
            $txns = array();
            foreach ($latestTxns as $txn) {
                if ($txn->receiver == session('uid'))
                    $type = 'CREDIT';
                else
                    $type = 'DEBIT';
                $sender = User::select('name', 'phone')->where('id', $txn->sender)->first();
                $receiver = User::select('name', 'phone')->where('id', $txn->receiver)->first();
                $txnData = array(
                    'senderName' => $sender->name,
                    'senderPhone' => $sender->phone,
                    'receiverName' => $receiver->name,
                    'receiverphone' => $receiver->phone,
                    'txnid' => $txn->txnid,
                    'amount' => $txn->amount,
                    'date' => $txn->date,
                );
                $txns[] = $txnData;
            }
            $data = ['title' => $title, 'logo' => $logo, 'latestTxns' => $txns];
            return view("users.wallettowallet", $data);
        } catch (\PDOException $e) {
            return redirect()->route('home')->with('error', $e->getMessage());
        } catch (Exception $e) {
            return redirect()->route('home')->with('error', $e->getMessage());
        }
    }

    public function fetchUser($mobile)
    {
        $self = User::find(session('uid'));
        if ($self->phone == $mobile)
            return response()->json(['status' => 'ERROR', 'message' => 'Cant send money to your self!!']);
        $checkUser = User::where('phone', $mobile)->first();
        if ($checkUser == "" || $checkUser == null)
            return response()->json(['status' => 'ERROR', 'message' => 'User not associated with this number']);
        $returnData = array(
            'username' => $checkUser->username,
            'name' => $checkUser->name,
        );
        return response()->json(['status' => 'SUCCESS', 'message' => 'User found successfully!!', 'data' => $returnData]);
    }

    public function walletToWalletCredit(Request $res)
    {
        $validator = Validator::make($res->all(), [
            'mobile' => 'required|numeric|digits:10',
            'amount' => 'required|numeric|gt:0',
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first()], 200);
        }
        $mobile = $res->mobile;
        $amount = $res->amount;
        $uid = session('uid');
        $user = User::find($uid);
        if ($amount > $user->wallet)
            return response()->json(['status' => 'ERROR', 'message' => 'Insufficient fund in your wallet']);
        if ($mobile == $user->phone)
            return response()->json(['status' => 'ERROR', 'message' => 'Cant send money to your self!!']);
        $receiverUser = User::where('phone', $mobile)->first();
        if ($receiverUser == "" || $receiverUser == null)
            return response()->json(['status' => 'ERROR', 'message' => 'Receiver user not found']);
        $txnid = "WTW" . rand(100000, 999999) . "SDG/paydotin" . rand(100, 999);
        $insertdata = array(
            'sender' => $user->id,
            'receiver' => $receiverUser->id,
            'txnid' => $txnid,
            'amount' => $amount,
            'type' => 'DEBIT'
        );
        DB::table('wallet_to_wallet')->insert($insertdata);
        $this->creditEntry($receiverUser->id, 'WALLET-TRANSFER', $txnid, $amount);
        $this->debitEntry($uid, 'WALLET-TRANSFER', $txnid, $amount);
        // $this->debitEntry($uid,'WALLET-TRANSFER-CHARGE',$txnid,$charge);
        $data = array(
            'date' => Carbon::now()->format('Y-m-d H:i:s'),
            'senderName' => $user->name,
            'senderMobile' => $user->phone,
            'receiverName' => $receiverUser->name,
            'receiverMobile' => $receiverUser->phone,
            'txnid' => $txnid,
            'amount' => $amount,
            'status' => 'SUCCESS',
            'support' => DB::table('settings')->where('name', 'cemail')->first()->value,
        );
        return response()->json(['status' => 'SUCCESS', 'view' => view('receipt.wallettowallet', $data)->render()], 200);
    }



    public function accountVerify(Request $res)
    {
        $validator = Validator::make($res->all(), [
            'account' => 'required|numeric',
            'ifsc' => 'required|string',
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first()], 200);
        }
        $uid = session('uid');
        $user = User::find($uid);
        $username = $user->username;
        $loginlog = DB::table('loginlog')->where('username', $username)->first();
        $wallet = $this->checkwallet($uid);
        $charge = DB::table('accountVerify')->where('package', $user->package)->first()->amount;

        $account = $res->account;
        $ifsc = $res->ifsc;

        if ($wallet < $charge) {
            return response()->json(['status' => 'ERROR', 'message' => 'Insufficient fund in your wallet please recharge your wallet!!'], 200);
        } else {

            //return response()->json(['status'=>'SUCCESS','message'=>'Account Verify Charge'.$charge],200);
        }

        if (isset($res->mobile)) {
            $phone = $res->mobile;
        } else {
            $phone = '';
        }

        if ($phone != '') {
            $checkacc = DB::table('qtra_acc')->where('account', $account);
            if ($checkacc->count() > 0) {
                if ($checkacc->first()->fetch_acc == 1) {
                    return response()->json(['status' => 'SUCCESS', 'message' => 'Your Account Allready Featched!!', 'name' => $checkacc->first()->bname], 200);
                }
            }
        }



        $api_key = DB::table('settings')->where('name', 'api_key')->first()->value;
        $api_secret = DB::table('settings')->where('name', 'api_secret')->first()->value;

        // $url = "https://neelpe.co.in/api/service/v1/account-verify";

        $headers = ['key: ' . $api_key, 'secret: ' . $api_secret];
        $sendingData = [
            'ifsc' => $ifsc,
            'lat' => $loginlog->lat ?? '26.8587263',
            'log' => $loginlog->log ?? '77.2145152',
            'account' => $account
        ];
        $response = $this->callApiwithHeader($url, 'POST', $sendingData, $headers);

        $response = json_decode($response);

        if ($response->status == 'SUCCESS') {
            if ($phone != '') {
                $qtra = DB::table('qtra_acc')->where('account', $account)->count();
                if ($qtra > 0) {
                    DB::table('qtra_acc')->where('account', $account)->update(['fetch_acc' => 1, 'bname' => $response->bname]);
                } else {
                    DB::table('qtra_acc')->insert(['mobile' => $phone, 'account' => $account, 'ifsc' => $ifsc, 'bname' => $response->bname, 'fetch_acc' => 1]);
                }
            }

            $this->debitEntry($uid, 'ACC-VERIFY', $response->txnid, $charge);
            return response()->json(['status' => 'SUCCESS', 'message' => 'Name Fetch successfully!!', 'name' => $response->bname], 200);
        } else {
            return response()->JSON(['status' => 'ERROR', 'message' => $response->msg]);
        }
    }


    public function signup()
    {
        $title = DB::table('settings')->where('name', 'title')->first()->value;
        $logo = DB::table('settings')->where('name', 'logo')->first()->value;
        $role = DB::table('role')->where('status', 1)->get();
        $data = ['title' => $title, 'logo' => $logo, 'role' => $role];
        return view("users.register", $data);
    }
    public function registerUser(Request $res)
    {
        $validator = Validator::make($res->all(), [
            'firstName' => 'required|string|max:255',
            'lastName' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email|unique:register,email',
            'phone' => 'required|numeric|digits:10|unique:users,phone|unique:register,mobile',
            'role' => 'required|integer'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'ERROR',
                'message' => $validator->errors()->first()
            ], 422);
        }

        // $username = 'PAY' . rand(100000, 999999);
        // $pin = rand(1000, 9999);
        // $password = rand(100000, 999999);

        // Generate random values
        $randomNumber = rand(100000, 999999);
        $pin = rand(1000, 9999);
        $password = rand(100000, 999999);

        // Assign prefix based on role
        $prefix = '';
        if ($res->role == 1) {
            $prefix = 'SH'; // State Head
        } elseif ($res->role == 2) {
            $prefix = 'MD'; // Master Distributor
        } elseif ($res->role == 3) {
            $prefix = 'DT'; // Distributor
        } elseif ($res->role == 4) {
            $prefix = 'RT'; // Retailer
        }

        // Generate username with prefix
        $username = $prefix . '-' . $randomNumber;


        $insertData = [
            'name' => $res->firstName . ' ' . $res->lastName,
            'phone' => $res->phone,
            'username' => $username,
            'pin' => $pin,
            'password' => $password,
            'email' => $res->email,
            'package' => $res->role,
            'role' => $res->role,
            'ref_by' => 0,
        ];

        try {
            DB::table('users')->insert($insertData);

            $companyData = DB::table('settings')->whereIn('name', ['title', 'logo'])->pluck('value', 'name');
            $supportEmail = DB::table('settings')->where('name', 'cemail')->value('value');

            $emailData = [
                'name' => $res->firstName . ' ' . $res->lastName,
                'company' => $companyData['title'] ?? 'Your Company',
                'logo' => $companyData['logo'] ?? '',
                'username' => $username,
                'pin' => $pin,
                'password' => $password,
                'view' => 'mail.onboard',
                'subject' => 'Welcome! Your Onboarding Credentials',
                'support' => $supportEmail,
                'loginUrl' => env('APP_URL'),
            ];

            Mail::to($res->email)->send(new SendEmail($emailData));

            return response()->json(['status' => 'SUCCESS', 'message' => 'Registered successfully. Please login and manage your profile.']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'ERROR', 'message' => $e->getMessage()], 500);
        }
    }
    public function otherServices()
    {
        $title = DB::table('settings')->where('name', 'title')->first()->value;
        $logo = DB::table('settings')->where('name', 'logo')->first()->value;
        $news = DB::table('settings')->where('name', 'news')->first()->value;
        $otherService = DB::table('otherservices')->get();

        $uid = session('uid');
        $userData = DB::table('users')->where('id', $uid)->first();

        $data = ['title' => $title, 'logo' => $logo, 'news' => $news, 'otherservices' => $otherService, 'aepswalletBalance' => $userData->aepsWallet];
        return view('users.otherServices', $data);
    }
    public function aadhar_send_otp(Request $req)
    {
        try {
            $validator = Validator::make($req->all(), [
                'aadhar' => 'required|numeric|digits:12',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first(), 'info' => $validator->errors()]);
            }
            $url = 'https://neelpe.co.in/api/service/v1/aadhaar_verification/send_otp';
            $apikey = DB::table('settings')->where('name', 'camlenio_token')->first()->value;
            $data = ["aadhaar_no" => $req->aadhar];
            $headers = ["token: $apikey"];
            $response = $this->makeCurlRequest($url, 'POST', $data, $headers);
            // $response = '{"status":"SUCCESS","msg":"OTP Send Successfully","txnid":"AV65968AE5B2256"}';
            $response = json_decode($response);
            if ($response->status == 'SUCCESS') {
                return response()->json(['status' => 'SUCCESS', 'message' => 'OTP send to your registered mobile number', 'reference' => $response->txnid]);
            }
            return response()->json(['status' => 'ERROR', 'message' => $response->msg ?? 'Unknown error']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'ERROR', 'message' => $e->getMessage()]);
        }
    }
    private function generatePng($string)
    {
        $imageData = base64_decode($string);
        $imageName = uniqid('image_') . '.png';
        Storage::disk('public')->put('images/' . $imageName, $imageData);
        $imageUrl = url('app/public/images/' . $imageName);
        return $imageUrl;
    }
    public function aadhar_validate_otp(Request $req)
    {
        try {
            $validator = Validator::make($req->all(), [
                'otp' => 'required|numeric',
                'txnid' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first(), 'info' => $validator->errors()]);
            }
            $uid = session('uid');
            #check existance 
            $check = AadharKyc::where('uid', $uid)->count();
            if ($check > 0)
                return response()->json(['status' => 'ERROR', 'message' => 'You already applied for kyc']);
            $url = 'https://neelpe.co.in/api/service/v1/aadhaar_verification/fetch_details';
            $apikey = DB::table('settings')->where('name', 'camlenio_token')->first()->value;
            $data = ["txnid" => $req->txnid, 'otp' => $req->otp];
            $headers = ["token: $apikey"];
            $response = $this->makeCurlRequest($url, 'POST', $data, $headers);
            $response = json_decode($response);
            if ($response->status == 'SUCCESS') {
                $aadharData = $response->data;
                AadharKyc::create([
                    "uid" => $uid,
                    "aadhar" => $aadharData->uid,
                    "name" => $aadharData->name,
                    "mobile" => $aadharData->mobile,
                    "email" => $aadharData->email,
                    "dob" => $aadharData->dob,
                    "gender" => $aadharData->gender,
                    "profile" => $this->generatePng($aadharData->residentPhoto),
                    "father_name" => $aadharData->careof,
                    "address" => $aadharData->street,
                    "post" => $aadharData->poName,
                    "district" => $aadharData->districtName,
                    "state" => $aadharData->stateName,
                    "pincode" => $aadharData->pincode,
                    "response" => json_encode($response),
                ]);
                return response()->json(['status' => 'SUCCESS', 'message' => 'Basic KYC details fetched successfully']);
            }
            return response()->json(['status' => 'ERROR', 'message' => $response->msg ?? 'Unknown error']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'ERROR', 'message' => $e->getMessage()]);
        }
    }
    public function pan_verification_details(Request $req)
    {
        try {
            $validator = Validator::make($req->all(), [
                'pan' => 'required|regex:/^[A-Z]{5}[0-9]{4}[A-Z]$/',
                'lat' => 'required',
                'log' => 'required',
            ], [
                'pan.regex' => 'The PAN number is not in the correct format.',
            ]);
            if ($validator->fails()) {
                $errors = $validator->errors();
                return response()->json(['status' => 'ERROR', 'message' => $errors->first(), 'info' => $errors], $req->req == 'api' ? 400 : 200);
            }
            $user = $req->user();
            $chargeRow = DB::table('pan_verification_charges')->where('package', $user->package)->first();
            if ($chargeRow == "" || $chargeRow == null)
                return response()->json(['status' => 'ERROR', 'message' => 'Commission is not set for you please contact to admin!'], $req->req == 'api' ? 422 : 200);
            if ($chargeRow->percent == 1)
                $charge = $chargeRow->amount / 100;
            else
                $charge = $chargeRow->amount;
            if ($user->wallet < $charge)
                return response()->json(['status' => 'ERROR', 'message' => 'Insufficient fund in your wallet please recharge your wallet'], $req->req == 'api' ? 402 : 200);

            $pan = $req->pan;
            #if already VALID
            $check = DB::table('pan_verification_txns')->where('pan_number', $pan)->where('status', 'SUCCESS')->first();
            if ($check != null) {
                $data = $check->response;
                $data = json_decode($data);
                $apiData = $data->data;
                $returnData = array(
                    "name" => $apiData->name->full,
                    "pan_status" => $apiData->status,
                    "gender" => $apiData->gender ?? 'NA',
                    "dob" => $apiData->dob ?? '',
                    "constitution" => $apiData->constitution
                );
                return $req->req == 'api' ? response()->json(['status' => 'SUCCESS', 'message' => 'Details fetched successfully!!', 'data' => ['pan_details' => $returnData]]) : response()->json(['status' => 'SUCCESS', 'message' => 'PAN Details fetched successfully', 'view' => view('receipt.pan', $returnData)->render()]);
            }
            $url = 'https://neelpe.co.in/api/service/v1/pan_verification';
            $apikey = DB::table('settings')->where('name', 'camlenio_token')->first()->value;
            $txnid = 'PAN' . strtoupper(uniqid()) . 'VER';
            $bodyData = ["pan_no" => $pan, "lat" => $req->lat, "long" => $req->log, "txnid" => $txnid];
            $headers = ["token: $apikey"];
            $response = $this->makeCurlRequest($url, 'POST', $bodyData, $headers);
            // $response = '{"status":"SUCCESS","msg":"Transaction Successful","data":{"name":{"first":"MANAS","middle":"KUMAR","last":"PARIDA","full":"MANAS KUMAR PARIDA"},"status":"VALID","panNumber":"XXXXXXX86M","gender":null,"aadhaarSeeding":1,"lastModified":"2021-12-02","dob":null,"constitution":"Individual"},"resc":"--1"}';
            $response = json_decode($response);
            $insertData = array(
                "uid" => $user->id,
                "txnid" => $txnid,
                "charge" => $charge,
                "pan_number" => $pan,
                "request" => json_encode(['url' => $url, 'headers' => $headers, 'body' => $bodyData]),
                "response" => json_encode($response),
                'status' => $response->status,
                'platform' => $req->req,
            );
            DB::table('pan_verification_txns')->insert($insertData);
            if ($response->status == 'SUCCESS') {
                $apiData = $response->data;
                DB::table('pan_verification_txns')->where('txnid', $txnid)->update(['name' => $apiData->name->full]);
                $this->debitEntry($user->id, 'PAN-VERIFICATION', $txnid, $charge);
                $returnData = array(
                    "name" => $apiData->name->full,
                    "pan_status" => $apiData->status,
                    "gender" => $apiData->gender ?? 'NA',
                    "dob" => $apiData->dob ?? '',
                    "constitution" => $apiData->constitution
                );
                return $req->req == 'api' ? response()->json(['status' => 'SUCCESS', 'message' => 'Details fetched successfully!!', 'data' => ['pan_details' => $returnData]]) : response()->json(['status' => 'SUCCESS', 'message' => 'PAN Details fetched successfully', 'view' => view('receipt.pan', $returnData)->render()]);
            } else {
                return response()->json(['status' => 'ERROR', 'message' => $response->msg ?? 'Unknown Error occoured'], $req->req == 'api' ? 422 : 200);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 'ERROR', 'message' => $e->getMessage()], $req->req == 'api' ? 500 : 200);
        }
    }

    public function userIDCertificateDownload($type, $username)
    {
        $adminName = DB::table('settings')->whereName('title')->first()->value;
        $logo = DB::table('settings')->where('name', 'logo')->first()->value;
        $user = User::join('kyc', 'users.id', 'kyc.uid')->where('users.username', $username)->get(['users.name', 'users.username', 'users.email', 'kyc.address', 'users.created_at', 'users.phone', 'users.profile']);

        if ($type && $username) {
            if ($type == 'certificate') {
                // return view('users.certificate',['userData' => $user[0] ,'authorName' => $adminName ,'logo' => $logo]);
                $pdf = PDF::loadView('users.certificate', ['userData' => $user[0], 'authorName' => $adminName, 'logo' => $logo]);
                return $pdf->download('certificate.pdf');
                return redirect()->back();
            }
            if ($type == 'id') {
                // return view('users.idformate',['userData' => $user[0] ,'authorName' => $adminName ,'logo' => $logo]);
                $pdf = PDF::loadView('users.idformate', ['userData' => $user[0], 'authorName' => $adminName, 'logo' => $logo]);
                return $pdf->download('idcard.pdf');
                return redirect()->back();
            }
        }
    }


    public function userWallet($type)
    {
        $blockedUsers = ['credit', 'debit'];
        if (!in_array($type, $blockedUsers)) {
            return view('errors.admin404');
        }
        $data = $this->common();
        $data['tname'] = $type . ' wallet';
        $data['type'] = $type;
        $data['users'] = User::select('name', 'username', 'phone', 'email', 'wallet', 'id')->get();

        return view('admin.wallet.fund', $data);
    }

    public function creditfund($type)
    {

        $blockedUsers = ['credit', 'debit'];
        if (!in_array($type, $blockedUsers)) {
            return view('errors.admin404');
        }

        if (session('uid') == null) {
            return redirect()->route('/');
        }


        $userId = session('uid');
        $pin = DB::table('users')->where('id', $userId)->select('pin', 'aepsWallet')->get();

        $topup = DB::table('users')->where('owner', $userId)->select('id', 'name', 'username', 'email', 'phone', 'wallet', 'pin')->get();

        $userData = DB::table('users')->where('id', $userId)->first();

        $data['aepswalletBalance'] = $userData->aepsWallet;
        $data['tname'] = $type . ' wallet';
        $data['type'] = $type;
        $data['topup'] = $topup;
        $data['date'] = Carbon::now()->format('Y-m-d');

        return view("users/fund", compact('data', 'pin'));
    }

    public function walletsubmit(Request $res, $type)
    {
        $validator = Validator::make($res->all(), [
            'pin' => 'required',
            'amount' => 'required|numeric|min:1',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->first();
            return response()->json(['status' => 'ERROR', 'data' => $errors], 200);
        }

        $blockedUsers = ['credit', 'debit'];
        if (!in_array($type, $blockedUsers)) {
            return view('errors.admin404');
        }

        $uid = $res->id;
        $amount = $res->amount;
        $userId = session('uid');

        $userPin = DB::table('users')->where('id', $userId)->value('pin');

        if ($userPin != $res->pin) {
            return response()->json(['status' => 'ERROR', 'message' => 'Please enter the correct pin.'], 200);
        }
        $walletData = DB::table('users')->where('id', $userId)->select('wallet')->first();

        if ($type == 'credit') {
            if ($walletData->wallet >= $amount) {
                $wallet = User::select('wallet')->find($uid);
                $thxid = 'WC' . rand(1000000000, 9999999999);
                $this->creditEntry($uid, 'WALLET-CREDIT', $thxid, $amount);

                $fnnlwallet = ($walletData->wallet - $amount);
                DB::table('users')->where('id', $userId)->update(['wallet' => $fnnlwallet]);

                return response()->json(['status' => 'SUCCESS', 'message' => 'Amount has been credited successfully']);
            } else {
                return response()->json(['status' => 'ERROR', 'message' => 'Insufficient funds in your wallet']);
            }
        }
    }


    public function aepsTransfer(Request $res)
    {
        $validator = Validator::make($res->all(), [
            'walletAmount' => 'required|numeric|min:1',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->first();
            return response()->json(['status' => 'ERROR', 'data' => $errors], 200);
        }

        $walletAmount = $res->walletAmount;
        $userId = session('uid');

        $userData = DB::table('users')->where('id', $userId)->select('wallet', 'aepsWallet')->first();

        if (!$userData) {
            return response()->json(['status' => 'ERROR', 'message' => 'User not found'], 200);
        }

        if ($userData->aepsWallet >= $walletAmount) {
            $newWalletBalance = $userData->wallet + $walletAmount;
            $newAepsWalletBalance = $userData->aepsWallet - $walletAmount;

            DB::table('users')->where('id', $userId)->update([
                'wallet' => $newWalletBalance,
                'aepsWallet' => $newAepsWalletBalance,
            ]);

            $thxid = 'WC' . rand(1000000000, 9999999999);

            DB::table('wallet')->insert([
                'uid' => $userId,
                'opening' => $userData->wallet,
                'closing' => $newWalletBalance,
                'amount' => $walletAmount,
                'type' => 'Transfer',
                'txntype' => 'CREDIT',
                'remark' => 'AEPS  Wallet To Wallet',
                'txnid' => $thxid,
            ]);

            DB::table('wallet_transfer')->insert([
                'uid' => $userId,
                'opening' => $userData->wallet,
                'closing' => $newWalletBalance,
                'amount' => $walletAmount,
                'type' => 'Transfer',
                'txntype' => 'CREDIT',
                'remark' => 'AEPS  Wallet To Wallet',
                'txnid' => $thxid,

            ]);

            session()->flash('success', 'Amount successfully credited to main wallet');
            return redirect()->back();
        } else {
            session()->flash('error', 'Insufficient balance in AEPS wallet');
            return redirect()->back();
        }
    }

    //   ecmmorace 
    public function productlist(Request $req)
    {
        if (session('uid') == null) {
            return redirect()->to('/');
        }
        $user = $req->user();
        $title = DB::table('settings')->where('name', 'title')->first()->value;
        $logo = DB::table('settings')->where('name', 'logo')->first()->value;
        $wallet = DB::table('users')->where('id', $user->id)->value('wallet');
        $products = DB::table('products')->get();
        $data = [
            'title' => $title,
            'logo' => $logo,
            'products' => $products,
            'wallet' => $wallet
        ];
        return view("users.product", $data);
    }
    public function buyproduct($id)
    {
        if (session('uid') == null) {
            return redirect()->to('/');
        }
        $title = DB::table('settings')->where('name', 'title')->first()->value;
        $logo = DB::table('settings')->where('name', 'logo')->first()->value;

        $data = DB::table('products')->find($id);

        $data = [
            'title' => $title,
            'logo' => $logo,
            'product' => $data,
        ];
        return view("users.buy", $data);
    }

    public function ordersubmit(Request $res)
    {
        if (session('uid') != null) {
            $user = $res->user();

            $product_price = DB::table('products')->where('id', $res->product_id)->value('price');
            if (!$product_price) {
                return redirect()->back()->withErrors(['msg' => 'Product not found'])->withInput($res->all());
            }

            $total_price = $product_price * $res->quantity;


            if ($user->wallet < $total_price) {
                return response()->json(['status' => 'ERROR', 'msg' => 'Insufficient wallet balance'], 500);
            }


            $validator = Validator::make($res->all(), [
                'name' => 'required',
                'mobile' => 'required|numeric',
                'quantity' => 'required|integer|min:1',
                'address' => 'required',
                'state' => 'required',
                'district' => 'required',
                'pincode' => 'required',
            ]);

            if ($validator->fails()) {
                $errors = $validator->errors();
                return response()->json(['status' => 'ERROR', 'data' => $errors], 200);
            }

            $txnid = "SDG/paydotin" . rand(100000, 999999);
            $data = [
                'product_id' => $res->product_id,
                'name' => $res->name,
                'mobile' => $res->mobile,
                'quantity' => $res->quantity,
                'address' => $res->address,
                'state' => $res->state,
                'district' => $res->district,
                'pincode' => $res->pincode,
                'orderid' => $txnid,
                'user_id' => session('uid'),
                'created_at' => now(),
            ];

            $inserted = DB::table('order')->insert($data);
            if (!$inserted) {
                return response()->json(['status' => 'ERROR', 'data' => ['msg' => 'Database error']], 500);
            }

            $fnlwallet = $user->wallet - $total_price;
            DB::table('users')->where('id', $user->id)->update(['wallet' => $fnlwallet]);

            return response()->json(['status' => 'SUCCESS', 'msg' => 'Order submitted successfully. ' . $txnid], 200);
        }
    }

}
