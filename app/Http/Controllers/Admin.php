<?php

namespace App\Http\Controllers;

use DB;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Mail\SendEmail;
use App\Mail\OtpMail;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use App\Models\AdminModel;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Pagination\Paginator;
use App\Models\EmployeeValidation;
use Illuminate\Support\Facades\Cache;
use App\Models\PgChargesUser;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;


class Admin extends Controller
{

    protected function common()
    {
        $title = DB::table('settings')->where('name', 'title')->first()->value;
        $logo = DB::table('settings')->where('name', 'logo')->first()->value;
        $fav = DB::table('settings')->where('name', 'favicon')->first()->value;
        $dName = $wordsArray = explode(' ', $title);
        $dName = $wordsArray[0];
        return array('logo' => $logo, 'title' => $title, 'dName' => $dName, 'fav' => $fav);
    }
    protected function overalCommission($from, $to)
    {
        $commissionTypes = ['MSI-COMMISSION', 'CW-COMMISSION', 'AP-COMMISSION', 'BBPS COMMISSION', 'DMT-Commission', 'DMT-COMMISSION', 'PYT-Commission', 'PYT-COMMISSION', 'QT-Commission', 'QT-COMMISSION', 'RECHARGE-COMMISSION', 'AP-Commission'];
        $chargesTypes = ['AP-CHARGE', 'DMT-CHARGE', 'DMT-CHARGE-R', 'Payout-charge', 'PAYOUT-CHARGE', 'PAYOUT-CHARGE-REFUND', 'QT-Charge', 'QT-CHARGE', 'QT-CHARGE-R', 'RECHARGE-COMMISSION-R', 'QT-COMM-R', 'PAYOUT-COMMISSION-R'];
        $totalCommissionAmount = DB::table('wallet')->whereBetween('date', [$from, $to])->where(['txntype' => 'CREDIT'])->whereIn('type', $commissionTypes)->sum('amount');
        $totalChargeAmount = DB::table('wallet')->whereBetween('date', [$from, $to])->where(['txntype' => 'DEBIT'])->whereIn('type', $chargesTypes)->sum('amount');
        return (double) $totalChargeAmount - (double) $totalCommissionAmount;
    }
    protected function requiredData()
    {
        // dd(session()->all());
        return Cache::remember('previous_transaction', now()->addMinutes(5), function () {

            $todayStart = date('Y-m-d H:i:s', strtotime(Carbon::now()->startOfDay()));
            $todayCurrent = date('Y-m-d H:i:s', strtotime(Carbon::now()));

            $tStart = now()->startOfDay();
            $tCurrent = now()->endOfDay();

            $mStartt = Carbon::now()->startOfMonth()->format('Y-m-d H:i:s');


            $monthStart = Carbon::now()->startOfMonth()->toDateTimeString();
            $monthStartt = Carbon::now()->startOfMonth()->toDateTimeString();

            $yearStart = Carbon::now()->startOfYear()->toDateTimeString();

            $previousMonths = date('Y-m-d H:i:s', strtotime(Carbon::now()->startOfDay()->subMonth()));

            $todayDayBbps = DB::table('bbpstxn')->whereBetween('date', [$todayStart, $todayCurrent])->where(['status' => 'SUCCESS'])->sum('amount');
            $monthBbps = DB::table('bbpstxn')->whereBetween('date', [$monthStart, $todayCurrent])->where(['status' => 'SUCCESS'])->sum('amount');
            $yearBbps = DB::table('bbpstxn')->whereBetween('date', [$yearStart, $todayCurrent])->where(['status' => 'SUCCESS'])->sum('amount');

            $todayDayDmt = DB::table('dmrtxn')->whereBetween('date', [$todayStart, $todayCurrent])->where(['status' => 'SUCCESS'])->sum('amount');
            $monthDmt = DB::table('dmrtxn')->whereBetween('date', [$monthStart, $todayCurrent])->where(['status' => 'SUCCESS'])->sum('amount');
            $yearDmt = DB::table('dmrtxn')->whereBetween('date', [$yearStart, $todayCurrent])->where(['status' => 'SUCCESS'])->sum('amount');


            $todayDayUti = DB::table('pancoupontxn')->whereBetween('date', [$todayStart, $todayCurrent])->where(['status' => 'SUCCESS'])->sum('amount');

            $todayDayAeps = DB::table('iaepstxn')->whereBetween('date', [$todayStart, $todayCurrent])->where(['status' => 'SUCCESS'])->whereIn('type', ['CW', 'AP'])->sum('txnamount');
            $monthAeps = DB::table('iaepstxn')->whereBetween('date', [$monthStart, $todayCurrent])->where(['status' => 'SUCCESS'])->whereIn('type', ['CW', 'AP'])->sum('txnamount');
            $yearAeps = DB::table('iaepstxn')->whereBetween('date', [$yearStart, $todayCurrent])->where(['status' => 'SUCCESS'])->whereIn('type', ['CW', 'AP'])->sum('txnamount');


            $todayDayPayout = DB::table('payouttxn')->whereBetween('date', [$todayStart, $todayCurrent])->where(['status' => 'SUCCESS'])->sum('amount');
            $monthpayout = DB::table('payouttxn')->whereBetween('date', [$monthStart, $todayCurrent])->where(['status' => 'SUCCESS'])->sum('amount');
            $yearPayout = DB::table('payouttxn')->whereBetween('date', [$yearStart, $todayCurrent])->where(['status' => 'SUCCESS'])->sum('amount');

            $todayDayMTB = DB::table('movetobanktxn')->whereBetween('date', [$todayStart, $todayCurrent])->where(['status' => 'SUCCESS'])->sum('amount');
            $monthMTB = DB::table('movetobanktxn')->whereBetween('date', [$monthStart, $todayCurrent])->where(['status' => 'SUCCESS'])->sum('amount');
            $yearMTB = DB::table('movetobanktxn')->whereBetween('date', [$yearStart, $todayCurrent])->where(['status' => 'SUCCESS'])->sum('amount');


            $today_wallet_Refill_runpaisa = DB::table('wallet_refill_runpaisa')->whereBetween('created_at', [$tStart, $tCurrent])->where('STATUS', 'SUCCESS')->sum('TXN_AMOUNT');
            $month_wallet_Refill_runpaisa = DB::table('wallet_refill_runpaisa')->whereBetween('created_at', [$mStartt, $tCurrent])->where('STATUS', 'SUCCESS')->sum('TXN_AMOUNT');


            $today_walletPG = DB::table('users')->sum('pgWallet');


            // $todayDayMobile = DB::table('rechargetxn')->whereBetween('date', [$todayStart, $todayCurrent])->whereNotNull('operator')->sum('amount');
            // $todayDayMobile = DB::table('rechargetxn as rt')
            //     ->join('tbl_operator as op', function ($join) {
            //         $join->on('op.operator_code', '=', 'rt.operator')
            //             ->orOn('op.id', '=', 'rt.operator');
            //     })
            //     ->whereBetween('rt.date', [$todayStart, $todayCurrent])
            //     ->where('rt.status', 'Success')
            //     ->where('op.category', 'Prepaid')
            //     ->sum('rt.amount');
            $todayDayMobile = DB::table('rechargetxn as rt')
                ->join('tbl_operator as op', function ($join) {
                    $join->on('op.operator_code', '=', 'rt.operator')
                        ->orOn('op.id', '=', 'rt.operator');
                })
                ->whereBetween('rt.date', [$todayStart, $todayCurrent])
                ->where('rt.status', 'Success')
                ->where('op.category', 'like', 'Prepaid%')
                ->sum('rt.amount');
            // dd($todayDayMobile);
            $todayDayDth = DB::table('rechargetxn as rtd')
                // ->whereBetween('date', [$todayStart, $todayCurrent])->where(['status' => 'SUCCESS'])->where('operator', '>', 5)->sum('amount');
                ->join('tbl_operator as op', function ($join) {
                    $join->on('op.operator_code', '=', 'rtd.operator')
                        ->orOn('op.id', '=', 'rtd.operator');
                })
                ->whereBetween('rtd.date', [$todayStart, $todayCurrent])
                ->where('rtd.status', 'SUCCESS')
                ->where('op.category', 'DTH')
                ->sum('rtd.amount');
            $todayDayQt = DB::table('qtransfertxn')->whereBetween('date', [$todayStart, $todayCurrent])->where(['status' => 'SUCCESS'])->sum('amount');
            $todayQtCharge = DB::table('wallet')->whereBetween('date', [$todayStart, $todayCurrent])->where('type', 'QT-Charge')->sum('amount');
            $monthlyQtCharge = DB::table('wallet')->whereBetween('date', [$previousMonths, $todayCurrent])->where('type', 'QT-Charge')->sum('amount');

            $kyc = DB::table('kyc')->where('active', 0)->count();
            $totalUsers = User::count();
            $activeUsers = User::where('active', 1)->count();
            $totalAepsDone = DB::table('aepskyc')->count();

            $data = array(
                'todayBbps' => $todayDayBbps,
                'monthBbps' => $monthBbps,
                'yearBbps' => $yearBbps,
                'todayMobile' => $todayDayMobile,
                'todayDth' => $todayDayDth,
                'todayPayout' => $todayDayPayout,
                'monthpayout' => $monthpayout,
                'yearPayout' => $yearPayout,

                'todayMTB' => $todayDayMTB,
                'monthMTB' => $monthMTB,
                'yearMTB' => $yearMTB,

                'todaywalletRefill' => $today_wallet_Refill_runpaisa,
                'monthwalletRefill' => $month_wallet_Refill_runpaisa,

                'todaywalletPG' => $today_walletPG,

                'todayQt' => $todayDayQt,
                'totalUsers' => $totalUsers,
                'activeUsers' => $activeUsers,
                'deactiveUsers' => $totalUsers - $activeUsers,
                'totalUserWallet' => round(User::sum('wallet'), 2),
                'singleUserWallet' => round(User::where('id', session('uid'))->value('wallet'), 2),
                'totalUserAmount' => round(User::sum('wallet'), 2),
                'todayQtCharge' => $todayQtCharge,
                'monthlyQtCharge' => $monthlyQtCharge,
                'todayAeps' => $todayDayAeps,
                'monthAeps' => $monthAeps,
                'yearAeps' => $yearAeps,
                'todayDmt' => $todayDayDmt,
                'monthDmt' => $monthDmt,
                'yearDmt' => $yearDmt,
                'todayUti' => $todayDayUti,
                'aepsDone' => $totalAepsDone,
                'kyc' => $kyc,
                'aepsNotDone' => $totalUsers - $totalAepsDone,
                'todayCommission' => $this->overalCommission($todayStart, $todayCurrent),
                'monthlyCommission' => $this->overalCommission($previousMonths, $todayCurrent),
            );
            // dd($data);
            return $data;
        });
    }

    public function kycprice(Request $reqq)
    {

        if (is_numeric($reqq->kycprice)) {

            $updatelimit = DB::table('users')
                ->where('id', $reqq->userid)
                ->update([
                    'aadhaarkyc_price' => $reqq->kycprice,
                ]);
            return back()->with('status', 'SUCCESS')->with('message', 'Price Updated successfully');

        } else {

            return back()->with('status', 'error')->with('message', 'Server Issue');

        }


    }


    public function userkycdetails()
    {

        $data = $this->common();
        $data['role'] = DB::table('role')->select('name', 'id')->get();
        $data['package'] = DB::table('package')->select('name', 'id', 'role')->get();
        $data['tname'] = 'User Kyc Details';

        $data['aadhaarkyc'] = DB::table('kycAaadhaar_details')
            ->join('users', 'kycAaadhaar_details.uid', '=', 'users.id')
            ->select(
                'kycAaadhaar_details.mobile',
                'kycAaadhaar_details.full_name',
                'kycAaadhaar_details.id',
                'kycAaadhaar_details.aadhaar_number',
                'kycAaadhaar_details.care_of',
                'kycAaadhaar_details.create_at',
                'users.username',
                'users.name'
            )->get();
        return view('admin.userkycdetails', $data);
    }
    public function pricekyc()
    {

        $listUser = User::leftJoin('users as owners', 'users.owner', '=', 'owners.id')
            ->join('role', 'users.role', '=', 'role.id')
            ->select([
                'users.id as id',
                'users.name',
                'users.username',
                'users.phone',
                'users.email',
                'users.wallet',
                'users.aadhaarkyc_price',
                'users.owner',
                \DB::raw('IF(users.owner = 0, "Admin", owners.name) as ownerName'),
                'role.name as roleName',
                'users.active'
            ])
            ->get();
        $data = $this->common();
        $data['listMember'] = $listUser;
        $data['tname'] = 'Member List';
        return view('admin.kycprice', $data);
    }
    public function holdWallet(Request $request)
    {
        DB::table('users')
            ->where('id', $request->uid)
            ->update([
                'hold_amount' => $request->hold_amount
            ]);

        return response()->json([
            'status' => true,
            'message' => 'Wallet hold updated successfully'
        ]);
    }

    // public function index()
    // {
    //     $data = $this->common();
    //     $data['tname'] = 'Dashboard';
    //     if (session('aid') != null) {
    //         $data['adminName'] = AdminModel::find(session('aid'))->name;
    //         view()->share($this->requiredData());
    //         return view('admin.dashboard', $data);
    //     } else {
    //         return view('admin.login', $data);
    //     }
    // }

    // public function index()
    // {
    //     $data = $this->common();
    //     $data['tname'] = 'Dashboard';

    //     if (session('aid') != null) {

    //         $data['adminName'] = AdminModel::find(session('aid'))->name;

    //         // Pending KYC Data
    //         $data['pendingKyc'] = DB::table('kyc')
    //             ->join('users', 'kyc.uid', '=', 'users.id')
    //             ->leftJoin('icicstate', 'kyc.state', '=', 'icicstate.id')
    //             ->select(
    //                 'kyc.*',
    //                 'users.name as user_name',
    //                 'users.phone',
    //                 'icicstate.name as stateName'
    //             )
    //             ->where('kyc.active', '!=', 1)
    //             ->get();

    //         view()->share($this->requiredData());

    //         return view('admin.dashboard', $data);

    //     } else {
    //         return view('admin.login', $data);
    //     }
    // }

    public function index()
    {
        $data = $this->common();
        $data['tname'] = 'Dashboard';

        if (session('aid') != null) {

            $data['adminName'] = AdminModel::find(session('aid'))->name;

            // Pending KYC
            $data['pendingKyc'] = DB::table('kyc')
                ->join('users', 'kyc.uid', '=', 'users.id')
                ->leftJoin('icicstate', 'kyc.state', '=', 'icicstate.id')
                ->select(
                    'kyc.*',
                    'users.name as user_name',
                    'users.phone',
                    'icicstate.name as stateName'
                )
                ->where('kyc.active', '!=', 1)
                ->get();

            // Pending Fund Request
            $data['topups'] = User::join('topup', 'topup.uid', '=', 'users.id')
                ->leftJoin('bank', 'bank.id', '=', 'topup.bank')
                ->where('topup.status', 'PENDING')
                ->select(
                    'topup.*',
                    'users.name',
                    'users.username',
                    'users.phone',
                    'bank.account',
                    'bank.ifsc',
                    'bank.bank'
                )
                ->get();
            $data['totalTickets'] = User::join('ticket', 'users.id', '=', 'ticket.uid')
                ->count();

            $data['pendingTickets'] = User::join('ticket', 'users.id', '=', 'ticket.uid')
                ->where('ticket.status', '!=', 'CLOSED')
                ->count();

            $data['tickets'] = User::join('ticket', 'users.id', '=', 'ticket.uid')
                ->orderBy('ticket.id', 'desc')
                ->limit(10)
                ->select(
                    'ticket.*',
                    'users.name as user_name',
                    'users.username'
                )
                ->get();


            view()->share($this->requiredData());



            return view('admin.dashboard', $data);

        } else {
            return view('admin.login', $data);
        }
    }

    public function login(Request $res)
    {
        $validator = Validator::make($res->all(), [
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first()], 200);
        }

        $username = $res->username;
        // dd($username);
        $password = $res->password;

        $adminRow = AdminModel::where('username', $username)->first();
        if (!$adminRow) {
            return response()->json(['status' => 'ERROR', 'message' => 'Invalid Username!!']);
        }

        if ($adminRow->password != $password) {
            return response()->json(['status' => 'ERROR', 'message' => 'Invalid Password!!']);
        }

        session()->put('taid', $adminRow->id);

        // $otp = 1111;
        $otp = rand(1000, 9999);
        // dd($otp);
        session()->put('otp', $otp);

        $email = $adminRow->email;

        if (!empty($email)) {
            Mail::to($email)->send(new OtpMail($otp, $adminRow->name));
        } else {
            return response()->json(['status' => 'ERROR', 'message' => 'Admin email not found!']);
        }

        return response()->json(['status' => 'SUCCESS', 'view' => view('admin.login-otp')->render()]);
    }


    public function website_settings()
    {
        $data = $this->common();
        $data['tname'] = 'WEB SETTING';
        $data['banners'] = DB::table('website_banners')->orderBy('id', 'desc')->get();
        return view('admin.website_settings', $data);
    }


    public function save_web_settings(Request $request)
    {

        $request->validate([
            'img' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $file = $request->file('img');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/banners'), $filename);

        DB::table('website_banners')->insert([
            'img' => 'uploads/banners/' . $filename,
            'created_at' => now(),
        ]);

        return response()->json(['status' => 'success', 'message' => 'Banner uploaded successfully!']);
    }

    public function delete_web_setting($id)
    {

        $banner = DB::table('website_banners')->where('id', $id)->first();

        if ($banner) {
            if (file_exists(public_path($banner->img))) {
                unlink(public_path($banner->img));
            }

            DB::table('website_banners')->where('id', $id)->delete();
            return response()->json(['status' => 'success', 'message' => 'Banner deleted successfully!']);
        }

        return response()->json(['status' => 'error', 'message' => 'Banner not found!']);
    }

    public function toggle_banner_status(Request $request)
    {
        $id = $request->id;
        $status = $request->status;

        DB::table('website_banners')->where('id', $id)->update(['is_active' => $status]);

        return response()->json(['success' => true, 'message' => 'Banner status updated successfully.']);
    }


    /* public function login(Request $res)
         {
             $validator = Validator::make($res->all(), [
                 'username' => 'required|string',
                 'password' => 'required|string',
             ]);

             if ($validator->fails()) {
                 return response()->json(['status'=>'ERROR','message' => $validator->errors()->first()], 200);
             }

             $username = $res->username;
             $password = $res->password;

             $adminRow = AdminModel::where('username', $username)->first();
             if (!$adminRow) {
                 return response()->json(['status'=>'ERROR','message'=>'Invalid Username!!']);
             }

             if ($adminRow->password != $password) {
                 return response()->json(['status'=>'ERROR','message'=>'Invalid Password!!']);
             }

             session()->put('taid', $adminRow->id);

             $otp = rand(100000, 999999);
             session()->put('otp', $otp);

             $email = $adminRow->email;
           if (!empty($email)) {
                 Mail::to($email)->send(new OtpMail($otp, $adminRow->name));
             } else {
                 return response()->json(['status' => 'ERROR', 'message' => 'Admin email not found!']);
             }

             return response()->json(['status'=>'SUCCESS','view'=>view('admin.login-otp')->render()]);
         }*/

    // public function login(Request $res)
    //     {
    //         $validator = Validator::make($res->all(), [
    //             'username' => 'required|string',
    //             'password' => 'required|string',
    //         ]);

    //         if ($validator->fails()) {
    //             $errors = $validator->errors()->first();
    //             return response()->json(['status'=>'ERROR','message' => $errors], 200);
    //         }

    //         $username = $res->username;
    //         $password = $res->password;

    //         // Check username
    //         $checkUsername = AdminModel::where('username', $username)->count();
    //         if ($checkUsername != 1) {
    //             return response()->json(['status'=>'ERROR','message'=>'Invalid Username!!']);
    //         }

    //         // Check password
    //         $adminRow = AdminModel::where('username', $username)->first();
    //         $adminPassword = $adminRow->password;
    //         if ($adminPassword != $password) {
    //             return response()->json(['status'=>'ERROR','message'=>'Invalid Password!!']);
    //         }

    //         session()->put('taid', $adminRow->id);
    //         $otp = rand(100000, 999999); 
    //         session()->put('otp', $otp);

    //         // Send OTP to email
    //       $email = 'rajasthan0017@gmail.com'; 
    //         //$email = 'rddinu609@gmail.com'; 


    //         Mail::to($email)->send(new OtpMail($otp, $adminRow->name));

    //         // Return OTP view
    //         return response()->json(['status'=>'SUCCESS','view'=>view('admin.login-otp')->render()]);
    //     }




    public function loginVverify(Request $res)
    {
        $validator = Validator::make($res->all(), [
            'otp' => 'required|numeric',
        ]);
        if ($validator->fails()) {
            $errors = $validator->errors()->first();
            return response()->json(['status' => 'ERROR', 'message' => $errors], 200);
        }
        if (session('taid') == null)
            return response()->json(['status' => 'ERROR', 'message' => 'Invalid login!!']);
        $otp = $res->otp;
        if (session('otp') != $otp)
            return response()->json(['status' => 'ERROR', 'message' => 'Invalid OTP']);
        #insert login logs
        $adminRow = AdminModel::where('id', session('taid'))->first();
        $insertData = array(
            'username' => $adminRow->username,
            'ip' => $res->ip(),
            'log' => $res->log,
            'lat' => $res->lat,
            'type' => 'ADMIN',
        );
        DB::table('loginlog')->insert($insertData);
        session()->put('aid', $adminRow->id);
        return response()->json(['status' => 'SUCCESS', 'message' => 'Login successfully']);
    }
    public function uploadProfile(Request $request)
    {
        $request->validate([
            'profile' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $adminId = session('taid');

        $admin = DB::table('admin')->where('id', $adminId)->first();

        if ($request->hasFile('profile')) {

            $image = $request->file('profile');

            $name = time() . '.' . $image->getClientOriginalExtension();

            $image->move(public_path('uploads/admin'), $name);

            DB::table('admin')
                ->where('id', $adminId)
                ->update([
                    'profile' => 'uploads/admin/' . $name
                ]);

            return response()->json([
                'status' => 'SUCCESS',
                'image' => url('uploads/admin/' . $name)
            ]);
        }

        return response()->json([
            'status' => 'ERROR',
            'message' => 'Upload Failed'
        ]);
    }

    public function listMember($type)
    {
        $blockedUsers = ['1', '2', '3', '4', '0'];
        if (!in_array($type, $blockedUsers)) {
            return view('errors.admin404');
        }

        $listUser = [];
        if ($type == 0) {
            $listUser = User::leftJoin('users as owners', 'users.owner', '=', 'owners.id')
                ->join('role', 'users.role', '=', 'role.id')
                ->select([
                    'users.id as id',
                    'users.name',
                    'users.username',
                    'users.phone',
                    'users.email',
                    'users.wallet',
                    'users.hold_amount',
                    'users.owner',
                    \DB::raw('IF(users.owner = 0, "Admin", owners.name) as ownerName'),
                    'role.name as roleName',
                    'users.active'
                ])
                ->get();
        } else {
            $listUser = User::where('users.role', $type)
                ->leftJoin('users as owners', 'users.owner', '=', 'owners.id')
                ->join('role', 'users.role', '=', 'role.id')
                ->select([
                    'users.*',
                    \DB::raw('IF(users.owner = 0, "Admin", owners.name) as ownerName'),
                    'role.name as roleName'
                ])
                ->get();
        }

        $data = $this->common();
        $data['listMember'] = $listUser;
        $data['tname'] = 'Member List';
        return view('admin.listMember', $data);
    }
    public function userLogin($memberId)
    {
        // dd($memberId);
        $checkUser = User::find($memberId);
        if ($checkUser == "" || $checkUser == null)
            return response()->json(['status' => 'ERROR', 'message' => 'Invalid User!!']);
        // dd($checkUser);

        $checkkyc = DB::table('kyc')->where(['uid' => $memberId, 'active' => 0])->count();
        if ($checkkyc > 0) {
            return response()->json(['status' => 'ERROR', 'message' => 'Please Approve User Kyc!!!']);
        }

        session()->put('uid', $checkUser->id);
        return response()->json(['status' => 'SUCCESS', 'message' => 'Login to ' . $checkUser->username]);
    }
    public function userView($memberId)
    {
        $checkUser = User::find($memberId);
        if ($checkUser == "" || $checkUser == null)
            return response()->json(['status' => 'ERROR', 'message' => 'Invalid User!!']);
        #check profile kyc
        $checkKyc = DB::table('kyc')->where('uid', $memberId)->first();
        if ($checkKyc == "" || $checkKyc == null)
            $kycStatus = 'KYC Not done';
        else {
            if ($checkKyc->active != 1)
                $kycStatus = 'KYC is in pending';
            else
                $kycStatus = 'KYC done';
        }
        #aeps kyc
        $checkKycaeps = DB::table('aepskyc')->where('uid', $memberId)->first();
        if ($checkKycaeps == "" || $checkKycaeps == null)
            $kycStatusaeps = 'AEPS KYC Not done';
        else {
            if ($checkKycaeps->status == 1)
                $kycStatusaeps = 'Waiting for OTP verification';
            elseif ($checkKycaeps->status == 2)
                $kycStatusaeps = 'Waiting for Biomatric verification';
            else
                $kycStatusaeps = 'AEPS KYC done';
        }
        $checkUser = $checkUser->toArray();
        $checkUser['profileKyc'] = $kycStatus;
        $checkUser['aepsKyc'] = $kycStatusaeps;
        return response()->json(['status' => 'SUCCESS', 'view' => view('admin.user.viewUser', $checkUser)->render()]);
    }
    public function userService($memberId)
    {
        // dd($memberId);
        $checkUser = User::find($memberId);
        if ($checkUser == "" || $checkUser == null)
            return response()->json(['status' => 'ERROR', 'message' => 'Invalid User!!']);
        return response()->json(['status' => 'SUCCESS', 'view' => view('admin.user.service', $checkUser)->render()]);
    }
    public function adminLogout()
    {
        session()->forget('aid');
        return redirect()->route('admin');
    }
    public function adminAdduser()
    {
        $data = $this->common();
        $data['role'] = DB::table('role')->select('name', 'id')->where('status', 1)->get();
        $data['package'] = DB::table('package')->select('name', 'id', 'role')->get();
        $data['tname'] = 'Add User';
        return view('admin.user.addUser', $data);
    }
    public function addUser(Request $res)
    {
        $validator = Validator::make($res->all(), [
            'name' => 'required|string',
            'phone' => 'required|numeric|digits:10',
            'email' => 'required|email',
        ]);
        if ($validator->fails()) {
            $errors = $validator->errors()->first();
            return response()->json(['status' => 'ERROR', 'message' => $errors], 200);
        }
        $name = $res->name;
        $email = $res->email;
        $phone = $res->phone;
        $role = $res->role;
        $package = $res->pkg;
        #check mobile is exist or not
        $checkPhone = User::where('phone', $phone)->first();
        $checkRegPhone = DB::table('register')->where('mobile', $phone)->first();
        if ($checkPhone != "" || $checkPhone != null || $checkRegPhone != "" || $checkRegPhone != null)
            return response()->json(['status' => 'ERROR', 'message' => 'Phone number already exist']);
        $checkEmail = User::where('email', $email)->first();
        $checkRegEmail = DB::table('register')->where('email', $email)->first();
        if ($checkEmail != "" || $checkEmail != null || $checkRegEmail != "" || $checkRegEmail != null)
            return response()->json(['status' => 'ERROR', 'message' => 'Email Id already exist']);


        // $username = 'NEEL'.rand(100000,9999999999);
        // $pin = rand(1000,9999);
        //  $password = rand(100000,999999);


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


        $insertData = array(
            'name' => $name,
            'phone' => $phone,
            'email' => $email,
            'role' => $role,
            'username' => $username,
            'pin' => $pin,
            'password' => $password,
            'package' => $package
        );
        $companyData = $this->common();
        $data = [
            'name' => $name,
            'company' => $companyData['title'],
            'logo' => $companyData['logo'],
            'username' => $username,
            'pin' => $pin,
            'password' => $password,
            'view' => 'mail.onboard',
            'subject' => 'User onboard credentials',
            'support' => DB::table('settings')->where('name', 'cemail')->first()->value,
            'loginUrl' => env('APP_URL'),
        ];
        Mail::to($email)->send(new SendEmail($data));
        $user = new User();
        $user->fill($insertData);
        $res = $user->save();
        if ($res) {
            return response()->json(['status' => 'SUCCESS', 'message' => 'User registered successfully']);
        } else {
            return response()->json(['status' => 'ERROR', 'message' => 'Some unknown error occoured']);
        }
    }
    public function userRequest()
    {
        $data = $this->common();
        $data['tname'] = 'User Request';
        $data['request'] = DB::table('register')->join('role', 'register.role', '=', 'role.id')->select('register.*', 'role.name as roleName')->get();
        $data['package'] = DB::table('package')->select('name', 'id', 'role')->get();
        return view('admin.user.request', $data);
    }
    public function approveUser(Request $res)
    {
        $id = $res->id;
        $requestRow = DB::table('register')->where('id', $id)->first();
        if ($requestRow == "" || $requestRow == null)
            return response()->json(['status' => 'ERROR', 'message' => 'Invalid request!!']);
        $name = $requestRow->first . ' ' . $requestRow->last;
        $email = $requestRow->email;
        $phone = $requestRow->mobile;
        $role = $requestRow->role;
        $owner = $requestRow->ref_by;
        $package = $res->package;
        $checkPhone = User::where('phone', $phone)->first();
        if ($checkPhone != "" || $checkPhone != null)
            return response()->json(['status' => 'ERROR', 'message' => 'Phone number already exist']);
        $checkEmail = User::where('email', $email)->first();
        if ($checkEmail != "" || $checkEmail != null)
            return response()->json(['status' => 'ERROR', 'message' => 'Email Id already exist']);
        $username = 'NEEL' . rand(100000000, 9999999999);
        $pin = rand(1000, 9999);
        $password = rand(100000, 999999);
        $insertData = array(
            'name' => $name,
            'phone' => $phone,
            'email' => $email,
            'role' => $role,
            'username' => $username,
            'pin' => $pin,
            'owner' => $owner,
            'password' => $password,
            'package' => $package
        );
        $companyData = $this->common();
        $data = [
            'name' => $name,
            'company' => $companyData['title'],
            'logo' => $companyData['logo'],
            'username' => $username,
            'pin' => $pin,
            'password' => $password,
            'view' => 'mail.onboard',
            'subject' => 'User onboard credentials',
            'support' => DB::table('settings')->where('name', 'cemail')->first()->value,
            'loginUrl' => env('APP_URL'),
        ];
        Mail::to($email)->send(new SendEmail($data));
        $user = new User();
        $user->fill($insertData);
        $res = $user->save();
        if ($res) {
            DB::table('register')->where('id', $id)->delete();
            return response()->json(['status' => 'SUCCESS', 'message' => 'User registered successfully']);
        } else {
            return response()->json(['status' => 'ERROR', 'message' => 'Some unknown error occoured']);
        }
    }
    public function rejectUser($id)
    {
        $requestRow = DB::table('register')->select('email', 'first')->where('id', $id)->first();
        $requestRow = DB::table('register')->where('id', $id)->first();
        if ($requestRow == "" || $requestRow == null)
            return response()->json(['status' => 'ERROR', 'message' => 'Invalid request!!']);
        $name = $requestRow->first;
        $email = $requestRow->email;
        $companyData = $this->common();
        $data = [
            'name' => $name,
            'company' => $companyData['title'],
            'logo' => $companyData['logo'],
            'view' => 'mail.reject',
            'subject' => 'User Request Rejected',
            'support' => DB::table('settings')->where('name', 'cemail')->first()->value,
        ];
        Mail::to($email)->send(new SendEmail($data));
        DB::table('register')->where('id', $id)->delete();
        return response()->json(['status' => 'SUCCESS', 'message' => 'Request rejected successfully']);
    }
    public function loginLogs($type)
    {
        $blockedUsers = ['user', 'admin'];
        if (!in_array($type, $blockedUsers)) {
            return view('errors.admin404');
        }
        $data = $this->common();
        $data['tname'] = 'Login Logs';
        $data['logs'] = DB::table('loginlog')->where('type', strtoupper($type))->get();
        return view('admin.loginLogs', $data);
    }
    public function userTickets($type)
    {
        $blockedUsers = ['pending', 'all'];
        if (!in_array($type, $blockedUsers)) {
            return view('errors.admin404');
        }
        $data = $this->common();
        $data['tname'] = 'User support tickets';
        if ($type == 'all')
            $data['tickets'] = User::join('ticket', 'users.id', '=', 'ticket.uid')->get(['ticket.*', 'users.name as name', 'users.username']);
        else
            $data['tickets'] = User::join('ticket', 'users.id', '=', 'ticket.uid')->where('ticket.status', '!=', 'CLOSED')->get(['ticket.*', 'users.name as name', 'users.username']);
        return view('admin.userTickets', $data);
    }

    public function closeTicket(Request $res)
    {
        $id = $res->id;
        $reply = $res->msg;
        $getTicket = DB::table('ticket')->select('uid', 'service', 'ticketid')->where('id', $res->id)->get();
        $user = User::select('email', 'name')->where('id', $getTicket[0]->uid)->get();
        DB::table('ticket')->where('id', $id)->update(['adminmsg' => $reply, 'status' => 'CLOSED']);
        $companyData = $this->common();
        $data = [
            'name' => $user[0]->name,
            'ticketId' => $getTicket[0]->ticketid,
            'type' => $getTicket[0]->service,
            'msg' => $reply,
            'company' => $companyData['title'],
            'logo' => $companyData['logo'],
            'view' => 'mail.supportTicket',
            'subject' => 'Ticket has closed',
            'support' => DB::table('settings')->where('name', 'cemail')->first()->value,
        ];
        Mail::to($user[0]->email)->send(new SendEmail($data));
        return response()->json(['status' => 'SUCCESS', 'message' => 'Ticket has been closed successfully']);
    }
    public function pendingKyc($type)
    {
        $blockedUsers = ['pending', 'all'];
        if (!in_array($type, $blockedUsers)) {
            return view('errors.admin404');
        }
        $data = $this->common();
        if ($type == 'pending') {
            $data['tname'] = 'Pending Profile KYC';
            $data['pendingKyc'] = DB::table('kyc')->join('users', 'kyc.uid', '=', 'users.id')->leftJoin('icicstate', 'kyc.state', '=', 'icicstate.id')->select('kyc.*', 'users.name as user_name', 'users.phone', 'icicstate.name as stateName')->where('kyc.active', '!=', 1)->get();
            // dd($data);
            return view('admin.user.profileKyc', $data);
        } else {
            $data['tname'] = 'All Profile KYC';
            $data['pendingKyc'] = DB::table('kyc')->join('users', 'kyc.uid', '=', 'users.id')->leftJoin('icicstate', 'kyc.state', '=', 'icicstate.id')->select('kyc.*', 'users.name as user_name', 'users.phone', 'icicstate.name as stateName')->where('kyc.active', 1)->get();
            return view('admin.user.profileKyc', $data);
        }
    }


    public function approveKyc($id)
    {
        $checkKyc = DB::table('kyc')->where('id', $id)->count();
        if ($checkKyc != 1)
            return response()->json(['status' => 'ERROR', 'message' => 'Kyc data not found!']);
        $this->updateData('kyc', 'id', $id, ['active' => 1]);
        $getRow = DB::table('kyc')->select('uid')->where('id', $id)->get();
        $user = User::select('email', 'name')->where('id', $getRow[0]->uid)->get();
        $companyData = $this->common();
        $data = [
            'name' => $user[0]->name,
            'company' => $companyData['title'],
            'logo' => $companyData['logo'],
            'view' => 'mail.approveKyc',
            'subject' => 'Ticket has closed',
            'support' => DB::table('settings')->where('name', 'cemail')->first()->value,
        ];
        Mail::to($user[0]->email)->send(new SendEmail($data));
        return response()->json(['status' => 'SUCCESS', 'message' => 'Kyc has been approved successfully']);

    }
    public function rejectKyc($id)
    {
        $checkKyc = DB::table('kyc')->where('id', $id)->count();
        if ($checkKyc != 1)
            return response()->json(['status' => 'ERROR', 'message' => 'Kyc data not found!']);
        $getRow = DB::table('kyc')->select('uid')->where('id', $id)->get();
        $user = User::select('email', 'name')->where('id', $getRow[0]->uid)->get();
        DB::table('kyc')->where('id', '=', $id)->delete();
        $companyData = $this->common();
        $data = [
            'name' => $user[0]->name,
            'company' => $companyData['title'],
            'logo' => $companyData['logo'],
            'view' => 'mail.rejectKyc',
            'subject' => 'KYC has been rejected',
            'support' => DB::table('settings')->where('name', 'cemail')->first()->value,
        ];
        Mail::to($user[0]->email)->send(new SendEmail($data));
        return response()->json(['status' => 'SUCCESS', 'message' => 'Kyc has been rejected']);
    }
    public function aepsKyc()
    {
        $data = $this->common();
        $data['tname'] = 'Aeps Kyc';
        $data['aepsKyc'] = DB::table('aepskyc')->join('users', 'aepskyc.uid', '=', 'users.id')->leftJoin('kyc', 'kyc.uid', '=', 'aepskyc.uid')->leftJoin('icicstate', 'kyc.state', '=', 'icicstate.id')->select('kyc.*', 'users.name as user_name', 'users.phone', 'aepskyc.outlet', 'aepskyc.status as kyc_status', 'icicstate.name as stateName')->get();
        return view('admin.user.aepsKyc', $data);
    }
    public function aepsKycdelete($id)
    {
        $uid = DB::table('kyc')->where('id', $id)->first()->uid ?? 0;
        //   return $uid;
        $checkKyc = DB::table('aepskyc')->where('uid', $uid)->count();
        if ($checkKyc != 1)
            return response()->json(['status' => 'ERROR', 'message' => 'AEPS Kyc data not found!']);
        $getRow = DB::table('aepskyc')->select('uid')->where('uid', $uid)->get();
        $user = User::select('email', 'name')->where('id', $getRow[0]->uid)->get();
        DB::table('aepskyc')->where('uid', '=', $uid)->delete();
        $companyData = $this->common();
        $data = [
            'name' => $user[0]->name,
            'company' => $companyData['title'],
            'logo' => $companyData['logo'],
            'view' => 'mail.rejectKyc',
            'subject' => 'AEPS kyc deleted',
            'support' => DB::table('settings')->where('name', 'cemail')->first()->value,
        ];
        Mail::to($user[0]->email)->send(new SendEmail($data));
        return response()->json(['status' => 'SUCCESS', 'message' => 'AEPS Kyc has been deleted']);
    }
    public function accountApproval($type)
    {
        $blockedUsers = ['pending', 'all'];
        if (!in_array($type, $blockedUsers)) {
            return view('errors.admin404');
        }
        $data = $this->common();
        if ($type == 'pending') {
            $data['tname'] = 'Pending Payout Account';
            $data['accounts'] = User::join('payoutaccount', 'payoutaccount.uid', '=', 'users.id')->where('payoutaccount.status', '=', 'PENDING')->get(['payoutaccount.*', 'users.name as user_name', 'users.username']);
            return view('admin.user.payoutAccount', $data);
        }
        $data['tname'] = 'All Payout Account';
        $data['accounts'] = User::join('payoutaccount', 'payoutaccount.uid', '=', 'users.id')->get(['payoutaccount.*', 'users.name as user_name', 'users.phone', 'users.username']);
        return view('admin.user.payoutAccount', $data);
    }

    public function xpressaccount()
    {
        $data = $this->common();
        $data['tname'] = 'User Request';
        $data['moblimit'] = DB::table('spayout_set_limit')->get();
        return view('admin.user.xpressAccount', $data);
    }
    public function xpresslimit(Request $reqq)
    {

        if ($reqq->setby == "Day Wise") {

            $updatelimit = DB::table('spayout_set_limit')
                ->where('user_id', $reqq->user_id)
                ->update([
                    'day_wise_limit' => "1",
                    'month_wise_limit' => "0",
                    'user_limit' => $reqq->setlimit,
                    'ptxn_limit' => $reqq->txnLimit
                ]);
            return back()->with('status', 'SUCCESS')->with('message', 'Limit updated successfully');

        } else {
            $updatelimit = DB::table('spayout_set_limit')
                ->where('user_id', $reqq->user_id)
                ->update([
                    'day_wise_limit' => "0",
                    'month_wise_limit' => "1",
                    'user_limit' => $reqq->setlimit,
                    'ptxn_limit' => $reqq->txnLimit
                ]);
            return back()->with('status', 'SUCCESS')->with('message', 'Limit updated successfully');

        }


    }



    // mycode 




    public function advxpressaccount()
    {
        $data = $this->common();
        $data['tname'] = 'User Request For Adv Express Transfer';
        $data['moblimit'] = DB::table('adv_payout_set_limit')->get();
        return view('admin.user.advxpressAccount', $data);
    }
    public function advxpresslimit(Request $reqq)
    {

        if ($reqq->setby == "Day Wise") {

            $updatelimit = DB::table('adv_payout_set_limit')
                ->where('user_id', $reqq->user_id)
                ->update([
                    'day_wise_limit' => "1",
                    'month_wise_limit' => "0",
                    'user_limit' => $reqq->setlimit,
                    'ptxn_limit' => $reqq->txnLimit
                ]);
            return back()->with('status', 'SUCCESS')->with('message', 'Limit updated successfully');

        } else {
            $updatelimit = DB::table('adv_payout_set_limit')
                ->where('user_id', $reqq->user_id)
                ->update([
                    'day_wise_limit' => "0",
                    'month_wise_limit' => "1",
                    'user_limit' => $reqq->setlimit,
                    'ptxn_limit' => $reqq->txnLimit
                ]);
            return back()->with('status', 'SUCCESS')->with('message', 'Limit updated successfully');

        }


    }


    public function approveAccount($id)
    {
        $checkAccount = DB::table('payoutaccount')->where('id', $id)->count();
        if ($checkAccount != 1)
            return response()->json(['status' => 'ERROR', 'message' => 'Account not found!']);
        DB::table('payoutaccount')->where('id', $id)->update(['status' => 'APPROVED']);
        return response()->json(['status' => 'SUCCESS', 'message' => 'Payout account approved successfully']);
    }
    public function rejectAccount($id)
    {
        $checkAccount = DB::table('payoutaccount')->where('id', $id)->count();
        if ($checkAccount != 1)
            return response()->json(['status' => 'ERROR', 'message' => 'Account not found!']);
        DB::table('payoutaccount')->where('id', $id)->delete();
        return response()->json(['status' => 'SUCCESS', 'message' => 'Payout account rejected successfully']);
    }
    public function walletHistory()
    {
        $data = $this->common();
        $data['tname'] = 'Pending Payout Account';
        $data['walletHistory'] = User::join('wallet', 'users.id', '=', 'wallet.uid')->get(['wallet.*', 'users.name', 'users.username', 'users.phone']);
        return view('admin.wallet.history', $data);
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
    public function walletActivity(Request $res, $type)
    {
        $remark = $res->remark;
        $blockedUsers = ['credit', 'debit'];
        if (!in_array($type, $blockedUsers)) {
            return view('errors.admin404');
        }
        $uid = $res->id;
        $amount = $res->amount;
        if ($type == 'credit') {
            $wallet = User::select('wallet')->find($uid);
            $thxid = 'WC' . rand(1000000000, 9999999999);
            $this->creditEntry($uid, 'WALLET-CREDIT', $thxid, $amount, $remark);
            return response()->json(['status' => 'SUCCESS', 'message' => 'Amount has been credited successfully']);
        } else {
            $wallet = User::select('wallet')->find($uid);
            $wallet = $wallet->wallet;
            if ($wallet < $amount)
                return response()->json(['status' => 'ERROR', 'message' => 'Insufficient fund in user wallet']);
            $thxid = 'WD' . rand(1000000000, 9999999999);
            $this->debitEntry($uid, 'WALLET-DEBIT', $thxid, $amount, $remark);
            return response()->json(['status' => 'SUCCESS', 'message' => 'Amount has been debited successfully']);
        }
    }
    public function walletTopup($type)
    {
        $blockedUsers = ['pending', 'all'];
        if (!in_array($type, $blockedUsers)) {
            return view('errors.admin404');
        }
        $data = $this->common();
        $data['tname'] = $type . ' Topup request';
        if ($type == 'pending')
            $data['topups'] = User::join('topup', 'topup.uid', '=', 'users.id')->leftJoin('bank', 'bank.id', '=', 'topup.bank')->where('topup.status', '=', 'PENDING')->select('topup.*', 'users.name', 'users.username', 'users.phone', 'bank.account', 'bank.ifsc', 'bank.bank')->get();
        else
            $data['topups'] = User::join('topup', 'topup.uid', '=', 'users.id')->leftJoin('bank', 'bank.id', '=', 'topup.bank')->select('topup.*', 'users.name', 'users.username', 'users.phone', 'bank.account', 'bank.ifsc', 'bank.bank')->get();
        return view('admin.wallet.topup', $data);
    }
    public function topupAction($type, $id)
    {
        $blockedUsers = ['approve', 'reject'];
        if (!in_array($type, $blockedUsers)) {
            return view('errors.admin404');
        }
        #check topup row
        $checkRow = DB::table('topup')->where('id', $id)->count();
        if ($checkRow != 1)
            return response()->json(['status' => 'ERROR', 'message' => 'Invalid transaction']);
        if ($type == 'approve') {
            $checkRow = DB::table('topup')->where('id', $id)->first();
            DB::table('topup')->where('id', $id)->update(['status' => 'APPROVED']);
            $this->creditEntry($checkRow->uid, 'TOPUP', $checkRow->txnid, $checkRow->amount);
            return response()->json(['status' => 'SUCCESS', 'message' => 'Wallet has been credited successfully']);
        } else {
            $checkRow = DB::table('topup')->where('id', $id)->first();
            DB::table('topup')->where('id', $id)->update(['status' => 'REJETED']);
            return response()->json(['status' => 'SUCCESS', 'message' => 'Topup rejected successfully']);
        }
    }

    public function reportindex(Request $type)
    {
        $type = "reports";

        $blockedUsers = ['wallet', 'wallet-credit', 'wallet-debit', 'aeps', 'bbps', 'recharge', 'dmt', 'payout', 'qtransfer', 'uti', 'wallet-to-wallet', 'payoutcall', 'xpresspayout', 'reports', 'TRANSFER', 'mtb', 'ppiWallet', 'accountVerify'];




        if (!in_array($type, $blockedUsers)) {
            return view('errors.admin404');
        }

        $cstmDetails = DB::table('users')->select('id', 'name', 'username')->get();

        $data = $this->common();
        $data['tname'] = $type . ' Transaction History';
        $data['type'] = $type;
        $data['cstmDetails'] = $cstmDetails;

        return view('admin.transactions.reports', $data);

    }

    public function reportindexInner(Request $type)
    {
        $type = "reports";

        $blockedUsers = ['wallet', 'wallet-credit', 'wallet-debit', 'aeps', 'bbps', 'recharge', 'dmt', 'payout', 'qtransfer', 'uti', 'wallet-to-wallet', 'payoutcall', 'xpresspayout', 'reports', 'TRANSFER', 'mtb', 'ppiWallet', 'accountVerify'];




        if (!in_array($type, $blockedUsers)) {
            return view('errors.admin404');
        }

        $cstmDetails = DB::table('users')->select('id', 'name', 'username')->get();

        $data = $this->common();
        $data['tname'] = $type . ' Transaction History';
        $data['type'] = $type;
        $data['cstmDetails'] = $cstmDetails;

        return view('admin.transactions.reportsInner', $data);

    }
    public function getRports(Request $rpdata)
    {
        // dd($rpdata);
        $validator = Validator::make($rpdata->all(), [
            'from' => 'required',
            'to' => 'required',
            'serid' => 'required',
            'userid' => 'required',

        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->first();
            return response()->json(['status' => 'ERROR', 'message' => $errors], 200);
        } else {
            $from = date('Y-m-d H:i:s', strtotime(Carbon::parse($rpdata->from)->startOfDay()));
            $to = date('Y-m-d H:i:s', strtotime(Carbon::parse($rpdata->to)->endOfDay()));
            //  dd($rpdata->serid);
            switch ($rpdata->serid) {
                case "1":
                    if (!empty($rpdata->userid)) {
                        $wallet = User::join('wallet', 'wallet.uid', '=', 'users.id')->where('uid', $rpdata->userid)->whereBetween('wallet.date', [$from, $to])->get();
                        $walletDetails = DB::table('wallet')
                            ->select('uid', 'txntype', DB::raw('SUM(amount) as total_amount'))
                            ->where('uid', $rpdata->userid)
                            ->groupBy('uid', 'txntype')
                            ->get();
                        return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('admin.transactions.reports.reportsdetails', ['txnData' => $wallet, 'vdetails' => $walletDetails])->render()]);
                    } else {

                        $wallet = User::join('wallet', 'wallet.uid', '=', 'users.id')->whereBetween('wallet.date', [$from, $to])->get();
                        $walletDetails = DB::table('wallet')
                            ->select('uid', 'txntype', DB::raw('SUM(amount) as total_amount'))
                            ->where('uid', $rpdata->userid)
                            ->groupBy('uid', 'txntype')
                            ->get();
                        return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('admin.transactions.reports.reportsdetails', ['txnData' => $wallet, 'vdetails' => $walletDetails])->render()]);
                    }
                    break;

                case "2":
                    if (!empty($rpdata->userid)) {
                        $aeps = User::join('iaepstxn', 'iaepstxn.uid', '=', 'users.id')->where('uid', $rpdata->userid)->whereBetween('iaepstxn.date', [$from, $to])->get();
                        $walletDetails = DB::table('iaepstxn')
                            ->select('uid', 'status', DB::raw('SUM(amount) as total_amount'))
                            ->where('uid', $rpdata->userid)
                            ->groupBy('uid', 'status')
                            ->get();
                        return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('admin.transactions.reports.aeps', ['txnData' => $aeps, 'vdetails' => $walletDetails])->render()]);
                    } else {

                        $aeps = User::join('iaepstxn', 'iaepstxn.uid', '=', 'users.id')->whereBetween('iaepstxn.date', [$from, $to])->get();
                        $walletDetails = DB::table('iaepstxn')
                            ->select('uid', 'status', DB::raw('SUM(amount) as total_amount'))
                            ->where('uid', $rpdata->userid)
                            ->groupBy('uid', 'status')
                            ->get();
                        return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('admin.transactions.reports.aeps', ['txnData' => $aeps, 'vdetails' => $walletDetails])->render()]);

                    }
                    break;
                case "3":

                    if (!empty($rpdata->userid)) {
                        $bbps = User::join('bbpstxn', 'bbpstxn.uid', '=', 'users.id')->where('uid', $rpdata->userid)->whereBetween('bbpstxn.date', [$from, $to])->get();
                        // dd($bbps);
                        $walletDetails = DB::table('bbpstxn')
                            ->select('uid', 'status', DB::raw('SUM(amount) as total_amount'))
                            ->where('uid', $rpdata->userid)
                            ->groupBy('uid', 'status')
                            ->get();
                        return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('admin.transactions.reports.bbps', ['txnData' => $bbps, 'vdetails' => $walletDetails])->render()]);
                    } else {

                        $bbps = User::join('bbpstxn', 'bbpstxn.uid', '=', 'users.id')->whereBetween('bbpstxn.date', [$from, $to])->get();
                        $walletDetails = DB::table('bbpstxn')
                            ->select('uid', 'status', DB::raw('SUM(amount) as total_amount'))
                            ->where('uid', $rpdata->userid)
                            ->groupBy('uid', 'status')
                            ->get();
                        return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('admin.transactions.reports.bbps', ['txnData' => $bbps, 'vdetails' => $walletDetails])->render()]);
                    }
                    break;

                // case "4":
                //     if (!empty($rpdata->userid)) {
                //         $recharge = User::join('rechargetxn', 'rechargetxn.uid', '=', 'users.id')->join('tbl_operator', function ($join) {
                //             $join->on('tbl_operator.id', '=', 'rechargetxn.operator')
                //                 ->where('tbl_operator.api_mode', 2);
                //         })

                //             ->whereBetween('rechargetxn.date', [$from, $to])->select(
                //                 'rechargetxn.*',
                //                 'tbl_operator.operator_name',
                //                 'users.name as user_name',
                //                 'users.username'
                //             )->get();

                //         $walletDetails = DB::table('rechargetxn')->select('uid', 'status', DB::raw('SUM(amount) as total_amount'))->where('uid', $rpdata->userid)->groupBy('uid', 'status')->get();

                //         return response()->json([
                //             'status' => 'SUCCESS',
                //             'message' => 'Transactions found!',
                //             'view' => view('admin.transactions.reports.recharge', [
                //                 'txnData' => $recharge,
                //                 'vdetails' => $walletDetails
                //             ])->render()
                //         ]);
                //     } else {
                //         $recharge = User::join('rechargetxn', 'rechargetxn.uid', '=', 'users.id')->join('rechargeop', 'rechargeop.id', '=', 'rechargetxn.operator')->whereBetween('rechargetxn.date', [$from, $to])
                //             ->select('rechargetxn.*', 'rechargeop.name as operator_name', 'users.name as user_name', 'users.username')->get();

                //         $walletDetails = DB::table('rechargetxn')->select('uid', 'status', DB::raw('SUM(amount) as total_amount'))->groupBy('uid', 'status')->get();

                //         return response()->json([
                //             'status' => 'SUCCESS',
                //             'message' => 'Transactions found!',
                //             'view' => view('admin.transactions.reports.recharge', ['txnData' => $recharge, 'vdetails' => $walletDetails])->render()
                //         ]);
                //     }
                //     break;
                case "4":

                    if (!empty($rpdata->userid)) {

                        $recharge = User::join('rechargetxn', 'rechargetxn.uid', '=', 'users.id')
                            ->where('uid', $rpdata->userid)
                            ->whereBetween('rechargetxn.date', [$from, $to])
                            ->select(
                                'rechargetxn.*',
                                'users.name as user_name',
                                'users.username'
                            )
                            ->get();

                    } else {

                        $recharge = User::join('rechargetxn', 'rechargetxn.uid', '=', 'users.id')
                            ->whereBetween('rechargetxn.date', [$from, $to])
                            ->select(
                                'rechargetxn.*',
                                'users.name as user_name',
                                'users.username'
                            )
                            ->get();
                    }

                    // Operator Name Mapping
                    foreach ($recharge as $tData) {

                        // if operator already a name in data
                        if (!is_numeric($tData->operator)) {
                            $tData->operator_name = $tData->operator;
                            continue;
                        }

                        // check in rechargeop table
                        $op = DB::table('rechargeop')
                            ->where('id', $tData->operator)
                            ->first();

                        if ($op) {
                            $tData->operator_name = $op->name;
                            continue;
                        }


                        // check api_moad == 2 in tbl_operator
                        $op = DB::table('tbl_operator')
                            ->where('id', $tData->operator)
                            ->where('api_mode', 2)
                            ->first();

                        if ($op) {
                            $tData->operator_name = $op->operator_name;
                        } else {
                            $tData->operator_name = 'Unknown';
                        }
                    }

                    $walletDetails = DB::table('rechargetxn')
                        ->select('uid', 'status', DB::raw('SUM(amount) as total_amount'))
                        ->when(!empty($rpdata->userid), function ($q) use ($rpdata) {
                            $q->where('uid', $rpdata->userid);
                        })
                        ->groupBy('uid', 'status')
                        ->get();

                    return response()->json([
                        'status' => 'SUCCESS',
                        'message' => 'Transactions found!',
                        'view' => view('admin.transactions.reports.recharge', [
                            'txnData' => $recharge,
                            'vdetails' => $walletDetails
                        ])->render()
                    ]);

                    break;



                case "5":
                    if (!empty($rpdata->userid)) {
                        $dmt = User::join('dmrtxn', 'dmrtxn.uid', '=', 'users.id')->where('uid', $rpdata->userid)->whereBetween('dmrtxn.date', [$from, $to])->get();
                        $walletDetails = DB::table('dmrtxn')
                            ->select('uid', 'status', DB::raw('SUM(amount) as total_amount'))
                            ->where('uid', $rpdata->userid)
                            ->groupBy('uid', 'status')
                            ->get();
                        return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('admin.transactions.reports.dmt', ['txnData' => $dmt, 'vdetails' => $walletDetails])->render()]);
                    } else {
                        $dmt = User::join('dmrtxn', 'dmrtxn.uid', '=', 'users.id')->whereBetween('dmrtxn.date', [$from, $to])->get();
                        $walletDetails = DB::table('dmrtxn')
                            ->select('uid', 'status', DB::raw('SUM(amount) as total_amount'))
                            ->where('uid', $rpdata->userid)
                            ->groupBy('uid', 'status')
                            ->get();
                        return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('admin.transactions.reports.dmt', ['txnData' => $dmt, 'vdetails' => $walletDetails])->render()]);

                    }
                    break;
                case "6":
                    if (!empty($rpdata->userid)) {
                        $payout = User::join('payouttxn', 'payouttxn.uid', '=', 'users.id')->where('uid', $rpdata->userid)->whereBetween('payouttxn.date', [$from, $to])->get();
                        $walletDetails = DB::table('payouttxn')
                            ->select('uid', 'status', DB::raw('SUM(amount) as total_amount'))
                            ->where('uid', $rpdata->userid)
                            ->groupBy('uid', 'status')
                            ->get();
                        return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('admin.transactions.reports.payout', ['txnData' => $payout, 'vdetails' => $walletDetails])->render()]);
                    } else {
                        $payout = User::join('payouttxn', 'payouttxn.uid', '=', 'users.id')->whereBetween('payouttxn.date', [$from, $to])->get();
                        $walletDetails = DB::table('payouttxn')
                            ->select('uid', 'status', DB::raw('SUM(amount) as total_amount'))
                            ->where('uid', $rpdata->userid)
                            ->groupBy('uid', 'status')
                            ->get();
                        return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('admin.transactions.reports.payout', ['txnData' => $payout, 'vdetails' => $walletDetails])->render()]);

                    }
                    break;
                case "7":
                    if (!empty($rpdata->userid)) {
                        $usertb = DB::table('users')->where('id', $rpdata->userid)->first();
                        $xpayout = User::join('payout_txn_report', 'payout_txn_report.user_id', '=', 'users.username')->where('users.username', $usertb->username)->whereBetween('payout_txn_report.txn_date', [$from, $to])->get();

                        $walletDetails = DB::table('payout_txn_report')
                            ->select('user_id', 'txnStatus', DB::raw('SUM(txnAmount) as total_amount'))
                            ->where('user_id', $usertb->username)
                            ->groupBy('user_id', 'txnStatus')
                            ->get();
                        return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('admin.transactions.reports.xpresspayout', ['txnData' => $xpayout, 'vdetails' => $walletDetails])->render()]);
                    } else {
                        $usertb = DB::table('users')->first();
                        $xpayout = User::join('payout_txn_report', 'payout_txn_report.user_id', '=', 'users.username')->whereBetween('payout_txn_report.txn_date', [$from, $to])->get();

                        $walletDetails = DB::table('payout_txn_report')
                            ->select('user_id', 'txnStatus', DB::raw('SUM(txnAmount) as total_amount'))
                            ->where('user_id', $usertb->username)
                            ->groupBy('user_id', 'txnStatus')
                            ->get();
                        return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('admin.transactions.reports.xpresspayout', ['txnData' => $xpayout, 'vdetails' => $walletDetails])->render()]);

                    }
                    break;
                case "8":
                    if (!empty($rpdata->userid)) {
                        $qtrans = User::join('qtransfertxn', 'qtransfertxn.uid', '=', 'users.id')->where('uid', $rpdata->userid)->whereBetween('qtransfertxn.date', [$from, $to])->get();
                        $walletDetails = DB::table('qtransfertxn')
                            ->select('uid', 'status', DB::raw('SUM(amount) as total_amount'))
                            ->where('uid', $rpdata->userid)
                            ->groupBy('uid', 'status')
                            ->get();
                        return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('admin.transactions.reports.qtransfer', ['txnData' => $qtrans, 'vdetails' => $walletDetails])->render()]);
                    } else {

                        $qtrans = User::join('qtransfertxn', 'qtransfertxn.uid', '=', 'users.id')->whereBetween('qtransfertxn.date', [$from, $to])->get();
                        $walletDetails = DB::table('qtransfertxn')
                            ->select('uid', 'status', DB::raw('SUM(amount) as total_amount'))
                            ->where('uid', $rpdata->userid)
                            ->groupBy('uid', 'status')
                            ->get();
                        return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('admin.transactions.reports.qtransfer', ['txnData' => $qtrans, 'vdetails' => $walletDetails])->render()]);

                    }
                    break;

                case "9":
                    $walletto = User::join('wallet_to_wallet', 'wallet_to_wallet.sender', '=', 'users.id')->where('sender', $rpdata->userid)->whereBetween('wallet_to_wallet.date', [$from, $to])->get();

                    foreach ($walletto as $txn) {
                        $sender = User::select('name', 'phone', 'username')->where('id', $txn->sender)->first();
                        $receiver = User::select('name', 'phone', 'username')->where('id', $txn->receiver)->first();
                        $latestTxns = array(
                            'senderUsername' => $sender->username,
                            'senderName' => $sender->name,
                            'senderPhone' => $sender->phone,
                            'receiverUsername' => $receiver->username,
                            'receiverName' => $receiver->name,
                            'receiverphone' => $receiver->phone,
                            'type' => $txn->type,
                            'amount' => $txn->amount,
                            'date' => $txn->date,
                            'txnid' => $txn->txnid
                        );
                        $txns[] = $latestTxns;
                    }

                    $walletDetails = DB::table('wallet_to_wallet')
                        ->select('sender', 'type', DB::raw('SUM(amount) as total_amount'))
                        ->where('sender', $rpdata->userid)
                        ->groupBy('sender', 'type')
                        ->get();
                    return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('admin.transactions.reports.wallettowallet', ['txnData' => $txns, 'vdetails' => $walletDetails])->render()]);
                    break;

                case "10":
                    if (!empty($rpdata->userid)) {
                        $payout = User::join('wallet_transfer', 'wallet_transfer.uid', '=', 'users.id')
                            ->where('uid', $rpdata->userid)->whereBetween('wallet_transfer.date', [$from, $to])->get();

                        $walletDetails = DB::table('wallet_transfer')->where('uid', $rpdata->userid)->get();

                        return response()->json([
                            'status' => 'SUCCESS',
                            'message' => 'Transactions found!',
                            'view' => view('admin.transactions.reports.wallet_transfer', ['txnData' => $payout, 'vdetails' => $walletDetails])->render()
                        ]);
                    } else {
                        $payout = User::join('wallet_transfer', 'wallet_transfer.uid', '=', 'users.id')
                            ->whereBetween('wallet_transfer.date', [$from, $to])->get();

                        $walletDetails = DB::table('wallet_transfer')->whereBetween('date', [$from, $to])->get();

                        return response()->json([
                            'status' => 'SUCCESS',
                            'message' => 'Transactions found!',
                            'view' => view('admin.transactions.reports.wallet_transfer', ['txnData' => $payout, 'vdetails' => $walletDetails])->render()
                        ]);
                    }
                /*case "11":
                   if (!empty($rpdata->userid)){
                  $MTB = User::join('movetobanktxn','movetobanktxn.uid','=','users.id')->where('uid',$rpdata->userid)->whereBetween('movetobanktxn.date', [$from, $to])->get();
                  $walletDetails = DB::table('movetobanktxn')
                          ->select('uid', 'status', DB::raw('SUM(amount) as total_amount'))
                          ->where('uid', $rpdata->userid)
                          ->groupBy('uid', 'status')
                          ->get();
                   return response()->json(['status'=>'SUCCESS','message'=>'Transactions found!','view'=>view('admin.transactions.reports.mtb',['txnData'=>$MTB,'vdetails'=>$walletDetails])->render()]);
                   }else{
                        $MTB = User::join('movetobanktxn','movetobanktxn.uid','=','users.id')->whereBetween('movetobanktxn.date', [$from, $to])->get();
                  $walletDetails = DB::table('movetobanktxn')
                          ->select('uid', 'status', DB::raw('SUM(amount) as total_amount'))
                          ->where('uid', $rpdata->userid)
                          ->groupBy('uid', 'status')
                          ->get();
                   return response()->json(['status'=>'SUCCESS','message'=>'Transactions found!','view'=>view('admin.transactions.reports.mtb',['txnData'=>$MTB,'vdetails'=>$walletDetails])->render()]);

                   }*/

                case "11":
                    if (!empty($rpdata->userid)) {
                        // Specific User
                        $MTB = User::join('movetobanktxn', 'movetobanktxn.uid', '=', 'users.id')
                            ->where('movetobanktxn.uid', $rpdata->userid)
                            ->whereBetween('movetobanktxn.date', [$from, $to])
                            ->get();

                        $walletDetails = DB::table('movetobanktxn')
                            ->select(
                                'status',
                                DB::raw('SUM(amount) as total_amount'),
                                DB::raw('SUM(charge) as total_charge')
                            )
                            ->where('uid', $rpdata->userid)
                            ->whereBetween('date', [$from, $to])
                            ->groupBy('status')
                            ->get();

                    } else {
                        // All Users
                        $MTB = User::join('movetobanktxn', 'movetobanktxn.uid', '=', 'users.id')
                            ->whereBetween('movetobanktxn.date', [$from, $to])
                            ->get();

                        $walletDetails = DB::table('movetobanktxn')
                            ->select(
                                'status',
                                DB::raw('SUM(amount) as total_amount'),
                                DB::raw('SUM(charge) as total_charge')
                            )
                            ->whereBetween('date', [$from, $to])
                            ->groupBy('status')
                            ->get();
                    }
                    return response()->json([
                        'status' => 'SUCCESS',
                        'message' => 'Transactions found!',
                        'view' => view('admin.transactions.reports.mtb', [
                            'txnData' => $MTB,
                            'vdetails' => $walletDetails
                        ])->render()
                    ]);
                    break;







                case "16":




                    if ($rpdata->userid > 0) {
                        $MTB = User::join('adv_payout_txn_report', 'adv_payout_txn_report.userId', '=', 'users.id')
                            ->where('userId', $rpdata->userid)
                            ->whereBetween('adv_payout_txn_report.txn_date', [$from, $to])
                            ->get();

                        $walletDetails = DB::table('adv_payout_txn_report')
                            ->select(
                                'txnStatus',
                                DB::raw('SUM(txnAmount) as total_amount'),
                                DB::raw('SUM(txncharge) as total_charge')
                            )
                            ->where('userId', $rpdata->userid)
                            ->groupBy('txnStatus') // GROUP BY only txnStatus if you're viewing per user
                            ->get();

                        return response()->json([
                            'status' => 'SUCCESS',
                            'message' => 'Transactions found! use',
                            'userid' => $rpdata->userid,
                            'view' => view('admin.transactions.reports.advmtb', [
                                'txnData' => $MTB,
                                'vdetails' => $walletDetails,

                            ])->render()
                        ]);
                    } else {


                        $MTB = User::join('adv_payout_txn_report', 'adv_payout_txn_report.userId', '=', 'users.id')
                            ->whereBetween('adv_payout_txn_report.txn_date', [$from, $to])
                            ->get();

                        $walletDetails = DB::table('adv_payout_txn_report')
                            ->select(
                                'txnStatus',
                                DB::raw('SUM(txnAmount) as total_amount'),
                                DB::raw('SUM(txncharge) as total_charge')
                            )
                            ->whereBetween('txn_date', [$from, $to])
                            ->groupBy('txnStatus') //   Group by status only
                            ->get();

                        return response()->json([
                            'status' => 'SUCCESS',
                            'message' => 'Transactions found!',
                            'view' => view('admin.transactions.reports.advmtb', [
                                'txnData' => $MTB,
                                'vdetails' => $walletDetails,
                            ])->render()
                        ]);








                    }
                    break;





                case "17":




                    if ($rpdata->userid > 0) {
                        $MTB = User::join('adv_credit_card_txn_report', 'adv_credit_card_txn_report.userId', '=', 'users.id')
                            ->where('userId', $rpdata->userid)
                            ->whereBetween('adv_credit_card_txn_report.txn_date', [$from, $to])
                            ->get();

                        $walletDetails = DB::table('adv_credit_card_txn_report')
                            ->select(
                                'txnStatus',
                                DB::raw('SUM(txnAmount) as total_amount'),
                                DB::raw('SUM(txncharge) as total_charge')
                            )
                            ->where('userId', $rpdata->userid)
                            ->groupBy('txnStatus') // GROUP BY only txnStatus if you're viewing per user
                            ->get();

                        return response()->json([
                            'status' => 'SUCCESS',
                            'message' => 'Transactions found! use',
                            'userid' => $rpdata->userid,
                            'view' => view('admin.transactions.reports.creditcard', [
                                'txnData' => $MTB,
                                'vdetails' => $walletDetails,

                            ])->render()
                        ]);
                    } else {


                        $MTB = User::join('adv_credit_card_txn_report', 'adv_credit_card_txn_report.userId', '=', 'users.id')
                            ->whereBetween('adv_credit_card_txn_report.txn_date', [$from, $to])
                            ->get();

                        $walletDetails = DB::table('adv_credit_card_txn_report')
                            ->select(
                                'txnStatus',
                                DB::raw('SUM(txnAmount) as total_amount'),
                                DB::raw('SUM(txncharge) as total_charge')
                            )
                            ->whereBetween('txn_date', [$from, $to])
                            ->groupBy('txnStatus') //   Group by status only
                            ->get();

                        return response()->json([
                            'status' => 'SUCCESS',
                            'message' => 'Transactions found!',
                            'view' => view('admin.transactions.reports.creditcard', [
                                'txnData' => $MTB,
                                'vdetails' => $walletDetails,
                            ])->render()
                        ]);








                    }
                    break;











                case "12":
                    if (!empty($rpdata->userid)) {
                        // Specific User
                        $MTB = User::join('wallet_Refill_runpaisa', 'wallet_Refill_runpaisa.uid', '=', 'users.id')
                            ->where('wallet_Refill_runpaisa.uid', $rpdata->userid)
                            ->whereBetween('wallet_Refill_runpaisa.created_at', [$from, $to])
                            ->where('wallet_Refill_runpaisa.status', '!=', 'initiate')
                            ->get();

                        $walletDetails = DB::table('wallet_Refill_runpaisa')
                            ->select(
                                'status',
                                DB::raw('SUM(TXN_AMOUNT) as total_amount'),
                                DB::raw('SUM(chargeAmount) as total_charge')
                            )
                            ->where('uid', $rpdata->userid)
                            ->where('status', '!=', 'initiate')
                            ->whereBetween('created_at', [$from, $to])
                            ->groupBy('status')
                            ->get();

                    } else {
                        // All Users
                        $MTB = User::join('wallet_Refill_runpaisa', 'wallet_Refill_runpaisa.uid', '=', 'users.id')
                            ->whereBetween('wallet_Refill_runpaisa.created_at', [$from, $to])
                            ->where('wallet_Refill_runpaisa.status', '!=', 'initiate')
                            ->get();

                        $walletDetails = DB::table('wallet_Refill_runpaisa')
                            ->select(
                                'status',
                                DB::raw('SUM(TXN_AMOUNT) as total_amount'),
                                DB::raw('SUM(chargeAmount) as total_charge')
                            )
                            ->where('status', '!=', 'initiate')
                            ->whereBetween('created_at', [$from, $to])
                            ->groupBy('status')
                            ->get();
                    }

                    return response()->json([
                        'status' => 'SUCCESS',
                        'message' => 'Transactions found!',
                        'view' => view('admin.transactions.reports.wallet_Refill', [
                            'txnData' => $MTB,
                            'vdetails' => $walletDetails
                        ])->render()
                    ]);

                    break;



                case "13":
                    if (!empty($rpdata->userid)) {
                        $MTB = User::join('ppi_wallet_load', 'ppi_wallet_load.user_id', '=', 'users.id')
                            ->leftJoin('ppi_wallet_transactions', 'ppi_wallet_transactions.txn_wallet_refid', '=', 'ppi_wallet_load.refid')
                            ->where('ppi_wallet_load.user_id', $rpdata->userid)
                            ->whereBetween('ppi_wallet_load.created_at', [$from, $to])
                            ->select(
                                'users.*',
                                'ppi_wallet_load.*',
                                'ppi_wallet_transactions.updated_at',
                                'ppi_wallet_transactions.bene_bankname',
                                'ppi_wallet_transactions.bene_name',
                                'ppi_wallet_transactions.bene_accno',
                                'ppi_wallet_transactions.utr',
                                'ppi_wallet_transactions.txn_status as ppi_txn_status',
                                'ppi_wallet_transactions.txn_wallet_refid'
                            )
                            ->get();

                        $walletDetails = DB::table('ppi_wallet_load')
                            ->join('ppi_wallet_transactions', 'ppi_wallet_transactions.txn_wallet_refid', '=', 'ppi_wallet_load.refid')
                            ->select(
                                'ppi_wallet_load.user_id',
                                'ppi_wallet_transactions.txn_status',
                                DB::raw('SUM(ppi_wallet_load.amount) as total_amount'),
                                DB::raw('SUM(ppi_wallet_load.charges) as total_charge')
                            )
                            ->where('ppi_wallet_load.user_id', $rpdata->userid)
                            ->whereBetween('ppi_wallet_load.created_at', [$from, $to])
                            ->groupBy('ppi_wallet_load.user_id', 'ppi_wallet_transactions.txn_status')
                            ->get();

                    } else {
                        $MTB = User::join('ppi_wallet_load', 'ppi_wallet_load.user_id', '=', 'users.id')
                            ->leftJoin('ppi_wallet_transactions', 'ppi_wallet_transactions.txn_wallet_refid', '=', 'ppi_wallet_load.refid')
                            ->whereBetween('ppi_wallet_load.created_at', [$from, $to])
                            ->select(
                                'users.*',
                                'ppi_wallet_load.*',
                                'ppi_wallet_transactions.updated_at',
                                'ppi_wallet_transactions.bene_bankname',
                                'ppi_wallet_transactions.bene_name',
                                'ppi_wallet_transactions.bene_accno',
                                'ppi_wallet_transactions.utr',
                                'ppi_wallet_transactions.txn_status as ppi_txn_status',
                                'ppi_wallet_transactions.txn_wallet_refid'
                            )
                            ->get();

                        $walletDetails = DB::table('ppi_wallet_load')
                            ->join('ppi_wallet_transactions', 'ppi_wallet_transactions.txn_wallet_refid', '=', 'ppi_wallet_load.refid')
                            ->select(
                                'ppi_wallet_load.user_id',
                                'ppi_wallet_transactions.txn_status',
                                DB::raw('SUM(ppi_wallet_load.amount) as total_amount'),
                                DB::raw('SUM(ppi_wallet_load.charges) as total_charge')
                            )
                            ->whereBetween('ppi_wallet_load.created_at', [$from, $to])
                            ->groupBy('ppi_wallet_load.user_id', 'ppi_wallet_transactions.txn_status')
                            ->get();
                    }

                    return response()->json([
                        'status' => 'SUCCESS',
                        'message' => 'Transactions found!',
                        'view' => view('admin.transactions.reports.ppiwallet', [
                            'txnData' => $MTB,
                            'vdetails' => $walletDetails
                        ])->render()
                    ]);
                    break;

                case "14":
                    if (!empty($rpdata->userid)) {
                        $mtbData = DB::table('mtb_acc_v')
                            ->join('users', 'mtb_acc_v.uid', '=', 'users.id')
                            ->select('mtb_acc_v.*', 'users.username')
                            ->where('uid', $rpdata->userid)
                            ->whereBetween('mtb_acc_v.date', [$from, $to])
                            ->get();

                        $totalCharge = DB::table('mtb_acc_v')
                            ->where('uid', $rpdata->userid)
                            ->whereBetween('date', [$from, $to])
                            ->sum('charge');
                    } else {
                        $mtbData = DB::table('mtb_acc_v')
                            ->join('users', 'mtb_acc_v.uid', '=', 'users.id')
                            ->select('mtb_acc_v.*', 'users.username')
                            ->whereBetween('mtb_acc_v.date', [$from, $to])
                            ->get();

                        $totalCharge = DB::table('mtb_acc_v')
                            ->whereBetween('date', [$from, $to])
                            ->sum('charge');
                    }

                    // Matched transactions from wallet and PPI
                    $joinedAmounts = DB::table('ppi_bene_verify as p')
                        ->join('wallet as w', 'p.refid', '=', 'w.txnid')
                        ->join('users as u', 'w.uid', '=', 'u.id')
                        ->whereBetween('w.date', [$from, $to])
                        ->select(
                            'p.refid',
                            'p.amount as pvamount',
                            'p.benename',
                            'p.bankname',
                            'p.account',
                            'p.utr',
                            'w.amount as wallet_amount',
                            'w.type',
                            'w.date',
                            'w.uid',
                            'u.username',
                            'u.name'
                        )
                        ->get();

                    // Totals from individual tables
                    $totalWalletAmount = DB::table('wallet')
                        ->whereBetween('date', [$from, $to])
                        ->sum('amount');

                    $totalPpiAmount = DB::table('ppi_bene_verify')
                        ->whereBetween('created_at', [$from, $to])
                        ->sum('amount');

                    $chargeDetails = collect([
                        (object) [
                            'total_charge' => $totalCharge,
                            'total_wallet_amount' => $totalWalletAmount,
                            'total_ppi_amount' => $totalPpiAmount,
                            'joined_data' => $joinedAmounts
                        ]
                    ]);

                    return response()->json([
                        'status' => 'SUCCESS',
                        'message' => 'Transactions found!',
                        'view' => view('admin.transactions.reports.accountVerify', [
                            'txnData' => $mtbData,
                            'vdetails' => $chargeDetails
                        ])->render()
                    ]);


                    break;
                
case "15":
    if (!empty($rpdata->userid)) {

        // Specific user transactions
        $MTB = User::join('wallet', 'wallet.uid', '=', 'users.id')
            ->where('users.id', $rpdata->userid)
            ->whereBetween('wallet.date', [$from, $to])
            ->whereIn('wallet.type', [
                'RECHARGE-COMMISSION',
                'RECHARGE-COMMISSION-R',
                'ppi-Commission',
                'pg-Commission',
                'Adv-express-Commission'
            ])
            ->select('users.username', 'users.name', 'wallet.*')
            ->get();

        // Specific user commission summary
        $walletDetails = DB::table('wallet')
            ->join('users', 'wallet.uid', '=', 'users.id')
            ->select(
                'wallet.uid',
                'users.username',
                'users.name',
                'wallet.type',
                DB::raw('SUM(wallet.amount) as total_amount')
            )
            ->where('wallet.uid', $rpdata->userid)
            ->whereBetween('wallet.date', [$from, $to])
            ->whereIn('wallet.type', [
                'RECHARGE-COMMISSION-R',
                'ppi-Commission',
                'pg-Commission',
                'Adv-express-Commission'
            ])
            ->groupBy(
                'wallet.uid',
                'users.username',
                'users.name',
                'wallet.type'
            )
            ->get();

    } else {

        // All users transactions
        $MTB = User::join('wallet', 'wallet.uid', '=', 'users.id')
            ->whereBetween('wallet.date', [$from, $to])
            ->whereIn('wallet.type', [
                'RECHARGE-COMMISSION-R',
                'ppi-Commission',
                'pg-Commission',
                'Adv-express-Commission'
            ])
            ->select('users.username', 'users.name', 'wallet.*')
            ->get();

        // All users commission summary
        $walletDetails = DB::table('wallet')
            ->select(
                'wallet.type',
                DB::raw('SUM(wallet.amount) as total_amount')
            )
            ->whereBetween('wallet.date', [$from, $to])
            ->whereIn('wallet.type', [
                'RECHARGE-COMMISSION-R',
                'ppi-Commission',
                'pg-Commission',
                'Adv-express-Commission'
            ])
            ->groupBy('wallet.type')
            ->get();
    }

    return response()->json([
        'status' => 'SUCCESS',
        'message' => 'Transactions found!',
        'view' => view('admin.transactions.reports.AllCommission', [
            'txnData' => $MTB,
            'vdetails' => $walletDetails,
            'isUserAll' => empty($rpdata->userid),
        ])->render()
    ]);

    break;





                default:
                    break;
            }

        }

    }
    public function adminFetchtransaction($type)
    {
        $blockedUsers = ['wallet', 'wallet-credit', 'wallet-debit', 'aeps', 'bbps', 'recharge', 'dmt', 'payout', 'qtransfer', 'uti', 'wallet-to-wallet', 'payoutcall', 'xpresspayout'];
        if (!in_array($type, $blockedUsers)) {
            return view('errors.admin404');
        }
        $data = $this->common();
        $data['tname'] = $type . ' Transaction History';
        $data['type'] = $type;
        return view('admin.transactions.transaction', $data);
    }
    public function rechargeReport()
    {
        $data = $this->common();

        $data['tname'] = "Recharge Transaction History";


        $data['transactions'] = DB::table('rechargetxn')
            ->leftJoin('users', 'rechargetxn.uid', '=', 'users.id')
            ->select(
                'rechargetxn.*',
                'users.name',
                'users.username',
                DB::raw("'Recharge' as service")
            )
            ->orderBy('rechargetxn.id', 'desc')
            ->get();


        return view('admin.recharge-report', $data);
    }
    public function bbpsReport()
    {
        $data = $this->common();

        $data['tname'] = "BBPS Transaction History";

        $data['transactions'] = DB::table('bbpstxn')
            ->leftJoin('users', 'bbpstxn.uid', '=', 'users.id')
            ->select(
                'bbpstxn.*',
                'users.name',
                'users.username',
                'bbpstxn.boperator as operator',
                DB::raw('canumber as mobile'),
                // DB::raw('displayName as operator'),
                DB::raw("'BBPS' as service")
            )
            ->orderBy('bbpstxn.id', 'desc')
            ->get();

        return view('admin.recharge-report', $data);
    }


    public function refundtxn($type)
    {
        $blockedUsers = ['refund', 'wallet-credit', 'wallet-debit', 'aeps', 'bbps', 'recharge', 'dmt', 'payout', 'qtransfer', 'uti', 'wallet-to-wallet', 'payoutcall', 'xpresspayout', 'M-T-B', 'kyc-Wallet'];
        if (!in_array($type, $blockedUsers)) {
            return view('errors.admin404');
        }
        $data = $this->common();
        $data['tname'] = $type . ' Transaction History';
        $data['type'] = $type;

        return view('admin.transactions.refund', $data);


    }


    public function getDataReund(Request $res)
    {

        $from = date('Y-m-d H:i:s', strtotime(Carbon::parse($res->from)->startOfDay()));
        $to = date('Y-m-d H:i:s', strtotime(Carbon::parse($res->to)->endOfDay()));
        $res->ser;

        switch ($res->ser) {
            case 1:
                $txnData = DB::table('payout_txn_report')->whereIn('txnStatus', ['PENDING', 'FAILED'])->whereBetween('txn_date', [$from, $to])->get();
                return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('admin.transactions.refundtxn', ['txnData' => $txnData])->render()]);
                break;
            case 2:
                $txnData = DB::table('rechargetxn')->join('rechargeop', 'rechargetxn.operator', '=', 'rechargeop.id')
                    ->whereIn('rechargetxn.status', ['PENDING', 'FAILED'])->whereBetween('rechargetxn.date', [$from, $to])->select('rechargetxn.*', 'rechargeop.name as operator_name')->get();

                return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('admin.transactions.refundrecharge', ['txnData' => $txnData])->render()]);

            case 3:
                $txnData = DB::table('dmrtxn')->whereIn('status', ['PENDING', 'FAILED'])->whereBetween('date', [$from, $to])->get();
                return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('admin.transactions.refunddmt', ['txnData' => $txnData])->render()]);
                break;

            case 4:
                $txnData = DB::table('payouttxn')->whereIn('status', ['PENDING', 'FAILED'])->whereBetween('date', [$from, $to])->get();

                return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('admin.transactions.refundpayout', ['txnData' => $txnData])->render()]);
                break;
            case 4:
                $txnData = DB::table('payouttxn')->whereIn('status', ['PENDING', 'FAILED'])->whereBetween('date', [$from, $to])->get();
                return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('admin.transactions.refundpayout', ['txnData' => $txnData])->render()]);
                break;
            case 5:
                $txnData = DB::table('movetobanktxn')->join('users', 'movetobanktxn.uid', '=', 'users.id')
                    ->whereIn('movetobanktxn.status', ['PENDING', 'FAIL'])
                    ->whereBetween('movetobanktxn.date', [$from, $to])
                    ->select('movetobanktxn.*', 'users.username')->get();

                return response()->json([
                    'status' => 'SUCCESS',
                    'message' => 'Transactions found!',
                    'view' => view('admin.transactions.refundmtb', ['txnData' => $txnData])->render()
                ]);
                break;
            case 7:
                $txnData = DB::table('adv_payout_txn_report')->join('users', 'adv_payout_txn_report.userId', '=', 'users.id')
                    ->whereIn('adv_payout_txn_report.txnStatus', ['PENDING', 'FAIL'])
                    ->whereBetween('adv_payout_txn_report.txn_date', [$from, $to])
                    ->select('adv_payout_txn_report.*', 'users.username')->get();

                return response()->json([
                    'status' => 'SUCCESS',
                    'message' => 'Transactions found!',
                    'view' => view('admin.transactions.refundadvmtb', ['txnData' => $txnData])->render()
                ]);
                break;






            case 6:
                $txnData = DB::table('kycmovetobanktxn')->join('users', 'kycmovetobanktxn.uid', '=', 'users.id')
                    ->whereIn('kycmovetobanktxn.status', ['PENDING', 'FAIL'])
                    ->whereBetween('kycmovetobanktxn.date', [$from, $to])
                    ->select('kycmovetobanktxn.*', 'users.username')->get();

                return response()->json([
                    'status' => 'SUCCESS',
                    'message' => 'Transactions found!',
                    'view' => view('admin.transactions.refundmtb', ['txnData' => $txnData])->render()
                ]);
                break;


        }



    }



    public function refundtxnAmount(Request $res)
    {
        switch ($res->tb) {
            case 1:

                $result = DB::table('payout_txn_report')
                    ->join('wallet', 'payout_txn_report.orderRefNo', '=', 'wallet.txnid')
                    ->select(
                        'payout_txn_report.orderRefNo',
                        DB::raw('SUM(wallet.amount) as total_wallet_amount')
                    )
                    ->where('payout_txn_report.orderRefNo', $res->refid)
                    ->groupBy('payout_txn_report.orderRefNo')
                    ->get();


                $refdata = DB::table('payout_txn_report')->where('orderRefNo', $res->refid)->first();
                $userData = DB::table('users')->where('username', $refdata->user_id)->first();

                if ($userData) {

                    $rfdwallet = $result[0]->total_wallet_amount;
                    $refundwallet = $rfdwallet + $userData->wallet;
                    DB::table('users')
                        ->where('username', $refdata->user_id)
                        ->update(['wallet' => $refundwallet]);

                    DB::table('payout_txn_report')
                        ->where('orderRefNo', $res->refid)
                        ->update(['txnStatus' => "REFUNDED"]);

                    DB::table('wallet')
                        ->where('txnid', $res->refid)
                        ->update(['txntype' => 'REFUNDED']);

                    return response()->json([
                        'status' => 'SUCCESS',
                        'message' => 'Amount Refunded Successfully in the User Wallet.'
                    ]);
                } else {
                    return response()->json([
                        'status' => 'ERROR',
                        'message' => 'User not found.'
                    ]);
                }

                break;
            case 2:

                $result = DB::table('rechargetxn')
                    ->join('wallet', 'rechargetxn.txnid', '=', 'wallet.txnid')
                    ->select(
                        'rechargetxn.txnid',
                        'rechargetxn.uid', // Include txnid in the selection
                        DB::raw('SUM(wallet.amount) as total_wallet_amount') // Aggregate wallet.amount
                    )
                    ->where('rechargetxn.txnid', $res->refid) // Filter by the provided transaction ID
                    ->whereIn('rechargetxn.status', ['PENDING', 'FAILED'])
                    ->groupBy('rechargetxn.txnid', 'rechargetxn.uid') // Group by txnid
                    ->get();

                $refdata = DB::table('rechargetxn')->where('txnid', $res->refid)->first();
                $userData = DB::table('users')->where('id', $result[0]->uid)->first();

                if ($userData) {

                    $rfdwallet = $result[0]->total_wallet_amount;
                    $refundwallet = $rfdwallet + $userData->wallet;
                    // Update the wallet column with the refund amount
                    DB::table('users')
                        ->where('id', $refdata->id)
                        ->update(['wallet' => $refundwallet]);

                    DB::table('rechargetxn')
                        ->where('txnid', $res->refid)
                        ->update(['status' => "REFUNDED"]);

                    DB::table('wallet')
                        ->where('txnid', $res->refid)
                        ->update(['txntype' => 'REFUNDED']);

                    return response()->json([
                        'status' => 'SUCCESS',
                        'message' => 'Amount Refunded Successfully in the User Wallet.'
                    ]);
                } else {
                    return response()->json([
                        'status' => 'ERROR',
                        'message' => 'User not found.'
                    ]);
                }


                break;
            case 3:

                $result = DB::table('dmrtxn')
                    ->join('wallet', 'dmrtxn.txnid', '=', 'wallet.txnid')
                    ->select(
                        'dmrtxn.txnid',
                        'dmrtxn.uid', // Include txnid in the selection
                        DB::raw('SUM(wallet.amount) as total_wallet_amount') // Aggregate wallet.amount
                    )
                    ->where('dmrtxn.txnid', $res->refid) // Filter by the provided transaction ID
                    ->whereIn('dmrtxn.status', ['PENDING', 'FAILED'])
                    ->groupBy('dmrtxn.txnid', 'dmrtxn.uid') // Group by txnid
                    ->get();

                $refdata = DB::table('dmrtxn')->where('txnid', $res->refid)->first();
                $userData = DB::table('users')->where('id', $result[0]->uid)->first();

                if ($userData) {

                    $rfdwallet = $result[0]->total_wallet_amount;
                    $refundwallet = $rfdwallet + $userData->wallet;
                    // Update the wallet column with the refund amount
                    DB::table('users')
                        ->where('id', $refdata->id)
                        ->update(['wallet' => $refundwallet]);

                    DB::table('dmrtxn')
                        ->where('txnid', $res->refid)
                        ->update(['status' => "REFUNDED"]);

                    DB::table('wallet')
                        ->where('txnid', $res->refid)
                        ->update(['txntype' => 'REFUNDED']);

                    return response()->json([
                        'status' => 'SUCCESS',
                        'message' => 'Amount Refunded Successfully in the User Wallet.'
                    ]);
                } else {
                    return response()->json([
                        'status' => 'ERROR',
                        'message' => 'User not found.'
                    ]);
                }


                break;

            case 4:
                $result = DB::table('payouttxn')
                    ->join('wallet', 'payouttxn.txnid', '=', 'wallet.txnid')
                    ->select(
                        'payouttxn.txnid',
                        'payouttxn.uid', // Include txnid in the selection
                        DB::raw('SUM(wallet.amount) as total_wallet_amount') // Aggregate wallet.amount
                    )
                    ->where('payouttxn.txnid', $res->refid) // Filter by the provided transaction ID
                    ->whereIn('payouttxn.status', ['PENDING', 'FAILED'])
                    ->groupBy('payouttxn.txnid', 'payouttxn.uid') // Group by txnid
                    ->get();

                $refdata = DB::table('payouttxn')->where('txnid', $res->refid)->first();
                $userData = DB::table('users')->where('id', $result[0]->uid)->first();

                if ($userData) {

                    $rfdwallet = $result[0]->total_wallet_amount;
                    $refundwallet = $rfdwallet + $userData->wallet;
                    // Update the wallet column with the refund amount
                    DB::table('users')
                        ->where('id', $refdata->id)
                        ->update(['wallet' => $refundwallet]);

                    DB::table('payouttxn')
                        ->where('txnid', $res->refid)
                        ->update(['status' => "REFUNDED"]);

                    DB::table('wallet')
                        ->where('txnid', $res->refid)
                        ->update(['txntype' => 'REFUNDED']);

                    return response()->json([
                        'status' => 'SUCCESS',
                        'message' => 'Amount Refunded Successfully in the User Wallet.'
                    ]);
                } else {
                    return response()->json([
                        'status' => 'ERROR',
                        'message' => 'User not found.'
                    ]);
                }
                break;

            case 5:
                $result = DB::table('movetobanktxn')
                    ->where('movetobanktxn.txnid', $res->refid)
                    ->whereIn('movetobanktxn.status', ['PENDING', 'FAIL'])
                    ->first();

                if (!empty($result)) {

                    $userData = DB::table('users')->where('id', $result->uid)->first();

                    if ($userData) {
                        $rfdwallet = $result->amount + $result->charge;
                        $refundwallet = $rfdwallet + $userData->wallet;

                        $refundwallet1 = $result->amount + $userData->pgWallet;

                        DB::table('users')
                            ->where('id', $userData->id)
                            ->update([
                                'pgWallet' => $refundwallet1,
                            ]);

                        DB::table('movetobanktxn')
                            ->where('txnid', $res->refid)
                            ->update(['status' => "REFUNDED"]);

                        $this->creditEntry($userData->id, 'MTB Refunded', $res->refid, $rfdwallet);

                        return response()->json([
                            'status' => 'SUCCESS',
                            'message' => 'Amount Refunded Successfully in the User Wallet.'
                        ]);
                    } else {
                        return response()->json([
                            'status' => 'ERROR',
                            'message' => 'User not found.'
                        ]);
                    }
                }



            case 7:
                $result = DB::table('adv_payout_txn_report')
                    ->where('adv_payout_txn_report.orderRefNo', $res->refid)
                    ->whereIn('adv_payout_txn_report.txnStatus', ['PENDING', 'FAIL'])
                    ->first();

                if (!empty($result)) {

                    $userData = DB::table('users')->where('id', $result->userId)->first();

                    if ($userData) {
                        $rfdwallet = $result->txnAmount + $result->txncharge;
                        $refundwallet = $rfdwallet + $userData->wallet;

                        $refundwallet1 = $result->txnAmount + $userData->pgWallet;

                        DB::table('users')
                            ->where('id', $userData->id)
                            ->update([
                                'pgWallet' => $refundwallet1,
                            ]);

                        DB::table('adv_payout_txn_report')
                            ->where('orderRefNo', $res->refid)
                            ->update(['txnStatus' => "REFUNDED"]);

                        $this->creditEntry($userData->id, 'Adv Express Transfer Refunded', $res->refid, $rfdwallet);

                        return response()->json([
                            'status' => 'SUCCESS',
                            'message' => 'Amount Refunded Successfully in the User Wallet.'
                        ]);
                    } else {
                        return response()->json([
                            'status' => 'ERROR',
                            'message' => 'User not found.'
                        ]);
                    }
                }





            case 6:
                $result = DB::table('kycmovetobanktxn')
                    ->where('kycmovetobanktxn.txnid', $res->refid)
                    ->whereIn('kycmovetobanktxn.status', ['PENDING', 'FAIL'])
                    ->first();

                if (!empty($result)) {

                    $userData = DB::table('users')->where('id', $result->uid)->first();

                    if ($userData) {
                        $rfdwallet = $result->amount + $result->charge;
                        $refundwallet = $rfdwallet + $userData->wallet;

                        $refundwallet1 = $result->amount + $userData->pgWallet;

                        DB::table('users')
                            ->where('id', $userData->id)
                            ->update([
                                'pgWallet' => $refundwallet1,
                            ]);

                        DB::table('kycmovetobanktxn')
                            ->where('txnid', $res->refid)
                            ->update(['status' => "REFUNDED"]);

                        $this->creditEntry($userData->id, 'Kyc- Wallet Refunded', $res->refid, $rfdwallet);

                        return response()->json([
                            'status' => 'SUCCESS',
                            'message' => 'Amount Refunded Successfully in the User Wallet.'
                        ]);
                    } else {
                        return response()->json([
                            'status' => 'ERROR',
                            'message' => 'User not found.'
                        ]);
                    }
                }

        }



    }















    public function adminGettransaction(Request $res, $type)
    {
        $blockedUsers = ['wallet', 'wallet-credit', 'wallet-debit', 'aeps', 'bbps', 'recharge', 'dmt', 'payout', 'qtransfer', 'uti', 'wallet-to-wallet', 'payoutcall', 'xpresspayout'];
        if (!in_array($type, $blockedUsers)) {
            return view('errors.admin404');
        }

        $from = date('Y-m-d H:i:s', strtotime(Carbon::parse($res->from)->startOfDay()));
        $to = date('Y-m-d H:i:s', strtotime(Carbon::parse($res->to)->endOfDay()));



        $amountTo = $res->amountTo;
        $amountFrom = $res->amountFrom;
        $orderType = $res->orderType;
        $txnType = $res->txnType;
        if ($orderType == 1)
            $orderType = 'desc';
        else
            $orderType = 'asc';
        switch ($type) {
            case 'aeps':
                $txnD = User::join('iaepstxn', 'iaepstxn.uid', '=', 'users.id')->leftJoin('banks', 'banks.id', '=', 'iaepstxn.bank')->whereBetween('iaepstxn.date', [$from, $to])->orderBy('iaepstxn.id', $orderType);
                if ($txnType != '1') {
                    $txnD->where('iaepstxn.status', $txnType);
                }
                $txnData = $txnD->select('iaepstxn.*', 'users.username', 'banks.name as bank_name')->get();
                if ($txnData->count() == 0)
                    return response()->json(['status' => 'SUCCESS', 'message' => 'No Transaction found!!', 'view' => ""]);
                foreach ($txnData as $tData) {
                    if ($tData->type == 'CW' || $tData->type == 'AP')
                        $tData->amount = $tData->txnamount;
                }
                return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('admin.transactions.aeps', ['txnData' => $txnData])->render()]);
                break;
            case 'dmt':
                $txnD = User::join('dmrtxn', 'dmrtxn.uid', '=', 'users.id')->whereBetween('dmrtxn.date', [$from, $to])->orderBy('dmrtxn.id', $orderType);
                if ($txnType != '1') {
                    $txnD->where('dmrtxn.status', $txnType);
                }
                $txnData = $txnD->select('dmrtxn.*', 'users.username')->get();
                if ($txnData->count() == 0)
                    return response()->json(['status' => 'SUCCESS', 'message' => 'No Transaction found!!', 'view' => ""]);
                return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('admin.transactions.dmt', ['txnData' => $txnData])->render()]);
                break;
            case 'qtransfer':
                $txnD = User::join('qtransfertxn', 'qtransfertxn.uid', '=', 'users.id')->whereBetween('qtransfertxn.date', [$from, $to])->orderBy('qtransfertxn.id', $orderType);
                if ($txnType != '1') {
                    $txnD->where('qtransfertxn.status', $txnType);
                }
                $txnData = $txnD->select('qtransfertxn.*', 'users.username')->get();
                if ($txnData->count() == 0)
                    return response()->json(['status' => 'SUCCESS', 'message' => 'No Transaction found!!', 'view' => ""]);
                return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('admin.transactions.qtransfer', ['txnData' => $txnData])->render()]);
                break;

            case 'xpresspayout':
                $txnD = User::join('payout_txn_report', 'payout_txn_report.user_id', '=', 'users.username')->whereBetween('payout_txn_report.txn_date', [$from, $to])->orderBy('payout_txn_report.id', $orderType);


                if ($txnType != '1') {
                    $txnD->where('payout_txn_report.status', $txnType);
                }
                $txnData = $txnD->select('payout_txn_report.*', 'users.username')->get();


                if ($txnData->count() == 0)
                    return response()->json(['status' => 'SUCCESS', 'message' => 'No Transaction found!!', 'view' => ""]);
                return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('admin.transactions.xpresspayout', ['txnData' => $txnData])->render()]);
                break;

            case 'payout':
                $txnD = User::join('payouttxn', 'payouttxn.uid', '=', 'users.id')->whereBetween('payouttxn.date', [$from, $to])->orderBy('payouttxn.id', $orderType);
                if ($txnType != '1') {
                    $txnD->where('payouttxn.status', $txnType);
                }
                $txnData = $txnD->select('payouttxn.*', 'users.username')->get();

                if ($txnData->count() == 0)
                    return response()->json(['status' => 'SUCCESS', 'message' => 'No Transaction found!!', 'view' => ""]);
                return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('admin.transactions.payout', ['txnData' => $txnData])->render()]);
                break;
            case 'payoutcall':
                $txnData = User::join('payouttxn', 'payouttxn.uid', '=', 'users.id')->where('payouttxn.status', 'PENDING')->whereBetween('payouttxn.date', [$from, $to])->orderBy('payouttxn.id', $orderType)->select('payouttxn.*', 'users.username')->get();
                if ($txnData->count() == 0)
                    return response()->json(['status' => 'SUCCESS', 'message' => 'No Transaction found!!', 'view' => ""]);
                return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('admin.transactions.payoutcall', ['txnData' => $txnData])->render()]);
                break;
            case 'recharge':
                $txnD = User::join('rechargetxn', 'rechargetxn.uid', '=', 'users.id')->leftJoin('rechargeop', 'rechargeop.id', '=', 'rechargetxn.operator')->whereBetween('rechargetxn.date', [$from, $to])->orderBy('rechargetxn.id', $orderType);

                if ($txnType != '1') {
                    $txnD->where('rechargetxn.status', $txnType);
                }
                $txnData = $txnD->select('rechargetxn.*', 'users.username', 'rechargeop.name as operator_name')->get();
                if ($txnData->count() == 0)
                    return response()->json(['status' => 'SUCCESS', 'message' => 'No Transaction found!!', 'view' => ""]);
                return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('admin.transactions.recharge', ['txnData' => $txnData])->render()]);
                break;
            case 'bbps':
                $txnD = User::join('bbpstxn', 'bbpstxn.uid', '=', 'users.id')->leftJoin('bbpsnewop', 'bbpstxn.boperator', '=', 'bbpsnewop.id')->whereBetween('bbpstxn.date', [$from, $to])->orderBy('bbpstxn.id', $orderType);
                if ($txnType != '1') {
                    $txnD->where('bbpstxn.status', $txnType);
                }
                $txnData = $txnD->select('bbpstxn.*', 'users.username', 'bbpsnewop.name as operator_name')->get();
                if ($txnData->count() == 0)
                    return response()->json(['status' => 'SUCCESS', 'message' => 'No Transaction found!!', 'view' => ""]);
                return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('admin.transactions.bbps', ['txnData' => $txnData])->render()]);
                break;
            case 'uti':
                $txnD = User::join('pancoupontxn', 'pancoupontxn.uid', '=', 'users.id')->whereBetween('pancoupontxn.date', [$from, $to])->orderBy('pancoupontxn.id', $orderType);
                if ($txnType != '1') {
                    $txnD->where('pancoupontxn.status', $txnType);
                }
                $txnData = $txnD->select('pancoupontxn.*', 'users.username')->get();
                if ($txnData->count() == 0)
                    return response()->json(['status' => 'SUCCESS', 'message' => 'No Transaction found!!', 'view' => ""]);
                return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('admin.transactions.uti', ['txnData' => $txnData])->render()]);
                break;
            case 'wallet':
                $txnD = User::join('wallet', 'wallet.uid', '=', 'users.id')->whereBetween('wallet.date', [$from, $to])->orderBy('wallet.id', $orderType);
                if ($txnType != '1') {
                    $txnD->where('wallet.txntype', $txnType);
                }
                $txnData = $txnD->select('wallet.*', 'users.username')->get();
                if ($txnData->count() == 0)
                    return response()->json(['status' => 'SUCCESS', 'message' => 'No Transaction found!!', 'view' => ""]);
                return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('admin.transactions.wallet', ['txnData' => $txnData])->render()]);
                break;



            case 'wallet-debit':
                $txnD = User::join('wallet', 'wallet.uid', '=', 'users.id')->where('wallet.type', 'WALLET-DEBIT')->whereBetween('wallet.date', [$from, $to])->orderBy('wallet.id', $orderType);

                // if($txnType != '1')
                // {
                //     $txnD->where('wallet.txntype', $txnType);
                // }
                $txnData = $txnD->select('wallet.*', 'users.username')->get();
                if ($txnData->count() == 0)
                    return response()->json(['status' => 'SUCCESS', 'message' => 'No Transaction found!!', 'view' => ""]);
                return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('admin.transactions.wallet', ['txnData' => $txnData])->render()]);
                break;



            case 'wallet-credit':
                $txnD = User::join('wallet', 'wallet.uid', '=', 'users.id')->where('wallet.type', 'WALLET-CREDIT')->whereBetween('wallet.date', [$from, $to])->orderBy('wallet.id', $orderType);
                // if($txnType != '1')
                // {
                //     $txnD->where('wallet.txntype', $txnType);
                // }
                $txnData = $txnD->select('wallet.*', 'users.username')->get();
                if ($txnData->count() == 0)
                    return response()->json(['status' => 'SUCCESS', 'message' => 'No Transaction found!!', 'view' => ""]);
                return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('admin.transactions.wallet', ['txnData' => $txnData])->render()]);
                break;






            case 'wallet-to-wallet':
                $txnD = DB::table('wallet_to_wallet')->whereBetween('date', [$from, $to])->orderBy('id', $orderType);
                if ($txnType != '1') {
                    $txnD->where('type', $txnType);
                }
                $txnData = $txnD->get();
                if ($txnData->count() == 0)
                    return response()->json(['status' => 'SUCCESS', 'message' => 'No Transaction found!!', 'view' => ""]);
                $txns = array();
                foreach ($txnData as $txn) {
                    $sender = User::select('name', 'phone', 'username')->where('id', $txn->sender)->first();
                    $receiver = User::select('name', 'phone', 'username')->where('id', $txn->receiver)->first();
                    $latestTxns = array(
                        'senderUsername' => $sender->username,
                        'senderName' => $sender->name,
                        'senderPhone' => $sender->phone,
                        'receiverUsername' => $receiver->username,
                        'receiverName' => $receiver->name,
                        'receiverphone' => $receiver->phone,
                        'type' => $txn->type,
                        'amount' => $txn->amount,
                        'date' => $txn->date,
                        'txnid' => $txn->txnid
                    );
                    $txns[] = $latestTxns;
                }
                return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('admin.transactions.wallettowallet', ['txnData' => $txns])->render()]);
                break;
            default:
                return view('errors.404');
        }
        return $txnData;
    }
    public function managePackage()
    {
        $data = $this->common();
        $data['tname'] = 'Manage Package';
        $data['packages'] = DB::table('package')->join('role', 'package.role', '=', 'role.id')->select('package.*', 'role.name as roleName', 'role.id as roleId')->get();
        $data['roles'] = DB::table('role')->select('id', 'name')->get();
        return view('admin.package', $data);
    }
    public function packageAction(Request $res, $type, $id)
    {
        $blockedUsers = ['update', 'delete'];
        if (!in_array($type, $blockedUsers)) {
            return view('errors.admin404');
        }
        #check topup row
        $checkRow = DB::table('package')->where('id', $id)->count();
        if ($checkRow != 1)
            return response()->json(['status' => 'ERROR', 'message' => 'Invalid package']);
        if ($type == 'update') {
            $newName = $res->name;
            $newPackageCharge = $res->newPackageCharge;
            DB::table('package')->where('id', $id)->update(['name' => $newName, 'packageamt' => $newPackageCharge]);
            return response()->json(['status' => 'SUCCESS', 'message' => 'Package name updated successfully']);
        } else {
            #check package already in use or not
            $checkUse = User::where('package', $id)->count();
            if ($checkUse > 0)
                return response()->json(['status' => 'ERROR', 'message' => 'Package already in use cant delete it!!']);
            #delete package from all table 
            $tables = DB::table('commtables')->get();
            foreach ($tables as $table) {
                DB::table($table->table_name)->where('package', $id)->delete();
            }
            DB::table('package')->where('id', $id)->delete();
            return response()->json(['status' => 'SUCCESS', 'message' => 'Package deleted successfully']);
        }
    }
    // public function createPackage(Request $res)
    // {
    //     $validator = Validator::make($res->all(), [
    //         'package' => 'required|string',
    //     ]);
    //     if ($validator->fails()) {
    //         $errors = $validator->errors()->first();
    //         return response()->json(['status' => 'ERROR', 'message' => $errors], 200);
    //     }
    //     $package = $res->package;
    //     $role = $res->role;
    //     #check package already exist or not
    //     $checkPackage = DB::table('package')->where('name', $package)->count();
    //     if ($checkPackage > 0)
    //         return response()->json(['status' => 'ERROR', 'message' => 'Package with same name already exists!']);
    //     #create package 
    //     $insertData = array(
    //         'name' => $package,
    //         'role' => $role
    //     );
    //     $packageId = DB::table('package')->insertGetId($insertData);
    //     #create package to all comm and charge table
    //     $tables = DB::table('commtables')->get();
    //     foreach ($tables as $table) {
    //         if ($table->bracket == 0) {
    //             if ($table->table_name == 'bbps') {
    //                 $getallOperator = DB::table('bbpsincat')->select('id', 'cat_key')->get();
    //                 foreach ($getallOperator as $op) {
    //                     if ($op->id == 18) {
    //                         for ($i = 0; $i < 2; $i++) {
    //                             $data = array(
    //                                 'opid' => $op->id,
    //                                 'amount' => 0,
    //                                 'percent' => 0,
    //                                 'package' => $packageId,
    //                             );
    //                             DB::table('bbps')->insert($data);
    //                         }
    //                     } else {
    //                         $data = array(
    //                             'opid' => $op->id,
    //                             'amount' => 0,
    //                             'percent' => 0,
    //                             'package' => $packageId,
    //                         );
    //                         DB::table('bbps')->insert($data);
    //                     }
    //                 }
    //             } elseif ($table->table_name == 'comissionv2') {
    //                 $getallOperator = DB::table('rechargeop')->select('id', 'name')->get();
    //                 foreach ($getallOperator as $op) {
    //                     $data = array(
    //                         'operator' => $op->id,
    //                         'amount' => 0,
    //                         'percent' => 0,
    //                         'package' => 0,
    //                         'package' => $packageId
    //                     );
    //                     DB::table('comissionv2')->insert($data);
    //                 }

    //             } elseif ($table->table_name == 'comissionv3') {
    //                 dd($table);
    //                 $getallOperator = DB::table('rechargeop')
    //                     ->select('id', 'name')
    //                     ->get();

    //                 foreach ($getallOperator as $op) {

    //                     $data = array(
    //                         'operator' => $op->id,
    //                         'amount' => 0,
    //                         'percent' => 0,
    //                         'package' => $packageId
    //                     );

    //                     DB::table('comissionv3')->insert($data);
    //                 }
    //             } else {
    //                 $data = array(
    //                     'package' => $packageId,
    //                     'amount' => 0,
    //                     'percent' => 0
    //                 );
    //                 DB::table($table->table_name)->insert($data);
    //             }
    //         } else {
    //             for ($i = 0; $i < 10; $i++) {
    //                 $data = array(
    //                     'froma' => 0,
    //                     'toa' => 0,
    //                     'amount' => 0,
    //                     'percent' => 0,
    //                     'package' => $packageId
    //                 );
    //                 DB::table($table->table_name)->insert($data);
    //             }
    //         }
    //     }
    //     return response()->json(['status' => 'SUCCESS', 'message' => 'Package created successfully!!']);
    // }

    public function createPackage(Request $res)
    {
        // -----------------------------
        // 1. Validate Request
        // -----------------------------
        $validator = Validator::make($res->all(), [
            'package' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'ERROR',
                'message' => $validator->errors()->first()
            ], 200);
        }

        $package = $res->package;
        $role = $res->role;

        // -----------------------------
        // 2. Check Package Already Exists
        // -----------------------------
        $checkPackage = DB::table('package')
            ->where('name', $package)
            ->count();

        if ($checkPackage > 0) {
            return response()->json([
                'status' => 'ERROR',
                'message' => 'Package with same name already exists!'
            ], 200);
        }

        // -----------------------------
        // 3. Create Package
        // -----------------------------
        $packageId = DB::table('package')->insertGetId([
            'name' => $package,
            'role' => $role
        ]);

        // -----------------------------
        // 4. Create Package Data
        //    In All Commission/Charge Tables
        // -----------------------------
        $tables = DB::table('commtables')->get();

        foreach ($tables as $table) {

            // =====================================================
            // BRACKET = 0
            // =====================================================
            if ($table->bracket == 0) {

                // =================================================
                // BBPS
                // =================================================
                if ($table->table_name == 'bbps') {

                    $getallOperator = DB::table('bbpsincat')
                        ->select('id', 'cat_key')
                        ->get();

                    foreach ($getallOperator as $op) {

                        // OPID 18 needs 2 entries
                        if ($op->id == 18) {

                            for ($i = 0; $i < 2; $i++) {

                                DB::table('bbps')->insert([
                                    'opid' => $op->id,
                                    'amount' => 0,
                                    'percent' => 0,
                                    'package' => $packageId
                                ]);
                            }

                        } else {

                            DB::table('bbps')->insert([
                                'opid' => $op->id,
                                'amount' => 0,
                                'percent' => 0,
                                'package' => $packageId
                            ]);
                        }
                    }
                }

                // =================================================
                // RECHARGE COMMISSION V2
                // =================================================
                // elseif ($table->table_name == 'comissionv2') {

                //     $getallOperator = DB::table('rechargeop')
                //         ->select('opid', 'name')
                //         ->get();

                //     foreach ($getallOperator as $op) {
                //         // dd($getallOperator);

                //         DB::table('comissionv2')->insert([
                //             'operator' => $op->opid,
                //             'amount' => 0,
                //             'percent' => 0,
                //             'package' => $packageId
                //         ]);
                //     }
                // }
                elseif ($table->table_name == 'comissionv2') {

    $getallOperator = DB::table('rechargeop')
        ->select('opid')
        ->whereNotNull('opid')
        ->distinct()
        ->get();

    foreach ($getallOperator as $op) {

        DB::table('comissionv2')->insert([
            'operator' => $op->opid,
            'amount' => 0,
            'percent' => 0,
            'package' => $packageId
        ]);
    }
}

                // =================================================
                // RECHARGE COMMISSION V3
                // =================================================
                elseif ($table->table_name == 'comissionv3') {

                    $getallOperator = DB::table('rechargeop')
                        ->select('id', 'name')
                        ->get();

                    foreach ($getallOperator as $op) {

                        DB::table('comissionv3')->insert([
                            'operator' => $op->id,
                            'amount' => 0,
                            'percent' => 0,
                            'package' => $packageId
                        ]);
                    }
                }

                // =================================================
                // OTHER NORMAL TABLES
                // =================================================
                else {

                    DB::table($table->table_name)->insert([
                        'package' => $packageId,
                        'amount' => 0,
                        'percent' => 0
                    ]);
                }
            }

            // =====================================================
            // BRACKET = 1
            // =====================================================
            else {

                for ($i = 0; $i < 10; $i++) {

                    DB::table($table->table_name)->insert([
                        'froma' => 0,
                        'toa' => 0,
                        'amount' => 0,
                        'percent' => 0,
                        'package' => $packageId
                    ]);
                }
            }
        }

        // -----------------------------
        // 5. Success Response
        // -----------------------------
        return response()->json([
            'status' => 'SUCCESS',
            'message' => 'Package created successfully!!',
            'package_id' => $packageId
        ], 200);
    }


    public function packageCommission()
    {
        $data = $this->common();
        $data['tname'] = 'Commission and Charges';
        // $data['labeles'] = DB::table('commtables')->select('id','label')->get();
        $data['labeles'] = DB::table('commtables')
            ->select('id', 'label')
            ->where('status', 2)
            ->get();
        // dd($data);




        $data['packages'] = DB::table('package')->select('name', 'id')->get();
        // dd($data);
        return view('admin.package.packageComm', $data);
    }

    public function fetchCommCharge($item, $package)
    {
        // dd($package);
        // dd($item);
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

        // if ($item == 10)
        //     $getDetails = DB::table('comissionv2')->join('rechargeop', 'rechargeop.opid', '=', 'comissionv2.operator')->where('comissionv2.package', '=', $package)->select("comissionv2.*", "rechargeop.name as operator")->get();
       if ($item == 10) {
    $getDetails = DB::table('comissionv2')
        ->join(
            DB::raw('(SELECT opid, MIN(name) AS name FROM rechargeop GROUP BY opid) as rechargeop'),
            'rechargeop.opid',
            '=',
            'comissionv2.operator'
        )
        ->where('comissionv2.package', $package)
        ->select(
            DB::raw('MIN(comissionv2.id) as id'),
            'comissionv2.operator',
            DB::raw('MIN(comissionv2.amount) as amount'),
            DB::raw('MIN(comissionv2.percent) as percent'),
            'comissionv2.package',
            'rechargeop.name as operator'
        )
        ->groupBy(
            'comissionv2.operator',
            'comissionv2.package',
            'rechargeop.name'
        )
        ->get();
}
//                 dd(
//     DB::table('comissionv2')
//         ->where('package', $package)
//         ->get()
// );
        if ($item == 13)
            $getDetails = DB::table('bbps')->join('bbpsincat', 'bbpsincat.id', '=', 'bbps.opid')->where('bbps.package', '=', $package)->select("bbps.*", "bbpsincat.name as opid")->get();
        // dd($getDetails);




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
            'previlage' => 'admin',
            'table' => $tableData->table_name,
            'package' => $package,
            'column' => $newColumn
        );
        return response()->json(['status' => 'SUCCESS', 'view' => view('admin.package.fetch', $data)->render()]);
        return view('admin.package.fetch', $data);

    }
    public function saveCommCharge(Request $res)
    {

        $table = $res->table;
        // dd($table);

        $package = $res->package;
        $tableData = DB::table($table)->where('package', $package)->get();
        $i = 1;
        if (Schema::hasTable($table)) {
            $columns = Schema::getColumnListing($table);
        }
        $elementsToRemove = ["id", "commission", "package"];
        $newColumn = array_diff($columns, $elementsToRemove);
        $newColumn = array_values($newColumn);
        // return $newColumn;
        if ($res->bracket == 1) {
            foreach ($tableData as $data) {
                $upData = array(
                    $newColumn[0] => $_POST[$newColumn[0] . $i] != "" ? $_POST[$newColumn[0] . $i] : 0,
                    $newColumn[1] => $_POST[$newColumn[1] . $i] != "" ? $_POST[$newColumn[1] . $i] : 0,
                    $newColumn[2] => $_POST[$newColumn[2] . $i] != "" ? $_POST[$newColumn[2] . $i] : 0,
                    $newColumn[3] => isset($_POST[$newColumn[3] . $i]) ? $_POST[$newColumn[3] . $i] : 0,
                );
                $upData = array_filter($upData, function ($value, $key) {
                    return $key !== "";
                }, ARRAY_FILTER_USE_BOTH);
                // return $upData;
                DB::table($table)->where('id', $data->id)->update($upData);
                $i++;
            }
        } else {
            if ($table == 'comissionv2' || $table == 'bbps') {
                foreach ($tableData as $data) {
                    if ($table == 'comissionv2')
                        $opid = DB::table('rechargeop')->where('name', $_POST[$newColumn[0] . $i ?? ''] ?? 0)->first()->opid;
                    else
                        $opid = DB::table('bbpsincat')->where('name', $_POST[$newColumn[0] . $i ?? ''] ?? 0)->first()->id;
                    $upData = array(
                        $newColumn[0] ?? '' => $opid,
                        $newColumn[1] ?? '' => $_POST[$newColumn[1] . $i ?? ''] ?? 0,
                        $newColumn[2] ?? '' => $_POST[$newColumn[2] . $i ?? ''] ?? 0,
                    );
                    $upData = array_filter($upData, function ($value, $key) {
                        return $key !== "";
                    }, ARRAY_FILTER_USE_BOTH);
                    // print_r($upData);
                    DB::table($table)->where('id', $data->id)->update($upData);
                    $i++;
                }
            } else {
                foreach ($tableData as $data) {
                    $upData = array(
                        $newColumn[0] ?? '' => $_POST[$newColumn[0] . $i ?? ''] ?? 0,
                        $newColumn[1] ?? '' => $_POST[$newColumn[1] . $i ?? ''] ?? 0,
                        $newColumn[2] ?? '' => $_POST[$newColumn[2] . $i ?? ''] ?? 0,
                    );
                    $upData = array_filter($upData, function ($value, $key) {
                        return $key !== "";
                    }, ARRAY_FILTER_USE_BOTH);
                    DB::table($table)->where('id', $data->id)->update($upData);
                    $i++;
                }
            }
        }
        return response()->json(['status' => 'SUCCESS', 'message' => 'Data updated successfully']);
    }
    public function manageSettings()
    {
        $data = $this->common();
        $data['tname'] = 'Manage Setting';
        $data['settingData'] = DB::table('settings')->where('group', '1')->select('id', 'name', 'value', 'type')->get();
        return view('admin.mainSeting', $data);
    }
    public function submitSetting(Request $res)
    {
        // dd($res);
        $fieldType = $res->fieldType;
        $fieldName = $res->fieldName;
        $field = $res->$fieldName;
        // dd($field);
        // return $fieldName;
        if ($fieldType == 'file') {
            $fileSize = $_FILES[$fieldName]['size'];
            // dd($fileSize);
            if ($fileSize == 0) {
                $file = Setting::where('name', $fieldName)->first()->value;
                // dd($file);
            } else {
                $file = $this->upliadFile($res->file($fieldName));

            }
            $this->updateData('settings', 'name', $fieldName, ['value' => $file]);
            //             DB::table('settings')
//   ->where('name', $fieldName)
//   ->update([
//       'value' => $file
//   ]);
            return response()->json(['status' => 'SUCCESS', 'message' => $fieldName . ' Updated successfully']);

        } else {
            $this->updateData('settings', 'name', $fieldName, ['value' => $field]);
            return response()->json(['status' => 'SUCCESS', 'message' => $fieldName . ' Updated successfully']);
        }
    }
    public function addCompanyAccount()
    {
        $data = $this->common();
        $data['tname'] = 'Add company Account';
        $data['bankData'] = DB::table('bank')->get();
        $data['databank'] = DB::table('global_ifsc_list')->get();
        $data['cashdeposit'] = DB::table('cash_deposit_charge')->get();
        return view('admin.addCompanyAccount', $data);
    }

    public function bankcharge(Request $res)
    {
        $user = session('aid');
        $validator = Validator::make($res->all(), [
            'bankname' => 'required|string',
            'cd' => 'required|numeric',
            'cdma' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->first();
            return response()->json(['status' => 'ERROR', 'message' => $errors], 200);
        }
        $insertData = array(
            'cdma' => $res->cdma,
            'cash_deposit' => $res->cd,
            'bankname' => $res->bankname,
            'uid' => $user
        );
        $res = DB::table('cash_deposit_charge')->insert($insertData);
        if ($res)
            return response()->json(['status' => 'SUCCESS', 'message' => 'Update successfully']);
        else
            return response()->json(['status' => 'ERROR', 'message' => 'Something went wrong']);
    }

    //--------------pgcode------------------------------------------// 

    public function adminPGcharge($id)
    {
        $data = ['id' => $id];
        $validator = Validator::make($data, [
            'id' => 'exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first()]);
        }
        // Fetching pg_cardwise data
        $data = $this->common();
        $data['tname'] = 'Charges';
        $data['labeles'] = DB::table('pg_list')->where('status', '1')->get();
        $data['uid'] = $id;
        $data['card'] = DB::table('pg_cardwise')->where('status', '1')->get();

        $data['existingCharges'] = DB::table('pg_charges_users')
            ->where('user_id', $id)
            ->get();
        return view('admin.package.pgCharges', $data);
    }
    public function pgRateSave(Request $request)
    {
        $validated = $request->validate([
            'pg_id' => 'required|array',
            'card_name' => 'required|array',
            'pg_charges' => 'required|array',
            'charges_type' => 'required|array',
            'user_id' => 'required|exists:users,id',
        ]);

        $userId = $request->user_id;

        foreach ($request->card_name as $index => $cardName) {
            $pgId = $request->pg_id[$index];
            $pgCharge = !empty($request->pg_charges[$index]) ? $request->pg_charges[$index] : '0.00';
            $chargesType = !empty($request->charges_type[$index]) ? $request->charges_type[$index] : 0;
            $charstat = !empty($request->status[$index]) ? $request->status[$index] : 0;

            // Check if record exists
            $existingCharge = DB::table('pg_charges_users')
                ->where('user_id', $userId)
                ->where('pg_id', $pgId)
                ->where('card_name', $cardName)
                ->first();

            if ($existingCharge) {
                // Update existing record
                DB::table('pg_charges_users')
                    ->where('user_id', $userId)
                    ->where('pg_id', $pgId)
                    ->where('card_name', $cardName)
                    ->update([
                        'pg_charges' => $pgCharge,
                        'charges_type' => $chargesType,
                        'status' => $charstat,
                        'updated_at' => now(),
                    ]);
            } else {
                // Insert new record
                DB::table('pg_charges_users')->insert([
                    'user_id' => $userId,
                    'pg_id' => $pgId,
                    'card_name' => $cardName,
                    'pg_charges' => $pgCharge,
                    'charges_type' => $chargesType,
                    'status' => $charstat,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Data updated or inserted successfully',
        ]);
    }


    /*public function pgRateSave(Request $request)
    {
        $validated = $request->validate([
            'pg_id' => 'required|array',
            'card_name' => 'required|array',
            'pg_charges' => 'required|array',
            'charges_type' => 'required|array',
            'user_id' => 'required|exists:users,id',
        ]);

        $userId = $request->user_id;

        foreach ($request->card_name as $index => $cardName) {
            $pgId = $request->pg_id[$index]; // Get the pg_id for the current iteration
            $pgCharge = !empty($request->pg_charges[$index]) ? $request->pg_charges[$index] : '0.00';
            $chargesType = !empty($request->charges_type[$index]) ? $request->charges_type[$index] : 0;
            $charstat = !empty($request->status[$index]) ? $request->status[$index] : 0;

            // Check if record exists
            $existingCharge = DB::table('pg_charges_users')
                ->where('user_id', $userId)
                ->where('pg_id', $pgId)
                ->where('card_name', $cardName)
                ->first();

            // Only update if exists
            if ($existingCharge) {
                DB::table('pg_charges_users')
                    ->where('user_id', $userId)
                    ->where('pg_id', $pgId)
                    ->where('card_name', $cardName)
                    ->update([
                        'pg_charges' => $pgCharge,
                        'pg_id' => $pgId,
                        'charges_type' => $chargesType,
                        'status' => $charstat,
                        'updated_at' => now(),
                    ]);
            }
            // No else/insert part to prevent new entries
        }

        return response()->json([
            'success' => true,
            'message' => 'Data updated successfully (no new records inserted)',
        ]);
    }*/

    /*public function pgRateSave(Request $request)
    {
        $validated = $request->validate([
            'pg_id' => 'required|array',
            'card_name' => 'required|array',
            'pg_charges' => 'required|array',
            'charges_type' => 'required|array',
            'user_id' => 'required|exists:users,id',
        ]);

        $userId = $request->user_id;

        $data = [];
        foreach ($request->card_name as $index => $cardName) {
            $pgId = $request->pg_id[$index]; // Get the pg_id for the current iteration
            $pgCharge = !empty($request->pg_charges[$index]) ? $request->pg_charges[$index] : '0.00';
            $chargesType = !empty($request->charges_type[$index]) ? $request->charges_type[$index] : 0;
            $charstat = !empty($request->status[$index]) ? $request->status[$index] : 0;

            // Check if a record with the same user_id, pg_id, and card_name exists
            $existingCharge = DB::table('pg_charges_users')
                ->where('user_id', $userId)
                ->where('pg_id', $pgId)
                ->where('card_name', $cardName)
                ->first();

            if ($existingCharge) {
                // If an existing record is found, update it
                DB::table('pg_charges_users')
                    ->where('user_id', $userId)
                    ->where('pg_id', $pgId)
                    ->where('card_name', $cardName)
                    ->update([
                        'pg_charges' => $pgCharge,
                        'charges_type' => $chargesType,
                        'status' => $charstat,
                        'updated_at' => now(),
                    ]);
            } else {
                // If no existing record is found, insert a new record
                $data[] = [
                    'pg_id' => $pgId,
                    'user_id' => $userId,
                    'card_name' => $cardName,
                    'pg_charges' => $pgCharge,
                    'charges_type' => $chargesType,
                    'status' => $charstat,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        if (!empty($data)) {
            // Insert the new records into the table
            DB::table('pg_charges_users')->insert($data);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data saved/updated successfully',
        ]);
    }*/


    // ----------------------- newPgCode-------------------

    public function NewPGcharge($id)
    {
        $data = ['id' => $id];
        $validator = Validator::make($data, [
            'id' => 'exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first()]);
        }

        $data = $this->common();
        $data['tname'] = 'Charges';
        $data['labeles'] = DB::table('new_pg_list')->where('status', '0')->get();
        $data['uid'] = $id;
        $data['card'] = DB::table('new_pg_cardwise')->where('status', '1')->get();

        $data['existingCharges'] = DB::table('new_pg_charges_users')
            ->where('user_id', $id)
            ->get();
        return view('admin.package.pgnewCharge', $data);
    }


    public function newpgRateSave(Request $request)
    {
        // Validate request
        $validated = $request->validate([
            'pg_id' => 'required|integer',
            'card_name' => 'required|array',
            'pg_charges' => 'required|array',
            'charges_type' => 'required|array',
            'status' => 'required|array',
            'user_id' => 'required|exists:users,id',
        ]);

        $userId = $request->user_id;
        $pgId = $request->pg_id;

        $data = [];

        foreach ($request->card_name as $index => $cardName) {
            $pgCharge = !empty($request->pg_charges[$index]) ? $request->pg_charges[$index] : '0.00';
            $chargesType = !empty($request->charges_type[$index]) ? $request->charges_type[$index] : 'flat';
            $charstat = !empty($request->status[$index]) ? $request->status[$index] : 0;

            $existingCharge = DB::table('new_pg_charges_users')
                ->where('user_id', $userId)
                ->where('pg_id', $pgId)
                ->where('card_name', $cardName)
                ->first();

            if ($existingCharge) {
                DB::table('new_pg_charges_users')
                    ->where('user_id', $userId)
                    ->where('pg_id', $pgId)
                    ->where('card_name', $cardName)
                    ->update([
                        'pg_charges' => $pgCharge,
                        'charges_type' => $chargesType,
                        'status' => $charstat,
                        'updated_at' => now(),
                    ]);
            } else {
                $data[] = [
                    'pg_id' => $pgId,
                    'user_id' => $userId,
                    'card_name' => $cardName,
                    'pg_charges' => $pgCharge,
                    'charges_type' => $chargesType,
                    'status' => $charstat,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        if (!empty($data)) {
            DB::table('new_pg_charges_users')->insert($data);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data saved/updated successfully',
        ]);
    }

    public function fetchnewPgCharges(Request $request)
    {
        try {
            $pgId = $request->input('pg_id');
            $userId = $request->input('user_id');

            // Fetch charges based on PG ID and User ID
            $charges = DB::table('new_pg_charges_users')
                ->where('pg_id', $pgId)
                ->where('user_id', $userId)
                ->get();

            if ($charges->count() > 0) {
                return response()->json([
                    'status' => 'success',
                    'charges' => $charges
                ]);
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'No charges found for this PG ID.'
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Something went wrong!',
                'error' => $e->getMessage()
            ], 500);
        }
    }





    // ------------------------------mtb--------------------------------------------------------------//

    public function adminmtbcharge($id)
    {
        $data = ['id' => $id];
        $validator = Validator::make($data, [
            'id' => 'exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first()]);
        }

        $data = $this->common();
        $data['tname'] = 'Charges';
        $data['uid'] = $id;

        $userCharges = DB::table('mtb_charges')->where('user_id', $id)->get()->keyBy('range');
        $acountverifyC = DB::table('mtbAverify')->where('user_id', $id)->first();

        $data['acountverifyC'] = $acountverifyC;
        $data['userCharges'] = $userCharges;

        return view('admin.package.mtbCharges', $data);
    }

    //  my code 
    public function advmtbAccount($id)
    {
        $data = ['id' => $id];
        $validator = Validator::make($data, [
            'id' => 'exists:adv_spayout_account_details,uid',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first()]);
        }

        $data = $this->common();
        $data['tname'] = 'Adv Express Transfer';
        $data['uid'] = $id;

        $mtbaccount = DB::table('adv_spayout_account_details')->where('uid', $id)->get();


        $data['mtbaccount'] = $mtbaccount;
        return view('admin.advexpress.index', $data);
    }





    public function adminadvmtbcharge($id)
    {
        $data = ['id' => $id];
        $validator = Validator::make($data, [
            'id' => 'exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first()]);
        }

        $data = $this->common();
        $data['tname'] = 'Charges';
        $data['uid'] = $id;

        $userCharges = DB::table('advmtb_charges')->where('user_id', $id)->get()->keyBy('range');
        $acountverifyC = DB::table('advmtbAverify')->where('user_id', $id)->first();

        $data['acountverifyC'] = $acountverifyC;
        $data['userCharges'] = $userCharges;

        return view('admin.package.advmtbCharges', $data);
    }




    public function admincreditcardcharge($id)
    {
        $data = ['id' => $id];
        $validator = Validator::make($data, [
            'id' => 'exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first()]);
        }

        $data = $this->common();
        $data['tname'] = 'Charges';
        $data['uid'] = $id;

        $userCharges = DB::table('creditcard_charges')->where('user_id', $id)->get()->keyBy('range');


        //$acountverifyC = DB::table('advmtbAverify')->where('user_id', $id)->first();

        //$data['acountverifyC'] = $acountverifyC; 
        $data['userCharges'] = $userCharges;

        return view('admin.package.creditcardCharges', $data);
    }














    public function advmtbRateSave(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'form' => 'required|array',
            'to' => 'required|array',
            'charges' => 'required|array',
            'status' => 'required|array',
            'type' => 'required|array',
            'user_id' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first()], 200);
        }

        $user_id = $request->user_id;
        $forms = $request->form;
        $tos = $request->to;
        $charges = $request->charges;
        $statuses = $request->status;
        $types = $request->type;

        // 🔁 Delete old entries for this user
        DB::table('advmtb_charges')->where('user_id', $user_id)->delete();


        foreach ($forms as $index => $form) {
            $range = $form . '_' . $tos[$index];

            $data = [
                'user_id' => $user_id,
                'range' => $range,
                'mtb_charges' => $charges[$index],
                'mtb_charges_type' => $types[$index],
                'mtb_status' => $statuses[$index],
                'create_at' => now(),
                'updated_at' => now(),
            ];

            DB::table('advmtb_charges')->updateOrInsert(
                ['user_id' => $user_id, 'range' => $range],
                $data
            );
        }
        return response()->json([
            'success' => true,
            'message' => 'Data saved/updated successfully',
        ]);
        //return response()->json(['status' => 'SUCCESS', 'message' => 'Advanced MTB Charges added/updated successfully']);
    }



    public function aepscomissionSave(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'form' => 'required|array',
            'to' => 'required|array',
            'charges' => 'required|array',
            'status' => 'required|array',
            'type' => 'required|array',

        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first()], 200);
        }

        $user_id = $request->user_id;
        $forms = $request->form;
        $tos = $request->to;
        $charges = $request->charges;
        $statuses = $request->status;
        $types = $request->type;

        // 🔁 Delete old entries for this user
        DB::table('aeps_charges')->delete();


        foreach ($forms as $index => $form) {
            $range = $form . '_' . $tos[$index];

            $data = [
                'user_id' => 0,
                'range' => $range,
                'mtb_charges' => $charges[$index],
                'mtb_charges_type' => $types[$index],
                'mtb_status' => $statuses[$index],

                'from_amount' => $form,
                'to_amount' => $tos[$index],






                'create_at' => now(),
                'updated_at' => now(),
            ];

            DB::table('aeps_charges')->updateOrInsert(
                ['range' => $range],
                $data
            );
        }
        return response()->json([
            'success' => true,
            'message' => 'Data saved/updated successfully',
        ]);
        //return response()->json(['status' => 'SUCCESS', 'message' => 'Advanced MTB Charges added/updated successfully']);
    }





    public function aepscommission()
    {

        $data = $this->common();
        $data['tname'] = 'Aeps Charge & Comission';


        $userCharges = DB::table('aeps_charges')->get()->keyBy('range');

        $acountverifyC = DB::table('aeps2fectorcharge')->first();

        $data['acountverifyC'] = $acountverifyC;
        $data['userCharges'] = $userCharges;

        return view('admin.package.aepsCharges', $data);
    }




    public function advcreditcardSave(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'form' => 'required|array',
            'to' => 'required|array',
            'charges' => 'required|array',
            'status' => 'required|array',
            'type' => 'required|array',
            'user_id' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first()], 200);
        }

        $user_id = $request->user_id;
        $forms = $request->form;
        $tos = $request->to;
        $charges = $request->charges;
        $statuses = $request->status;
        $types = $request->type;

        // 🔁 Delete old entries for this user
        DB::table('creditcard_charges')->where('user_id', $user_id)->delete();


        foreach ($forms as $index => $form) {
            $range = $form . '_' . $tos[$index];

            $data = [
                'user_id' => $user_id,
                'range' => $range,
                'mtb_charges' => $charges[$index],
                'mtb_charges_type' => $types[$index],
                'mtb_status' => $statuses[$index],
                'create_at' => now(),
                'updated_at' => now(),
            ];

            DB::table('creditcard_charges')->updateOrInsert(
                ['user_id' => $user_id, 'range' => $range],
                $data
            );
        }
        return response()->json([
            'success' => true,
            'message' => 'Data saved/updated successfully',
        ]);
        //return response()->json(['status' => 'SUCCESS', 'message' => 'Advanced MTB Charges added/updated successfully']);
    }

























    public function advmtbAccVerifyCharge(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'acharges' => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->first();
            return response()->json(['status' => 'ERROR', 'message' => $errors], 200);
        }
        $data = [
            'user_id' => $request->user_id,
            'charges' => $request->acharges,
            'created_at' => now(),
        ];
        $result = DB::table('advmtbAverify')->updateOrInsert(
            ['user_id' => $request->user_id],
            $data
        );

        if ($result) {
            return response()->json(['status' => 'SUCCESS', 'message' => 'Account verif Charges added/updated successfully']);
        } else {
            return response()->json(['status' => 'ERROR', 'message' => 'Something went wrong']);
        }
    }



    public function aepsAccVerifyCharge(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'acharges' => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->first();
            return response()->json(['status' => 'ERROR', 'message' => $errors], 200);
        }
        $data = [
            'user_id' => 0,
            'charges' => $request->acharges,
            'created_at' => now(),
        ];
        $result = DB::table('aeps2fectorcharge')->updateOrInsert(
            ['user_id' => 0],
            $data
        );

        if ($result) {
            return response()->json(['status' => 'SUCCESS', 'message' => ' Charges added/updated successfully']);
        } else {
            return response()->json(['status' => 'ERROR', 'message' => 'Something went wrong']);
        }
    }






    //  my code 








    public function mtbRateSave(Request $request)
    {

        $validated = $request->validate([
            'mtb_charges' => 'required|array',
            'mtb_charges_type' => 'required|array',
            'mtb_status' => 'required|array',
            'user_id' => 'required|exists:users,id',
        ]);

        $userId = $request->user_id;
        $data = [];

        foreach ($request->mtb_charges as $range => $mtbCharge) {
            $chargesType = !empty($request->mtb_charges_type[$range]) ? $request->mtb_charges_type[$range] : 'flat';
            $status = !empty($request->mtb_status[$range]) ? $request->mtb_status[$range] : 0;

            // Check if record exists
            $existingCharge = DB::table('mtb_charges')
                ->where('user_id', $userId)
                ->where('range', $range)
                ->first();

            if ($existingCharge) {
                DB::table('mtb_charges')
                    ->where('user_id', $userId)
                    ->where('range', $range)
                    ->update([
                        'mtb_charges' => $mtbCharge,
                        'mtb_charges_type' => $chargesType,
                        'mtb_status' => $status,
                        'updated_at' => now(),
                    ]);
            } else {
                $data[] = [
                    'user_id' => $userId,
                    'range' => $range,
                    'mtb_charges' => $mtbCharge,
                    'mtb_charges_type' => $chargesType,
                    'mtb_status' => $status,

                ];
            }
        }
        if (!empty($data)) {
            DB::table('mtb_charges')->insert($data);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data saved/updated successfully',
        ]);
    }
    public function mtbAccVerifyCharge(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'acharges' => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->first();
            return response()->json(['status' => 'ERROR', 'message' => $errors], 200);
        }
        $data = [
            'user_id' => $request->user_id,
            'charges' => $request->acharges,
            'created_at' => now(),
        ];
        $result = DB::table('mtbAverify')->updateOrInsert(
            ['user_id' => $request->user_id],
            $data
        );

        if ($result) {
            return response()->json(['status' => 'SUCCESS', 'message' => 'Account verif Charges added/updated successfully']);
        } else {
            return response()->json(['status' => 'ERROR', 'message' => 'Something went wrong']);
        }
    }
    public function mtbAccount($id)
    {
        $data = ['id' => $id];
        $validator = Validator::make($data, [
            'id' => 'exists:movetobankaccount,uid',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first()]);
        }

        $data = $this->common();
        $data['tname'] = 'MtbAccount';
        $data['uid'] = $id;

        $mtbaccount = DB::table('movetobankaccount')->where('uid', $id)->get();


        $data['mtbaccount'] = $mtbaccount;
        return view('admin.mtbaccount.index', $data);
    }

    public function mtbAccountdelect(Request $request)
    {
        $id = $request->id;

        $account = DB::table('movetobankaccount')->where('id', $id)->first();
        if (!$account) {
            return response()->json(['status' => 'error', 'message' => 'Account not found']);
        }

        DB::table('movetobankaccount')->where('id', $id)->delete();

        return response()->json(['status' => 'success', 'message' => 'Account deleted successfully']);
    }


    public function fetchPackages($pgcode)
    {
        // dd($pgcode)
        $packages = DB::table('pg_card_list')
            ->where('pgcode', $pgcode)
            ->get();

        if ($packages->isEmpty()) {
            return response()->json(['status' => 'ERROR', 'message' => 'No packages found for this PG.']);
        }

        return response()->json(['status' => 'SUCCESS', 'packages' => $packages]);
    }


    public function fetchpgcharge($item, $cty)
    {

        $tableData = null;
        $previlage = 'user';


        switch ($item) {
            case 'pAyu001':
                $tableData = DB::table('pg_payu_charge')->where('card_id', $cty)->get();
                break;

            case 'casHfree002':
                $tableData = DB::table('another_table_name')->get();
                break;

            case 'Razor001':
                $tableData = DB::table('yet_another_table')->get();
                break;

            default:
                return response()->json(['status' => 'ERROR', 'message' => 'Invalid table name!']);
        }


        return response()->json([
            'status' => 'SUCCESS',
            'view' => view('admin.package.pgchargefetch', [
                'tableData' => $tableData,
                'previlage' => $previlage
            ])->render()
        ]);



    }

    public function updateCharges(Request $request)
    {


        $ids = $request->input('id');
        $froma = $request->input('froma');
        $toa = $request->input('toa');
        $amount = $request->input('amount');
        $cty = $request->input('cty');


        if (count($ids) != count($froma) || count($ids) != count($toa) || count($ids) != count($amount)) {
            return response()->json(['status' => 'error', 'message' => 'Input data arrays do not match']);
        }


        foreach ($ids as $index => $id) {

            \Log::info("Updating record with ID: $id, froma: {$froma[$index]}, toa: {$toa[$index]}, amount: {$amount[$index]}");

            $updated = DB::table('pg_payu_charge')
                ->where('id', $id)
                ->where('card_id', $cty)
                ->update([
                    'froma' => $froma[$index],
                    'toa' => $toa[$index],
                    'amount' => $amount[$index],
                ]);


            if ($updated === 0) {
                \Log::info("No record found or no change for ID: $id");
            }
        }


        return response()->json(['status' => 'success']);
    }





    //-----------------------end--------pg---------//   

    public function addBankAccount(Request $res)
    {
        $validator = Validator::make($res->all(), [
            'account' => 'required|numeric',
            'ifsc' => 'required|string',
            'bank' => 'required|string',
            'name' => 'required|string',
        ]);
        if ($validator->fails()) {
            $errors = $validator->errors()->first();
            return response()->json(['status' => 'ERROR', 'message' => $errors], 200);
        }
        $account = $res->account;
        $ifsc = $res->ifsc;
        $bank = $res->bank;
        $name = $res->name;
        #check account already exist or not
        $checkAccount = DB::table('bank')->where('account', $account)->count();
        if ($checkAccount > 0)
            return response()->json(['status' => 'ERROR', 'message' => 'Account number already added!!']);
        $insertData = array(
            'account' => $account,
            'ifsc' => $ifsc,
            'bank' => $bank,
            'name' => $name,
            'bname' => $name,
        );
        $res = DB::table('bank')->insert($insertData);
        if ($res)
            return response()->json(['status' => 'SUCCESS', 'message' => 'Bank account added successfully']);
        else
            return response()->json(['status' => 'ERROR', 'message' => 'Something went wrong']);
    }




    public function manageService()
    {
        $data = $this->common();
        $data['tname'] = 'Manage all service';
        $data['serviceData'] = DB::table('service')->where('id', 1)->first();

        return view('admin.manageService', $data);

    }
    public function saveServiceChanges(Request $res)
    {

        $aeps = isset($res->aeps) ? $res->aeps : 0;
        $bbps = isset($res->bbps) ? $res->bbps : 0;
        $dmt = isset($res->dmt) ? $res->dmt : 0;
        $payout = isset($res->payout) ? $res->payout : 0;
        $qtransfer = isset($res->qtransfer) ? $res->qtransfer : 0;
        $recharge = isset($res->recharge) ? $res->recharge : 0;
        $uti = isset($res->uti) ? $res->uti : 0;
        $xpress = isset($res->xpress) ? $res->xpress : 0;
        $kycxpress = isset($res->kyc_xpress) ? $res->kyc_xpress : 0;
        $mtb = isset($res->mtb) ? $res->mtb : 0;
        $Wallet = isset($res->wallet_refill) ? $res->wallet_refill : 0;
        $ppi = isset($res->ppi) ? $res->ppi : 0;




        // new code
        $adv_xpress = isset($res->adv_xpress) ? $res->adv_xpress : 0;

        $credit_card = isset($res->credit_card) ? $res->credit_card : 0;
        $eko_aeps = isset($res->eko_aeps) ? $res->eko_aeps : 0;


        // new code 



        $data = array(
            'aeps' => $aeps,
            'bbps' => $bbps,
            'recharge' => $recharge,
            'dmt' => $dmt,
            'payout' => $payout,
            'qtransfer' => $qtransfer,
            'uti' => $uti,
            'xpress' => $xpress,
            'kyc_xpress' => $kycxpress,
            'mtb' => $mtb,
            'wallet_refill' => $Wallet,
            'ppi' => $ppi,
            'adv_xpress' => $adv_xpress,
            'credit_card' => $credit_card,
            'eko_aeps' => $eko_aeps,



        );
        $result = DB::table('service')->where('id', '1')->update($data);
        if ($result)
            return response()->json(['status' => 'SUCCESS', 'message' => 'Update successfully']);
        else
            return response()->json(['status' => 'ERROR', 'message' => 'Something went wrong']);
    }
    public function adminDeleteBank(Request $res, $type, $id)
    {
        $blockedUsers = ['delete', 'update'];
        if (!in_array($type, $blockedUsers)) {
            return view('errors.admin404');
        }
        #check id is present or not
        $checkAccount = DB::table('bank')->where('id', $id)->count();
        if ($checkAccount <= 0)
            return response()->json(['status' => 'ERROR', 'message' => 'Account not found']);
        if ($type == 'delete') {
            $res = DB::table('bank')->where('id', $id)->delete();
            if ($res)
                return response()->json(['status' => 'SUCCESS', 'message' => 'Bank account deleted successfully']);
            return response()->json(['status' => 'ERROR', 'message' => 'Unknown error occoured']);
        } else {
            $validator = Validator::make($res->all(), [
                'account' => 'required|numeric',
                'name' => 'required|string',
                'ifsc' => 'required|string',
                'bank' => 'required|string',
            ]);
            if ($validator->fails()) {
                $errors = $validator->errors()->first();
                return response()->json(['status' => 'ERROR', 'message' => $errors], 200);
            }
            $account = $res->account;
            $name = $res->name;
            $ifsc = $res->ifsc;
            $bank = $res->bank;
            $data = array(
                'name' => $name,
                'bname' => $name,
                'account' => $account,
                'ifsc' => $ifsc,
                'bank' => $bank,
            );
            $res = DB::table('bank')->where('id', $id)->update($data);
            if ($res)
                return response()->json(['status' => 'SUCCESS', 'message' => 'Bank details updated successfylly']);
            return response()->json(['status' => 'ERROR', 'message' => 'Unknown error occoured']);
        }
    }


    public function bankchargedelete(Request $res, $id)
    {

        $checkAccount = DB::table('cash_deposit_charge')->where('id', $id)->count();
        if ($checkAccount <= 0) {
            return response()->json(['status' => 'ERROR', 'message' => 'Account not found']);
        } else {
            $res = DB::table('cash_deposit_charge')->where('id', $id)->delete();
            if ($res) {
                return response()->json(['status' => 'SUCCESS', 'message' => 'Bank Charge Details Deleted successfully']);
            } else {
                return response()->json(['status' => 'ERROR', 'message' => 'Unknown error occoured']);
            }

        }

    }

    public function adminOtherServices($type)
    {
        $blockedUsers = ['view-all', 'add'];
        if (!in_array($type, $blockedUsers)) {
            return view('errors.admin404');
        }
        if ($type == 'add') {
            $data = $this->common();
            $data['tname'] = 'Add other services';
            return view('admin.manage.addOtherservice', $data);
        } else {
            $data = $this->common();
            $data['tname'] = 'Other Service List';
            $data['otherService'] = DB::table('otherservices')->get();
            return view('admin.manage.listOtherservice', $data);
        }
    }
    public function adminAddOtherservice(Request $res)
    {
        $validator = Validator::make($res->all(), [
            'name' => 'required|string',
            'url' => 'required|url',
        ]);
        if ($validator->fails()) {
            $errors = $validator->errors()->first();
            return response()->json(['status' => 'ERROR', 'message' => $errors], 200);
        }
        $name = $res->name;
        $url = $res->url;
        $insertData = array(
            'name' => $name,
            'link' => $url,
        );
        $res = DB::table('otherservices')->insert($insertData);
        if ($res)
            return response()->json(['status' => 'SUCCESS', 'message' => 'Service added successfully']);
        return response()->json(['status' => 'ERROR', 'message' => 'Unknown error occoured']);
    }
    public function adminDeleteOtherservice($id)
    {
        #check id is present or not
        $checkAccount = DB::table('otherservices')->where('id', $id)->count();
        if ($checkAccount <= 0)
            return response()->json(['status' => 'ERROR', 'message' => 'Service not found']);
        $res = DB::table('otherservices')->where('id', $id)->delete();
        if ($res)
            return response()->json(['status' => 'SUCCESS', 'message' => 'Service deleted successfully']);
        return response()->json(['status' => 'ERROR', 'message' => 'Unknown error occoured']);
    }
    public function profileSettings()
    {
        $data = $this->common();
        $data['tname'] = 'Profile Settings';
        return view('admin.profileSettings', $data);
    }
    public function resetPassword(Request $res)
    {
        $validator = Validator::make($res->all(), [
            'createPassword' => 'required|string',
            'oldPassword' => 'required|string',
        ]);
        if ($validator->fails()) {
            $errors = $validator->errors()->first();
            return response()->json(['status' => 'ERROR', 'message' => $errors], 200);
        }
        $oldPassword = $res->oldPassword;
        $createPassword = $res->createPassword;
        #check Old password
        $checkPassword = AdminModel::find(session('aid'))->password;
        if ($oldPassword != $checkPassword)
            return response()->json(['status' => 'ERROR', 'message' => 'Invalid old password!']);
        $res = AdminModel::where('id', session('aid'))->update(['password' => $createPassword]);
        if ($res)
            return response()->json(['status' => 'SUCCESS', 'message' => 'Password Reset successfully']);
        return response()->json(['status' => 'ERROR', 'message' => 'Some errors occoured!!']);
    }
    public function updateUserService(Request $res)
    {
        $aeps = isset($res->aeps) ? $res->aeps : 0;
        $bbps = isset($res->bbps) ? $res->bbps : 0;
        $dmt = isset($res->dmt) ? $res->dmt : 0;
        $payout = isset($res->payout) ? $res->payout : 0;
        $qtransfer = isset($res->qtransfer) ? $res->qtransfer : 0;
        $recharge = isset($res->recharge) ? $res->recharge : 0;
        $uti = isset($res->uti) ? $res->uti : 0;
        $wallettowallet = isset($res->wallettowallet) ? $res->wallettowallet : 0;
        $xpress = isset($res->xpress) ? $res->xpress : 0;
        $kycxpress = isset($res->kyc_xpress) ? $res->kyc_xpress : 0;
        $mtb = isset($res->mtb) ? $res->mtb : 0;
        $wallet_refill = isset($res->wallet_refill) ? $res->wallet_refill : 0;
        $New_wallet_refill = isset($res->New_wallet_refill) ? $res->New_wallet_refill : 0;
        $ppiW = isset($res->ppi) ? $res->ppi : 0;

        // new code 	   
        $adv_xpress = isset($res->adv_xpress) ? $res->adv_xpress : 0;
        $credit_card = isset($res->credit_card) ? $res->credit_card : 0;
        $eko_aeps = isset($res->eko_aeps) ? $res->eko_aeps : 0;


        // new code 






        $data = array(
            'aeps' => $aeps,
            'bbps' => $bbps,
            'recharge' => $recharge,
            'dmt' => $dmt,
            'payout' => $payout,
            'qtransfer' => $qtransfer,
            'uti' => $uti,
            'wallettowallet' => $wallettowallet,
            'xpress' => $xpress,
            'kyc_xpress' => $kycxpress,
            'mtb' => $mtb,
            'wallet_refill' => $wallet_refill,
            'New_wallet_refill' => $New_wallet_refill,
            'ppi' => $ppiW,
            'adv_xpress' => $adv_xpress,
            'credit_card' => $credit_card,
            'eko_aeps' => $eko_aeps,

        );


        $uid = $res->uid;
        $res = User::where('id', $uid)->update($data);
        if ($res)
            return response()->json(['status' => 'SUCCESS', 'message' => 'Services updated successfully']);
        return response()->json(['status' => 'ERROR', 'message' => 'Some errors occoured!!']);
    }

    public function adminUserEdit($id)
    {
        $data = ['id' => $id];
        $validator = Validator::make($data, [
            'id' => 'exists:users,id',
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first()]);
        }
        $user = User::find($id);
        return response()->json(['status' => 'SUCCESS', 'view' => view('admin.user.editUser', $user)->render()]);
    }

    public function adminUserplimit($id)
    {
        $data = ['id' => $id];
        $validator = Validator::make($data, [
            'id' => 'exists:users,id',
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first()]);
        }
        $user = User::find($id);
        return response()->json(['status' => 'SUCCESS', 'view' => view('admin.user.editplimit', $user)->render()]);
    }


    public function adminupdateuserplimit(Request $req)
    {
        $validator = Validator::make($req->all(), [
            'payout_limit' => 'required|numeric',
            'mtb_account_limt' => 'required|numeric',
            'qt_limit' => 'required|numeric',
            'payout_acc_limit' => 'required|numeric',
            'uid' => 'required|exists:users,id'
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first()]);
        }
        $data = array(
            'plimit' => $req->payout_limit,
            'mtb_account_limt' => $req->mtb_account_limt,
            'qtlimit' => $req->qt_limit,
            'p_acc_limit' => $req->payout_acc_limit
        );
        $res = User::where('id', $req->uid)->update($data);
        if ($res)
            return response()->json(['status' => 'SUCCESS', 'message' => 'Limits Updated Successfully Done!!']);
        return response()->json(['status' => 'ERROR', 'message' => 'Some errors occoured!!']);
    }
    public function adminUpdateUserDetails(Request $req)
    {
        $validator = Validator::make($req->all(), [
            'name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|numeric|digits:10',
            'uid' => 'required|exists:users,id'


        ]);
        if ($validator->fails()) {
            return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first()]);
        }
        $data = array(
            'name' => $req->name,
            'email' => $req->email,
            'phone' => $req->phone,
            'pin' => $req->pin,
            'password' => $req->pass

        );
        $res = User::where('id', $req->uid)->update($data);
        if ($res)
            return response()->json(['status' => 'SUCCESS', 'message' => 'User updated successfully']);
        return response()->json(['status' => 'ERROR', 'message' => 'Some errors occoured!!']);
    }
    public function upgradeMember()
    {
        $data = $this->common();
        $data['tname'] = 'Upgrade Member';
        $data['userDetails'] = User::join('role', 'role.id', '=', 'users.role')->leftJoin('package', 'package.id', '=', 'users.package')->select('users.id as userId', 'users.name as userName', 'users.username as userabc', 'users.phone as phone', 'role.name as roleName', 'package.name as Package')->get();
        $data['allPackage'] = DB::table('package')->get();
        $data['allRole'] = DB::table('role')->get();
        return view('admin.user.upgradeMember', $data);
    }

    public function upgradeMemberInner()
    {
        $data = $this->common();
        $data['tname'] = 'Upgrade Member';
        $data['userDetails'] = User::join('role', 'role.id', '=', 'users.role')->leftJoin('package', 'package.id', '=', 'users.package')->select('users.id as userId', 'users.name as userName', 'users.username as userabc', 'users.phone as phone', 'role.name as roleName', 'package.name as Package')->get();
        $data['allPackage'] = DB::table('package')->get();
        $data['allRole'] = DB::table('role')->get();
        return view('admin.user.upgradeMemberInner', $data);
    }
    public function submitUpgradeMember(Request $res, $type)
    {
        $blockedUsers = ['package', 'role'];
        if (!in_array($type, $blockedUsers)) {
            abort(404);
        }
        $user = $res->user;
        if ($type == 'package') {
            $package = $res->data;
            try {
                User::where('id', $user)->update([
                    'package' => $package
                ]);
                return response()->json(['status' => 'SUCCESS', 'message' => 'Package upgraded successfully']);
            } catch (\Illuminate\Database\QueryException $e) {
                return response()->json(['status' => 'ERROR', 'message' => 'Unknown error occured'], 500);
            }
        } else {
            $role = $res->data;
            $package = DB::table('package')->where('role', $role)->first()->id;
            try {
                User::where('id', $user)->update([
                    'role' => $role,
                    'package' => $package
                ]);
                return response()->json(['status' => 'SUCCESS', 'message' => 'Package upgraded successfully']);
            } catch (\Illuminate\Database\QueryException $e) {
                return response()->json(['status' => 'ERROR', 'message' => 'Unknown error occured'], 500);
            }
        }
    }
    public function lockAmount()
    {
        $data = $this->common();
        $data['tname'] = 'Lock user wallet';
        $data['userDetails'] = User::select('name', 'phone', 'id', 'username', 'wallet')->get();
        return view('admin.user.lockAmount', $data);
    }
    public function submitLockAmount(Request $res)
    {
        $validator = Validator::make($res->all(), [
            'amount' => 'required|numeric|gt:0',
            'user' => 'required|exists:users,id'
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first()]);
        }
        $amount = $res->amount;
        $user = $res->user;
        $userRow = User::find($user);
        if ($userRow->wallet < $amount)
            return response()->json(['status' => 'ERROR', 'message' => 'Insufficient amount in user wallet']);
        $lamount = (double) $userRow->lamount + (int) $amount;
        try {
            $this->debitEntry($userRow->id, 'LOCK-AMOUNT', "LOK" . rand(1000000000, 9999999999), $amount);
            User::where('id', $user)->update(['lamount' => $lamount]);
            return response()->json(['status' => 'SUCCESS', 'message' => 'Amount locked successfully']);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['status' => 'ERROR', 'message' => 'Unknown error occured'], 500);
        }
    }
    public function releaseLockAmount()
    {
        $data = $this->common();
        $data['tname'] = 'Release Lock Amount';
        $data['userDetails'] = User::select('name', 'phone', 'id', 'username', 'lamount')->where('lamount', '!=', 0)->get();
        return view('admin.user.releaseLockAmount', $data);
    }
    public function submitReleaseLockAmount(Request $res)
    {
        $validator = Validator::make($res->all(), [
            'amount' => 'required|numeric|gt:0',
            'user' => 'required|exists:users,id'
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first()]);
        }
        $amount = $res->amount;
        $user = $res->user;
        $userRow = User::find($user);
        if ($userRow->lamount < $amount)
            return response()->json(['status' => 'ERROR', 'message' => 'Insufficient amount in user wallet']);
        $lamount = (double) $userRow->lamount - (int) $amount;
        try {
            $this->creditEntry($userRow->id, 'RELESE-AMOUNT', 'REL-AMT' . rand(1000000000, 9999999999), $amount);
            User::where('id', $user)->update(['lamount' => $lamount]);
            return response()->json(['status' => 'SUCCESS', 'message' => 'Amount Released successfully']);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['status' => 'ERROR', 'message' => 'Unknown error occured'], 500);
        }
    }
    public function addEmployee()
    {
        $data = $this->common();
        $data['tname'] = 'Add new employee';
        return view('admin.employee.addEmployee', $data);
    }
    public function manageEmployee(Request $res)
    {

        $validator = Validator::make(json_decode($res->employeeData, true), [
            "name" => "required|string",
            "mobile" => "required|numeric|digits:10|unique:admin,phone",
            "email" => "required|email",
            "username" => "required|string|unique:admin,username",
            "password" => "required"
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first()]);
        }
        $employeeData = json_decode($res->employeeData);

        $name = $employeeData->name;
        $mobile = $employeeData->mobile;
        $email = $employeeData->email;
        $username = $employeeData->username;
        $password = $employeeData->password;
        $adminData = array(
            'name' => $name,
            'username' => $username,
            'password' => $password,
            'phone' => $mobile,
            'email' => $email,
            'profile' => 'https://flyjazz.ca/wp-content/uploads/2017/01/dummy-user-300x296.jpg'
        );
        $newRecord = AdminModel::create($adminData);
        $lastInsertedId = $newRecord->id;

        $addMember = $res->addMember ?? "0";
        $listMember = $res->listMember ?? "0";
        $userRequest = $res->userRequest ?? "0";
        $upgradeMember = $res->upgradeMember ?? "0";
        $userComplaints = $res->userComplaints ?? "0";

        $pendingProfileKyc = $res->pendingProfileKyc ?? "0";
        $profileKyc = $res->profileKyc ?? "0";
        $aepsKyc = $res->aepsKyc ?? "0";

        $accountApprovalRequest = $res->accountApprovalRequest ?? "0";
        $pendingApprovalRequest = $res->pendingApprovalRequest ?? "0";

        $wallet = $res->wallet ?? "0";
        $creditFund = $res->creditFund ?? "0";
        $debitFund = $res->debitFund ?? "0";
        $pendingFundRequest = $res->pendingFundRequest ?? "0";
        $fundRequest = $res->fundRequest ?? "0";
        $lockAmount = $res->lockAmount ?? "0";
        $releaseLockAmount = $res->releaseLockAmount ?? "0";

        $walletTransactions = $res->walletTransactions ?? "0";
        $aepsIcici = $res->aepsIcici ?? "0";
        $bbps = $res->bbps ?? "0";
        $recharge = $res->recharge ?? "0";
        $dmt = $res->dmt ?? "0";
        $payout = $res->payout ?? "0";
        $quickTransfer = $res->quickTransfer ?? "0";
        $panRegistration = $res->panRegistration ?? "0";
        $panCoupon = $res->panCoupon ?? "0";

        $pendingSupportTicket = $res->pendingSupportTicket ?? "0";
        $supportTicket = $res->supportTicket ?? "0";

        $mainSettings = $res->mainSettings ?? "0";
        $package = $res->package ?? "0";
        $commissionAndCharges = $res->commissionAndCharges ?? "0";
        $regristrationFees = $res->regristrationFees ?? "0";
        $userLoginLogs = $res->userLoginLogs ?? "0";
        $adminLoginLogs = $res->adminLoginLogs ?? "0";

        $addService = $res->addService ?? "0";
        $listService = $res->listService ?? "0";

        $companyBanks = $res->companyBanks ?? "0";
        $manageServices = $res->manageServices ?? "0";

        $addEmployee = $res->addEmployee ?? "0";
        $viewEmployee = $res->viewEmployee ?? "0";

        $insertData = array(
            'aid' => $lastInsertedId,
            "addMember" => $addMember,
            "listMember" => $listMember,
            "userRequest" => $userRequest,
            "upgradeMember" => $upgradeMember,
            "userComplaints" => $userComplaints,
            "pendingProfileKyc" => $pendingProfileKyc,
            "profileKyc" => $profileKyc,
            "aepsKyc" => $aepsKyc,
            "accountApprovalRequest" => $accountApprovalRequest,
            "pendingApprovalRequest" => $pendingApprovalRequest,
            "wallet" => $wallet,
            "creditFund" => $creditFund,
            "debitFund" => $debitFund,
            "pendingFundRequest" => $pendingFundRequest,
            "fundRequest" => $fundRequest,
            "lockAmount" => $lockAmount,
            "releaseLockAmount" => $releaseLockAmount,
            "walletTransactions" => $walletTransactions,
            "aepsIcici" => $aepsIcici,
            "bbps" => $bbps,
            "recharge" => $recharge,
            "dmt" => $dmt,
            "payout" => $payout,
            "quickTransfer" => $quickTransfer,
            "panRegistration" => $panRegistration,
            "panCoupon" => $panCoupon,
            "pendingSupportTicket" => $pendingSupportTicket,
            "supportTicket" => $supportTicket,
            "mainSettings" => $mainSettings,
            "package" => $package,
            "commissionAndCharges" => $commissionAndCharges,
            "regristrationFees" => $regristrationFees,
            "userLoginLogs" => $userLoginLogs,
            "adminLoginLogs" => $adminLoginLogs,
            "addService" => $addService,
            "listService" => $listService,
            "companyBanks" => $companyBanks,
            "manageServices" => $manageServices,
            "addEmployee" => $addEmployee,
            "viewEmployee" => $viewEmployee,
        );
        DB::table('adminvalidation')->insert($insertData);
        return response()->json(['status' => 'SUCCESS', 'message' => 'Employee Created Successfully!!']);
    }
    public function unauthorize()
    {
        $logo = DB::table('settings')->where('name', 'logo')->first()->value;
        return view('errors.403', ['logo' => $logo]);
    }
    public function viewAllEmployee()
    {
        $data = $this->common();
        $data['tname'] = 'View all Employee';
        $data['allAdmin'] = AdminModel::join('adminvalidation', 'admin.id', '=', 'adminvalidation.aid')->whereNotIn('admin.id', ['1'])->select('admin.*', 'adminvalidation.*')->get();
        return view('admin.employee.viewAllEmployee', $data);
    }
    public function adminRemoveEmployee($id)
    {
        $checkAdmin = AdminModel::find($id);
        if ($checkAdmin == "" || $checkAdmin == null)
            return response()->json(['status' => 'ERROR', 'message' => 'Invalid request']);
        $checkAdminPrevilege = DB::table('adminvalidation')->where('aid', $id)->first();
        if ($checkAdminPrevilege == "" || $checkAdminPrevilege == null)
            return response()->json(['status' => 'ERROR', 'message' => 'Invalid request']);
        DB::table('admin')->where('id', $id)->delete();
        DB::table('adminvalidation')->where('aid', $id)->delete();
        return response()->json(['status' => 'SUCCESS', 'message' => 'Employee remove successfully!!']);
    }
    public function updateEmployeePrevilege(Request $res)
    {
        $addMember = $res->addMember ?? "0";
        $listMember = $res->listMember ?? "0";
        $userRequest = $res->userRequest ?? "0";
        $upgradeMember = $res->upgradeMember ?? "0";
        $userComplaints = $res->userComplaints ?? "0";

        $pendingProfileKyc = $res->pendingProfileKyc ?? "0";
        $profileKyc = $res->profileKyc ?? "0";
        $aepsKyc = $res->aepsKyc ?? "0";

        $accountApprovalRequest = $res->accountApprovalRequest ?? "0";
        $pendingApprovalRequest = $res->pendingApprovalRequest ?? "0";

        $wallet = $res->wallet ?? "0";
        $creditFund = $res->creditFund ?? "0";
        $debitFund = $res->debitFund ?? "0";
        $pendingFundRequest = $res->pendingFundRequest ?? "0";
        $fundRequest = $res->fundRequest ?? "0";
        $lockAmount = $res->lockAmount ?? "0";
        $releaseLockAmount = $res->releaseLockAmount ?? "0";

        $walletTransactions = $res->walletTransactions ?? "0";
        $aepsIcici = $res->aepsIcici ?? "0";
        $bbps = $res->bbps ?? "0";
        $recharge = $res->recharge ?? "0";
        $dmt = $res->dmt ?? "0";
        $payout = $res->payout ?? "0";
        $quickTransfer = $res->quickTransfer ?? "0";
        $panRegistration = $res->panRegistration ?? "0";
        $panCoupon = $res->panCoupon ?? "0";

        $pendingSupportTicket = $res->pendingSupportTicket ?? "0";
        $supportTicket = $res->supportTicket ?? "0";

        $mainSettings = $res->mainSettings ?? "0";
        $package = $res->package ?? "0";
        $commissionAndCharges = $res->commissionAndCharges ?? "0";
        $regristrationFees = $res->regristrationFees ?? "0";
        $userLoginLogs = $res->userLoginLogs ?? "0";
        $adminLoginLogs = $res->adminLoginLogs ?? "0";

        $addService = $res->addService ?? "0";
        $listService = $res->listService ?? "0";

        $companyBanks = $res->companyBanks ?? "0";
        $manageServices = $res->manageServices ?? "0";

        $addEmployee = $res->addEmployee ?? "0";
        $viewEmployee = $res->viewEmployee ?? "0";

        $updateData = array(
            "addMember" => $addMember,
            "listMember" => $listMember,
            "userRequest" => $userRequest,
            "upgradeMember" => $upgradeMember,
            "userComplaints" => $userComplaints,
            "pendingProfileKyc" => $pendingProfileKyc,
            "profileKyc" => $profileKyc,
            "aepsKyc" => $aepsKyc,
            "accountApprovalRequest" => $accountApprovalRequest,
            "pendingApprovalRequest" => $pendingApprovalRequest,
            "wallet" => $wallet,
            "creditFund" => $creditFund,
            "debitFund" => $debitFund,
            "pendingFundRequest" => $pendingFundRequest,
            "fundRequest" => $fundRequest,
            "lockAmount" => $lockAmount,
            "releaseLockAmount" => $releaseLockAmount,
            "walletTransactions" => $walletTransactions,
            "aepsIcici" => $aepsIcici,
            "bbps" => $bbps,
            "recharge" => $recharge,
            "dmt" => $dmt,
            "payout" => $payout,
            "quickTransfer" => $quickTransfer,
            "panRegistration" => $panRegistration,
            "panCoupon" => $panCoupon,
            "pendingSupportTicket" => $pendingSupportTicket,
            "supportTicket" => $supportTicket,
            "mainSettings" => $mainSettings,
            "package" => $package,
            "commissionAndCharges" => $commissionAndCharges,
            "regristrationFees" => $regristrationFees,
            "userLoginLogs" => $userLoginLogs,
            "adminLoginLogs" => $adminLoginLogs,
            "addService" => $addService,
            "listService" => $listService,
            "companyBanks" => $companyBanks,
            "manageServices" => $manageServices,
            "addEmployee" => $addEmployee,
            "viewEmployee" => $viewEmployee,
        );
        DB::table('adminvalidation')->where('aid', $res->adminId)->update($updateData);
        return response()->json(['status' => 'SUCCESS', 'message' => 'Employee Previlege Update Successfully!!']);
    }
    public function changeUserStatus($type, $uid)
    {
        $blockedUsers = ['deactivate', 'activate'];
        if (!in_array($type, $blockedUsers)) {
            abort(404);
        }
        if ($type == 'deactivate') {
            $res = User::where('id', $uid)->update(['active' => 0]);
            if ($res)
                return response()->json(['status' => 'SUCCESS', 'message' => 'User Deactivated successfully']);
            return response()->json(['status' => 'ERROR', 'message' => 'Unknown error occoured']);
        } else {
            $res = User::where('id', $uid)->update(['active' => 1]);
            if ($res)
                return response()->json(['status' => 'SUCCESS', 'message' => 'User Activated successfully']);
            return response()->json(['status' => 'ERROR', 'message' => 'Unknown error occoured']);
        }
    }

    // public function checkstatus(Request $res)
    // {
    //      $txnid = $res->txnid;
    //      $getrow = DB::table('payouttxn')->where(['txnid' => $txnid, 'status' => 'PENDING']);
    //      $checkRow = $getrow->count();
    //      if($checkRow == 0){
    //          return response()->json(['status' => 'ERROR', 'message' => 'Txnid not found']);
    //      }
    //      $api_key = DB::table('settings')->where('name','api_key')->first()->value;
    //      $sendingdata = [
    //         "api_key" => $api_key,
    //         "txnid" => $txnid
    //         ];
    //     $sendingdata = json_encode($sendingdata);
    //     $url = "https://neelpe.co.in/api/service/v1/payout/status";
    //     $ress = $this->callApi($url,'POST',$sendingdata,[]);

    //     $response = json_decode($ress);

    //     if($response->status == 'FAILED' && $response->msg == "Transaction not found")
    //     {
    //         $row = $getrow->first();
    //         $data = [
    //             'status' => $response->status,
    //             'txnid' => $txnid,
    //             'amount' => $row->amount,
    //             'rrn' => 'NA',
    //             'msg' => 'Transaction Failed',
    //             'mode' => $row->mode
    //             ];
    //             $res = json_encode($data);
    //             $url = url('/')."/api/payout-callback";
    //             $result = $this->callApi($url,'POST',$res,[]); 
    //             if($result == null)
    //             {
    //                 return response()->json(['status' => 'SUCCESS', 'message' => 'Transaction Failed']);
    //             }
    //     }elseif($response->status == 'SUCCESS'){
    //         $data = [
    //             'status' => $response->info->status,
    //             'txnid' => $txnid,
    //             'amount' => $row->info->amount,
    //             'rrn' => $response->info->rrn,
    //             'msg' => $response->info->message,
    //             'mode' => $row->mode
    //             ];
    //             $res = json_encode($data);
    //             $url = url('/')."/api/payout-callback";
    //             $result = $this->callApi($url,'POST',$res,[]); 
    //             if($result == null)
    //             {
    //                 return response()->json(['status' => 'SUCCESS', 'message' => $response->msg]);
    //             }
    //     }else{
    //          return response()->json(['status' => 'ERROR', 'message' => $response->msg]);
    //     }

    // }

    public function transactionReceiptDetails($type, $txnid)
    {
        //  return $type;
        $filter = ['aeps', 'bbps', 'recharge', 'express-payout', 'money-transfer', 'payout', 'qtransfer', 'uti', 'payment-gateway'];
        if (!in_array($type, $filter))
            return response()->json(['status' => 'ERROR', 'message' => 'Invalid Type']);
        $headerData = [];
        $bodyData = [];
        switch ($type) {
            case 'aeps':
                #check fortxnid 
                try {
                    $txnData = DB::table('iaepstxn')->where('txnid', $txnid)->first();
                    if ($txnData == "" || $txnData == null)
                        return response()->json(['status' => 'ERROR', 'message' => 'Invalid transaction Id!!']);
                    $headerData['date'] = $txnData->date;
                    $headerData['type'] = $txnData->type;
                    $headerData['transaction_id'] = $txnData->txnid;
                    $headerData['txn_status'] = $txnData->status;
                    if ($txnData->type == 'CW' || $txnData->type == 'AP')
                        $bodyData['transaction_amount'] = $txnData->txnamount;
                    $bodyData['remaining_amount'] = $txnData->amount;
                    $bodyData['message'] = $txnData->message;
                    $bodyData['aadhar'] = $txnData->aadhar;
                    $bodyData['bank'] = DB::table('banks')->where('id', $txnData->bank)->first()->name ?? 'NA';
                    $bodyData['mobile'] = $txnData->mobile;
                    $bodyData['rrn'] = $txnData->rrn;
                    if ($txnData->type == 'MSI')
                        $bodyData['mini_statement'] = json_decode($txnData->response)->mini_statement ?? [];
                } catch (\PDOException $e) {
                    return response()->json(['status' => 'ERROR', 'message' => $e->getMessage()]);
                } catch (\Exception $e) {
                    return response()->json(['status' => 'ERROR', 'message' => $e->getMessage()]);
                }
                break;
            case 'bbps':
                try {
                    $txnData = DB::table('bbpstxn')->where('txnid', $txnid)->first();
                    if ($txnData == "" || $txnData == null)
                        return response()->json(['status' => 'ERROR', 'message' => 'Invalid transaction Id!!']);
                    $headerData['date'] = $txnData->date;
                    $headerData['transaction_id'] = $txnData->txnid;
                    $headerData['txn_status'] = $txnData->status;
                    $headerData['amount'] = $txnData->amount;
                    $operator = DB::table('bbpsnewop')->where('id', $txnData->boperator)->first();
                    $bodyData[$operator->displayname] = $txnData->canumber;
                    $bodyData['operator'] = $operator->name;

                } catch (\PDOException $e) {
                    return response()->json(['status' => 'ERROR', 'message' => $e->getMessage()]);
                } catch (\Exception $e) {
                    return response()->json(['status' => 'ERROR', 'message' => $e->getMessage()]);
                }
                break;
            case 'recharge':
                try {
                    $txnData = DB::table('rechargetxn')->where('txnid', $txnid)->first();
                    if ($txnData == "" || $txnData == null)
                        return response()->json(['status' => 'ERROR', 'message' => 'Invalid transaction Id!!']);
                    $headerData['date'] = $txnData->date;
                    $headerData['transaction_id'] = $txnData->txnid;
                    $headerData['txn_status'] = $txnData->status;
                    $headerData['amount'] = $txnData->amount;
                    $operator = DB::table('rechargeop')->where('id', $txnData->operator)->first();
                    $bodyData['operator'] = $operator->name;
                    $bodyData['mobile'] = $txnData->mobile;
                    $bodyData['message'] = $txnData->message;

                } catch (\PDOException $e) {
                    return response()->json(['status' => 'ERROR', 'message' => $e->getMessage()]);
                } catch (\Exception $e) {
                    return response()->json(['status' => 'ERROR', 'message' => $e->getMessage()]);
                }
                break;
            case 'money-transfer':
                try {
                    $txnData = DB::table('dmrtxn')->where('txnid', $txnid)->first();
                    if ($txnData == "" || $txnData == null)
                        return response()->json(['status' => 'ERROR', 'message' => 'Invalid transaction Id!!']);
                    $headerData['date'] = $txnData->date;
                    $headerData['transaction_id'] = $txnData->txnid;
                    $headerData['mobile'] = $txnData->mobile;
                    $headerData['txn_status'] = $txnData->status;
                    $headerData['utr'] = $txnData->utr;
                    $headerData['amount'] = $txnData->amount;
                    $headerData['mode'] = $txnData->mode;
                    $bodyData['account'] = $txnData->account;
                    $bodyData['ifsc'] = $txnData->ifsc;
                    $bodyData['name'] = $txnData->bname;
                    $bodyData['message'] = $txnData->message;
                } catch (\PDOException $e) {
                    return response()->json(['status' => 'ERROR', 'message' => $e->getMessage()]);
                } catch (\Exception $e) {
                    return response()->json(['status' => 'ERROR', 'message' => $e->getMessage()]);
                }
                break;
            case 'express-payout':
                try {
                    $txnData = DB::table('dmrtxn')->where('txnid', $txnid)->first();
                    if ($txnData == "" || $txnData == null)
                        return response()->json(['status' => 'ERROR', 'message' => 'Invalid transaction Id!!']);
                    $headerData['date'] = $txnData->date;
                    $headerData['transaction_id'] = $txnData->txnid;
                    $headerData['txn_status'] = $txnData->status;
                    $headerData['mobile'] = $txnData->mobile;
                    $headerData['utr'] = $txnData->utr;
                    $headerData['amount'] = $txnData->amount;
                    $headerData['mode'] = $txnData->mode;
                    $bodyData['account'] = $txnData->account;
                    $bodyData['ifsc'] = $txnData->ifsc;
                    $bodyData['name'] = $txnData->bname;
                    $bodyData['message'] = $txnData->message;
                } catch (\PDOException $e) {
                    return response()->json(['status' => 'ERROR', 'message' => $e->getMessage()]);
                } catch (\Exception $e) {
                    return response()->json(['status' => 'ERROR', 'message' => $e->getMessage()]);
                }
                break;
            case 'payout':
                try {
                    $txnData = DB::table('payouttxn')->where('txnid', $txnid)->first();
                    if ($txnData == "" || $txnData == null)
                        return response()->json(['status' => 'ERROR', 'message' => 'Invalid transaction Id!!']);
                    $headerData['date'] = $txnData->date;
                    $headerData['transaction_id'] = $txnData->txnid;
                    $headerData['txn_status'] = $txnData->status;
                    $headerData['utr'] = $txnData->rrn;
                    $headerData['amount'] = $txnData->amount;
                    $headerData['mode'] = $txnData->mode;
                    $bodyData['account'] = $txnData->account;
                    $bodyData['ifsc'] = $txnData->ifsc;
                    $bodyData['name'] = $txnData->bname;
                    $bodyData['message'] = $txnData->message;
                } catch (\PDOException $e) {
                    return response()->json(['status' => 'ERROR', 'message' => $e->getMessage()]);
                } catch (\Exception $e) {
                    return response()->json(['status' => 'ERROR', 'message' => $e->getMessage()]);
                }
                break;
            case 'qtransfer':
                try {
                    $txnData = DB::table('qtransfertxn')->where('txnid', $txnid)->first();
                    if ($txnData == "" || $txnData == null)
                        return response()->json(['status' => 'ERROR', 'message' => 'Invalid transaction Id!!']);
                    $headerData['date'] = $txnData->date;
                    $headerData['transaction_id'] = $txnData->txnid;
                    $headerData['txn_status'] = $txnData->status;
                    $headerData['utr'] = $txnData->rrn;
                    $headerData['amount'] = $txnData->amount;
                    $headerData['mode'] = $txnData->mode;
                    $bodyData['account'] = $txnData->account;
                    $bodyData['ifsc'] = $txnData->ifsc;
                    $bodyData['name'] = $txnData->bname;
                    $bodyData['message'] = $txnData->message;
                } catch (\PDOException $e) {
                    return response()->json(['status' => 'ERROR', 'message' => $e->getMessage()]);
                } catch (\Exception $e) {
                    return response()->json(['status' => 'ERROR', 'message' => $e->getMessage()]);
                }
                break;
            case 'payment-gateway':
                try {
                    $txnData = DB::table('pgTxn')->where('txnid', $txnid)->first();
                    if ($txnData == "" || $txnData == null)
                        return response()->json(['status' => 'ERROR', 'message' => 'Invalid transaction Id!!']);
                    $headerData['date'] = $txnData->date;
                    $headerData['transaction_id'] = $txnData->txnid;
                    $headerData['txn_status'] = $txnData->status;
                    $headerData['amount'] = $txnData->amount;
                    $headerData['type'] = $txnData->type;
                    $bodyData['vpa'] = $txnData->vpa;
                    $bodyData['name'] = $txnData->name;
                    $bodyData['message'] = $txnData->message;
                } catch (\PDOException $e) {
                    return response()->json(['status' => 'ERROR', 'message' => $e->getMessage()]);
                } catch (\Exception $e) {
                    return response()->json(['status' => 'ERROR', 'message' => $e->getMessage()]);
                }
                break;
        }
        $logo = DB::table('settings')->where('name', 'logo')->first()->value;
        $support = DB::table('settings')->where('name', 'noreplymail')->first()->value;
        $data = ['headerData' => $headerData, 'bodyData' => $bodyData, 'logo' => $logo, 'support' => $support];
        return response()->json(['status' => 'SUCCESS', 'message' => 'Receipt Generated Successfully!!', 'view' => view('receipt.allReceipt', $data)->render()]);
    }

    function itrform($service_id)
    {
        Paginator::useBootstrapFive();
        $service_entity = \App\Models\Vs_Service::where('id', $service_id)->first();
        $entities = \App\Models\ServiceForm::with('User:id,name,email,phone')->where('service_id', $service_id)->select('id', 'itr_user_name', 'firm_name', 'random_id', 'itr_email', 'itr_mobile', 'status', 'user_id')->paginate(10);
        $title = DB::table('settings')->where('name', 'title')->first()->value;
        $logo = DB::table('settings')->where('name', 'logo')->first()->value;
        $fav = DB::table('settings')->where('name', 'favicon')->first()->value;
        $dName = $wordsArray = explode(' ', $title);
        $dName = $wordsArray[0];
        $tname = 'Service';
        return view('admin.Service_Forms.index', compact('service_entity', 'service_id', 'entities', 'title', 'logo', 'fav', 'dName', 'tname'));
        // return $this->pview(view('partner.Service_Forms.index',compact('service_entity','service_id','entities')));

    }
    public function upgradeOwner()
    {
        $data = $this->common();
        $data['tname'] = 'Upgrad Owner';
        $data['userDetails'] = User::select('users.id as userId', 'users.name as userName', 'users.username as userabc', 'users.phone as phone')->where('role', '!=', '1')->get();
        $data['allRole'] = DB::table('role')->get();
        return view('admin.user.upgradeOwner', $data);
    }

    public function upgradeOwnerInner()
    {
        $data = $this->common();
        $data['tname'] = 'Upgrad Owner';
        $data['userDetails'] = User::select('users.id as userId', 'users.name as userName', 'users.username as userabc', 'users.phone as phone')->where('role', '!=', '1')->get();
        $data['allRole'] = DB::table('role')->get();
        return view('admin.user.upgradeOwnerInner', $data);
    }
    public function getOwner($id)
    {
        $html = '<option value="">Select Owner</option>';
        $ownerName = '';
        $userData = User::select('role', 'owner')->where('id', $id)->first();
        if ($userData) {
            $allRole = DB::table('role')->where('id', '<', $userData->role)->get();
            foreach ($allRole as $val) {
                $userDetails = User::select('users.id as userId', 'users.name as userName', 'owner')->where('role', $val->id)->where('id', '!=', $userData->owner)->get();
                if (count($userDetails)) {
                    $html .= '<optgroup label="' . $val->name . '">';
                    foreach ($userDetails as $user) {
                        $html .= '<option value="' . $user->userId . '">' . $user->userName . '</option>';
                    }
                    $html .= '</optgroup>';
                }
            }
            $ownerDetail = User::select('users.id as userId', 'users.name as userName')->where('id', $userData->owner)->first();
            $ownerName = (isset($ownerDetail->userName) ? $ownerDetail->userName : '');
        }
        return response()->json(['html' => $html, 'owner' => $ownerName]);
    }
    public function submitUpgradeOwner(Request $res)
    {
        $user = $res->user;
        $owner = $res->data;
        try {
            User::where('id', $user)->update([
                'owner' => $owner
            ]);
            return response()->json(['status' => 'SUCCESS', 'message' => 'Owner upgraded successfully']);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['status' => 'ERROR', 'message' => 'Unknown error occured'], 500);
        }
    }

    public function addProduct()
    {
        $data = $this->common();
        $data['tname'] = 'Add Product';
        $data['product'] = DB::table('products')->get();
        return view('admin.product.product', $data);
    }

    public function submitProduct(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->first();
            return response()->json(['status' => 'ERROR', 'message' => $errors], 200);
        }

        $filePath = $this->fileUpload("product", $request->file('image'));

        $insertData = [
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'image' => $filePath,
            'created_at' => now(),
        ];

        $result = DB::table('products')->insert($insertData);

        if ($result) {
            return response()->json(['status' => 'SUCCESS', 'message' => 'Product added successfully']);
        } else {
            return response()->json(['status' => 'ERROR', 'message' => 'Something went wrong']);
        }
    }

    public function productlist()
    {
        $data = $this->common();
        $data['tname'] = 'Product list';
        $data['product'] = DB::table('products')->get();
        return view('admin.product.productlist', $data);
    }
    public function productupdate(Request $request, $type, $id)
    {
        $blockedUsers = ['delete', 'update'];

        if (!in_array($type, $blockedUsers)) {
            return view('errors.admin404');
        }

        if ($type === 'delete') {
            $res = DB::table('products')->where('id', $id)->delete();

            if ($res) {
                return response()->json(['status' => 'SUCCESS', 'message' => 'Product item deleted successfully']);
            }
            return response()->json(['status' => 'ERROR', 'message' => 'Unknown error occurred']);
        }

        $existingProduct = DB::table('products')->where('id', $id)->first();

        $name = $request->input('name');
        $description = $request->input('description');
        $price = $request->input('price');

        $filePath = $existingProduct->image;
        if ($request->hasFile('image1')) {
            $file = $request->file('image1');
            $filePath = $this->fileupdateUpload($file, 'product');
        }

        $data = [
            'name' => $name,
            'description' => $description,
            'price' => $price,
            'image' => $filePath,
        ];
        $res = DB::table('products')->where('id', $id)->update($data);

        if ($res) {
            return response()->json(['status' => 'SUCCESS', 'message' => 'Product item updated successfully']);
        }
        return response()->json(['status' => 'ERROR', 'message' => 'Unknown error occurred']);
    }

    public function orderlist()
    {
        $orders = DB::table('order')->get();

        foreach ($orders as $order) {
            $order->product = DB::table('products')->where('id', $order->product_id)->first();
        }

        $data = $this->common();
        $data['orders'] = $orders;
        $data['tname'] = 'Order List';

        return view('admin.product.orderlist', $data);


    }





    public function invoice()
    {
        $data['tname'] = 'invoice';
        $data['invoive'] = DB::table('products')->get();
        $userlist = DB::table('users')->get();
        $title = DB::table('settings')->where('name', 'title')->first()->value;
        $logo = DB::table('settings')->where('name', 'logo')->first()->value;
        $fav = DB::table('settings')->where('name', 'favicon')->first()->value;

        $dName = explode(' ', $title)[0];
        return view('admin.invoice.invoice', [
            'data' => $data,
            'rdata' => "",
            'pdata' => "",
            'dmtdata' => "",
            'qtdata' => "",
            'bdata' => "",
            'logo' => $logo,
            'title' => $title,
            'dName' => $dName,
            'fav' => $fav,
            'userlist' => $userlist
        ]);
    }


    public function pglist()
    {
        $pglist = DB::table('pg_list')->where('active', 0)->get();
        // dd($pglist);
        $newpglist = DB::table('new_pg_list')->get();
        $data = $this->common();
        $data['pg_list'] = $pglist;
        $data['pg_list_2'] = $newpglist;
        $data['tname'] = 'pg List';
        return view('admin.user.pglist', $data);


    }

    public function getPgCharges($pg_id)
    {

        $pg = DB::table('pg_cardwise')->where('pg_id', $pg_id)->first();
        if ($pg) {
            return response()->json([
                'user_id' => $pg->card_name,
                'limit' => $pg->charges
            ]);
        }

        return response()->json(['error' => 'PG not found'], 404);
    }

    public function updatePgCharges(Request $request)
    {
        $pg = DB::table('pg_cardwise')->where('pg_id', $request->pg_id)->first();

        if ($pg) {
            DB::table('pg_cardwise')
                ->where('pg_id', $request->pg_id)
                ->update([
                    'charges' => $request->charges,
                    'charges_type' => $request->chty

                ]);

            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 400);
    }



    public function pglistupdateStatus($id)
    {
        try {
            // Get current status
            $currentStatus = DB::table('pg_list')->where('id', $id)->value('status');
            // dd($currentStatus);
            $newStatus = ($currentStatus == "1") ? "0" : "1";

            DB::table('pg_list')
                ->where('id', $id)
                ->update(['status' => $newStatus]);

            return response()->json([
                'success' => true,
                'new_status' => $newStatus,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating status: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function pgNewupdateStatus($id)
    {
        try {
            // Get current status
            $currentStatus = DB::table('new_pg_list')->where('pg_id', $id)->value('status');

            $newStatus = ($currentStatus == "1") ? "0" : "1";

            DB::table('new_pg_list')
                ->where('pg_id', $id)
                ->update(['status' => $newStatus]);

            return response()->json([
                'success' => true,
                'new_status' => $newStatus,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating status: ' . $e->getMessage(),
            ], 500);
        }
    }


    // ppi Wallet

    public function ppikCharges($id)
    {
        $data = ['id' => $id];
        $validator = Validator::make($data, [
            'id' => 'exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first()]);
        }

        // Change get() to first()
        $userCharges = DB::table('ppiuserkyccharges')->where('user_id', $id)->first();

        $data = $this->common();

        $data['tname'] = 'UserCharges';
        $data['uid'] = $id;
        $data['usercharges'] = $userCharges;

        return view('admin.ppi.userWisekycCharge', $data);
    }
    public function ppiuserkChargeSave(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ppi_kcharges' => 'required',
            'ppi_charges_type' => 'required',
            'ppi_status' => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->first();
            return response()->json(['status' => 'ERROR', 'message' => $errors], 200);
        }
        $data = [
            'user_id' => $request->user_id,
            'charges' => $request->ppi_kcharges,
            'type' => $request->ppi_charges_type,
            'status' => $request->ppi_status,

            'created_at' => now(),
        ];
        $result = DB::table('ppiuserkyccharges')->updateOrInsert(
            ['user_id' => $request->user_id],
            $data
        );

        if ($result) {
            return response()->json(['status' => 'SUCCESS', 'message' => 'Kyc  Charges added/updated successfully']);
        } else {
            return response()->json(['status' => 'ERROR', 'message' => 'Something went wrong']);
        }
    }

    public function dmtUserCharge($id)
    {
        $data = ['id' => $id];
        $validator = Validator::make($data, [
            'id' => 'exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first()]);
        }

        $userCharges = DB::table('dmtcharge')->where('user_id', $id)->get();
        $acountverifyC = DB::table('dmtaverify')->where('user_id', $id)->first();


        $data = $this->common();

        $data['tname'] = 'UserCharges';
        $data['uid'] = $id;
        $data['ppiuserCharges'] = $userCharges;
        $data['acountverifyC'] = $acountverifyC;


        // Return the view with the data passed to it
        return view('admin.dmt.ppiuserCharges', $data);
    }





    public function ppiUserCharge($id)
    {
        $data = ['id' => $id];
        $validator = Validator::make($data, [
            'id' => 'exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first()]);
        }

        $userCharges = DB::table('ppiusercharges')->where('user_id', $id)->get();
        $acountverifyC = DB::table('ppiaverify')->where('user_id', $id)->first();


        $data = $this->common();

        $data['tname'] = 'UserCharges';
        $data['uid'] = $id;
        $data['ppiuserCharges'] = $userCharges;
        $data['acountverifyC'] = $acountverifyC;


        // Return the view with the data passed to it
        return view('admin.ppi.ppiuserCharges', $data);
    }

    public function ppiAccountCharge(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'acharges' => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->first();
            return response()->json(['status' => 'ERROR', 'message' => $errors], 200);
        }
        $data = [
            'user_id' => $request->user_id,
            'charges' => $request->acharges,
            'created_at' => now(),
        ];
        $result = DB::table('ppiaverify')->updateOrInsert(
            ['user_id' => $request->user_id],
            $data
        );

        if ($result) {
            return response()->json(['status' => 'SUCCESS', 'message' => 'Account verif Charges added/updated successfully']);
        } else {
            return response()->json(['status' => 'ERROR', 'message' => 'Something went wrong']);
        }
    }
    public function dmtAccountCharge(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'acharges' => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->first();
            return response()->json(['status' => 'ERROR', 'message' => $errors], 200);
        }
        $data = [
            'user_id' => $request->user_id,
            'charges' => $request->acharges,
            'created_at' => now(),
        ];
        $result = DB::table('dmtaverify')->updateOrInsert(
            ['user_id' => $request->user_id],
            $data
        );

        if ($result) {
            return response()->json(['status' => 'SUCCESS', 'message' => 'Account verif Charges added/updated successfully']);
        } else {
            return response()->json(['status' => 'ERROR', 'message' => 'Something went wrong']);
        }
    }




    public function AddppiuCharge(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'from' => 'required|array',
            'from.*' => 'required|numeric|min:0',
            'to' => 'required|array',
            'to.*' => 'required|numeric|min:0',
            'charges' => 'required|array',
            'charges.*' => 'required|numeric|min:0',
            'status' => 'required|array',
            'status.*' => 'required|in:active,inactive',
            'type' => 'required|array',
            'type.*' => 'required|in:flat,present',
            'ppi_charges_id' => 'nullable|array',
            'ppi_charges_id.*' => 'nullable|numeric',
            'user_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'ERROR',
                'message' => $validator->errors()->first(),
            ]);
        }

        $from = $request->input('from');
        $to = $request->input('to');
        $charges = $request->input('charges');
        $status = $request->input('status');
        $type = $request->input('type');
        $ppi_charges_id = $request->input('ppi_charges_id', []);
        $user_id = $request->input('user_id');

        $count = count($from);
        if (
            $count !== count($to) || $count !== count($charges) ||
            $count !== count($status) || $count !== count($type)
        ) {
            return response()->json([
                'status' => 'ERROR',
                'message' => 'Input array lengths do not match.',
            ]);
        }

        for ($i = 0; $i < $count; $i++) {
            $data = [
                'user_id' => $user_id,
                'from' => $from[$i],
                'to' => $to[$i],
                'charges' => $charges[$i],
                'status' => $status[$i],
                'type' => $type[$i],
                'updated_at' => now(),
            ];

            if (!empty($ppi_charges_id[$i])) {
                // Update existing record
                DB::table('ppiusercharges')->where('id', $ppi_charges_id[$i])->update($data);
            } else {
                // Insert new record
                $data['created_at'] = now();
                DB::table('ppiusercharges')->insert($data);
            }
        }

        return response()->json([
            'status' => 'SUCCESS',
            'message' => 'PPI Charges added/updated successfully.',
        ]);
    }



    public function AdddmtuCharge(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'from' => 'required|array',
            'from.*' => 'required|numeric|min:0',
            'to' => 'required|array',
            'to.*' => 'required|numeric|min:0',
            'charges' => 'required|array',
            'charges.*' => 'required|numeric|min:0',
            'status' => 'required|array',
            'status.*' => 'required|in:active,inactive',
            'type' => 'required|array',
            'type.*' => 'required|in:flat,present',
            'ppi_charges_id' => 'nullable|array',
            'ppi_charges_id.*' => 'nullable|numeric',
            'user_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'ERROR',
                'message' => $validator->errors()->first(),
            ]);
        }

        $from = $request->input('from');
        $to = $request->input('to');
        $charges = $request->input('charges');
        $status = $request->input('status');
        $type = $request->input('type');
        $ppi_charges_id = $request->input('ppi_charges_id', []);
        $user_id = $request->input('user_id');

        $count = count($from);
        if (
            $count !== count($to) || $count !== count($charges) ||
            $count !== count($status) || $count !== count($type)
        ) {
            return response()->json([
                'status' => 'ERROR',
                'message' => 'Input array lengths do not match.',
            ]);
        }

        for ($i = 0; $i < $count; $i++) {
            $data = [
                'user_id' => $user_id,
                'froma' => $from[$i],
                'toa' => $to[$i],
                'charges' => $charges[$i],
                'status' => $status[$i],
                'type' => $type[$i],
                'updated_at' => now(),
            ];

            if (!empty($ppi_charges_id[$i])) {
                // Update existing record
                DB::table('dmtcharge')->where('id', $ppi_charges_id[$i])->update($data);
            } else {
                // Insert new record
                $data['created_at'] = now();
                DB::table('dmtcharge')->insert($data);
            }
        }

        return response()->json([
            'status' => 'SUCCESS',
            'message' => 'DMT Charges added/updated successfully.',
        ]);
    }

    public function deletePpiCharge(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:ppiusercharges,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first()]);
        }

        $charge = DB::table('ppiusercharges')->where('id', $request->id)->first();

        if ($charge) {
            DB::table('ppiusercharges')->where('id', $request->id)->delete();
            return response()->json(['status' => 'SUCCESS', 'message' => 'Charge removed successfully!']);
        } else {
            return response()->json(['status' => 'ERROR', 'message' => 'Charge not found']);
        }
    }



    public function deleteadvCharge(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:advmtb_charges,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first()]);
        }

        $charge = DB::table('advmtb_charges')->where('id', $request->id)->first();

        if ($charge) {
            DB::table('advmtb_charges')->where('id', $request->id)->delete();
            return response()->json(['status' => 'SUCCESS', 'message' => 'Charge removed successfully!']);
        } else {
            return response()->json(['status' => 'ERROR', 'message' => 'Charge not found']);
        }
    }

    public function deleteaepsCharge(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:aeps_charges,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first()]);
        }

        $charge = DB::table('aeps_charges')->where('id', $request->id)->first();

        if ($charge) {
            DB::table('aeps_charges')->where('id', $request->id)->delete();
            return response()->json(['status' => 'SUCCESS', 'message' => 'Charge removed successfully!']);
        } else {
            return response()->json(['status' => 'ERROR', 'message' => 'Charge not found']);
        }
    }





    // payout kyc charge 

    public function KycPayoutCharge($id)
    {
        $data = ['id' => $id];
        $validator = Validator::make($data, [
            'id' => 'exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first()]);
        }

        $userCharges = DB::table('KycPayoutCharges')->where('user_id', $id)->get();
        $acountverifyC = DB::table('kycPayoutAverify')->where('user_id', $id)->first();


        $data = $this->common();

        $data['tname'] = 'UserCharges';
        $data['uid'] = $id;
        $data['ppiuserCharges'] = $userCharges;
        $data['acountverifyC'] = $acountverifyC;
        return view('admin.kycpayout.index', $data);
    }


    public function kycpayoutCharges(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'form' => 'required|array',
            'to' => 'required|array',
            'status' => 'required|array',
            'charges' => 'required|array',
            'type' => 'required|array',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->first();
            return response()->json(['status' => 'ERROR', 'message' => $errors], 200);
        }

        $user_id = $request->user_id;
        $forms = $request->form;
        $tos = $request->to;
        $charges = $request->charges;
        $statuses = $request->status;
        $types = $request->type;

        foreach ($forms as $index => $form) {
            $data = [
                'user_id' => $user_id,
                'from' => $form,
                'to' => $tos[$index],
                'charges' => $charges[$index],
                'status' => $statuses[$index],
                'type' => $types[$index],
                'created_at' => now(),
                'updated_at' => now(),
            ];

            DB::table('KycPayoutCharges')->updateOrInsert(
                ['user_id' => $user_id, 'from' => $form],
                $data
            );
        }

        return response()->json(['status' => 'SUCCESS', 'message' => 'Kyc Payout Charges added/updated successfully']);
    }

    public function deletepayotKycCharge(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:KycPayoutCharges,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'ERROR', 'message' => $validator->errors()->first()]);
        }

        $charge = DB::table('KycPayoutCharges')->where('id', $request->id)->first();

        if ($charge) {
            DB::table('KycPayoutCharges')->where('id', $request->id)->delete();
            return response()->json(['status' => 'SUCCESS', 'message' => 'Charge removed successfully!']);
        } else {
            return response()->json(['status' => 'ERROR', 'message' => 'Charge not found']);
        }
    }



    public function kycpAccountCharge(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'acharges' => 'required',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->first();
            return response()->json(['status' => 'ERROR', 'message' => $errors], 200);
        }
        $data = [
            'user_id' => $request->user_id,
            'charges' => $request->acharges,
            'created_at' => now(),
        ];
        $result = DB::table('kycPayoutAverify')->updateOrInsert(
            ['user_id' => $request->user_id],
            $data
        );

        if ($result) {
            return response()->json(['status' => 'SUCCESS', 'message' => 'Account verif Charges added/updated successfully']);
        } else {
            return response()->json(['status' => 'ERROR', 'message' => 'Something went wrong']);
        }
    }

    public function PgSwitching()
    {
        $pgcard = DB::table('pg_cardwise')->where('status', '1')->get();

        $pglist = DB::table('pg_list')->where('status', 0)->get();

        $data = $this->common();
        $data['tname'] = 'Pg-Switching';
        $data['card'] = $pgcard;
        $data['pglist'] = $pglist;

        // Returning the view with the data
        return view('admin.PgSwitching.index', $data);
    }


    // public function updatePg(Request $request)
// {
//     if (!$request->has('pg_ids')) {
//         return response()->json(['message' => 'No PG data received'], 400);
//     }

    //     foreach ($request->pg_ids as $cardId => $pgListIds) {
//         $pgIdsJson = json_encode($pgListIds); 

    //         $card = DB::table('pg_cardwise')->where('id', $cardId)->first();

    //         if ($card && isset($card->card_name)) {
//             $cardName = $card->card_name;

    //             DB::table('pg_cardwise')
//                 ->where('id', $cardId)
//                 ->update([
//                     'pg_id' => $pgIdsJson
//                 ]);

    //             DB::table('pg_charges_users')
//                 ->where('card_name', $cardName)
//                 ->update([
//                     'pg_id' => $pgIdsJson
//                 ]);
//         }
//     }

    //     return response()->json(['message' => 'PG IDs updated successfully']);
// }

    public function updatePg(Request $request)
    {
        if (!$request->has('pg_ids')) {
            return response()->json(['message' => 'No PG data received'], 400);
        }

        foreach ($request->pg_ids as $cardId => $pgListIds) {
            // Normalize pg_id value: save as string if only one, array JSON if multiple
            $pgIdToSave = is_array($pgListIds) && count($pgListIds) === 1
                ? $pgListIds[0]
                : json_encode($pgListIds);

            $card = DB::table('pg_cardwise')->where('id', $cardId)->first();

            if ($card && isset($card->card_name)) {
                $cardName = $card->card_name;

                DB::table('pg_cardwise')
                    ->where('id', $cardId)
                    ->update([
                        'pg_id' => $pgIdToSave
                    ]);

                DB::table('pg_charges_users')
                    ->where('card_name', $cardName)
                    ->update([
                        'pg_id' => $pgIdToSave
                    ]);
            }
        }

        return response()->json(['message' => 'PG IDs updated successfully']);
    }




    public function NewCreatePg()
    {

        $data = $this->common();
        $data['tname'] = 'New-Pg-Add';
        // dd($data);

        // Returning the view with the data
        return view('admin.user.AddNewpg', $data);
    }


    public function newsavepg(Request $request)
    {
        // Validate the request
        $request->validate([
            'pgname' => 'required',
            'pgcode' => 'required',
        ]);

        DB::table('pg_list')->insert([
            'pg_name' => $request->pgname,
            'pgcode' => $request->pgcode,
            'status' => 0,
            'active' => 0,
            'created_at' => now(),
        ]);

        return redirect()->back()->with('success', 'PG saved successfully!');
    }

























}