<?php

namespace App\Http\Controllers;

use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Arr;
use Carbon\Carbon;

class RechargeNew extends Controller
{
    public function __construct()
    {
        if (session('uid') == null) {
            return redirect()->to('/');
        }
    }
    public function index(Request $request)
    {
        $apiEnv = config('app.apiEnv');

        $circle = DB::table('circle_state')
            ->where('status', 1)
            ->get();

        $operators = DB::table('tbl_operator')
            ->where('api_mode', $apiEnv)
            ->where(function ($query) {
                $query->where('category', 'Prepaid')
                    ->orWhere('category', 'Prepaid-Mobile')
                    ->orWhere('category', 'DTH');
            })
            ->get();
        // dd($operators);
        $selectedOperator = $request->operator;

        return view(
            "recharge_new.mobile",
            compact(
                'circle',
                'operators',
                'apiEnv',
                'selectedOperator'
            )
        );
    }


    public function fetchoperator(Request $request)
    {
        // dd($request);
        $request->validate([
            'mobile' => 'required|digits:10',
            'circle' => 'required',
            'operator' => 'required'
        ]);

        $apiEnv = config('app.apiEnv');
        $operatorInput = $request->operator;

        if ($apiEnv == 1) {
            $api_key = "25edf575f86167f3dd9ec19bd259dda754f48d887b5c1bc0b4a40cf7fdc5c41b";
            $api_secret = "018ce954ee2ff5ffdb1fdebb81500e7b673a9287f8ac5cd6bc66ce89b352c583f43c4ac04535ce5527015cbc40dce2a8";
            $user_id = "604103129";

            $sendingData = [
                'MobileNumber' => $request->mobile,
                'Circle_Code' => $request->circle,
                'Operator_Code' => $operatorInput
            ];

            // dd($sendingData);

            $url = "https://partner.camlenio.com/api/v1/recharge/fatchplan";
            $headers = [
                'ApiKey: ' . $api_key,
                'SecretKey: ' . $api_secret,
                'UserId: ' . $user_id
            ];

            $response = $this->callApiwithHeader($url, 'POST', $sendingData, $headers);
            $resData = json_decode($response, true);

            if (!isset($resData['Status']) || $resData['Status'] !== "0" || empty($resData['PlanDescription'])) {
                return response()->json(['status' => 'INFO', 'message' => 'Invalid number or no plans available!']);
            }


            $operatorData = DB::table('tbl_operator')->where('operator_code', $operatorInput)->first();

            $plans = array_map(function ($plan) {
                return [
                    'id' => $plan['id'],
                    'amount' => $plan['recharge_amount'],
                    'validity' => $plan['recharge_validity'] ?? 'N/A',
                    'description' => $plan['recharge_short_desc'] ?? 'No details',
                    'type' => $plan['recharge_type'] ?? 'Unknown'
                ];
            }, $resData['PlanDescription']);

            session()->put('plans', $plans);
            $plansView = view('recharge_new.plans', ['plans' => $plans, 'logo' => $operatorData->image ?? ''])->render();

            return response()->json(['status' => 'SUCCESS', 'id' => $operatorInput, 'plans' => $plansView]);
        }

        // --- API ENV 2 (SoniTechno) ---
        if ($apiEnv == 2) {

            $operatorName = $operatorInput;
            // dd($operatorName);

            if ($request->type == "DTH") {
                $url = "https://sonitechno.in/api/planapi.aspx?MethodName=dthcustomerplan"
                    . "&opt=" . urlencode($operatorName)
                    . "&Number=" . urlencode($request->mobile);
            } else {
                $url = "https://sonitechno.in/api/planapi.aspx?MethodName=plan"
                    . "&opt=" . urlencode($operatorName)
                    . "&Number=" . urlencode($request->mobile);

            }

            $curl = curl_init();
            // dd($url);

            curl_setopt_array($curl, [
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => false,
            ]);

            $response = curl_exec($curl);
            curl_close($curl);

            $resData = json_decode($response, true);
            // dd($resData);

            if (
                !$resData ||
                !isset($resData['records']) ||
                empty($resData['records'])
            ) {
                return response()->json([
                    'status' => 'INFO',
                    'message' => 'No plans available!'
                ]);
            }

            $plans = [];
            // dd($resData['records']);

            $resData = json_decode($response, true);

            if (!isset($resData['records']) || !is_array($resData['records'])) {

                return response()->json([
                    'status' => 'ERROR',
                    'message' => $resData['msg'] ?? 'Plans not available'
                ]);
            }

            $plans = [];

            foreach ($resData['records'] as $category => $items) {

                if (!is_array($items)) {
                    continue;
                }

                foreach ($items as $key => $plan) {
                    // dd($request->type);

                    if ($request->type == "MOBILE") {

                        $plans[] = [
                            'id' => $key + 1,
                            'amount' => $plan['rs'] ?? 0,
                            'validity' => $plan['validity'] ?? 'N/A',
                            'description' => $plan['desc'] ?? 'No details',
                            'type' => $category
                        ];
                    } else {

                        $plans[] = [
                            'id' => $key + 1,
                            'amount' => is_array($plan['rs'])
                                ? reset($plan['rs'])
                                : ($plan['rs'] ?? 0),

                            'validity' => is_array($plan['rs'])
                                ? array_key_first($plan['rs'])
                                : 'N/A',

                            'description' => ($plan['plan_name'] ?? '') . ' - ' . ($plan['desc'] ?? ''),

                            'type' => $category
                        ];
                    }

                }
            }
            // foreach ($resData['records'] as $category => $items) {

            //     foreach ($items as $key => $plan) {

            //         $plans[] = [
            //             'id' => $key + 1,
            //             'amount' => $plan['rs'] ?? 0,
            //             'validity' => $plan['validity'] ?? 'N/A',
            //             'description' => $plan['desc'] ?? 'No details',
            //             'type' => $category
            //         ];
            //     }
            // }

            session()->put('plans', $plans);

            $plansView = view('recharge_new.plans', [
                'plans' => $plans,
                'logo' => ''
            ])->render();

            return response()->json([
                'status' => 'SUCCESS',
                'id' => $operatorName,
                'plans' => $plansView
            ]);
        }
    }

    public function doSubmitRecharge(Request $res)
    {
        $rules = [
            'mobile' => 'required|numeric|digits:10',
            'amount' => 'required|numeric|gt:9',
            'operator' => 'required',
        ];

        $apiEnv = config('app.apiEnv');

        // Circle required only for env=2
        if ($apiEnv == 2) {
            $rules['circle'] = 'required';
        }

        $validator = Validator::make($res->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'ERROR',
                'message' => $validator->errors()->first()
            ], 200);
        }

        $mobile = trim($res->mobile);
        $operator = trim($res->operator);
        $amount = $res->amount;
        $uid = session('uid');


        // ENV 2 OPERATOR CODE

        if ($apiEnv == 2) {

            $operatorData = DB::table('tbl_operator')
                ->whereRaw('LOWER(operator_name) = ?', [strtolower(trim($operator))])
                ->where('api_mode', 2)
                ->first();

            if (!$operatorData) {

                return response()->json([
                    'status' => 'ERROR',
                    'message' => 'Operator not found'
                ]);
            }

            $apiOperator = trim($operatorData->operator_code);
        }
            

        // SERVICE CHECK

        $check = $this->checkservice('recharge', $uid);

        if ($check->status == 'ERROR') {
            return response()->json([
                'status' => 'INFO',
                'message' => $check->message
            ]);
        }


        // USER CHECK
        $user = DB::table('users')->where('id', $uid)->first();

        if (!$user) {
            return response()->json([
                'status' => 'ERROR',
                'message' => 'User not found'
            ]);
        }

        // WALLET CHECK

        $wallet = $this->checkwallet($uid);

        if ($wallet < $amount) {
            return response()->json([
                'status' => 'ERROR',
                'message' => 'Insufficient funds in your wallet'
            ]);
        }


        // COMMISSION
        // frontend operator name
        $frontendOperator = trim($res->operator);

        //data take from operator table
        $operatorDataForCommission = DB::table('tbl_operator')
            ->whereRaw('LOWER(operator_name) = ?', [strtolower($frontendOperator)])
            ->where('api_mode', 2)
            ->first();
        // dd($operatorDataForCommission);

        if (!$operatorDataForCommission) {

            return response()->json([
                'status' => 'ERROR',
                'message' => 'Operator mapping not found'
            ]);
        }

        // $commissionOperator = trim($operatorDataForCommission->operator_code);
        $commissionOperator = is_numeric($operatorDataForCommission->operator_code)
            ? $operatorDataForCommission->operator_code
            : $operatorDataForCommission->id;
        // dd($commissionOperator);

        // commission fetch
        // $commission = DB::table('comissionv2')
        //     ->where('package', $user->package)
        //     ->where('operator', $commissionOperator)
        //     ->first();
        // dd($user->package);
        $commission = DB::table('comissionv2')
            ->where('package', $user->package)
            ->where('operator', $commissionOperator)
            // ->where('amount', '>', 0)
            ->first();
        // dd($commission);

        Log::info('Commission Debug', [
    'frontendOperator' => $frontendOperator,
    'operatorCode' => $operatorDataForCommission->operator_code ?? null,
    'operatorId' => $operatorDataForCommission->id ?? null,
    'commissionOperator' => $commissionOperator,
    'package' => $user->package,
    'commissionRecord' => $commission,
    'amount' => $amount,
    'commissionAmount1' => $commissionAmount1 ?? null,
]);
        if ($commission == null) {

            return response()->json([
                'status' => 'ERROR',
                'message' => 'Commission not set for this operator'
            ]);
        }

        // commission amount
        // if ($commission->percent == 1) {

        //     $commissionAmount1 = ($amount * $commission->amount) / 100;

        // } else {

        //     $commissionAmount1 = $commission->amount;
        // }
        if ((float) $commission->percent > 0) {
            // if ($commissionOperator == 1158) {
            //     // 1158 operator = 0.30%
            //     $commissionAmount1 = ($amount * 0.30) / 100;
            // } else {
                // Any other = 1%
                // $commissionAmount1 = ($amount * 1) / 100;
                
                $commissionAmount1 = ($amount * $commission->percent) / 100;
            // }

        } else {

            $commissionAmount1 = $commission->amount;
        }
        



        // TDS  
        $commissionAmount = 0;

        $tds = DB::table('settings')
            ->where('name', 'tds')
            ->first()->value ?? 0;

        if ($tds > 0) {

            $commissionAmount = ($commissionAmount1 * $tds) / 100;
        }

        $tempTxnid = 'REC' . rand(1000000000, 9999999999);

        // INSERT PENDING TXN
//         dd([
//     'user_package' => $user->package,
//     'operator_name' => $frontendOperator,
//     'operator_id' => $operatorDataForCommission->id,
//     'operator_code' => $operatorDataForCommission->operator_code,
//     'commission_operator' => $commissionOperator,
// ]);

        $insdata = [
            'uid' => $uid,
            'txnid' => $tempTxnid,
            'mobile' => $mobile,
            'type' => 'RECHARGE',
            'clientid' => $tempTxnid,
            // 'operator' => $operator,
            'operator' => $commissionOperator,
            'amount' => $amount,
            'status' => 'PENDING',
            'message' => 'NA',
            'response' => 'NA',
        ];
        // dd($insdata);

        $this->insertdata('rechargetxn', $insdata);

        // Debit wallet
        $this->debitEntry($uid, 'RECHARGE', $tempTxnid, $amount);

        // Credit commission
        $this->creditEntry($uid, 'RECHARGE-COMMISSION', $tempTxnid, $commissionAmount1);

        // API ENV 1

        if ($apiEnv == 1) {

            $url = "https://neelpe.co.in/api/service/v1/dorecharge";

            $headers = [
                'Authorization: Bearer 6beec666c6ff3df4052f21e558b7d431'
            ];

            $postData = [
                'MobileNo' => $mobile,
                'Amount' => $amount,
                'OpId' => $operator,
                'RefTxnId' => $tempTxnid,
            ];

            $response = $this->callApiwithHeaderRech(
                $url,
                'POST',
                $postData,
                $headers
            );


            $resp = json_decode($response, true);

            $data_api_response = $resp;
        }


        // API ENV 2
        if ($apiEnv == 2) {


            $circle = trim($res->circle);
            $apiId = config('app.sonitechnoApiId');
            $apiToken = config('app.sonitechnoApiToken');

            $url = "https://sonitechno.in/api/recharge.aspx";

            $url .= "?APIID=" . urlencode($apiId)
                . "&Token=" . urlencode($apiToken)
                . "&number=" . urlencode($mobile)
                . "&amount=" . urlencode($amount)
                // . "&operator=" . urlencode($operator)
                . "&operator=" . urlencode($apiOperator)
                . "&circle=" . urlencode($circle)
                . "&ClientID=" . urlencode($tempTxnid)
                . "&Format=JSON";

            // dd($url);

            $curl = curl_init();

            curl_setopt_array($curl, [

                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => false,
            ]);


            $response = curl_exec($curl);

            DB::table('test')->insert([
                'data' => json_encode([
                    'request' => $insdata,
                    'response' => $response
                ])
            ]);

            if ($response === false) {

                $curlError = curl_error($curl);

                curl_close($curl);

                return response()->json([
                    'status' => 'ERROR',
                    'message' => $curlError
                ]);
            }

            curl_close($curl);

            $resp2 = json_decode($response, true);
            if (!$resp2 || !is_array($resp2)) {

                return response()->json([
                    'status' => 'ERROR',
                    'message' => 'Invalid JSON Response',
                    'raw_response' => $response
                ]);
            }

            $apiStatus = strtolower($resp2['Status'] ?? '');

            $resp = [
                'details' => [
                    'STATUS' => $apiStatus,
                    // 'TXNNO' => $resp2['STID'] ?? $tempTxnid,
                    'TXNNO' => !empty($resp2['STID']) ? $resp2['STID'] : $tempTxnid,
                    'MESSAGE' => $resp2['Message'] ?? 'Failed'
                ]
            ];

            // $resp = [
            //     'details' => [
            //         'TXNNO' => $resp2['STID'] ?? $tempTxnid,
            //         'MESSAGE' => $resp2['Message'] ?? 'Failed'
            //     ]
            // ];

            // $data_api_response = [
            //     'status' => 'OK',
            //     'details' => [

            //         'STATUS' => (
            //             isset($resp2['Status']) &&
            //             strtolower($resp2['Status']) == 'success'
            //         ) ? 1 : 0,

            //         'TXNNO' => $resp2['STID'] ?? $tempTxnid,

            //         'MESSAGE' => $resp2['Message'] ?? 'Failed'
            //     ]
            // ];
        }

        // SUCCESS RESPONSE

        if ($resp['details']['STATUS'] == 'success') {

            $insdata = [
                'uid' => $uid,
                'txnid' => $resp['details']['TXNNO'],
                'mobile' => $mobile,
                'type' => 'RECHARGE',
                'operator' => $commissionOperator,
                'amount' => $amount,
                'status' => 'Success',
                'message' => $resp['details']['MESSAGE'],
                'response' => json_encode($resp),
            ];

            $this->updateData(
                'rechargetxn',
                'txnid',
                $tempTxnid,
                $insdata
            );

            $this->updateData(
                'wallet',
                'txnid',
                $tempTxnid,
                ['txnid' => $resp['details']['TXNNO']]
            );

            $this->distributeComm(
                $uid,
                'RECHARGE-COMMISSIONk',
                'comissionv3',
                $amount,
                $resp['details']['TXNNO'],
                $operator
            );

            $operatorName = $frontendOperator;

            $data = [
                'date' => Carbon::now()->format('Y-m-d H:i:s'),
                'txnid' => $resp['details']['TXNNO'],
                'mobile' => $mobile,
                'operator' => $operatorName,
                'status' => 'Success',
                'item1' => 'Recharge',
                'item2' => 'Recharge Commission',
                'amount1' => $amount,
                'amount2' => $commissionAmount1,
                'total' => $amount - $commissionAmount1,
                'support' => DB::table('settings')
                    ->where('name', 'cemail')
                    ->first()->value ?? 'support@example.com',

                'user_name' => $user->name,
                'user_mobile' => $user->phone
            ];

            return response()->json([
                'status' => 'SUCCESS',
                'view' => view('receipt.recharge', $data)->render(),
                'closing' => $wallet - $amount - $commissionAmount1
            ], 200);
        }

        if ($resp['details']['STATUS'] == 'pending') {

            $this->updateData(
                'rechargetxn',
                'txnid',
                $tempTxnid,
                [
                    'txnid' => $resp['details']['TXNNO'],
                    'status' => 'PENDING',
                    'message' => $resp['details']['MESSAGE'],
                    'response' => json_encode($resp)
                ]
            );

            $this->updateData(
                'wallet',
                'txnid',
                $tempTxnid,
                ['txnid' => $resp['details']['TXNNO']]
            );

            return response()->json([
                'status' => 'PENDING',
                'message' => 'Recharge Pending'
            ]);
        }

        // FAILED RESPONSE

        $txnid = $resp['details']['TXNNO'] ?? $tempTxnid;

        $insdata = [
            'uid' => $uid,
            'txnid' => $txnid,
            'mobile' => $mobile,
            'type' => 'RECHARGE',
            'operator' => $commissionOperator,
            'amount' => $amount,
            'status' => 'REFUND',
            'message' => $resp['details']['MESSAGE'],
            'response' => json_encode($resp),
        ];

        $this->updateData(
            'rechargetxn',
            'txnid',
            $tempTxnid,
            $insdata
        );

        $this->updateData(
            'wallet',
            'txnid',
            $tempTxnid,
            ['txnid' => $txnid]
        );

        $this->creditEntry(
            $uid,
            'RECHARGE-REFUND',
            $txnid,
            $amount
        );

        $this->debitEntry(
            $uid,
            'RECHARGE-COMMISSION-R',
            $txnid,
            $commissionAmount1
        );

        return response()->json([
            'status' => 'ERROR',
            'message' => $resp['details']['MESSAGE']
        ]);
    }

    public function mobileinfo(Request $request)
    {
        $mobile = $request->mobile;
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.goterpay.com/mobileinfo?mid=G143046570&mkey=KANA248840&mobile=' . $mobile,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
        ));

        $response = curl_exec($curl);
        curl_close($curl);

        $data = json_decode($response, true);

        if (!isset($data['operator'])) {
            return response()->json(['error' => 'Invalid Number'], 400);
        }


        $operatorMapping = [
            "VF" => "Vodafone",
            "AT" => "AIRTEL",
            "VI" => "Vodafone",
            "idea" => "Idea",
            "BSNL" => "BSNL",
            "BS" => "BSNL",
            "JO" => "JIO"
        ];

        $operatorCode = $data['operator'];
        $operatorName = $operatorMapping[$operatorCode] ?? $operatorCode; // Use mapping, fallback to raw value

        return response()->json([
            'operator' => $operatorName,
            'circle' => $data['circle'] ?? ''
        ]);
    }



    //--------------------------------------------------------------newAPI Code------------------------------------------//



}
