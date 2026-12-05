<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Carbon\Carbon;
use App\Models\User;

class Transactions extends Controller
{
    public function __construct()
    {
        if (session('uid') == null) {
            return redirect()->to('/');
        }
    }


    public function index(Request $res, $type)
    {
        $title = DB::table('settings')->where('name', 'title')->first()->value;
        $logo = DB::table('settings')->where('name', 'logo')->first()->value;
        $uid = session('uid');
        $userData = DB::table('users')->where('id', $uid)->first();

        $data = ['title' => $title, 'logo' => $logo, 'aepswalletBalance' => $userData->aepsWallet];
        $data['type'] = $type;
        // dd($data);
        switch ($type) {
            case 'aeps':
                $data['header'] = 'AEPS Transactions History';
                return view('transactions.transactions', $data);
                break;
            case 'apesWallet':
                $data['header'] = 'AEPS Wallet Transactions History';
                return view('transactions.transactions', $data);
                break;
            case 'money-transfer':
                $data['header'] = 'DMT Transactions History';
                return view('transactions.transactions', $data);
                break;
            case 'qtransfer':
                $data['header'] = 'Quick Transfer Transactions History';
                return view('transactions.transactions', $data);
                break;
            case 'MTB':
                $data['header'] = 'MTB Transactions History';
                return view('transactions.transactions', $data);
                break;

            case 'advexpress':
                $data['header'] = 'Adv Express  Transactions History';
                return view('transactions.advtransactions', $data);
                break;

            case 'creditcard':
                $data['header'] = 'Credit Card  Transactions History';
                return view('transactions.creditcardtransition', $data);
                break;


            case 'recharge':
                $data['header'] = 'Recharge Transactions History';
                return view('transactions.transactions', $data);
                break;
            case 'bbps':
                $data['header'] = 'BBPS Transactions History';
                return view('transactions.transactions', $data);
                break;
            case 'uti-coupan':
                $data['header'] = 'Uti Coupan Transactions History';
                return view('transactions.transactions', $data);
                break;
            case 'wallet':
                $data['header'] = 'Wallet Transactions History';
                return view('transactions.transactions', $data);
                break;

            case 'wallet-credit':
                $data['header'] = 'Wallet-credit Transactions History';
                return view('transactions.transactions', $data);
                break;
            case 'wallet-debit':
                $data['header'] = 'Wallet-debit Transactions History';
                return view('transactions.transactions', $data);
                break;
            case 'wallet-to-wallet':
                $data['header'] = 'Wallet To Wallet Transactions History';
                return view('transactions.transactions', $data);
                break;
            case 'sreport':
                $data['header'] = 'Kyc Wallet Transactions History';
                return view('transactions.transactions', $data);
                break;
            case 'Transfer':
                $data['header'] = 'Transfer AEPS to Main Wallet';
                return view('transactions.transactions', $data);
                break;

            case 'topup':
                $data['header'] = 'Topup Transactions History';
                return view('transactions.transactions', $data);
                break;

            case 'Wallet-Refill-byPG':
                $data['header'] = 'Wallet-Refill-byPG Transactions History';
                return view('transactions.transactions', $data);
                break;
            case 'ppi':
                $data['header'] = 'PPi Wallet Transactions History';
                return view('transactions.transactions', $data);
                break;

            default:
                return view('errors.404');

        }
    }
    public function fetch(Request $res, $type)
    {
        $uid = session('uid');
        $usersData = DB::table('users')->where('id', $uid)->first();
        $from = Carbon::parse($res->from)->startOfDay()->format('Y-m-d H:i:s');
        $to = Carbon::parse($res->to)->endOfDay()->format('Y-m-d H:i:s');


        $amountTo = $res->amountTo;
        $amountFrom = $res->amountFrom;
        $orderType = $res->orderType;
        $txnType = $res->txnType;
        if ($orderType == 1)
            $orderType = 'desc';
        else
            $orderType = 'asc';
        switch ($type) {

            case 'apesWallet':
                $txnData = DB::table('wallet')
                    ->join('users', 'users.id', '=', 'wallet.uid')
                    ->select('wallet.*', 'users.username')->whereBetween('date', [$from, $to])->where('uid', $uid)->where('wallet.type', 'Transfer')->get();
                if ($txnData->count() == 0) {
                    return response()->json(['status' => 'SUCCESS', 'message' => 'No Transaction found!!', 'view' => ""]);
                }
                return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('transactions.type.apeswallet', ['txnData' => $txnData])->render()]);
                break;


            case 'aeps':
                $txnD = DB::table('iaepstxn')->whereBetween('date', [$from, $to])->where('uid', $uid)->orderBy('id', $orderType);
                if ($txnType != '1') {
                    $txnD->where('status', $txnType);
                }
                $txnData = $txnD->get();
                if ($txnData->count() == 0)
                    return response()->json(['status' => 'SUCCESS', 'message' => 'No Transaction found!!', 'view' => ""]);
                foreach ($txnData as $tData) {
                    $tData->bank = DB::table('banks')->where('id', $tData->bank)->first()->name;
                    if ($tData->type == 'CW' || $tData->type == 'AP')
                        $tData->amount = $tData->txnamount;
                }
                return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('transactions.type.aeps', ['txnData' => $txnData])->render()]);
                break;
            case 'money-transfer':
                $txnD = DB::table('dmrtxn')->whereBetween('date', [$from, $to])->where('uid', $uid)->orderBy('id', $orderType);

                if ($txnType != '1') {
                    $txnD->where('status', $txnType);
                }
                $txnData = $txnD->get();

                if ($txnData->count() == 0)
                    return response()->json(['status' => 'SUCCESS', 'message' => 'No Transaction found!!', 'view' => ""]);
                return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('transactions.type.dmt', ['txnData' => $txnData])->render()]);
                break;
            case 'qtransfer':
                $txnD = DB::table('qtransfertxn')->whereBetween('date', [$from, $to])->where('uid', $uid)->orderBy('id', $orderType);
                if ($txnType != '1') {
                    $txnD->where('status', $txnType);
                }
                $txnData = $txnD->get();
                if ($txnData->count() == 0)
                    return response()->json(['status' => 'SUCCESS', 'message' => 'No Transaction found!!', 'view' => ""]);
                return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('transactions.type.qtransfer', ['txnData' => $txnData])->render()]);
                break;

            case 'MTB':
                $txnD = DB::table('movetobanktxn as t')
                    ->join('movetobankaccount as a', 't.account', '=', 'a.account')
                    ->where('a.uid', $uid)
                    ->whereBetween('t.date', [$from, $to])
                    ->orderBy('t.id', 'desc');

                if ($txnType != '1') {
                    $txnD->where('t.status', $txnType);
                }

                $txnData = $txnD->select('t.*', 'a.mobile')->get();
                if ($txnData->count() == 0) {
                    return response()->json([
                        'status' => 'SUCCESS',
                        'message' => 'No Transaction found!!',
                        'view' => ""
                    ]);
                }

                return response()->json([
                    'status' => 'SUCCESS',
                    'message' => 'Transactions found!',
                    'view' => view('transactions.type.payout', ['txnData' => $txnData])->render()
                ]);
                break;





            case 'advexpress':
                $orderRefNo = $res->orderRefNo;
                $accountNo = $res->accountNo;


                $txnQuery = DB::table('adv_payout_txn_report as t')
                    ->where('t.userId', $uid)
                    ->whereBetween('t.txn_date', [$from, $to])
                    ->orderBy('t.id', 'desc');

                if (!empty($txnType)) {
                    $txnQuery->where('t.txnStatus', $txnType);
                }

                if (!empty($orderRefNo)) {
                    $txnQuery->where('t.orderRefNo', $orderRefNo);
                }
                if (!empty($accountNo)) {
                    $txnQuery->where('t.accountNo', $accountNo);
                }



                $txnData = $txnQuery->select('t.*')->get();

                if ($txnData->isEmpty()) {
                    return response()->json([
                        'status' => 'SUCCESS',
                        'message' => 'No Transaction found!!',
                        'view' => ""
                    ]);
                }

                return response()->json([
                    'status' => 'SUCCESS',
                    'message' => 'Transactions found!',
                    'view' => view('transactions.type.advpayout', ['txnData' => $txnData])->render()
                ]);
                break;




            case 'creditcard':
                $orderRefNo = $res->orderRefNo;
                $accountNo = $res->accountNo;


                $txnQuery = DB::table('adv_credit_card_txn_report as t')
                    ->where('t.userId', $uid)
                    ->whereBetween('t.txn_date', [$from, $to])
                    ->orderBy('t.id', 'desc');

                if (!empty($txnType)) {
                    $txnQuery->where('t.txnStatus', $txnType);
                }

                if (!empty($orderRefNo)) {
                    $txnQuery->where('t.orderRefNo', $orderRefNo);
                }
                if (!empty($accountNo)) {
                    $txnQuery->where('t.accountNo', $accountNo);
                }



                $txnData = $txnQuery->select('t.*')->get();

                if ($txnData->isEmpty()) {
                    return response()->json([
                        'status' => 'SUCCESS',
                        'message' => 'No Transaction found!!',
                        'view' => ""
                    ]);
                }

                return response()->json([
                    'status' => 'SUCCESS',
                    'message' => 'Transactions found!',
                    'view' => view('transactions.type.creditcard', ['txnData' => $txnData])->render()
                ]);
                break;
            case 'recharge':
                $txnD = DB::table('rechargetxn')->whereBetween('date', [$from, $to])->where('uid', $uid)->orderBy('id', $orderType);
                if ($txnType != '1') {
                    $txnD->where('status', $txnType);
                }
                $txnData = $txnD->get();

                if ($txnData->count() == 0)
                    return response()->json(['status' => 'SUCCESS', 'message' => 'No Transaction found!!', 'view' => ""]);
                // foreach ($txnData as $tData) {
                //     $tData->operator = DB::table('rechargeop')->where('id', $tData->operator)->first()->name;
                // }
                // foreach ($txnData as $tData) {
                //     // dd($txnData);
                //     $op = DB::table('rechargeop')
                //         ->where('id', $tData->operator)
                //         ->first();

                //     // if (!$op) {
                //     //     dd($tData->operator);
                //     // }

                //     $tData->operator = $op->name;
                // }

                foreach ($txnData as $tData) {

                    // operator already there
                    if (!is_numeric($tData->operator)) {
                        continue;
                    }

                    //check with rechargeop table 
                    $op = DB::table('rechargeop')
                        ->where('id', $tData->operator)
                        ->first();

                    if ($op) {
                        $tData->operator = $op->name;
                        continue;
                    }

                
                    $op = DB::table('tbl_operator')
                        ->where('id', $tData->operator)
                        ->first();

                    if ($op) {
                        $tData->operator = $op->operator_name;
                    } else {
                        $tData->operator = 'Unknown';
                    }
                }
                return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('transactions.type.recharge', ['txnData' => $txnData])->render()]);
                break;

            case 'bbps':
                $txnD = DB::table('bbpstxn')->whereBetween('date', [$from, $to])->where('uid', $uid)->orderBy('id', $orderType);
                if ($txnType != '1') {
                    $txnD->where('status', $txnType);
                }
                $txnData = $txnD->get();
                if ($txnData->count() == 0)
                    return response()->json(['status' => 'SUCCESS', 'message' => 'No Transaction found!!', 'view' => ""]);
                // foreach ($txnData as $tData) {
                //     $tData->boperator = DB::table('bbpsnewop')->where('id', $tData->boperator)->first()->name;
                // }
                foreach ($txnData as $tData) {

                    $tData->boperator =
                        DB::table('bbps_all_billers')
                            ->where('id', $tData->boperator)
                            ->value('biller_name') ?? 'Unknown';
                }
                return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('transactions.type.bbps', ['txnData' => $txnData])->render()]);
                break;
            case 'uti-coupan':
                $txnD = DB::table('pancoupontxn')->whereBetween('date', [$from, $to])->where('uid', $uid)->orderBy('id', $orderType);
                if ($txnType != '1') {
                    $txnD->where('status', $txnType);
                }
                $txnData = $txnD->get();
                if ($txnData->count() == 0)
                    return response()->json(['status' => 'SUCCESS', 'message' => 'No Transaction found!!', 'view' => ""]);
                return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('transactions.type.uti', ['txnData' => $txnData])->render()]);
                break;
            case 'wallet':
                $txnData = DB::table('wallet')
                    ->join('users', 'users.id', '=', 'wallet.uid')
                    ->select('wallet.*', 'users.username')
                    ->whereBetween('date', [$from, $to])
                    ->where('uid', $uid)
                    ->whereNotIn('type', ['DMT-WALLET-MONEY-V2', 'PPI-WALLET-Transaction'])
                    ->get();

                if ($txnData->count() == 0) {
                    return response()->json([
                        'status' => 'SUCCESS',
                        'message' => 'No Transaction found!!',
                        'view' => ""
                    ]);
                }

                return response()->json([
                    'status' => 'SUCCESS',
                    'message' => 'Transactions found!',
                    'view' => view('transactions.type.wallet', ['txnData' => $txnData])->render()
                ]);
                break;


            case 'Wallet-Refill-byPG':
                $txnData = DB::table('wallet_Refill_runpaisa')
                    ->whereBetween('created_at', [$from, $to])
                    ->where('uid', $uid)
                    ->where('STATUS', '!=', 'initiate') // Fixed this part
                    ->orderBy('id', $orderType)
                    ->get();
                if ($txnData->isEmpty()) {
                    return response()->json(['status' => 'SUCCESS', 'message' => 'No Transaction found!!', 'view' => ""]);
                }

                return response()->json([
                    'status' => 'SUCCESS',
                    'message' => 'Transactions found!',
                    'view' => view('transactions.type.Wallet-Refill-byPG', ['txnData' => $txnData])->render()
                ]);
                break;

            case 'wallet-credit':
                $txnD = User::join('wallet', 'wallet.uid', '=', 'users.id')->join('users as owner_user', 'owner_user.id', '=', 'users.owner')
                    ->where('wallet.type', 'WALLET-CREDIT')->whereBetween('wallet.date', [$from, $to])->orderBy('wallet.id', $orderType);
                $txnData = $txnD->select('wallet.*', 'users.username', 'owner_user.name as owner_name')->get();
                if ($txnData->count() == 0) {
                    return response()->json(['status' => 'SUCCESS', 'message' => 'No Transaction found!!', 'view' => ""]);
                }
                return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('transactions.type.wallet', ['txnData' => $txnData])->render()]);
                break;

            case 'wallet-debit':
                $txnD = User::join('wallet', 'wallet.uid', '=', 'users.id')->join('users as owner_user', 'owner_user.id', '=', 'users.owner')
                    ->where('wallet.type', 'WALLET-CREDIT')->whereBetween('wallet.date', [$from, $to])->orderBy('wallet.id', $orderType);
                $txnData = $txnD->select('wallet.*', 'users.username', 'owner_user.name as owner_name')->get();
                if ($txnData->count() == 0) {
                    return response()->json(['status' => 'SUCCESS', 'message' => 'No Transaction found!!', 'view' => ""]);
                }
                return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('transactions.type.wallet', ['txnData' => $txnData])->render()]);
                break;

            case 'sreport':
                $txnData = DB::table('kycmovetobanktxn')
                    ->join('users', 'kycmovetobanktxn.uid', '=', 'users.id')
                    ->select('kycmovetobanktxn.*', 'users.username')
                    ->where('kycmovetobanktxn.uid', $uid)
                    ->whereBetween('date', [$from, $to])
                    ->get();

                if ($txnData->isEmpty()) {
                    return response()->json([
                        'status' => 'SUCCESS',
                        'message' => 'No Transaction found!!',
                        'view' => ""
                    ]);
                }
                return response()->json([
                    'status' => 'SUCCESS',
                    'message' => 'Transactions found!',
                    'view' => view('transactions.type.sreport', ['txnData' => $txnData])->render()
                ]);
                break;




            case 'wallet-to-wallet':
                $txnData = DB::table('wallet_to_wallet')->whereBetween('date', [$from, $to])->where('sender', $uid)->orWhere('receiver', $uid)->orderBy('id', $orderType)->get();
                if ($txnData->count() == 0)
                    return response()->json(['status' => 'SUCCESS', 'message' => 'No Transaction found!!', 'view' => ""]);
                $txns = array();
                foreach ($txnData as $txn) {
                    $sender = User::select('name', 'phone')->where('id', $txn->sender)->first();
                    $receiver = User::select('name', 'phone')->where('id', $txn->receiver)->first();
                    $latestTxns = array(
                        'senderName' => $sender->name,
                        'senderPhone' => $sender->phone,
                        'receiverName' => $receiver->name,
                        'receiverphone' => $receiver->phone,
                        'type' => $txn->type,
                        'amount' => $txn->amount,
                        'date' => $txn->date,
                        'txnid' => $txn->txnid
                    );
                    $txns[] = $latestTxns;
                }
                return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('transactions.type.walletToWallet', ['txnData' => $txns])->render()]);
                break;

            case 'Transfer':
                $txnD = DB::table('wallet_transfer')->whereBetween('date', [$from, $to])->where('uid', $uid)->orderBy('id', $orderType);

                $txnData = $txnD->get();
                if ($txnData->count() == 0)
                    return response()->json(['status' => 'SUCCESS', 'message' => 'No Transaction found!!', 'view' => ""]);
                return response()->json(['status' => 'SUCCESS', 'message' => 'Transactions found!', 'view' => view('transactions.type.wallet_transfer', ['txnData' => $txnData])->render()]);
                break;
            case 'topup':
                $txnData = DB::table('topup')
                    ->join('users', 'users.id', '=', 'topup.uid')
                    ->where(function ($query) use ($uid) {
                        $query->where('topup.uid', $uid)
                            ->orWhere('users.owner', $uid);
                    })
                    ->select('topup.*', 'users.name', 'users.owner')
                    ->whereBetween('date', [$from, $to])
                    ->get();

                if ($txnData->count() == 0) {
                    return response()->json(['status' => 'SUCCESS', 'message' => 'No Transaction found!!', 'view' => ""]);
                }

                $txnData->transform(function ($item) {
                    if ($item->owner == 0) {
                        $item->name = 'admin';
                    }
                    return $item;
                });
                $approvedTotal = $txnData->where('status', 'APPROVED')->sum('amount');
                $rejectedTotal = $txnData->where('status', 'REJETED')->sum('amount');
                $pendingTotal = $txnData->where('status', 'PENDING')->sum('amount');

                return response()->json([
                    'status' => 'SUCCESS',
                    'message' => 'Transactions found!',
                    'approved_total' => $approvedTotal,
                    'rejected_total' => $rejectedTotal,
                    'view' => view('transactions.type.topup', [
                        'txnData' => $txnData,
                        'approvedTotal' => $approvedTotal,
                        'rejectedTotal' => $rejectedTotal,
                        'pendingTotal' => $pendingTotal
                    ])->render()
                ]);
                break;
            case 'ppi':
                $txnD = DB::table('ppi_wallet_transactions as txn')
                    ->whereBetween('txn.created_at', [$from, $to])
                    ->where('txn.user_id', $uid)
                    ->leftJoin('ppi_wallet_load as load', 'txn.txn_wallet_refid', '=', 'load.refid')
                    ->select(
                        'txn.*',
                        'load.charges',
                        'load.comm'
                    )
                    ->orderBy('txn.id', $orderType);

                if ($txnType != '1') {
                    $txnD->where('txn.status', $txnType);
                }

                $txnData = $txnD->get();

                if ($txnData->isEmpty()) {
                    return response()->json(['status' => 'SUCCESS', 'message' => 'No Transaction found!!', 'view' => ""]);
                }

                return response()->json([
                    'status' => 'SUCCESS',
                    'message' => 'Transactions found!',
                    'view' => view('transactions.type.ppi', ['txnData' => $txnData])->render()
                ]);
                break;


            default:
                return view('errors.404');
        }
        return $txnData;
    }
    public function printTransaction($id)
    {
        $txn = DB::table('ppi_wallet_transactions as t')
            ->leftJoin('ppi_wallet_load as pWload', 't.txn_wallet_refid', '=', 'pWload.refid')
            ->where('t.id', $id)
            ->select('t.*', 'pWload.charges')
            ->first();

        if (!$txn) {
            return abort(404, 'Transaction not found');
        }

        return view('transactions.type.ppi-print', compact('txn'));
    }


    public function advprintTransaction($id)
    {
        $txn = DB::table('adv_payout_txn_report as t')
            ->leftJoin('adv_express_payout_username as pWload', 't.mobileNo', '=', 'pWload.mobile')
            ->where('t.id', $id)

            ->first();

        if (!$txn) {
            return abort(404, 'Transaction not found');
        }

        return view('transactions.type.adv-print', compact('txn'));
    }


    public function creditcardprintTransaction($id)
    {
        $txn = DB::table('adv_credit_card_txn_report as t')
            //->leftJoin('adv_express_payout_username as pWload', 't.mobileNo', '=', 'pWload.mobile')
            ->where('t.id', $id)

            ->first();

        if (!$txn) {
            return abort(404, 'Transaction not found');
        }

        return view('transactions.type.credit-print', compact('txn'));
    }













}
